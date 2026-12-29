<?php

declare(strict_types=1);

namespace Tests\Feature\Jobs;

use App\Enums\Product\Update\ProductUpdateBatchesSourceTypeEnum;
use App\Jobs\ProcessProductUpdateBatchJob;
use App\Models\Categories\Category;
use App\Models\Products\Imports\ProductImportBatch;
use App\Models\Products\Imports\ProductImportItem;
use App\Models\Products\Product;
use App\Models\Products\ProductBackups;
use App\Models\Products\ProductShop;
use App\Models\Products\ProductSpecial;
use App\Models\Products\Updates\ProductUpdateBatch;
use App\Models\Products\Updates\ProductUpdateItem;
use App\Models\Shops\Shop;
use App\Models\Users\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\RichText\RichText;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PHPUnit\Framework\Attributes\DataProvider;
use Revolution\Google\Sheets\Facades\Sheets;
use RuntimeException;
use Tests\Concerns\RunsApplicationMigrations;
use Tests\TestCase;

/**
 * Runs the whole job on a document, from reading the source to the prepared items.
 */
class ProcessProductUpdateBatchJobDocumentTest extends TestCase
{
    use RunsApplicationMigrations;

    private const string SOURCE_PATH = 'upload/excel/update.xlsx';

    private int $user_id;

    private int $shop_id;

    private int $import_batch_id;

    private Product $product;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
        $this->runApplicationMigrations();

