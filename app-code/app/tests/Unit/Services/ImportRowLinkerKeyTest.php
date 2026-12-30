<?php

declare(strict_types=1);

namespace Tests\Unit\Services;

use App\Services\Products\Import\ImportRowLinker;
use App\Services\Products\Import\ProductImportWorksheetReader;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;

class ImportRowLinkerKeyTest extends TestCase
{
    #[TestWith(['1', '1'])]
    #[TestWith(['1.0', '1'])]
    #[TestWith(['1.00', '1'])]
    #[TestWith(['1,0', '1'])]
    #[TestWith([' 1 ', '1'])]
    #[TestWith(["\u{00A0}1\u{202F}", '1'])]
    #[TestWith(['001', '1'])]
    #[TestWith(['10', '10'])]
    #[TestWith(['0', '0'])]
    #[TestWith(['000', '0'])]
    #[TestWith([" \u{00A0} ", ''])]
    #[TestWith(['1.5', '1.5'])]
    #[TestWith(['1,000', '1,000'])]
    #[TestWith(['1.000', '1.000'])]
    #[TestWith(['-1', '-1'])]
    #[TestWith([' NEW-A ', 'NEW-A'])]
    #[TestWith(['12345678901234567890', '12345678901234567890'])]
    public function test_spellings_of_one_product_id_have_one_key(string $text, string $key): void
    {
        self::assertSame($key, ImportRowLinker::key($text));
    }

    #[TestWith([1, '0.00', '1'])]
    #[TestWith([1000, '#,##0', '1000'])]
    #[TestWith([1.0, '0.000', '1'])]
    #[TestWith([1.5, '0', '1.5'])]
    #[TestWith([1.0E+15, 'General', '1000000000000000'])]
    public function test_a_number_is_read_with_its_value_and_not_as_displayed(int|float $value, string $format, string $expected): void
    {
        $spreadsheet = new Spreadsheet();
        $worksheet   = $spreadsheet->getActiveSheet();
        $worksheet->fromArray(['Product Id', 'Model']);
        $worksheet->setCellValueExplicit('A2', $value, DataType::TYPE_NUMERIC);
        $worksheet->getStyle('A2')->getNumberFormat()->setFormatCode($format);

        self::assertSame($expected, string_value(ProductImportWorksheetReader::rows($worksheet)[1][0]));

        $spreadsheet->disconnectWorksheets();
    }
}
