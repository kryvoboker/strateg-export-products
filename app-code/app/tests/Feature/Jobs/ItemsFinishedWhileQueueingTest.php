<?php

declare(strict_types=1);

namespace Tests\Feature\Jobs;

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
use Closure;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Concerns\RunsApplicationMigrations;
use Tests\TestCase;

/**
 * The sync queue runs a job inside its dispatch, so every item ends before the queue service goes on. The shop has no
 * API path for updates and deletes: each item fails without a request.
 */
class ItemsFinishedWhileQueueingTest extends TestCase
{
    use RunsApplicationMigrations;

    private User $user;

    private Shop $shop;

    private Product $product;

    private ProductImportItem $import_item;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
        Http::fake();
        $this->runApplicationMigrations();

        $this->shop = Shop::query()->create([
            'name'      => 'Queue Test Shop',
            'type'      => 'custom',
            'base_url'  => 'https://queue-test.local',
            'api_url'   => 'https://queue-test.local',
            'is_active' => true,
            'options'   => [],
        ]);
        $this->user        = User::query()->create(['name' => 'Queue Tester', 'email' => 'queue-tester@example.test', 'password' => 'password', 'is_active' => true]);
        $import_batch      = ProductImportBatch::query()->create(['user_id' => $this->user->id, 'source_type' => 'admin_panel', 'source_name' => 'queue-test', 'status' => 'new']);
        $this->import_item = ProductImportItem::query()->create(['product_import_batch_id' => $import_batch->id, 'payload' => [], 'status' => 'successed']);
        $this->product     = $this->createProduct('QUEUE-1');
    }

    /**
     * @param  Closure(ProductUpdateQueueService, ProductUpdateItem, int): mixed  $queue
     */
    #[DataProvider('updateActions')]
    public function test_an_update_batch_ends_with_an_error_file(string $operation, string $item_status, Closure $queue): void
    {
        $batch = ProductUpdateBatch::query()->create(['user_id' => $this->user->id, 'source_type' => 'excel_file', 'source_name' => 'update.xlsx', 'status' => 'completed']);
        $item  = ProductUpdateItem::query()->create([
            'product_update_batch_id' => $batch->id,
            'product_id'              => $this->product->id,
            'payload'                 => ['operation' => $operation, 'shop_id' => $this->shop->id],
            'status'                  => $item_status,
        ]);

        $queue(app(ProductUpdateQueueService::class), $item, (int) $this->shop->id);

        $this->assertFailedWithFile($batch->refresh(), 1);
        self::assertSame('finished', $batch->getOption('update_state'));
        self::assertNotNull($batch->getOption('update_started_at'));
        Http::assertNothingSent();
    }

    /**
     * @return iterable<string, array{string, string, Closure(ProductUpdateQueueService, ProductUpdateItem, int): mixed}>
     */
    public static function updateActions(): iterable
    {
        yield 'send batches' => ['prepare_update', 'successed', static fn (ProductUpdateQueueService $service, ProductUpdateItem $item, int $shop_id): array => $service->queueForUpdateBatches(ProductUpdateBatch::query()->get(), [$shop_id])];
        yield 'send items' => ['prepare_update', 'successed', static fn (ProductUpdateQueueService $service, ProductUpdateItem $item, int $shop_id): array => $service->queueForUpdateItems(new Collection([$item]), [$shop_id])];
        yield 'send one item' => ['prepare_update', 'successed', static fn (ProductUpdateQueueService $service, ProductUpdateItem $item, int $shop_id): array => $service->queueForSingleUpdateItem($item, [$shop_id])];
        yield 'send one product' => ['prepare_update', 'successed', static fn (ProductUpdateQueueService $service, ProductUpdateItem $item, int $shop_id): array => $service->queueSingleCatalogProductUpdate((int) $item->product_update_batch_id, (int) $item->product_id, $shop_id)];
        yield 'retry batches' => ['update', 'failed', static fn (ProductUpdateQueueService $service): array => $service->retryFailedForUpdateBatches(ProductUpdateBatch::query()->get())];
        yield 'retry items' => ['update', 'failed', static fn (ProductUpdateQueueService $service, ProductUpdateItem $item): array => $service->retryFailedForUpdateItems(new Collection([$item]))];
        yield 'retry one item' => ['update', 'failed', static fn (ProductUpdateQueueService $service, ProductUpdateItem $item): array => $service->retryFailedForSingleUpdateItem($item)];
    }

    public function test_a_catalog_update_lists_every_item_that_failed_while_others_were_queued(): void
    {
        app(ProductUpdateQueueService::class)->queueForCatalogProducts([$this->product, $this->createProduct('QUEUE-2')], [(int) $this->shop->id], (int) $this->user->id);

        $batch = ProductUpdateBatch::query()->sole();
        $this->assertFailedWithFile($batch, 2);
        self::assertSame('catalog_products', $batch->getOption('triggered_from'));
    }

    public function test_an_update_of_one_product_has_an_error_file(): void
    {
        app(ProductUpdateQueueService::class)->queueForEditProductApi($this->product, [(int) $this->shop->id], [], (int) $this->user->id);

        $this->assertFailedWithFile(ProductUpdateBatch::query()->sole(), 1);
    }

    public function test_a_retry_leaves_a_selected_batch_without_failed_items_unchanged(): void
    {
        $failed = ProductUpdateBatch::query()->create(['user_id' => $this->user->id, 'source_type' => 'excel_file', 'source_name' => 'failed.xlsx', 'status' => 'failed']);
        $ended  = ProductUpdateBatch::query()->create(['user_id' => $this->user->id, 'source_type' => 'excel_file', 'source_name' => 'ended.xlsx', 'status' => 'completed', 'finished_at' => '2026-01-02 03:04:05']);
        foreach ([[$failed, 'failed'], [$ended, 'successed']] as [$batch, $status]) {
            ProductUpdateItem::query()->create([
                'product_update_batch_id' => $batch->id,
                'product_id'              => $this->product->id,
                'payload'                 => ['operation' => 'update', 'shop_id' => $this->shop->id],
                'status'                  => $status,
            ]);
        }

        app(ProductUpdateQueueService::class)->retryFailedForUpdateBatches(ProductUpdateBatch::query()->get());

        $this->assertFailedWithFile($failed->refresh(), 1);
        self::assertSame('completed', $ended->refresh()->status);
        self::assertSame('2026-01-02 03:04:05', $ended->finished_at?->toDateTimeString());
    }

    /**
     * @param  Closure(ProductDeleteQueueService, ProductDeleteItem): mixed  $queue
     */
    #[DataProvider('deleteActions')]
    public function test_a_delete_batch_ends_with_an_error_file(string $item_status, Closure $queue): void
    {
        $batch = ProductDeleteBatch::query()->create(['user_id' => $this->user->id, 'source_type' => 'excel_file', 'source_name' => 'delete.xlsx', 'status' => 'completed']);
        $item  = ProductDeleteItem::query()->create([
            'product_delete_batch_id' => $batch->id,
            'product_id'              => $this->product->id,
            'payload'                 => ['operation' => 'prepare_delete', 'resolved_shop_id' => $this->shop->id, 'resolved_external_product_id' => 333],
            'status'                  => $item_status,
        ]);

        $queue(app(ProductDeleteQueueService::class), $item);

        $this->assertFailedWithFile($batch->refresh(), 1);
        self::assertSame('finished', $batch->getOption('delete_state'));
        Http::assertNothingSent();
    }

    /**
     * @return iterable<string, array{string, Closure(ProductDeleteQueueService, ProductDeleteItem): mixed}>
     */
    public static function deleteActions(): iterable
    {
        yield 'send batches' => ['new', static fn (ProductDeleteQueueService $service): array => $service->queueForDeleteBatches(ProductDeleteBatch::query()->get())];
        yield 'send items' => ['new', static fn (ProductDeleteQueueService $service, ProductDeleteItem $item): array => $service->queueForDeleteItems(new Collection([$item]))];
        yield 'send one item' => ['new', static fn (ProductDeleteQueueService $service, ProductDeleteItem $item): array => $service->queueDeleteItem($item)];
        yield 'retry batches' => ['failed', static fn (ProductDeleteQueueService $service): array => $service->retryFailedForDeleteBatches(ProductDeleteBatch::query()->get())];
        yield 'retry items' => ['failed', static fn (ProductDeleteQueueService $service, ProductDeleteItem $item): array => $service->retryFailedForDeleteItems(new Collection([$item]))];
    }

    private function assertFailedWithFile(ProductUpdateBatch|ProductDeleteBatch $batch, int $failed_items): void
    {
        self::assertSame('failed', $batch->status);
        self::assertSame([$failed_items, $failed_items], [(int) $batch->total_items, (int) $batch->failed_items]);
        self::assertNotNull($batch->finished_at);
        self::assertNotNull($batch->getOption('last_error'));
        $path = $batch->getErrorLogPath();
        self::assertNotNull($path);
        self::assertSame([$path], Storage::disk('local')->allFiles('logs'));
        self::assertStringContainsString("failed_rows: {$failed_items}" . PHP_EOL, (string) Storage::disk('local')->get($path));
    }

    private function createProduct(string $model): Product
    {
        $product = Product::query()->create([
            'product_import_item_id' => $this->import_item->id,
            'family_ulid'            => (string) Str::ulid(),
            'model'                  => $model,
            'quantity'               => 1,
            'minimum'                => 1,
            'price'                  => 10,
            'is_active'              => true,
        ]);
        ProductShop::query()->create(['product_import_batch_id' => $this->import_item->product_import_batch_id, 'product_id' => $product->id, 'shop_id' => $this->shop->id, 'external_product_id' => 333]);

        return $product;
    }
}
