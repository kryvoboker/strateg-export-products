<?php

declare(strict_types=1);

namespace Tests\Feature\Products;

use App\Enums\Product\Export\ProductExportItemsStatusEnum;
use App\Enums\Product\Import\ProductImportBatchesStatusEnum;
use App\Jobs\ProcessProductExportItemJob;
use App\Models\Products\Exports\ProductExportItem;
use App\Models\Products\Imports\ProductImportBatch;
use App\Services\Products\ProductExportRecoveryService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ProductExportRecoveryServiceTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'queue.default'                          => 'database',
            'queue.connections.database.connection'  => null,
            'queue.connections.database.table'       => 'jobs',
            'queue.connections.database.queue'       => 'default',
            'queue.connections.database.retry_after' => 90,
            'queue.worker_timeout'                   => 60,
            'product_exports.stale_after_seconds'    => 300,
        ]);

        Schema::dropIfExists('jobs');
        Schema::dropIfExists('product_export_items');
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

        Schema::create('jobs', static function (Blueprint $table): void {
            $table->id();
            $table->string('queue')->index();
            $table->longText('payload');
            $table->unsignedTinyInteger('attempts');
            $table->unsignedInteger('reserved_at')->nullable();
            $table->unsignedInteger('available_at');
            $table->unsignedInteger('created_at');
        });
    }

    public function test_it_recovers_old_processing_item_and_recalculates_parent_batch(): void
    {
        [$batch, $item] = $this->createOldItem(ProductExportItemsStatusEnum::PROCESSING->value);

        $recovered_count = app(ProductExportRecoveryService::class)->recoverStaleItems();

        $item->refresh();
        $batch->refresh();

        self::assertSame(1, $recovered_count);
        self::assertSame(ProductExportItemsStatusEnum::FAILED->value, $item->status);
        self::assertSame('stale_export_requires_review', $item->payload['failure_reason'] ?? null);
        self::assertTrue((bool) ($item->payload['remote_outcome_ambiguous'] ?? false));
        self::assertSame(ProductImportBatchesStatusEnum::FAILED->value, $batch->status);
        self::assertTrue((bool) $batch->getOption('export_review_required'));
        self::assertSame(1, $batch->getOption('export_failed_items'));
    }

    public function test_it_does_not_recover_an_old_item_with_a_pending_database_job(): void
    {
        [$batch, $item] = $this->createOldItem(ProductExportItemsStatusEnum::QUEUED->value);
        Queue::connection('database')->push(new ProcessProductExportItemJob((int) $item->id));

        $recovered_count = app(ProductExportRecoveryService::class)->recoverStaleItems();

        self::assertSame(0, $recovered_count);
        self::assertSame(ProductExportItemsStatusEnum::QUEUED->value, $item->fresh()->status);
        self::assertSame(ProductImportBatchesStatusEnum::PROCESSING->value, $batch->fresh()->status);
    }

    public function test_it_does_not_recover_an_old_item_with_a_reserved_database_job(): void
    {
        [, $item] = $this->createOldItem(ProductExportItemsStatusEnum::PROCESSING->value);
        Queue::connection('database')->push(new ProcessProductExportItemJob((int) $item->id));
        DB::table('jobs')->update(['reserved_at' => now()->timestamp]);

        $recovered_count = app(ProductExportRecoveryService::class)->recoverStaleItems();

        self::assertSame(0, $recovered_count);
        self::assertSame(ProductExportItemsStatusEnum::PROCESSING->value, $item->fresh()->status);
    }

    public function test_it_does_not_recover_an_old_item_with_a_delayed_database_job(): void
    {
        [, $item] = $this->createOldItem(ProductExportItemsStatusEnum::QUEUED->value);
        Queue::connection('database')->later(600, new ProcessProductExportItemJob((int) $item->id));

        $recovered_count = app(ProductExportRecoveryService::class)->recoverStaleItems();

        self::assertSame(0, $recovered_count);
        self::assertSame(ProductExportItemsStatusEnum::QUEUED->value, $item->fresh()->status);
    }

    public function test_recovery_is_idempotent_and_marks_queued_work_for_review(): void
    {
        [, $item]         = $this->createOldItem(ProductExportItemsStatusEnum::QUEUED->value);
        $recovery_service = app(ProductExportRecoveryService::class);

        self::assertSame(1, $recovery_service->recoverStaleItems());
        self::assertSame(0, $recovery_service->recoverStaleItems());

        $item->refresh();
        self::assertSame(ProductExportItemsStatusEnum::FAILED->value, $item->status);
        self::assertSame('queued_job_missing', $item->payload['stale_reason'] ?? null);
        self::assertFalse((bool) ($item->payload['remote_outcome_ambiguous'] ?? true));
    }

    private function createOldItem(string $status): array
    {
        $old_time = now()->subSeconds(600);
        $batch    = ProductImportBatch::query()->create([
            'status'  => ProductImportBatchesStatusEnum::PROCESSING->value,
            'options' => ['export_state' => 'processing'],
        ]);

        $item = ProductExportItem::query()->create([
            'batchable_type' => ProductImportBatch::class,
            'batchable_id'   => (int) $batch->id,
            'product_id'     => 101,
            'payload'        => ['shop_id' => 9],
            'status'         => $status,
        ]);

        DB::table('product_export_items')->where('id', $item->id)->update([
            'created_at' => $old_time,
            'updated_at' => $old_time,
        ]);

        return [$batch, $item];
    }
}
