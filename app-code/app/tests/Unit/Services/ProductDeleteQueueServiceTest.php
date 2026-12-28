<?php

declare(strict_types=1);

namespace Tests\Unit\Services;

use App\Enums\Product\Delete\ProductDeleteBatchesStatusEnum;
use App\Enums\Product\Delete\ProductDeleteItemsStatusEnum;
use App\Jobs\ProcessProductDeleteItemJob;
use App\Models\Products\Deletes\ProductDeleteBatch;
use App\Models\Products\Deletes\ProductDeleteItem;
use App\Supports\Services\Products\ProductDeleteQueueService;
use Illuminate\Database\Query\Builder;
use Illuminate\Database\Query\Grammars\SQLiteGrammar;
use Illuminate\Database\QueryException;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductDeleteQueueServiceTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');

        Schema::dropIfExists('product_shop');
        Schema::dropIfExists('product_delete_items');
        Schema::dropIfExists('product_delete_batches');

        Schema::create('product_delete_batches', static function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('source_type')->nullable();
            $table->string('source_name')->nullable();
            $table->string('source_path')->nullable();
            $table->string('status')->nullable();
            $table->integer('total_items')->default(0);
            $table->integer('processed_items')->default(0);
            $table->integer('failed_items')->default(0);
            $table->json('options')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->timestamps();
        });

        Schema::create('product_delete_items', static function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('product_delete_batch_id');
            $table->unsignedBigInteger('product_id')->nullable();
            $table->json('payload')->nullable();
            $table->string('status')->nullable();
            $table->text('error_message')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('product_shop', static function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('product_import_batch_id')->nullable();
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('shop_id');
            $table->unsignedBigInteger('external_product_id')->nullable();
            $table->timestamps();
        });
    }

    public function test_it_queues_existing_delete_item(): void
    {
        Queue::fake();

        $batch = ProductDeleteBatch::query()->create([
            'status' => ProductDeleteBatchesStatusEnum::NEW->value,
        ]);

        $item = ProductDeleteItem::query()->create([
            'product_delete_batch_id' => (int) $batch->id,
            'product_id'              => 501,
            'payload'                 => [
                'shop_id'             => 2,
                'external_product_id' => 8001,
            ],
            'status' => ProductDeleteItemsStatusEnum::NEW->value,
        ]);

        $summary = app(ProductDeleteQueueService::class)->queueDeleteItem($item, true);

        self::assertSame(1, $summary['deletes_queued']);
        self::assertSame(0, $summary['errors']);

        $item->refresh();
        self::assertSame(ProductDeleteItemsStatusEnum::PROCESSING->value, $item->status);
        self::assertSame('delete', $item->payload['operation'] ?? null);

        Queue::assertPushed(ProcessProductDeleteItemJob::class, static function (ProcessProductDeleteItemJob $job) use ($item): bool {
            return $job->product_delete_item_id === (int) $item->id;
        });
    }

    public function test_it_retries_failed_delete_batches_through_shared_service(): void
    {
        Queue::fake();

        $batch = ProductDeleteBatch::query()->create([
            'status'  => ProductDeleteBatchesStatusEnum::FAILED->value,
            'options' => ['delete_state' => 'finished'],
        ]);

        ProductDeleteItem::query()->create([
            'product_delete_batch_id' => (int) $batch->id,
            'product_id'              => 701,
            'payload'                 => [
                'operation'           => 'delete',
                'shop_id'             => 5,
                'external_product_id' => 8801,
            ],
            'status'        => ProductDeleteItemsStatusEnum::FAILED->value,
            'error_message' => 'Failed previously',
            'processed_at'  => now(),
        ]);

        $summary = app(ProductDeleteQueueService::class)->retryFailedForDeleteBatches(
            ProductDeleteBatch::query()->whereKey((int) $batch->id)->get()
        );

        self::assertSame(1, $summary['failed_found']);
        self::assertSame(1, $summary['queued']);
        self::assertSame(0, $summary['errors']);

        $item = ProductDeleteItem::query()->firstOrFail();
        $item->refresh();

        self::assertSame(ProductDeleteItemsStatusEnum::PROCESSING->value, $item->status);
        self::assertNull($item->error_message);
        self::assertNull($item->processed_at);

        Queue::assertPushed(ProcessProductDeleteItemJob::class, static function (ProcessProductDeleteItemJob $job) use ($item): bool {
            return $job->product_delete_item_id === (int) $item->id;
        });
    }

    public function test_a_single_item_puts_its_batch_in_progress(): void
    {
        Queue::fake();
        $batch = ProductDeleteBatch::query()->create(['status' => ProductDeleteBatchesStatusEnum::COMPLETED->value, 'finished_at' => now()]);
        $item  = $this->createItem($batch, ProductDeleteItemsStatusEnum::NEW, ['shop_id' => 5]);

        app(ProductDeleteQueueService::class)->queueDeleteItem($item);

        self::assertSame(ProductDeleteBatchesStatusEnum::PROCESSING->value, $batch->refresh()->status);
        self::assertNull($batch->finished_at);
    }

    public function test_a_new_item_without_a_shop_fails_and_gives_the_batch_an_error(): void
    {
        Queue::fake();
        $batch = ProductDeleteBatch::query()->create(['status' => ProductDeleteBatchesStatusEnum::COMPLETED->value]);
        $item  = $this->createItem($batch, ProductDeleteItemsStatusEnum::NEW, []);

        $summary = app(ProductDeleteQueueService::class)->queueForDeleteItems(new Collection([$item]));

        self::assertSame(1, $summary['skipped_missing_payload']);
        self::assertSame(ProductDeleteItemsStatusEnum::FAILED->value, $item->refresh()->status);
        self::assertSame(ProductDeleteBatchesStatusEnum::FAILED->value, $batch->refresh()->status);
        self::assertSame('Missing shop_id for delete operation', $batch->getOption('last_error'));
        self::assertNotNull($batch->getErrorLogPath());
        Queue::assertNothingPushed();
    }

    public function test_a_retry_keeps_the_reason_of_an_item_without_a_shop(): void
    {
        Queue::fake();
        $batch = ProductDeleteBatch::query()->create([
            'status'  => ProductDeleteBatchesStatusEnum::FAILED->value,
            'options' => ['last_error' => 'Product was not found by unique values'],
        ]);
        $item = $this->createItem($batch, ProductDeleteItemsStatusEnum::FAILED, ['source_meta' => ['row_number' => 4]]);
        $item->update(['error_message' => 'Product was not found by unique values']);

        $retry_summary = app(ProductDeleteQueueService::class)->retryFailedForDeleteBatches(ProductDeleteBatch::query()->get());
        $send_summary  = app(ProductDeleteQueueService::class)->queueForDeleteItems(new Collection([$item]));

        self::assertSame(['failed_found' => 1, 'queued' => 0, 'errors' => 0], $retry_summary);
        self::assertSame(1, $send_summary['skipped_missing_payload']);
        self::assertSame(ProductDeleteItemsStatusEnum::FAILED->value, $item->refresh()->status);
        self::assertSame('Product was not found by unique values', $item->error_message);
        self::assertSame('Product was not found by unique values', $batch->refresh()->getOption('last_error'));
        Queue::assertNothingPushed();
    }

    public function test_a_retry_without_failed_items_keeps_a_prepared_batch_ready_to_send(): void
    {
        Queue::fake();
        $batch  = $this->createPreparedBatch(ProductDeleteBatchesStatusEnum::COMPLETED, 1, 0);
        $item   = $this->createItem($batch, ProductDeleteItemsStatusEnum::NEW, ['shop_id' => 5], 501);
        $before = $batch->getAttributes();

        $retry_summary = app(ProductDeleteQueueService::class)->retryFailedForDeleteBatches(new Collection([$batch]));

        self::assertSame(['failed_found' => 0, 'queued' => 0, 'errors' => 0], $retry_summary);
        self::assertSame($before, $batch->refresh()->getAttributes());

        $send_summary = app(ProductDeleteQueueService::class)->queueForDeleteBatches(new Collection([$batch]));

        self::assertSame(0, $send_summary['batches_skipped_processing']);
        self::assertSame(1, $send_summary['deletes_queued']);
        self::assertSame(ProductDeleteItemsStatusEnum::PROCESSING->value, $item->refresh()->status);
    }

    public function test_a_retry_of_rows_without_a_shop_keeps_a_partly_failed_batch(): void
    {
        Queue::fake();
        $batch = $this->createPreparedBatch(ProductDeleteBatchesStatusEnum::PARTIAL_FAILED, 2, 1);
        $this->createItem($batch, ProductDeleteItemsStatusEnum::NEW, ['shop_id' => 5], 501);
        $this->createItem($batch, ProductDeleteItemsStatusEnum::FAILED, []);
        $before = $batch->getAttributes();

        $summary = app(ProductDeleteQueueService::class)->retryFailedForDeleteBatches(new Collection([$batch]));

        self::assertSame(['failed_found' => 1, 'queued' => 0, 'errors' => 0], $summary);
        self::assertSame($before, $batch->refresh()->getAttributes());
        Queue::assertNothingPushed();
    }

    public function test_a_retry_keeps_a_batch_that_is_not_prepared_yet(): void
    {
        Queue::fake();
        $batch  = ProductDeleteBatch::query()->create(['status' => ProductDeleteBatchesStatusEnum::NEW->value])->refresh();
        $before = $batch->getAttributes();

        app(ProductDeleteQueueService::class)->retryFailedForDeleteBatches(new Collection([$batch]));

        self::assertSame($before, $batch->refresh()->getAttributes());
    }

    public function test_a_retry_changes_only_the_batches_with_a_queued_item(): void
    {
        Queue::fake();
        $failed_batch = $this->createPreparedBatch(ProductDeleteBatchesStatusEnum::FAILED, 1, 1);
        $this->createItem($failed_batch, ProductDeleteItemsStatusEnum::FAILED, ['shop_id' => 5], 501);
        $prepared_batch = $this->createPreparedBatch(ProductDeleteBatchesStatusEnum::COMPLETED, 1, 0);
        $this->createItem($prepared_batch, ProductDeleteItemsStatusEnum::NEW, ['shop_id' => 5], 502);
        $before = $prepared_batch->getAttributes();

        $summary = app(ProductDeleteQueueService::class)->retryFailedForDeleteBatches(new Collection([$failed_batch, $prepared_batch]));

        self::assertSame(['failed_found' => 1, 'queued' => 1, 'errors' => 0], $summary);
        self::assertSame(ProductDeleteBatchesStatusEnum::PROCESSING->value, $failed_batch->refresh()->status);
        self::assertSame($before, $prepared_batch->refresh()->getAttributes());
        Queue::assertPushed(ProcessProductDeleteItemJob::class, 1);
    }

    /**
     * A batch as the preparation of its file leaves it.
     */
    private function createPreparedBatch(ProductDeleteBatchesStatusEnum $status, int $total_items, int $failed_items): ProductDeleteBatch
    {
        return ProductDeleteBatch::query()->create([
            'status'          => $status->value,
            'total_items'     => $total_items,
            'processed_items' => $total_items,
            'failed_items'    => $failed_items,
            'options'         => $failed_items > 0
                ? ['last_error' => 'Product was not found', 'error_log_path' => 'product-deletes/errors.csv']
                : [],
            'finished_at' => now()->subHour(),
        ])->refresh();
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function createItem(ProductDeleteBatch $batch, ProductDeleteItemsStatusEnum $status, array $payload, ?int $product_id = null): ProductDeleteItem
    {
        return ProductDeleteItem::query()->create([
            'product_delete_batch_id' => $batch->id,
            'product_id'              => $product_id,
            'payload'                 => ['operation' => 'prepare_delete', ...$payload],
            'status'                  => $status->value,
        ]);
    }

    public function test_a_new_item_is_not_kept_when_its_job_cannot_be_queued(): void
    {
        $this->breakQueue();
        $this->allowPostgresCasts();
        Schema::getConnection()->table('product_shop')->insert(['product_id' => 501, 'shop_id' => 4, 'external_product_id' => 9401]);

        $summary = app(ProductDeleteQueueService::class)->queueForProductIdsAndShopIds([501], [4], 'catalog_products');

        self::assertSame(0, $summary['deletes_queued']);
        self::assertSame(1, $summary['errors']);
        self::assertSame(0, ProductDeleteItem::query()->count());
    }

    public function test_a_failed_item_stays_failed_when_its_job_cannot_be_queued(): void
    {
        $this->breakQueue();
        $batch = ProductDeleteBatch::query()->create(['status' => ProductDeleteBatchesStatusEnum::FAILED->value]);
        $item  = ProductDeleteItem::query()->create([
            'product_delete_batch_id' => (int) $batch->id,
            'product_id'              => 701,
            'payload'                 => ['operation' => 'delete', 'shop_id' => 5],
            'status'                  => ProductDeleteItemsStatusEnum::FAILED->value,
            'error_message'           => 'Failed previously',
            'processed_at'            => now(),
        ]);

        try {
            app(ProductDeleteQueueService::class)->queueDeleteItem($item, true);
            self::fail('The queue error must reach the caller');
        } catch (QueryException) {
            $item->refresh();
        }

        self::assertSame(ProductDeleteItemsStatusEnum::FAILED->value, $item->status);
        self::assertSame('Failed previously', $item->error_message);
        self::assertNotNull($item->processed_at);
        self::assertSame(ProductDeleteBatchesStatusEnum::FAILED->value, $batch->refresh()->status);
    }

    /**
     * The service casts JSON values with the PostgreSQL syntax, which SQLite does not know.
     */
    private function allowPostgresCasts(): void
    {
        $connection = Schema::getConnection();
        $connection->setQueryGrammar(new class ($connection) extends SQLiteGrammar {
            protected function whereRaw(Builder $query, $where): string
            {
                return str_replace('::int', '', parent::whereRaw($query, $where));
            }
        });
    }

    /**
     * The database of this test has no table for the jobs.
     */
    private function breakQueue(): void
    {
        config(['queue.default' => 'database']);
    }
}
