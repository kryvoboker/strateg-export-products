<?php

declare(strict_types=1);

namespace App\Services\Products;

use App\Enums\Product\Export\ProductExportItemsStatusEnum;
use App\Enums\Product\Import\ProductImportBatchesStatusEnum;
use App\Models\Products\Exports\ProductExportItem;
use App\Models\Products\Imports\ProductImportBatch;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class ProductExportBatchStatusService
{
    public function recalculate(int $batch_id): void
    {
        if ($batch_id <= 0) {
            return;
        }

        DB::transaction(function () use ($batch_id): void {
            $batch = ProductImportBatch::query()->whereKey($batch_id)->lockForUpdate()->first();
            if (! $batch instanceof ProductImportBatch) {
                return;
            }

            $status_counters = ProductExportItem::getBatchableStatusCounters(ProductImportBatch::class, $batch_id);
            if ($status_counters['total'] <= 0) {
                return;
            }

            $batch_options    = $batch->getAttribute('options');
            $options          = is_array($batch_options) ? $batch_options : [];
            $queued_count     = $status_counters['queued'];
            $processing_count = $status_counters['processing'];
            $failed_count     = $status_counters['failed'];
            $exported_count   = $status_counters['exported'];
            $review_item      = ProductExportItem::query()
                ->forBatchable(ProductImportBatch::class, $batch_id)
                ->where('status', ProductExportItemsStatusEnum::FAILED->value)
                ->where(static fn (Builder $query): Builder => $query
                    ->where('payload->failure_reason', 'stale_export_requires_review')
                    ->orWhere('payload->remote_outcome_ambiguous', true))
                ->orderByDesc('updated_at')
                ->first(['id', 'product_id', 'error_message']);
            $review_required = $review_item instanceof ProductExportItem;

            $options = [
                ...$options,
                'export_state'            => $processing_count > 0 ? 'processing' : ($queued_count > 0 ? 'queued' : 'finished'),
                'export_total_items'      => $status_counters['total'],
                'export_queued_items'     => $queued_count,
                'export_processing_items' => $processing_count,
                'export_exported_items'   => $exported_count,
                'export_failed_items'     => $failed_count,
                'export_review_required'  => $review_required,
                'export_review_message'   => $review_required
                    ? 'Product #' . $review_item->product_id . ': ' . $review_item->error_message
                    : null,
            ];

            if ($processing_count > 0 || $queued_count > 0) {
                if ($processing_count > 0 && empty($options['export_started_at'])) {
                    $options['export_started_at'] = now()->toDateTimeString();
                }

                $options['export_finished_at'] = null;
                $batch->update([
                    'status'  => ProductImportBatchesStatusEnum::PROCESSING->value,
                    'options' => $options,
                ]);

                return;
            }

            $final_status = match (true) {
                $failed_count > 0 && $exported_count > 0   => ProductImportBatchesStatusEnum::PARTIAL_FAILED->value,
                $failed_count > 0 && $exported_count === 0 => ProductImportBatchesStatusEnum::FAILED->value,
                default                                    => ProductImportBatchesStatusEnum::COMPLETED->value,
            };

            $options['export_finished_at'] = now()->toDateTimeString();
            $batch->update([
                'status'  => $final_status,
                'options' => $options,
            ]);
        });
    }
}
