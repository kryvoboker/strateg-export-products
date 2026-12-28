<?php

declare(strict_types=1);

namespace App\Services\Products;

use App\Enums\Product\Update\ProductUpdateBatchesStatusEnum;
use App\Enums\Product\Update\ProductUpdateBatchesSourceTypeEnum;
use App\Enums\Product\Update\ProductUpdateItemsStatusEnum;
use App\Filament\Resources\ProductUpdates\Pages\ListProductUpdateBatches;
use App\Jobs\ProcessProductUpdateItemJob;
use App\Models\Products\Product;
use App\Models\Products\ProductShop;
use App\Models\Products\Updates\ProductUpdateBatch;
use App\Models\Products\Updates\ProductUpdateItem;
use App\Services\Products\Payload\ProductUpdateScopeService;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ProductUpdateQueueService
{
    public function __construct(
        private readonly ProductUpdateInstructionsBuilder $instructions_builder,
        private readonly ProductUpdateBatchStatusService $batch_status_service,
    ) {}

    /**
     * @param  iterable<mixed>  $records
     * @param  list<int>  $shop_ids
     * @param  array<mixed>  $update_modes  State of `ApiUpdateModeSchema`; the values come from each product.
     * @return array<string, int>
     */
    public function queueForCatalogProducts(
        iterable $records,
        array $shop_ids,
        ?int $requested_by_user_id = null,
        array $update_modes = [],
    ): array {
        $normalized_shop_ids = normalize_positive_int_list($shop_ids);

        $summary = [
            'products_total'              => 0,
            'shops_total'                 => count($normalized_shop_ids),
            'updates_queued'              => 0,
            'already_failed'              => 0,
            'already_queued_or_exported'  => 0,
            'skipped_not_bound'           => 0,
            'skipped_without_external_id' => 0,
            'failed_created'              => 0,
            'errors'                      => 0,
        ];

        if ($normalized_shop_ids === []) {
            return $summary;
        }

        $batch = $this->createUpdateBatch(
            ProductUpdateBatchesSourceTypeEnum::LOCAL_PRODUCTS->value,
            'Catalog products local update',
            ['triggered_from' => 'catalog_products'],
            $requested_by_user_id,
        );

        try {
            foreach ($records as $record) {
                if (! $record instanceof Product) {
                    continue;
                }

                $summary['products_total']++;
                $product_id          = (int) ($record->id ?? 0);
                $update_instructions = $this->instructions_builder->build($record, $update_modes);

                foreach ($normalized_shop_ids as $shop_id) {
                    $queued_result = $this->queueUpdateForBatchProductShop(
                        (int) $batch->id,
                        $product_id,
                        $shop_id,
                        $requested_by_user_id,
                        'catalog_products',
                        $update_instructions,
                        false,
                    );

                    $summary['updates_queued'] += $queued_result['updates_queued'] ?? 0;
                    $summary['already_failed'] += $queued_result['already_failed'] ?? 0;
                    $summary['already_queued_or_exported'] += $queued_result['already_queued_or_exported'] ?? 0;
                    $summary['skipped_not_bound'] += $queued_result['skipped_not_bound'] ?? 0;
                    $summary['skipped_without_external_id'] += $queued_result['skipped_without_external_id'] ?? 0;
                    $summary['failed_created'] += $queued_result['failed_created'] ?? 0;
                    $summary['errors'] += $queued_result['errors'] ?? 0;
                }
            }
        } finally {
            // An interrupted update must not stay in progress.
            $this->batch_status_service->recalculate((int) $batch->id);
        }

        return $summary;
    }

    /**
     * @return array<string, int>
     */
    public function queueSingleCatalogProductUpdate(
        int $batch_id,
        int $product_id,
        int $shop_id,
        ?int $requested_by_user_id = null,
    ): array {
        $summary = $this->queueUpdateForBatchProductShop(
            $batch_id,
            $product_id,
            $shop_id,
            $requested_by_user_id,
            'catalog_products',
            [],
            true,
        );

        if ($summary['updates_queued'] + $summary['failed_created'] > 0) {
            $this->batch_status_service->recalculate($batch_id);
        }

        return $summary;
    }

    /**
     * @param  list<int>  $shop_ids
     * @param  array<string, mixed>  $update_instructions
     * @return array<string, int>
     */
    public function queueForEditProductApi(Product $product, array $shop_ids, array $update_instructions, ?int $requested_by_user_id = null): array
    {
        $normalized_shop_ids = normalize_positive_int_list($shop_ids);

        $summary = [
            'products_total'              => 1,
            'shops_total'                 => count($normalized_shop_ids),
            'updates_queued'              => 0,
            'already_failed'              => 0,
            'already_queued_or_exported'  => 0,
            'skipped_not_bound'           => 0,
            'skipped_without_external_id' => 0,
            'failed_created'              => 0,
            'errors'                      => 0,
        ];

        if ($normalized_shop_ids === []) {
            $summary['skipped_not_bound'] = 1;

            return $summary;
        }

        $batch = $this->createUpdateBatch(
            ProductUpdateBatchesSourceTypeEnum::EDIT_PRODUCT_API->value,
            'Edit product API update #'.(int) $product->id,
            [
                'triggered_from' => 'edit_product_page',
                'product_id'     => (int) $product->id,
            ],
            $requested_by_user_id,
        );

        foreach ($normalized_shop_ids as $shop_id) {
            $queued_result = $this->queueUpdateForBatchProductShop(
                (int) $batch->id,
                (int) $product->id,
                $shop_id,
                $requested_by_user_id,
                'edit_product_page',
                $update_instructions,
                false,
            );

            $summary['updates_queued'] += $queued_result['updates_queued'] ?? 0;
            $summary['already_failed'] += $queued_result['already_failed'] ?? 0;
            $summary['already_queued_or_exported'] += $queued_result['already_queued_or_exported'] ?? 0;
            $summary['skipped_not_bound'] += $queued_result['skipped_not_bound'] ?? 0;
            $summary['skipped_without_external_id'] += $queued_result['skipped_without_external_id'] ?? 0;
            $summary['failed_created'] += $queued_result['failed_created'] ?? 0;
            $summary['errors'] += $queued_result['errors'] ?? 0;
        }

        $this->batch_status_service->recalculate((int) $batch->id);

        return $summary;
    }
    /**
     * @param  Collection<int, ProductUpdateBatch>  $records
     * @param  list<int>  $shop_ids
     * @return array<string, int>
     */
    public function queueForUpdateBatches(Collection $records, array $shop_ids, ?int $requested_by_user_id = null): array
    {
        $normalized_shop_ids = normalize_positive_int_list($shop_ids);

        $summary = [
            'batches_selected'            => $records->count(),
            'batches_skipped_processing'  => 0,
            'products_total'              => 0,
            'updates_queued'              => 0,
            'already_failed'              => 0,
            'already_queued_or_exported'  => 0,
            'skipped_not_bound'           => 0,
            'skipped_without_external_id' => 0,
            'errors'                      => 0,
        ];

        foreach ($records as $batch) {
            if (! $batch instanceof ProductUpdateBatch) {
                continue;
            }

            if ($batch->isProcessing()) {
                $summary['batches_skipped_processing']++;

                continue;
            }

            $product_ids = $batch->items()
                ->whereNotNull('product_id')
                ->whereIn('status', [
                    ProductUpdateItemsStatusEnum::SUCCESSED->value,
                    ProductUpdateItemsStatusEnum::NORMALIZED->value,
                    ProductUpdateItemsStatusEnum::NEW->value,
                ])
                ->pluck('product_id')
                ->map(integer_value(...))
                ->filter(static fn (int $product_id): bool => $product_id > 0)
                ->unique()
                ->values()
                ->all();

            $summary['products_total'] += count($product_ids);
            $batch_updates_queued = 0;

            foreach ($product_ids as $product_id) {
                foreach ($normalized_shop_ids as $shop_id) {
                    $queued_result = $this->queueUpdateForBatchProductShop(
                        (int) $batch->id,
                        $product_id,
                        $shop_id,
                        $requested_by_user_id,
                    );

                    $batch_updates_queued += $queued_result['updates_queued'] ?? 0;
                    $summary['updates_queued'] += $queued_result['updates_queued'] ?? 0;
                    $summary['already_failed'] += $queued_result['already_failed'] ?? 0;
                    $summary['already_queued_or_exported'] += $queued_result['already_queued_or_exported'] ?? 0;
                    $summary['skipped_not_bound'] += $queued_result['skipped_not_bound'] ?? 0;
                    $summary['skipped_without_external_id'] += $queued_result['skipped_without_external_id'] ?? 0;
                    $summary['errors'] += $queued_result['errors'] ?? 0;
                }
            }

            // The jobs can end while others are still being queued.
            if ($batch_updates_queued > 0) {
                $this->batch_status_service->recalculate((int) $batch->id);
            }
        }

        return $summary;
    }

    /**
     * @param  Collection<int, ProductUpdateItem>  $records
     * @param  list<int>  $shop_ids
     * @return array<string, int>
     */
    public function queueForUpdateItems(Collection $records, array $shop_ids, ?int $requested_by_user_id = null): array
    {
        $normalized_shop_ids = normalize_positive_int_list($shop_ids);

        $summary = [
            'items_selected'                => $records->count(),
            'items_skipped_processing'      => 0,
            'items_skipped_without_product' => 0,
            'products_total'                => 0,
            'updates_queued'                => 0,
            'already_failed'                => 0,
            'already_queued_or_exported'    => 0,
            'skipped_not_bound'             => 0,
            'skipped_without_external_id'   => 0,
            'errors'                        => 0,
        ];
        $queued_batch_ids = [];

        foreach ($records as $record) {
            if (! $record instanceof ProductUpdateItem) {
                continue;
            }

            if ($record->status === ProductUpdateItemsStatusEnum::PROCESSING->value) {
                $summary['items_skipped_processing']++;

                continue;
            }

            if ((int) ($record->product_id ?? 0) <= 0) {
                $summary['items_skipped_without_product']++;

                continue;
            }

            $item_summary = $this->queueUpdateItemForShops($record, $normalized_shop_ids, $requested_by_user_id);
            if ($item_summary['updates_queued'] > 0) {
                $queued_batch_ids[] = (int) $record->product_update_batch_id;
            }

            $summary['products_total'] += (int) ($item_summary['products_total'] ?? 0);
            $summary['updates_queued'] += (int) ($item_summary['updates_queued'] ?? 0);
            $summary['already_failed'] += (int) ($item_summary['already_failed'] ?? 0);
            $summary['already_queued_or_exported'] += (int) ($item_summary['already_queued_or_exported'] ?? 0);
            $summary['skipped_not_bound'] += (int) ($item_summary['skipped_not_bound'] ?? 0);
            $summary['skipped_without_external_id'] += (int) ($item_summary['skipped_without_external_id'] ?? 0);
            $summary['errors'] += (int) ($item_summary['errors'] ?? 0);
        }

        $this->recalculateBatches($queued_batch_ids);

        return $summary;
    }

    /**
     * @param  list<int>  $shop_ids
     * @return array<string, int>
     */
    public function queueForSingleUpdateItem(ProductUpdateItem $record, array $shop_ids, ?int $requested_by_user_id = null): array
    {
        $summary = $this->queueUpdateItemForShops($record, $shop_ids, $requested_by_user_id);

        if ($summary['updates_queued'] > 0) {
            $this->batch_status_service->recalculate((int) $record->product_update_batch_id);
        }

        return $summary;
    }

    /**
     * @param  list<int>  $shop_ids
     * @return array<string, int>
     */
    private function queueUpdateItemForShops(ProductUpdateItem $record, array $shop_ids, ?int $requested_by_user_id): array
    {
        $summary = [
            'products_total'              => 0,
            'updates_queued'              => 0,
            'already_failed'              => 0,
            'already_queued_or_exported'  => 0,
            'skipped_not_bound'           => 0,
            'skipped_without_external_id' => 0,
            'errors'                      => 0,
        ];

        $product_id = (int) ($record->product_id ?? 0);
        $batch_id   = (int) ($record->product_update_batch_id ?? 0);

        if ($product_id <= 0 || $batch_id <= 0) {
            return $summary;
        }

        $summary['products_total'] = 1;

        foreach (normalize_positive_int_list($shop_ids) as $shop_id) {
            $queued_result = $this->queueUpdateForBatchProductShop(
                $batch_id,
                $product_id,
                $shop_id,
                $requested_by_user_id,
            );

            $summary['updates_queued'] += $queued_result['updates_queued'] ?? 0;
            $summary['already_failed'] += $queued_result['already_failed'] ?? 0;
            $summary['already_queued_or_exported'] += $queued_result['already_queued_or_exported'] ?? 0;
            $summary['skipped_not_bound'] += $queued_result['skipped_not_bound'] ?? 0;
            $summary['skipped_without_external_id'] += $queued_result['skipped_without_external_id'] ?? 0;
            $summary['errors'] += $queued_result['errors'] ?? 0;
        }

        return $summary;
    }

    /**
     * @param  Collection<int, ProductUpdateBatch>  $records
     * @return array<string, int>
     */
    public function retryFailedForUpdateBatches(Collection $records): array
    {
        $batch_ids = $records
            ->map(static fn (ProductUpdateBatch $batch): int => (int) $batch->id)
            ->filter(static fn (int $batch_id): bool => $batch_id > 0)
            ->unique()
            ->values()
            ->all();

        if ($batch_ids === []) {
            return [
                'failed_found' => 0,
                'queued'       => 0,
            ];
        }

        $failed_update_items = ProductUpdateItem::query()
            ->whereIn('product_update_batch_id', $batch_ids)
            ->where('status', ProductUpdateItemsStatusEnum::FAILED->value)
            ->where('payload->operation', 'update')
            ->orderBy('id')
            ->get();

        $started_at = now()->toDateTimeString();
        foreach ($failed_update_items as $failed_update_item) {
            $this->requeueFailedItem($failed_update_item);
        }

        $this->recalculateBatches(
            array_values($failed_update_items->map(static fn (ProductUpdateItem $item): int => (int) $item->product_update_batch_id)->all()),
            ['update_started_at' => $started_at],
        );

        return [
            'failed_found' => $failed_update_items->count(),
            'queued'       => $failed_update_items->count(),
        ];
    }

    /**
     * @param  Collection<int, ProductUpdateItem>  $records
     * @return array<string, int>
     */
    public function retryFailedForUpdateItems(Collection $records): array
    {
        $summary = [
            'failed_found' => 0,
            'queued'       => 0,
        ];
        $started_at       = now()->toDateTimeString();
        $queued_batch_ids = [];

        foreach ($records as $record) {
            if (! $record instanceof ProductUpdateItem) {
                continue;
            }

            if ($record->status !== ProductUpdateItemsStatusEnum::FAILED->value) {
                continue;
            }

            $summary['failed_found']++;

            $this->requeueFailedItem($record);
            $summary['queued']++;
            $queued_batch_ids[] = (int) $record->product_update_batch_id;
        }

        $this->recalculateBatches($queued_batch_ids, ['update_started_at' => $started_at]);

        return $summary;
    }

    /**
     * @return array<string, int>
     */
    public function retryFailedForSingleUpdateItem(ProductUpdateItem $record): array
    {
        if ($record->status !== ProductUpdateItemsStatusEnum::FAILED->value) {
            return [
                'failed_found' => 0,
                'queued'       => 0,
            ];
        }

        $started_at = now()->toDateTimeString();
        $this->requeueFailedItem($record);
        $this->batch_status_service->recalculate((int) $record->product_update_batch_id, ['update_started_at' => $started_at]);

        return [
            'failed_found' => 1,
            'queued'       => 1,
        ];
    }

    private function requeueFailedItem(ProductUpdateItem $item): void
    {
        DB::transaction(static function () use ($item): void {
            $item->update([
                'status'        => ProductUpdateItemsStatusEnum::PROCESSING->value,
                'error_message' => null,
                'processed_at'  => null,
            ]);

            // @phpstan-ignore larastan.dispatchInTransactionAfterCommit (the job must be committed together with its item)
            ProcessProductUpdateItemJob::dispatch((int) $item->id)->beforeCommit();
        });
    }

    /**
     * @param  list<int>  $batch_ids  May repeat.
     * @param  array<string, mixed>  $options
     */
    private function recalculateBatches(array $batch_ids, array $options = []): void
    {
        foreach (array_unique($batch_ids) as $batch_id) {
            $this->batch_status_service->recalculate($batch_id, $options);
        }
    }

    /**
     * @param  array<string, mixed>  $update_instructions
     * @return array<string, int>
     */
    private function queueUpdateForBatchProductShop(
        int $batch_id,
        int $product_id,
        int $shop_id,
        ?int $requested_by_user_id = null,
        string $triggered_from = 'product_update_items',
        array $update_instructions = [],
        bool $resolve_prepared_update_instructions = true,
    ): array {
        $summary = [
            'updates_queued'              => 0,
            'already_failed'              => 0,
            'already_queued_or_exported'  => 0,
            'skipped_not_bound'           => 0,
            'skipped_without_external_id' => 0,
            'failed_created'              => 0,
            'errors'                      => 0,
        ];

        try {
            $existing_update_item = ProductUpdateItem::resolveLatestUpdateOperationItem($batch_id, $product_id, $shop_id);

            if ($existing_update_item instanceof ProductUpdateItem) {
                if ($existing_update_item->status === ProductUpdateItemsStatusEnum::FAILED->value) {
                    $summary['already_failed']++;
                } else {
                    $summary['already_queued_or_exported']++;
                }

                return $summary;
            }

            $product_shop = ProductShop::resolveLatestByProductAndShop($product_id, $shop_id);

            if (! $product_shop instanceof ProductShop) {
                if ($triggered_from !== 'product_update_items') {
                    $this->createFailedUpdateItem(
                        $batch_id,
                        $product_id,
                        $shop_id,
                        'Product is not bound to selected shop',
                        $requested_by_user_id,
                        $triggered_from,
                        $update_instructions,
                    );
                    $summary['failed_created']++;
                }

                $summary['skipped_not_bound']++;

                return $summary;
            }

            $external_product_id = (int) ($product_shop->external_product_id ?? 0);
            if ($external_product_id <= 0) {
                if ($triggered_from !== 'product_update_items') {
                    $this->createFailedUpdateItem(
                        $batch_id,
                        $product_id,
                        $shop_id,
                        'External product id is missing for update',
                        $requested_by_user_id,
                        $triggered_from,
                        $update_instructions,
                    );
                    $summary['failed_created']++;
                }

                $summary['skipped_without_external_id']++;

                return $summary;
            }

            $update_scope = ['mode' => ProductUpdateScopeService::MODE_REPLACE];

            if ($resolve_prepared_update_instructions) {
                [$update_instructions, $touched_rows] = $this->resolvePreparedUpdate($batch_id, $product_id);
                $update_scope                         = ['mode' => ProductUpdateScopeService::MODE_ROWS, 'touched_rows' => $touched_rows];
            }

            DB::transaction(static function () use ($batch_id, $product_id, $shop_id, $external_product_id, $requested_by_user_id, $triggered_from, $update_instructions, $update_scope): void {
                $update_item = ProductUpdateItem::query()->create([
                    'product_update_batch_id' => $batch_id,
                    'product_id'              => $product_id,
                    'payload'                 => [
                        'operation'            => 'update',
                        'shop_id'              => $shop_id,
                        'requested_product_id' => $product_id,
                        'target_product_id'    => $product_id,
                        'external_product_id'  => $external_product_id,
                        'requested_by_user_id' => $requested_by_user_id,
                        'triggered_from'       => $triggered_from,
                        'update_instructions'  => $update_instructions,
                        'update_scope'         => $update_scope,
                    ],
                    'status'        => ProductUpdateItemsStatusEnum::PROCESSING->value,
                    'error_message' => null,
                    'processed_at'  => null,
                ]);

                // @phpstan-ignore larastan.dispatchInTransactionAfterCommit (the job must be committed together with its item)
                ProcessProductUpdateItemJob::dispatch((int) $update_item->id)->beforeCommit();
            });
            $summary['updates_queued']++;

            $this->markBatchAsUpdating($batch_id);
        } catch (\Throwable $exception) {
            $summary['errors']++;

            Log::channel('stack')->error('Failed to queue product update item', [
                'service'    => self::class,
                'batch_id'   => $batch_id,
                'product_id' => $product_id,
                'shop_id'    => $shop_id,
                'message'    => $exception->getMessage(),
                'file'       => $exception->getFile(),
                'line'       => $exception->getLine(),
            ]);
        }

        return $summary;
    }

    /**
     * @param  array<string, mixed>  $update_instructions
     */
    private function createFailedUpdateItem(
        int $batch_id,
        int $product_id,
        int $shop_id,
        string $error_message,
        ?int $requested_by_user_id,
        string $triggered_from,
        array $update_instructions,
    ): void {
        Log::channel('stack')->error('Product update skipped', [
            'service'    => self::class,
            'batch_id'   => $batch_id,
            'product_id' => $product_id,
            'shop_id'    => $shop_id,
            'message'    => $error_message,
        ]);

        ProductUpdateItem::query()->create([
            'product_update_batch_id' => $batch_id,
            'product_id'              => $product_id,
            'payload'                 => [
                'operation'            => 'update',
                'shop_id'              => $shop_id,
                'requested_product_id' => $product_id,
                'target_product_id'    => $product_id,
                'requested_by_user_id' => $requested_by_user_id,
                'triggered_from'       => $triggered_from,
                'update_instructions'  => $update_instructions,
            ],
            'status'        => ProductUpdateItemsStatusEnum::FAILED->value,
            'error_message' => str($error_message)->trim()->limit(10000)->value(),
            'processed_at'  => now(),
        ]);
    }

    /**
     * @return array{array<string, mixed>, array<string, mixed>|null}  Instructions, and the list rows the file row touched
     */
    private function resolvePreparedUpdate(int $batch_id, int $product_id): array
    {
        if ($batch_id <= 0 || $product_id <= 0) {
            return [[], null];
        }

        $prepared_item = ProductUpdateItem::query()
            ->where('product_update_batch_id', $batch_id)
            ->where('product_id', $product_id)
            ->where('payload->operation', 'prepare_update')
            ->orderByDesc('id')
            ->first();

        $prepared_payload = normalize_array_payload($prepared_item?->payload);

        return [
            ListProductUpdateBatches::sanitizeImmutableProductFieldsFromUpdateInstructions(
                normalize_array_payload(Arr::get($prepared_payload, 'update_instructions')),
            ),
            array_key_exists('touched_rows', $prepared_payload) ? normalize_array_payload($prepared_payload['touched_rows']) : null,
        ];
    }

    /**
     * Keeps the batch in progress while its items are being queued. The caller recalculates it at the end, because all
     * items can end earlier. The lock keeps the options that a finished job stores at the same time.
     */
    private function markBatchAsUpdating(int $batch_id): void
    {
        DB::transaction(static function () use ($batch_id): void {
            $batch = ProductUpdateBatch::query()->whereKey($batch_id)->lockForUpdate()->first();
            if (! $batch instanceof ProductUpdateBatch) {
                return;
            }

            $batch->update([
                'status'  => ProductUpdateBatchesStatusEnum::PROCESSING->value,
                'options' => [
                    ...($batch->options ?? []),
                    'update_state'       => 'processing',
                    'update_started_at'  => now()->toDateTimeString(),
                    'update_finished_at' => null,
                ],
            ]);
        });
    }

    /**
     * @param  array<string, mixed>  $extra_options
     */
    private function createUpdateBatch(
        string $source_type,
        string $source_name,
        array $extra_options,
        ?int $requested_by_user_id,
    ): ProductUpdateBatch {
        return ProductUpdateBatch::query()->create([
            'user_id'         => $requested_by_user_id,
            'source_type'     => $source_type,
            'source_name'     => $source_name,
            'source_path'     => null,
            'status'          => ProductUpdateBatchesStatusEnum::PROCESSING->value,
            'total_items'     => 0,
            'processed_items' => 0,
            'failed_items'    => 0,
            'options'         => [
                ...$extra_options,
                'requested_by_user_id' => $requested_by_user_id,
                'update_state'         => 'processing',
                'update_started_at'    => now()->toDateTimeString(),
                'update_finished_at'   => null,
            ],
            'started_at'  => now(),
            'finished_at' => null,
        ]);
    }
}
