<?php

declare(strict_types=1);

namespace App\Filament\Resources\ProductImports\Pages;

use App\Enums\Product\Import\ProductImportBatchesSourceTypeEnum;
use App\Enums\Product\Import\ProductImportBatchesStatusEnum;
use App\Filament\Resources\ProductImports\ProductImportBatchResource;
use App\Jobs\ProcessProductImportBatchJob;
use App\Models\Products\Imports\ProductImportBatch;
use App\Services\Products\Import\ProductImportSheet;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Filament\Support\Exceptions\Halt;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Throwable;

class CreateProductImportBatch extends CreateRecord
{
    protected static string $resource = ProductImportBatchResource::class;

    public null|Model|ProductImportBatch $record = null;

    public function getTitle(): string
    {
        return __('admin/product_imports/batches.actions.create');
    }

    /**
     * @param  array<string, mixed>  $data
     *
     * @throws Halt
     */
    protected function handleRecordCreation(array $data): Model|ProductImportBatch
    {
        $mode = $this->resolveImportMode($data);

        return match ($mode) {
            'excel'  => $this->createBatchFromExcel($data),
            'google' => $this->createBatchFromGoogleSheets($data),
            'manual' => $this->createBatchFromManualForm($data),
            default  => throw new \RuntimeException('Unsupported import mode: '.$mode),
        };
    }

    /**
     * @param  array<string, mixed>  $data
     *
     * @throws Halt
     */
    private function createBatchFromExcel(array $data): ProductImportBatch
    {
        $excel_path = Str::trim((string) ($data['excel_file'] ?? ''));

        if ($excel_path === '') {
            $this->sendDangerAndHalt(__('admin/product_imports/batches.errors.excel_file_required'));
        }

        $this->validateExcelStructure($excel_path);

        $batch = ProductImportBatch::query()->create([
            'user_id'         => $this->resolveUserId(),
            'source_type'     => ProductImportBatchesSourceTypeEnum::EXCEL_FILE->value,
            'source_name'     => basename($excel_path),
            'source_path'     => $excel_path,
            'status'          => ProductImportBatchesStatusEnum::NEW->value,
            'total_items'     => 0,
            'processed_items' => 0,
            'failed_items'    => 0,
            'options'         => [
                'input_mode'    => 'excel',
                'uploaded_file' => $excel_path,
            ],
        ]);

        ProcessProductImportBatchJob::dispatch($batch->id);

        return $batch;
    }

    /**
     * @param  array<string, mixed>  $data
     *
     * @throws Halt
     */
    private function createBatchFromGoogleSheets(array $data): ProductImportBatch
    {
        $sheets_url = Str::trim((string) ($data['sheets_url'] ?? ''));

        if ($sheets_url === '' || validate_url($sheets_url) === false) {
            $this->sendDangerAndHalt(__('admin/product_imports/batches.errors.google_sheet_url_required'));
        }

        $extract_spreadsheet_id = $this->extractSpreadsheetId($sheets_url);

        if ($extract_spreadsheet_id === null) {
            $this->sendDangerAndHalt(__('admin/product_imports/batches.errors.google_sheet_url_invalid'));
        }

        $batch = ProductImportBatch::query()->create([
            'user_id'         => $this->resolveUserId(),
            'source_type'     => ProductImportBatchesSourceTypeEnum::GOOGLE_SHEET->value,
            'source_name'     => __('admin/product_imports/batches.source_names.google_sheets', ['id' => $extract_spreadsheet_id]),
            'source_path'     => null,
            'status'          => ProductImportBatchesStatusEnum::NEW->value,
            'total_items'     => 0,
            'processed_items' => 0,
            'failed_items'    => 0,
            'options'         => [
                'input_mode'       => 'google_sheets',
                'google_sheet_url' => $sheets_url,
                'spreadsheet_id'   => $extract_spreadsheet_id,
                'export_state'     => 'pending',
            ],
        ]);

        ProcessProductImportBatchJob::dispatch($batch->id);

        return $batch;
    }

