<?php

declare(strict_types=1);

namespace Tests\Feature\Jobs;

use App\Enums\Product\Update\ProductUpdateItemsStatusEnum;
use App\Models\Products\ProductDiscount;
use App\Models\Products\ProductSpecial;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\Concerns\PreparesProductUpdates;
use Tests\Concerns\ReadsProductPrices;
use Tests\Concerns\RunsApplicationMigrations;
use Tests\TestCase;

/**
 * A row of an update file changes one price of a customer group.
 */
class ProductUpdateFilePricesTest extends TestCase
{
    use PreparesProductUpdates;
    use ReadsProductPrices;
    use RunsApplicationMigrations;

    private const array FROM_5 = [1, 5, 9.0, 1, '2026-12-31'];

    private const array FROM_10 = [1, 10, 7.0, 1, '2026-12-31'];

    protected function setUp(): void
    {
        parent::setUp();

        $this->runApplicationMigrations();
        Queue::fake();
        Http::preventStrayRequests();
        $this->fakeShop();
        $this->createProductInShop(['uk' => true]);
    }

    public function test_the_only_price_of_a_group_is_changed_whatever_the_row_names(): void
    {
        $this->addDiscounts(5);

        $this->prepareFile(['Discount' => ['User Group Id' => '1', 'Quantity' => '10', 'Price' => '4']]);

        self::assertSame([[1, 10, 4.0, 1, '2026-12-31']], $this->discounts());
    }

    /**
     * @param  array<string, string>  $row
     * @param  list<array{int, int, float, int, string|null}>  $expected
     */
    #[TestWith([['Quantity' => '10', 'Price' => '4'], [self::FROM_5, [1, 10, 4.0, 1, '2026-12-31']]], 'by quantity')]
    #[TestWith([['Quantity' => '10', 'Priority' => '1', 'Date End' => 'x'], [self::FROM_5, [1, 10, 7.0, 1, null]]], 'by both')]
    #[TestWith([['Quantity' => '20', 'Price' => '3', 'Priority' => '1', 'Date Start' => '2026-01-01', 'Date End' => '2027-01-01'], [self::FROM_5, self::FROM_10, [1, 20, 3.0, 1, '2027-01-01']]], 'a new price')]
    #[TestWith([['Quantity' => '20', 'Price' => '3', 'Priority' => '1', 'Date Start' => '2026-01-01', 'Date End' => 'x'], [self::FROM_5, self::FROM_10, [1, 20, 3.0, 1, null]]], 'a new price without an end')]
    public function test_a_discount_is_named_by_its_quantity_and_priority(array $row, array $expected): void
    {
        $this->addDiscounts(5, 10);

        [$item] = $this->prepareFile(['Discount' => ['User Group Id' => '1', ...$row]]);

        self::assertNull($item->error_message);
        self::assertSame($expected, $this->discounts());
    }

    public function test_a_special_is_named_by_its_priority(): void
    {
        $this->addSpecials(1, 2);

        $this->prepareFile(['Special' => ['User Group Id' => '1', 'Priority' => '2', 'Price' => '4']]);

        self::assertSame([[1, 8.0, 1, '2026-12-31'], [1, 4.0, 2, '2026-12-31']], $this->specials());
    }

    /**
     * @param  array<string, string>  $row
     * @param  list<string>  $words
     */
    #[TestWith([['Price' => '4'], ['Discount', 'group 1', 'Quantity', 'Priority']], 'nothing named')]
    #[TestWith([['Priority' => '1', 'Price' => '4'], ['Discount', 'group 1', 'Quantity', 'Priority']], 'several fit')]
    #[TestWith([['Quantity' => 'x', 'Priority' => '1', 'Price' => '4'], ['Discount', 'Quantity']], 'x names nothing')]
    #[TestWith([['Quantity' => '20', 'Price' => '4', 'Date Start' => '2026-01-01', 'Date End' => 'x'], ['Discount', 'Priority']], 'incomplete new price')]
    #[TestWith([['Quantity' => '10', 'Price' => '0', 'Date End' => 'x'], ['Discount', 'end date']], 'free for ever')]
    public function test_an_unclear_row_fails_and_changes_nothing(array $row, array $words): void
    {
        $this->addDiscounts(5, 10);

        [$item] = $this->prepareFile(['Product' => ['Model' => 'MODEL', 'Shop Id' => (string) $this->shop_id, 'SKU' => 'NEW'], 'Discount' => ['User Group Id' => '1', ...$row]]);

        self::assertSame(ProductUpdateItemsStatusEnum::FAILED->value, $item->status);
        foreach ($words as $word) {
            self::assertStringContainsString($word, string_value($item->error_message));
        }
        self::assertSame([self::FROM_5, self::FROM_10], $this->discounts());
        self::assertSame('SKU', $this->product->refresh()->sku);
    }

