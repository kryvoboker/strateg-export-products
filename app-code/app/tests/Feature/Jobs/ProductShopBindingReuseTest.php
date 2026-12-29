<?php

declare(strict_types=1);

namespace Tests\Feature\Jobs;

use App\Enums\Product\Import\ProductImportBatchesSourceTypeEnum;
use App\Enums\Product\Import\ProductImportBatchesStatusEnum;
use App\Jobs\ProcessProductImportBatchJob;
use App\Jobs\ProcessProductShopBindingJob;
use App\Models\Products\Imports\ProductImportBatch;
use App\Models\Products\Product;
use App\Models\Shops\Shop;
use App\Models\Shops\ShopLanguage;
use App\Models\Users\User;
use App\Supports\Services\Ai\AiTranslationService;
use App\Supports\Services\Products\ProductShopBindingService;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Log\Events\MessageLogged;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Testing\Fakes\QueueFake;
use PDOException;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\Concerns\RunsApplicationMigrations;
use Tests\TestCase;

/**
 * A binding links the product to the equal record that the shop already has.
 */
class ProductShopBindingReuseTest extends TestCase
{
    use RunsApplicationMigrations;

    private const array ONE_RECORD_OF_EACH = ['categories' => 2, 'attributes' => 1, 'manufacturers' => 1, 'brands' => 1];

    private int $imported_files = 0;

    private int $user_id = 0;

    /** @var array<int, true> */
    private array $handled_jobs = [];

    /** @var list<MessageLogged> */
    private array $logged = [];

    protected function setUp(): void
    {
        parent::setUp();

        Queue::fake();
        Http::preventStrayRequests();
        Storage::fake(config('filesystems.default'));
        $this->fakeTranslations();
        $this->runApplicationMigrations();
        Event::listen(MessageLogged::class, function (MessageLogged $entry): void {
            $this->logged[] = $entry;
        });
        $this->user_id = (int) User::query()->create([
            'name'      => 'Operator',
            'email'     => 'operator@example.test',
            'password'  => 'password',
            'is_active' => true,
        ])->id;
        $this->createShop(1);
        $this->createShop(2);
    }

    public function test_repeated_imports_into_one_shop_use_the_records_of_the_first(): void
    {
        [$first] = $this->importExcel([1]);
        $this->runQueuedBindings();
        [$second] = $this->importExcel([1]);
        $this->runQueuedBindings();
        [$third] = $this->importExcel([1]);
        $this->runQueuedBindings();

        self::assertSame(self::ONE_RECORD_OF_EACH, $this->recordsOfShop(1));
        self::assertSame($this->linksOf($first), $this->linksOf($second));
        self::assertSame($this->linksOf($first), $this->linksOf($third));
    }

    public function test_a_product_imported_without_a_shop_uses_the_records_of_the_shop_it_is_bound_to_later(): void
    {
        [$first] = $this->importExcel([1]);
        $this->runQueuedBindings();
        [$second] = $this->importExcel([null]);
        self::assertSame(0, $this->runQueuedBindings());

        $this->bind($second, [1]);

        self::assertSame(self::ONE_RECORD_OF_EACH, $this->recordsOfShop(1));
        self::assertSame($this->linksOf($first), $this->linksOf($second));
    }

    public function test_a_product_bound_to_two_shops_uses_the_own_records_of_each_shop(): void
    {
        [$in_shop_1] = $this->importExcel([1]);
        $this->runQueuedBindings();
        [$in_shop_2] = $this->importExcel([2]);
        $this->runQueuedBindings();
        self::assertNotSame($this->linksOf($in_shop_1), $this->linksOf($in_shop_2));
        [$local] = $this->importExcel([null]);

        $this->bind($local, [1, 2]);

        self::assertSame(self::ONE_RECORD_OF_EACH, $this->recordsOfShop(1));
        self::assertSame(self::ONE_RECORD_OF_EACH, $this->recordsOfShop(2));
        self::assertSame($this->linksOf($in_shop_1), $this->linksOf($this->familyProductInShop($local, 1)));
        self::assertSame($this->linksOf($in_shop_2), $this->linksOf($this->familyProductInShop($local, 2)));
    }

