<?php

declare(strict_types=1);

namespace Tests\Feature\Filament;

use App\Enums\Product\Import\ProductImportBatchesStatusEnum;
use App\Filament\Resources\ProductImports\Pages\CreateProductImportBatch;
use App\Jobs\ProcessProductImportBatchJob;
use App\Jobs\ProcessProductShopBindingJob;
use App\Models\Products\Exports\ProductExportItem;
use App\Models\Products\Imports\ProductImportBatch;
use App\Models\Products\Product;
use App\Models\Shops\Shop;
use Filament\Forms\Components\Select;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\Concerns\ImportsLanguageTexts;
use Tests\TestCase;

class ManualImportLanguagesTest extends TestCase
{
    use ImportsLanguageTexts;

    private const array UK_NAME = ['shop_language_code' => 'uk', 'name' => 'Стіл'];

    private const array EN_NAME = ['shop_language_code' => 'en', 'name' => 'Table'];

    private Shop $shop;

    protected function setUp(): void
    {
        parent::setUp();

        $this->setUpLanguageImports();
        $this->shop = $this->createShop('Strateg', ['uk' => true, 'en' => true, 'pl' => false]);
    }

    public function test_every_language_of_the_chosen_shop_reaches_the_product(): void
    {
        $this->submit([
            'admin_shop_id'      => $this->shop->id,
            'admin_descriptions' => [self::UK_NAME, self::EN_NAME],
            'admin_attributes'   => [
                ['attribute_name' => 'Color', 'shop_language_code' => 'uk', 'text' => 'Червоний'],
                ['attribute_name' => 'Color', 'shop_language_code' => 'EN', 'text' => 'Red'],
            ],
            'admin_seo_urls' => [
                ['shop_language_code' => null, 'keyword' => 'stil', 'sort_order' => 1],
                ['shop_language_code' => 'en', 'keyword' => 'table', 'sort_order' => 1],
            ],
        ])->assertHasNoFormErrors();
        $this->process();

        self::assertSame([
            'descriptions' => ['uk: Стіл', 'en: Table'],
            'attributes'   => ['uk: Червоний', 'en: Red'],
            'seo_urls'     => ['uk: stil', 'en: table'],
        ], $this->textsOf());
    }

    public function test_one_language_needs_no_shop(): void
    {
        $this->submit([
            'admin_descriptions' => [self::UK_NAME],
            'admin_attributes'   => [['attribute_name' => 'Color', 'text' => 'Червоний'], ['attribute_name' => 'Size', 'text' => 'L']],
            'admin_seo_urls'     => [['shop_language_code' => 'uk', 'keyword' => 'stil']],
        ])->assertHasNoFormErrors();
        $this->process();

        self::assertSame(['descriptions' => ['-: Стіл'], 'attributes' => ['-: Червоний', '-: L'], 'seo_urls' => ['-: stil']], $this->textsOf());
        Queue::assertNotPushed(ProcessProductShopBindingJob::class);
    }

    public function test_untouched_rows_are_not_texts(): void
    {
        $this->submit(['admin_shop_id' => $this->shop->id])->assertHasNoFormErrors();
        $batch = $this->process();

        self::assertSame(ProductImportBatchesStatusEnum::COMPLETED->value, $batch->status);
        self::assertSame(['descriptions' => [], 'attributes' => [], 'seo_urls' => ['uk: model-1']], $this->textsOf());
    }

    /**
     * @param  array<string, list<array<string, string|null>>>  $data
     */
    #[TestWith([['admin_descriptions' => [self::UK_NAME, self::EN_NAME]]])]
    #[TestWith([['admin_descriptions' => [self::UK_NAME, self::UK_NAME]]])]
    #[TestWith([['admin_descriptions' => [self::UK_NAME], 'admin_seo_urls' => [['shop_language_code' => 'en', 'keyword' => 'table']]]])]
    public function test_several_languages_ask_for_a_shop(array $data): void
    {
        $this->assertRefused($this->submit($data), 'admin_shop_id', __('admin/product_imports/batches.errors.language_shop_required'));
    }

