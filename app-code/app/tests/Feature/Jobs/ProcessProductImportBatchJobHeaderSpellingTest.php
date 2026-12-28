<?php

declare(strict_types=1);

namespace Tests\Feature\Jobs;

use App\Enums\Product\Import\ProductImportBatchesSourceTypeEnum;
use App\Jobs\ProcessProductImportBatchJob;
use App\Jobs\ProcessProductShopBindingJob;
use App\Models\Products\Imports\ProductImportBatch;
use App\Models\Products\Product;
use App\Models\Seo\SeoUrl;
use App\Models\Shops\Shop;
use App\Models\Shops\ShopLanguage;
use App\Models\Users\User;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PHPUnit\Framework\Attributes\TestWith;
use Revolution\Google\Sheets\Facades\Sheets;
use Tests\Concerns\RunsApplicationMigrations;
use Tests\TestCase;

class ProcessProductImportBatchJobHeaderSpellingTest extends TestCase
{
    use RunsApplicationMigrations;

    private const string SOURCE_PATH = 'upload/excel/import.xlsx';

    private Shop $shop;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
        Queue::fake();
        $this->runApplicationMigrations();

        $this->shop = Shop::query()->create([
            'name'      => 'Shop',
            'type'      => 'opencart 4',
            'base_url'  => 'https://shop.example.test',
            'is_active' => true,
        ]);
    }

    #[TestWith(['Product Id', 'Model', 'SKU', 'EAN'], 'documented')]
    #[TestWith(['Product ID', 'MODEL', 'Sku', 'Ean'], 'other spellings')]
    public function test_the_identifiers_of_an_excel_row_are_imported(string $product_id, string $model, string $sku, string $ean): void
    {
        $this->importExcel($this->sheets([$product_id, $model, $sku, $ean, 'Shop Id']));

        $this->assertImportedProduct();
    }

    #[TestWith(['Shop Id'])]
    #[TestWith(['Shop ID'])]
    #[TestWith(['SHOP ID'])]
    #[TestWith(['ShopID'])]
    public function test_the_shop_of_a_row_gets_a_queued_binding(string $shop_header): void
    {
        $this->importExcel($this->sheets(['Product Id', 'Model', 'SKU', 'EAN', $shop_header]));

        $this->assertBindingQueued();
    }

    #[TestWith(['Shop Language Code'])]
    #[TestWith(['SHOP LANGUAGE CODE'])]
    #[TestWith(['LANGUAGE CODE'])]
    public function test_an_seo_keyword_keeps_its_language(string $language_header): void
    {
        $this->makeLanguage('Ukrainian', 'uk', true);
        $language          = $this->makeLanguage('English', 'en', false);
        $sheets            = $this->sheets(['Product Id', 'Model', 'SKU', 'EAN', 'Shop Id']);
        $sheets['Seo Url'] = [
            ['Product Id', 'Query Key', 'Query Value', 'Keyword', 'Sort Order', $language_header],
            ['1', 'product_id', '1', 'english-keyword', '1', 'en'],
        ];

        $this->importExcel($sheets);

        $seo_url = SeoUrl::query()->where('keyword', 'english-keyword')->sole();
        self::assertSame($language->id, $seo_url->shop_language_id);
    }

    #[TestWith(['Product Id', 'Model', 'EAN', 'Shop Id'], 'documented')]
    #[TestWith(['Product ID', 'MODEL', 'Ean', 'Shop ID'], 'other spellings')]
    public function test_a_google_sheet_is_imported(string $product_id, string $model, string $ean, string $shop_id): void
    {
        $sheets = $this->sheets([$product_id, $model, 'SKU', $ean, $shop_id]);
        Sheets::shouldReceive('spreadsheet')->with('sheet_123')->andReturnSelf();
        Sheets::shouldReceive('sheetList')->once()->andReturn(array_keys($sheets));
        Sheets::shouldReceive('sheet')->times(count($sheets))->andReturnSelf();
        Sheets::shouldReceive('all')->times(count($sheets))->andReturn(...array_values($sheets));

        $this->import(ProductImportBatchesSourceTypeEnum::GOOGLE_SHEET, null, ['spreadsheet_id' => 'sheet_123']);

        $this->assertImportedProduct();
        $this->assertBindingQueued();
    }

    private function makeLanguage(string $name, string $code, bool $is_default): ShopLanguage
    {
        return ShopLanguage::query()->create([
            'shop_id'    => $this->shop->id,
            'name'       => $name,
            'code'       => $code,
            'is_active'  => true,
            'is_default' => $is_default,
        ]);
    }

    private function assertImportedProduct(): void
    {
        $product = Product::query()->sole();
        self::assertSame(['MODEL-1', 'SKU-1', '4820000000017'], [$product->model, $product->sku, $product->ean]);
    }

    private function assertBindingQueued(): void
    {
        $product_id = Product::query()->sole()->id;

        Queue::assertPushedTimes(ProcessProductShopBindingJob::class, 1);
        Queue::assertPushed(
            ProcessProductShopBindingJob::class,
            fn (ProcessProductShopBindingJob $job): bool => $job->product_id === $product_id && $job->shop_ids === [$this->shop->id],
        );
    }

    /**
     * @param  list<string>  $identifier_headers  The headers of the product id, model, SKU, EAN and shop
     * @return array<string, list<list<string>>>
     */
    private function sheets(array $identifier_headers): array
    {
        return [
            'Product' => [
                [...$identifier_headers, 'Quantity', 'Minimum', 'Image', 'Price', 'Manufacturer', 'Brand', 'Is Active', 'Date Available', 'Date Added'],
                ['1', 'MODEL-1', 'SKU-1', '4820000000017', (string) $this->shop->id, '10', '1', '', '100', '', '', '1', '2026-01-01 00:00:00', '2026-01-01 00:00:00'],
            ],
            'Description' => [
                ['Product Id', 'Name', 'Description', 'Meta Title', 'Meta Description', 'Meta Keywords'],
                ['1', 'Name 1', '', '', '', ''],
            ],
            'Image'             => [['Product Id', 'Image', 'Sort Order']],
            'Product Category'  => [['Product Id', 'Category Name']],
            'Product Attribute' => [['Product Id', 'Attribute Name', 'Attribute Text']],
            'Seo Url'           => [['Product Id', 'Query Key', 'Query Value', 'Keyword', 'Sort Order']],
            'Special'           => [['Product Id', 'User Group Id', 'Price', 'Priority', 'Date Start', 'Date End']],
            'Discount'          => [['Product Id', 'User Group Id', 'Quantity', 'Price', 'Priority', 'Date Start', 'Date End']],
        ];
    }

    /**
     * @param  array<string, list<list<string>>>  $sheets
     */
    private function importExcel(array $sheets): void
    {
        $spreadsheet = new Spreadsheet();
        $spreadsheet->removeSheetByIndex(0);

        foreach ($sheets as $title => $rows) {
            $spreadsheet->createSheet()->setTitle($title)->fromArray($rows);
        }

        $full_path = Storage::disk('local')->path(self::SOURCE_PATH);
        File::ensureDirectoryExists(dirname($full_path));
        (new Xlsx($spreadsheet))->save($full_path);
        $spreadsheet->disconnectWorksheets();

        $this->import(ProductImportBatchesSourceTypeEnum::EXCEL_FILE, self::SOURCE_PATH, []);
    }

    /**
     * @param  array<string, mixed>  $options
     */
    private function import(ProductImportBatchesSourceTypeEnum $source_type, ?string $source_path, array $options): void
    {
        $batch = ProductImportBatch::query()->create([
            'user_id' => User::query()->create([
                'name'      => 'Batch Owner',
                'email'     => 'batch-owner@example.test',
                'password'  => 'password',
                'is_active' => true,
            ])->id,
            'source_type' => $source_type->value,
            'source_name' => 'Import',
            'source_path' => $source_path,
            'status'      => 'new',
            'options'     => $options,
        ]);

        (new ProcessProductImportBatchJob((int) $batch->id))->handle();

        $batch->refresh();
        self::assertSame('completed', $batch->status, string_value($batch->getOption('last_error')));
    }
}
