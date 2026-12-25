<?php

declare(strict_types=1);

namespace Tests\Unit\Services;

use App\Enums\Product\Export\ProductExportItemsStatusEnum;
use App\Enums\Product\Import\ProductImportBatchesStatusEnum;
use App\Enums\Product\Import\ProductImportItemsStatusEnum;
use App\Jobs\ProcessProductExportItemJob;
use App\Models\Products\Exports\ProductExportItem;
use App\Models\Products\Imports\ProductImportBatch;
use App\Models\Products\Imports\ProductImportItem;
use App\Models\Products\ProductShop;
use App\Services\Products\ProductExportQueueService;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Schema;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ProductExportQueueServiceTest extends TestCase
{
    private const array UNKNOWN_RESULT = ['failure_reason' => 'remote_outcome_unknown', 'remote_outcome_ambiguous' => true];

    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('product_export_items');
        Schema::dropIfExists('product_shop');
        Schema::dropIfExists('product_import_items');
        Schema::dropIfExists('product_import_batches');

        Schema::create('product_import_batches', static function (Blueprint $table): void {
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

        Schema::create('product_import_items', static function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('product_import_batch_id');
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

        Schema::create('product_export_items', static function (Blueprint $table): void {
            $table->id();
            $table->string('batchable_type');
            $table->unsignedBigInteger('batchable_id');
            $table->unsignedBigInteger('product_id');
            $table->json('payload')->nullable();
            $table->string('status');
            $table->text('error_message')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();
        });
    }

    public function test_it_queues_export_jobs_for_bound_import_item_products(): void
    {
        Queue::fake();

        $batch = ProductImportBatch::query()->create([
            'status' => ProductImportBatchesStatusEnum::NEW->value,
        ]);

        $item = ProductImportItem::query()->create([
            'product_import_batch_id' => (int) $batch->id,
            'product_id'              => 501,
            'payload'                 => ['source_meta' => ['row_number' => 12]],
            'status'                  => ProductImportItemsStatusEnum::SUCCESSED->value,
        ]);

        Schema::getConnection()->table('product_shop')->insert([
            'product_import_batch_id' => (int) $batch->id,
            'product_id'              => 501,
            'shop_id'                 => 2,
            'external_product_id'     => null,
            'created_at'              => now(),
            'updated_at'              => now(),
        ]);

        $summary = app(ProductExportQueueService::class)->queueForSingleImportItem($item, [2], 77);

        self::assertSame(1, $summary['products_total']);
        self::assertSame(1, $summary['exports_queued']);
        self::assertSame(0, $summary['skipped_not_bound']);

        $export_item = ProductExportItem::query()->first();

        self::assertInstanceOf(ProductExportItem::class, $export_item);
        self::assertSame(ProductImportBatch::class, $export_item->batchable_type);
        self::assertSame((int) $batch->id, (int) $export_item->batchable_id);
        self::assertSame(501, (int) $export_item->product_id);
        self::assertSame(ProductExportItemsStatusEnum::QUEUED->value, $export_item->status);
        self::assertSame(2, (int) data_get($export_item->getAttribute('payload'), 'shop_id', 0));
        self::assertSame(77, (int) data_get($export_item->getAttribute('payload'), 'requested_by_user_id', 0));

        Queue::assertPushed(ProcessProductExportItemJob::class, static function (ProcessProductExportItemJob $job) use ($export_item): bool {
            return $job->product_export_item_id === (int) $export_item->id;
        });

        $batch->refresh();

        self::assertSame(ProductImportBatchesStatusEnum::PROCESSING->value, $batch->status);
        self::assertSame('queued', data_get($batch->getAttribute('options'), 'export_state'));
        self::assertSame(1, ProductExportItem::getBatchStatusCounters((int) $batch->id)['queued']);
    }

    public function test_it_marks_unbound_shop_exports_as_failed_placeholders(): void
    {
        Queue::fake();

        $batch = ProductImportBatch::query()->create([
            'status' => ProductImportBatchesStatusEnum::NEW->value,
        ]);

        $item = ProductImportItem::query()->create([
            'product_import_batch_id' => (int) $batch->id,
            'product_id'              => 777,
            'payload'                 => ['source_meta' => ['row_number' => 44]],
            'status'                  => ProductImportItemsStatusEnum::SUCCESSED->value,
        ]);

        $summary = app(ProductExportQueueService::class)->queueForSingleImportItem($item, [3], 91);

        self::assertSame(1, $summary['products_total']);
        self::assertSame(0, $summary['exports_queued']);
        self::assertSame(1, $summary['skipped_not_bound']);

        $export_item = ProductExportItem::query()->first();

        self::assertInstanceOf(ProductExportItem::class, $export_item);
        self::assertSame(777, (int) $export_item->product_id);
        self::assertSame(ProductExportItemsStatusEnum::FAILED->value, $export_item->status);
        self::assertSame('Product is not bound to selected shop. Export skipped.', $export_item->error_message);
        self::assertSame(3, (int) data_get($export_item->getAttribute('payload'), 'shop_id', 0));
        self::assertSame('not_bound_to_shop', (string) data_get($export_item->getAttribute('payload'), 'failure_reason', ''));
        self::assertSame(91, (int) data_get($export_item->getAttribute('payload'), 'requested_by_user_id', 0));

        Queue::assertNotPushed(ProcessProductExportItemJob::class);
    }

    public function test_it_queues_every_batch_product_once_for_each_distinct_valid_shop(): void
    {
        Queue::fake();

        $batch = ProductImportBatch::query()->create([
            'status' => ProductImportBatchesStatusEnum::NEW->value,
        ]);

        foreach ([501, 501, 502, null] as $row_number => $product_id) {
            ProductImportItem::query()->create([
                'product_import_batch_id' => $batch->id,
                'product_id'              => $product_id,
                'payload'                 => ['source_meta' => ['row_number' => $row_number]],
                'status'                  => ProductImportItemsStatusEnum::SUCCESSED->value,
            ]);
        }

        foreach ([501, 502] as $product_id) {
            foreach ([3, 4] as $shop_id) {
                ProductShop::query()->create([
                    'product_import_batch_id' => $batch->id,
                    'product_id'              => $product_id,
                    'shop_id'                 => $shop_id,
                ]);
            }
        }

        $summary = app(ProductExportQueueService::class)->queueForImportBatches(collect([$batch]), [0, 3, 3, -1, 4]);

        self::assertSame(2, $summary['products_total']);
        self::assertSame(4, $summary['exports_queued']);
        self::assertSame(0, $summary['errors']);
        self::assertSame([501, 501, 502, 502], ProductExportItem::query()->orderBy('id')->pluck('product_id')->all());
        Queue::assertPushedTimes(ProcessProductExportItemJob::class, 4);
    }

    #[DataProvider('retries')]
    public function test_every_retry_queues_only_bound_items_with_a_known_result(string $retry, bool $retry_ambiguous): void
    {
        $queue = Queue::fake();

        $batch = $this->makeFinishedBatch();
        $items = [
            'bound' => $this->makeFailedExport($batch, 1),
            // The recorded reason is old: the product was bound after the failure.
            'bound later'       => $this->makeFailedExport($batch, 2, ['failure_reason' => 'not_bound_to_shop']),
            'unbound'           => $this->makeFailedExport($batch, 3, ['failure_reason' => 'not_bound_to_shop']),
            'other shop'        => $this->makeFailedExport($batch, 4),
            'unknown'           => $this->makeFailedExport($batch, 5, self::UNKNOWN_RESULT),
            'unknown, not sent' => $this->makeFailedExport($batch, 6, ['remote_outcome_ambiguous' => false, 'stale_reason' => 'queued_job_missing']),
            'unknown unbound'   => $this->makeFailedExport($batch, 7, self::UNKNOWN_RESULT),
        ];
        foreach ([[1, 3], [2, 3], [4, 9], [5, 3], [6, 3]] as [$product_id, $shop_id]) {
            ProductShop::query()->create(['product_id' => $product_id, 'shop_id' => $shop_id]);
        }
        $before = $this->exportRows();

        $summary = $this->retry($retry, $batch, $retry_ambiguous);

        $queued = ['bound', 'bound later', 'unknown, not sent', ...($retry_ambiguous ? ['unknown'] : [])];
        self::assertSame([
            'failed_found'      => 7,
            'queued'            => count($queued),
            'skipped_not_bound' => 3,
            'skipped_ambiguous' => $retry_ambiguous ? 0 : 1,
        ], $summary);

        $after = $this->exportRows();
        foreach ($items as $name => $item) {
            if (! in_array($name, $queued, true)) {
                self::assertEquals($before[$item->id], $after[$item->id], $name);

                continue;
            }

            $item->refresh();
            self::assertSame(ProductExportItemsStatusEnum::QUEUED->value, $item->status, $name);
            self::assertNull($item->error_message);
            self::assertNull($item->processed_at);
            self::assertSame(['shop_id' => 3], $item->payload);
        }

        $pushed_ids = $queue->pushed(ProcessProductExportItemJob::class)->pluck('product_export_item_id')->all();
        self::assertEqualsCanonicalizing(array_map(static fn (string $name): int => $items[$name]->id, $queued), $pushed_ids);
    }

    /**
     * @return array<string, array{0: string, 1: bool}>
     */
    public static function retries(): array
    {
        return [
            'batches'                 => ['batches', false],
            'batches, confirmed'      => ['batches', true],
            'import items'            => ['items', false],
            'import items, confirmed' => ['items', true],
            'one by one'              => ['single', false],
            'one by one, confirmed'   => ['single', true],
        ];
    }

    public function test_a_product_selected_twice_is_retried_once(): void
    {
        Queue::fake();

        $batch = $this->makeFinishedBatch();
        $this->makeFailedExport($batch, 1);
        $this->makeFailedExport($batch, 3);
        ProductShop::query()->create(['product_id' => 1, 'shop_id' => 3]);
        $records = $batch->items()->get();

        $summary = app(ProductExportQueueService::class)->retryFailedForImportItems($records->concat($records));

        self::assertSame(['failed_found' => 2, 'queued' => 1, 'skipped_not_bound' => 1, 'skipped_ambiguous' => 0], $summary);
        Queue::assertPushedTimes(ProcessProductExportItemJob::class, 1);
    }

    public function test_a_retry_of_selected_items_keeps_the_same_product_of_another_batch(): void
    {
        Queue::fake();

        $batches = [$this->makeFinishedBatch(), $this->makeFinishedBatch()];
        $first   = $this->makeFailedExport($batches[0], 1);
        $this->makeFailedExport($batches[0], 2);
        $this->makeFailedExport($batches[1], 1);
        $fourth = $this->makeFailedExport($batches[1], 2);
        foreach ([1, 2] as $product_id) {
            ProductShop::query()->create(['product_id' => $product_id, 'shop_id' => 3]);
        }
        $records = collect([
            $batches[0]->items()->where('product_id', 1)->sole(),
            $batches[1]->items()->where('product_id', 2)->sole(),
        ]);

        app(ProductExportQueueService::class)->retryFailedForImportItems($records);

        self::assertSame(
            [$first->id, $fourth->id],
            ProductExportItem::query()->where('status', ProductExportItemsStatusEnum::QUEUED->value)->orderBy('id')->pluck('id')->all(),
        );
    }

    public function test_a_batch_without_queued_items_does_not_change(): void
    {
        Queue::fake();

        $queued_batch  = $this->makeFinishedBatch();
        $skipped_batch = $this->makeFinishedBatch();
        $this->makeFailedExport($queued_batch, 1);
        $this->makeFailedExport($skipped_batch, 2);
        ProductShop::query()->create(['product_id' => 1, 'shop_id' => 3]);
        $before = $skipped_batch->refresh()->getAttributes();

        app(ProductExportQueueService::class)->retryFailedForImportBatches(collect([$queued_batch, $skipped_batch]));

        self::assertSame(ProductImportBatchesStatusEnum::PROCESSING->value, $queued_batch->refresh()->status);
        self::assertSame('queued', $queued_batch->getOption('export_state'));
        self::assertSame($before, $skipped_batch->refresh()->getAttributes());
    }

    public function test_a_retry_without_a_usable_selection_queues_nothing(): void
    {
        Queue::fake();

        $this->makeFailedExport($this->makeFinishedBatch(), 1);
        ProductShop::query()->create(['product_id' => 1, 'shop_id' => 3]);
        $service  = app(ProductExportQueueService::class);
        $expected = ['failed_found' => 0, 'queued' => 0, 'skipped_not_bound' => 0, 'skipped_ambiguous' => 0];

        self::assertSame($expected, $service->retryFailedForImportBatches(collect()));
        self::assertSame($expected, $service->retryFailedForImportItems(collect()));
        self::assertSame($expected, $service->retryFailedForSingleImportItem(new ProductImportItem()));
        Queue::assertNothingPushed();
    }

    public function test_the_bindings_of_many_items_are_read_with_one_query(): void
    {
        Queue::fake();

        $batch = $this->makeFinishedBatch();
        foreach (range(1, 20) as $product_id) {
            $this->makeFailedExport($batch, $product_id);
            ProductShop::query()->create(['product_id' => $product_id, 'shop_id' => 3]);
        }

        $binding_queries = 0;
        DB::listen(static function (QueryExecuted $query) use (&$binding_queries): void {
            $binding_queries += (int) str_contains($query->sql, 'product_shop');
        });

        $summary = app(ProductExportQueueService::class)->retryFailedForImportBatches(collect([$batch]));

        self::assertSame(20, $summary['queued']);
        self::assertSame(1, $binding_queries);
    }

    /**
     * @return array<string, int>
     */
    private function retry(string $retry, ProductImportBatch $batch, bool $retry_ambiguous): array
    {
        $service = app(ProductExportQueueService::class);

        if ($retry === 'batches') {
            return $service->retryFailedForImportBatches(collect([$batch]), $retry_ambiguous);
        }

        $records = $batch->items()->get();
        if ($retry === 'items') {
            return $service->retryFailedForImportItems($records, $retry_ambiguous);
        }

        $summary = [];
        foreach ($records as $record) {
            foreach ($service->retryFailedForSingleImportItem($record, $retry_ambiguous) as $key => $count) {
                $summary[$key] = ($summary[$key] ?? 0) + $count;
            }
        }

        return $summary;
    }

    private function makeFinishedBatch(): ProductImportBatch
    {
        return ProductImportBatch::query()->create([
            'status'  => ProductImportBatchesStatusEnum::FAILED->value,
            'options' => ['export_state' => 'finished', 'export_finished_at' => '2026-12-01 10:00:00'],
        ]);
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function makeFailedExport(ProductImportBatch $batch, int $product_id, array $payload = []): ProductExportItem
    {
        ProductImportItem::query()->create([
            'product_import_batch_id' => $batch->id,
            'product_id'              => $product_id,
            'status'                  => ProductImportItemsStatusEnum::SUCCESSED->value,
        ]);

        return ProductExportItem::query()->create([
            'batchable_type' => ProductImportBatch::class,
            'batchable_id'   => $batch->id,
            'product_id'     => $product_id,
            'payload'        => ['shop_id' => 3, 'execution_claimed_at' => '2026-12-01 09:59:00', ...$payload],
            'status'         => ProductExportItemsStatusEnum::FAILED->value,
            'error_message'  => 'Export failed',
            'processed_at'   => '2026-12-01 10:00:00',
        ]);
    }

    /**
     * @return array<int, object>
     */
    private function exportRows(): array
    {
        return DB::table('product_export_items')->get()->keyBy('id')->all();
    }
}
