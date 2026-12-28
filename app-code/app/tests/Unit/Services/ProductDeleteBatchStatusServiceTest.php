<?php

declare(strict_types=1);

namespace Tests\Unit\Services;

use App\Models\Products\Deletes\ProductDeleteBatch;
use App\Models\Products\Deletes\ProductDeleteItem;
use App\Services\Products\ProductDeleteBatchStatusService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ProductDeleteBatchStatusServiceTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
        Schema::create('product_delete_batches', static function (Blueprint $table): void {
            $table->id();
            $table->string('status', 100)->default('new');
            $table->unsignedInteger('total_items')->default(0);
            $table->unsignedInteger('processed_items')->default(0);
            $table->unsignedInteger('failed_items')->default(0);
            $table->json('options')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->timestamps();
        });
        Schema::create('product_delete_items', static function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('product_delete_batch_id');
            $table->unsignedBigInteger('product_id')->nullable();
            $table->json('payload')->nullable();
            $table->string('status', 100)->nullable();
            $table->text('error_message')->nullable();
            $table->timestamps();
        });
    }

    /**
     * @param  list<string>  $item_statuses
     */
    #[DataProvider('batchResults')]
    public function test_the_result_follows_from_the_items(array $item_statuses, string $status, int $processed, int $failed): void
    {
        $batch = $this->createBatch($item_statuses);

        $this->recalculate($batch);

        $in_progress = $status === 'processing';
        $total       = count($item_statuses);
        self::assertSame(
            [$status, $total, $processed, $failed],
            [$batch->status, (int) $batch->total_items, (int) $batch->processed_items, (int) $batch->failed_items],
        );
        self::assertSame($in_progress, $batch->finished_at === null);
        self::assertSame($in_progress ? 'processing' : 'finished', $batch->getOption('delete_state'));
        self::assertSame($in_progress, $batch->getOption('delete_finished_at') === null);
    }

    /**
     * @return iterable<string, array{list<string>, string, int, int}>
     */
    public static function batchResults(): iterable
    {
        yield 'all succeeded' => [['deleted', 'deleted'], 'completed', 2, 0];
        yield 'all failed' => [['failed', 'failed'], 'failed', 2, 2];
        yield 'some failed' => [['deleted', 'failed'], 'partial_failed', 2, 1];
        yield 'one in progress' => [['processing', 'deleted', 'failed'], 'processing', 2, 1];
    }

    public function test_it_keeps_the_stored_options(): void
    {
        $batch = $this->createBatch(['deleted'], ['options' => ['triggered_from' => 'catalog_products']]);

        $this->recalculate($batch);

        self::assertSame('catalog_products', $batch->getOption('triggered_from'));
    }

    public function test_a_batch_without_items_says_that_nothing_was_queued(): void
    {
        $batch = $this->createBatch([]);

        $this->recalculate($batch);

        self::assertSame(['failed', 0], [$batch->status, (int) $batch->total_items]);
        self::assertNotNull($batch->finished_at);
        self::assertSame('failed', $batch->getOption('delete_state'));
        self::assertSame('No delete items were queued', $batch->getOption('last_error'));
        self::assertStringContainsString('last_error: No delete items were queued', $this->errorFileContent($batch));
    }

    public function test_a_batch_with_only_new_items_keeps_its_error_file(): void
    {
        $batch = $this->createBatch(['new'], ['options' => ['last_error' => 'Earlier', 'error_log_path' => 'logs/earlier.log']]);

        $this->recalculate($batch);

        self::assertSame('processing', $batch->status);
        self::assertSame(['Earlier', 'logs/earlier.log'], [$batch->getOption('last_error'), $batch->getErrorLogPath()]);
    }

    public function test_it_ignores_an_unknown_batch(): void
    {
        app(ProductDeleteBatchStatusService::class)->recalculate(0);
        app(ProductDeleteBatchStatusService::class)->recalculate(404);

        self::assertSame(0, ProductDeleteBatch::query()->count());
    }

    public function test_a_partly_failed_batch_gets_a_file_with_the_failed_file_row(): void
    {
        $batch = $this->createBatch(['deleted']);
        $row   = ProductDeleteItem::query()->create([
            'product_delete_batch_id' => $batch->id,
            'payload'                 => ['operation' => 'prepare_delete', 'source_meta' => ['row_number' => 4]],
            'status'                  => 'failed',
            'error_message'           => 'Product was not found by unique values',
        ]);
        $item = $this->createFailedItem($batch, 7, 3, 'The shop refused the delete');

        $this->recalculate($batch);

        self::assertSame('partial_failed', $batch->status);
        self::assertSame('Product was not found by unique values', $batch->getOption('last_error'));
        $content = $this->errorFileContent($batch);
        self::assertStringContainsString('failed_rows: 2' . PHP_EOL, $content);
        self::assertStringContainsString("item_id={$row->id} product_id=- shop_id=- sheet=Product row=4 ", $content);
        self::assertStringContainsString("item_id={$item->id} product_id=7 shop_id=3 ", $content);
        self::assertStringContainsString('message=The shop refused the delete', $content);
    }

    public function test_a_failed_batch_gets_a_file_with_every_item(): void
    {
        $batch = $this->createBatch([]);
        $this->createFailedItem($batch, 7, 3, 'First problem');
        $this->createFailedItem($batch, 8, 4, 'Second problem');

        $this->recalculate($batch);

        self::assertSame('failed', $batch->status);
        self::assertSame('First problem', $batch->getOption('last_error'));
        self::assertMatchesRegularExpression(
            '/failed_rows: 2\s+#1 .*product_id=7 shop_id=3 .*First problem\s+#2 .*product_id=8 shop_id=4 .*Second problem/',
            $this->errorFileContent($batch),
        );
    }

    public function test_a_batch_with_items_in_progress_has_no_error_file_yet(): void
    {
        $batch = $this->createBatch(['processing']);
        $this->createFailedItem($batch, 7, 3, 'First problem');

        $this->recalculate($batch);

        self::assertNull($batch->getOption('last_error'));
        self::assertNull($batch->getErrorLogPath());
        self::assertSame([], Storage::disk('local')->allFiles('logs'));
    }

    public function test_a_retry_that_succeeds_removes_the_error_and_the_file(): void
    {
        $batch = $this->createBatch([]);
        $item  = $this->createFailedItem($batch, 7, 3, 'First problem');
        $this->recalculate($batch);
        $first_path = $batch->getErrorLogPath();
        self::assertNotNull($first_path);

        $item->update(['status' => 'processing', 'error_message' => null]);
        $this->recalculate($batch);
        self::assertSame($first_path, $batch->getErrorLogPath());

        $item->update(['status' => 'deleted']);
        $this->recalculate($batch);

        self::assertSame('completed', $batch->status);
        self::assertNull($batch->getOption('last_error'));
        self::assertNull($batch->getErrorLogPath());
        self::assertSame([], Storage::disk('local')->allFiles('logs'));
    }

    public function test_a_retry_that_fails_again_keeps_only_the_new_file(): void
    {
        $batch = $this->createBatch([]);
        $item  = $this->createFailedItem($batch, 7, 3, 'First problem');
        $this->createFailedItem($batch, 8, 3, 'Second problem');
        $this->recalculate($batch);

        $item->update(['status' => 'deleted', 'error_message' => null]);
        $this->recalculate($batch);

        $content = $this->errorFileContent($batch);
        self::assertStringNotContainsString('First problem', $content);
        self::assertStringContainsString('Second problem', $content);
        self::assertSame([$batch->getErrorLogPath()], Storage::disk('local')->allFiles('logs'));
    }

    public function test_a_file_that_cannot_be_written_does_not_change_the_result(): void
    {
        $batch = $this->createBatch(['deleted']);
        $this->createFailedItem($batch, 7, 3, 'First problem');
        // A file in place of the directory makes the write fail.
        Storage::disk('local')->put('logs', 'not a directory');

        $this->recalculate($batch);

        self::assertSame(['partial_failed', 2, 1], [$batch->status, (int) $batch->processed_items, (int) $batch->failed_items]);
        self::assertNotNull($batch->finished_at);
        self::assertSame('First problem', $batch->getOption('last_error'));
        self::assertNull($batch->getErrorLogPath());
    }

    public function test_the_number_of_queries_does_not_depend_on_the_number_of_failed_items(): void
    {
        self::assertSame($this->countQueries(1), $this->countQueries(5));
    }

    private function countQueries(int $failed_items): int
    {
        $batch = $this->createBatch([]);
        for ($index = 1; $index <= $failed_items; $index++) {
            $this->createFailedItem($batch, $index, 3, 'Problem');
        }
        DB::flushQueryLog();
        DB::enableQueryLog();

        $this->recalculate($batch);

        DB::disableQueryLog();
        self::assertStringContainsString("failed_rows: {$failed_items}" . PHP_EOL, $this->errorFileContent($batch));

        return count(DB::getQueryLog());
    }

    private function recalculate(ProductDeleteBatch $batch): void
    {
        app(ProductDeleteBatchStatusService::class)->recalculate((int) $batch->id);
        $batch->refresh();
    }

    private function createFailedItem(ProductDeleteBatch $batch, int $product_id, int $shop_id, string $message): ProductDeleteItem
    {
        return ProductDeleteItem::query()->create([
            'product_delete_batch_id' => $batch->id,
            'product_id'              => $product_id,
            'payload'                 => ['operation' => 'delete', 'shop_id' => $shop_id],
            'status'                  => 'failed',
            'error_message'           => $message,
        ]);
    }

    private function errorFileContent(ProductDeleteBatch $batch): string
    {
        $path = $batch->getErrorLogPath();
        self::assertNotNull($path);

        return (string) Storage::disk('local')->get($path);
    }

    /**
     * @param  list<string>  $item_statuses
     * @param  array<string, mixed>  $attributes
     */
    private function createBatch(array $item_statuses, array $attributes = []): ProductDeleteBatch
    {
        $batch = ProductDeleteBatch::query()->create(['status' => 'processing', 'options' => [], ...$attributes]);
        foreach ($item_statuses as $item_status) {
            ProductDeleteItem::query()->create([
                'product_delete_batch_id' => $batch->id,
                'payload'                 => ['operation' => 'delete'],
                'status'                  => $item_status,
            ]);
        }

        return $batch;
    }
}
