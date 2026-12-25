<?php

declare(strict_types=1);

namespace Tests\Feature\Filament;

use App\Enums\Product\Import\ProductImportBatchesSourceTypeEnum;
use App\Enums\Product\Import\ProductImportBatchesStatusEnum;
use App\Enums\Product\Import\ProductImportItemsStatusEnum;
use App\Filament\Resources\Catalog\Products\Pages\CreateProduct;
use App\Filament\Resources\Catalog\Products\Pages\EditProduct;
use App\Filament\Resources\Catalog\Products\Pages\ListProducts;
use App\Jobs\ProcessAttributeNameTranslationJob;
use App\Jobs\ProcessCatalogProductRestoreBatchJob;
use App\Jobs\ProcessCategoryNameTranslationJob;
use App\Jobs\ProcessProductExportItemJob;
use App\Jobs\ProcessProductShopBindingJob;
use App\Jobs\ProcessProductUpdateItemJob;
use App\Models\Attributes\Attribute;
use App\Models\Categories\Category;
use App\Models\Categories\CategoryProduct;
use App\Models\Products\Exports\ProductExportItem;
use App\Models\Products\Imports\ProductImportBatch;
use App\Models\Products\Imports\ProductImportItem;
use App\Models\Products\Product;
use App\Models\Products\ProductBackups;
use App\Models\Products\ProductShop;
use App\Models\Products\ProductToAttribute;
use App\Models\Products\Updates\ProductUpdateItem;
use App\Models\Shops\Shop;
use App\Models\Users\User;
use App\Supports\Services\Products\ProductDeleteQueueService;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Str;
use Livewire\Livewire;
use ReflectionMethod;
use Tests\Concerns\RunsApplicationMigrations;
use Tests\TestCase;

class CatalogProductActionsTest extends TestCase
{
    use RunsApplicationMigrations;

    private Shop $first_shop;

    private Shop $second_shop;

    private ProductImportBatch $import_batch;

    protected function setUp(): void
    {
        parent::setUp();

        $this->runApplicationMigrations();
        Filament::setCurrentPanel('opa-chirik');
        Queue::fake();

        $user = User::query()->create([
            'name'      => 'Catalog Editor',
            'email'     => 'catalog-actions@example.test',
            'password'  => 'password',
            'is_active' => true,
        ]);
        $this->actingAs($user);

        $this->first_shop   = $this->makeShop('First');
        $this->second_shop  = $this->makeShop('Second');
        $this->import_batch = $this->makeImportBatch();
    }

    public function test_one_product_is_restored_in_all_its_shops(): void
    {
        $product = $this->makeProduct('ONE', [$this->first_shop, $this->second_shop]);
        ProductBackups::query()->create([
            'backupable_type'     => Product::class,
            'backupable_id'       => $product->id,
            'backup_source'       => 'external_api',
            'backup_kind'         => 'external_product_snapshot',
            'shop_id'             => $this->first_shop->id,
            'external_product_id' => 1000 + $product->id,
            'payload'             => ['snapshot' => ['name' => 'valid backup']],
            'is_used'             => false,
        ]);

        Livewire::test(ListProducts::class)
            ->callAction(TestAction::make('restoreProductInShops')->table($product))
            ->assertNotified(__('admin/products/products.messages.item_restore_queued'));

        Queue::assertPushed(
            ProcessCatalogProductRestoreBatchJob::class,
            fn (ProcessCatalogProductRestoreBatchJob $job): bool => $job->product_ids === [$product->id]
                && $job->shop_ids === [$this->first_shop->id, $this->second_shop->id],
        );
    }

    public function test_one_product_is_deleted_from_the_selected_shop_only(): void
    {
        $product = $this->makeProduct('ONE', [$this->first_shop, $this->second_shop]);
        $this->expectDelete([$product->id], [$this->second_shop->id]);

        Livewire::test(ListProducts::class)
            ->callAction(TestAction::make('deleteProductFromShops')->table($product), ['shop_ids' => [$this->second_shop->id]])
            ->assertHasNoFormErrors()
            ->assertNotified(__('admin/products/products.messages.item_delete_queued'));
    }

    public function test_the_selected_products_are_deleted_restored_and_bound_with_the_selected_shops(): void
    {
        $first    = $this->makeProduct('FIRST', [$this->first_shop]);
        $second   = $this->makeProduct('SECOND', [$this->first_shop]);
        $expected = [$first->id, $second->id];
        $this->expectDelete([$second->id, $first->id], [$this->first_shop->id]);

        $this->callBulkAction('deleteProductsFromShops', [$first, $second], $this->first_shop)
            ->assertNotified(__('admin/products/products.messages.bulk_delete_queued'));

        $this->callBulkAction('restoreProductsInShops', [$first, $second], $this->first_shop)
            ->assertNotified(__('admin/products/products.messages.bulk_restore_queued'));
        Queue::assertPushed(ProcessCatalogProductRestoreBatchJob::class, function (ProcessCatalogProductRestoreBatchJob $job) use ($expected): bool {
            self::assertEqualsCanonicalizing($expected, $job->product_ids);

            return $job->shop_ids === [$this->first_shop->id];
        });

        $this->callBulkAction('bindProductsToShops', [$first, $second], $this->second_shop)
            ->assertNotified(__('admin/products/products.messages.bulk_bind_queued'));
        Queue::assertPushed(ProcessProductShopBindingJob::class, 2);
    }