    /**
     * @param  list<array<string, string|null>>  $rows
     * @param  array<string, int|string>  $replace
     */
    #[TestWith(['admin_descriptions', [self::UK_NAME, ['shop_language_code' => 'de', 'name' => 'Tisch']], 1, 'language_unknown', ['code' => 'de']])]
    #[TestWith(['admin_attributes', [['attribute_name' => 'Color', 'shop_language_code' => 'pl', 'text' => 'Biały']], 0, 'language_unknown', ['code' => 'pl']])]
    #[TestWith(['admin_seo_urls', [['shop_language_code' => 'PL', 'keyword' => 'stol']], 0, 'language_unknown', ['code' => 'pl']])]
    #[TestWith(['admin_descriptions', [['shop_language_code' => null, 'name' => 'Стіл'], self::EN_NAME, self::UK_NAME], 2, 'language_repeated', ['first' => 1, 'second' => 3, 'code' => 'uk']])]
    #[TestWith(['admin_seo_urls', [['shop_language_code' => 'en', 'keyword' => 'a'], ['shop_language_code' => 'en', 'keyword' => 'b']], 1, 'language_repeated', ['first' => 1, 'second' => 2, 'code' => 'en']])]
    #[TestWith(['admin_attributes', [['attribute_name' => 'Color', 'text' => 'Red'], ['attribute_name' => 'color', 'text' => 'Blue']], 1, 'language_attribute_repeated', ['first' => 1, 'second' => 2, 'code' => 'uk', 'attribute' => 'color']])]
    public function test_an_unusable_language_is_shown_at_its_row(string $list, array $rows, int $row, string $message, array $replace): void
    {
        $page = $this->submit(['admin_shop_id' => $this->shop->id, $list => $rows]);

        $this->assertRefused($page, "$list.$row.shop_language_code", __("admin/product_imports/batches.errors.$message", [
            'shop'  => "Strateg (ID {$this->shop->id})",
            'codes' => 'uk, en',
            ...$replace,
        ]));
    }

    public function test_only_active_shops_can_be_chosen(): void
    {
        $inactive = $this->createShop('Closed', ['uk' => true], false);

        $page = $this->submit(['admin_shop_id' => $inactive->id]);

        $page->assertHasFormErrors(['admin_shop_id']);
        $page->assertFormFieldExists('admin_shop_id', fn (Select $field): bool => $field->getOptions() === [$this->shop->id => 'Strateg']);
        self::assertSame(0, ProductImportBatch::query()->count());
    }

    public function test_the_chosen_shop_gets_a_local_binding_and_no_export(): void
    {
        Http::fake();
        $this->submit(['admin_shop_id' => $this->shop->id, 'admin_descriptions' => [self::UK_NAME]])->assertHasNoFormErrors();
        $this->process();

        $pushed = $this->queue->pushed(ProcessProductShopBindingJob::class);
        self::assertCount(1, $pushed);
        self::assertSame([$this->shop->id], $pushed->sole()->shop_ids);
        $this->runBindings();

        self::assertSame([[Product::query()->sole()->id, $this->shop->id]], DB::table('product_shop')->get()->map(static fn (object $row): array => [$row->product_id, $row->shop_id])->all());
        self::assertSame(0, ProductExportItem::query()->count());
        self::assertEqualsCanonicalizing([ProcessProductImportBatchJob::class, ProcessProductShopBindingJob::class], array_keys($this->queue->pushedJobs()));
        Http::assertNothingSent();
    }

    /**
     * @param  Testable<CreateProductImportBatch>  $page
     */
    private function assertRefused(Testable $page, string $field, string $message): void
    {
        $page->assertHasErrors(["data.$field" => $message]);
        self::assertCount(1, $page->errors());
        self::assertSame(0, ProductImportBatch::query()->count());
    }

    /**
     * @param  array<string, mixed>  $data
     * @return Testable<CreateProductImportBatch>
     */
    private function submit(array $data): Testable
    {
        return Livewire::test(CreateProductImportBatch::class)
            ->fillForm(['admin_model' => 'MODEL-1', ...$data])
            ->call('create');
    }

    private function process(): ProductImportBatch
    {
        $batch = ProductImportBatch::query()->sole();
        (new ProcessProductImportBatchJob((int) $batch->id))->handle();

        return $batch->refresh();
    }
}
