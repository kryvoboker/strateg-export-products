<?php

declare(strict_types=1);

namespace App\Services\Products\Import;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\IOFactory;
use RuntimeException;
use Throwable;

/**
 * Reads an import file, or all saved parts of a Google Sheet, as one document.
 */
final class ImportDocumentReader
{
    /**
     * @param  list<string>  $paths  In the order in which the parts were saved
     *
     * @throws RuntimeException when a file or a required sheet is missing
     */
    public static function read(array $paths): ImportDocument
    {
        $document = new ImportDocument();

        foreach ($paths as $path) {
            $document->addPart($path, self::sheetsRows($path));
        }

        return $document;
    }

    /**
     * @param  array<mixed>  $rows
     * @return list<array<int, string>>
     */
    public static function textRows(array $rows): array
    {
        $text_rows = [];

        foreach ($rows as $row) {
            if (! is_array($row)) {
                continue;
            }

            $text_rows[] = array_map(
                static fn (mixed $cell): string => is_scalar($cell) ? decode_html_entities(Str::trim((string) $cell)) : '',
                array_values($row),
            );
        }

        return $text_rows;
    }

    /**
     * @return array<string, list<array<int, string>>>
     */
    private static function sheetsRows(string $path): array
    {
        if (! Storage::exists($path)) {
            throw new RuntimeException("Source file does not exist: $path");
        }

        try {
            $spreadsheet = IOFactory::load(Storage::path($path));
        } catch (Throwable $exception) {
            throw new RuntimeException("Failed to read source file: $path", 0, $exception);
        }

        try {
            $sheets_rows = [];

            foreach (ProductImportSheet::sheetNames() as $sheet) {
                $worksheet = $spreadsheet->getSheetByName($sheet)
                    ?? throw new RuntimeException("Missing required sheet: $sheet");

                $sheets_rows[$sheet] = self::textRows(ProductImportWorksheetReader::rows($worksheet));
            }

            return $sheets_rows;
        } finally {
            $spreadsheet->disconnectWorksheets();
        }
    }
}
