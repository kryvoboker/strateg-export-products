<?php

declare(strict_types=1);

namespace App\Services\Products;

use App\Enums\Product\Delete\ProductDeleteBatchesStatusEnum;
use App\Models\Products\Deletes\ProductDeleteBatch;
use App\Models\Products\Deletes\ProductDeleteItem;
use Illuminate\Support\Facades\DB;

class ProductDeleteBatchStatusService
{
    private const string NO_ITEMS_REASON = 'No delete items were queued';

    public function __construct(private readonly ProductBatchErrorAuditService $error_audit_service)
    {
    }

    /**
     * Sets the status, counters, finish time and errors of a delete batch from all its items: sending changes the
     * prepared item itself, so failed file rows count too. The lock on the batch row makes the last of several parallel
     * jobs see every finished item, and keeps one error file per batch.
     */
    public function recalculate(int $batch_id): void
    {
        if ($batch_id <= 0) {
            return;
        }

        DB::transaction(function () use ($batch_id): void {
            $batch = ProductDeleteBatch::query()->whereKey($batch_id)->lockForUpdate()->first();
            if (! $batch instanceof ProductDeleteBatch) {
                return;
            }

            $status_counters = ProductDeleteItem::resolveStatusCountersByBatchId($batch_id);
            $has_items       = $status_counters['total'] > 0;
            $deleted_count   = $status_counters['deleted'];
            $failed_count    = $status_counters['failed'];
            $in_progress     = $status_counters['processing'] > 0;
            $finished_at     = $in_progress ? null : now();
            $stored_options  = $batch->getAttribute('options');

            $status = match (true) {
                ! $has_items                            => ProductDeleteBatchesStatusEnum::FAILED,
                $in_progress                            => ProductDeleteBatchesStatusEnum::PROCESSING,
                $deleted_count > 0 && $failed_count > 0 => ProductDeleteBatchesStatusEnum::PARTIAL_FAILED,
                $deleted_count > 0                      => ProductDeleteBatchesStatusEnum::COMPLETED,
                $failed_count > 0                       => ProductDeleteBatchesStatusEnum::FAILED,
                default                                 => ProductDeleteBatchesStatusEnum::PROCESSING,
            };

            // Without a final status an earlier error file stays available. A batch without failed items loses it.
            $errors = $status === ProductDeleteBatchesStatusEnum::PROCESSING ? [] : $this->error_audit_service->syncDeleteBatchAudit(
                $batch,
                ProductDeleteItem::failedAuditDetails($batch_id),
                reason: $has_items ? null : self::NO_ITEMS_REASON,
            );

            $batch->update([
                'status'          => $status->value,
                'total_items'     => $status_counters['total'],
                'processed_items' => $deleted_count + $failed_count,
                'failed_items'    => $failed_count,
                'finished_at'     => $finished_at,
                'options'         => [
                    ...(is_array($stored_options) ? $stored_options : []),
                    ...$errors,
                    'delete_state' => match (true) {
                        ! $has_items => 'failed',
                        $in_progress => 'processing',
                        default      => 'finished',
                    },
                    'delete_finished_at' => $finished_at?->toDateTimeString(),
                ],
            ]);
        });
    }
}
