<?php

declare(strict_types=1);

namespace App\Services\Products\Import;

use App\Enums\Product\Import\ProductImportBatchesSourceTypeEnum;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

/**
 * Turns the rows of a product in an import file into the payload of its import item.
 */
final class ImportRowMapper
{
    /** The sheets that hold the lists of a product, with their keys in the payload. */
    public const array LISTS = [
        'Description'       => 'descriptions',
        'Image'             => 'images',
        'Product Category'  => 'categories',
        'Product Attribute' => 'attributes',
        'Seo Url'           => 'seo_urls',
        'Special'           => 'specials',
        'Discount'          => 'discounts',
    ];

    /**
     * @param  array<string, string>  $product  Cells of the product row by column key
     * @param  array<string, array<int, array<string, string>>>  $rows  Rows of the other sheets by sheet and row number
     * @param  bool  $has_own_rows  The rows stand apart from the product, so messages about them need their numbers
     * @return array<string, mixed>
     */
    public static function payload(array $product, array $rows, string $path, int $row_number, bool $has_own_rows = false): array
    {
        $payload = [
            'product' => [
                'product_id'     => null,
                'shop_id'        => $product['shop_id'] ?? null,
                'model'          => $product['model'] ?? null,
                'sku'            => $product['sku'] ?? null,
                'ean'            => $product['ean'] ?? null,
                'quantity'       => $product['quantity'] ?? null,
                'minimum'        => $product['minimum'] ?? null,
                'image'          => $product['image'] ?? null,
                'price'          => $product['price'] ?? null,
                'manufacturer'   => $product['manufacturer'] ?? null,
                'brand'          => $product['brand'] ?? null,
                'is_active'      => self::booleanValue($product['is_active'] ?? null),
                'date_available' => $product['date_available'] ?? null,
                'date_added'     => $product['date_added'] ?? null,
            ],
        ];

        foreach (self::LISTS as $sheet => $list) {
            $payload[$list] = array_map(
                static fn (array $row): array => self::listRow($sheet, $row),
                array_values($rows[$sheet] ?? []),
            );
        }

        $payload['source_meta'] = [
            'type'       => ProductImportBatchesSourceTypeEnum::EXCEL_FILE->value,
            'path'       => $path,
            'row_number' => $row_number,
        ];

        if ($has_own_rows) {
            foreach (self::LISTS as $sheet => $list) {
                $payload['source_meta']['sheet_rows'][$list] = array_keys($rows[$sheet] ?? []);
            }
        }

        return $payload;
    }

    /**
     * The rows of a list in the sheets of its document, by the keys of the list. Empty when the rows have no numbers of their own.
     *
     * @param  array<string, mixed>  $payload
     * @return array<array-key, int>
     */
    public static function rowNumbers(array $payload, string $list): array
    {
        return array_map(
            static fn (mixed $number): int => (int) string_value($number),
            array_value(Arr::get($payload, "source_meta.sheet_rows.$list")),
        );
    }

    public static function languageCode(mixed $language_code): string
    {
        return Str::lower(Str::trim(string_value($language_code)));
    }

    public static function booleanValue(mixed $value): bool
    {
        if (is_bool($value)) {
            return $value;
        }

        if (is_numeric($value)) {
            return (int) $value > 0;
        }

        return in_array(Str::lower(Str::trim(string_value($value))), ['1', 'true', 'yes', 'on'], true);
    }

    /**
     * @param  array<string, string>  $row
     * @return array<string, mixed>
     */
    private static function listRow(string $sheet, array $row): array
    {
        $language = ['shop_language_code' => self::languageCode($row['shop_language_code'] ?? $row['language_code'] ?? '')];

        return ['product_id' => null] + match ($sheet) {
            'Description'       => $language + self::cells($row, ['name', 'description', 'meta_title', 'meta_description', 'meta_keywords']),
            'Image'             => self::cells($row, ['image', 'sort_order']),
            'Product Category'  => self::cells($row, ['category_name']),
            'Product Attribute' => $language + [
                'attribute_name' => $row['attribute_name'] ?? null,
                'attribute_text' => $row['attribute_text'] ?? $row['attibute_text'] ?? null,
            ],
            'Seo Url'  => $language + self::cells($row, ['query_key', 'query_value', 'keyword', 'sort_order']),
            'Special'  => self::cells($row, ['user_group_id', 'price', 'priority', 'date_start', 'date_end']),
            'Discount' => self::cells($row, ['user_group_id', 'quantity', 'price', 'priority', 'date_start', 'date_end']),
            default    => [],
        };
    }

    /**
     * @param  array<string, string>  $row
     * @param  list<string>  $columns
     * @return array<string, string|null>
     */
    private static function cells(array $row, array $columns): array
    {
        $cells = [];

        foreach ($columns as $column) {
            $cells[$column] = $row[$column] ?? null;
        }

        return $cells;
    }
}