    /**
     * @param  array<string, mixed>  $data
     *
     * @throws Halt
     */
    private function createBatchFromManualForm(array $data): ProductImportBatch
    {
        $payload = $this->extractManualPayload($data);

        if ($payload === []) {
            $this->sendDangerAndHalt(__('admin/product_imports/batches.errors.manual_data_required'));
        }

        $batch = ProductImportBatch::query()->create([
            'user_id'         => $this->resolveUserId(),
            'source_type'     => ProductImportBatchesSourceTypeEnum::ADMIN_PANEL->value,
            'source_name'     => __('admin/product_imports/batches.source_names.manual_import', ['datetime' => now()->format('Y-m-d H:i:s')]),
            'source_path'     => null,
            'status'          => ProductImportBatchesStatusEnum::NEW->value,
            'total_items'     => 1,
            'processed_items' => 0,
            'failed_items'    => 0,
            'options'         => [
                'input_mode' => 'manual',
                'raw_data'   => $payload,
            ],
        ]);

        ProcessProductImportBatchJob::dispatch($batch->id);

        return $batch;
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function extractManualPayload(array $data): array
    {
        $manual = [];

        foreach ($data as $key => $value) {
            if (Str::startsWith($key, 'admin_') === false) {
                continue;
            }

            $manual[$key] = $value;
        }

        return $this->removeEmptyValues($manual);
    }

    /**
     * @param  array<string, mixed>  $data
     *
     * @throws Halt
     */
    private function resolveImportMode(array $data): string
    {
        if (Str::trim((string) ($data['excel_file'] ?? '')) !== '') {
            return 'excel';
        }

        if (Str::trim((string) ($data['sheets_url'] ?? '')) !== '') {
            return 'google';
        }

        if ($this->extractManualPayload($data) !== []) {
            return 'manual';
        }

        $this->sendDangerAndHalt(__('admin/product_imports/batches.errors.import_mode_required'));

        return '';
    }

    private function extractSpreadsheetId(string $sheetsUrl): ?string
    {
        if (empty($matches = Str::match('~/spreadsheets/d/([a-zA-Z0-9-_]+)~', $sheetsUrl))) {
            return null;
        }

        return $matches;
    }

    /**
     * @param  list<string>  $sheetNames
     *
     * @throws Halt
     */
    private function validateRequiredSheetNames(array $sheetNames): void
    {
        $missing = ProductImportSheet::missingSheets($sheetNames);

        if ($missing === []) {
            return;
        }

        $this->sendDangerAndHalt(__('admin/product_imports/batches.errors.required_sheet_missing', ['sheets' => implode(', ', $missing)]));
    }

    /**
     * @param  array<string, list<array<int, mixed>>>  $allSheetsRows
     *
     * @throws Halt
     */
    private function validateRequiredHeadersFromRows(array $allSheetsRows): void
    {
        $problem = ProductImportSheet::findHeaderProblem($allSheetsRows);

        if ($problem === null) {
            return;
        }

        if ($problem['missing_headers'] === []) {
            $this->sendDangerAndHalt(__('admin/product_imports/batches.errors.sheet_is_empty', ['sheet' => $problem['sheet']]));
        }

        $this->sendDangerAndHalt(__('admin/product_imports/batches.errors.sheet_missing_columns', [
            'sheet'   => $problem['sheet'],
            'columns' => implode(', ', $problem['missing_headers']),
        ]));
    }

    /**
     * @throws Halt
     */
    private function validateExcelStructure(string $excelPath): void
    {
        try {
            $spreadsheet = IOFactory::load(Storage::path($excelPath));
        } catch (Throwable $e) {
            Log::channel('stack')->error($e->getMessage(), [
                'current_file'   => __FILE__,
                'file'           => $e->getFile(),
                'line'           => $e->getLine(),
            ]);

            $this->sendDangerAndHalt(__('admin/product_imports/batches.errors.excel_read_failed'));

            return;
        }

        $sheet_names = array_values($spreadsheet->getSheetNames());
        $this->validateRequiredSheetNames($sheet_names);

        $all_sheets_rows = [];

        foreach ($sheet_names as $sheet_name) {
            $worksheet = $spreadsheet->getSheetByName($sheet_name);

            if ($worksheet === null) {
                continue;
            }

            $all_sheets_rows[$sheet_name] = $this->normalizeRows($worksheet->toArray());
        }

        $this->validateRequiredHeadersFromRows($all_sheets_rows);

        if (! $this->hasDataRows($all_sheets_rows['Product'] ?? [])) {
            $this->sendDangerAndHalt(__('admin/product_imports/batches.errors.product_sheet_has_no_data'));
        }

        $spreadsheet->disconnectWorksheets();

        unset($spreadsheet);
    }

    /**
     * @param  list<array<int, mixed>>  $rows
     */
    private function hasDataRows(array $rows): bool
    {
        if (count($rows) <= 1) {
            return false;
        }

        $data_rows = array_slice($rows, 1);

        foreach ($data_rows as $row) {
            foreach ($row as $cell) {
                if (Str::trim((string) $cell) !== '') {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * @param  array<int, array<int, mixed>>  $rows
     * @return list<array<int, mixed>>
     */
    private function normalizeRows(array $rows): array
    {
        $normalized = [];

        foreach ($rows as $row) {
            $normalized[] = array_map(static fn ($cell) => is_scalar($cell) ? (string) $cell : '', array_values($row));
        }

        return $normalized;
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function removeEmptyValues(array $data): array
    {
        $cleaned = [];

        foreach ($data as $key => $value) {
            if (is_array($value)) {
                $value = $this->removeEmptyValues($value);
            }

            if ($value === null || $value === '' || $value === []) {
                continue;
            }

            $cleaned[$key] = $value;
        }

        return $cleaned;
    }

    /**
     * @throws Halt
     */
    private function sendDangerAndHalt(string $message): void
    {
        Notification::make()
            ->title(__('admin/default.errors.title'))
            ->body($message)
            ->danger()
            ->send();

        $this->halt();
    }

    /**
     * @throws Halt
     */
    private function resolveUserId(): int
    {
        $userId = Auth::id();

        if ($userId === null) {
            $this->sendDangerAndHalt(__('admin/product_imports/batches.errors.user_not_authorized'));
        }

        return (int) $userId;
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return __('admin/product_imports/batches.messages.created');
    }

    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('index');
    }
}