        $this->user_id = User::query()->create([
            'name'      => 'Batch Owner',
            'email'     => 'batch-owner@example.test',
            'password'  => 'password',
            'is_active' => true,
        ])->id;
        $this->shop_id = Shop::query()->create([
            'name'      => 'Shop',
            'type'      => 'opencart 4',
            'base_url'  => 'https://shop.example.test',
            'is_active' => true,
        ])->id;
        Schema::getConnection()->table('shop_languages')->insert([
            'shop_id'    => $this->shop_id,
            'code'       => 'uk',
            'name'       => 'uk',
            'is_default' => true,
            'is_active'  => true,
        ]);
        $this->import_batch_id = ProductImportBatch::query()->create(['user_id' => $this->user_id, 'status' => 'completed'])->id;
        $this->product         = $this->createBoundProduct('MODEL', 'EAN', 333);
    }

    #[DataProvider('documentSourceProvider')]
    public function test_a_document_row_updates_the_product_and_its_related_rows(string $source_type): void
    {
        $category = Category::query()->create(['shop_id' => $this->shop_id, 'sort_order' => 4, 'is_active' => true]);
        $this->product->categories()->attach($category->id);

        $batch = $this->runDocument($source_type, [
            'Product' => [
                ['Shop Id', 'External Product Id', 'Model', 'EAN', 'SKU', 'Quantity', 'Price', 'Manufacturer', 'Brand', 'Is Active', 'Date Available'],
                [$this->shop_id, 333, 'MODEL', 'EAN', ' NEW-SKU ', 7, 12.5, 'Maker', 'Label', true, 46023],
            ],
            'Description'       => [['Name', 'Meta Title'], ['New name', 'x']],
            'Image'             => [['Image', 'Sort Order'], ['new.jpg', 5]],
            'Product Attribute' => [['Attribute Name', 'Attribute Text'], ['Color | Size', 'Red | XL']],
            'Seo Url'           => [['Query Value', 'Keyword', 'Sort Order'], ['77', 'new-url', 3]],
            'Special'           => [['User Group Id', 'Price', 'Date Start', 'Date End'], [3, 5.5, '2026-01-01', '2026-12-31']],
            'Discount'          => [['User Group Id', 'Quantity', 'Price', 'Date Start', 'Date End'], [2, 10, 4, '2026-01-01', '2026-12-31']],
        ]);

        self::assertSame('completed', $batch->status);

        $product_id = $this->product->id;
        self::assertDatabaseHas('products', [
            'id'             => $product_id,
            'sku'            => 'NEW-SKU',
            'quantity'       => 7,
            'price'          => 12.5,
            'is_active'      => true,
            'date_available' => '2026-01-01 00:00:00',
        ]);
        self::assertDatabaseHas('product_descriptions', ['product_id' => $product_id, 'name' => 'New name', 'meta_title' => null]);
        self::assertDatabaseHas('product_images', ['product_id' => $product_id, 'image' => 'new.jpg', 'sort_order' => 5]);
        self::assertDatabaseHas('product_to_attributes', ['product_id' => $product_id, 'text' => 'Red']);
        self::assertDatabaseHas('product_to_attributes', ['product_id' => $product_id, 'text' => 'XL']);
        self::assertDatabaseHas('seo_urls', ['seoable_id' => $product_id, 'query_value' => '77', 'keyword' => 'new-url', 'sort_order' => 3]);
        self::assertDatabaseHas('product_specials', ['product_id' => $product_id, 'user_group_id' => 3, 'price' => 5.5]);
        self::assertDatabaseHas('product_discounts', ['product_id' => $product_id, 'user_group_id' => 2, 'quantity' => 10, 'price' => 4]);

        $binding = Schema::getConnection()->table('product_to_manufacturer_brand')->where('product_id', $product_id)->sole();
        self::assertDatabaseHas('manufacturer_descriptions', ['manufacturer_id' => $binding->manufacturer_id, 'name' => 'Maker']);
        self::assertDatabaseHas('brand_descriptions', ['brand_id' => $binding->brand_id, 'name' => 'Label']);

        // The backup holds the values from before the update.
        $snapshot = normalize_array_payload(ProductBackups::query()->where('backupable_id', $product_id)->sole()->payload);
        self::assertSame('OLD-SKU', data_get($snapshot, 'product.sku'));
        self::assertSame($category->id, data_get($snapshot, 'categories.0.id'));
        self::assertSame(4, data_get($snapshot, 'categories.0.sort_order'));
        self::assertSame($this->shop_id, data_get($snapshot, 'product_shops'));
    }

    /**
     * A restore rebuilds the product from this snapshot, so it must hold every related row.
     */
    public function test_the_backup_holds_every_related_row_and_a_category_path_is_created(): void
    {
        $connection  = Schema::getConnection();
        $product_id  = $this->product->id;
        $language_id = $connection->table('shop_languages')->value('id');
        $category    = Category::query()->create(['shop_id' => $this->shop_id, 'sort_order' => 4, 'is_active' => true]);
        $this->product->categories()->attach($category->id);
        $this->product->update(['date_available' => '2025-03-01 10:00:00', 'date_added' => '2025-02-01 09:00:00']);

        $attribute_id = $connection->table('attributes')->insertGetId(['family_ulid' => (string) Str::ulid(), 'shop_id' => $this->shop_id]);

        $category_text = [
            'shop_language_id' => $language_id,
            'name'             => 'Old category',
            'description'      => 'Category text',
            'h1_title'         => 'H1',
            'meta_title'       => 'CT',
            'meta_description' => 'CD',
            'meta_keywords'    => 'CK',
        ];
        $text = [
            'shop_language_id' => $language_id,
            'name'             => 'Old name',
            'description'      => 'Old text',
            'meta_title'       => 'T',
            'meta_description' => 'D',
            'meta_keywords'    => 'K',
        ];
        $image     = ['image' => 'old.jpg', 'sort_order' => 2];
        $attribute = ['attribute_id' => $attribute_id, 'shop_language_id' => $language_id, 'text' => 'Blue'];
        $seo_url   = ['shop_language_id' => $language_id, 'query_key' => 'product_id', 'query_value' => '55', 'keyword' => 'old-url', 'sort_order' => 1];
        $dates     = ['date_start' => '2025-01-01 00:00:00', 'date_end' => '2025-12-31 00:00:00'];
        $special   = ['user_group_id' => 2, 'price' => 8.5, 'priority' => 3, ...$dates];
        $discount  = ['user_group_id' => 4, 'quantity' => 6, 'price' => 7.5, 'priority' => 5, ...$dates];

        $ids = [];
        foreach ([
            'product_descriptions'  => $text,
            'product_images'        => $image,
            'product_to_attributes' => $attribute,
            'product_specials'      => $special,
            'product_discounts'     => $discount,
        ] as $table => $row) {
            $ids[$table] = $connection->table($table)->insertGetId(['product_id' => $product_id, ...$row]);
        }
        $ids['category_descriptions'] = $connection->table('category_descriptions')->insertGetId(['category_id' => $category->id, ...$category_text]);
        $ids['seo_urls']              = $connection->table('seo_urls')->insertGetId(['seoable_type' => Product::class, 'seoable_id' => $product_id, ...$seo_url]);

        $batch = $this->runDocument(ProductUpdateBatchesSourceTypeEnum::EXCEL_FILE->value, [
            'Product'           => [['Product Id', 'SKU'], [$product_id, 'NEW-SKU']],
            'Description'       => [['Name'], ['New name']],
            'Image'             => [['Current Image', 'Image'], ['old.jpg', 'x']],
            'Product Category'  => [['Category Name'], ['Toys > Cars']],
            'Product Attribute' => [['Attribute Name'], ['x']],
            'Seo Url'           => [['Keyword'], ['x']],
            'Special'           => [['User Group Id'], ['x']],
            'Discount'          => [['User Group Id'], ['x']],
        ]);

        self::assertSame('completed', $batch->status);
        self::assertDatabaseCount('product_images', 0);
        self::assertDatabaseCount('product_to_attributes', 0);
        self::assertDatabaseCount('seo_urls', 0);
        self::assertDatabaseCount('product_specials', 0);
        self::assertDatabaseCount('product_discounts', 0);

        $child_id = $connection->table('category_descriptions')->where('name', 'Cars')->value('category_id');
        self::assertDatabaseHas('category_product', ['product_id' => $product_id, 'category_id' => $child_id]);
        self::assertDatabaseHas('category_descriptions', [
            'category_id' => $connection->table('categories')->where('id', $child_id)->value('parent_id'),
            'name'        => 'Toys',
        ]);

        $snapshot = normalize_array_payload(ProductBackups::query()->where('backupable_id', $product_id)->sole()->payload);
        self::assertNotEmpty($snapshot['captured_at']);
        unset($snapshot['captured_at']);
        $json_dates = ['date_start' => Carbon::parse($dates['date_start'])->toJSON(), 'date_end' => Carbon::parse($dates['date_end'])->toJSON()];
        self::assertSame([
            'product' => [
                'id'                     => $product_id,
                'product_import_item_id' => $this->product->product_import_item_id,
                'marked_to_shop'         => null,
                'model'                  => 'MODEL',
                'sku'                    => 'OLD-SKU',
                'ean'                    => 'EAN',
                'quantity'               => 1,
                'minimum'                => 1,
                'image'                  => null,
                'price'                  => '10.0000',
                'is_active'              => false,
                'date_available'         => '2025-03-01 10:00:00',
                'date_added'             => '2025-02-01 09:00:00',
            ],
            'descriptions' => [['id' => $ids['product_descriptions'], ...$text]],
            'images'       => [['id' => $ids['product_images'], ...$image]],
            'categories'   => [[
                'id'           => $category->id,
                'parent_id'    => null,
                'sort_order'   => 4,
                'is_active'    => true,
                'descriptions' => [['id' => $ids['category_descriptions'], ...$category_text]],
            ]],
            'attributes'    => [['id' => $ids['product_to_attributes'], ...$attribute]],
            'seo_urls'      => [['id' => $ids['seo_urls'], ...$seo_url]],
            'specials'      => [['id' => $ids['product_specials'], ...$special, 'price' => '8.5000', ...$json_dates]],
            'discounts'     => [['id' => $ids['product_discounts'], ...$discount, 'price' => '7.5000', ...$json_dates]],
            'product_shops' => $this->shop_id,
        ], $snapshot);
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function documentSourceProvider(): iterable
    {
        yield 'excel' => [ProductUpdateBatchesSourceTypeEnum::EXCEL_FILE->value];
        yield 'google' => [ProductUpdateBatchesSourceTypeEnum::GOOGLE_SHEET->value];
    }

    public function test_a_later_row_removes_the_manufacturer_and_keeps_the_brand(): void
    {
        $headers = ['Product Id', 'Manufacturer', 'Brand'];
        $this->runDocument(ProductUpdateBatchesSourceTypeEnum::EXCEL_FILE->value, [
            'Product' => [$headers, [$this->product->id, 'Maker', 'Label'], [$this->product->id, 'x', '']],
        ]);

        $binding = Schema::getConnection()->table('product_to_manufacturer_brand')->where('product_id', $this->product->id)->sole();
        self::assertNull($binding->manufacturer_id);
        self::assertNotNull($binding->brand_id);
    }

    public function test_excel_cells_with_formatted_text_and_formulas_are_read_as_their_text(): void
    {
        $header = new RichText();
        $header->createTextRun('SK');
        $header->createTextRun('U')->getFont()?->setBold(true);
        $value = new RichText();
        $value->createText('RICH-');
        $value->createTextRun('SKU')->getFont()?->setBold(true);

        $this->runDocument(ProductUpdateBatchesSourceTypeEnum::EXCEL_FILE->value, [
            'Product' => [['Product Id', $header, 'Quantity'], [$this->product->id, $value, '=2+3']],
        ]);

        $this->product->refresh();
        self::assertSame('RICH-SKU', $this->product->sku);
        self::assertSame(5, (int) $this->product->quantity);
    }

    #[DataProvider('isActiveCellProvider')]
    public function test_a_false_cell_deactivates_the_product_and_an_empty_one_keeps_it(bool|string|null $cell, bool $is_active): void
    {
        $this->product->update(['is_active' => true]);

        $this->runDocument(ProductUpdateBatchesSourceTypeEnum::EXCEL_FILE->value, [
            'Product' => [['Product Id', 'SKU', 'Is Active'], [$this->product->id, 'NEW-SKU', $cell]],
        ]);

        self::assertDatabaseHas('products', ['id' => $this->product->id, 'sku' => 'NEW-SKU', 'is_active' => $is_active]);
    }

    /**
     * @return iterable<string, array{bool|string|null, bool}>
     */
    public static function isActiveCellProvider(): iterable
    {
        yield 'boolean FALSE' => [false, false];
        yield 'formula with the result FALSE' => ['=1>2', false];
        yield 'text FALSE' => ['FALSE', false];
        yield 'boolean TRUE' => [true, true];
        yield 'empty' => [null, true];
    }

    public function test_a_false_cell_in_another_column_changes_nothing(): void
    {
        $this->runDocument(ProductUpdateBatchesSourceTypeEnum::EXCEL_FILE->value, [
            'Product' => [['Product Id', 'SKU', 'Quantity', 'Price'], [$this->product->id, false, false, '=IF(1>2,5)']],
        ]);

        self::assertDatabaseHas('products', ['id' => $this->product->id, 'sku' => 'OLD-SKU', 'quantity' => 1, 'price' => 10]);
    }

    public function test_a_row_with_only_a_false_cell_is_skipped(): void
    {
        $batch = $this->runDocument(ProductUpdateBatchesSourceTypeEnum::EXCEL_FILE->value, [
            'Product' => [['Product Id', 'SKU', 'Is Active'], [$this->product->id, 'NEW-SKU', true], [null, null, false]],
        ]);

        self::assertSame('completed', $batch->status);
        self::assertSame($this->product->id, ProductUpdateItem::query()->sole()->product_id);
    }

    /**
     * @param array<string, string> $unique_values header => value; the shop is added to every row
     */
    #[DataProvider('unresolvedProductProvider')]
    public function test_a_row_without_exactly_one_product_fails(array $unique_values, string $message): void
    {
        $this->createBoundProduct('MODEL-2', 'EAN-2', 444);
        $this->createBoundProduct('MODEL-2', 'EAN-3', 555);

        $batch = $this->runDocument(ProductUpdateBatchesSourceTypeEnum::EXCEL_FILE->value, [
            'Product' => [['Shop Id', ...array_keys($unique_values)], [$this->shop_id, ...array_values($unique_values)]],
        ]);

        self::assertSame('failed', $batch->status);
        $item = ProductUpdateItem::query()->sole();
        self::assertNull($item->product_id);
        self::assertSame($message, $item->error_message);
        self::assertSame((string) $this->shop_id, $item->getPayloadValue('source_row.shop_id'));
    }

    /**
     * @return iterable<string, array{array<string, string>, string}>
     */
    public static function unresolvedProductProvider(): iterable
    {
        yield 'no keys' => [['SKU' => 'S'], 'Missing unique values in Product row. Required at least one: product_id, external_product_id, model, ean.'];
        yield 'unknown external id' => [['External Product Id' => '999'], 'Product not found by external_product_id'];
        yield 'text in the external id' => [['External Product Id' => 'abc'], 'external_product_id must be a positive whole number'];
        yield 'zero external id' => [['External Product Id' => '0'], 'external_product_id must be a positive whole number'];
        yield 'unknown ean' => [['Model' => 'MODEL', 'EAN' => 'NONE'], 'Product not found by ean'];
        yield 'keys of different products' => [['Model' => 'MODEL', 'EAN' => 'EAN-2'], 'Product not found by combined unique values'];
        yield 'capitalized ean header of a different product' => [['Model' => 'MODEL', 'Ean' => 'EAN-2'], 'Product not found by combined unique values'];
        yield 'two products' => [['Model' => 'MODEL-2'], 'Multiple products found by: model'];
    }

    #[DataProvider('headerSpellingProvider')]
    public function test_a_row_finds_the_product_of_its_shop_in_every_header_spelling(string $shop_header, string $unique_header, string $unique_value): void
    {
        $neighbor = $this->createBoundProduct('MODEL', 'EAN', 444);
        ProductShop::query()->where('product_id', $neighbor->id)->delete();
        $this->bindToNewShop($neighbor);

        $batch = $this->runDocument(ProductUpdateBatchesSourceTypeEnum::EXCEL_FILE->value, [
            'Product' => [[$shop_header, $unique_header, 'SKU'], [$this->shop_id, $unique_value, 'NEW-SKU']],
        ]);

        self::assertSame('completed', $batch->status);
        $item = ProductUpdateItem::query()->sole();
        self::assertSame($this->product->id, $item->product_id);
        self::assertSame($this->shop_id, $item->getPayloadValue('resolved_shop_id'));
        self::assertDatabaseHas('products', ['id' => $this->product->id, 'sku' => 'NEW-SKU']);
        self::assertDatabaseHas('products', ['id' => $neighbor->id, 'sku' => 'OLD-SKU']);
    }

    /**
     * @return iterable<string, array{string, string, string}>
     */
    public static function headerSpellingProvider(): iterable
    {
        yield 'ean in capitals' => ['Shop Id', 'EAN', 'EAN'];
        yield 'capitalized ean' => ['Shop Id', 'Ean', 'EAN'];
        yield 'small ean' => ['Shop Id', 'ean', 'EAN'];
        yield 'all in capitals' => ['SHOP ID', 'MODEL', 'MODEL'];
        yield 'without separators' => ['ShopID', 'ExternalProductId', '333'];
    }

    #[DataProvider('namedBindingHeaderProvider')]
    public function test_a_product_id_with_a_shop_takes_the_named_binding(string $product_header, string $shop_header): void
    {
        $this->bindToNewShop($this->product);

        $batch = $this->runDocument(ProductUpdateBatchesSourceTypeEnum::EXCEL_FILE->value, [
            'Product' => [[$product_header, $shop_header, 'SKU'], [$this->product->id, $this->shop_id, 'NEW-SKU']],
        ]);

        self::assertSame('completed', $batch->status);
        $item = ProductUpdateItem::query()->sole();
        self::assertSame($this->product->id, $item->product_id);
        self::assertSame($this->shop_id, $item->getPayloadValue('resolved_shop_id'));
        self::assertDatabaseHas('products', ['id' => $this->product->id, 'sku' => 'NEW-SKU']);
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function namedBindingHeaderProvider(): iterable
    {
        yield 'usual headers' => ['Product Id', 'Shop Id'];
        yield 'shop id in capitals' => ['Product Id', 'Shop ID'];
        yield 'both ids in capitals' => ['Product ID', 'Shop ID'];
    }

    #[DataProvider('emptyShopProvider')]
    public function test_a_product_id_without_a_shop_takes_the_latest_binding(?string $shop_id): void
    {
        $latest_shop_id = $this->bindToNewShop($this->product);

        $batch = $this->runDocument(ProductUpdateBatchesSourceTypeEnum::EXCEL_FILE->value, [
            'Product' => [['Product Id', 'Shop Id', 'SKU'], [$this->product->id, $shop_id, 'NEW-SKU']],
        ]);

        self::assertSame('completed', $batch->status);
        self::assertSame($latest_shop_id, ProductUpdateItem::query()->sole()->getPayloadValue('resolved_shop_id'));
        self::assertDatabaseHas('products', ['id' => $this->product->id, 'sku' => 'NEW-SKU']);
    }

    /**
     * @return iterable<string, array{string|null}>
     */
    public static function emptyShopProvider(): iterable
    {
        yield 'empty' => [null];
        yield 'marker x' => ['x'];
    }

    public function test_a_product_without_a_binding_is_updated_by_its_id_alone(): void
    {
        ProductShop::query()->where('product_id', $this->product->id)->delete();

        $batch = $this->runDocument(ProductUpdateBatchesSourceTypeEnum::EXCEL_FILE->value, [
            'Product' => [['Product Id', 'SKU'], [$this->product->id, 'NEW-SKU']],
        ]);

        self::assertSame('completed', $batch->status);
        self::assertNull(ProductUpdateItem::query()->sole()->getPayloadValue('resolved_shop_id'));
        self::assertDatabaseHas('products', ['id' => $this->product->id, 'sku' => 'NEW-SKU']);
    }

    public function test_a_row_with_a_shop_the_product_is_not_bound_to_fails_and_the_next_row_is_processed(): void
    {
        $neighbor        = $this->createBoundProduct('MODEL-2', 'EAN-2', 444);
        $other_shop_id   = $this->bindToNewShop($neighbor);
        $unbound_product = $this->createBoundProduct('MODEL-3', 'EAN-3', 555);
        ProductShop::query()->where('product_id', $unbound_product->id)->delete();

        $batch = $this->runDocument(ProductUpdateBatchesSourceTypeEnum::EXCEL_FILE->value, [
            'Product' => [
                ['Product Id', 'Shop Id', 'SKU'],
                [$this->product->id, $other_shop_id, 'NEW-SKU'],
                [$unbound_product->id, $this->shop_id, 'NEW-SKU'],
                [$neighbor->id, $other_shop_id, 'NEW-SKU'],
            ],
        ]);

        self::assertSame('partial_failed', $batch->status);
        $items = ProductUpdateItem::query()->orderBy('id')->get();
        self::assertCount(3, $items);
        self::assertNull($items[0]->product_id);
        self::assertSame('Product is not bound to shop_id ' . $other_shop_id, $items[0]->error_message);
        self::assertNull($items[1]->product_id);
        self::assertSame('Product is not bound to shop_id ' . $this->shop_id, $items[1]->error_message);
        self::assertSame($neighbor->id, $items[2]->product_id);

        self::assertDatabaseHas('products', ['id' => $this->product->id, 'sku' => 'OLD-SKU']);
        self::assertDatabaseHas('products', ['id' => $unbound_product->id, 'sku' => 'OLD-SKU']);
        self::assertDatabaseHas('products', ['id' => $neighbor->id, 'sku' => 'NEW-SKU']);
        self::assertSame($neighbor->id, (int) ProductBackups::query()->sole()->backupable_id);
    }

    public function test_an_external_id_next_to_a_product_id_is_not_checked(): void
    {
        $batch = $this->runDocument(ProductUpdateBatchesSourceTypeEnum::EXCEL_FILE->value, [
            'Product' => [['Product Id', 'External Product Id', 'SKU'], [$this->product->id, 'abc', 'NEW-SKU']],
        ]);

        self::assertSame('completed', $batch->status);
        self::assertDatabaseHas('products', ['id' => $this->product->id, 'sku' => 'NEW-SKU']);
    }

    /**
     * The special is applied after the product, manufacturer and brand, so its error comes in the middle of the row.
     */
    #[DataProvider('rowErrorProvider')]
    public function test_a_row_that_fails_halfway_leaves_no_changes_and_the_other_rows_are_applied(string $error_message): void
    {
        $first  = $this->createBoundProduct('MODEL-2', 'EAN-2', 444);
        $last   = $this->createBoundProduct('MODEL-3', 'EAN-3', 555);
        $failed = $this->product;
        ProductSpecial::creating(static function (ProductSpecial $special) use ($failed, $error_message): void {
            if ($special->product_id === $failed->id) {
                throw new RuntimeException($error_message);
            }
        });

        $special = [5, '2026-01-01', '2026-12-31'];
        $batch   = $this->runDocument(ProductUpdateBatchesSourceTypeEnum::EXCEL_FILE->value, [
            'Product' => [
                ['Product Id', 'SKU', 'Manufacturer', 'Brand'],
                [$first->id, 'NEW-SKU', null, null],
                [$failed->id, 'NEW-SKU', 'Maker', 'Label'],
                [$last->id, 'NEW-SKU', 'Maker', 'Label'],
            ],
            'Special' => [['Price', 'Date Start', 'Date End'], $special, $special, $special],
        ]);

        self::assertSame('partial_failed', $batch->status);
        self::assertSame(0, DB::transactionLevel());
        self::assertSame(
            [[$first->id, null], [null, $error_message], [$last->id, null]],
            ProductUpdateItem::query()->orderBy('id')->get()
                ->map(static fn (ProductUpdateItem $item): array => [$item->product_id, $item->error_message])->all(),
        );
        self::assertDatabaseHas('products', ['id' => $failed->id, 'sku' => 'OLD-SKU']);
        self::assertDatabaseMissing('product_to_manufacturer_brand', ['product_id' => $failed->id]);
        self::assertDatabaseHas('products', ['id' => $first->id, 'sku' => 'NEW-SKU']);
        self::assertDatabaseHas('products', ['id' => $last->id, 'sku' => 'NEW-SKU']);
        self::assertSame(
            [$first->id, $last->id],
            ProductBackups::query()->orderBy('backupable_id')->pluck('backupable_id')->map(integer_value(...))->all(),
        );

        // The last row must not take the IDs the failed row created and lost.
        $binding = Schema::getConnection()->table('product_to_manufacturer_brand')->where('product_id', $last->id)->sole();
        self::assertDatabaseCount('manufacturers', 1);
        self::assertDatabaseCount('brands', 1);
        self::assertDatabaseHas('manufacturer_descriptions', ['manufacturer_id' => $binding->manufacturer_id, 'name' => 'Maker']);
        self::assertDatabaseHas('brand_descriptions', ['brand_id' => $binding->brand_id, 'name' => 'Label']);
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function rowErrorProvider(): iterable
    {
        yield 'any error' => ['Special is broken'];
        // Laravel recognizes a concurrency error by this text and handles it in its own way.
        yield 'deadlock' => ['deadlock detected'];
    }

    #[DataProvider('invalidShopProvider')]
    public function test_a_product_id_with_an_invalid_shop_fails(int|string $shop_id): void
    {
        $batch = $this->runDocument(ProductUpdateBatchesSourceTypeEnum::EXCEL_FILE->value, [
            'Product' => [['Product Id', 'Shop Id', 'SKU'], [$this->product->id, $shop_id, 'NEW-SKU']],
        ]);

        self::assertSame('failed', $batch->status);
        self::assertSame('shop_id must be a positive whole number', ProductUpdateItem::query()->sole()->error_message);
        self::assertDatabaseHas('products', ['id' => $this->product->id, 'sku' => 'OLD-SKU']);
    }

    /**
     * @return iterable<string, array{int|string}>
     */
    public static function invalidShopProvider(): iterable
    {
        yield 'text' => ['abc'];
        yield 'zero' => [0];
        yield 'negative' => [-1];
        yield 'fraction' => ['1.5'];
    }

    /**
     * @param array<string, list<list<bool|float|int|RichText|string|null>>> $sheets sheet => rows, the first one with the headers
     */
    private function runDocument(string $source_type, array $sheets): ProductUpdateBatch
    {
        if ($source_type === ProductUpdateBatchesSourceTypeEnum::GOOGLE_SHEET->value) {
            Sheets::shouldReceive('spreadsheet')->with('sheet-123')->andReturnSelf();
            Sheets::shouldReceive('sheetList')->once()->andReturn(array_keys($sheets));
            foreach (array_keys($sheets) as $title) {
                Sheets::shouldReceive('sheet')->once()->with($title)->andReturnSelf();
            }
            Sheets::shouldReceive('all')->times(count($sheets))->andReturn(...array_values($sheets));
        } else {
            $this->saveSourceFile($sheets);
        }

        $batch = ProductUpdateBatch::query()->create([
            'user_id'     => $this->user_id,
            'source_type' => $source_type,
            'source_name' => 'Document batch',
            'source_path' => self::SOURCE_PATH,
            'status'      => 'new',
            'options'     => ['google_sheet_url' => 'https://docs.google.com/spreadsheets/d/sheet-123/edit#gid=0'],
        ]);

        (new ProcessProductUpdateBatchJob($batch->id))->handle();

        return $batch->refresh();
    }

    /**
     * @param array<string, list<list<bool|float|int|RichText|string|null>>> $sheets
     */
    private function saveSourceFile(array $sheets): void
    {
        $spreadsheet = new Spreadsheet();
        $spreadsheet->removeSheetByIndex(0);

        foreach ($sheets as $title => $rows) {
            $spreadsheet->createSheet()->setTitle($title)->fromArray($rows, null, 'A1', true);
        }

        $full_path = Storage::disk('local')->path(self::SOURCE_PATH);
        File::ensureDirectoryExists(dirname($full_path));
        (new Xlsx($spreadsheet))->save($full_path);
        $spreadsheet->disconnectWorksheets();
    }

    private function createBoundProduct(string $model, string $ean, int $external_product_id): Product
    {
        $import_item = ProductImportItem::query()->create([
            'product_import_batch_id' => $this->import_batch_id,
            'payload'                 => [],
            'status'                  => 'successed',
        ]);
        $product = Product::query()->create([
            'product_import_item_id' => $import_item->id,
            'family_ulid'            => (string) Str::ulid(),
            'model'                  => $model,
            'sku'                    => 'OLD-SKU',
            'ean'                    => $ean,
            'quantity'               => 1,
            'minimum'                => 1,
            'price'                  => 10,
            'is_active'              => false,
        ]);
        ProductShop::query()->create([
            'product_import_batch_id' => $this->import_batch_id,
            'product_id'              => $product->id,
            'shop_id'                 => $this->shop_id,
            'external_product_id'     => $external_product_id,
        ]);

        return $product;
    }

    private function bindToNewShop(Product $product): int
    {
        $shop_id = Shop::query()->create([
            'name'      => 'Other shop',
            'type'      => 'opencart 4',
            'base_url'  => 'https://other-shop.example.test',
            'is_active' => true,
        ])->id;
        ProductShop::query()->create([
            'product_import_batch_id' => ProductImportBatch::query()->create(['user_id' => $this->user_id, 'status' => 'completed'])->id,
            'product_id'              => $product->id,
            'shop_id'                 => $shop_id,
            'external_product_id'     => 777,
        ]);

        return $shop_id;
    }
}
