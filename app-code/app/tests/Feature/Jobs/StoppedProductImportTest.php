<?php

declare(strict_types=1);

namespace Tests\Feature\Jobs;

use App\Enums\Product\Import\ProductImportBatchesSourceTypeEnum;
use App\Jobs\ProcessProductImportBatchJob;
use App\Models\Categories\CategoryProduct;
use App\Models\Products\Imports\ProductImportBatch;
use App\Models\Products\Imports\ProductImportItem;
use App\Models\Products\Product;
use App\Models\Products\ProductToAttribute;
use App\Models\Products\ProductToManufacturerBrand;
use App\Models\Shops\Shop;
use App\Models\Users\User;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Queue\TimeoutExceededException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use RuntimeException;
use Tests\Concerns\RunsAbandonedJobs;
use Tests\Concerns\RunsApplicationMigrations;
use Tests\TestCase;

class StoppedProductImportTest extends TestCase
{
    use RunsAbandonedJobs;
    use RunsApplicationMigrations;

    private const string SOURCE_PATH = 'upload/excel/import.xlsx';

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
        $this->runApplicationMigrations();
    }

    public function test_an_import_stopped_in_the_middle_fails_the_rows_without_a_result(): void
    {
        $batch       = $this->createBatch(['successed', 'new', 'new']);
        $row_updates = 0;
        DB::listen(static function (QueryExecuted $query) use (&$row_updates): void {
            $row_updates += (int) str_starts_with($query->sql, 'update "' . DB::getTablePrefix() . 'product_import_items"');
        });

        $this->makeJob($batch)->failed(new TimeoutExceededException('The job has timed out.'));

        self::assertSame(1, $row_updates);
        $this->assertStoppedImport($batch, 'partial_failed', ['successed', 'failed', 'failed']);
        $content = (string) Storage::disk('local')->get((string) $batch->getErrorLogPath());
        self::assertStringContainsString('failed_rows: 2', $content);
        self::assertStringContainsString('row=3 source=' . self::SOURCE_PATH . ' message=The import was stopped', $content);
    }

    public function test_an_abandoned_import_without_a_finished_row_fails(): void
    {
        $batch = $this->createBatch(['new', 'new']);

        $this->runAbandonedJob($this->makeJob($batch));

        $this->assertStoppedImport($batch, 'failed', ['failed', 'failed']);
    }

    public function test_an_import_stopped_before_its_rows_were_stored_fails(): void
    {
        $batch = $this->createBatch([]);

        $this->runAbandonedJob($this->makeJob($batch));

        $batch->refresh();
        self::assertSame('failed', $batch->status);
        self::assertNotNull($batch->finished_at);
        self::assertNotNull($batch->getOption('prepare_finished_at'));
        self::assertStringContainsString('The import was stopped', string_value($batch->getOption('last_error')));
        self::assertNotNull($batch->getErrorLogPath());
    }

    public function test_an_abandoned_import_whose_rows_are_all_finished_is_completed(): void
    {
        $batch = $this->createBatch(['successed', 'successed']);

        $this->runAbandonedJob($this->makeJob($batch));

        $batch->refresh();
        self::assertSame('completed', $batch->status);
        self::assertSame(2, (int) $batch->total_items);
        self::assertSame(0, (int) $batch->failed_items);
        self::assertNotNull($batch->finished_at);
        self::assertNull($batch->getOption('last_error'));
        self::assertNull($batch->getErrorLogPath());
    }

    public function test_an_earlier_row_error_stays_when_every_row_is_finished(): void
    {
        $batch = $this->createBatch(['successed', 'failed']);

        $this->runAbandonedJob($this->makeJob($batch));

        $batch->refresh();
        self::assertSame('partial_failed', $batch->status);
        self::assertSame(1, (int) $batch->failed_items);
        self::assertSame('Earlier error', $batch->getOption('last_error'));
    }

    public function test_a_finished_import_does_not_change(): void
    {
        $batch  = $this->createBatch(['successed', 'new'], ['prepare_finished_at' => now()->toDateTimeString()]);
        $before = $batch->refresh()->getAttributes();

        $this->runAbandonedJob($this->makeJob($batch));

        self::assertSame($before, $batch->refresh()->getAttributes());
        self::assertSame(['successed', 'new'], $this->rowStatuses($batch));
    }

    public function test_an_unexpected_error_leaves_no_incomplete_product(): void
    {
        Schema::drop('product_images');

        $batch = $this->runImport(1);

        self::assertSame('failed', $batch->status);
        $this->assertRowLeftNoProduct();
    }

    public function test_a_row_that_cannot_be_saved_leaves_no_product(): void
    {
        ProductImportItem::updating(static function (ProductImportItem $item): void {
            if ($item->status === 'successed') {
                throw new RuntimeException('Row is not saved');
            }
        });

        $this->runImport(1);

        $this->assertRowLeftNoProduct();
        $item = ProductImportItem::query()->sole();
        self::assertSame('Row is not saved', $item->error_message);
        self::assertNull($item->getPayloadValue('product.product_id'));
    }

    public function test_an_unexpected_error_in_one_row_does_not_stop_the_other_rows(): void
    {
        $this->failRowsOfModels('MODEL-2');

        $batch = $this->runImport(3);

        self::assertSame(['successed', 'failed', 'successed'], $this->rowStatuses($batch));
        self::assertSame(['MODEL-1', 'MODEL-3'], Product::query()->orderBy('id')->pluck('model')->all());
        $failed_item = ProductImportItem::query()->where('status', 'failed')->sole();
        self::assertSame('MODEL-2 is not saved', $failed_item->error_message);
        self::assertNull($failed_item->product_id);
        self::assertNotNull($failed_item->processed_at);

        self::assertSame('partial_failed', $batch->status);
        self::assertSame(3, (int) $batch->total_items);
        self::assertSame(1, (int) $batch->failed_items);
        self::assertSame('MODEL-2 is not saved', $batch->getOption('last_error'));
        $content = (string) Storage::disk('local')->get((string) $batch->getErrorLogPath());
        self::assertStringContainsString('failed_rows: 1', $content);
        self::assertStringContainsString('row=3 source=' . self::SOURCE_PATH . ' message=MODEL-2 is not saved', $content);
    }

    public function test_an_unexpected_error_in_every_row_fails_each_row_with_its_own_message(): void
    {
        $this->failRowsOfModels('MODEL-1', 'MODEL-2', 'MODEL-3');

        $batch = $this->runImport(3);

        self::assertSame(['failed', 'failed', 'failed'], $this->rowStatuses($batch));
        self::assertSame(
            ['MODEL-1 is not saved', 'MODEL-2 is not saved', 'MODEL-3 is not saved'],
            ProductImportItem::query()->orderBy('id')->pluck('error_message')->all(),
        );
        self::assertSame(0, Product::query()->count());
        self::assertSame('failed', $batch->status);
        self::assertSame(3, (int) $batch->failed_items);
        $content = (string) Storage::disk('local')->get((string) $batch->getErrorLogPath());
        self::assertStringContainsString('failed_rows: 3', $content);
    }

    public function test_a_row_after_a_failed_row_gets_the_new_catalog_entities_of_both(): void
    {
        $this->failRowsOfModels('MODEL-1');

        $batch = $this->runImport(2, true);

        self::assertSame(['failed', 'successed'], $this->rowStatuses($batch));
        $product_id = Product::query()->sole()->id;
        $links      = ProductToManufacturerBrand::query()->where('product_id', $product_id)->sole();
        self::assertSame(['New category'], $this->descriptionNames('category', CategoryProduct::getUniqueCategoryIdsByProductId($product_id)));
        self::assertSame(['New attribute'], $this->descriptionNames('attribute', ProductToAttribute::getUniqueAttributeIdsByProductId($product_id)));
        self::assertSame(['New manufacturer'], $this->descriptionNames('manufacturer', [$links->manufacturer_id]));
        self::assertSame(['New brand'], $this->descriptionNames('brand', [$links->brand_id]));
    }

    public function test_a_row_is_stored_together_with_its_queued_binding(): void
    {
        config(['queue.default' => 'database']);
        $outer_level = DB::transactionLevel();
        $levels      = [];
        DB::listen(static function (QueryExecuted $query) use (&$levels): void {
            if (str_starts_with($query->sql, 'insert into "' . DB::getTablePrefix() . 'jobs"')) {
                $levels[] = DB::transactionLevel();
            }
        });

        $batch = $this->runImport(2);

        self::assertSame('completed', $batch->status);
        self::assertSame(2, DB::table('jobs')->count());
        self::assertCount(2, $levels);
        self::assertGreaterThan($outer_level, min($levels));
    }

    public function test_a_binding_that_cannot_be_queued_keeps_the_rows(): void
    {
        config(['queue.default' => 'database']);
        Schema::drop('jobs');

        $batch = $this->runImport(2);

        self::assertSame('completed', $batch->status);
        self::assertSame(['successed', 'successed'], $this->rowStatuses($batch));
        self::assertSame(2, Product::query()->count());
    }

    public function test_a_stopped_import_reports_the_rows_without_a_product_too(): void
    {
        $error_file = null;
        ProductImportItem::updated(function (ProductImportItem $item) use (&$error_file): void {
            // The worker is stopped after the first product.
            if ($error_file === null) {
                $batch = ProductImportBatch::query()->findOrFail($item->product_import_batch_id);
                $this->makeJob($batch)->failed(new TimeoutExceededException('The job has timed out.'));
                $batch->refresh();
                $error_file = (string) Storage::disk('local')->get((string) $batch->getErrorLogPath());

                self::assertSame(['partial_failed', 2], [$batch->status, (int) $batch->failed_items]);
                self::assertNull($batch->getOption('rows_without_product'));
                self::assertNotNull($batch->getOption('prepare_finished_at'));
            }
        });

        $this->runImport(2, extra_images: 1);

        self::assertStringContainsString('sheet=Image row=4 source=' . self::SOURCE_PATH . ' message=Image, row 4: ', (string) $error_file);
        self::assertStringContainsString('row=3 source=' . self::SOURCE_PATH . ' message=The import was stopped', (string) $error_file);
        self::assertStringContainsString('failed_rows: 2', (string) $error_file);
    }

    /**
     * The error comes last in the transaction of a row, after its product and catalog entities were created.
     */
    private function failRowsOfModels(string ...$models): void
    {
        ProductImportItem::updating(static function (ProductImportItem $item) use ($models): void {
            $model = string_value($item->getPayloadValue('product.model'));

            if ($item->status === 'successed' && in_array($model, $models, true)) {
                throw new RuntimeException($model . ' is not saved');
            }
        });
    }

    /**
     * Only names of entities that exist themselves.
     *
     * @param  array<mixed> $ids
     * @return array<mixed>
     */
    private function descriptionNames(string $entity, array $ids): array
    {
        $table        = Str::plural($entity);
        $descriptions = $entity . '_descriptions';

        return DB::table($table)
            ->join($descriptions, $descriptions . '.' . $entity . '_id', '=', $table . '.id')
            ->whereIn($table . '.id', $ids)
            ->pluck($descriptions . '.name')
            ->all();
    }

    private function assertRowLeftNoProduct(): void
    {
        self::assertSame(0, Product::query()->count());
        $item = ProductImportItem::query()->sole();
        self::assertSame('failed', $item->status);
        self::assertNotNull($item->error_message);
        self::assertNull($item->product_id);
    }

    /**
     * @param list<string> $row_statuses
     */
    private function assertStoppedImport(ProductImportBatch $batch, string $status, array $row_statuses): void
    {
        $batch->refresh();
        self::assertSame($status, $batch->status);
        self::assertSame($row_statuses, $this->rowStatuses($batch));
        self::assertSame(count($row_statuses), (int) $batch->total_items);
        self::assertSame(count(array_keys($row_statuses, 'failed', true)), (int) $batch->failed_items);
        self::assertNotNull($batch->finished_at);
        self::assertNotNull($batch->getOption('prepare_finished_at'));
        self::assertStringContainsString('The import was stopped', string_value($batch->getOption('last_error')));
        self::assertNotNull($batch->getErrorLogPath());

        foreach (ProductImportItem::query()->where('status', 'failed')->get() as $item) {
            self::assertStringContainsString('The import was stopped', (string) $item->error_message);
            self::assertNotNull($item->processed_at);
        }
    }

    /**
     * @return array<mixed>
     */
    private function rowStatuses(ProductImportBatch $batch): array
    {
        return ProductImportItem::query()
            ->where('product_import_batch_id', $batch->id)
            ->orderBy('id')
            ->pluck('status')
            ->all();
    }

    private function makeJob(ProductImportBatch $batch): ProcessProductImportBatchJob
    {
        return new ProcessProductImportBatchJob((int) $batch->id);
    }

    /**
     * @param list<string>         $row_statuses
     * @param array<string, mixed> $options
     */
    private function createBatch(array $row_statuses, array $options = [], string $status = 'processing'): ProductImportBatch
    {
        $batch = ProductImportBatch::query()->create([
            'user_id' => User::query()->create([
                'name'      => 'Batch Owner',
                'email'     => 'batch-owner@example.test',
                'password'  => 'password',
                'is_active' => true,
            ])->id,
            'source_type' => ProductImportBatchesSourceTypeEnum::EXCEL_FILE->value,
            'source_name' => 'Import',
            'source_path' => self::SOURCE_PATH,
            'status'      => $status,
            'options'     => $options,
        ]);

        foreach ($row_statuses as $index => $row_status) {
            ProductImportItem::query()->create([
                'product_import_batch_id' => $batch->id,
                'payload'                 => [
                    'product'     => ['shop_id' => 7],
                    'source_meta' => ['row_number' => $index + 2, 'path' => self::SOURCE_PATH],
                ],
                'status'        => $row_status,
                'error_message' => $row_status === 'failed' ? 'Earlier error' : null,
            ]);
        }

        return $batch;
    }

    private function runImport(int $rows, bool $with_new_catalog_entities = false, int $extra_images = 0): ProductImportBatch
    {
        $shop_id = Shop::query()->create([
            'name'      => 'Shop',
            'type'      => 'opencart 4',
            'base_url'  => 'https://shop.example.test',
            'is_active' => true,
        ])->id;
        $indexes = range(1, $rows);
        // The same new entities in every row.
        $entity_rows = $with_new_catalog_entities ? $rows : 0;
        $links       = $with_new_catalog_entities ? ['New manufacturer', 'New brand'] : ['', ''];

        $this->saveSourceFile([
            'Product'           => [['Model', 'Shop Id', 'Manufacturer', 'Brand'], ...array_map(static fn (int $index): array => ['MODEL-' . $index, $shop_id, ...$links], $indexes)],
            'Description'       => [['Name'], ...array_map(static fn (int $index): array => ['Name ' . $index], $indexes)],
            'Image'             => [['Image'], ...array_map(static fn (int $index): array => ['image-' . $index . '.jpg'], range(1, $rows + $extra_images))],
            'Product Category'  => [['Category Name'], ...array_fill(0, $entity_rows, ['New category'])],
            'Product Attribute' => [['Attribute Name', 'Attribute Text'], ...array_fill(0, $entity_rows, ['New attribute', 'Text'])],
            'Seo Url'           => [['Keyword']],
            'Special'           => [['Price']],
            'Discount'          => [['Price']],
        ]);

        $batch = $this->createBatch([], [], 'new');
        $this->makeJob($batch)->handle();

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
}
