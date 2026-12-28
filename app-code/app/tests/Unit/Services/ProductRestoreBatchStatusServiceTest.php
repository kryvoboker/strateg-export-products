<?php

declare(strict_types=1);

namespace Tests\Unit\Services;

use App\Models\Products\Updates\ProductUpdateBatch;
use App\Models\Products\Updates\ProductUpdateItem;
use App\Services\Products\ProductRestoreBatchStatusService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ProductRestoreBatchStatusServiceTest extends TestCase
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
            $table->timestamp('started_at')->nullable();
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
        ProductUpdateItem::query()->create(['product_update_batch_id' => $batch->id, 'payload' => ['operation' => 'update'], 'status' => 'processing']);

        app(ProductRestoreBatchStatusService::class)->recalculate((int) $batch->id);

        $batch->refresh();
        $in_progress = $status === 'processing';
        $total       = count($item_statuses);
        self::assertSame(
            [$status, $total, $processed, $failed],
            [$batch->status, (int) $batch->total_items, (int) $batch->processed_items, (int) $batch->failed_items],
        );
        self::assertSame($in_progress, $batch->finished_at === null);

        $options = $batch->options;
        self::assertIsArray($options);
        self::assertSame($in_progress ? 'processing' : 'finished', $options['restore_state']);
        self::assertSame([$total, $processed - $failed, $failed], [$options['restore_total_items'], $options['restore_success_items'], $options['restore_failed_items']]);
        self::assertSame($in_progress, $options['restore_finished_at'] === null);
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
        yield 'no items' => [[], 'failed', 0, 0];
    }

    public function test_it_keeps_the_stored_options_and_adds_the_given_ones(): void
    {
        $batch = $this->createBatch(['successed'], ['options' => ['triggered_from' => 'catalog', 'restore_summary' => ['queued' => 0]]]);

        app(ProductRestoreBatchStatusService::class)->recalculate((int) $batch->id, ['restore_summary' => ['queued' => 1]]);

        $options = $batch->refresh()->options;
        self::assertIsArray($options);
        self::assertSame('catalog', $options['triggered_from']);
        self::assertSame(['queued' => 1], $options['restore_summary']);
    }

    public function test_it_sets_the_start_time_only_when_it_is_empty(): void
    {
        $started     = $this->createBatch(['processing'], ['started_at' => '2026-01-02 03:04:05']);
        $not_started = $this->createBatch(['processing']);

        app(ProductRestoreBatchStatusService::class)->recalculate((int) $started->id);
        app(ProductRestoreBatchStatusService::class)->recalculate((int) $not_started->id);

        self::assertSame('2026-01-02 03:04:05', $started->refresh()->started_at?->toDateTimeString());
        self::assertNotNull($not_started->refresh()->started_at);
    }

    public function test_it_ignores_an_unknown_batch(): void
    {
        app(ProductRestoreBatchStatusService::class)->recalculate(0);
        app(ProductRestoreBatchStatusService::class)->recalculate(404);

        self::assertSame(0, ProductUpdateBatch::query()->count());
    }

    public function test_a_partly_failed_batch_gets_a_file_with_only_the_failed_item(): void
    {
        $batch  = $this->createBatch(['successed']);
        $failed = $this->createFailedItem($batch, 7, 3, 'External unused backup is missing for restore');
        ProductUpdateItem::query()->create([
            'product_update_batch_id' => $batch->id,
            'payload'                 => ['operation' => 'update'],
            'status'                  => 'failed',
            'error_message'           => 'Another operation',
        ]);

        app(ProductRestoreBatchStatusService::class)->recalculate((int) $batch->id);

        $batch->refresh();
        self::assertSame('partial_failed', $batch->status);
        self::assertSame('External unused backup is missing for restore', $batch->getOption('last_error'));
        $content = $this->errorFileContent($batch);
        self::assertStringContainsString('failed_rows: 1' . PHP_EOL, $content);
        self::assertStringContainsString("item_id={$failed->id} product_id=7 shop_id=3 ", $content);
        self::assertStringContainsString('message=External unused backup is missing for restore', $content);
    }

    public function test_a_failed_batch_gets_a_file_with_every_item(): void
    {
        $batch = $this->createBatch([]);
        $this->createFailedItem($batch, 7, 3, 'First problem');
        $this->createFailedItem($batch, 8, 4, 'Second problem');

        app(ProductRestoreBatchStatusService::class)->recalculate((int) $batch->id);

        $batch->refresh();
        self::assertSame('failed', $batch->status);
        self::assertSame('First problem', $batch->getOption('last_error'));
        $content = $this->errorFileContent($batch);
        self::assertStringContainsString('failed_rows: 2' . PHP_EOL, $content);
        self::assertMatchesRegularExpression('/#1 .*product_id=7 shop_id=3 .*First problem\s+#2 .*product_id=8 shop_id=4 .*Second problem/', $content);
    }

    public function test_a_batch_without_items_says_that_there_was_nothing_to_restore(): void
    {
        $batch = $this->createBatch([]);

        app(ProductRestoreBatchStatusService::class)->recalculate((int) $batch->id);

        $batch->refresh();
        self::assertSame('There were no products to restore', $batch->getOption('last_error'));
        self::assertStringContainsString('last_error: There were no products to restore', $this->errorFileContent($batch));
    }

    public function test_a_completed_batch_loses_an_earlier_error_and_its_file(): void
    {
        Storage::disk('local')->put('logs/earlier.log', 'earlier');
        $batch = $this->createBatch(['successed'], ['options' => ['last_error' => 'Earlier', 'error_log_path' => 'logs/earlier.log']]);

        app(ProductRestoreBatchStatusService::class)->recalculate((int) $batch->id);

        $batch->refresh();
        self::assertSame('completed', $batch->status);
        self::assertNull($batch->getOption('last_error'));
        self::assertNull($batch->getErrorLogPath());
        self::assertSame([], Storage::disk('local')->allFiles('logs'));
    }

    public function test_a_batch_with_items_in_progress_has_no_error_file_yet(): void
    {
        $batch = $this->createBatch(['processing']);
        $this->createFailedItem($batch, 7, 3, 'First problem');

        app(ProductRestoreBatchStatusService::class)->recalculate((int) $batch->id);

        $batch->refresh();
        self::assertSame('processing', $batch->status);
        self::assertNull($batch->getOption('last_error'));
        self::assertNull($batch->getErrorLogPath());
        self::assertSame([], Storage::disk('local')->allFiles('logs'));
    }

    public function test_a_batch_that_ends_again_keeps_only_the_new_file(): void
    {
        $batch = $this->createBatch([]);
        $this->createFailedItem($batch, 7, 3, 'First problem');
        app(ProductRestoreBatchStatusService::class)->recalculate((int) $batch->id);
        $first_path = $batch->refresh()->getErrorLogPath();
        $this->createFailedItem($batch, 8, 3, 'Second problem');

        app(ProductRestoreBatchStatusService::class)->recalculate((int) $batch->id);

        $content = $this->errorFileContent($batch->refresh());
        self::assertStringContainsString('First problem', $content);
        self::assertStringContainsString('Second problem', $content);
        self::assertNotNull($first_path);
        self::assertNotSame($first_path, $batch->getErrorLogPath());
        self::assertSame([$batch->getErrorLogPath()], Storage::disk('local')->allFiles('logs'));
    }

    public function test_a_file_that_cannot_be_written_does_not_change_the_result(): void
    {
        $batch = $this->createBatch(['successed']);
        $this->createFailedItem($batch, 7, 3, 'First problem');
        // A file in place of the directory makes the write fail.
        Storage::disk('local')->put('logs', 'not a directory');

        app(ProductRestoreBatchStatusService::class)->recalculate((int) $batch->id);

        $batch->refresh();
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

        app(ProductRestoreBatchStatusService::class)->recalculate((int) $batch->id);

        DB::disableQueryLog();
        self::assertStringContainsString("failed_rows: {$failed_items}" . PHP_EOL, $this->errorFileContent($batch->refresh()));

        return count(DB::getQueryLog());
    }

    private function createFailedItem(ProductUpdateBatch $batch, int $product_id, int $shop_id, string $message): ProductUpdateItem
    {
        return ProductUpdateItem::query()->create([
            'product_update_batch_id' => $batch->id,
            'product_id'              => $product_id,
            'payload'                 => ['operation' => 'restore', 'shop_id' => $shop_id],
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
                'payload'                 => ['operation' => 'restore'],
                'status'                  => $item_status,
            ]);
        }

        return $batch;
    }
}
