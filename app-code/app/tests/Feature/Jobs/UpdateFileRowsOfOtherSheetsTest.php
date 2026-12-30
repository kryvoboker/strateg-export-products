<?php

declare(strict_types=1);

namespace Tests\Feature\Jobs;

use App\Enums\Product\Update\ProductUpdateBatchesSourceTypeEnum;
use App\Jobs\ProcessProductUpdateBatchJob;
use App\Models\Products\Imports\ProductImportItem;
use App\Models\Products\Product;
use App\Models\Products\ProductBackups;
use App\Models\Products\ProductDescription;
use App\Models\Products\ProductShop;
use App\Models\Products\Updates\ProductUpdateBatch;
use App\Models\Products\Updates\ProductUpdateItem;
use App\Services\Products\ProductUpdateQueueService;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PHPUnit\Framework\Attributes\DataProvider;
use Revolution\Google\Sheets\Facades\Sheets;
use Tests\Concerns\PreparesProductUpdates;
use Tests\Concerns\RunsApplicationMigrations;
use Tests\TestCase;

/**
 * A row of the other sheets belongs to the product in the same row of the sheet Product. It is applied to that product or reported.
 */
class UpdateFileRowsOfOtherSheetsTest extends TestCase
{
    use PreparesProductUpdates;
    use RunsApplicationMigrations;

    private const string EXCEL = ProductUpdateBatchesSourceTypeEnum::EXCEL_FILE->value;

    private const string GOOGLE = ProductUpdateBatchesSourceTypeEnum::GOOGLE_SHEET->value;

    private const string SOURCE_PATH = 'upload/excel/update.xlsx';

    /** Columns and a filled row of every sheet other than Product */
    private const array FILLED_ROWS = [
        'Description'       => [['Name'], ['Lost']],
        'Image'             => [['Image'], ['lost.jpg']],
        'Product Category'  => [['Category Name'], ['Lost']],
        'Product Attribute' => [['Attribute Name', 'Attribute Text'], ['Color', 'Lost']],
        'Seo Url'           => [['Keyword'], ['lost']],
        'Special'           => [['Price'], [5]],
        'Discount'          => [['Price', 'Quantity'], [5, 2]],
    ];

    /** @var array<int, Product> By number: 1, 2 and 3 */
    private array $products;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
        $this->runApplicationMigrations();
        $this->createProductInShop(['uk' => true, 'en' => true]);
        $this->products = [1 => $this->product, 2 => $this->createProduct(2), 3 => $this->createProduct(3)];

