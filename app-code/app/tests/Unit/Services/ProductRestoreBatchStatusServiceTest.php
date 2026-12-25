<?php

declare(strict_types=1);

namespace Tests\Unit\Services;

use App\Models\Products\Updates\ProductUpdateBatch;
use App\Models\Products\Updates\ProductUpdateItem;
use App\Services\Products\ProductRestoreBatchStatusService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ProductRestoreBatchStatusServiceTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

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
            $table->json('payload')->nullable();
            $table->string('status', 100)->nullable();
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
