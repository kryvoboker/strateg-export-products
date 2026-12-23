<?php

declare(strict_types=1);

namespace App\Filament\Actions;

use App\Models\Products\Deletes\ProductDeleteBatch;
use App\Models\Products\Imports\ProductImportBatch;
use App\Models\Products\Updates\ProductUpdateBatch;
use App\Services\Products\ProductBatchErrorAuditService;
use Filament\Actions\Action;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Sends the private error file of a batch in the Livewire response, so the file needs no address (ADR 0014).
 */
class DownloadBatchErrorLogAction extends Action
{
    public static function getDefaultName(): ?string
    {
        return 'downloadErrorLog';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->label(__('admin/product_imports/batches.actions.download_error_log'));

        $this->visible(static fn (ProductImportBatch|ProductUpdateBatch|ProductDeleteBatch $record): bool => $record->hasErrorLog());

        $this->action(static fn (ProductImportBatch|ProductUpdateBatch|ProductDeleteBatch $record): StreamedResponse => Storage::disk(ProductBatchErrorAuditService::ERROR_LOG_DISK)
            ->download((string) $record->getErrorLogPath()));
    }
}
