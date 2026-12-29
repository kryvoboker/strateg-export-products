<?php

declare(strict_types=1);

namespace App\Services\Products\Update;

use App\Enums\Product\Update\ProductUpdateBatchesSourceTypeEnum;
use App\Models\Products\Product;
use App\Models\Products\Updates\ProductUpdateBatch;
use App\Services\Products\Import\ProductImportSheet;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Revolution\Google\Sheets\Facades\Sheets;
use RuntimeException;
use Stringable;

/**
 * Reads the Excel file or Google sheet of an update batch into sheets, headers and rows.
 */
class ProductUpdateDocumentReader
{
    /**
     * @return array<string, array{headers:array<string,int>,rows:array<int,array<string,string>>}>
     */
    public function read(ProductUpdateBatch $product_update_batch): array
    {
        return match ((string) $product_update_batch->source_type) {
            ProductUpdateBatchesSourceTypeEnum::EXCEL_FILE->value   => $this->normalizeExcelDocumentRows((string) $product_update_batch->source_path),
            ProductUpdateBatchesSourceTypeEnum::GOOGLE_SHEET->value => $this->normalizeGoogleDocumentRows($product_update_batch),
            default                                                 => throw new RuntimeException('Unsupported source_type for update batch: ' . $product_update_batch->source_type),
        };
    }

    /**
     * @return array<string, array{headers:array<string,int>,rows:array<int,array<string,string>>}>
     */
    private function normalizeExcelDocumentRows(string $source_path): array
    {
        $resolved_path = $this->resolveExcelPath($source_path);

        $spreadsheet         = IOFactory::load($resolved_path);
        $normalized_document = [];

        foreach ($spreadsheet->getWorksheetIterator() as $worksheet) {
            $sheet_name        = (string) $worksheet->getTitle();
            $highest_row       = (int) $worksheet->getHighestDataRow();
            $highest_col_index = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::columnIndexFromString($worksheet->getHighestDataColumn());

            if ($highest_row < 1 || $highest_col_index < 1) {
                continue;
            }

            $headers = $this->excelHeaders($worksheet, $highest_col_index);
            $rows    = [];
            for ($row_index = 2; $row_index <= $highest_row; $row_index++) {
                $row_data      = [];
                $has_any_value = false;

                foreach ($headers as $normalized_header => $col_index) {
                    $cell_value = $this->excelCellValue($worksheet->getCell([$col_index, $row_index]), $normalized_header);

                    // Only here: in other columns FALSE is usually a formula without a result, which means "no change".
                    // The row does not count as filled: the column is often filled down below the last product.
                    if ($cell_value === false && $sheet_name === 'Product' && $normalized_header === 'is_active') {
                        $row_data[$normalized_header] = '0';

                        continue;
                    }

                    $clean_value                  = Str::trim($this->cellText($cell_value));
                    $row_data[$normalized_header] = $clean_value;
                    if ($clean_value !== '') {
                        $has_any_value = true;
                    }
                }

                if ($sheet_name !== 'Product' || $has_any_value) {
                    $rows[$row_index] = $row_data;
                }
            }

            $normalized_document[$sheet_name] = [
                'headers' => $headers,
                'rows'    => $rows,
            ];
        }

        return $normalized_document;
    }

    /**
     * @return array<string, int>  Normalized header => column number
     */
    private function excelHeaders(Worksheet $worksheet, int $highest_col_index): array
    {
        $headers = [];

        for ($col_index = 1; $col_index <= $highest_col_index; $col_index++) {
            $header_value = Str::trim($this->cellText($worksheet->getCell([$col_index, 1])->getValue()));
            if ($header_value === '') {
                continue;
            }

            $normalized_header = ProductUpdateSheet::normalizeHeaderKey($header_value);
            if ($normalized_header === '') {
                continue;
            }

            $headers[$normalized_header] = $col_index;
        }

        return $headers;
    }

    /**
     * A date in a number column is passed on as a full date, which is never read as a number, so the row fails.
     */
    private function excelCellValue(Cell $cell, string $normalized_header): mixed
    {
        $value = $cell->getCalculatedValue();

        if ((! is_int($value) && ! is_float($value)) || ! in_array($normalized_header, ProductImportSheet::NUMBER_COLUMNS, true)) {
            return $value;
        }

        return Date::isDateTime($cell, $value) ? Date::excelToDateTimeObject($value)->format('Y-m-d') : $value;
    }

