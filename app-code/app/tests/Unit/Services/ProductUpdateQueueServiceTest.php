<?php

declare(strict_types=1);

namespace Tests\Unit\Services;

use App\Enums\Product\Update\ProductUpdateBatchesStatusEnum;
use App\Enums\Product\Update\ProductUpdateItemsStatusEnum;
use App\Jobs\ProcessProductUpdateItemJob;
use App\Models\Products\Product;
use App\Models\Products\Updates\ProductUpdateBatch;
use App\Models\Products\Updates\ProductUpdateItem;
use App\Services\Products\ProductUpdateQueueService;
use Closure;
use Generator;
use Illuminate\Database\QueryException;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use RuntimeException;
use Tests\TestCase;

class ProductUpdateQueueServiceTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');

        Schema::dropIfExists('product_shop');
        Schema::dropIfExists('product_update_items');
        Schema::dropIfExists('product_update_batches');
        Schema::dropIfExists('products');

        Schema::create('product_update_batches', static function (Blueprint $table): void {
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

        Schema::create('product_update_items', static function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('product_update_batch_id');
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

        Schema::create('products', static function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('product_import_item_id')->nullable();
            $table->string('family_ulid')->nullable();
            $table->unsignedBigInteger('marked_to_shop')->nullable();
            $table->string('model')->nullable();
            $table->string('sku')->nullable();
            $table->string('ean')->nullable();
            $table->integer('quantity')->default(0);
            $table->integer('minimum')->default(0);
            $table->string('image')->nullable();
            $table->decimal('price', 15, 4)->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamp('date_available')->nullable();
            $table->timestamp('date_added')->nullable();
            $table->timestamps();
        });
    }

    public function test_it_queues_catalog_product_updates_through_shared_service(): void
    {
        Queue::fake();

        $product = Product::query()->create([
            'model' => 'MODEL-501',
        ]);

        Schema::getConnection()->table('product_shop')->insert([
            'product_import_batch_id' => null,
            'product_id'              => (int) $product->id,
            'shop_id'                 => 4,
            'external_product_id'     => 9401,
            'created_at'              => now(),
            'updated_at'              => now(),
        ]);

        $summary = app(ProductUpdateQueueService::class)->queueForCatalogProducts(
            Product::query()->whereKey((int) $product->id)->get(),
            [4],
            31,
        );

        self::assertSame(1, $summary['products_total']);
        self::assertSame(1, $summary['updates_queued']);
        self::assertSame(0, $summary['failed_created']);

        $batch = ProductUpdateBatch::query()->firstOrFail();
        $update_item = ProductUpdateItem::query()->firstOrFail();

        self::assertSame('catalog_products', $batch->options['triggered_from'] ?? null);
        self::assertSame('catalog_products', $update_item->payload['triggered_from'] ?? null);
        self::assertSame(9401, (int) ($update_item->payload['external_product_id'] ?? 0));

        Queue::assertPushed(ProcessProductUpdateItemJob::class, static function (ProcessProductUpdateItemJob $job) use ($update_item): bool {
            return $job->product_update_item_id === (int) $update_item->id;
        });
    }

    public function test_it_queues_update_item_for_bound_product_with_external_id(): void
    {
        Queue::fake();

        $batch = ProductUpdateBatch::query()->create([
            'status' => ProductUpdateBatchesStatusEnum::NEW->value,
        ]);

        ProductUpdateItem::query()->create([
            'product_update_batch_id' => (int) $batch->id,
            'product_id'              => 501,
            'payload'                 => [
                'operation'           => 'prepare_update',
                'update_instructions' => [
                    'Product' => [
                        'fields' => [
                            'price' => ['action' => 'set', 'value' => 199.99],
                        ],
                    ],
                ],
            ],
            'status' => ProductUpdateItemsStatusEnum::SUCCESSED->value,
        ]);

        Schema::getConnection()->table('product_shop')->insert([
            'product_import_batch_id' => null,
            'product_id'              => 501,
            'shop_id'                 => 2,
            'external_product_id'     => 9001,
            'created_at'              => now(),
            'updated_at'              => now(),
        ]);

        $record = ProductUpdateItem::query()
            ->where('product_update_batch_id', (int) $batch->id)
            ->where('product_id', 501)
            ->where('payload->operation', 'prepare_update')
            ->firstOrFail();

        $summary = app(ProductUpdateQueueService::class)->queueForSingleUpdateItem($record, [2], 77);

        self::assertSame(1, $summary['products_total']);
        self::assertSame(1, $summary['updates_queued']);
        self::assertSame(0, $summary['skipped_not_bound']);
        self::assertSame(0, $summary['skipped_without_external_id']);

        $update_item = ProductUpdateItem::query()
            ->where('product_update_batch_id', (int) $batch->id)
            ->where('payload->operation', 'update')
            ->first();

        self::assertInstanceOf(ProductUpdateItem::class, $update_item);
        self::assertSame(ProductUpdateItemsStatusEnum::PROCESSING->value, $update_item->status);
        self::assertSame(2, (int) ($update_item->payload['shop_id'] ?? 0));
        self::assertSame(9001, (int) ($update_item->payload['external_product_id'] ?? 0));
        self::assertSame(77, (int) ($update_item->payload['requested_by_user_id'] ?? 0));
        self::assertSame(199.99, (float) (($update_item->payload['update_instructions']['Product']['fields']['price']['value'] ?? 0)));

        Queue::assertPushed(ProcessProductUpdateItemJob::class, static function (ProcessProductUpdateItemJob $job) use ($update_item): bool {
            return $job->product_update_item_id === (int) $update_item->id;
        });

        $batch->refresh();

        self::assertSame(ProductUpdateBatchesStatusEnum::PROCESSING->value, $batch->status);
        self::assertSame('processing', $batch->options['update_state'] ?? null);
    }

    public function test_it_retries_failed_update_item_and_marks_batch_processing(): void
    {
        Queue::fake();

        $batch = ProductUpdateBatch::query()->create([
            'status'  => ProductUpdateBatchesStatusEnum::FAILED->value,
            'options' => ['update_state' => 'finished'],
        ]);

        $record = ProductUpdateItem::query()->create([
            'product_update_batch_id' => (int) $batch->id,
            'product_id'              => 601,
            'payload'                 => [
                'operation'           => 'update',
                'shop_id'             => 3,
                'external_product_id' => 9901,
            ],
            'status'        => ProductUpdateItemsStatusEnum::FAILED->value,
            'error_message' => 'Previous failure',
            'processed_at'  => now(),
        ]);

        $summary = app(ProductUpdateQueueService::class)->retryFailedForSingleUpdateItem($record);

        self::assertSame(1, $summary['failed_found']);
        self::assertSame(1, $summary['queued']);

        $record->refresh();
        self::assertSame(ProductUpdateItemsStatusEnum::PROCESSING->value, $record->status);
        self::assertNull($record->error_message);
        self::assertNull($record->processed_at);

        Queue::assertPushed(ProcessProductUpdateItemJob::class, static function (ProcessProductUpdateItemJob $job) use ($record): bool {
            return $job->product_update_item_id === (int) $record->id;
        });

        $batch->refresh();
        self::assertSame(ProductUpdateBatchesStatusEnum::PROCESSING->value, $batch->status);
        self::assertSame('processing', $batch->options['update_state'] ?? null);
    }

    public function test_it_creates_failed_edit_product_update_item_when_external_id_is_missing(): void
    {
        Queue::fake();

        $product = Product::query()->create([
            'model' => 'MODEL-777',
        ]);

        Schema::getConnection()->table('product_shop')->insert([
            'product_import_batch_id' => null,
            'product_id'              => (int) $product->id,
            'shop_id'                 => 7,
            'external_product_id'     => null,
            'created_at'              => now(),
            'updated_at'              => now(),
        ]);

        $summary = app(ProductUpdateQueueService::class)->queueForEditProductApi(
            $product,
            [7],
            [
                'Product' => [
                    'fields' => [
                        'price' => ['action' => 'set', 'value' => 55.5],
                    ],
                ],
            ],
            44,
        );

        self::assertSame(0, $summary['updates_queued']);
        self::assertSame(1, $summary['skipped_without_external_id']);
        self::assertSame(1, $summary['failed_created']);

        $batch = ProductUpdateBatch::query()->firstOrFail();
        $update_item = ProductUpdateItem::query()->firstOrFail();

        self::assertSame('edit_product_page', $batch->options['triggered_from'] ?? null);
        self::assertSame(ProductUpdateItemsStatusEnum::FAILED->value, $update_item->status);
        self::assertSame('edit_product_page', $update_item->payload['triggered_from'] ?? null);
        self::assertSame(44, (int) ($update_item->payload['requested_by_user_id'] ?? 0));
        self::assertSame('External product id is missing for update', $update_item->error_message);

        Queue::assertNotPushed(ProcessProductUpdateItemJob::class);
    }

    public function test_it_sums_the_results_of_every_product_and_shop_of_the_selected_batches(): void
    {
        Queue::fake();

        $batch            = $this->createPreparedBatch(ProductUpdateBatchesStatusEnum::COMPLETED);
        $processing_batch = $this->createPreparedBatch(ProductUpdateBatchesStatusEnum::PROCESSING);
        $service          = app(ProductUpdateQueueService::class);

        $summary = $service->queueForUpdateBatches(ProductUpdateBatch::query()->get(), [2, 3, 2, 0, -1], 77);

        self::assertSame([
            'batches_selected'            => 2,
            'batches_skipped_processing'  => 1,
            'products_total'              => 3,
            'updates_queued'              => 1,
            'already_failed'              => 1,
            'already_queued_or_exported'  => 0,
            'skipped_not_bound'           => 3,
            'skipped_without_external_id' => 1,
            'errors'                      => 0,
        ], $summary);
        self::assertSame(5, $processing_batch->items()->count());
        Queue::assertPushed(ProcessProductUpdateItemJob::class, 1);

        // The second run finds the item of the first one.
        $batch->refresh()->update(['status' => ProductUpdateBatchesStatusEnum::COMPLETED->value]);
        $second_summary = $service->queueForUpdateBatches(ProductUpdateBatch::query()->whereKey($batch->id)->get(), [2]);

        self::assertSame(1, $second_summary['already_queued_or_exported']);
        self::assertSame(0, $second_summary['updates_queued']);
    }

    public function test_it_sums_the_results_of_the_selected_items(): void
    {
        Queue::fake();

        $this->createPreparedBatch(ProductUpdateBatchesStatusEnum::COMPLETED);

        $summary = app(ProductUpdateQueueService::class)->queueForUpdateItems(
            ProductUpdateItem::query()->where('payload->operation', 'prepare_update')->get(),
            [2],
        );

        self::assertSame([
            'items_selected'                => 4,
            'items_skipped_processing'      => 0,
            'items_skipped_without_product' => 1,
            'products_total'                => 3,
            'updates_queued'                => 1,
            'already_failed'                => 1,
            'already_queued_or_exported'    => 0,
            'skipped_not_bound'             => 0,
            'skipped_without_external_id'   => 1,
            'errors'                        => 0,
        ], $summary);
    }

    public function test_it_queues_nothing_without_a_valid_shop_id(): void
    {
        $product = Product::query()->create(['model' => 'MODEL-1']);
        $service = app(ProductUpdateQueueService::class);

        self::assertSame(0, $service->queueForCatalogProducts([$product], [0, -1])['shops_total']);
        self::assertSame(1, $service->queueForEditProductApi($product, [0], [])['skipped_not_bound']);
        self::assertSame(0, ProductUpdateBatch::query()->count());
    }

    /**
     * For shop 2 the products are ready (501), without an external ID (502) and already failed (503); shop 3 has none.
     */
    private function createPreparedBatch(ProductUpdateBatchesStatusEnum $status): ProductUpdateBatch
    {
        $batch = ProductUpdateBatch::query()->create(['status' => $status->value]);

        foreach ([501, 502, 503, null] as $product_id) {
            ProductUpdateItem::query()->create([
                'product_update_batch_id' => $batch->id,
                'product_id'              => $product_id,
                'payload'                 => ['operation' => 'prepare_update'],
                'status'                  => ProductUpdateItemsStatusEnum::SUCCESSED->value,
            ]);
        }

        ProductUpdateItem::query()->create([
            'product_update_batch_id' => $batch->id,
            'product_id'              => 503,
            'payload'                 => ['operation' => 'update', 'shop_id' => 2],
            'status'                  => ProductUpdateItemsStatusEnum::FAILED->value,
        ]);

        Schema::getConnection()->table('product_shop')->insert([
            ['product_id' => 501, 'shop_id' => 2, 'external_product_id' => 9001],
            ['product_id' => 502, 'shop_id' => 2, 'external_product_id' => null],
        ]);

        return $batch;
    }

    public function test_a_new_item_is_not_kept_when_its_job_cannot_be_queued(): void
    {
        $this->breakQueue();
        $product = Product::query()->create(['model' => 'MODEL-501']);
        Schema::getConnection()->table('product_shop')->insert(['product_id' => $product->id, 'shop_id' => 4, 'external_product_id' => 9401]);

        $summary = app(ProductUpdateQueueService::class)->queueForCatalogProducts([$product], [4]);

        self::assertSame(0, $summary['updates_queued']);
        self::assertSame(1, $summary['errors']);
        self::assertSame(0, ProductUpdateItem::query()->count());
    }

    public function test_a_catalog_update_that_queues_nothing_ends_as_failed(): void
    {
        $this->breakQueue();

        $summary = app(ProductUpdateQueueService::class)->queueForCatalogProducts([$this->createBoundProduct()], [4]);

        self::assertSame(1, $summary['errors']);
        $this->assertBatchFailed(0);
    }

    public function test_a_product_page_update_that_queues_nothing_ends_as_failed(): void
    {
        $this->breakQueue();

        $summary = app(ProductUpdateQueueService::class)->queueForEditProductApi($this->createBoundProduct(), [4], []);

        self::assertSame(1, $summary['errors']);
        $this->assertBatchFailed(0);
    }

    public function test_a_catalog_update_without_products_ends_as_failed(): void
    {
        $summary = app(ProductUpdateQueueService::class)->queueForCatalogProducts([], [4]);

        self::assertSame(0, $summary['products_total']);
        $this->assertBatchFailed(0);
    }

    public function test_a_catalog_update_interrupted_before_the_first_item_ends_as_failed(): void
    {
        $records = (static function (): Generator {
            yield from [];
            throw new RuntimeException('Interrupted');
        })();

        $this->assertInterrupted($records);

        $this->assertBatchFailed(0);
    }

    public function test_a_catalog_update_interrupted_after_a_failed_item_gets_the_result_of_that_item(): void
    {
        Queue::fake();
        $product = $this->createBoundProduct();
        $records = (static function () use ($product): Generator {
            yield $product;
            // The job of the first product ends before the second product is read.
            ProductUpdateItem::query()->sole()->update(['status' => ProductUpdateItemsStatusEnum::FAILED->value, 'error_message' => 'Refused']);
            throw new RuntimeException('Interrupted');
        })();

        $this->assertInterrupted($records);

        $this->assertBatchFailed(1);
    }

    /**
     * @param iterable<mixed> $records
     */
    private function assertInterrupted(iterable $records): void
    {
        try {
            app(ProductUpdateQueueService::class)->queueForCatalogProducts($records, [4]);
            self::fail('The error must reach the caller');
        } catch (RuntimeException $exception) {
            self::assertSame('Interrupted', $exception->getMessage());
        }
    }

    private function assertBatchFailed(int $items): void
    {
        $batch = ProductUpdateBatch::query()->sole();
        self::assertSame(
            [ProductUpdateBatchesStatusEnum::FAILED->value, $items, $items],
            [$batch->status, (int) $batch->total_items, (int) $batch->failed_items],
        );
        self::assertNotNull($batch->finished_at);
        self::assertSame($items, ProductUpdateItem::query()->count());
    }

    private function createBoundProduct(): Product
    {
        $product = Product::query()->create(['model' => 'MODEL-501']);
        Schema::getConnection()->table('product_shop')->insert(['product_id' => $product->id, 'shop_id' => 4, 'external_product_id' => 9401]);

        return $product;
    }

    /**
     * @param Closure(ProductUpdateQueueService, ProductUpdateItem): mixed $retry
     */
    #[DataProvider('retryProvider')]
    public function test_a_failed_item_stays_failed_when_its_job_cannot_be_queued(Closure $retry): void
    {
        $this->breakQueue();
        $batch = ProductUpdateBatch::query()->create(['status' => ProductUpdateBatchesStatusEnum::FAILED->value]);
        $item  = ProductUpdateItem::query()->create([
            'product_update_batch_id' => (int) $batch->id,
            'product_id'              => 701,
            'payload'                 => ['operation' => 'update', 'shop_id' => 5],
            'status'                  => ProductUpdateItemsStatusEnum::FAILED->value,
            'error_message'           => 'Failed previously',
            'processed_at'            => now(),
        ]);

        try {
            $retry(app(ProductUpdateQueueService::class), $item);
            self::fail('The queue error must reach the caller');
        } catch (QueryException) {
            $item->refresh();
        }

        self::assertSame(ProductUpdateItemsStatusEnum::FAILED->value, $item->status);
        self::assertSame('Failed previously', $item->error_message);
        self::assertNotNull($item->processed_at);
        self::assertSame(ProductUpdateBatchesStatusEnum::FAILED->value, $batch->refresh()->status);
    }

    /**
     * @return iterable<string, array{Closure(ProductUpdateQueueService, ProductUpdateItem): mixed}>
     */
    public static function retryProvider(): iterable
    {
        yield 'item' => [static fn (ProductUpdateQueueService $service, ProductUpdateItem $item): array => $service->retryFailedForSingleUpdateItem($item)];
        yield 'batch' => [static fn (ProductUpdateQueueService $service, ProductUpdateItem $item): array => $service->retryFailedForUpdateBatches(ProductUpdateBatch::query()->get())];
    }

    /**
     * The database of this test has no table for the jobs.
     */
    private function breakQueue(): void
    {
        config(['queue.default' => 'database']);
    }
}
