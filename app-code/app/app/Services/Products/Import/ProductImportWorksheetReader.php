<?php

declare(strict_types=1);

namespace App\Services\Products\Import;

use App\Services\Products\Update\ProductUpdateSheet;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/**
 * Reads the rows of an import sheet as Excel displays them, but the number columns and the Product Id with their real values.
 */
class ProductImportWorksheetReader
{
    /**
     * @return list<list<mixed>>
     */
    public static function rows(Worksheet $worksheet): array
    {
        $rows = array_map(array_values(...), array_values($worksheet->toArray()));

        foreach ($rows[0] ?? [] as $column => $header) {
            $key = ProductUpdateSheet::normalizeHeaderKey(string_value($header));

            // A Product Id displayed as `1.00` or `1,000` in one sheet must be equal to the same number in another sheet.
            if ($key !== ImportDocument::PRODUCT_ID && ! in_array($key, ProductImportSheet::NUMBER_COLUMNS, true)) {
                continue;
            }

            for ($row = 1, $rows_total = count($rows); $row < $rows_total; $row++) {
                if ($rows[$row][$column] !== null) {
                    $rows[$row][$column] = self::numberValue($worksheet->getCell([$column + 1, $row + 1]), $rows[$row][$column]);
                }
            }
        }

        return $rows;
    }

    /**
     * PHP writes a large number as `1.0E+15`.
     */
    private static function withoutExponent(int|float $value): int|float|string
    {
        return is_float($value) && floor($value) === $value ? sprintf('%.0f', $value) : $value;
    }

    private static function numberValue(Cell $cell, mixed $displayed_value): mixed
    {
        $value = $cell->getCalculatedValue();

        if (! is_int($value) && ! is_float($value)) {
            return $displayed_value;
        }

        // A date can be displayed as 'Mar-26', which would be read as the number -26. A full date is never read as a number.
        return Date::isDateTime($cell, $value) ? Date::excelToDateTimeObject($value)->format('Y-m-d') : self::withoutExponent($value);
    }
}
