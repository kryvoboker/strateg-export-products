<?php

declare(strict_types=1);

namespace App\Services\Products;

use App\Enums\Product\Export\ProductExportItemsStatusEnum;
use App\Jobs\ProcessProductExportItemJob;
use App\Models\Products\Exports\ProductExportItem;
use App\Models\Products\Imports\ProductImportBatch;
use Illuminate\Queue\DatabaseQueue;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Queue;
use RuntimeException;

class ProductExportRecoveryService
{
    public function recoverStaleItems(): int
    {
        $queue = Queue::connection();
        if (! $queue instanceof DatabaseQueue) {
            throw new RuntimeException('Product export recovery requires the configured database queue connection.');
        }

        $live_item_ids   = $this->getPendingOrReservedExportItemIds($queue);
        $cutoff          = now()->subSeconds($this->staleAfterSeconds());
        $recovered_count = 0;

        ProductExportItem::query()
            ->where('batchable_type', ProductImportBatch::class)
            ->whereIn('status', [
                ProductExportItemsStatusEnum::QUEUED->value,
                ProductExportItemsStatusEnum::PROCESSING->value,
            ])
            ->where('updated_at', '<=', $cutoff)
            ->orderBy('id')
            ->chunkById(100, function ($items) use (&$recovered_count, $live_item_ids): void {
                foreach ($items as $item) {
                    if (isset($live_item_ids[(int) $item->id])) {
                        continue;
                    }

                    if ($this->markStaleForReview((int) $item->id)) {
                        $recovered_count++;
                    }
                }
            });

        return $recovered_count;
    }

    private function staleAfterSeconds(): int
    {
        $retry_after          = $this->positiveConfigInt('queue.connections.database.retry_after', 90);
        $worker_timeout       = $this->positiveConfigInt('queue.worker_timeout', 60);
        $configured_threshold = $this->positiveConfigInt('product_exports.stale_after_seconds', 300);
        $safe_threshold       = ($retry_after * 2) + $worker_timeout + 60;

        return max($configured_threshold, $safe_threshold);
    }

    private function positiveConfigInt(string $key, int $default): int
    {
        $value = config($key, $default);
        if (! is_numeric($value)) {
            return $default;
        }

        return max((int) $value, 1);
    }

    /**
     * @return array<int, true>
     */
    private function getPendingOrReservedExportItemIds(DatabaseQueue $queue): array
    {
        $jobs = $queue->allPendingJobs()
            ->concat($queue->allDelayedJobs())
            ->concat($queue->allReservedJobs());
        $item_ids = [];

        foreach ($jobs as $job) {
            if ($job->name !== ProcessProductExportItemJob::class) {
                continue;
            }

            $command = data_get($job->payload, 'data.command');
            if (! is_string($command) || preg_match('/s:\\d+:"product_export_item_id";i:(\\d+);/', $command, $matches) !== 1) {
                continue;
            }

            $item_ids[(int) $matches[1]] = true;
        }

        return $item_ids;
    }

    private function markStaleForReview(int $export_item_id): bool
    {
        return DB::transaction(function () use ($export_item_id): bool {
            $item = ProductExportItem::query()->whereKey($export_item_id)->lockForUpdate()->first();
            if (! $item instanceof ProductExportItem || ! in_array($item->status, [
                ProductExportItemsStatusEnum::QUEUED->value,
                ProductExportItemsStatusEnum::PROCESSING->value,
            ], true)) {
                return false;
            }

            $was_processing = $item->status === ProductExportItemsStatusEnum::PROCESSING->value;
            $item_payload   = $item->getAttribute('payload');
            $payload        = is_array($item_payload) ? $item_payload : [];
            $payload        = [
                ...$payload,
                'failure_reason'           => 'stale_export_requires_review',
                'stale_reason'             => $was_processing ? 'worker_disappeared' : 'queued_job_missing',
                'remote_outcome_ambiguous' => $was_processing,
            ];

            $item->update([
                'status'        => ProductExportItemsStatusEnum::FAILED->value,
                'error_message' => $was_processing
                    ? 'The export worker stopped without a persisted result. The remote outcome is unknown; inspect the shop before retrying.'
                    : 'The queued export job is no longer present in the queue. Review dispatch state before retrying.',
                'processed_at' => now(),
                'payload'      => $payload,
            ]);

            app(ProductExportBatchStatusService::class)->recalculate((int) $item->batchable_id);

            return true;
        });
    }
}
