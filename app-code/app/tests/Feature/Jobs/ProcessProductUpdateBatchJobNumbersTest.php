<?php

declare(strict_types=1);

namespace Tests\Feature\Jobs;

use App\Enums\Product\Update\ProductUpdateBatchesSourceTypeEnum;
use App\Jobs\ProcessProductUpdateBatchJob;
use App\Jobs\ProcessProductUpdateItemJob;
use App\Models\Products\Imports\ProductImportBatch;
use App\Models\Products\Imports\ProductImportItem;
use App\Models\Products\Product;
use App\Models\Products\ProductBackups;
use App\Models\Products\ProductShop;
use App\Models\Products\Updates\ProductUpdateBatch;
use App\Models\Products\Updates\ProductUpdateItem;
use App\Models\Shops\Shop;
use App\Models\Users\User;
use App\Services\Products\ProductUpdateQueueService;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PHPUnit\Framework\Attributes\DataProvider;
use Revolution\Google\Sheets\Facades\Sheets;
use Tests\Concerns\RunsApplicationMigrations;
use Tests\TestCase;

/**
 * Numbers of an update document: text is read completely, and a value that is not a number fails its row.
 */
class ProcessProductUpdateBatchJobNumbersTest extends TestCase
{
    use RunsApplicationMigrations;

    private const string SOURCE_PATH = 'upload/excel/update.xlsx';

    private const string EXCEL = ProductUpdateBatchesSourceTypeEnum::EXCEL_FILE->value;

    private const array DATES = ['2026-01-01', '2026-12-31'];

    private int $user_id;

    private int $shop_id;

    private int $import_batch_id;

    private Product $product;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
        Queue::fake();
        $this->runApplicationMigrations();