    public function test_the_selected_products_are_exported_and_an_unbound_one_fails(): void
    {
        $bound   = $this->makeProduct('BOUND', [$this->first_shop]);
        $unbound = $this->makeProduct('UNBOUND', []);

        $this->callBulkAction('exportProductsToShops', [$bound, $unbound], $this->first_shop)
            ->assertNotified(__('admin/products/products.messages.bulk_export_queued'));

        self::assertSame('processing', ProductExportItem::query()->where('product_id', $bound->id)->sole()->status);
        self::assertSame('failed', ProductExportItem::query()->where('product_id', $unbound->id)->sole()->status);
        Queue::assertPushed(ProcessProductExportItemJob::class, 1);
    }

    public function test_the_edit_page_saves_the_product_and_queues_its_update_for_every_bound_shop(): void
    {
        $product = $this->makeProduct('EDIT', [$this->first_shop, $this->second_shop]);

        Livewire::test(EditProduct::class, ['record' => $product->getKey()])
            ->fillForm(['price' => 25, 'api_update_modes' => ['product' => ['price' => 'update']]])
            ->call('saveAndQueueProductUpdateViaApi')
            ->assertNotified(__('admin/products/products.messages.item_update_queued'));

        self::assertSame(25.0, (float) $product->refresh()->price);
        self::assertEqualsCanonicalizing(
            [$this->first_shop->id, $this->second_shop->id],
            ProductUpdateItem::query()->get()->map(static fn (ProductUpdateItem $item): int => integer_value($item->getPayloadValue('shop_id')))->all(),
        );
        Queue::assertPushed(ProcessProductUpdateItemJob::class, 2);
    }

    public function test_a_created_product_queues_name_translations_for_its_shops_and_the_chosen_shop(): void
    {
        $product   = $this->makeProduct('NEW', [$this->first_shop]);
        $attribute = Attribute::query()->create(['sort_order' => 1, 'is_active' => true]);
        $category  = Category::query()->create(['sort_order' => 1, 'is_active' => true]);
        ProductToAttribute::query()->create(['product_id' => $product->id, 'attribute_id' => $attribute->id]);
        CategoryProduct::query()->create(['product_id' => $product->id, 'category_id' => $category->id]);

        $page         = new CreateProduct();
        $page->record = $product;
        $page->data   = ['bind_shop_id' => (string) $this->second_shop->id];
        (new ReflectionMethod($page, 'afterCreate'))->invoke($page);

        $shop_ids = [$this->first_shop->id, $this->second_shop->id];
        Queue::assertPushed(
            ProcessAttributeNameTranslationJob::class,
            static fn (ProcessAttributeNameTranslationJob $job): bool => $job->attribute_id === $attribute->id && $job->shop_ids === $shop_ids,
        );
        Queue::assertPushed(
            ProcessCategoryNameTranslationJob::class,
            static fn (ProcessCategoryNameTranslationJob $job): bool => $job->category_id === $category->id && $job->shop_ids === $shop_ids,
        );
    }

    /**
     * The delete service uses PostgreSQL-only SQL, so the test checks what the page passes to it.
     *
     * @param  list<int>  $product_ids
     * @param  list<int>  $shop_ids
     */
    private function expectDelete(array $product_ids, array $shop_ids): void
    {
        $this->mock(ProductDeleteQueueService::class)
            ->shouldReceive('queueForProductIdsAndShopIds')
            ->once()
            ->withArgs(static function (array $ids, array $shops, string $source, ?int $user_id) use ($product_ids, $shop_ids): bool {
                self::assertEqualsCanonicalizing($product_ids, $ids);

                return array_is_list($ids) && $shops === $shop_ids && $source === 'catalog_products' && $user_id === auth()->id();
            })
            ->andReturn(['products_total' => count($product_ids), 'shops_total' => count($shop_ids), 'deletes_queued' => count($product_ids)]);
    }

    /**
     * @param  list<Product>  $products
     */
    private function callBulkAction(string $action, array $products, Shop $shop): mixed
    {
        return Livewire::test(ListProducts::class)
            ->selectTableRecords($products)
            ->callAction(TestAction::make($action)->table()->bulk(), ['shop_ids' => [$shop->id]])
            ->assertHasNoFormErrors();
    }

    private function makeShop(string $name): Shop
    {
        return Shop::query()->create([
            'name'      => $name,
            'type'      => 'opencart 4',
            'base_url'  => 'https://' . Str::lower($name) . '.example.test',
            'is_active' => true,
        ]);
    }

    private function makeImportBatch(): ProductImportBatch
    {
        return ProductImportBatch::query()->create([
            'user_id'     => auth()->id(),
            'source_type' => ProductImportBatchesSourceTypeEnum::ADMIN_PANEL->value,
            'source_name' => 'catalog-actions-test',
            'status'      => ProductImportBatchesStatusEnum::NEW->value,
        ]);
    }

    /**
     * @param  list<Shop>  $shops
     */
    private function makeProduct(string $model, array $shops): Product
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
            'price'                  => 10,
            'is_active'              => true,
        ]);
        $import_item->update(['product_id' => $product->id]);

        foreach ($shops as $index => $shop) {
            // A product has one binding per import batch.
            ProductShop::query()->create([
                'product_import_batch_id' => $index === 0 ? $this->import_batch->id : $this->makeImportBatch()->id,
                'product_id'              => $product->id,
                'shop_id'                 => $shop->id,
                'external_product_id'     => 1000 + $product->id,
            ]);
        }

        return $product;
    }
}