    public function test_one_product_for_two_new_shops_gives_each_shop_a_copy_of_one_family(): void
    {
        [$product] = $this->importExcel([null]);

        $this->bind($product, [1, 2]);

        self::assertSame(self::ONE_RECORD_OF_EACH, $this->recordsOfShop(1));
        self::assertSame(self::ONE_RECORD_OF_EACH, $this->recordsOfShop(2));

        foreach (array_keys(self::ONE_RECORD_OF_EACH) as $table) {
            self::assertSame(
                DB::table($table)->where('shop_id', 1)->orderBy('family_ulid')->pluck('family_ulid')->all(),
                DB::table($table)->where('shop_id', 2)->orderBy('family_ulid')->pluck('family_ulid')->all(),
                $table,
            );
        }
    }

    public function test_two_imports_before_the_first_binding_give_one_set_of_records(): void
    {
        [$first]  = $this->importExcel([1]);
        [$second] = $this->importExcel([1]);

        self::assertSame(2, $this->runQueuedBindings());

        self::assertSame(self::ONE_RECORD_OF_EACH, $this->recordsOfShop(1));
        self::assertSame($this->linksOf($first), $this->linksOf($second));
    }

    public function test_binding_again_changes_nothing(): void
    {
        [$product] = $this->importExcel([1]);
        $this->runQueuedBindings();
        $links = $this->linksOf($product);

        $this->bind($product, [1]);

        self::assertSame($links, $this->linksOf($product));
        self::assertSame(self::ONE_RECORD_OF_EACH, $this->recordsOfShop(1));
        self::assertSame(1, Product::query()->count());
    }

    public function test_a_reused_record_keeps_its_data_and_gets_only_the_missing_texts(): void
    {
        $second_language_id = $this->addLanguage(1, 'ru');
        $values             = ['sort_order' => 7, 'is_active' => false];
        $parent_id          = $this->createRecord('category', 1, ['uk' => 'ELECTRONICS'], 11, $values);
        $category_id        = $this->createRecord('category', 1, ['uk' => 'smartphones', 'ru' => 'Phones RU'], 12, [...$values, 'parent_id' => $parent_id]);
        $attribute_id       = $this->createRecord('attribute', 1, ['uk' => 'COLOR'], 13, $values);
        $manufacturer_id    = $this->createRecord('manufacturer', 1, ['uk' => 'APPLE'], 14, $values);
        $brand_id           = $this->createRecord('brand', 1, ['uk' => 'IPHONE'], 15, $values);
        DB::table('category_descriptions')->where('category_id', $category_id)->update(['description' => 'Own text']);
        $before = $this->catalogRows();

        [$product] = $this->importExcel([1]);
        $this->runQueuedBindings();

        // The attribute is linked once for each language of the shop.
        self::assertSame(['categories' => [$category_id], 'attributes' => [$attribute_id, $attribute_id], 'manufacturer' => $manufacturer_id, 'brand' => $brand_id], $this->linksOf($product));
        $after = $this->catalogRows();

        foreach ($before as $table => $rows) {
            foreach ($rows as $id => $row) {
                $filled = str_ends_with($table, '_descriptions') ? array_filter([...$row, 'updated_at' => null], static fn (mixed $value): bool => $value !== null) : $row;
                self::assertSame($filled, array_intersect_key($after[$table][$id], $filled), $table);
            }
        }

        self::assertSame('Phones RU', DB::table('category_descriptions')->where('category_id', $category_id)->where('shop_language_id', $second_language_id)->value('name'));
        self::assertStringStartsWith('Translated', (string) DB::table('attribute_descriptions')->where('attribute_id', $attribute_id)->where('shop_language_id', $second_language_id)->value('name'));
    }

    public function test_records_reused_by_name_are_counted_and_logged_as_reused(): void
    {
        $this->importExcel([1]);
        $this->runQueuedBindings();
        $this->importExcel([1]);
        $this->logged = [];

        $this->runQueuedBindings();

        self::assertSame(['assigned' => 0, 'reused' => 4, 'duplicated' => 0], $this->loggedStrategySummary());
        self::assertSame(array_fill(0, 4, 'reuse'), $this->loggedStrategies());
    }

