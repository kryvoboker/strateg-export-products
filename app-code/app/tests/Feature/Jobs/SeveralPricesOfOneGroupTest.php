<?php

declare(strict_types=1);

namespace Tests\Feature\Jobs;

use App\Enums\Product\Export\ProductExportItemsStatusEnum;
use App\Jobs\ProcessProductExportItemJob;
use App\Models\Products\Exports\ProductExportItem;
use App\Models\Products\Imports\ProductImportBatch;
use App\Models\Products\ProductBackups;
use App\Models\Products\ProductDiscount;
use App\Models\Products\ProductSpecial;
use App\Models\Shops\Shop;
use App\Services\Products\Update\ProductUpdateBackupSnapshot;
use App\Supports\Services\Products\Backup\ProductBackupPayloadRestoreService;
use App\Supports\Services\Products\ProductShopBindingService;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use Tests\Concerns\PreparesProductUpdates;
use Tests\Concerns\RunsApplicationMigrations;
use Tests\TestCase;

/**
 * Every process that copies the prices of a product keeps two prices of one customer group, also one without an end date.
 */
class SeveralPricesOfOneGroupTest extends TestCase
{
    use PreparesProductUpdates;
    use RunsApplicationMigrations;

    private const array DISCOUNTS = [
        ['user_group_id' => 1, 'quantity' => 5, 'price' => 9, 'priority' => 1, 'date_start' => '2026-01-01 00:00:00', 'date_end' => '2026-12-31 00:00:00'],
        ['user_group_id' => 1, 'quantity' => 10, 'price' => 7, 'priority' => 1, 'date_start' => '2026-01-01 00:00:00', 'date_end' => null],
    ];

    private const array SPECIALS = [
        ['user_group_id' => 1, 'price' => 8, 'priority' => 1, 'date_start' => '2026-01-01 00:00:00', 'date_end' => '2026-12-31 00:00:00'],
        ['user_group_id' => 1, 'price' => 6, 'priority' => 2, 'date_start' => '2026-01-01 00:00:00', 'date_end' => null],
    ];

    protected function setUp(): void
    {
        parent::setUp();

        $this->runApplicationMigrations();
        Queue::fake();
        Http::preventStrayRequests();
        $this->createProductInShop(['uk' => true]);

        foreach (self::DISCOUNTS as $discount) {
            ProductDiscount::query()->create(['product_id' => $this->product->id, ...$discount]);
        }
        foreach (self::SPECIALS as $special) {
            ProductSpecial::query()->create(['product_id' => $this->product->id, ...$special]);
        }
    }

    public function test_an_export_sends_a_far_date_for_a_price_without_an_end_date(): void
    {
        Http::fake(['shop.example.test/export' => Http::response(['external_product_id' => 333])]);
        Shop::query()->findOrFail($this->shop_id)->update(['part_api_url_export_prods' => '/export', 'api_token' => 'token']);
        $item = ProductExportItem::query()->create([
            'batchable_type' => ProductImportBatch::class,
            'batchable_id'   => ProductImportBatch::query()->sole()->id,
            'product_id'     => $this->product->id,
            'payload'        => ['shop_id' => $this->shop_id],
            'status'         => ProductExportItemsStatusEnum::QUEUED->value,
        ]);

        (new ProcessProductExportItemJob($item->id))->handle();

        self::assertNull($item->refresh()->error_message);
        $request = Http::recorded(static fn (Request $request): bool => str_ends_with($request->url(), '/export'))->sole()[0]->data();
        foreach (['discounts', 'specials'] as $list) {
            self::assertSame(['2026-12-31 00:00:00', '2079-01-01 00:00:00'], array_column(array_value($request[$list]), 'date_end'));
        }
    }

    public function test_the_copy_for_another_shop_has_every_price(): void
    {
        $second_shop = Shop::query()->findOrFail($this->shop_id)->replicate()->fill(['name' => 'Second', 'base_url' => 'https://second.example.test', 'api_url' => 'https://second.example.test']);
        $second_shop->save();

        $result = app(ProductShopBindingService::class)->bindProductToShopsAndReturnTargets(
            $this->product->id,
            [(int) $second_shop->id],
            ProductImportBatch::query()->sole()->id,
        );

        self::assertSame(1, $result['shops'][0]['duplicated']);
        self::assertNotSame($this->product->id, $result['shops'][0]['product_id']);
        $this->assertPrices($result['shops'][0]['product_id']);
    }

    public function test_a_backup_restores_every_price(): void
    {
        app(ProductUpdateBackupSnapshot::class)->save($this->product->id, $this->shop_id);
        ProductDiscount::query()->delete();
        ProductSpecial::query()->where('priority', 1)->delete();

        app(ProductBackupPayloadRestoreService::class)->applySnapshotToProduct(
            $this->product,
            normalize_array_payload(ProductBackups::query()->sole()->payload),
        );

        $discounts = ProductDiscount::query()->where('product_id', $this->product->id)->orderBy('quantity')->get();
        $specials  = ProductSpecial::query()->where('product_id', $this->product->id)->orderBy('priority')->get();
        self::assertSame([5, 10], $discounts->map(static fn (ProductDiscount $discount): int => (int) $discount->quantity)->all());
        self::assertSame([1, 2], $specials->map(static fn (ProductSpecial $special): int => (int) $special->priority)->all());
        self::assertSame([false, true], $discounts->map(static fn (ProductDiscount $discount): bool => $discount->date_end === null)->all());
        self::assertSame([false, true], $specials->map(static fn (ProductSpecial $special): bool => $special->date_end === null)->all());
    }

    private function assertPrices(int $product_id): void
    {
        self::assertSame(2, ProductDiscount::query()->where('product_id', $product_id)->count());
        self::assertSame(2, ProductSpecial::query()->where('product_id', $product_id)->count());

        foreach (self::DISCOUNTS as $discount) {
            $this->assertDatabaseHas('product_discounts', ['product_id' => $product_id, ...$discount]);
        }
        foreach (self::SPECIALS as $special) {
            $this->assertDatabaseHas('product_specials', ['product_id' => $product_id, ...$special]);
        }
    }
}
