<?php

declare(strict_types=1);

namespace App\Filament\Resources\ProductImports\Actions;

use Filament\Forms\Components\Checkbox;
use Filament\Notifications\Notification;

/**
 * The dialog and the result message shared by every action that retries failed exports.
 */
final class RetryFailedExportsDialog
{
    /**
     * @return list<Checkbox>
     */
    public static function schema(): array
    {
        return [
            Checkbox::make('retry_ambiguous')
                ->label(__('admin/product_imports/batches.retry_dialog.retry_ambiguous'))
                ->helperText(__('admin/product_imports/batches.retry_dialog.retry_ambiguous_help'))
                ->default(false),
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function isAmbiguousIncluded(array $data): bool
    {
        return (bool) ($data['retry_ambiguous'] ?? false);
    }

    /**
     * @param  array<string, int>  $summary
     */
    public static function notify(array $summary, string $queued_message): void
    {
        $has_queued = ($summary['queued'] ?? 0) > 0;

        Notification::make()
            ->title(__('admin/product_imports/batches.messages.' . ($has_queued ? $queued_message : 'retry_nothing_queued')))
            ->body(__('admin/product_imports/batches.messages.retry_result', $summary))
            ->status($has_queued ? 'success' : 'warning')
            ->send();
    }
}