    public function test_another_product_keeps_the_local_records(): void
    {
        [$in_shop] = $this->importExcel([1]);
        $this->runQueuedBindings();
        [$bound, $other] = $this->importExcel([null, null]);
        $local_links     = $this->linksOf($other);
        self::assertSame($local_links, $this->linksOf($bound));

        $this->bind($bound, [1]);

        self::assertSame($this->linksOf($in_shop), $this->linksOf($bound));
        self::assertSame($local_links, $this->linksOf($other));
        self::assertSame(1, DB::table('attributes')->whereNull('shop_id')->count());
    }

    /**
     * @param  array{string|null, string|null}  $first  Language and text of the value of `Color`.
     * @param  array{string|null, string|null}  $second  Language and text of the value of `COLOR`.
     * @param  array<string, string>  $expected
     */
    #[TestWith([['uk', 'Black'], ['ru', 'Red'], ['ru' => 'Red', 'uk' => 'Black'], 2], 'different languages')]
    #[TestWith([['uk', ''], ['uk', 'Red'], ['ru' => 'Translated productAttributeText', 'uk' => 'Red'], 1], 'first value is empty')]
    #[TestWith([['uk', 'Black'], ['uk', ''], ['ru' => 'Translated productAttributeText', 'uk' => 'Black'], 1], 'second value is empty')]
    public function test_two_attributes_of_a_product_that_match_one_record_keep_their_values(array $first, array $second, array $expected, int $reused): void
    {
        $languages = ['uk' => $this->languageId(1, 'uk'), 'ru' => $this->addLanguage(1, 'ru')];
        $target_id = $this->createRecord('attribute', 1, ['uk' => 'color'], 13);
        [$product] = $this->importExcel([null]);
        $source_id = $this->linksOf($product)['attributes'][0];
        $other_id  = $this->createRecord('attribute', null, ['' => 'COLOR'], null);
        DB::table('product_to_attributes')->where('product_id', $product)->delete();

        foreach ([[$source_id, $first], [$other_id, $second]] as [$attribute_id, [$code, $text]]) {
            DB::table('product_to_attributes')->insert(['product_id' => $product, 'attribute_id' => $attribute_id, 'shop_language_id' => $languages[$code], 'text' => $text]);
        }

        $summary = app(ProductShopBindingService::class)->bindProductToShopsAndReturnTargets($product, [1])['shops'][0]['catalog_sync_summary'];

        $rows = DB::table('product_to_attributes')->where('product_id', $product)->get();
        self::assertSame([$target_id], $rows->pluck('attribute_id')->unique()->values()->all());
        self::assertEqualsCanonicalizing($expected, $rows->mapWithKeys(static fn (object $row): array => [(string) array_search($row->shop_language_id, $languages, true) => $row->text])->all());
        self::assertCount(2, $rows);
        self::assertSame([$reused, $reused, 0, 0], [$summary['attributes_relinked'], $summary['attributes_reused'], $summary['attributes_created'], $summary['attributes_assigned']]);
    }

    public function test_a_product_that_already_has_the_links_of_the_shop_records_gets_no_second_link(): void
    {
        [$in_shop] = $this->importExcel([1]);
        $this->runQueuedBindings();
        $shop_links = $this->linksOf($in_shop);
        [$product]  = $this->importExcel([null]);

        foreach ($shop_links['categories'] as $category_id) {
            DB::table('category_product')->insert(['product_id' => $product, 'category_id' => $category_id]);
        }

        DB::table('product_to_attributes')->insert(['product_id' => $product, 'attribute_id' => $shop_links['attributes'][0], 'shop_language_id' => null, 'text' => '']);

        $summary = app(ProductShopBindingService::class)->bindProductToShopsAndReturnTargets($product, [1])['shops'][0]['catalog_sync_summary'];

        self::assertSame($shop_links, $this->linksOf($product));
        self::assertSame(['Black'], DB::table('product_to_attributes')->where('product_id', $product)->pluck('text')->all());
        self::assertSame(self::ONE_RECORD_OF_EACH, $this->recordsOfShop(1));
        // Only the manufacturer and the brand moved to another record.
        self::assertSame(
            ['manufacturer_relinked' => 1, 'manufacturers_reused' => 1, 'brand_relinked' => 1, 'brands_reused' => 1],
            array_filter($summary),
        );
    }

