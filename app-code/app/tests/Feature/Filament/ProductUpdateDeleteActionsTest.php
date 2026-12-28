<?php

declare(strict_types=1);

namespace Tests\Feature\Filament;

use App\Enums\Product\Delete\ProductDeleteBatchesSourceTypeEnum;
use App\Enums\Product\Delete\ProductDeleteBatchesStatusEnum;
use App\Enums\Product\Delete\ProductDeleteItemsStatusEnum;
use App\Enums\Product\Import\ProductImportBatchesSourceTypeEnum;
use App\Enums\Product\Import\ProductImportBatchesStatusEnum;
use App\Enums\Product\Import\ProductImportItemsStatusEnum;
use App\Enums\Product\Update\ProductUpdateBatchesSourceTypeEnum;
use App\Enums\Product\Update\ProductUpdateBatchesStatusEnum;
use App\Enums\Product\Update\ProductUpdateItemsStatusEnum;
use App\Filament\Resources\ProductDeletes\Pages\ListProductDeletes;
use App\Filament\Resources\ProductDeletes\Pages\ViewProductDeleteBatch;
use App\Filament\Resources\ProductDeletes\ProductDeleteResource;
use App\Filament\Resources\ProductDeletes\RelationManagers\ProductDeleteItemsRelationManager;
use App\Filament\Resources\ProductUpdates\Pages\ListProductUpdateBatches;
use App\Filament\Resources\ProductUpdates\Pages\ViewProductUpdateBatch;
use App\Filament\Resources\ProductUpdates\ProductUpdateBatchResource;
use App\Filament\Resources\ProductUpdates\RelationManagers\ProductUpdateItemsRelationManager;
use App\Jobs\ProcessProductDeleteItemJob;
use App\Jobs\ProcessProductUpdateItemJob;
use App\Models\Products\Deletes\ProductDeleteBatch;
use App\Models\Products\Deletes\ProductDeleteItem;
use App\Models\Products\Imports\ProductImportBatch;
use App\Models\Products\Imports\ProductImportItem;
use App\Models\Products\Product;
use App\Models\Products\ProductShop;
use App\Models\Products\Updates\ProductUpdateBatch;
use App\Models\Products\Updates\ProductUpdateItem;
use App\Models\Shops\Shop;
use App\Models\Users\User;
use App\Services\Products\ProductUpdateQueueService;
use App\Supports\Services\Products\ProductDeleteQueueService;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Tests\Concerns\RunsApplicationMigrations;
use Tests\TestCase;

class ProductUpdateDeleteActionsTest extends TestCase
{
    use RunsApplicationMigrations;

    private Shop $first_shop;

    private Shop $second_shop;

    protected function setUp(): void
    {
        parent::setUp();

        $this->runApplicationMigrations();
        Filament::setCurrentPanel('opa-chirik');
        Queue::fake();

        $this->actingAs(User::query()->create([
            'name'      => 'Batch Editor',
            'email'     => 'batch-actions@example.test',
            'password'  => 'password',
            'is_active' => true,
        ]));

        $this->first_shop  = $this->makeShop('First');
        $this->second_shop = $this->makeShop('Second');
    }

    public function test_update_items_show_their_product_and_only_the_items_of_the_batch(): void
    {
        $batch        = $this->makeUpdateBatch();
        $item         = $this->makeUpdateItem($batch, $this->makeProduct('SHOWN'));
        $without      = $this->makeUpdateItem($batch, null);
        $another_item = $this->makeUpdateItem($this->makeUpdateBatch(), $this->makeProduct('OTHER'));

        $this->updateItems($batch)
            ->assertCanSeeTableRecords([$item, $without])
            ->assertCanNotSeeTableRecords([$another_item])
            ->assertTableColumnStateSet('product.model', 'SHOWN', $item)
            ->assertTableColumnStateSet('product.sku', 'SHOWN', $item)
            ->assertTableColumnStateSet('product.ean', 'SHOWN', $item)
            ->assertTableColumnStateSet('product.product_name', '#0', $without)
            ->assertTableColumnStateSet('product.model', '', $without)
            ->assertTableColumnStateSet('manufacturer_name', '', $item)
            ->assertTableColumnStateSet('brand_name', '', $item)
            ->filterTable('search_fields', ['model' => 'shown'])
            ->assertCanSeeTableRecords([$item])
            ->assertCanNotSeeTableRecords([$without, $another_item]);
    }

    public function test_the_selected_update_items_are_updated_in_the_selected_shops(): void
    {
        $batch = $this->makeUpdateBatch();
        $items = [$this->makeUpdateItem($batch, $this->makeProduct('A')), $this->makeUpdateItem($batch, $this->makeProduct('B'))];
        $this->expectUpdate('queueForUpdateItems', $items);

        $this->updateItems($batch)
            ->selectTableRecords($items)
            ->callAction(TestAction::make('updateProductsToShops')->table()->bulk(), $this->bothShops())
            ->assertHasNoFormErrors()
            ->assertNotified(__('admin/product_updates/batches.messages.bulk_update_queued'));
    }

