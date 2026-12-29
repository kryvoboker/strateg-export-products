<?php

declare(strict_types=1);

namespace App\Services\Products\Import;

use Illuminate\Support\Str;
use RuntimeException;

/**
 * Turns the category rows of the manual import form into the `category_name` rows of a file import.
 */
class ManualCategoryRows
{
    /**
     * @param  array<array-key, mixed>  $rows
     * @return list<mixed>
     */
    public static function toImportRows(array $rows): array
    {
        $import_rows = [];

        foreach ($rows as $row) {
            if (! is_array($row) || isset($row['category_name']) || isset($row['category_id'])) {
                $import_rows[] = $row;

                continue;
            }

            $path = self::path(Str::trim(string_value($row['name'] ?? '')), Str::trim(string_value($row['parent_name'] ?? '')));

            if ($path !== '') {
                $import_rows[] = ['category_name' => $path];
            }
        }

        return $import_rows;
    }

    /**
     * The import drops empty levels of a path, so a name of only spaces and `>` would be lost without a message.
     */
    public static function hasText(string $name): bool
    {
        return Str::trim(str_replace('>', '', $name)) !== '';
    }

    private static function path(string $name, string $parent_name): string
    {
        if ($name === '' && $parent_name === '') {
            return '';
        }

        if ($name === '') {
            throw new RuntimeException("Manual category row has a parent without a category name: $parent_name");
        }

        if (! self::hasText($name)) {
            throw new RuntimeException("Manual category name has no text: $name");
        }

        // The import reads "|" as a list, and only its first category would get the parent.
        if (str_contains($name . $parent_name, '|')) {
            throw new RuntimeException("Manual category row contains \"|\", use a separate row for each category: $parent_name > $name");
        }

        return $parent_name === '' ? $name : "$parent_name > $name";
    }
}