    public function test_the_manual_form_uses_the_category_under_its_parent(): void
    {
        [$in_shop] = $this->importExcel([1]);
        $this->runQueuedBindings();

        [$product] = $this->runImport([
            'source_type' => ProductImportBatchesSourceTypeEnum::ADMIN_PANEL->value,
            'options'     => ['raw_data' => [
                'admin_model'        => 'MANUAL-1',
                'admin_categories'   => [['name' => 'Smartphones', 'parent_name' => 'Electronics']],
                'admin_attributes'   => [['attribute_name' => 'Color', 'text' => 'Red']],
                'admin_manufacturer' => 'Apple',
                'admin_brand'        => 'iPhone',
            ]],
        ]);
        $this->bind($product, [1]);

        self::assertSame($this->linksOf($in_shop), $this->linksOf($product));
        self::assertSame(self::ONE_RECORD_OF_EACH, $this->recordsOfShop(1));
    }

    public function test_past_duplicates_stay_and_the_exported_one_is_used(): void
    {
        $old_ids  = [];
        $exported = [];

        foreach (['attribute' => 'Color', 'manufacturer' => 'Apple', 'brand' => 'iPhone'] as $entity => $name) {
            $old_ids[]         = $this->createRecord($entity, 1, ['uk' => $name], null);
            $exported[$entity] = $this->createRecord($entity, 1, ['uk' => $name], 20);
        }

        $old_ids[] = $this->createRecord('category', 1, ['uk' => 'Electronics'], null);
        $parent_id = $this->createRecord('category', 1, ['uk' => 'Electronics'], 21);
        $before    = $this->recordsOfShop(1);
        $products  = $this->importExcel([1, 1]);
        self::assertSame(2, $this->runQueuedBindings());

        foreach ($products as $product) {
            $links = $this->linksOf($product);
            self::assertSame($parent_id, (int) DB::table('categories')->where('id', $links['categories'][0])->value('parent_id'));
            self::assertSame([$exported['attribute']], $links['attributes']);
            self::assertSame([$exported['manufacturer'], $exported['brand']], [$links['manufacturer'], $links['brand']]);
        }

        self::assertCount(4, $old_ids);
        self::assertSame([...$before, 'categories' => $before['categories'] + 1], $this->recordsOfShop(1));
    }

    public function test_a_record_that_another_binding_took_meanwhile_is_not_taken_from_its_shop(): void
    {
        [$product] = $this->importExcel([null]);
        $taken     = [];
        DB::listen(static function (QueryExecuted $query) use (&$taken): void {
            if (! str_contains($query->sql, 'LOWER(TRIM(name))') || preg_match('/from "\w*?(categories|attributes|manufacturers|brands)"/', $query->sql, $match) !== 1 || isset($taken[$match[1]])) {
                return;
            }

            $taken[$match[1]] = true;
            DB::table($match[1])->whereNull('shop_id')->update(['shop_id' => 2]);
        });

        $this->bind($product, [1]);

        self::assertCount(4, $taken);
        self::assertSame(self::ONE_RECORD_OF_EACH, $this->recordsOfShop(2));
        self::assertSame(self::ONE_RECORD_OF_EACH, $this->recordsOfShop(1));
        $links = $this->linksOf($product);
        self::assertSame(1, (int) DB::table('categories')->where('id', $links['categories'][0])->value('shop_id'));
        self::assertSame(1, (int) DB::table('attributes')->where('id', $links['attributes'][0])->value('shop_id'));
        self::assertSame(1, (int) DB::table('manufacturers')->where('id', $links['manufacturer'])->value('shop_id'));
        self::assertSame(1, (int) DB::table('brands')->where('id', $links['brand'])->value('shop_id'));
    }

