<?php

declare(strict_types=1);

namespace App\Filament\Resources\ProductDeletes\Pages;

use App\Filament\Actions\DownloadBatchErrorLogAction;
use App\Filament\Resources\ProductDeletes\ProductDeleteResource;
use App\Models\Products\Deletes\ProductDeleteBatch;
use Filament\Actions\Action;
use Filament\Resources\Pages\ViewRecord;
class ViewProductDeleteBatch extends ViewRecord
{
    protected static string $resource = ProductDeleteResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DownloadBatchErrorLogAction::make()
                ->label(__('admin/product_deletes/batches.actions.download_error_log')),
            Action::make('back')
                ->label(__('actions.close'))
                ->url(static::getResource()::getUrl('index')),
        ];
    }

    public function getTitle(): string
    {
        return __('admin/product_deletes/batches.navigation_label').' #'.(string) $this->getTypedRecord()->id;
    }

    private function getTypedRecord(): ProductDeleteBatch
    {
        /** @var ProductDeleteBatch $record */
        $record = $this->getRecord();

        return $record;
    }
}