    public function test_failed_update_items_are_retried(): void
    {
        $batch  = $this->makeUpdateBatch();
        $failed = $this->makeUpdateItem($batch, $this->makeProduct('A'), ProductUpdateItemsStatusEnum::FAILED);
        $done   = $this->makeUpdateItem($batch, $this->makeProduct('B'));

        $this->updateItems($batch)
            ->selectTableRecords([$failed, $done])
            ->callAction(TestAction::make('retryFailedUpdates')->table()->bulk())
            ->assertNotified(__('admin/product_updates/batches.messages.bulk_retry_queued'));

        self::assertSame(ProductUpdateItemsStatusEnum::PROCESSING->value, $failed->refresh()->status);
        self::assertSame(ProductUpdateItemsStatusEnum::SUCCESSED->value, $done->refresh()->status);
        Queue::assertPushed(ProcessProductUpdateItemJob::class, 1);
    }

    public function test_the_product_of_an_update_item_is_deleted_from_the_selected_shop_only(): void
    {
        $batch   = $this->makeUpdateBatch();
        $product = $this->makeProduct('ONE', [$this->first_shop, $this->second_shop]);
        $item    = $this->makeUpdateItem($batch, $product);
        $this->expectDelete([$product->id], [$this->second_shop->id]);

        $this->updateItems($batch)
            ->callAction(TestAction::make('deleteProductFromShops')->table($item), ['shop_ids' => [(string) $this->second_shop->id]])
            ->assertHasNoFormErrors()
            ->assertNotified(__('admin/product_deletes/batches.messages.item_delete_queued'));
    }

    public function test_every_product_of_the_selected_update_items_is_deleted_once(): void
    {
        $batch  = $this->makeUpdateBatch();
        $first  = $this->makeProduct('A');
        $second = $this->makeProduct('B');
        $items  = [
            $this->makeUpdateItem($batch, $first),
            $this->makeUpdateItem($batch, $first),
            $this->makeUpdateItem($batch, null),
            $this->makeUpdateItem($batch, $second),
        ];
        $this->expectDelete([$first->id, $second->id], [$this->first_shop->id, $this->second_shop->id]);

        $this->updateItems($batch)
            ->selectTableRecords($items)
            ->callAction(TestAction::make('deleteProductsFromShops')->table()->bulk(), $this->bothShops())
            ->assertHasNoFormErrors()
            ->assertNotified(__('admin/product_deletes/batches.messages.bulk_delete_queued'));
    }

    public function test_nothing_is_deleted_when_the_selected_update_items_have_no_product(): void
    {
        $batch = $this->makeUpdateBatch();
        $item  = $this->makeUpdateItem($batch, null);
        $this->mock(ProductDeleteQueueService::class)->shouldNotReceive('queueForProductIdsAndShopIds');

        $this->updateItems($batch)
            ->selectTableRecords([$item])
            ->callAction(TestAction::make('deleteProductsFromShops')->table()->bulk(), $this->bothShops())
            ->assertNotified(__('admin/product_updates/batches.messages.bulk_update_no_shops'));
    }

    public function test_the_selected_update_batches_are_updated_and_a_processing_one_is_locked(): void
    {
        $batch      = $this->makeUpdateBatch();
        $processing = $this->makeUpdateBatch(ProductUpdateBatchesStatusEnum::PROCESSING);
        $this->expectUpdate('queueForUpdateBatches', [$batch]);

        Livewire::test(ListProductUpdateBatches::class)
            ->assertCanSeeTableRecords([$batch, $processing])
            ->assertActionEnabled(TestAction::make('openResult')->table($batch))
            ->assertActionHasUrl(TestAction::make('openResult')->table($batch), ProductUpdateBatchResource::getUrl('view', ['record' => $batch]))
            ->assertActionDisabled(TestAction::make('openResult')->table($processing))
            ->selectTableRecords([$batch])
            ->callAction(TestAction::make('updateProductsToShops')->table()->bulk(), $this->bothShops())
            ->assertHasNoFormErrors()
            ->assertNotified(__('admin/product_updates/batches.messages.bulk_update_queued'));
    }

