<?php

declare(strict_types=1);

namespace Tests\Feature\Filament;

use App\Enums\Product\Import\ProductImportBatchesSourceTypeEnum;
use App\Enums\Product\Import\ProductImportBatchesStatusEnum;
use App\Enums\Product\Import\ProductImportItemsStatusEnum;
use App\Filament\Resources\Catalog\Products\Pages\ListProducts;
use App\Jobs\ProcessProductUpdateItemJob;
use App\Models\Products\Imports\ProductImportBatch;
use App\Models\Products\Imports\ProductImportItem;
use App\Models\Products\Product;
use App\Models\Products\ProductShop;
use App\Models\Products\Updates\ProductUpdateItem;
use App\Models\Shops\Shop;
use App\Models\Users\User;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Tests\Concerns\RunsApplicationMigrations;
use Tests\TestCase;

class CatalogUpdateFieldModesTest extends TestCase
{
    use RunsApplicationMigrations;

    private Shop $shop;

    private ProductImportBatch $import_batch;

    protected function setUp(): void
    {
        parent::setUp();

        $this->runApplicationMigrations();
        Filament::setCurrentPanel('opa-chirik');
        Queue::fake();

        $user = User::query()->create([
            'name'      => 'Catalog Editor',
            'email'     => 'catalog-editor@example.test',
            'password'  => 'password',
            'is_active' => true,
        ]);
        $this->actingAs($user);

        $this->shop = Shop::query()->create([
            'name'      => 'Shop',
            'type'      => 'opencart 4',
            'base_url'  => 'https://shop.example.test',
            'is_active' => true,
        ]);
        $this->import_batch = ProductImportBatch::query()->create([
            'user_id'     => $user->id,
            'source_type' => ProductImportBatchesSourceTypeEnum::ADMIN_PANEL->value,
            'source_name' => 'catalog-update-test',
            'status'      => ProductImportBatchesStatusEnum::NEW->value,
        ]);
    }

    public function test_one_product_is_updated_with_the_selected_fields_only(): void
    {
        $product = $this->makeProduct('ONE', 15);

        Livewire::test(ListProducts::class)
            ->callAction(TestAction::make('updateProductToShops')->table($product), [
                'api_update_modes' => ['product' => ['price' => 'update', 'sku' => 'skip'], 'image' => ['image' => 'delete']],
            ])
            ->assertHasNoFormErrors();

        $payload = normalize_array_payload(ProductUpdateItem::query()->sole()->payload);

        self::assertEquals([
            'Product' => ['fields' => ['price' => ['action' => 'set', 'value' => 15]]],
            'Image'   => ['fields' => ['image' => ['action' => 'delete', 'value' => null]]],
        ], $payload['update_instructions']);
        self::assertSame(['mode' => 'replace'], $payload['update_scope']);
        Queue::assertPushed(ProcessProductUpdateItemJob::class, 1);
    }

    public function test_every_selected_product_gets_its_own_values(): void
    {
        $first  = $this->makeProduct('FIRST', 11);
        $second = $this->makeProduct('SECOND', 22);

        Livewire::test(ListProducts::class)
            ->selectTableRecords([$first, $second])
            ->callAction(TestAction::make('updateProductsToShops')->table()->bulk(), [
                'shop_ids'         => [$this->shop->id],
                'api_update_modes' => ['product' => ['price' => 'update']],
            ])
            ->assertHasNoFormErrors();

        $prices = [];
        foreach (ProductUpdateItem::query()->get() as $item) {
            $prices[(int) $item->product_id] = (float) string_value($item->getPayloadValue('update_instructions.Product.fields.price.value'));
        }

        self::assertEquals([$first->id => 11.0, $second->id => 22.0], $prices);
        Queue::assertPushed(ProcessProductUpdateItemJob::class, 2);
    }

    public function test_nothing_is_queued_when_no_field_is_selected(): void
    {
        $product = $this->makeProduct('NONE', 15);
        $message = __('admin/products/products.messages.select_update_fields_required');

        Livewire::test(ListProducts::class)
            ->callAction(TestAction::make('updateProductToShops')->table($product), [
                'api_update_modes' => ['product' => ['price' => 'skip']],
            ])
            ->assertNotified($message);

        Livewire::test(ListProducts::class)
            ->selectTableRecords([$product])
            ->callAction(TestAction::make('updateProductsToShops')->table()->bulk(), ['shop_ids' => [$this->shop->id]])
            ->assertNotified($message);

        self::assertSame(0, ProductUpdateItem::query()->count());
        Queue::assertNothingPushed();
    }

    private function makeProduct(string $model, float $price): Product
    {
        $import_item = ProductImportItem::query()->create([
            'product_import_batch_id' => $this->import_batch->id,
            'payload'                 => [],
            'status'                  => ProductImportItemsStatusEnum::SUCCESSED->value,
        ]);
        $product = Product::query()->create([
            'product_import_item_id' => $import_item->id,
            'family_ulid'            => (string) Str::ulid(),
            'model'                  => $model,
            'sku'                    => $model,
            'ean'                    => $model,
            'quantity'               => 1,
            'minimum'                => 1,
            'price'                  => $price,
            'is_active'              => true,
        ]);
        ProductShop::query()->create([
            'product_import_batch_id' => $this->import_batch->id,
            'product_id'              => $product->id,
            'shop_id'                 => $this->shop->id,
            'external_product_id'     => 1000 + $product->id,
        ]);

        return $product;
    }
}