    /**
     * Formatted text comes as a `RichText` object, which `string_value()` would lose.
     */
    private function cellText(mixed $value): string
    {
        return $value instanceof Stringable ? (string) $value : string_value($value);
    }

    /**
     * @return array<string, array{headers:array<string,int>,rows:array<int,array<string,string>>}>
     */
    private function normalizeGoogleDocumentRows(ProductUpdateBatch $product_update_batch): array
    {
        $spreadsheet_id = $this->resolveGoogleSpreadsheetId($product_update_batch);
        $sheet_names    = array_map(string_value(...), array_values(Sheets::spreadsheet($spreadsheet_id)->sheetList()));

        $normalized_document = [];

        foreach ($sheet_names as $sheet_name) {
            $sheet_rows = Sheets::spreadsheet($spreadsheet_id)
                ->sheet($sheet_name)
                ->all();

            if (! is_array($sheet_rows) || $sheet_rows === []) {
                continue;
            }

            $header_row = array_shift($sheet_rows);
            if (! is_array($header_row)) {
                continue;
            }

            $headers = $this->googleHeaders($header_row);

            $rows       = [];
            $row_number = 2;
            foreach ($sheet_rows as $sheet_row) {
                if (! is_array($sheet_row)) {
                    $row_number++;

                    continue;
                }

                $row_data      = [];
                $has_any_value = false;
                foreach ($headers as $normalized_header => $header_index) {
                    $clean_value                  = Str::trim(string_value($sheet_row[$header_index] ?? ''));
                    $row_data[$normalized_header] = $clean_value;
                    if ($clean_value !== '') {
                        $has_any_value = true;
                    }
                }

                if ($has_any_value) {
                    $rows[$row_number] = $row_data;
                } elseif ($sheet_name !== 'Product') {
                    $rows[$row_number] = $row_data;
                }

                $row_number++;
            }

            $normalized_document[$sheet_name] = [
                'headers' => $headers,
                'rows'    => $rows,
            ];
        }

        return $normalized_document;
    }

    private function resolveGoogleSpreadsheetId(ProductUpdateBatch $product_update_batch): string
    {
        $options        = is_array($product_update_batch->options) ? $product_update_batch->options : [];
        $spreadsheet_id = Str::trim(string_value(Arr::get($options, 'spreadsheet_id')));

        if ($spreadsheet_id === '') {
            $google_sheet_url = Str::trim(string_value(Arr::get($options, 'google_sheet_url')));
            if ($google_sheet_url !== '') {
                $spreadsheet_id = $this->extractSpreadsheetId($google_sheet_url) ?? '';
            }
        }

        if ($spreadsheet_id === '') {
            throw new RuntimeException('Missing spreadsheet id for google sheets update batch');
        }

        return $spreadsheet_id;
    }

    /**
     * @param  array<mixed>  $header_row
     * @return array<string, int>  Normalized header => index of the cell
     */
    private function googleHeaders(array $header_row): array
    {
        $headers = [];
        foreach ($header_row as $header_index => $header_value) {
            $normalized_header = ProductUpdateSheet::normalizeHeaderKey(string_value($header_value));
            if ($normalized_header === '') {
                continue;
            }

            $headers[$normalized_header] = (int) $header_index;
        }

        return $headers;
    }

    private function resolveExcelPath(string $source_path): string
    {
        $clean_source_path = Str::trim($source_path);

        if ($clean_source_path === '') {
            throw new RuntimeException('Empty source path for excel update batch');
        }

        if (is_file($clean_source_path)) {
            return $clean_source_path;
        }

        if (Storage::exists($clean_source_path)) {
            $storage_resolved = Storage::path($clean_source_path);
            if (is_file($storage_resolved)) {
                return $storage_resolved;
            }
        }

        throw new RuntimeException('Excel source file not found for update batch: ' . $clean_source_path);
    }

    private function extractSpreadsheetId(string $sheets_url): ?string
    {
        if (empty($matches = Str::match('~/spreadsheets/d/([a-zA-Z0-9-_]+)~', $sheets_url))) {
            return null;
        }

        return $matches;
    }
}
