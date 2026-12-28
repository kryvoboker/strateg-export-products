<?php

declare(strict_types=1);

namespace App\Services\Products;

use App\Enums\Product\Update\ProductUpdateBatchesStatusEnum;
use App\Models\Products\Updates\ProductUpdateBatch;
use App\Models\Products\Updates\ProductUpdateItem;
use Illuminate\Support\Facades\DB;

class ProductUpdateBatchStatusService
{
    private const string NO_ITEMS_REASON = 'No update items were queued';

    public function __construct(private readonly ProductBatchErrorAuditService $error_audit_service)
    {
    }

    /**
     * Sets the status, counters, finish time and errors of an update batch from the items that were sent to a shop.
     * The lock on the batch row makes the last of several parallel jobs see every finished item, and keeps one error
     * file per batch. A batch without sent items keeps the result of its preparation. A batch in progress without any
     * items has nothing left to wait for and ends as failed.
     *
     * @param  array<string, mixed>  $options  Added to the stored options of the batch.
     */
    public function recalculate(int $batch_id, array $options = []): void
    {
        if ($batch_id <= 0) {
            return;
        }

        DB::transaction(function () use ($batch_id, $options): void {
            $batch = ProductUpdateBatch::query()->whereKey($batch_id)->lockForUpdate()->first();
            if (! $batch instanceof ProductUpdateBatch) {
                return;
            }

            $status_counters = ProductUpdateItem::resolveStatusCountersByBatchId($batch_id);
            $has_sent_items  = $status_counters['total'] > 0;
            if (! $has_sent_items && (! $batch->isProcessing() || $batch->items()->exists())) {
                return;
            }

            $failed_count   = $status_counters['failed'];
            $updated_count  = $status_counters['successed'];
            $in_progress    = $status_counters['processing'] > 0;
            $finished_at    = $in_progress ? null : now();
            $stored_options = $batch->getAttribute('options');

            $status = match (true) {
                ! $has_sent_items   => ProductUpdateBatchesStatusEnum::FAILED,
                $in_progress        => ProductUpdateBatchesStatusEnum::PROCESSING,
                $failed_count === 0 => ProductUpdateBatchesStatusEnum::COMPLETED,
                $updated_count > 0  => ProductUpdateBatchesStatusEnum::PARTIAL_FAILED,
                default             => ProductUpdateBatchesStatusEnum::FAILED,
            };

            // While items are in progress, an earlier error file stays available. A batch without failed items loses it.
            $errors = $in_progress ? [] : $this->error_audit_service->syncUpdateBatchAudit(
                $batch,
                ProductUpdateItem::failedAuditDetails($batch_id, 'update'),
                reason: $has_sent_items ? null : self::NO_ITEMS_REASON,
            );

            $batch->update([
                'status'          => $status->value,
                'total_items'     => $status_counters['total'],
                'processed_items' => $updated_count + $failed_count,
                'failed_items'    => $failed_count,
                'finished_at'     => $finished_at,
                'options'         => [
                    ...(is_array($stored_options) ? $stored_options : []),
                    ...$options,
                    ...$errors,
                    'update_state'         => $in_progress ? 'processing' : 'finished',
                    'update_total_items'   => $status_counters['total'],
                    'update_success_items' => $updated_count,
                    'update_failed_items'  => $failed_count,
                    'update_finished_at'   => $finished_at?->toDateTimeString(),
                ],
            ]);
        });
    }
}
