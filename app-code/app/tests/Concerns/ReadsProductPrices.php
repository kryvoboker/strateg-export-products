<?php

declare(strict_types=1);

namespace Tests\Concerns;

use App\Models\Products\ProductDiscount;
use App\Models\Products\ProductSpecial;

trait ReadsProductPrices
{
    /**
     * @return list<array{int, int, float, int, string|null}>  Group, quantity, price, priority and end day, in the order of the rows
     */
    private function discounts(): array
    {
        return array_values(ProductDiscount::query()
            ->orderBy('id')
            ->get()
            ->map(static fn (ProductDiscount $row): array => [
                (int) $row->user_group_id,
                (int) $row->quantity,
                (float) $row->price,
                (int) $row->priority,
                $row->date_end?->toDateString(),
            ])
            ->all());
    }

    /**
     * @return list<array{int, float, int, string|null}>  Group, price, priority and end day, in the order of the rows
     */
    private function specials(): array
    {
        return array_values(ProductSpecial::query()
            ->orderBy('id')
            ->get()
            ->map(static fn (ProductSpecial $row): array => [
                (int) $row->user_group_id,
                (float) $row->price,
                (int) $row->priority,
                $row->date_end?->toDateString(),
            ])
            ->all());
    }
}
