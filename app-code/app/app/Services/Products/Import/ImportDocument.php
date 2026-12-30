<?php

declare(strict_types=1);

namespace App\Services\Products\Import;

use App\Services\Products\Update\ProductUpdateSheet;
use Illuminate\Support\Str;

/**
 * The filled rows of an import file, or of a Google Sheet saved in several parts, by their row number in the original document.
 */
final class ImportDocument
{
    /** A Google Sheet is saved in parts with this number of data rows, cut in each sheet on its own. */
    public const int PART_ROWS = 500;

    public const string PRODUCT_ID = 'product_id';

    /** @var list<string> */
    private array $paths = [];

    /** @var array<string, array<int, string>> */
    private array $headers = [];

    /** @var array<string, array<int, array<int, string>>> */
    private array $rows = [];

    /**
     * @param  array<string, list<array<int, string>>>  $sheets_rows  Every row of the part, the header is the first one
     */
    public function addPart(string $path, array $sheets_rows): void
    {
        $offset        = count($this->paths) * self::PART_ROWS;
        $this->paths[] = $path;

        foreach (ProductImportSheet::sheetNames() as $sheet) {
            $rows = $sheets_rows[$sheet] ?? [];
            $this->rows[$sheet] ??= [];
            $this->headers[$sheet] ??= array_map(ProductUpdateSheet::normalizeHeaderKey(...), $rows[0] ?? []);

            foreach ($rows as $index => $row) {
                if ($index > 0 && $this->isFilled($sheet, $row)) {
                    $this->rows[$sheet][$offset + $index + 1] = $row;
                }
            }
        }
    }

    /**
     * @return list<int>
     */
    public function rowNumbers(string $sheet): array
    {
        return array_keys($this->rows[$sheet] ?? []);
    }

    public function hasRow(string $sheet, int $number): bool
    {
        return isset($this->rows[$sheet][$number]);
    }

    /**
     * Gives a row by its column keys and forgets it, so that a large document does not stay in memory next to its products.
     *
     * @return array<string, string>
     */
    public function takeRow(string $sheet, int $number): array
    {
        $header = $this->headers[$sheet] ?? [];
        $row    = array_slice(array_pad($this->rows[$sheet][$number] ?? [], count($header), ''), 0, count($header));
        unset($this->rows[$sheet][$number]);

        return array_combine($header, $row);
    }

    public function productIdOf(string $sheet, int $number): string
    {
        $column = array_search(self::PRODUCT_ID, $this->headers[$sheet] ?? [], true);

        return $column === false ? '' : ($this->rows[$sheet][$number][$column] ?? '');
    }

    /**
     * The saved file that holds the row.
     */
    public function pathOf(int $number): string
    {
        return count($this->paths) === 1 ? $this->paths[0] : $this->paths[intdiv($number - 2, self::PART_ROWS)];
    }

    /**
     * A row with only a Product Id was prepared for later: it has no data.
     *
     * @param  array<int, string>  $row
     */
    private function isFilled(string $sheet, array $row): bool
    {
        foreach ($this->headers[$sheet] as $column => $key) {
            if (($sheet === 'Product' || $key !== self::PRODUCT_ID) && Str::trim($row[$column] ?? '') !== '') {
                return true;
            }
        }

        return false;
    }
}
