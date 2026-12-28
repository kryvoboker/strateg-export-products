<?php

declare(strict_types=1);

namespace Tests\Unit\Services;

use App\Models\Products\Updates\ProductUpdateBatch;
use App\Models\Products\Updates\ProductUpdateItem;
use App\Services\Products\ProductUpdateBatchStatusService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ProductUpdateBatchStatusServiceTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
        Schema::create('product_update_batches', static function (Blueprint $table): void {
            $table->id();
            $table->string('status', 100)->default('new');
            $table->unsignedInteger('total_items')->default(0);
            $table->unsignedInteger('processed_items')->default(0);
            $table->unsignedInteger('failed_items')->default(0);
            $table->json('options')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->timestamps();
        });
        Schema::create('product_update_items', static function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('product_update_batch_id');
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
        // An item of another operation does not count.
        ProductUpdateItem::query()->create(['product_update_batch_id' => $batch->id, 'payload' => ['operation' => 'restore'], 'status' => 'processing']);

        $this->recalculate($batch);

        $in_progress = $status === 'processing';
        $total       = count($item_statuses);
        self::assertSame(
            [$status, $total, $processed, $failed],
            [$batch->status, (int) $batch->total_items, (int) $batch->processed_items, (int) $batch->failed_items],
        );
        self::assertSame($in_progress, $batch->finished_at === null);
        self::assertSame($in_progress ? 'processing' : 'finished', $batch->getOption('update_state'));
        self::assertSame(
            [$total, $processed - $failed, $failed],
            [$batch->getOption('update_total_items'), $batch->getOption('update_success_items'), $batch->getOption('update_failed_items')],
        );
        self::assertSame($in_progress, $batch->getOption('update_finished_at') === null);
    }

    /**
     * @return iterable<string, array{list<string>, string, int, int}>
     */
    public static function batchResults(): iterable
    {
        yield 'all succeeded' => [['successed', 'successed'], 'completed', 2, 0];
        yield 'all failed' => [['failed', 'failed'], 'failed', 2, 2];
        yield 'some failed' => [['successed', 'failed'], 'partial_failed', 2, 1];
        yield 'one in progress' => [['processing', 'successed', 'failed'], 'processing', 2, 1];
    }

    public function test_it_keeps_the_stored_options_and_adds_the_given_ones(): void
    {
        $batch = $this->createBatch(['processing'], ['options' => ['source_option' => 'kept', 'update_started_at' => 'earlier']]);

        app(ProductUpdateBatchStatusService::class)->recalculate((int) $batch->id, ['update_started_at' => 'now']);

        $batch->refresh();
        self::assertSame('kept', $batch->getOption('source_option'));
        self::assertSame('now', $batch->getOption('update_started_at'));
    }

    public function test_a_batch_without_sent_items_stays_unchanged(): void
    {
        $batch = $this->createBatch([], ['status' => 'completed', 'options' => ['last_error' => 'Preparation problem']]);

        $this->recalculate($batch);

        self::assertSame('completed', $batch->status);
        self::assertSame(['last_error' => 'Preparation problem'], $batch->options);
    }

    public function test_a_batch_in_progress_without_items_ends_as_failed(): void
    {
        $batch = $this->createBatch([], ['options' => ['triggered_from' => 'catalog_products', 'update_state' => 'processing']]);

        $this->recalculate($batch);

        $this->assertFailedWithoutItems($batch);
        self::assertSame('catalog_products', $batch->getOption('triggered_from'));
        self::assertSame('finished', $batch->getOption('update_state'));
        self::assertNotNull($batch->getOption('update_finished_at'));
        $content = $this->errorFileContent($batch);
        self::assertStringContainsString('last_error: No update items were queued' . PHP_EOL, $content);
        self::assertStringContainsString('failed_rows: 0' . PHP_EOL, $content);
    }

    public function test_a_batch_without_items_ends_as_failed_when_its_file_cannot_be_written(): void
    {
        $batch = $this->createBatch([]);
        // A file in place of the directory makes the write fail.
        Storage::disk('local')->put('logs', 'not a directory');

        $this->recalculate($batch);

        $this->assertFailedWithoutItems($batch);
        self::assertNull($batch->getErrorLogPath());
    }

    #[DataProvider('preparedBatchStatuses')]
    public function test_a_batch_with_only_prepared_rows_stays_unchanged(string $status): void
    {
        $batch = $this->createBatch([], [
            'status'          => $status,
            'total_items'     => 2,
            'processed_items' => 2,
            'failed_items'    => 1,
            'finished_at'     => '2026-12-01 10:00:00',
            'options'         => ['last_error' => 'Preparation problem', 'error_log_path' => 'logs/preparation.log'],
        ]);
        foreach (['successed', 'failed'] as $item_status) {
            ProductUpdateItem::query()->create([
                'product_update_batch_id' => $batch->id,
                'payload'                 => ['operation' => 'prepare_update'],
                'status'                  => $item_status,
            ]);
        }
        $before = $batch->refresh()->getAttributes();

        $this->recalculate($batch);

        self::assertSame($before, $batch->getAttributes());
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function preparedBatchStatuses(): iterable
    {
        yield 'partly failed' => ['partial_failed'];
        yield 'in progress' => ['processing'];
    }

    public function test_it_ignores_an_unknown_batch(): void
    {
        app(ProductUpdateBatchStatusService::class)->recalculate(0);
        app(ProductUpdateBatchStatusService::class)->recalculate(404);

        self::assertSame(0, ProductUpdateBatch::query()->count());
    }

    public function test_a_partly_failed_batch_gets_a_file_without_the_failed_file_row(): void
    {
        $batch  = $this->createBatch(['successed']);
        $failed = $this->createFailedItem($batch, 7, 3, 'The shop refused the update');
        ProductUpdateItem::query()->create([
            'product_update_batch_id' => $batch->id,
            'payload'                 => ['operation' => 'prepare_update'],
            'status'                  => 'failed',
            'error_message'           => 'Product was not found',
        ]);

        $this->recalculate($batch);

        self::assertSame('partial_failed', $batch->status);
        self::assertSame('The shop refused the update', $batch->getOption('last_error'));
        $content = $this->errorFileContent($batch);
        self::assertStringContainsString('failed_rows: 1' . PHP_EOL, $content);
        self::assertStringContainsString("item_id={$failed->id} product_id=7 shop_id=3 ", $content);
        self::assertStringContainsString('message=The shop refused the update', $content);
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

        $item->update(['status' => 'successed']);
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

        $item->update(['status' => 'successed', 'error_message' => null]);
        $this->recalculate($batch);

        $content = $this->errorFileContent($batch);
        self::assertStringNotContainsString('First problem', $content);
        self::assertStringContainsString('Second problem', $content);
        self::assertSame([$batch->getErrorLogPath()], Storage::disk('local')->allFiles('logs'));
    }

    public function test_a_file_that_cannot_be_written_does_not_change_the_result(): void
    {
        $batch = $this->createBatch(['successed']);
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

    private function assertFailedWithoutItems(ProductUpdateBatch $batch): void
    {
        self::assertSame(
            ['failed', 0, 0, 0],
            [$batch->status, (int) $batch->total_items, (int) $batch->processed_items, (int) $batch->failed_items],
        );
        self::assertNotNull($batch->finished_at);
        self::assertSame('No update items were queued', $batch->getOption('last_error'));
    }

    private function recalculate(ProductUpdateBatch $batch): void
    {
        app(ProductUpdateBatchStatusService::class)->recalculate((int) $batch->id);
        $batch->refresh();
    }

    private function createFailedItem(ProductUpdateBatch $batch, int $product_id, int $shop_id, string $message): ProductUpdateItem
    {
        return ProductUpdateItem::query()->create([
            'product_update_batch_id' => $batch->id,
            'product_id'              => $product_id,
            'payload'                 => ['operation' => 'update', 'shop_id' => $shop_id],
            'status'                  => 'failed',
            'error_message'           => $message,
        ]);
    }

    private function errorFileContent(ProductUpdateBatch $batch): string
    {
        $path = $batch->getErrorLogPath();
        self::assertNotNull($path);

        return (string) Storage::disk('local')->get($path);
    }

    /**
     * @param  list<string>  $item_statuses
     * @param  array<string, mixed>  $attributes
     */
    private function createBatch(array $item_statuses, array $attributes = []): ProductUpdateBatch
    {
        $batch = ProductUpdateBatch::query()->create(['status' => 'processing', 'options' => [], ...$attributes]);
        foreach ($item_statuses as $item_status) {
            ProductUpdateItem::query()->create([
                'product_update_batch_id' => $batch->id,
                'payload'                 => ['operation' => 'update'],
                'status'                  => $item_status,
            ]);
        }

        return $batch;
    }
}
