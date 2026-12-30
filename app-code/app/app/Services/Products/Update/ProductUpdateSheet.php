<?php

declare(strict_types=1);

namespace App\Services\Products\Update;

use App\Services\Products\ProductNumberText;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use RuntimeException;
use Throwable;

/**
 * The format of an update document: its sheets and headers, the instruction in a cell and the types of the values.
 */
class ProductUpdateSheet
{
    private const array REQUIRED_HEADERS = [
        'Product' => [
            'Product Id',
            'Shop Id',
            'External Product Id',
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
            'Name',
            'Description',
            'Meta Title',
            'Meta Description',
            'Meta Keywords',
        ],
        'Image' => [
            'Image',
            'Sort Order',
        ],
        'Product Category' => [
            'Category Name',
        ],
        'Product Attribute' => [
            'Attribute Name',
            'Attribute Text',
        ],
        'Seo Url' => [
            'Query Key',
            'Query Value',
            'Keyword',
            'Sort Order',
        ],
        'Special' => [
            'User Group Id',
            'Price',
            'Priority',
            'Date Start',
            'Date End',
        ],
        'Discount' => [
            'User Group Id',
            'Quantity',
            'Price',
            'Priority',
            'Date Start',
            'Date End',
        ],
    ];

    /**
     * Columns that say which row of the sheet the document changes. The first column with a value wins.
     *
     * @var array<string, array<string, list<string>>>
     */
    private const array IDENTIFIER_HEADERS = [
        'Description' => [
            'language_code' => ['Shop Language Code', 'Language Code'],
        ],
        'Image' => [
            'current_image' => ['Current Image'],
        ],
    ];

    /**
     * @return list<string>  Every known sheet except Product
     */
    public static function relatedSheetNames(): array
    {
        return array_values(array_diff(array_keys(self::REQUIRED_HEADERS), ['Product']));
    }

    public static function normalizeHeaderKey(string $header): string
    {
        $words = Str::replace(['-', '_'], ' ', $header);

        // Not `Str::snake()`: it splits before every capital, so "Shop ID" becomes "shop_i_d".
        $words = (string) preg_replace('/(?<=\p{Ll})(?=\p{Lu})/u', ' ', $words);

        return Str::replace(' ', '_', Str::lower(Str::squish($words)));
    }

    /**
     * @param  array<string, array{headers:array<string,int>,rows:array<int,array<string,string>>}>  $normalized_document
     * @return array<string, array{fields:array<string,array{action:string,value:mixed}>,language_code?:string,current_image?:string}>
     */
    public static function buildRowInstructions(int $row_number, array $normalized_document): array
    {
        $instructions = [];

        foreach (self::REQUIRED_HEADERS as $sheet_name => $required_headers) {
            $sheet = $normalized_document[$sheet_name] ?? null;
            if ($sheet === null) {
                continue;
            }

            $sheet_headers = $sheet['headers'];
            $sheet_row     = $sheet['rows'][$row_number] ?? [];

            $sheet_field_instructions = [];

            foreach ($required_headers as $header_name) {
                $normalized_header = self::normalizeHeaderKey($header_name);

                if (! array_key_exists($normalized_header, $sheet_headers)) {
                    continue;
                }

                $raw_value                                    = Str::trim($sheet_row[$normalized_header] ?? '');
                $sheet_field_instructions[$normalized_header] = self::buildFieldInstruction($raw_value);
            }

            $identifiers = self::readIdentifiers($sheet_name, $sheet_row);

            if ($sheet_field_instructions !== [] || $identifiers !== []) {
                $instructions[$sheet_name] = [
                    'fields' => $sheet_field_instructions,
                    ...$identifiers,
                ];
            }
        }

        return $instructions;
    }

    /**
     * They stand beside `fields`: every field becomes a directive for the shop, and the shop refuses unknown ones.
     *
     * @param  array<string, string>  $sheet_row
     * @return array{language_code?:string,current_image?:string}
     */
    private static function readIdentifiers(string $sheet_name, array $sheet_row): array
    {
        $identifiers = [];

        foreach (self::IDENTIFIER_HEADERS[$sheet_name] ?? [] as $key => $header_names) {
            foreach ($header_names as $header_name) {
                $value = Str::trim($sheet_row[self::normalizeHeaderKey($header_name)] ?? '');

                if ($value !== '') {
                    $identifiers[$key] = $key === 'language_code' ? Str::lower($value) : $value;

                    break;
                }
            }
        }

        return $identifiers;
    }

    /**
     * @return array{action:string,value:mixed}
     */
    public static function buildFieldInstruction(string $raw_value): array
    {
        if (preg_match('/^\s*[xх]\s*$/iu', $raw_value) === 1) {
            return [
                'action' => 'delete',
                'value'  => null,
            ];
        }

        if ($raw_value === '') {
            return [
                'action' => 'no_change',
                'value'  => null,
            ];
        }

        return [
            'action' => 'set',
            'value'  => $raw_value,
        ];
    }

    /**
     * @param  array<string,array{action:string,value:mixed}>  $sheet_fields
     * @return array{action:string,value:mixed}|null
     */
    public static function resolveSheetFieldInstruction(array $sheet_fields, string $field_key): ?array
    {
        $normalized_field_key = self::normalizeHeaderKey($field_key);
        $legacy_space_key     = Str::replace('_', ' ', $normalized_field_key);

        return $sheet_fields[$normalized_field_key]
            ?? $sheet_fields[$legacy_space_key]
            ?? $sheet_fields[$field_key]
            ?? null;
    }

    /**
     * Reads a number by the same rule as the import. The exception fails the row, so an unreadable value never becomes 0.
     */
    public static function number(string $sheet, string $column, mixed $value): float
    {
        $text = Str::trim(string_value($value));

        return ProductNumberText::parse($text)
            ?? throw new RuntimeException(sprintf('The value of the column "%s" on the sheet "%s" is not a number: %s', $column, $sheet, $text));
    }

    /**
     * @param  string  $column  Normalized header; an error shows it as the file spells it.
     */
    public static function typedValue(string $sheet, string $column, string $type, mixed $value): mixed
    {
        return match ($type) {
            'int'   => (int) self::number($sheet, Str::headline($column), $value),
            'float' => self::number($sheet, Str::headline($column), $value),
            default => self::normalizeValueByType($type, $value),
        };
    }

    public static function normalizeValueByType(string $type, mixed $value): mixed
    {
        $raw_value = Str::trim(string_value($value));

        return match ($type) {
            'bool'     => self::normalizeBooleanValue($raw_value),
            'datetime' => self::normalizeDateTimeValue($raw_value),
            default    => $raw_value !== '' ? $raw_value : null,
        };
    }

    public static function normalizeDateTimeValue(string $raw_value): ?string
    {
        if ($raw_value === '') {
            return null;
        }

        if (is_numeric($raw_value)) {
            try {
                return Date::excelToDateTimeObject((float) $raw_value)
                    ->format('Y-m-d H:i:s');
            } catch (Throwable) {
                return null;
            }
        }

        return $raw_value;
    }

    private static function normalizeBooleanValue(mixed $value): bool
    {
        if (is_bool($value)) {
            return $value;
        }

        if (is_numeric($value)) {
            return (int) $value > 0;
        }

        $normalized = Str::lower(Str::trim(string_value($value)));

        return in_array($normalized, ['1', 'true', 'yes', 'y', 'on', 'так', 't'], true);
    }
}
