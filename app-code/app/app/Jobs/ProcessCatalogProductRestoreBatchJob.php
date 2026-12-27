<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Enums\Product\Update\ProductUpdateBatchesStatusEnum;
use App\Enums\Product\Update\ProductUpdateItemsStatusEnum;
use App\Models\Products\Product;
use App\Models\Products\ProductBackups;
use App\Models\Products\ProductShop;
use App\Models\Products\Updates\ProductUpdateBatch;
use App\Models\Products\Updates\ProductUpdateItem;
use App\Services\Products\ProductRestoreBatchStatusService;
use App\Supports\Services\Products\ProductBackupRestoreService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use stdClass;
use Throwable;

class ProcessCatalogProductRestoreBatchJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private const string STOPPED_MESSAGE = 'The restore of this product was not started: the preparation was stopped';

    /**
     * @param  list<int>  $product_ids
     * @param  list<int>  $shop_ids
     */
    public function __construct(
        public int $product_update_batch_id,
        public array $product_ids,
        public array $shop_ids,
        public ?int $requested_by_user_id = null
    ) {}

    public function handle(ProductBackupRestoreService $backup_restore_service): void
    {
        $batch = ProductUpdateBatch::query()->find($this->product_update_batch_id);
        if (! $batch instanceof ProductUpdateBatch) {
            return;
        }

        $product_ids = $this->positiveUniqueIds($this->product_ids);
        $shop_ids    = $this->positiveUniqueIds($this->shop_ids);

        $summary = [
            'product_update_batch_id'     => (int) $batch->id,
            'requested_by_user_id'        => $this->requested_by_user_id,
            'products_total'              => count($product_ids),
            'shops_total'                 => count($shop_ids),
            'queued'                      => 0,
            'already_exists'              => 0,
            'skipped_invalid_product'     => 0,
            'skipped_not_bound'           => 0,
            'skipped_without_external_id' => 0,
            'skipped_without_backup'      => 0,
            'skipped_invalid_backup'      => 0,
            'failed_created'              => 0,
            'errors'                      => 0,
        ];

        if ($product_ids === [] || $shop_ids === []) {
            $batch->update([
                'status'          => ProductUpdateBatchesStatusEnum::FAILED->value,
                'total_items'     => 0,
                'processed_items' => 0,
                'failed_items'    => 0,
                'finished_at'     => now(),
                'options'         => [
                    ...($batch->options ?? []),
                    'restore_state'         => 'finished',
                    'restore_total_items'   => 0,
                    'restore_success_items' => 0,
                    'restore_failed_items'  => 0,
                    'restore_finished_at'   => now()->toDateTimeString(),
                    'restore_summary'       => $summary,
                ],
            ]);

            Log::channel('stack')->warning('Catalog products restore batch skipped due to empty product_ids or shop_ids', $summary);

            return;
        }

        foreach ($product_ids as $product_id) {
            $product_exists = Product::query()->where('id', $product_id)->exists();
            if (! $product_exists) {
                $summary['skipped_invalid_product']++;

                continue;
            }

            foreach ($shop_ids as $shop_id) {
                try {
                    $existing_item = ProductUpdateItem::query()
                        ->where('product_update_batch_id', (int) $batch->id)
                        ->where('product_id', $product_id)
                        ->where('payload->operation', 'restore')
                        ->where('payload->shop_id', $shop_id)
                        ->orderByDesc('id')
                        ->first();

                    if ($existing_item instanceof ProductUpdateItem) {
                        $summary['already_exists']++;

                        continue;
                    }

                    $product_shop = ProductShop::query()
                        ->where('product_id', $product_id)
                        ->where('shop_id', $shop_id)
                        ->orderByDesc('id')
                        ->first();

                    if (! $product_shop instanceof ProductShop) {
                        $this->createFailedRestoreItem($batch, $product_id, $shop_id, 'Product is not bound to selected shop');
                        $summary['skipped_not_bound']++;
                        $summary['failed_created']++;

                        continue;
                    }

                    $external_product_id = (int) ($product_shop->external_product_id ?? 0);
                    if ($external_product_id <= 0) {
                        $this->createFailedRestoreItem($batch, $product_id, $shop_id, 'External product id is missing for restore');
                        $summary['skipped_without_external_id']++;
                        $summary['failed_created']++;

                        continue;
                    }

                    $backup = $backup_restore_service->resolveLatestValidExternalSnapshotForProductShop(
                        $product_id,
                        $shop_id,
                        $external_product_id
                    );

                    if ($backup === null) {
                        $raw_backup = ProductBackups::getLatestUnusedExternalSnapshotForProductShop(
                            $product_id,
                            $shop_id,
                            $external_product_id
                        );

                        if ($raw_backup === null) {
                            $this->createFailedRestoreItem($batch, $product_id, $shop_id, 'External unused backup is missing for restore');
                            $summary['skipped_without_backup']++;
                            $summary['failed_created']++;
                        } else {
                            $this->createFailedRestoreItem($batch, $product_id, $shop_id, 'External unused backup payload is invalid for restore');
                            $summary['skipped_invalid_backup']++;
                            $summary['failed_created']++;
                        }

                        continue;
                    }

                    $is_queued = $this->createQueuedRestoreItem([
                        'product_update_batch_id' => (int) $batch->id,
                        'product_id'              => $product_id,
                        'payload'                 => [
                            'operation'            => 'restore',
                            'shop_id'              => $shop_id,
                            'requested_product_id' => $product_id,
                            'target_product_id'    => $product_id,
                            'external_product_id'  => $external_product_id,
                            'backup_id'            => (int) $backup->id,
                            'requested_by_user_id' => $this->requested_by_user_id,
                            'triggered_from'       => 'catalog_products',
                        ],
                        'status'        => ProductUpdateItemsStatusEnum::PROCESSING->value,
                        'error_message' => null,
                        'processed_at'  => null,
                    ]);

                    if ($is_queued) {
                        $summary['queued']++;
                    } else {
                        $summary['errors']++;
                    }
                } catch (QueryException $exception) {
                    $sql_state = (string) ($exception->errorInfo[0] ?? '');

                    if ($sql_state === '23505') {
                        $summary['already_exists']++;

                        continue;
                    }

                    Log::channel('stack')->error('Failed to create restore item in catalog restore batch', [
                        'batch_id'   => (int) $batch->id,
                        'product_id' => $product_id,
                        'shop_id'    => $shop_id,
                        'error_msg'  => $exception->getMessage(),
                    ]);

                    $summary['errors']++;
                } catch (Throwable $exception) {
                    Log::channel('stack')->error('Failed to prepare restore item in catalog restore batch', [
                        'batch_id'   => (int) $batch->id,
                        'product_id' => $product_id,
                        'shop_id'    => $shop_id,
                        'error_msg'  => $exception->getMessage(),
                        'file'       => $exception->getFile(),
                        'line'       => $exception->getLine(),
                    ]);

                    $summary['errors']++;
                }
            }
        }

        app(ProductRestoreBatchStatusService::class)->recalculate((int) $batch->id, ['restore_summary' => $summary]);

        Log::channel('daily')->info('Catalog products restore batch prepared', $summary);
    }

    /**
     * The queue calls this after a timeout, and for the abandoned job of a killed worker instead of handle(). The
     * result of the batch follows from its items, so every product that was not prepared gets a failed one.
     */
    public function failed(?Throwable $exception): void
    {
        $batch_id = $this->product_update_batch_id;
        if (! ProductUpdateBatch::query()->whereKey($batch_id)->exists()) {
            return;
        }

        // Written into the query as integers: a large selection would exceed the limit of bound parameters.
        $product_ids = Product::query()
            ->whereIntegerInRaw('id', $this->positiveUniqueIds($this->product_ids))
            ->orderBy('id')
            ->pluck('id')
            ->map(integer_value(...));
        $prepared = ProductUpdateItem::query()
            ->toBase()
            ->where('product_update_batch_id', $batch_id)
            ->where('payload->operation', 'restore')
            ->get(['product_id', 'payload->shop_id as shop_id'])
            ->mapWithKeys(static fn (stdClass $item): array => [integer_value($item->product_id) . ':' . integer_value($item->shop_id) => true]);

        $shop_ids      = $this->positiveUniqueIds($this->shop_ids);
        $missing_items = [];
        foreach ($product_ids as $product_id) {
            foreach ($shop_ids as $shop_id) {
                if ($prepared->has($product_id . ':' . $shop_id)) {
                    continue;
                }

                $attributes      = $this->failedItemAttributes($product_id, $shop_id, self::STOPPED_MESSAGE);
                $missing_items[] = [
                    ...$attributes,
                    'payload'    => json_encode($attributes['payload'], JSON_THROW_ON_ERROR),
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        DB::transaction(static function () use ($missing_items): void {
            foreach (array_chunk($missing_items, 500) as $chunk) {
                ProductUpdateItem::query()->insert($chunk);
            }
        });

        app(ProductRestoreBatchStatusService::class)->recalculate($batch_id);

        Log::channel('stack')->error('Preparation of a catalog restore batch was stopped', [
            'batch_id'      => $batch_id,
            'missing_items' => count($missing_items),
            'error_msg'     => $exception?->getMessage(),
        ]);
    }

    /**
     * @param  array<mixed>  $ids
     * @return list<int>
     */
    private function positiveUniqueIds(array $ids): array
    {
        return array_values(array_unique(array_filter(
            array_map(integer_value(...), $ids),
            static fn (int $id): bool => $id > 0,
        )));
    }

    /**
     * An item without a queued job would stay in progress and block its batch, so both are stored together. When the
     * job cannot be queued, the item is stored as failed. This needs the queue in the database of the application.
     *
     * @param  array<string, mixed>  $attributes
     */
    private function createQueuedRestoreItem(array $attributes): bool
    {
        $restore_item = null;

        try {
            DB::transaction(static function () use ($attributes, &$restore_item): void {
                $restore_item = ProductUpdateItem::query()->create($attributes);
                // @phpstan-ignore larastan.dispatchInTransactionAfterCommit (the job must be committed together with its item)
                ProcessCatalogProductRestoreItemJob::dispatch((int) $restore_item->id)->beforeCommit();
            });

            return true;
        } catch (Throwable $exception) {
            if ($restore_item === null) {
                throw $exception;
            }

            Log::channel('stack')->error('Failed to queue restore item in catalog restore batch', [
                'batch_id'   => $this->product_update_batch_id,
                'product_id' => $restore_item->product_id,
                'shop_id'    => $restore_item->getPayloadValue('shop_id'),
                'error_msg'  => $exception->getMessage(),
                'file'       => $exception->getFile(),
                'line'       => $exception->getLine(),
            ]);

            ProductUpdateItem::query()->create([
                ...$attributes,
                'status'        => ProductUpdateItemsStatusEnum::FAILED->value,
                'error_message' => 'Restore could not be queued',
                'processed_at'  => now(),
            ]);

            return false;
        }
    }

    private function createFailedRestoreItem(ProductUpdateBatch $batch, int $product_id, int $shop_id, string $error_message): void
    {
        Log::channel('daily')->warning('Catalog product restore skipped', [
            'batch_id'   => (int) $batch->id,
            'product_id' => $product_id,
            'shop_id'    => $shop_id,
            'error_msg'  => $error_message,
        ]);

        ProductUpdateItem::query()->create($this->failedItemAttributes($product_id, $shop_id, $error_message));
    }

    /**
     * @return array<string, mixed>
     */
    private function failedItemAttributes(int $product_id, int $shop_id, string $error_message): array
    {
        return [
            'product_update_batch_id' => $this->product_update_batch_id,
            'product_id'              => $product_id,
            'payload'                 => [
                'operation'            => 'restore',
                'shop_id'              => $shop_id,
                'requested_product_id' => $product_id,
                'target_product_id'    => $product_id,
                'requested_by_user_id' => $this->requested_by_user_id,
                'triggered_from'       => 'catalog_products',
            ],
            'status'        => ProductUpdateItemsStatusEnum::FAILED->value,
            'error_message' => Str::limit(Str::trim($error_message), 10000),
            'processed_at'  => now(),
        ];
    }
}
