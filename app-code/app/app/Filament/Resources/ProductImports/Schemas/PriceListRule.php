<?php

declare(strict_types=1);

namespace App\Filament\Resources\ProductImports\Schemas;

use App\Services\Products\PriceRules;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use RuntimeException;

/**
 * Shows what {@see PriceRules} refuses in a list of discounts or specials. It checks the list and not a price field,
 * because Laravel does not run a rule for an empty field, and an empty price is a price of zero.
 */
final readonly class PriceListRule implements ValidationRule
{
    public function __construct(private string $sheet)
    {
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $prices  = [];
        $is_free = false;

        foreach (is_array($value) ? $value : [] as $key => $row) {
            try {
                $prices[$key] = PriceRules::fromRow(is_array($row) ? $row : [], $this->sheet);
            } catch (RuntimeException) {
                // The rule of the number field reports it.
                return;
            }

            if (PriceRules::isFreeForever($prices[$key])) {
                $is_free = true;
                $fail("$attribute.$key.price", __('admin/product_imports/batches.errors.price_free_forever'));
            }
        }

        $repeat = $is_free ? null : PriceRules::findRepeat(array_values($prices));

        if ($repeat !== null) {
            $fail(__('admin/product_imports/batches.errors.price_repeated', ['first' => $repeat[0] + 1, 'second' => $repeat[1] + 1]));
        }
    }
}
