<?php

declare(strict_types=1);

namespace App\Services\Products;

use App\Services\Products\Import\ProductImportSheet;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

/**
 * What a discount or special of a product may be, for every place that writes them.
 *
 * @phpstan-type Price array{user_group_id: int, quantity?: int, price: float, priority: int, date_start: string|null, date_end: string|null}
 */
class PriceRules
{
    public const string SPECIAL = 'Special';

    public const string DISCOUNT = 'Discount';

    /** What the manual import form used to fill into its first row by itself. */
    private const array UNTOUCHED_ROW = ['user_group_id' => 1, 'quantity' => 1, 'price' => 0, 'priority' => 1];

    /**
     * @param  mixed  $rows  Entered rows of one product
     * @param  array<array-key, int>  $row_numbers  Their rows in the sheet of a file, by the keys of the rows
     *
     * @throws RuntimeException when a price cannot be used
     * @return list<Price>
     */
    public static function fromRows(mixed $rows, string $sheet, array $row_numbers = []): array
    {
        $rows   = array_filter(is_array($rows) ? $rows : [], is_array(...));
        $prices = array_values(array_map(static fn (array $row): array => self::fromRow($row, $sheet), $rows));
        self::assertUsable($sheet, $prices, $row_numbers === [] ? [] : array_map(
            static fn (int|string $key): int => $row_numbers[$key] ?? 0,
            array_keys($rows),
        ));

        return $prices;
    }

    /**
     * Reads an entered row. An empty start date means "from now", an empty end date means "no time limit".
     *
     * @param  array<array-key, mixed>  $row
     *
     * @throws RuntimeException when a number is not a number
     * @return Price
     */
    public static function fromRow(array $row, string $sheet): array
    {
        return [
            'user_group_id' => (int) ProductImportSheet::number($row, 'user_group_id', 1),
            ...($sheet === self::DISCOUNT ? ['quantity' => max((int) ProductImportSheet::number($row, 'quantity', 1), 1)] : []),
            'price'      => ProductImportSheet::number($row, 'price', 0),
            'priority'   => (int) ProductImportSheet::number($row, 'priority', 1),
            'date_start' => self::date($row['date_start'] ?? null) ?? now()->toDateTimeString(),
            'date_end'   => self::date($row['date_end'] ?? null),
        ];
    }

    /**
     * @param  array<array-key, mixed>  $rows
     * @return list<mixed>
     */
    public static function withoutUntouchedRows(array $rows): array
    {
        return array_values(array_filter($rows, static function (mixed $row): bool {
            $filled = is_array($row) ? array_filter(array_map(string_value(...), $row), static fn (string $value): bool => $value !== '') : [];

            return array_diff_assoc($filled, self::UNTOUCHED_ROW) !== [];
        }));
    }

    /**
     * The shop writes a missing date as `0000-00-00`.
     */
    public static function date(mixed $value): ?string
    {
        $date = Str::trim(string_value($value));

        return $date === '' || str_starts_with($date, '0000-00-00') ? null : $date;
    }

    /**
     * Without an end date the product would be free for ever.
     *
     * @param  Price  $price
     */
    public static function isFreeForever(array $price): bool
    {
        return $price['price'] <= 0 && $price['date_end'] === null;
    }

    /**
     * Finds two prices with one key of the shop: group, quantity, priority and both days. The shop cannot store both.
     *
     * @param  array<int, Price>  $prices
     * @return array{int, int}|null  Keys of the two prices
     */
    public static function findRepeat(array $prices): ?array
    {
        $seen = [];

        foreach ($prices as $index => $price) {
            $key = implode('|', [
                $price['user_group_id'],
                $price['quantity'] ?? '',
                $price['priority'],
                self::day($price['date_start']),
                self::day($price['date_end']),
            ]);

            if (isset($seen[$key])) {
                return [$seen[$key], $index];
            }

            $seen[$key] = $index;
        }

        return null;
    }

    /**
     * @param  list<Price>  $prices
     * @param  list<int>  $row_numbers  Rows of the prices in the sheet of a file
     *
     * @throws RuntimeException
     */
    public static function assertUsable(string $sheet, array $prices, array $row_numbers = []): void
    {
        $kind    = $row_numbers === [] ? 'price' : 'row';
        $numbers = $row_numbers === [] ? range(1, max(count($prices), 1)) : $row_numbers;

        foreach ($prices as $index => $price) {
            self::assertNotFreeForever($sheet, $price, "$kind {$numbers[$index]}");
        }

        $repeat = self::findRepeat($prices);

        if ($repeat !== null) {
            throw new RuntimeException(sprintf(
                '%s: %ss %d and %d of the product have the same customer group, %spriority and dates.',
                $sheet,
                $kind,
                $numbers[$repeat[0]],
                $numbers[$repeat[1]],
                isset($prices[$repeat[0]]['quantity']) ? 'quantity, ' : '',
            ));
        }
    }

    /**
     * @param  Price  $price
     *
     * @throws RuntimeException
     */
    public static function assertNotFreeForever(string $sheet, array $price, string $name = 'price'): void
    {
        if (self::isFreeForever($price)) {
            throw new RuntimeException("$sheet: $name has no end date, so its value must be above zero.");
        }
    }

    private static function day(?string $date): string
    {
        if ($date === null) {
            return '';
        }

        try {
            return Carbon::parse($date)->toDateString();
        } catch (Throwable) {
            return $date;
        }
    }
}
