<?php

declare(strict_types=1);

namespace App\Services\Products\Import;

use App\Services\Products\ProductNumberText;
use App\Services\Products\Update\ProductUpdateSheet;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * The format of an import document: its required sheets and columns, and the check of them.
 */
class ProductImportSheet
{
    public const array REQUIRED_HEADERS = [
        'Product' => [
            'Product Id',
            'Model',
            'SKU',
            'EAN',
            'Quantity',
            'Minimum',
            'Image',
            'Price',
            'Manufacturer',
            'Brand',
            'Is Active',
            'Date Available',
            'Date Added',
        ],
        'Description' => [
            'Product Id',
            'Name',
            'Description',
            'Meta Title',
            'Meta Description',
            'Meta Keywords',
        ],
        'Image' => [
            'Product Id',
            'Image',
            'Sort Order',
        ],
        'Product Category' => [
            'Product Id',
            'Category Name',
        ],
        'Product Attribute' => [
            'Product Id',
            'Attribute Name',
            'Attribute Text',
        ],
        'Seo Url' => [
            'Product Id',
            'Query Key',
            'Query Value',
            'Keyword',
            'Sort Order',
        ],
        'Special' => [
            'Product Id',
            'User Group Id',
            'Price',
            'Priority',
            'Date Start',
            'Date End',
        ],
        'Discount' => [
            'Product Id',
            'User Group Id',
            'Quantity',
            'Price',
            'Priority',
            'Date Start',
            'Date End',
        ],
    ];

    /**
     * The keys of the columns that hold numbers, in every sheet.
     */
    public const array NUMBER_COLUMNS = ['price', 'quantity', 'minimum', 'priority', 'sort_order', 'user_group_id', 'shop_id'];

    /**
     * @return list<string>
     */
    public static function sheetNames(): array
    {
        return array_keys(self::REQUIRED_HEADERS);
    }

    /**
     * @param  list<string>  $sheet_names
     * @return list<string>
     */
    public static function missingSheets(array $sheet_names): array
    {
        return array_values(array_diff(self::sheetNames(), $sheet_names));
    }

    /**
     * Finds the first sheet that is empty or lacks a required column. An empty sheet has no `missing_headers`.
     *
     * @param  array<string, list<array<int, mixed>>>  $sheets_rows
     * @return array{sheet: string, missing_headers: list<string>}|null
     */
    public static function findHeaderProblem(array $sheets_rows): ?array
    {
        foreach (self::REQUIRED_HEADERS as $sheet_name => $required_headers) {
            $rows = $sheets_rows[$sheet_name] ?? [];

            if ($rows === []) {
                return ['sheet' => $sheet_name, 'missing_headers' => []];
            }

            $header_keys     = array_map(static fn (mixed $cell): string => ProductUpdateSheet::normalizeHeaderKey(string_value($cell)), $rows[0]);
            $missing_headers = array_values(array_filter(
                $required_headers,
                static fn (string $required_header): bool => ! self::isHeaderPresent($required_header, $header_keys),
            ));

            if ($missing_headers !== []) {
                return ['sheet' => $sheet_name, 'missing_headers' => $missing_headers];
            }
        }

        return null;
    }

    /**
     * Tells whether a sheet has a filled cell below its header.
     *
     * @param  list<array<int, mixed>>  $rows
     */
    public static function hasDataRows(array $rows): bool
    {
        foreach (array_slice($rows, 1) as $row) {
            foreach ($row as $cell) {
                if (Str::trim(string_value($cell)) !== '') {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * Reads a number column of a row. A missing or empty value gives the default.
     *
     * @param  array<array-key, mixed>  $row
     *
     * @throws RuntimeException when the value is not a number: with 0 instead of it the product would be free
     */
    public static function number(array $row, string $column, int $default): float
    {
        $value = Str::trim(string_value($row[$column] ?? null));

        if ($value === '') {
            return $default;
        }

        return ProductNumberText::parse($value)
            ?? throw new RuntimeException(sprintf('The value of the column "%s" is not a number: %s', Str::headline($column), $value));
    }

    /**
     * @param  array<int, string>  $header_keys
     */
    private static function isHeaderPresent(string $required_header, array $header_keys): bool
    {
        $required_key = ProductUpdateSheet::normalizeHeaderKey($required_header);

        // Existing files use the misspelled "Attibute Text" too.
        return in_array($required_key, $header_keys, true)
            || ($required_key === 'attribute_text' && in_array('attibute_text', $header_keys, true));
    }
}
