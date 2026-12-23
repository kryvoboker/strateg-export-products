<?php

declare(strict_types=1);

namespace Tests\Feature\Jobs;

use App\Enums\Product\Delete\ProductDeleteBatchesSourceTypeEnum;
use App\Enums\Product\Import\ProductImportBatchesSourceTypeEnum;
use App\Enums\Product\Update\ProductUpdateBatchesSourceTypeEnum;
use App\Jobs\ProcessProductDeleteBatchJob;
use App\Jobs\ProcessProductImportBatchJob;
use App\Jobs\ProcessProductUpdateBatchJob;
use App\Models\Products\Deletes\ProductDeleteBatch;
use App\Models\Products\Imports\ProductImportBatch;
use App\Models\Products\Imports\ProductImportItem;
use App\Models\Products\Product;
use App\Models\Products\Updates\ProductUpdateBatch;
use App\Models\Users\User;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Concerns\RunsApplicationMigrations;
use Tests\TestCase;

class ProductBatchJobsErrorAuditTest extends TestCase
{
    use RunsApplicationMigrations;

    private const string SOURCE_PATH = 'upload/excel/batch.xlsx';

    private const int UNKNOWN_PRODUCT_ID = 999;

    private int $user_id;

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
    }

    public function test_import_batch_without_failed_rows_is_completed_without_an_error_file(): void
    {
        $batch = ProductImportBatch::query()->create([
            'user_id'     => $this->user_id,
            'source_type' => ProductImportBatchesSourceTypeEnum::ADMIN_PANEL->value,
            'source_name' => 'Manual import',
            'status'      => 'new',
            'options'     => ['raw_data' => ['admin_model' => 'MODEL-1', 'admin_quantity' => 1, 'admin_price' => 10]],
        ]);

        (new ProcessProductImportBatchJob((int) $batch->id))->handle();

        $this->assertCompletedWithoutErrorFile($batch->refresh());
    }

    public function test_import_batch_that_stops_on_an_error_is_failed_with_an_error_file(): void
    {
        $batch = ProductImportBatch::query()->create([
            'user_id'     => $this->user_id,
            'source_type' => ProductImportBatchesSourceTypeEnum::EXCEL_FILE->value,
            'source_name' => 'Missing file',
            'source_path' => 'upload/excel/missing.xlsx',
            'status'      => 'new',
            'options'     => [],
        ]);

        (new ProcessProductImportBatchJob((int) $batch->id))->handle();

        $batch->refresh();
        self::assertSame('failed', $batch->status);
        self::assertSame(1, (int) $batch->failed_items);
        self::assertSame('Source file does not exist: upload/excel/missing.xlsx', $batch->getOption('last_error'));
        self::assertStringContainsString(
            'exception_message: Source file does not exist: upload/excel/missing.xlsx',
            $this->errorFileContent($batch),
        );
    }

    public function test_import_batch_with_some_failed_rows_is_partly_failed_with_an_error_file(): void
    {
        $batch = $this->runImportWithAttributeTexts(['Black|64 GB', 'Black']);

        $failed_item = ProductImportItem::query()->where('status', 'failed')->sole();

        self::assertSame('partial_failed', $batch->status);
        self::assertSame(2, (int) $batch->total_items);
        self::assertSame(1, (int) $batch->failed_items);
        self::assertSame(1, $batch->getOption('prepare_failed_rows'));
        self::assertSame($failed_item->error_message, $batch->getOption('last_error'));

        $content = $this->errorFileContent($batch);
        self::assertStringContainsString('failed_rows: 1', $content);
        self::assertStringContainsString('item_id=' . $failed_item->id . ' ', $content);
        self::assertStringContainsString('row=3 source=' . self::SOURCE_PATH . ' message=Invalid product attribute mapping', $content);
    }

    public function test_import_batch_where_every_row_fails_is_failed_with_an_error_file(): void
    {
        $batch = $this->runImportWithAttributeTexts(['Red', 'Black']);

        self::assertSame('failed', $batch->status);
        self::assertSame(2, (int) $batch->total_items);
        self::assertSame(2, (int) $batch->failed_items);
        $last_error = $batch->getOption('last_error');
        self::assertIsString($last_error);
        self::assertStringContainsString('Invalid product attribute mapping', $last_error);
        self::assertStringContainsString('failed_rows: 2', $this->errorFileContent($batch));
    }

    /**
     * @param class-string<ProductUpdateBatch>|class-string<ProductDeleteBatch>                     $batch_class
     * @param class-string<ProcessProductUpdateBatchJob>|class-string<ProcessProductDeleteBatchJob> $job_class
     */
    #[DataProvider('documentBatchProvider')]
    public function test_document_batch_without_failed_rows_is_completed_without_an_error_file(string $batch_class, string $job_class): void
    {
        $batch = $this->createDocumentBatch($batch_class, [$this->createProductId()]);

        (new $job_class((int) $batch->id))->handle();

        $this->assertCompletedWithoutErrorFile($batch->refresh());
    }

    /**
     * @param class-string<ProductUpdateBatch>|class-string<ProductDeleteBatch>                     $batch_class
     * @param class-string<ProcessProductUpdateBatchJob>|class-string<ProcessProductDeleteBatchJob> $job_class
     */
    #[DataProvider('documentBatchProvider')]
    public function test_document_batch_with_some_failed_rows_is_partly_failed_with_an_error_file(string $batch_class, string $job_class): void
    {
        $batch = $this->createDocumentBatch($batch_class, [$this->createProductId(), self::UNKNOWN_PRODUCT_ID]);

        (new $job_class((int) $batch->id))->handle();

        $batch->refresh();
        self::assertSame('partial_failed', $batch->status);
        self::assertSame(1, (int) $batch->failed_items);
        self::assertSame('Product not found by product_id', $batch->getOption('last_error'));

        $content = $this->errorFileContent($batch);
        self::assertStringContainsString('batch_id: ' . $batch->id, $content);
        self::assertStringContainsString('source_name: Document batch', $content);
        self::assertStringContainsString('failed_rows: 1', $content);
        self::assertStringContainsString('message=Product not found by product_id', $content);
    }

    /**
     * @param class-string<ProductUpdateBatch>|class-string<ProductDeleteBatch>                     $batch_class
     * @param class-string<ProcessProductUpdateBatchJob>|class-string<ProcessProductDeleteBatchJob> $job_class
     */
    #[DataProvider('documentBatchProvider')]
    public function test_document_batch_keeps_its_result_when_the_error_file_cannot_be_written(string $batch_class, string $job_class): void
    {
        $batch = $this->createDocumentBatch($batch_class, [$this->createProductId(), self::UNKNOWN_PRODUCT_ID]);
        // A file in place of the directory makes the write fail.
        Storage::disk('local')->put('logs', 'not a directory');

        (new $job_class((int) $batch->id))->handle();

        $batch->refresh();
        self::assertSame('partial_failed', $batch->status);
        self::assertSame('Product not found by product_id', $batch->getOption('last_error'));
        self::assertNull($batch->getErrorLogPath());
    }

    /**
     * @return iterable<string, array{class-string, class-string}>
     */
    public static function documentBatchProvider(): iterable
    {
        yield 'update' => [ProductUpdateBatch::class, ProcessProductUpdateBatchJob::class];
        yield 'delete' => [ProductDeleteBatch::class, ProcessProductDeleteBatchJob::class];
    }

    private function assertCompletedWithoutErrorFile(ProductImportBatch|ProductUpdateBatch|ProductDeleteBatch $batch): void
    {
        self::assertNull($batch->getOption('last_error'));
        self::assertSame('completed', $batch->status);
        self::assertSame(1, (int) $batch->total_items);
        self::assertSame(0, (int) $batch->failed_items);
        self::assertNull($batch->getErrorLogPath());
        self::assertSame([], Storage::disk('local')->allFiles('logs'));
    }

    private function errorFileContent(ProductImportBatch|ProductUpdateBatch|ProductDeleteBatch $batch): string
    {
        $path = $batch->getErrorLogPath();

        self::assertNotNull($path);
        Storage::disk('local')->assertExists($path);

        return (string) Storage::disk('local')->get($path);
    }

    /**
     * @param class-string<ProductUpdateBatch>|class-string<ProductDeleteBatch> $batch_class
     * @param list<int>                                                         $product_ids
     */
    private function createDocumentBatch(string $batch_class, array $product_ids): ProductUpdateBatch|ProductDeleteBatch
    {
        $this->saveSourceFile([
            'Product' => [
                ['Product Id'],
                ...array_map(static fn (int $product_id): array => [$product_id], $product_ids),
            ],
        ]);

        return $batch_class::query()->create([
            'user_id'     => $this->user_id,
            'source_type' => $batch_class === ProductUpdateBatch::class
                ? ProductUpdateBatchesSourceTypeEnum::EXCEL_FILE->value
                : ProductDeleteBatchesSourceTypeEnum::EXCEL_FILE->value,
            'source_name' => 'Document batch',
            'source_path' => self::SOURCE_PATH,
            'status'      => 'new',
            'options'     => [],
        ]);
    }

    /**
     * @param list<string> $attribute_texts one import row per text; the attribute name always has two parts
     */
    private function runImportWithAttributeTexts(array $attribute_texts): ProductImportBatch
    {
        $this->saveSourceFile([
            'Product'           => [['Model'], ...array_map(static fn (int $index): array => ['MODEL-' . $index], array_keys($attribute_texts))],
            'Description'       => [['Name']],
            'Image'             => [['Image']],
            'Product Category'  => [['Category Name']],
            'Product Attribute' => [['Attribute Name', 'Attribute Text'], ...array_map(static fn (string $text): array => ['Color|Memory', $text], $attribute_texts)],
            'Seo Url'           => [['Keyword']],
            'Special'           => [['Price']],
            'Discount'          => [['Price']],
        ]);

        $batch = ProductImportBatch::query()->create([
            'user_id'     => $this->user_id,
            'source_type' => ProductImportBatchesSourceTypeEnum::EXCEL_FILE->value,
            'source_name' => 'Attribute pairs',
            'source_path' => self::SOURCE_PATH,
            'status'      => 'new',
            'options'     => [],
        ]);

        (new ProcessProductImportBatchJob((int) $batch->id))->handle();

        return $batch->refresh();
    }

    /**
     * @param array<string, list<list<int|string>>> $sheets
     */
    private function saveSourceFile(array $sheets): void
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
    }

    private function createProductId(): int
    {
        $import_batch = ProductImportBatch::query()->create(['user_id' => $this->user_id, 'status' => 'completed']);
        $import_item  = ProductImportItem::query()->create([
            'product_import_batch_id' => $import_batch->getKey(),
            'payload'                 => [],
            'status'                  => 'successed',
        ]);

        return Product::query()->create([
            'product_import_item_id' => $import_item->getKey(),
            'family_ulid'            => '01HFAMILYULID00000000000001',
            'model'                  => 'MODEL-1',
            'quantity'               => 1,
            'minimum'                => 1,
            'price'                  => 10,
            'is_active'              => true,
        ])->id;
    }
}
