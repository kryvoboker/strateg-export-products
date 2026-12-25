<?php

declare(strict_types=1);

namespace App\Services\Products;

use App\Enums\Product\Export\ProductExportItemsStatusEnum;
use App\Enums\Product\Import\ProductImportBatchesStatusEnum;
use App\Enums\Product\Import\ProductImportItemsStatusEnum;
use App\Jobs\ProcessProductExportItemJob;
use App\Models\Products\Exports\ProductExportItem;
use App\Models\Products\Imports\ProductImportBatch;
use App\Models\Products\Imports\ProductImportItem;
use App\Models\Products\ProductShop;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ProductExportQueueService
{
    private const int RETRY_CHUNK_SIZE = 200;

    /**
     * @param  Collection<int, ProductImportBatch>  $records
     * @param  list<int>  $shop_ids
     * @return array<string, int>
     */
    public function queueForImportBatches(Collection $records, array $shop_ids, ?int $user_id = null): array
    {
        $normalized_shop_ids = $this->normalizeShopIds($shop_ids);

        $summary = [
            'batches_selected'           => $records->count(),
            'batches_skipped_processing' => 0,
            'products_total'             => 0,
            'exports_queued'             => 0,
            'already_failed'             => 0,
            'already_queued_or_exported' => 0,
            'skipped_not_bound'          => 0,
            'errors'                     => 0,
        ];

        foreach ($records as $batch) {
            if (! $batch instanceof ProductImportBatch) {
                continue;
            }

            if ($batch->isProcessing()) {
                $summary['batches_skipped_processing']++;

                continue;
            }

            $product_ids = $batch->items()
                ->whereNotNull('product_id')
                ->whereIn('status', [
                    ProductImportItemsStatusEnum::SUCCESSED->value,
                    ProductImportItemsStatusEnum::NORMALIZED->value,
                ])
                ->pluck('product_id')
                ->map(integer_value(...))
                ->filter(static fn (int $product_id): bool => $product_id > 0)
                ->unique()
                ->values()
                ->all();

            $summary['products_total'] += count($product_ids);
            $queued_for_batch = false;

            foreach ($product_ids as $product_id) {
                $item_summary = $this->queueExportForProduct(
                    $product_id,
                    (int) $batch->id,
                    $normalized_shop_ids,
                    $user_id,
                );

                $summary['exports_queued'] += $item_summary['exports_queued'];
                $summary['already_failed'] += $item_summary['already_failed'];
                $summary['already_queued_or_exported'] += $item_summary['already_queued_or_exported'];
                $summary['skipped_not_bound'] += $item_summary['skipped_not_bound'];
                $summary['errors'] += $item_summary['errors'];
                $queued_for_batch = $queued_for_batch || $item_summary['exports_queued'] > 0;
            }

            if ($queued_for_batch) {
                $this->markBatchAsExporting((int) $batch->id);
            }

            ProductImportBatch::query()->whereKey((int) $batch->id)->update([
                'total_items' => ProductImportItem::query()
                    ->where('product_import_batch_id', (int) $batch->id)
                    ->count(),
            ]);
        }

        return $summary;
    }

    /**
     * @param  Collection<int, ProductImportItem>  $records
     * @param  list<int>  $shop_ids
     * @return array<string, int>
     */
    public function queueForImportItems(Collection $records, array $shop_ids, ?int $user_id = null): array
    {
        $normalized_shop_ids = $this->normalizeShopIds($shop_ids);

        $summary = [
            'items_selected'                => $records->count(),
            'items_skipped_processing'      => 0,
            'items_skipped_without_product' => 0,
            'products_total'                => 0,
            'exports_queued'                => 0,
            'already_failed'                => 0,
            'already_queued_or_exported'    => 0,
            'skipped_not_bound'             => 0,
            'errors'                        => 0,
        ];
        $batch_ids_to_mark = [];

        foreach ($records as $record) {
            if (! $record instanceof ProductImportItem) {
                continue;
            }

            if ($record->status === ProductImportItemsStatusEnum::PROCESSING->value) {
                $summary['items_skipped_processing']++;

                continue;
            }

            $product_id = (int) ($record->product_id ?? 0);
            if ($product_id <= 0) {
                $summary['items_skipped_without_product']++;

                continue;
            }

            $batch_id     = (int) ($record->product_import_batch_id ?? 0);
            $item_summary = $this->queueExportForProduct(
                $product_id,
                $batch_id,
                $normalized_shop_ids,
                $user_id,
            );

            $summary['products_total'] += $item_summary['products_total'];
            $summary['exports_queued'] += $item_summary['exports_queued'];
            $summary['already_failed'] += $item_summary['already_failed'];
            $summary['already_queued_or_exported'] += $item_summary['already_queued_or_exported'];
            $summary['skipped_not_bound'] += $item_summary['skipped_not_bound'];
            $summary['errors'] += $item_summary['errors'];
            if ($item_summary['exports_queued'] > 0 && $batch_id > 0) {
                $batch_ids_to_mark[$batch_id] = true;
            }
        }

        foreach (array_keys($batch_ids_to_mark) as $batch_id) {
            $this->markBatchAsExporting((int) $batch_id);
        }

        return $summary;
    }

    /**
     * @param  list<int>  $shop_ids
     * @return array<string, int>
     */
    public function queueForSingleImportItem(ProductImportItem $record, array $shop_ids, ?int $user_id = null): array
    {
        $product_id = (int) ($record->product_id ?? 0);
        $batch_id   = (int) ($record->product_import_batch_id ?? 0);

        $summary = $this->queueExportForProduct(
            $product_id,
            $batch_id,
            $this->normalizeShopIds($shop_ids),
            $user_id,
        );

        if ($summary['exports_queued'] > 0 && $batch_id > 0) {
            $this->markBatchAsExporting($batch_id);
        }

        return $summary;
    }

    /**
     * @param  Collection<int, ProductImportBatch>  $records
     * @return array{failed_found: int, queued: int, skipped_not_bound: int, skipped_ambiguous: int}
     */
    public function retryFailedForImportBatches(Collection $records, bool $retry_ambiguous = false): array
    {
        $batch_ids = $records->map(static fn (ProductImportBatch $batch): int => (int) $batch->id)->all();

        return $this->retryFailedItems(
            ProductExportItem::query()
                ->where('batchable_type', ProductImportBatch::class)
                ->whereIn('batchable_id', $batch_ids),
            $retry_ambiguous,
        );
    }

    /**
     * @param  Collection<int, ProductImportItem>  $records
     * @return array{failed_found: int, queued: int, skipped_not_bound: int, skipped_ambiguous: int}
     */
    public function retryFailedForImportItems(Collection $records, bool $retry_ambiguous = false): array
    {
        $product_ids_by_batch = [];

        foreach ($records as $record) {
            $product_ids_by_batch[(int) $record->product_import_batch_id][] = (int) $record->product_id;
        }

        return $this->retryFailedItems(
            ProductExportItem::query()
                ->where('batchable_type', ProductImportBatch::class)
                ->where(static function (Builder $query) use ($product_ids_by_batch): void {
                    // Without a selection the group must match nothing instead of everything.
                    $query->whereIn('batchable_id', []);

                    foreach ($product_ids_by_batch as $batch_id => $product_ids) {
                        $query->orWhere(static fn (Builder $query): Builder => $query
                            ->where('batchable_id', $batch_id)
                            ->whereIn('product_id', $product_ids));
                    }
                }),
            $retry_ambiguous,
        );
    }

    /**
     * @return array{failed_found: int, queued: int, skipped_not_bound: int, skipped_ambiguous: int}
     */
    public function retryFailedForSingleImportItem(ProductImportItem $record, bool $retry_ambiguous = false): array
    {
        return $this->retryFailedForImportItems(collect([$record]), $retry_ambiguous);
    }

    /**
     * The only retry rule: an item is queued when its product is bound to its shop now and its result
     * in the shop is known, or the user confirmed that the shop was checked.
     *
     * @param  Builder<ProductExportItem>  $query
     * @return array{failed_found: int, queued: int, skipped_not_bound: int, skipped_ambiguous: int}
     */
    private function retryFailedItems(Builder $query, bool $retry_ambiguous): array
    {
        $summary = [
            'failed_found'      => 0,
            'queued'            => 0,
            'skipped_not_bound' => 0,
            'skipped_ambiguous' => 0,
        ];
        $queued_batch_ids = [];

        $query
            ->where('status', ProductExportItemsStatusEnum::FAILED->value)
            ->chunkById(self::RETRY_CHUNK_SIZE, function (Collection $items) use (&$summary, &$queued_batch_ids, $retry_ambiguous): void {
                $bindings = $this->resolveBindings($items);
                $summary['failed_found'] += $items->count();

                foreach ($items as $item) {
                    if (! isset($bindings[$this->bindingKey($item->product_id, data_get($item->payload, 'shop_id'))])) {
                        $summary['skipped_not_bound']++;

                        continue;
                    }

                    $result = $this->requeueFailedItem((int) $item->id, $retry_ambiguous);
                    if ($result === null) {
                        continue;
                    }

                    $summary[$result]++;
                    if ($result === 'queued') {
                        ProcessProductExportItemJob::dispatch((int) $item->id);
                        $queued_batch_ids[(int) $item->batchable_id] = true;
                    }
                }
            });

        foreach (array_keys($queued_batch_ids) as $batch_id) {
            $this->markBatchAsExporting($batch_id);
        }

        return $summary;
    }

    /**
     * @param  Collection<int, ProductExportItem>  $items
     * @return array<string, true>
     */
    private function resolveBindings(Collection $items): array
    {
        $bindings = [];

        $product_shops = ProductShop::query()
            ->whereIn('product_id', $items->pluck('product_id')->unique())
            ->get(['product_id', 'shop_id']);

        foreach ($product_shops as $product_shop) {
            $bindings[$this->bindingKey($product_shop->product_id, $product_shop->shop_id)] = true;
        }

        return $bindings;
    }

    private function bindingKey(mixed $product_id, mixed $shop_id): string
    {
        return integer_value($product_id) . ':' . integer_value($shop_id);
    }

    /**
     * The row lock lets only one of two overlapping retries queue the item.
     *
     * @return 'queued'|'skipped_ambiguous'|null null when another process took the item
     */
    private function requeueFailedItem(int $export_item_id, bool $retry_ambiguous): ?string
    {
        return DB::transaction(static function () use ($export_item_id, $retry_ambiguous): ?string {
            $item = ProductExportItem::query()->whereKey($export_item_id)->lockForUpdate()->first();
            if (! $item instanceof ProductExportItem || $item->status !== ProductExportItemsStatusEnum::FAILED->value) {
                return null;
            }

            $payload = is_array($item->payload) ? $item->payload : [];
            if (! $retry_ambiguous && (bool) ($payload['remote_outcome_ambiguous'] ?? false)) {
                return 'skipped_ambiguous';
            }

            $item->update([
                'status'        => ProductExportItemsStatusEnum::QUEUED->value,
                'error_message' => null,
                'processed_at'  => null,
                'payload'       => Arr::except($payload, [
                    'execution_claimed_at',
                    'failure_reason',
                    'stale_reason',
                    'remote_outcome_ambiguous',
                ]),
            ]);

            return 'queued';
        });
    }

    /**
     * @param  list<int>  $shop_ids
     * @return array<string, int>
     */
    private function queueExportForProduct(int $requested_product_id, int $batch_id, array $shop_ids, ?int $user_id): array
    {
        $summary = [
            'products_total'             => 0,
            'exports_queued'             => 0,
            'already_failed'             => 0,
            'already_queued_or_exported' => 0,
            'skipped_not_bound'          => 0,
            'errors'                     => 0,
        ];

        if ($requested_product_id <= 0 || $batch_id <= 0) {
            return $summary;
        }

        $summary['products_total'] = 1;

        foreach ($shop_ids as $shop_id) {
            try {
                $product_shop = ProductShop::resolveLatestByProductAndShop($requested_product_id, $shop_id);
                if (! $product_shop instanceof ProductShop) {
                    $this->markExportAsFailedForNotBoundShop($batch_id, $requested_product_id, $shop_id, $user_id);
                    $summary['skipped_not_bound']++;

                    continue;
                }

                $target_product_id = (int) ($product_shop->product_id ?? 0);
                if ($target_product_id <= 0) {
                    $this->markExportAsFailedForNotBoundShop($batch_id, $requested_product_id, $shop_id, $user_id);
                    $summary['skipped_not_bound']++;

                    continue;
                }

                $resolved_batch_id = (int) ($product_shop->product_import_batch_id ?? 0);
                if ($resolved_batch_id <= 0) {
                    $resolved_batch_id = $batch_id;
                }

                $existing_export_item = ProductExportItem::query()
                    ->forBatchProductShop($resolved_batch_id, $target_product_id, $shop_id)
                    ->orderByDesc('id')
                    ->first();

                if ($existing_export_item instanceof ProductExportItem) {
                    if ($existing_export_item->status === ProductExportItemsStatusEnum::FAILED->value) {
                        $summary['already_failed']++;
                    } else {
                        $summary['already_queued_or_exported']++;
                    }

                    continue;
                }

                $export_item = ProductExportItem::query()->create([
                    'batchable_type' => ProductImportBatch::class,
                    'batchable_id'   => $resolved_batch_id,
                    'product_id'     => $target_product_id,
                    'payload'        => [
                        'shop_id'              => $shop_id,
                        'requested_product_id' => $requested_product_id,
                        'target_product_id'    => $target_product_id,
                        'requested_by_user_id' => $user_id,
                    ],
                    'status'        => ProductExportItemsStatusEnum::QUEUED->value,
                    'error_message' => null,
                    'processed_at'  => null,
                ]);

                ProcessProductExportItemJob::dispatch((int) $export_item->id);
                $summary['exports_queued']++;

            } catch (\Throwable $exception) {
                $summary['errors']++;

                Log::channel('stack')->error('Product export queue preparation failed', [
                    'service'              => self::class,
                    'requested_product_id' => $requested_product_id,
                    'batch_id'             => $batch_id,
                    'shop_id'              => $shop_id,
                    'requested_by_user_id' => $user_id,
                    'message'              => $exception->getMessage(),
                    'file'                 => $exception->getFile(),
                    'line'                 => $exception->getLine(),
                ]);
            }
        }

        return $summary;
    }

    private function markExportAsFailedForNotBoundShop(int $batch_id, int $product_id, int $shop_id, ?int $user_id): void
    {
        if ($batch_id <= 0 || $product_id <= 0 || $shop_id <= 0) {
            return;
        }

        $error_message = 'Product is not bound to selected shop. Export skipped.';

        $existing_export_item = ProductExportItem::query()
            ->forBatchProductShop($batch_id, $product_id, $shop_id)
            ->orderByDesc('id')
            ->first();

        if ($existing_export_item instanceof ProductExportItem) {
            $existing_export_item->update([
                'status'        => ProductExportItemsStatusEnum::FAILED->value,
                'error_message' => $error_message,
                'processed_at'  => now(),
                'payload'       => [
                    ...(is_array($existing_export_item->payload) ? $existing_export_item->payload : []),
                    'shop_id'              => $shop_id,
                    'requested_product_id' => $product_id,
                    'target_product_id'    => null,
                    'failure_reason'       => 'not_bound_to_shop',
                    'requested_by_user_id' => $user_id,
                ],
            ]);
        } else {
            ProductExportItem::query()->create([
                'batchable_type' => ProductImportBatch::class,
                'batchable_id'   => $batch_id,
                'product_id'     => $product_id,
                'payload'        => [
                    'shop_id'              => $shop_id,
                    'requested_product_id' => $product_id,
                    'target_product_id'    => null,
                    'failure_reason'       => 'not_bound_to_shop',
                    'requested_by_user_id' => $user_id,
                ],
                'status'        => ProductExportItemsStatusEnum::FAILED->value,
                'error_message' => $error_message,
                'processed_at'  => now(),
            ]);
        }

        Log::channel('stack')->warning('Product export skipped: product is not bound to selected shop', [
            'service'              => self::class,
            'batch_id'             => $batch_id,
            'product_id'           => $product_id,
            'shop_id'              => $shop_id,
            'requested_by_user_id' => $user_id,
        ]);
    }

    private function markBatchAsExporting(int $batch_id): void
    {
        if ($batch_id <= 0) {
            return;
        }

        $batch = ProductImportBatch::query()->find($batch_id);
        if (! $batch instanceof ProductImportBatch) {
            return;
        }

        $batch->update([
            'status'  => ProductImportBatchesStatusEnum::PROCESSING->value,
            'options' => [
                ...($batch->options ?? []),
                'export_state'           => 'queued',
                'export_queued_at'       => now()->toDateTimeString(),
                'export_started_at'      => null,
                'export_finished_at'     => null,
                'export_review_required' => false,
            ],
        ]);

        app(ProductExportBatchStatusService::class)->recalculate($batch_id);
    }

    /**
     * @param  list<int>  $shop_ids
     * @return list<int>
     */
    private function normalizeShopIds(array $shop_ids): array
    {
        return normalize_positive_int_list($shop_ids);
    }
}
