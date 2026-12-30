<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Enums\Product\Update\ProductUpdateBatchesStatusEnum;
use App\Enums\Product\Update\ProductUpdateItemsStatusEnum;
use App\Models\Products\Updates\ProductUpdateBatch;
use App\Models\Products\Updates\ProductUpdateItem;
use App\Services\Products\ProductBatchErrorAuditService;
use App\Services\Products\Update\ProductUpdateBackupSnapshot;
use App\Services\Products\Update\ProductUpdateDocumentReader;
use App\Services\Products\Update\ProductUpdateLocalApplier;
use App\Services\Products\Update\ProductUpdateProductResolver;
use App\Services\Products\Update\ProductUpdateRowCheck;
use App\Services\Products\Update\ProductUpdateSheet;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class ProcessProductUpdateBatchJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    private const string STOPPED_MESSAGE = 'The preparation was stopped before it finished, and no products were changed. If the file is large, split it into smaller files.';

    public function __construct(public int $product_update_batch_id)
    {
    }

    public function handle(): void
    {
        $product_update_batch = ProductUpdateBatch::query()->find($this->product_update_batch_id);

        if (! $product_update_batch instanceof ProductUpdateBatch) {
            Log::channel('stack')->warning('Product update batch not found', [
                'product_update_batch_id' => $this->product_update_batch_id,
            ]);

            return;
        }

        $product_update_batch->update([
            'status'      => ProductUpdateBatchesStatusEnum::PROCESSING->value,
            'started_at'  => now(),
            'finished_at' => null,
            'options'     => [
                ...($product_update_batch->options ?? []),
                'prepare_started_at'  => now()->toDateTimeString(),
                'prepare_finished_at' => null,
                'last_error'          => null,
            ],
        ]);

        try {
            $normalized_document = app(ProductUpdateDocumentReader::class)->read($product_update_batch);

            DB::transaction(function () use ($product_update_batch, $normalized_document): void {
                ProductUpdateItem::query()
                    ->where('product_update_batch_id', (int) $product_update_batch->id)
                    ->delete();

                $this->prepareUpdateItemsFromDocument((int) $product_update_batch->id, $normalized_document);
            });

            $this->syncBatchCountersAndStatus($product_update_batch);
        } catch (Throwable $exception) {
            Log::channel('stack')->error('Failed to prepare product update batch', [
                'product_update_batch_id' => (int) $product_update_batch->id,
                'error_msg'               => $exception->getMessage(),
                'file'                    => $exception->getFile(),
                'line'                    => $exception->getLine(),
                'exception'               => $exception,
            ]);

            $this->failPreparation($product_update_batch, $exception);
        }
    }

    /**
     * The queue calls this after a timeout, and for the abandoned job of a killed worker instead of handle().
     */
    public function failed(?Throwable $exception): void
    {
        $product_update_batch = ProductUpdateBatch::query()->find($this->product_update_batch_id);

        // The operator may already work with a prepared batch.
        if (! $product_update_batch instanceof ProductUpdateBatch || filled($product_update_batch->getOption('prepare_finished_at'))) {
            return;
        }

        Log::channel('stack')->error('Preparation of the product update batch was stopped', [
            'product_update_batch_id' => $this->product_update_batch_id,
            'error_msg'               => $exception?->getMessage(),
        ]);

        // All items are saved in one transaction, so they are either complete or missing.
        if ($product_update_batch->items()->exists()) {
            $this->syncBatchCountersAndStatus($product_update_batch);

            return;
        }

        $this->failPreparation($product_update_batch, null, self::STOPPED_MESSAGE);
    }

    private function failPreparation(ProductUpdateBatch $product_update_batch, ?Throwable $exception, ?string $reason = null): void
    {
        $product_update_batch->update([
            'status'       => ProductUpdateBatchesStatusEnum::FAILED->value,
            'failed_items' => max((int) ($product_update_batch->failed_items ?? 0), 1),
            'finished_at'  => now(),
            'options'      => [
                ...($product_update_batch->options ?? []),
                'prepare_finished_at' => now()->toDateTimeString(),
                ...app(ProductBatchErrorAuditService::class)->syncUpdateBatchAudit(
                    $product_update_batch,
                    [],
                    $exception,
                    $reason,
                ),
            ],
        ]);
    }

    /**
     * @param  array<string, array{headers:array<string,int>,rows:array<int,array<string,string>>}>  $normalized_document
     */
    private function prepareUpdateItemsFromDocument(int $product_update_batch_id, array $normalized_document): void
    {
        $product_sheet = $normalized_document['Product'] ?? null;

        if ($product_sheet === null) {
            throw new RuntimeException('Sheet "Product" is required to identify products for update');
        }

        $product_rows = $product_sheet['rows'];
        if ($product_rows === []) {
            throw new RuntimeException('Sheet "Product" has no data rows for update');
        }

        $product_resolver = app(ProductUpdateProductResolver::class);
        $backup_snapshot  = app(ProductUpdateBackupSnapshot::class);
        $local_applier    = app(ProductUpdateLocalApplier::class);
        $row_check        = new ProductUpdateRowCheck($normalized_document);

        foreach ($product_rows as $row_number => $product_row) {
            // Not a nested DB::transaction(): after a deadlock it does not roll back to the savepoint, and PostgreSQL then refuses every later query.
            DB::beginTransaction();

            try {
                $this->prepareUpdateRow(
                    $product_update_batch_id,
                    (int) $row_number,
                    $product_row,
                    $normalized_document,
                    $product_resolver,
                    $row_check,
                    $backup_snapshot,
                    $local_applier,
                );

                DB::commit();
            } catch (Throwable $exception) {
                DB::rollBack();

                // The old one remembers the IDs of brands and manufacturers that the rollback removed.
                $local_applier = app(ProductUpdateLocalApplier::class);

                $this->createFailedUpdateItem(
                    $product_update_batch_id,
                    (int) $row_number,
                    $product_row,
                    $exception->getMessage(),
                );

                Log::channel('stack')->error('Product update row processing failed', [
                    'product_update_batch_id' => $product_update_batch_id,
                    'row_number'              => (int) $row_number,
                    'error_msg'               => $exception->getMessage(),
                    'file'                    => $exception->getFile(),
                    'line'                    => $exception->getLine(),
                ]);
            }
        }

        $this->recordRowsWithoutProduct($product_update_batch_id, $row_check);
    }

    private function recordRowsWithoutProduct(int $product_update_batch_id, ProductUpdateRowCheck $row_check): void
    {
        $rows = $row_check->rowsWithoutProduct();

        if ($rows === []) {
            return;
        }

        foreach ($rows as $row) {
            $this->createFailedUpdateItem($product_update_batch_id, $row['row_number'], $row['row'], $row['message'], $row['sheet']);
        }

        Log::channel('stack')->warning('Product update file has rows without a product', [
            'product_update_batch_id' => $product_update_batch_id,
            'rows'                    => count($rows),
            'first_row'               => $rows[0]['message'],
        ]);
    }

    /**
     * @param  array<string,string>  $product_row
     * @param  array<string, array{headers:array<string,int>,rows:array<int,array<string,string>>}>  $normalized_document
     */
    private function prepareUpdateRow(
        int $product_update_batch_id,
        int $row_number,
        array $product_row,
        array $normalized_document,
        ProductUpdateProductResolver $product_resolver,
        ProductUpdateRowCheck $row_check,
        ProductUpdateBackupSnapshot $backup_snapshot,
        ProductUpdateLocalApplier $local_applier,
    ): void {
        $unique_values = $product_resolver->extractUniqueValuesFromProductRow($product_row);

        $resolved_product = $this->resolveRowProduct($product_update_batch_id, $row_number, $product_row, $unique_values, $product_resolver);
        if ($resolved_product === null) {
            return;
        }

        [$resolved_product_id, $resolved_shop_id] = $resolved_product;

        $row_check->assertRowNamesProduct($row_number, $resolved_product_id);

        $backup_snapshot->save($resolved_product_id, $resolved_shop_id);

        $row_instructions = ProductUpdateSheet::buildRowInstructions($row_number, $normalized_document);

        $touched_rows = $local_applier->apply($resolved_product_id, $resolved_shop_id, $row_instructions);

        ProductUpdateItem::query()->create([
            'product_update_batch_id' => $product_update_batch_id,
            'product_id'              => $resolved_product_id,
            'payload'                 => [
                'operation'   => 'prepare_update',
                'source_meta' => [
                    'row_number' => $row_number,
                ],
                'resolved_shop_id'    => $resolved_shop_id > 0 ? $resolved_shop_id : null,
                'unique_values'       => $unique_values,
                'update_instructions' => $row_instructions,
                'touched_rows'        => $touched_rows,
            ],
            'status'        => ProductUpdateItemsStatusEnum::SUCCESSED->value,
            'error_message' => null,
            'processed_at'  => now(),
        ]);
    }

    /**
     * Records the row as failed when it does not name exactly one product.
     *
     * @param  array<string,string>  $product_row
     * @param  array{product_id:string,shop_id:string,external_product_id:string,model:string,ean:string}  $unique_values
     * @return array{int, int}|null  Product and shop
     */
    private function resolveRowProduct(
        int $product_update_batch_id,
        int $row_number,
        array $product_row,
        array $unique_values,
        ProductUpdateProductResolver $product_resolver,
    ): ?array {
        if ($product_resolver->isAllUniqueValuesEmpty($unique_values)) {
            $this->createFailedUpdateItem(
                $product_update_batch_id,
                $row_number,
                $product_row,
                'Missing unique values in Product row. Required at least one: product_id, external_product_id, model, ean.',
            );

            Log::channel('stack')->warning('Product update row skipped because unique values are empty', [
                'product_update_batch_id' => $product_update_batch_id,
                'row_number'              => $row_number,
            ]);

            return null;
        }

        [$resolved_product_id, $resolved_shop_id, $resolve_error_message] = $product_resolver->resolveProductByUniqueValues($unique_values);

        if ($resolved_product_id <= 0) {
            $this->createFailedUpdateItem(
                $product_update_batch_id,
                $row_number,
                $product_row,
                $resolve_error_message ?: 'Product was not found by unique values',
            );

            Log::channel('stack')->warning('Product update row skipped because product was not resolved', [
                'product_update_batch_id' => $product_update_batch_id,
                'row_number'              => $row_number,
                'unique_values'           => $unique_values,
                'error_message'           => $resolve_error_message,
            ]);

            return null;
        }

        return [$resolved_product_id, $resolved_shop_id];
    }

    /**
     * @param  array<string, mixed>  $source_row
     */
    private function createFailedUpdateItem(
        int $product_update_batch_id,
        int $row_number,
        array $source_row,
        string $error_message,
        string $sheet = 'Product',
    ): void {
        ProductUpdateItem::query()->create([
            'product_update_batch_id' => $product_update_batch_id,
            'product_id'              => null,
            'payload'                 => [
                'operation'   => 'prepare_update',
                'source_meta' => [
                    'row_number' => $row_number,
                    'sheet'      => $sheet,
                ],
                'source_row' => $source_row,
            ],
            'status'        => ProductUpdateItemsStatusEnum::FAILED->value,
            'error_message' => Str::limit(Str::trim($error_message), 10000),
            'processed_at'  => now(),
        ]);
    }

    private function syncBatchCountersAndStatus(ProductUpdateBatch $product_update_batch): void
    {
        $items_query = ProductUpdateItem::query()
            ->where('product_update_batch_id', (int) $product_update_batch->id);

        $total_items  = (int) (clone $items_query)->count();
        $failed_items = (int) (clone $items_query)
            ->where('status', ProductUpdateItemsStatusEnum::FAILED->value)
            ->count();
        $processing_items = (int) (clone $items_query)
            ->where('status', ProductUpdateItemsStatusEnum::PROCESSING->value)
            ->count();
        $new_items = (int) (clone $items_query)
            ->where('status', ProductUpdateItemsStatusEnum::NEW->value)
            ->count();

        $processed_items = max($total_items - $new_items - $processing_items, 0);

        $batch_status = match (true) {
            $total_items <= 0                                 => ProductUpdateBatchesStatusEnum::FAILED->value,
            $processing_items > 0 || $new_items > 0           => ProductUpdateBatchesStatusEnum::PROCESSING->value,
            $failed_items > 0 && $failed_items < $total_items => ProductUpdateBatchesStatusEnum::PARTIAL_FAILED->value,
            $failed_items >= $total_items                     => ProductUpdateBatchesStatusEnum::FAILED->value,
            default                                           => ProductUpdateBatchesStatusEnum::COMPLETED->value,
        };

        $is_finished    = $batch_status !== ProductUpdateBatchesStatusEnum::PROCESSING->value;
        $audit_metadata = app(ProductBatchErrorAuditService::class)->syncUpdateBatchAudit(
            $product_update_batch,
            $batch_status === ProductUpdateBatchesStatusEnum::COMPLETED->value
                ? []
                : $this->collectFailedBatchAuditDetails((int) $product_update_batch->id),
        );

        $product_update_batch->update([
            'status'          => $batch_status,
            'total_items'     => $total_items,
            'processed_items' => $processed_items,
            'failed_items'    => $failed_items,
            'finished_at'     => $is_finished ? now() : null,
            'options'         => [
                ...($product_update_batch->options ?? []),
                'prepare_finished_at'      => now()->toDateTimeString(),
                'prepared_items_total'     => $total_items,
                'prepared_items_processed' => $processed_items,
                'prepared_items_failed'    => $failed_items,
                'last_error'               => $audit_metadata['last_error'],
                'error_log_path'           => $audit_metadata['error_log_path'],
            ],
        ]);

        Log::channel('daily')->info('Product update batch finalization summary', [
            'job'             => self::class,
            'batch_id'        => (int) $product_update_batch->id,
            'status'          => $batch_status,
            'total_items'     => $total_items,
            'processed_items' => $processed_items,
            'failed_items'    => $failed_items,
            'last_error'      => $audit_metadata['last_error'],
            'error_log_path'  => $audit_metadata['error_log_path'],
        ]);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function collectFailedBatchAuditDetails(int $product_update_batch_id): array
    {
        return ProductUpdateItem::query()
            ->where('product_update_batch_id', $product_update_batch_id)
            ->where('status', ProductUpdateItemsStatusEnum::FAILED->value)
            ->orderBy('id')
            ->get()
            ->map(static function (ProductUpdateItem $item): array {
                return [
                    'status'      => (string) $item->status,
                    'item_id'     => (int) $item->id,
                    'product_id'  => $item->product_id !== null ? (int) $item->product_id : null,
                    'shop_id'     => is_numeric($item->getPayloadValue('shop_id')) ? (int) $item->getPayloadValue('shop_id') : null,
                    'sheet'       => string_value($item->getPayloadValue('source_meta.sheet', 'Product')),
                    'row'         => $item->getSourceRowNumber(),
                    'source_path' => $item->getSourceFilePath(),
                    'message'     => Str::limit(Str::trim((string) $item->error_message), 10000),
                ];
            })
            ->values()
            ->all();
    }
}