    public function test_a_binding_repeated_after_a_deadlock_is_complete_and_counted_once(): void
    {
        [$product] = $this->importExcel([null]);
        $links     = $this->linksOf($product);
        $failures  = $this->failOnBrandLink(1);

        $this->bind($product, [1]);

        self::assertSame(1, $failures->count);
        self::assertSame($links, $this->linksOf($product));
        self::assertSame(self::ONE_RECORD_OF_EACH, $this->recordsOfShop(1));
        self::assertSame('Shop 1', Product::query()->findOrFail($product)->marked_to_shop);
        self::assertSame(1, DB::table('product_shop')->where('product_id', $product)->count());
        self::assertSame(['assigned' => 4, 'reused' => 0, 'duplicated' => 0], $this->loggedStrategySummary());

        // The parent category is not linked to the product, so it gets no row before the export.
        foreach (['category', 'attribute', 'manufacturer', 'brand'] as $entity) {
            self::assertSame(1, DB::table("{$entity}_shop")->where('shop_id', 1)->count(), $entity);
        }
    }

    public function test_a_binding_that_fails_every_time_changes_nothing(): void
    {
        [$product] = $this->importExcel([null]);
        $links     = $this->linksOf($product);
        $before    = $this->catalogRows();
        $failures  = $this->failOnBrandLink(PHP_INT_MAX);

        $this->bind($product, [1]);

        self::assertSame(3, $failures->count);
        self::assertSame($links, $this->linksOf($product));
        self::assertSame($before, $this->catalogRows());
        self::assertSame(0, DB::table('product_shop')->count());
        self::assertNull(Product::query()->findOrFail($product)->marked_to_shop);
    }

    /**
     * Throws a deadlock after the last write of a binding, the given number of times.
     *
     * @return object{count:int}
     */
    private function failOnBrandLink(int $times): object
    {
        $failures = new class () {
            public int $count = 0;
        };
        DB::listen(static function (QueryExecuted $query) use ($failures, $times): void {
            if ($failures->count < $times && preg_match('/^insert .*brand_shop"/', $query->sql) === 1) {
                $failures->count++;

                throw new PDOException('deadlock detected');
            }
        });

        return $failures;
    }

    /**
     * @param  array<string, string>  $names  Name by language code; an empty code means a name without a language.
     * @param  array<string, mixed>  $values
     */
    private function createRecord(string $entity, ?int $shop_id, array $names, ?int $external_id, array $values = []): int
    {
        $id = (int) DB::table(Str::plural($entity))->insertGetId([
            'family_ulid' => (string) Str::ulid(),
            'shop_id'     => $shop_id,
            'sort_order'  => 1,
            'is_active'   => true,
            ...$values,
        ]);

        foreach ($names as $code => $name) {
            DB::table("{$entity}_descriptions")->insert([
                "{$entity}_id"     => $id,
                'shop_language_id' => $code === '' ? null : $this->languageId((int) $shop_id, $code),
                'name'             => $name,
            ]);
        }

        if ($shop_id !== null) {
            DB::table("{$entity}_shop")->insert(["{$entity}_id" => $id, 'shop_id' => $shop_id, "external_{$entity}_id" => $external_id]);
        }

        return $id;
    }

    private function languageId(int $shop_id, string $code): int
    {
        return (int) DB::table('shop_languages')->where('shop_id', $shop_id)->where('code', $code)->value('id');
    }

    /**
     * @return array<string, array<int, array<string, mixed>>>
     */
    private function catalogRows(): array
    {
        $rows = [];

        foreach (['category', 'attribute', 'manufacturer', 'brand'] as $entity) {
            foreach ([Str::plural($entity), "{$entity}_descriptions", "{$entity}_shop"] as $table) {
                $rows[$table] = DB::table($table)->orderBy('id')->get()->mapWithKeys(static fn (object $row): array => [(int) $row->id => (array) $row])->all();
            }
        }

        return $rows;
    }

    /**
     * @return array<string, int>
     */
    private function loggedStrategySummary(): array
    {
        $entries = array_values(array_filter($this->logged, static fn (MessageLogged $entry): bool => $entry->message === 'Product shop binding processed'));
        self::assertCount(1, $entries);

        return $entries[0]->context['catalog_strategy_summary'];
    }