        foreach ($this->products as $number => $product) {
            ProductDescription::query()->create(['product_id' => $product->id, 'shop_language_id' => $this->language_ids['uk'], 'name' => "Old $number"]);
        }
    }

    #[DataProvider('sourceProvider')]
    public function test_a_sheet_in_another_order_changes_no_product(string $source_type): void
    {
        $batch = $this->runDocument([
            'Product'     => $this->productRows(1, 2),
            'Description' => [['Product Id', 'Name'], [$this->id(2), 'New 2'], [$this->id(1), 'New 1']],
            'Special'     => [['Price'], [5], [6]],
        ], $source_type);

        self::assertSame(['Old 1', 'Old 2'], [$this->nameOf(1), $this->nameOf(2)]);
        self::assertSame('failed', $batch->status);
        self::assertSame(['SKU', 'SKU'], [$this->skuOf(1), $this->skuOf(2)]);
        self::assertDatabaseCount('product_specials', 0);
        self::assertSame(0, ProductBackups::query()->count());
        self::assertSame([
            sprintf('Row 2: the sheet Product has product %d, but the Product Id is "%d" in Description', $this->id(1), $this->id(2)),
            sprintf('Row 3: the sheet Product has product %d, but the Product Id is "%d" in Description', $this->id(2), $this->id(1)),
        ], $this->messages());
    }

    public function test_one_contradicting_row_does_not_stop_the_other_rows(): void
    {
        $batch = $this->runDocument([
            'Product'  => $this->productRows(1, 2, 3),
            'Discount' => [['Product Id', 'Price', 'Quantity'], [$this->id(1), 5, 2], [$this->id(3), 6, 2], [$this->id(3), 7, 2]],
        ]);

        $this->assertResult($batch, 'partial_failed', 3, 1);
        self::assertSame(['NEW', 'SKU', 'NEW'], [$this->skuOf(1), $this->skuOf(2), $this->skuOf(3)]);
        self::assertDatabaseHas('product_discounts', ['product_id' => $this->id(1), 'price' => 5]);
        self::assertDatabaseHas('product_discounts', ['product_id' => $this->id(3), 'price' => 7]);
        self::assertDatabaseCount('product_discounts', 2);
        self::assertStringContainsString('in Discount', $this->messages()[0]);
    }

    public function test_one_message_names_every_contradicting_sheet(): void
    {
        $this->runDocument([
            'Product'     => $this->productRows(1),
            'Description' => [['Product Id', 'Name'], [$this->id(2), 'New 2']],
            'Image'       => [['Product Id', 'Image'], [$this->id(3), 'new-3.jpg']],
        ]);

        self::assertSame(
            [sprintf('Row 2: the sheet Product has product %d, but the Product Id is "%d" in Description, "%d" in Image', $this->id(1), $this->id(2), $this->id(3))],
            $this->messages(),
        );
    }

    #[DataProvider('ownerProvider')]
    public function test_the_id_is_compared_with_the_product_found_by_its_model(int $owner, string $status, int $specials): void
    {
        $batch = $this->runDocument([
            'Product' => [['Model', 'Shop Id', 'SKU'], ['MODEL', $this->shop_id, 'NEW']],
            'Special' => [['Product Id', 'Price'], [$this->id($owner), 5]],
        ]);

        self::assertSame($status, $batch->status);
        self::assertDatabaseCount('product_specials', $specials);
    }

    /**
     * @return iterable<string, array{int, string, int}>
     */
    public static function ownerProvider(): iterable
    {
        yield 'the same product' => [1, 'completed', 1];
        yield 'another product' => [2, 'failed', 0];
    }

    /**
     * A Google Sheet gives the text as it is. Excel would save `1.0` as the number 1.
     */
    #[DataProvider('acceptedIdProvider')]
    public function test_the_same_id_in_another_spelling_and_an_empty_id_are_accepted(string $format): void
    {
        $batch = $this->runDocument([
            'Product'     => $this->productRows(1),
            'Description' => [['Product Id', 'Name'], [sprintf($format, $this->id(1)), 'New 1']],
        ], self::GOOGLE);

        self::assertSame('completed', $batch->status);
        self::assertSame('New 1', $this->nameOf(1));
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function acceptedIdProvider(): iterable
    {
        yield 'decimal zero' => ['%d.0'];
        yield 'leading zeros' => ['00%d'];
        yield 'spaces' => [' %d '];
        yield 'empty' => [''];
        yield 'Latin x' => ['x'];
        yield 'Cyrillic x' => ['Х'];
    }

    public function test_a_sheet_without_the_column_product_id_is_linked_by_the_row_number(): void
    {
        $batch = $this->runDocument(['Product' => $this->productRows(1, 2), 'Description' => [['Name'], ['New 1'], ['New 2']]]);

        self::assertSame('completed', $batch->status);
        self::assertSame(['New 1', 'New 2'], [$this->nameOf(1), $this->nameOf(2)]);
    }

    public function test_a_row_with_only_the_id_of_another_product_is_not_checked(): void
    {
        $batch = $this->runDocument(['Product' => $this->productRows(1), 'Description' => [['Product Id', 'Name'], [$this->id(2), null]]]);

        self::assertSame('completed', $batch->status);
        self::assertSame(['NEW', 'Old 1'], [$this->skuOf(1), $this->nameOf(1)]);
    }

    public function test_a_product_in_several_rows_gets_the_text_of_each_row(): void
    {
        $batch = $this->runDocument([
            'Product'     => $this->productRows(1, 1),
            'Description' => [['Product Id', 'Name', 'Language Code'], [$this->id(1), 'New uk', 'uk'], [$this->id(1), 'New en', 'en']],
        ]);

        $this->assertResult($batch, 'completed', 2, 0);
        self::assertSame(['uk' => 'New uk', 'en' => 'New en'], $this->localNames());
    }

    #[DataProvider('sourceProvider')]
    public function test_a_row_below_the_last_product_is_reported(string $source_type): void
    {
        $batch = $this->runDocument(['Product' => $this->productRows(1), 'Description' => [['Name'], ['New 1'], ['Lost']]], $source_type);

        $this->assertResult($batch, 'partial_failed', 2, 1);
        self::assertSame('New 1', $this->nameOf(1));
        self::assertSame(['Description 3'], $this->reportedRows($batch));
        self::assertSame(['Description, row 3: the sheet Product has no product in this row'], $this->messages());
    }

    #[DataProvider('sheetProvider')]
    public function test_a_row_without_a_product_is_reported_in_every_sheet(string $sheet): void
    {
        [$columns, $row] = self::FILLED_ROWS[$sheet];

        $batch = $this->runDocument(['Product' => $this->productRows(1), $sheet => [$columns, [null], $row]]);

        $this->assertResult($batch, 'partial_failed', 2, 1);
        self::assertSame('NEW', $this->skuOf(1));
        self::assertSame(["$sheet 3"], $this->reportedRows($batch));
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function sheetProvider(): iterable
    {
        foreach (array_keys(self::FILLED_ROWS) as $sheet) {
            yield $sheet => [$sheet];
        }
    }

    public function test_each_sheet_of_one_row_is_reported_on_its_own(): void
    {
        $batch = $this->runDocument([
            'Product'     => $this->productRows(1),
            'Description' => [['Name'], [null], [null], [null], ['Lost']],
            'Image'       => [['Image'], [null], [null], [null], ['lost.jpg']],
        ]);

        $this->assertResult($batch, 'partial_failed', 3, 2);
        self::assertSame(['Description 5', 'Image 5'], $this->reportedRows($batch));
    }

    public function test_an_empty_product_row_between_products_is_reported(): void
    {
        $batch = $this->runDocument([
            'Product'  => [['Product Id', 'SKU'], [$this->id(1), 'NEW'], [null, null], [$this->id(2), 'NEW']],
            'Discount' => [['Price', 'Quantity'], [5, 2], [6, 2], [7, 2]],
        ]);

        $this->assertResult($batch, 'partial_failed', 3, 1);
        self::assertDatabaseHas('product_discounts', ['product_id' => $this->id(1), 'price' => 5]);
        self::assertDatabaseHas('product_discounts', ['product_id' => $this->id(2), 'price' => 7]);
        self::assertSame(['Discount 3'], $this->reportedRows($batch));
    }

    public function test_rows_without_data_are_not_reported(): void
    {
        $batch = $this->runDocument([
            'Product'     => $this->productRows(1),
            'Description' => [['Product Id', 'Name'], [$this->id(1), 'New 1'], [null, null], [null, '   '], [$this->id(2), null]],
        ]);

        $this->assertResult($batch, 'completed', 1, 0);
    }

    public function test_a_failed_product_row_is_recorded_once(): void
    {
        $batch = $this->runDocument([
            'Product'     => [['Product Id', 'SKU'], [999999, 'NEW'], [$this->id(1), 'NEW']],
            'Description' => [['Product Id', 'Name'], [999999, 'Lost'], [$this->id(1), 'New 1']],
        ]);

        $this->assertResult($batch, 'partial_failed', 2, 1);
        self::assertSame(['Product 2'], $this->reportedRows($batch));
        self::assertSame(['Product not found by product_id'], $this->messages());
    }

    public function test_only_products_are_sent_from_a_batch_with_a_reported_row(): void
    {
        Queue::fake();
        $this->fakeShop();
        $batch = $this->runDocument(['Product' => $this->productRows(1), 'Description' => [['Name'], ['New 1'], ['Lost']]]);
        self::assertSame(['Description 3'], $this->reportedRows($batch));

        $summary = app(ProductUpdateQueueService::class)->queueForUpdateBatches(
            ProductUpdateBatch::query()->whereKey($batch->id)->get(),
            [$this->shop_id],
        );
        $sent = ProductUpdateItem::query()->where('payload->operation', 'update')->sole();
        $this->runItem($sent);

        self::assertSame([1, 0], [$summary['updates_queued'], $summary['errors']]);
        self::assertSame($this->id(1), $sent->product_id);
        self::assertCount(1, $this->sentUpdates());
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function sourceProvider(): iterable
    {
        yield 'Excel' => [self::EXCEL];
        yield 'Google Sheet' => [self::GOOGLE];
    }

    /**
     * @return list<list<int|string>>  The header and a row for each product, which changes its SKU
     */
    private function productRows(int ...$numbers): array
    {
        return [['Product Id', 'SKU'], ...array_values(array_map(fn (int $number): array => [$this->id($number), 'NEW'], $numbers))];
    }

    /**
     * @param  array<string, list<list<int|string|null>>>  $sheets  Sheet => rows, the first one with the headers
     */
    private function runDocument(array $sheets, string $source_type = self::EXCEL): ProductUpdateBatch
    {
        if ($source_type === self::GOOGLE) {
            Sheets::shouldReceive('spreadsheet')->with('sheet-123')->andReturnSelf();
            Sheets::shouldReceive('sheetList')->andReturn(array_keys($sheets));
            Sheets::shouldReceive('sheet')->andReturnSelf();
            Sheets::shouldReceive('all')->andReturn(...array_values($sheets));
        } else {
            $this->saveSourceFile($sheets);
        }

        $batch = ProductUpdateBatch::query()->findOrFail($this->batch_id);
        $batch->update(['source_type' => $source_type, 'source_path' => self::SOURCE_PATH, 'options' => ['spreadsheet_id' => 'sheet-123']]);

        (new ProcessProductUpdateBatchJob($this->batch_id))->handle();

        return $batch->refresh();
    }

    /**
     * @param  array<string, list<list<int|string|null>>>  $sheets
     */
    private function saveSourceFile(array $sheets): void
    {
        $spreadsheet = new Spreadsheet();
        $spreadsheet->removeSheetByIndex(0);

        foreach ($sheets as $title => $rows) {
            $spreadsheet->createSheet()->setTitle($title)->fromArray($rows, null, 'A1', true);
        }

        $path = Storage::disk('local')->path(self::SOURCE_PATH);
        File::ensureDirectoryExists(dirname($path));
        (new Xlsx($spreadsheet))->save($path);
        $spreadsheet->disconnectWorksheets();
    }

    private function createProduct(int $number): Product
    {
        $binding = ProductShop::query()->where('product_id', $this->product->id)->sole();
        $product = $this->product->replicate()->fill([
            'product_import_item_id' => ProductImportItem::query()->create([
                'product_import_batch_id' => $binding->product_import_batch_id,
                'payload'                 => [],
                'status'                  => 'successed',
            ])->id,
            'family_ulid' => (string) Str::ulid(),
            'model'       => "MODEL-$number",
            'ean'         => "EAN-$number",
        ]);
        $product->save();
        $binding->replicate()->fill(['product_id' => $product->id, 'external_product_id' => 333 + $number])->save();

        return $product;
    }

    private function id(int $number): int
    {
        return $this->products[$number]->id;
    }

    private function skuOf(int $number): string
    {
        return (string) $this->products[$number]->refresh()->sku;
    }

    private function nameOf(int $number): string
    {
        return (string) ProductDescription::query()->where('product_id', $this->id($number))->sole()->name;
    }

    /**
     * @return list<string|null>
     */
    private function messages(): array
    {
        return array_values(ProductUpdateItem::query()->where('status', 'failed')->orderBy('id')->get()
            ->map(static fn (ProductUpdateItem $item): ?string => $item->error_message)->all());
    }

    /**
     * @return list<string>  Rows of the error file as "Discount 3"
     */
    private function reportedRows(ProductUpdateBatch $batch): array
    {
        $text = (string) Storage::disk('local')->get((string) $batch->getErrorLogPath());
        preg_match_all('/ sheet=(.+?) row=(\d+) source=/', $text, $matches, PREG_SET_ORDER);

        return array_map(static fn (array $match): string => "$match[1] $match[2]", $matches);
    }

    private function assertResult(ProductUpdateBatch $batch, string $status, int $total, int $failed): void
    {
        self::assertSame(
            [$status, $total, $total, $failed],
            [$batch->status, (int) $batch->total_items, (int) $batch->processed_items, (int) $batch->failed_items],
        );
    }
}
