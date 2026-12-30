<?php

declare(strict_types=1);

namespace Tests\Feature\Jobs;

use App\Models\Products\ProductBackups;
use App\Models\Products\ProductDiscount;
use App\Models\Products\ProductSpecial;
use App\Services\Products\Update\ProductUpdateBackupSnapshot;
use App\Supports\Services\Products\Backup\ProductBackupPayloadRestoreService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Concerns\PreparesProductUpdates;
use Tests\Concerns\RunsApplicationMigrations;
use Tests\TestCase;

/**
 * A restore from the local backup keeps the dates of prices. In UTC a shift would be invisible, so the test sets the time zone.
 */
class RestorePriceDatesTest extends TestCase
{
    use PreparesProductUpdates;
    use RunsApplicationMigrations;

    private const array PRICE = ['user_group_id' => 1, 'price' => 9, 'priority' => 1];

    private string $previous_timezone;

    protected function setUp(): void
    {
        parent::setUp();

        $this->previous_timezone = date_default_timezone_get();
        date_default_timezone_set('Europe/Kyiv');
        config(['app.timezone' => 'Europe/Kyiv']);

        $this->runApplicationMigrations();
        Queue::fake();
        Http::preventStrayRequests();
        $this->createProductInShop(['uk' => true]);
    }

    protected function tearDown(): void
    {
        date_default_timezone_set($this->previous_timezone);

        parent::tearDown();
    }

    #[DataProvider('storedDates')]
    public function test_a_backup_restores_the_dates_of_prices(string $date_start, ?string $date_end): void
    {
        $dates = ['date_start' => $date_start, 'date_end' => $date_end];
        ProductDiscount::query()->create(['product_id' => $this->product->id, 'quantity' => 5, ...self::PRICE, ...$dates]);
        ProductSpecial::query()->create(['product_id' => $this->product->id, ...self::PRICE, ...$dates]);

        app(ProductUpdateBackupSnapshot::class)->save($this->product->id, $this->shop_id);
        ProductDiscount::query()->delete();
        ProductSpecial::query()->delete();
        $this->restore(normalize_array_payload(ProductBackups::query()->sole()->payload));

        $this->assertStoredDates($date_start, $date_end);
    }

    /**
     * @return array<string, array{string, string|null}>
     */
    public static function storedDates(): array
    {
        return [
            'winter to summer' => ['2026-01-01 00:00:00', '2026-07-01 23:59:59'],
            'summer to winter' => ['2026-07-01 00:00:00', '2026-12-31 00:00:00'],
            'without end date' => ['2026-01-01 10:30:15', null],
        ];
    }

    #[DataProvider('payloadDates')]
    public function test_a_stored_payload_restores_the_dates_of_prices(?string $date_start, ?string $date_end, ?string $expected_start, ?string $expected_end): void
    {
        $row = [...self::PRICE, 'date_start' => $date_start, 'date_end' => $date_end];

        $this->restore(['product' => $this->product->refresh()->attributesToArray(), 'discounts' => [['quantity' => 5, ...$row]], 'specials' => [$row]]);

        $this->assertStoredDates($expected_start, $expected_end);
    }

    /**
     * @return array<string, array{string|null, string|null, string|null, string|null}>
     */
    public static function payloadDates(): array
    {
        return [
            'UTC text'               => ['2025-12-31T22:00:00.000000Z', '2026-07-01T20:59:59.000000Z', '2026-01-01 00:00:00', '2026-07-01 23:59:59'],
            'text without an offset' => ['2026-01-01 00:00:00', '2026-07-01 23:59:59', '2026-01-01 00:00:00', '2026-07-01 23:59:59'],
            'empty values'           => [null, '', null, null],
        ];
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function restore(array $payload): void
    {
        app(ProductBackupPayloadRestoreService::class)->applySnapshotToProduct($this->product, $payload);
    }

    private function assertStoredDates(?string $date_start, ?string $date_end): void
    {
        foreach (['product_discounts', 'product_specials'] as $table) {
            $row = DB::table($table)->where('product_id', $this->product->id)->sole(['date_start', 'date_end']);

            self::assertSame(['date_start' => $date_start, 'date_end' => $date_end], (array) $row, $table);
        }
    }
}