    /**
     * @return list<string>
     */
    private function loggedStrategies(): array
    {
        $entries = array_filter($this->logged, static fn (MessageLogged $entry): bool => $entry->message === 'Catalog binding strategy resolved');

        return array_values(array_map(static fn (MessageLogged $entry): string => $entry->context['strategy'], $entries));
    }

    private function createShop(int $id): void
    {
        $shop = (new Shop())->forceFill([
            'name'      => "Shop {$id}",
            'is_active' => true,
            'base_url'  => "https://shop-{$id}.test",
            'api_url'   => "https://shop-{$id}.test/api",
            'api_token' => 'token',
            'type'      => 'opencart',
        ]);
        $shop->save();
        self::assertSame($id, (int) $shop->id);
        $this->addLanguage($id, 'uk', true);
    }

    private function addLanguage(int $shop_id, string $code, bool $is_default = false): int
    {
        return (int) ShopLanguage::query()->create([
            'shop_id'    => $shop_id,
            'code'       => $code,
            'name'       => $code,
            'is_active'  => true,
            'is_default' => $is_default,
        ])->id;
    }

    private function fakeTranslations(): void
    {
        // The service class is final, so a plain object takes its place in the container.
        $this->app->instance(AiTranslationService::class, new class () {
            /**
             * @param  array<int, mixed>  $arguments
             */
            public function __call(string $method, array $arguments): string
            {
                return "Translated {$method}";
            }
        });
    }

    /**
     * Imports one file with one product for each entry; null leaves the shop column empty.
     *
     * @param  list<int|null>  $shop_ids
     * @return list<int>
     */
    private function importExcel(array $shop_ids): array
    {
        $this->imported_files++;
        $path = "upload/excel/reuse-{$this->imported_files}.xlsx";
        $this->writeWorkbook($path, $shop_ids);

        return $this->runImport([
            'source_type' => ProductImportBatchesSourceTypeEnum::EXCEL_FILE->value,
            'source_path' => $path,
            'options'     => [],
        ]);
    }

    /**
     * @param  array<string, mixed>  $batch_values
     * @return list<int>
     */
    private function runImport(array $batch_values): array
    {
        $last_product_id = (int) Product::query()->max('id');
        $batch           = ProductImportBatch::query()->create([
            'user_id'         => $this->user_id,
            'source_name'     => 'Reuse',
            'status'          => ProductImportBatchesStatusEnum::NEW->value,
            'total_items'     => 0,
            'processed_items' => 0,
            'failed_items'    => 0,
            ...$batch_values,
        ]);

        (new ProcessProductImportBatchJob((int) $batch->id))->handle();

        $batch->refresh();
        self::assertSame(ProductImportBatchesStatusEnum::COMPLETED->value, (string) $batch->status);
        self::assertSame(0, (int) $batch->failed_items);

        return array_values(Product::query()
            ->where('id', '>', $last_product_id)
            ->orderBy('id')
            ->pluck('id')
            ->map(static fn (mixed $id): int => (int) $id)
            ->all());
    }

