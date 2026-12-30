<?php

declare(strict_types=1);

namespace App\Services\Products\Update;

use App\Models\Products\ProductDiscount;
use App\Models\Products\ProductSpecial;
use App\Services\Products\PriceRules;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Applies the sheets "Special" and "Discount" of one document row. A row changes at most one price of a customer group.
 */
class ProductUpdatePriceApplier
{
    /**
     * @var array<string, array{type: string, default: int|null}>
     */
    private const array COLUMNS = [
        'user_group_id' => ['type' => 'int', 'default' => 1],
        'quantity'      => ['type' => 'int', 'default' => 1],
        'price'         => ['type' => 'float', 'default' => 0],
        'priority'      => ['type' => 'int', 'default' => 1],
        'date_start'    => ['type' => 'datetime', 'default' => null],
        'date_end'      => ['type' => 'datetime', 'default' => null],
    ];

    private const array NAMING_COLUMNS = ['quantity', 'priority'];

    /**
     * @param  PriceRules::SPECIAL|PriceRules::DISCOUNT  $sheet
     * @param  array<string,array{action:string,value:mixed}>  $fields
     * @return list<int>  IDs of the customer groups the row changes or removes
     */
    public function apply(int $product_id, string $sheet, array $fields): array
    {
        $columns = $this->columns($sheet);
        $actions = array_map(static fn (array $field): string => $field['action'], array_intersect_key($fields, array_flip($columns)));

        if ($product_id <= 0 || array_intersect($actions, ['set', 'delete']) === []) {
            return [];
        }

        $model = $sheet === PriceRules::DISCOUNT ? ProductDiscount::class : ProductSpecial::class;

        if (array_unique(array_values($actions)) === ['delete']) {
            $removed_group_ids = $model::query()->where('product_id', $product_id)->pluck('user_group_id');
            $model::query()->where('product_id', $product_id)->delete();

            return array_values($removed_group_ids->map(integer_value(...))->unique()->all());
        }

        $updates       = $this->readUpdates($sheet, $fields, $actions);
        $user_group_id = integer_value($updates['user_group_id'] ?? 1);
        $prices        = $model::query()->where('product_id', $product_id)->where('user_group_id', $user_group_id)->orderBy('id')->get()->all();
        $price         = count($prices) > 1
            ? $this->findNamedPrice($prices, $sheet, $user_group_id, $updates, $actions)
            : ($prices[0] ?? null);

        // A new price gets the defaults of the import. An entered `x` stays an empty date.
        $values = $price === null
            ? [...PriceRules::fromRow($updates, $sheet), ...$updates]
            : [...$price->getAttributes(), ...$updates];

        PriceRules::assertNotFreeForever($sheet, PriceRules::fromRow($values, $sheet));

        if ($price === null) {
            $model::query()->create(['product_id' => $product_id, ...$values]);
        } else {
            $price->update($updates);
        }

        return [$user_group_id];
    }

    /**
     * @return list<string>
     */
    private function columns(string $sheet): array
    {
        return array_values(array_diff(array_keys(self::COLUMNS), $sheet === PriceRules::DISCOUNT ? [] : ['quantity']));
    }

    /**
     * @param  array<string,array{action:string,value:mixed}>  $fields
     * @param  array<string, string>  $actions
     * @return array<string, mixed>
     */
    private function readUpdates(string $sheet, array $fields, array $actions): array
    {
        $updates = [];

        foreach ($actions as $column => $action) {
            if ($action === 'delete') {
                $updates[$column] = self::COLUMNS[$column]['default'];
            } elseif ($action === 'set') {
                $updates[$column] = ProductUpdateSheet::typedValue($sheet, $column, self::COLUMNS[$column]['type'], $fields[$column]['value']);
            }
        }

        return $updates;
    }

    /**
     * Dates do not name a price: they are what files usually change.
     *
     * @param  array<int, ProductDiscount|ProductSpecial>  $prices
     * @param  array<string, mixed>  $updates
     * @param  array<string, string>  $actions
     *
     * @throws RuntimeException when the row does not say which price it means
     * @return ProductDiscount|ProductSpecial|null  Null when the row describes a new price
     */
    private function findNamedPrice(array $prices, string $sheet, int $user_group_id, array $updates, array $actions): ProductDiscount|ProductSpecial|null
    {
        $naming_columns = array_values(array_intersect($this->columns($sheet), self::NAMING_COLUMNS));
        $label          = sprintf('%s: customer group %d has %d prices', $sheet, $user_group_id, count($prices));

        foreach ($naming_columns as $column) {
            if (($actions[$column] ?? null) === 'delete') {
                throw new RuntimeException(sprintf('%s, and "x" in the column "%s" does not say which of them to change.', $label, Str::headline($column)));
            }
        }

        $named = array_values(array_filter($naming_columns, static fn (string $column): bool => ($actions[$column] ?? null) === 'set'));
        $found = array_values(array_filter($prices, static fn (ProductDiscount|ProductSpecial $price): bool => array_all(
            $named,
            static fn (string $column): bool => integer_value($price->getAttribute($column)) === integer_value($updates[$column]),
        )));

        if ($named === [] || count($found) > 1) {
            throw new RuntimeException(sprintf('%s. Fill %s to name one of them.', $label, $this->quoteColumns($naming_columns)));
        }

        if ($found !== []) {
            return $found[0];
        }

        $empty_columns = array_values(array_diff($this->columns($sheet), array_keys($updates)));

        if ($empty_columns !== []) {
            throw new RuntimeException(sprintf('%s, and none of them is the named one. To add a price, also fill %s.', $label, $this->quoteColumns($empty_columns)));
        }

        return null;
    }

    /**
     * @param  list<string>  $columns
     */
    private function quoteColumns(array $columns): string
    {
        return implode(', ', array_map(static fn (string $column): string => '"' . Str::headline($column) . '"', $columns));
    }
}