    public function test_a_new_group_gets_its_first_price(): void
    {
        $this->addDiscounts(5, 10);

        $this->prepareFile(['Discount' => ['User Group Id' => '2', 'Quantity' => '3', 'Price' => '6', 'Priority' => '1', 'Date Start' => '2026-01-01', 'Date End' => 'x']]);

        self::assertSame([self::FROM_5, self::FROM_10, [2, 3, 6.0, 1, null]], $this->discounts());
    }

    public function test_a_cleared_end_date_of_one_discount_leaves_the_other_in_the_shop(): void
    {
        $this->addDiscounts(5, 10);
        [$item] = $this->prepareFile(['Discount' => ['User Group Id' => '1', 'Quantity' => '10', 'Date End' => 'x']]);

        $sent = $this->sendPreparedItem($item);

        self::assertNull($sent->error_message);
        $update = $this->sentUpdates()[0];
        self::assertSame(['2026-12-31 00:00:00', '2079-01-01 00:00:00'], array_column(array_value($update['discounts']), 'date_end'));
        self::assertSame('set', data_get($update, 'update_directives.Discount.date_end.action'));
    }

    public function test_the_shop_receives_every_price_of_the_group_with_a_new_one(): void
    {
        $this->addDiscounts(5, 10);
        [$item] = $this->prepareFile(['Discount' => ['User Group Id' => '1', 'Quantity' => '20', 'Price' => '3', 'Priority' => '1', 'Date Start' => '2026-01-01', 'Date End' => 'x']]);

        $this->sendPreparedItem($item);

        self::assertSame([5, 10, 20], array_column(array_value($this->sentUpdates()[0]['discounts']), 'quantity'));
    }

    public function test_x_in_every_column_removes_all_prices(): void
    {
        $this->addDiscounts(5, 10);
        [$item] = $this->prepareFile(['Discount' => array_fill_keys(['User Group Id', 'Quantity', 'Price', 'Priority', 'Date Start', 'Date End'], 'x')]);

        $this->sendPreparedItem($item);

        self::assertSame([], $this->discounts());
        $update = $this->sentUpdates()[0];
        self::assertSame([], $update['discounts']);
        self::assertSame('delete', data_get($update, 'update_directives.Discount.date_end.action'));
        self::assertSame(['mode' => 'rows', 'removed' => [['user_group_id' => '1']]], data_get($update, 'update_scopes.Discount'));
    }

    public function test_the_catalog_action_sends_every_price_and_its_delete(): void
    {
        $this->addDiscounts(5, 10);
        ProductDiscount::query()->where('quantity', 10)->update(['date_end' => null]);

        $this->sendFields(
            ['Discount' => ['price' => ['action' => 'set', 'value' => null], 'date_end' => ['action' => 'delete', 'value' => null]]],
            ['mode' => 'replace'],
        );

        $update = $this->sentUpdates()[0];
        self::assertSame(['2026-12-31 00:00:00', '2079-01-01 00:00:00'], array_column(array_value($update['discounts']), 'date_end'));
        self::assertSame('delete', data_get($update, 'update_directives.Discount.date_end.action'));
        self::assertSame(['mode' => 'replace'], data_get($update, 'update_scopes.Discount'));
    }

    private function addDiscounts(int ...$quantities): void
    {
        foreach ($quantities as $quantity) {
            ProductDiscount::query()->create([...$this->price(1), 'quantity' => $quantity, 'price' => $quantity === 5 ? 9 : 7]);
        }
    }

    private function addSpecials(int ...$priorities): void
    {
        foreach ($priorities as $priority) {
            ProductSpecial::query()->create($this->price($priority));
        }
    }

    /**
     * @return array<string, int|string>
     */
    private function price(int $priority): array
    {
        return [
            'product_id'    => $this->product->id,
            'user_group_id' => 1,
            'price'         => 8,
            'priority'      => $priority,
            'date_start'    => '2026-01-01 00:00:00',
            'date_end'      => '2026-12-31 00:00:00',
        ];
    }
}