    /**
     * @param  list<int|null>  $shop_ids
     */
    private function writeWorkbook(string $path, array $shop_ids): void
    {
        $sheets = [
            'Product'           => [['Product Id', 'Shop Id', 'Model', 'SKU', 'EAN', 'Quantity', 'Minimum', 'Image', 'Price', 'Manufacturer', 'Brand', 'Is Active', 'Date Available', 'Date Added']],
            'Description'       => [['Product Id', 'Name', 'Description', 'Meta Title', 'Meta Description', 'Meta Keywords']],
            'Image'             => [['Product Id', 'Image', 'Sort Order']],
            'Product Category'  => [['Product Id', 'Category Name']],
            'Product Attribute' => [['Product Id', 'Attribute Name', 'Attribute Text']],
            'Seo Url'           => [['Product Id', 'Query Key', 'Query Value', 'Keyword', 'Sort Order']],
            'Special'           => [['Product Id', 'User Group Id', 'Price', 'Priority', 'Date Start', 'Date End']],
            'Discount'          => [['Product Id', 'User Group Id', 'Quantity', 'Price', 'Priority', 'Date Start', 'Date End']],
        ];

        foreach ($shop_ids as $index => $shop_id) {
            $key                           = "{$this->imported_files}-{$index}";
            $sheets['Product'][]           = ['', (string) $shop_id, "M-{$key}", "SKU-{$key}", '', '5', '1', "catalog/{$key}.jpg", '100', 'Apple', 'iPhone', '1', '2026-02-23 10:00:00', '2026-02-23 10:00:00'];
            $sheets['Description'][]       = ['', "Product {$key}", 'Text', 'Meta', 'Meta text', 'phone'];
            $sheets['Image'][]             = ['', "catalog/{$key}-1.jpg", '1'];
            $sheets['Product Category'][]  = ['', 'Electronics > Smartphones'];
            $sheets['Product Attribute'][] = ['', 'Color', 'Black'];
            $sheets['Seo Url'][]           = ['', 'product_id', '', "product-{$key}", '1'];
            $sheets['Special'][]           = ['', '1', '95', '1', '2026-02-23 00:00:00', '2027-02-23 00:00:00'];
            $sheets['Discount'][]          = ['', '1', '2', '90', '1', '2026-02-23 00:00:00', '2027-02-23 00:00:00'];
        }

        $spreadsheet = new Spreadsheet();
        $spreadsheet->removeSheetByIndex(0);

        foreach ($sheets as $title => $rows) {
            $spreadsheet->createSheet()->setTitle($title)->fromArray($rows, null, 'A1');
        }

        File::ensureDirectoryExists(dirname(Storage::path($path)));
        (new Xlsx($spreadsheet))->save(Storage::path($path));
        $spreadsheet->disconnectWorksheets();
    }

    private function runQueuedBindings(): int
    {
        $handled = 0;
        $queue   = Queue::getFacadeRoot();
        self::assertInstanceOf(QueueFake::class, $queue);

        foreach ($queue->pushed(ProcessProductShopBindingJob::class) as $job) {
            if (isset($this->handled_jobs[spl_object_id($job)])) {
                continue;
            }

            $this->handled_jobs[spl_object_id($job)] = true;
            $job->handle(app(ProductShopBindingService::class));
            $handled++;
        }

        return $handled;
    }

    /**
     * @param  list<int>  $shop_ids
     */
    private function bind(int $product_id, array $shop_ids): void
    {
        (new ProcessProductShopBindingJob($product_id, $shop_ids))->handle(app(ProductShopBindingService::class));
    }

    /**
     * @return array<string, int>
     */
    private function recordsOfShop(int $shop_id): array
    {
        $counts = [];

        foreach (array_keys(self::ONE_RECORD_OF_EACH) as $table) {
            $counts[$table] = DB::table($table)->where('shop_id', $shop_id)->count();
        }

        return $counts;
    }

    /**
     * @return array{categories:list<int>, attributes:list<int>, manufacturer:int, brand:int}
     */
    private function linksOf(int $product_id): array
    {
        $ids = static fn (string $table, string $column): array => array_values(DB::table($table)
            ->where('product_id', $product_id)
            ->orderBy($column)
            ->pluck($column)
            ->map(static fn (mixed $id): int => (int) $id)
            ->all());
        $links = [
            'categories'   => $ids('category_product', 'category_id'),
            'attributes'   => $ids('product_to_attributes', 'attribute_id'),
            'manufacturer' => $ids('product_to_manufacturer_brand', 'manufacturer_id')[0] ?? 0,
            'brand'        => $ids('product_to_manufacturer_brand', 'brand_id')[0] ?? 0,
        ];

        self::assertNotSame([], $links['categories']);
        self::assertNotSame([], $links['attributes']);
        self::assertGreaterThan(0, $links['manufacturer']);
        self::assertGreaterThan(0, $links['brand']);

        return $links;
    }

    private function familyProductInShop(int $product_id, int $shop_id): int
    {
        return (int) DB::table('product_shop')
            ->join('products', 'products.id', '=', 'product_shop.product_id')
            ->where('products.family_ulid', DB::table('products')->where('id', $product_id)->value('family_ulid'))
            ->where('product_shop.shop_id', $shop_id)
            ->value('products.id');
    }
}