        $this->user_id = User::query()->create([
            'name'      => 'Batch Owner',
            'email'     => 'batch-owner@example.test',
            'password'  => 'password',
            'is_active' => true,
        ])->id;
        $this->shop_id = Shop::query()->create([
            'name'      => 'Shop',
            'type'      => 'custom',
            'base_url'  => 'https://shop.example.test',
            'is_active' => true,
            'options'   => ['part_api_url_backup_prods' => '/api/backup', 'part_api_url_update_prods' => '/api/update'],
        ])->id;
        $this->import_batch_id = ProductImportBatch::query()->create(['user_id' => $this->user_id, 'status' => 'completed'])->id;
        $this->product         = $this->createBoundProduct('MODEL', 333);
    }

    #[DataProvider('documentSourceProvider')]
    public function test_a_decimal_comma_is_read_in_every_price(string $source_type): void
    {
        $batch = $this->runDocument($source_type, [
            'Product'  => [['Product Id', 'Price'], [(string) $this->product->id, '199,50']],
            'Special'  => [['Price', 'Date Start', 'Date End'], ['199,50', ...self::DATES]],
            'Discount' => [['Price', 'Date Start', 'Date End'], ['199,50', ...self::DATES]],
        ]);

        self::assertSame('completed', $batch->status);
        foreach (['products', 'product_specials', 'product_discounts'] as $table) {
            self::assertSame(199.5, (float) DB::table($table)->sole()->price, $table);
        }
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function documentSourceProvider(): iterable
    {
        yield 'excel file' => [self::EXCEL];
        yield 'google sheet' => [ProductUpdateBatchesSourceTypeEnum::GOOGLE_SHEET->value];
    }

    public function test_the_shop_gets_the_complete_price(): void
    {
        Http::fake([
            '*/api/backup' => Http::response(['data' => ['product_id' => '333']]),
            '*/api/update' => Http::response(['status' => 'ok']),
        ]);
        $batch = $this->runDocument(self::EXCEL, ['Product' => [['Product Id', 'Price'], [$this->product->id, '199,50']]]);

        app(ProductUpdateQueueService::class)->queueForUpdateBatches(ProductUpdateBatch::query()->whereKey($batch->id)->get(), [$this->shop_id]);
        $item = ProductUpdateItem::query()->where('payload->operation', 'update')->sole();
        (new ProcessProductUpdateItemJob($item->id))->handle();

        $updates = Http::recorded(static fn (Request $request): bool => str_contains($request->url(), '/api/update'));
        self::assertCount(1, $updates);
        self::assertSame(199.5, (float) string_value(Arr::get($updates->first()[0]->data(), 'product.price')));
    }

    #[DataProvider('priceTextProvider')]
    public function test_a_price_with_separators_or_a_currency_is_read_completely(string $text, float $price): void
    {
        $batch = $this->updateProduct(['Price' => $text]);

        self::assertSame('completed', $batch->status);
        self::assertSame($price, (float) $this->product->refresh()->price);
    }

    /**
     * @return iterable<string, array{string, float}>
     */
    public static function priceTextProvider(): iterable
    {
        yield 'space' => ['1 234,50', 1234.5];
        yield 'non-breaking space' => ["1\u{00A0}234,50", 1234.5];
        yield 'comma and point' => ['1,234.50', 1234.5];
        yield 'point and comma' => ['1.234,50', 1234.5];
        yield 'currency' => ['199,50 грн', 199.5];
    }

    public function test_a_quantity_with_a_unit_is_read(): void
    {
        $this->updateProduct(['Quantity' => '12 pcs']);

        self::assertSame(12, (int) $this->product->refresh()->quantity);
    }

    public function test_whole_numbers_with_a_thousands_separator_are_read_completely(): void
    {
        $batch = $this->runDocument(self::EXCEL, [
            'Product'  => [['Product Id', 'Quantity', 'Minimum'], [$this->product->id, '1 200', '1 200']],
            'Image'    => [['Image', 'Sort Order'], ['new.jpg', '1 200']],
            'Seo Url'  => [['Keyword', 'Sort Order'], ['new-url', '1 200']],
            'Discount' => [['Quantity', 'Price', 'Date Start', 'Date End'], ['1 200', 4, ...self::DATES]],
        ]);

        self::assertSame('completed', $batch->status);
        $this->product->refresh();
        self::assertSame(
            [1200, 1200, 1200, 1200, 1200],
            array_map(integer_value(...), [
                $this->product->quantity,
                $this->product->minimum,
                DB::table('product_images')->sole()->sort_order,
                DB::table('seo_urls')->sole()->sort_order,
                DB::table('product_discounts')->sole()->quantity,
            ]),
        );
    }

    public function test_a_numeric_cell_gives_its_real_value(): void
    {
        $this->updateProduct(['Price' => 1234.5], ['Product' => ['B2' => '#,##0.00']]);

        self::assertSame(1234.5, (float) $this->product->refresh()->price);
    }

    public function test_an_empty_cell_keeps_the_value_and_the_marker_resets_it(): void
    {
        $this->product->update(['quantity' => 5]);

        $batch = $this->updateProduct(['Price' => null, 'Quantity' => 'x']);

        self::assertSame('completed', $batch->status);
        $this->product->refresh();
        self::assertSame([10.0, 0], [(float) $this->product->price, (int) $this->product->quantity]);
    }

    public function test_a_text_price_fails_its_row_and_the_next_row_is_applied(): void
    {
        $neighbor = $this->createBoundProduct('MODEL-2', 444);

        $batch = $this->runDocument(self::EXCEL, [
            'Product' => [
                ['Product Id', 'SKU', 'Price'],
                [$this->product->id, 'NEW-SKU', 'abc'],
                [$neighbor->id, 'NEW-SKU', '199,50'],
            ],
        ]);

        self::assertSame('partial_failed', $batch->status);
        self::assertSame(
            ['The value of the column "Price" on the sheet "Product" is not a number: abc', null],
            ProductUpdateItem::query()->orderBy('id')->pluck('error_message')->all(),
        );
        $this->product->refresh();
        self::assertSame(['OLD-SKU', 10.0], [$this->product->sku, (float) $this->product->price]);
        $neighbor->refresh();
        self::assertSame(['NEW-SKU', 199.5], [$neighbor->sku, (float) $neighbor->price]);
    }

    /**
     * The other cells of the row are valid, so the changes made before the error must be undone.
     */
    #[DataProvider('relatedNumberProvider')]
    public function test_an_unreadable_number_on_a_related_sheet_fails_the_row(string $sheet, string $column): void
    {
        $this->runDocument(self::EXCEL, $this->relatedSheets(10, 'old', 5));
        $before = $this->storedRows();
        $sheets = $this->relatedSheets(20, 'new', 6);

        $sheets[$sheet][1][(int) array_search($column, $sheets[$sheet][0], true)] = 'abc';
        $batch                                                                    = $this->runDocument(self::EXCEL, $sheets);

        self::assertSame('failed', $batch->status);
        self::assertSame(
            sprintf('The value of the column "%s" on the sheet "%s" is not a number: abc', $column, $sheet),
            ProductUpdateItem::query()->where('product_update_batch_id', $batch->id)->sole()->error_message,
        );
        self::assertSame($before, $this->storedRows());
        self::assertSame(1, ProductBackups::query()->count());
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function relatedNumberProvider(): iterable
    {
        yield 'special price' => ['Special', 'Price'];
        yield 'special user group' => ['Special', 'User Group Id'];
        yield 'discount price' => ['Discount', 'Price'];
        yield 'discount user group' => ['Discount', 'User Group Id'];
        yield 'image sort order' => ['Image', 'Sort Order'];
        yield 'seo url sort order' => ['Seo Url', 'Sort Order'];
    }

    #[DataProvider('unreadablePriceProvider')]
    public function test_a_price_that_is_not_one_number_fails_the_row(string $text): void
    {
        $batch = $this->updateProduct(['Price' => $text]);

        self::assertSame('failed', $batch->status);
        self::assertSame(
            'The value of the column "Price" on the sheet "Product" is not a number: ' . $text,
            ProductUpdateItem::query()->sole()->error_message,
        );
        self::assertSame(10.0, (float) $this->product->refresh()->price);
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function unreadablePriceProvider(): iterable
    {
        yield 'range' => ['10-20'];
        yield 'two numbers' => ['1 2'];
        yield 'excel error' => ['#DIV/0!'];
    }

    public function test_a_price_that_excel_stores_as_a_date_fails_the_row(): void
    {
        // 46085 is 2026-03-04, which Excel can make of the text '4.3.26'.
        $batch = $this->updateProduct(['Price' => 46085], ['Product' => ['B2' => 'mmm-yy']]);

        self::assertSame('failed', $batch->status);
        self::assertSame(
            'The value of the column "Price" on the sheet "Product" is not a number: 2026-03-04',
            ProductUpdateItem::query()->sole()->error_message,
        );
        self::assertSame(10.0, (float) $this->product->refresh()->price);
    }

    public function test_date_cells_of_date_columns_are_stored(): void
    {
        $batch = $this->runDocument(self::EXCEL, [
            'Product' => [['Product Id', 'Date Available'], [$this->product->id, 46085]],
            'Special' => [['Price', 'Date Start', 'Date End'], [5, 46085, 46086]],
        ], ['Product' => ['B2' => 'dd.mm.yyyy'], 'Special' => ['B2' => 'dd.mm.yyyy', 'C2' => 'dd.mm.yyyy']]);

        self::assertSame('completed', $batch->status);
        $special = DB::table('product_specials')->sole();
        self::assertStringStartsWith('2026-03-04', string_value(DB::table('products')->sole()->date_available));
        self::assertStringStartsWith('2026-03-04', string_value($special->date_start));
        self::assertStringStartsWith('2026-03-05', string_value($special->date_end));
    }

    /**
     * @return array<string, list<list<float|int|string|null>>>
     */
    private function relatedSheets(int $price, string $text, int $number): array
    {
        return [
            'Product'  => [['Product Id', 'Price'], [$this->product->id, $price]],
            'Image'    => [['Image', 'Sort Order'], [$text . '.jpg', $number]],
            'Seo Url'  => [['Keyword', 'Sort Order'], [$text . '-url', $number]],
            'Special'  => [['User Group Id', 'Price', 'Date Start', 'Date End'], [3, $number, ...self::DATES]],
            'Discount' => [['User Group Id', 'Price', 'Date Start', 'Date End'], [3, $number, ...self::DATES]],
        ];
    }

    /**
     * @return array<string, list<array<mixed>>>
     */
    private function storedRows(): array
    {
        $rows = [];
        foreach (['products', 'product_images', 'seo_urls', 'product_specials', 'product_discounts'] as $table) {
            $rows[$table] = array_values(DB::table($table)->orderBy('id')->get()->map(static fn (object $row): array => (array) $row)->all());
        }

        return $rows;
    }

    /**
     * @param array<string, float|int|string|null>  $values  header => value
     * @param array<string, array<string, string>>  $formats sheet => cell => number format
     */
    private function updateProduct(array $values, array $formats = []): ProductUpdateBatch
    {
        return $this->runDocument(self::EXCEL, [
            'Product' => [['Product Id', ...array_keys($values)], [$this->product->id, ...array_values($values)]],
        ], $formats);
    }

    /**
     * @param array<string, list<list<float|int|string|null>>> $sheets  sheet => rows, the first one with the headers
     * @param array<string, array<string, string>>             $formats sheet => cell => number format, only for an Excel file
     */
    private function runDocument(string $source_type, array $sheets, array $formats = []): ProductUpdateBatch
    {
        if ($source_type === self::EXCEL) {
            $this->saveSourceFile($sheets, $formats);
        } else {
            Sheets::shouldReceive('spreadsheet')->with('sheet-123')->andReturnSelf();
            Sheets::shouldReceive('sheetList')->once()->andReturn(array_keys($sheets));
            Sheets::shouldReceive('sheet')->times(count($sheets))->andReturnSelf();
            Sheets::shouldReceive('all')->times(count($sheets))->andReturn(...array_values($sheets));
        }

        $batch = ProductUpdateBatch::query()->create([
            'user_id'     => $this->user_id,
            'source_type' => $source_type,
            'source_name' => 'Numbers batch',
            'source_path' => self::SOURCE_PATH,
            'status'      => 'new',
            'options'     => ['spreadsheet_id' => 'sheet-123'],
        ]);

        (new ProcessProductUpdateBatchJob($batch->id))->handle();

        return $batch->refresh();
    }

    /**
     * @param array<string, list<list<float|int|string|null>>> $sheets
     * @param array<string, array<string, string>>             $formats
     */
    private function saveSourceFile(array $sheets, array $formats): void
    {
        $spreadsheet = new Spreadsheet();
        $spreadsheet->removeSheetByIndex(0);

        foreach ($sheets as $title => $rows) {
            $worksheet = $spreadsheet->createSheet()->setTitle($title)->fromArray($rows, null, 'A1', true);
            foreach ($formats[$title] ?? [] as $cell => $format) {
                $worksheet->getStyle($cell)->getNumberFormat()->setFormatCode($format);
            }
        }

        $full_path = Storage::disk('local')->path(self::SOURCE_PATH);
        File::ensureDirectoryExists(dirname($full_path));
        (new Xlsx($spreadsheet))->save($full_path);
        $spreadsheet->disconnectWorksheets();
    }

    private function createBoundProduct(string $model, int $external_product_id): Product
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
            'ean'                    => 'EAN-' . $model,
            'quantity'               => 1,
            'minimum'                => 1,
            'price'                  => 10,
            'is_active'              => true,
        ]);
        ProductShop::query()->create([
            'product_import_batch_id' => $this->import_batch_id,
            'product_id'              => $product->id,
            'shop_id'                 => $this->shop_id,
            'external_product_id'     => $external_product_id,
        ]);

        return $product;
    }
}
