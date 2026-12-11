<?php

declare(strict_types=1);

namespace Tests\Feature\ProductImports;

use App\Enums\Product\Import\ProductImportBatchesStatusEnum;
use App\Filament\Resources\ProductImports\Tables\ProductImportBatchesTable;
use App\Models\Products\Imports\ProductImportBatch;
use Tests\TestCase;

class ProductImportBatchStatusTableTest extends TestCase
{
    public function test_batch_page_labels_queued_export_separately(): void
    {
        $batch = new ProductImportBatch([
            'status'  => ProductImportBatchesStatusEnum::PROCESSING->value,
            'options' => ['export_state' => 'queued'],
        ]);

        self::assertSame(
            __('admin/product_imports/batches.statuses.export_queued'),
            ProductImportBatchesTable::formatBatchStatus((string) $batch->status, $batch),
        );
    }

    public function test_batch_page_labels_an_active_export(): void
    {
        $batch = new ProductImportBatch([
            'status'  => ProductImportBatchesStatusEnum::PROCESSING->value,
            'options' => ['export_state' => 'processing'],
        ]);

        self::assertSame(
            __('admin/product_imports/batches.statuses.exporting_api'),
            ProductImportBatchesTable::formatBatchStatus((string) $batch->status, $batch),
        );
    }

    public function test_batch_page_marks_recovered_export_as_review_required(): void
    {
        $batch = new ProductImportBatch([
            'status'  => ProductImportBatchesStatusEnum::PARTIAL_FAILED->value,
            'options' => [
                'export_state'            => 'finished',
                'export_review_required'  => true,
                'export_queued_items'     => 0,
                'export_processing_items' => 0,
                'export_exported_items'   => 8,
                'export_failed_items'     => 2,
                'export_total_items'      => 10,
            ],
        ]);

        self::assertSame(
            __('admin/product_imports/batches.statuses.export_review_required'),
            ProductImportBatchesTable::formatBatchStatus((string) $batch->status, $batch),
        );
        self::assertSame(10, $batch->getOption('export_total_items'));
        self::assertSame(2, $batch->getOption('export_failed_items'));
    }
}
