<?php

declare(strict_types=1);

namespace Tests\Feature\Jobs;

use App\Enums\Product\Import\ProductImportBatchesSourceTypeEnum;
use App\Jobs\ProcessProductImportBatchJob;
use App\Jobs\ProcessProductShopBindingJob;
use App\Models\Products\Imports\ProductImportBatch;
use App\Models\Products\Imports\ProductImportItem;
use App\Models\Products\Product;
use App\Models\Products\ProductDiscount;
use App\Models\Products\ProductSpecial;
use App\Models\Shops\Shop;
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

class ProcessProductImportBatchJobNumbersTest extends TestCase
{
    use RunsApplicationMigrations;

    private const string SOURCE_PATH = 'upload/excel/import.xlsx';

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
        Queue::fake();
        $this->runApplicationMigrations();
    }

    #[TestWith([1234.5, '#,##0.00'], 'thousands separator')]
    #[TestWith([1234.5, '$#,##0.00'], 'currency before the number')]
    #[TestWith([1234.5, '#,##0.00 "UAH"'], 'currency after the number')]
    #[TestWith([1234.5, '0'], 'displayed rounded')]
    #[TestWith(['=1000+234.5', '#,##0.00'], 'formula')]
    public function test_a_numeric_price_does_not_depend_on_its_display(float|string $value, string $format): void
    {
        $this->importExcel(['Product' => ['H2' => [$value, $format]]]);

        self::assertSame(1234.5, (float) Product::query()->sole()->price);
    }

    public function test_specials_discounts_and_quantities_get_their_real_values(): void
    {
        $this->importExcel([
            'Product'  => ['E2' => [1200, '#,##0']],
            'Special'  => ['B2' => [3, '0.00'], 'C2' => [1234.5, '#,##0.00'], 'D2' => [2, '0']],
            'Discount' => ['B2' => [3, '0.00'], 'C2' => [1200, '#,##0'], 'D2' => [1234.5, '#,##0.00'], 'E2' => [2, '0']],
        ]);

        $special  = ProductSpecial::query()->sole();
        $discount = ProductDiscount::query()->sole();
        self::assertSame(1200, (int) Product::query()->sole()->quantity);
        self::assertSame([3, 1234.5, 2], [(int) $special->user_group_id, (float) $special->price, (int) $special->priority]);
        self::assertSame([3, 1200, 1234.5, 2], [(int) $discount->user_group_id, (int) $discount->quantity, (float) $discount->price, (int) $discount->priority]);
    }

    public function test_a_numeric_shop_id_does_not_depend_on_its_display(): void
    {
        $shop = Shop::query()->create(['name' => 'Shop', 'type' => 'opencart 4', 'base_url' => 'https://shop.example.test', 'is_active' => true]);

        $this->importExcel(['Product' => ['N1' => ['Shop Id', 'General'], 'N2' => [$shop->id, '0.00']]]);

        Queue::assertPushed(ProcessProductShopBindingJob::class, static fn (ProcessProductShopBindingJob $job): bool => $job->shop_ids === [$shop->id]);
    }

    public function test_dates_and_codes_keep_their_displayed_text(): void
    {
        $this->importExcel(['Product' => ['D2' => [12345, '0000000000000'], 'L2' => [46085, 'yyyy-mm-dd']]]);

        $product = Product::query()->sole();
        self::assertSame('0000000012345', $product->ean);
        self::assertStringStartsWith('2026-03-04', string_value($product->getRawOriginal('date_available')));
    }

    public function test_the_decimal_comma_of_a_google_sheet_is_read(): void
    {
        $sheets             = $this->sheets();
        $sheets['Product']  = [$sheets['Product'][0], ['1', 'MODEL-1', 'SKU-1', '4820000000017', '1 200', '1', '', '199,50', '', '', '1', '', '']];
        $sheets['Special']  = [$sheets['Special'][0], ['1', '1', '199,50', '1', '', '']];
        $sheets['Discount'] = [$sheets['Discount'][0], ['1', '1', '2', '199,50', '1', '', '']];
        Sheets::shouldReceive('spreadsheet')->with('sheet_123')->andReturnSelf();
        Sheets::shouldReceive('sheetList')->once()->andReturn(array_keys($sheets));
        Sheets::shouldReceive('sheet')->times(count($sheets))->andReturnSelf();
        Sheets::shouldReceive('all')->times(count($sheets))->andReturn(...array_values($sheets));

        $this->import(ProductImportBatchesSourceTypeEnum::GOOGLE_SHEET, null, ['spreadsheet_id' => 'sheet_123']);

        $product = Product::query()->sole();
        self::assertSame([1200, 199.5], [(int) $product->quantity, (float) $product->price]);
        self::assertSame(199.5, (float) ProductSpecial::query()->sole()->price);
        self::assertSame(199.5, (float) ProductDiscount::query()->sole()->price);
    }

    #[TestWith(['1 234,50', 1234.5])]
    #[TestWith(["1\u{00A0}234,50", 1234.5])]
    #[TestWith(['1.234,50', 1234.5])]
    #[TestWith(['1,234', 1234.0])]
    #[TestWith(['199,50 грн', 199.5])]
    public function test_a_text_price_of_an_excel_file_is_read_completely(string $text, float $price): void
    {
        $this->importExcel(['Product' => ['H2' => [$text, 'General']]]);

        self::assertSame($price, (float) Product::query()->sole()->price);
    }

    public function test_empty_cells_get_their_defaults(): void
    {
        $this->importExcel(['Product' => ['E2' => [null, 'General'], 'F2' => [null, 'General'], 'H2' => [null, '#,##0.00']]]);

        $product = Product::query()->sole();
        self::assertSame([0, 1, 0.0], [(int) $product->quantity, (int) $product->minimum, (float) $product->price]);
    }

    #[TestWith(['abc', 'General', 'abc'], 'text')]
    #[TestWith(['10-20', 'General', '10-20'], 'range')]
    #[TestWith(['=1/0', '#,##0.00', '#DIV/0!'], 'Excel error')]
    #[TestWith([46085, 'yyyy-mm-dd', '2026-03-04'], 'date')]
    #[TestWith([46085, 'mmm-yy', '2026-03-04'], 'date displayed with one number')]
    public function test_an_unreadable_price_fails_only_its_row(int|string $value, string $format, string $named_value): void
    {
        $batch = $this->importExcel([
            'Product' => ['H2' => [$value, $format], 'B3' => ['MODEL-2', 'General'], 'H3' => [10, 'General']],
        ], 'partial_failed');

        [$failed, $successful] = $batch->items()->orderBy('id')->get()->all();
        self::assertSame(['failed', null, 'successed'], [$failed->status, $failed->product_id, $successful->status]);
        self::assertStringContainsString('Price', string_value($failed->error_message));
        self::assertStringContainsString($named_value, string_value($failed->error_message));
        self::assertSame(['MODEL-2', 10.0], [Product::query()->sole()->model, (float) Product::query()->sole()->price]);
    }

    #[TestWith(['Product', 'E2', 'Quantity'])]
    #[TestWith(['Image', 'C2', 'Sort Order'])]
    #[TestWith(['Seo Url', 'E2', 'Sort Order'])]
    #[TestWith(['Special', 'B2', 'User Group Id'])]
    #[TestWith(['Special', 'C2', 'Price'])]
    #[TestWith(['Discount', 'C2', 'Quantity'])]
    #[TestWith(['Discount', 'E2', 'Priority'])]
    public function test_an_unreadable_number_of_any_sheet_leaves_no_product(string $sheet, string $cell, string $column): void
    {
        $changes = $sheet === 'Image' ? ['B2' => ['products/phone.jpg', 'General']] : [];

        $this->importExcel([$sheet => [...$changes, $cell => ['abc', 'General']]], 'failed');

        $message = string_value(ProductImportItem::query()->sole()->error_message);
        self::assertStringContainsString($column, $message);
        self::assertStringContainsString('abc', $message);
        self::assertDatabaseCount('products', 0);
    }

    #[TestWith([null, null])]
    #[TestWith(['0000-00-00', null])]
    #[TestWith(['2026-12-31', '2026-12-31'])]
    public function test_an_empty_end_date_of_a_file_means_no_limit(?string $cell, ?string $date): void
    {
        $this->importExcel([
            'Special'  => ['B2' => [1, 'General'], 'C2' => [5, 'General'], 'F2' => [$cell, '@']],
            'Discount' => ['B2' => [1, 'General'], 'D2' => [5, 'General'], 'G2' => [$cell, '@']],
        ]);

        self::assertSame($date, ProductSpecial::query()->sole()->date_end?->toDateString());
        self::assertSame($date, ProductDiscount::query()->sole()->date_end?->toDateString());
    }

    #[TestWith(['Special', 'C2'])]
    #[TestWith(['Discount', 'D2'])]
    public function test_a_price_of_zero_in_a_file_needs_an_end_date(string $sheet, string $price_cell): void
    {
        $this->importExcel([$sheet => ['B2' => [1, 'General'], $price_cell => [0, 'General']]], 'failed');

        self::assertStringContainsString($sheet . ': price 1 has no end date', string_value(ProductImportItem::query()->sole()->error_message));
        self::assertDatabaseCount('products', 0);
    }

    #[TestWith(['Special', 'C2', 'F2', 'product_specials'])]
    #[TestWith(['Discount', 'D2', 'G2', 'product_discounts'])]
    public function test_a_price_of_zero_in_a_file_can_have_an_end_date(string $sheet, string $price_cell, string $end_cell, string $table): void
    {
        $this->importExcel([$sheet => ['B2' => [1, 'General'], $price_cell => [0, 'General'], $end_cell => ['2026-12-31', '@']]]);

        self::assertDatabaseCount($table, 1);
    }

    /**
     * @return non-empty-array<string, non-empty-list<list<string>>>
     */
    private function sheets(): array
    {
        return [
            'Product' => [
                ['Product Id', 'Model', 'SKU', 'EAN', 'Quantity', 'Minimum', 'Image', 'Price', 'Manufacturer', 'Brand', 'Is Active', 'Date Available', 'Date Added'],
                ['1', 'MODEL-1', 'SKU-1', '4820000000017', '10', '1', '', '100', '', '', '1', '2026-01-01 00:00:00', '2026-01-01 00:00:00'],
            ],
            'Description'       => [['Product Id', 'Name', 'Description', 'Meta Title', 'Meta Description', 'Meta Keywords']],
            'Image'             => [['Product Id', 'Image', 'Sort Order']],
            'Product Category'  => [['Product Id', 'Category Name']],
            'Product Attribute' => [['Product Id', 'Attribute Name', 'Attribute Text']],
            'Seo Url'           => [['Product Id', 'Query Key', 'Query Value', 'Keyword', 'Sort Order']],
            'Special'           => [['Product Id', 'User Group Id', 'Price', 'Priority', 'Date Start', 'Date End']],
            'Discount'          => [['Product Id', 'User Group Id', 'Quantity', 'Price', 'Priority', 'Date Start', 'Date End']],
        ];
    }

    /**
     * @param  array<string, array<string, array{float|int|string|null, string}>>  $changes  The value and the number format of cells by sheet
     */
    private function importExcel(array $changes, string $status = 'completed'): ProductImportBatch
    {
        $spreadsheet = new Spreadsheet();
        $spreadsheet->removeSheetByIndex(0);

        foreach ($this->sheets() as $title => $rows) {
            $worksheet = $spreadsheet->createSheet()->setTitle($title)->fromArray($rows);

            foreach ($changes[$title] ?? [] as $coordinate => [$value, $format]) {
                $worksheet->setCellValue($coordinate, $value)->getStyle($coordinate)->getNumberFormat()->setFormatCode($format);
            }
        }

        $full_path = Storage::disk('local')->path(self::SOURCE_PATH);
        File::ensureDirectoryExists(dirname($full_path));
        (new Xlsx($spreadsheet))->save($full_path);
        $spreadsheet->disconnectWorksheets();

        return $this->import(ProductImportBatchesSourceTypeEnum::EXCEL_FILE, self::SOURCE_PATH, [], $status);
    }

    /**
     * @param  array<string, mixed>  $options
     */
    private function import(ProductImportBatchesSourceTypeEnum $source_type, ?string $source_path, array $options, string $status = 'completed'): ProductImportBatch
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
        self::assertSame($status, $batch->status, string_value($batch->getOption('last_error')));

        return $batch;
    }
}
