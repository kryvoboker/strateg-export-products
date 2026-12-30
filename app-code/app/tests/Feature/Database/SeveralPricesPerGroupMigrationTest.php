<?php

declare(strict_types=1);

namespace Tests\Feature\Database;

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use PHPUnit\Framework\Attributes\TestWith;
use RuntimeException;
use Tests\Concerns\PreparesProductUpdates;
use Tests\Concerns\RunsApplicationMigrations;
use Tests\TestCase;

class SeveralPricesPerGroupMigrationTest extends TestCase
{
    use PreparesProductUpdates;
    use RunsApplicationMigrations;

    private Migration $migration;

    protected function setUp(): void
    {
        parent::setUp();

        $this->runApplicationMigrations();
        $this->createProductInShop([]);
        $this->migration = require database_path('migrations/2026_12_30_120000_allow_several_prices_per_customer_group.php');
    }

    #[TestWith(['product_discounts'])]
    #[TestWith(['product_specials'])]
    public function test_the_migration_keeps_the_prices_and_accepts_new_kinds(string $table): void
    {
        $this->migrate('down');
        $this->addPrice($table);
        $before = DB::table($table)->get()->all();

        $this->migrate('up');

        self::assertEquals($before, DB::table($table)->get()->all());
        $this->addPrice($table, ['date_start' => null, 'date_end' => null]);
        self::assertSame(2, DB::table($table)->count());
        self::assertTrue(Schema::hasIndex($table, ['product_id', 'user_group_id']));
    }

    #[TestWith(['product_discounts'])]
    #[TestWith(['product_specials'])]
    public function test_the_rollback_restores_the_old_rules(string $table): void
    {
        $this->addPrice($table);

        $this->migrate('down');

        self::assertSame(1, DB::table($table)->count());
        self::assertTrue(Schema::hasIndex($table, ['product_id', 'user_group_id'], 'unique'));
        $this->expectException(UniqueConstraintViolationException::class);
        $this->addPrice($table);
    }

    /**
     * @param  list<array<string, string|null>>  $prices
     */
    #[TestWith(['product_discounts', [[], []], '1 customer groups'])]
    #[TestWith(['product_specials', [[], []], '1 customer groups'])]
    #[TestWith(['product_discounts', [['date_end' => null]], '1 prices have no'])]
    #[TestWith(['product_specials', [['date_start' => null]], '1 prices have no'])]
    public function test_the_rollback_refuses_to_lose_prices(string $table, array $prices, string $reason): void
    {
        foreach ($prices as $price) {
            $this->addPrice($table, $price);
        }

        try {
            $this->migrate('down');
            self::fail('The rollback must refuse.');
        } catch (RuntimeException $exception) {
            self::assertStringContainsString($table, $exception->getMessage());
            self::assertStringContainsString($reason, $exception->getMessage());
        }

        self::assertSame(count($prices), DB::table($table)->count());
        foreach (['product_discounts', 'product_specials'] as $checked) {
            self::assertFalse(Schema::hasIndex($checked, ['product_id', 'user_group_id'], 'unique'));
        }
    }

    private function migrate(string $direction): void
    {
        $this->migration->{$direction}();
    }

    /**
     * @param  array<string, string|null>  $values
     */
    private function addPrice(string $table, array $values = []): void
    {
        DB::table($table)->insert([
            'product_id'    => $this->product->id,
            'user_group_id' => 1,
            'price'         => 5,
            'date_start'    => '2026-01-01 00:00:00',
            'date_end'      => '2026-12-31 00:00:00',
            ...$values,
        ]);
    }
}
