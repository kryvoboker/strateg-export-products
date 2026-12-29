<?php

declare(strict_types=1);

namespace App\Services\Products\Import;

use App\Services\Products\Update\ProductUpdateSheet;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/**
 * Reads the rows of an import sheet as Excel displays them, but the number columns with their real values.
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
            if (! in_array(ProductUpdateSheet::normalizeHeaderKey(string_value($header)), ProductImportSheet::NUMBER_COLUMNS, true)) {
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

    private static function numberValue(Cell $cell, mixed $displayed_value): mixed
    {
        $value = $cell->getCalculatedValue();

        if (! is_int($value) && ! is_float($value)) {
            return $displayed_value;
        }

        // A date can be displayed as 'Mar-26', which would be read as the number -26. A full date is never read as a number.
        return Date::isDateTime($cell, $value) ? Date::excelToDateTimeObject($value)->format('Y-m-d') : $value;
    }
}
