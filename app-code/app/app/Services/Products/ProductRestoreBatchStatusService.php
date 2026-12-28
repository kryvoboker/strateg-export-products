<?php

declare(strict_types=1);

namespace App\Services\Products;

use App\Enums\Product\Update\ProductUpdateBatchesStatusEnum;
use App\Enums\Product\Update\ProductUpdateItemsStatusEnum;
use App\Models\Products\Updates\ProductUpdateBatch;
use App\Models\Products\Updates\ProductUpdateItem;
use Illuminate\Support\Facades\DB;

class ProductRestoreBatchStatusService
{
    private const string NO_ITEMS_REASON = 'There were no products to restore';

    public function __construct(private readonly ProductBatchErrorAuditService $error_audit_service)
    {
    }

    /**
     * Sets the status, counters, times and errors of a restore batch from its items. The lock on the batch row makes
     * the last of several parallel jobs see every finished item, and keeps one error file per batch.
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
                    ...($in_progress ? [] : $this->syncErrorAudit($batch, $status_counters['total'])),
                    'restore_state'         => $in_progress ? 'processing' : 'finished',
                    'restore_total_items'   => $status_counters['total'],
                    'restore_success_items' => $success_count,
                    'restore_failed_items'  => $failed_count,
                    'restore_finished_at'   => $finished_at?->toDateTimeString(),
                ],
            ]);
        });
    }

    /**
     * A batch without failed items loses its earlier error and file.
     *
     * @return array{last_error: ?string, error_log_path: ?string}
     */
    private function syncErrorAudit(ProductUpdateBatch $batch, int $total_items): array
    {
        $failed_details = ProductUpdateItem::query()
            ->where('product_update_batch_id', $batch->id)
            ->where('payload->operation', 'restore')
            ->where('status', ProductUpdateItemsStatusEnum::FAILED->value)
            ->orderBy('id')
            ->get(['id', 'product_id', 'payload', 'status', 'error_message'])
            ->map(static fn (ProductUpdateItem $item): array => [
                'status'     => $item->status,
                'item_id'    => $item->id,
                'product_id' => $item->product_id,
                'shop_id'    => $item->getPayloadValue('shop_id'),
                'message'    => filled($item->error_message) ? $item->error_message : 'Unknown error',
            ])
            ->all();

        return $this->error_audit_service->syncUpdateBatchAudit(
            $batch,
            $failed_details,
            reason: $total_items === 0 ? self::NO_ITEMS_REASON : null,
        );
    }
}
