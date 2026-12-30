<?php

declare(strict_types=1);

namespace Tests\Unit\Services;

use App\Services\Products\PriceRules;
use PHPUnit\Framework\Attributes\TestWith;
use RuntimeException;
use Tests\TestCase;

class PriceRulesTest extends TestCase
{
    private const array PRICE = ['user_group_id' => 1, 'quantity' => 5, 'price' => 9, 'priority' => 1, 'date_start' => '2026-01-01 00:00:00', 'date_end' => '2026-12-31 00:00:00'];

    public function test_missing_values_get_their_defaults(): void
    {
        $this->travelTo('2026-05-05 10:00:00');

        self::assertSame(
            ['user_group_id' => 1, 'quantity' => 1, 'price' => 0.0, 'priority' => 1, 'date_start' => '2026-05-05 10:00:00', 'date_end' => null],
            PriceRules::fromRow([], PriceRules::DISCOUNT),
        );
        self::assertArrayNotHasKey('quantity', PriceRules::fromRow(['quantity' => 5], PriceRules::SPECIAL));
    }

    #[TestWith([null, null])]
    #[TestWith(['', null])]
    #[TestWith([' ', null])]
    #[TestWith(['0000-00-00', null])]
    #[TestWith(['0000-00-00 00:00:00', null])]
    #[TestWith(['2026-12-31', '2026-12-31'])]
    public function test_an_empty_end_date_means_no_limit(?string $value, ?string $date): void
    {
        self::assertSame($date, PriceRules::fromRow(['date_end' => $value], PriceRules::DISCOUNT)['date_end']);
    }

    /**
     * @param  array<string, int|string|null>  $second
     */
    #[TestWith([[], true], 'the same')]
    #[TestWith([['price' => 1], true], 'another price')]
    #[TestWith([['date_end' => '2026-12-31 18:30:00'], true], 'another time of the day')]
    #[TestWith([['user_group_id' => 2], false], 'another group')]
    #[TestWith([['quantity' => 10], false], 'another quantity')]
    #[TestWith([['priority' => 2], false], 'another priority')]
    #[TestWith([['date_start' => '2026-02-01'], false], 'another start')]
    #[TestWith([['date_end' => null], false], 'no end')]
    public function test_a_repeat_has_the_key_of_the_shop(array $second, bool $is_repeat): void
    {
        $prices = [
            PriceRules::fromRow(['user_group_id' => 7], PriceRules::DISCOUNT),
            PriceRules::fromRow(self::PRICE, PriceRules::DISCOUNT),
            PriceRules::fromRow([...self::PRICE, ...$second], PriceRules::DISCOUNT),
        ];

        self::assertSame($is_repeat ? [1, 2] : null, PriceRules::findRepeat($prices));
    }

    public function test_specials_repeat_without_a_quantity(): void
    {
        $prices = [PriceRules::fromRow(self::PRICE, PriceRules::SPECIAL), PriceRules::fromRow([...self::PRICE, 'quantity' => 10], PriceRules::SPECIAL)];

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Special: prices 1 and 2 of the product have the same customer group, priority and dates.');
        PriceRules::assertUsable('Special', $prices);
    }

    #[TestWith([0, null, true])]
    #[TestWith([0, '2026-12-31', false])]
    #[TestWith([5, null, false])]
    public function test_a_price_without_an_end_date_is_above_zero(int $price, ?string $date_end, bool $is_refused): void
    {
        if ($is_refused) {
            $this->expectExceptionMessage('Discount: price 1 has no end date, so its value must be above zero.');
        } else {
            $this->expectNotToPerformAssertions();
        }

        PriceRules::assertUsable('Discount', [PriceRules::fromRow(['price' => $price, 'date_end' => $date_end], PriceRules::DISCOUNT)]);
    }
}