    public function test_delete_batches_show_their_own_items_and_retry_the_failed_ones(): void
    {
        $batch        = $this->makeDeleteBatch();
        $failed       = $this->makeDeleteItem($batch, $this->makeProduct('GONE'));
        $without      = $this->makeDeleteItem($batch, null);
        $another      = $this->makeDeleteBatch();
        $another_item = $this->makeDeleteItem($another, $this->makeProduct('OTHER'));

        Livewire::test(ProductDeleteItemsRelationManager::class, ['ownerRecord' => $batch, 'pageClass' => ViewProductDeleteBatch::class])
            ->assertCanSeeTableRecords([$failed, $without])
            ->assertCanNotSeeTableRecords([$another_item])
            ->assertTableColumnStateSet('product.model', 'GONE', $failed)
            ->assertTableColumnStateSet('product.sku', 'GONE', $failed)
            ->assertTableColumnStateSet('product.ean', 'GONE', $failed)
            ->assertTableColumnStateSet('product.product_name', '#0', $without)
            ->assertTableColumnStateSet('product.model', '', $without)
            ->callAction(TestAction::make('retryFailedDelete')->table($failed))
            ->assertNotified(__('admin/product_deletes/batches.messages.item_retry_queued'));

        self::assertSame(ProductDeleteItemsStatusEnum::PROCESSING->value, $failed->refresh()->status);
        Queue::assertPushed(ProcessProductDeleteItemJob::class, 1);

        Livewire::test(ListProductDeletes::class)
            ->assertCanSeeTableRecords([$batch, $another])
            ->assertActionDisabled(TestAction::make('openResult')->table($batch))
            ->assertActionHasUrl(TestAction::make('openResult')->table($another), ProductDeleteResource::getUrl('view', ['record' => $another]));
    }

    private function updateItems(ProductUpdateBatch $batch): mixed
    {
        return Livewire::test(ProductUpdateItemsRelationManager::class, ['ownerRecord' => $batch, 'pageClass' => ViewProductUpdateBatch::class]);
    }

    /**
     * @return array{shop_ids: list<string>}
     */
    private function bothShops(): array
    {
        return ['shop_ids' => [(string) $this->first_shop->id, (string) $this->second_shop->id]];
    }

    /**
     * The queue services use PostgreSQL-only SQL, so the tests check what the tables pass to them.
     *
     * @param  list<ProductUpdateBatch|ProductUpdateItem>  $expected
     */
    private function expectUpdate(string $method, array $expected): void
    {
        $this->mock(ProductUpdateQueueService::class)
            ->shouldReceive($method)
            ->once()
            ->withArgs(function (Collection $records, array $shop_ids, ?int $user_id) use ($expected): bool {
                self::assertEqualsCanonicalizing(collect($expected)->pluck('id')->all(), $records->pluck('id')->all());

                return $shop_ids === [$this->first_shop->id, $this->second_shop->id] && $user_id === auth()->id();
            })
            ->andReturn(['products_total' => count($expected), 'updates_queued' => count($expected)]);
    }

    /**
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

                return array_is_list($ids) && $shops === $shop_ids && $source === 'product_update_items' && $user_id === auth()->id();
            })
            ->andReturn(['products_total' => count($product_ids), 'deletes_queued' => count($product_ids)]);
    }

    private function makeUpdateBatch(ProductUpdateBatchesStatusEnum $status = ProductUpdateBatchesStatusEnum::COMPLETED): ProductUpdateBatch
    {
        return ProductUpdateBatch::query()->create([
            'user_id'     => auth()->id(),
            'source_type' => ProductUpdateBatchesSourceTypeEnum::LOCAL_PRODUCTS->value,
            'source_name' => 'batch-actions-test',
            'status'      => $status->value,
        ]);
    }

    private function makeUpdateItem(
        ProductUpdateBatch $batch,
        ?Product $product,
        ProductUpdateItemsStatusEnum $status = ProductUpdateItemsStatusEnum::SUCCESSED,
    ): ProductUpdateItem {
        return ProductUpdateItem::query()->create([
            'product_update_batch_id' => $batch->id,
            'product_id'              => $product?->id,
            'payload'                 => ['operation' => 'update', 'shop_id' => $this->first_shop->id],
            'status'                  => $status->value,
        ]);
    }

    private function makeDeleteBatch(): ProductDeleteBatch
    {
        return ProductDeleteBatch::query()->create([
            'user_id'     => auth()->id(),
            'source_type' => ProductDeleteBatchesSourceTypeEnum::LOCAL_PRODUCTS->value,
            'source_name' => 'batch-actions-test',
            'status'      => ProductDeleteBatchesStatusEnum::FAILED->value,
        ]);
    }

    private function makeDeleteItem(ProductDeleteBatch $batch, ?Product $product): ProductDeleteItem
    {
        return ProductDeleteItem::query()->create([
            'product_delete_batch_id' => $batch->id,
            'product_id'              => $product?->id,
            'payload'                 => ['operation' => 'delete', 'shop_id' => $this->first_shop->id, 'external_product_id' => 5],
            'status'                  => ProductDeleteItemsStatusEnum::FAILED->value,
        ]);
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
            'source_name' => 'batch-actions-test',
            'status'      => ProductImportBatchesStatusEnum::NEW->value,
        ]);
    }

    /**
     * @param  list<Shop>  $shops
     */
    private function makeProduct(string $model, array $shops = []): Product
    {
        $import_item = ProductImportItem::query()->create([
            'product_import_batch_id' => $this->makeImportBatch()->id,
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

        foreach ($shops as $shop) {
            // A product has one binding per import batch.
            ProductShop::query()->create([
                'product_import_batch_id' => $this->makeImportBatch()->id,
                'product_id'              => $product->id,
                'shop_id'                 => $shop->id,
                'external_product_id'     => 1000 + $product->id,
            ]);
        }

        return $product;
    }
}
