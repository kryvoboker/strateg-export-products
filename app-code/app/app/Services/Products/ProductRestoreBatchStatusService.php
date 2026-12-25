<?php

declare(strict_types=1);

namespace App\Services\Products;

use App\Enums\Product\Update\ProductUpdateBatchesStatusEnum;
use App\Models\Products\Updates\ProductUpdateBatch;
use App\Models\Products\Updates\ProductUpdateItem;
use Illuminate\Support\Facades\DB;

class ProductRestoreBatchStatusService
{
    /**
     * Sets the status, counters and times of a restore batch from its items. The lock on the batch row makes the
     * last of several parallel jobs see every finished item.
     *
     * @param  array<string, mixed>  $options  Added to the stored options of the batch.
     */
    public function recalculate(int $batch_id, array $options = []): void
    {
        if ($batch_id <= 0) {
            return;
        }

        DB::transaction(static function () use ($batch_id, $options): void {
            $batch = ProductUpdateBatch::query()->whereKey($batch_id)->lockForUpdate()->first();
            if (! $batch instanceof ProductUpdateBatch) {
                return;
            }

            $status_counters = ProductUpdateItem::resolveStatusCountersByBatchId($batch_id, 'restore');
            $failed_count    = $status_counters['failed'];
            $success_count   = $status_counters['successed'];
            $in_progress     = $status_counters['processing'] > 0;
            $finished_at     = $in_progress ? null : now();
            $stored_options  = $batch->getAttribute('options');

            $status = match (true) {
                $in_progress         => ProductUpdateBatchesStatusEnum::PROCESSING,
                $success_count === 0 => ProductUpdateBatchesStatusEnum::FAILED,
                $failed_count > 0    => ProductUpdateBatchesStatusEnum::PARTIAL_FAILED,
                default              => ProductUpdateBatchesStatusEnum::COMPLETED,
            };

            $batch->update([
                'status'          => $status->value,
                'total_items'     => $status_counters['total'],
                'processed_items' => $success_count + $failed_count,
                'failed_items'    => $failed_count,
                'started_at'      => $batch->getAttribute('started_at') ?? now(),
                'finished_at'     => $finished_at,
                'options'         => [
                    ...(is_array($stored_options) ? $stored_options : []),
                    ...$options,
                    'restore_state'         => $in_progress ? 'processing' : 'finished',
                    'restore_total_items'   => $status_counters['total'],
                    'restore_success_items' => $success_count,
                    'restore_failed_items'  => $failed_count,
                    'restore_finished_at'   => $finished_at?->toDateTimeString(),
                ],
            ]);
        });
    }
}
