<?php

declare(strict_types=1);

namespace Tests\Feature\Jobs;

use App\Enums\Product\Export\ProductExportItemsStatusEnum;
use App\Enums\Product\Update\ProductUpdateBatchesStatusEnum;
use App\Enums\Product\Update\ProductUpdateItemsStatusEnum;
use App\Jobs\ProcessCatalogProductRestoreItemJob;
use App\Models\Products\Exports\ProductExportItem;
use App\Models\Products\Product;
use App\Models\Products\ProductBackups;
use App\Models\Products\ProductShop;
use App\Models\Products\Updates\ProductUpdateBatch;
use App\Models\Products\Updates\ProductUpdateItem;
use App\Models\Shops\Shop;
use App\Models\Shops\ShopLanguage;
use App\Supports\Services\Products\ProductBackupRestoreService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Client\Request;
use Illuminate\Queue\TimeoutExceededException;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Tests\TestCase;

class ProcessCatalogProductRestoreItemJobTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
        $this->recreateSchema();
    }

    public function test_it_restores_product_via_api_using_valid_external_backup(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'shop.example.test/api/restore' => Http::response(['status' => 'ok'], 200),
        ]);

        $batch = ProductUpdateBatch::query()->create([
            'user_id'         => null,
            'source_type'     => 'Local Products',
            'source_name'     => 'catalog restore',
            'source_path'     => null,
            'status'          => ProductUpdateBatchesStatusEnum::NEW->value,
            'total_items'     => 1,
            'processed_items' => 0,
            'failed_items'    => 0,
            'options'         => [],
        ]);

        $shop = Shop::query()->create([
            'name'                       => 'Test Shop',
            'type'                       => 'custom',
            'base_url'                   => 'http://shop.example.test',
            'api_url'                    => null,
            'api_token'                  => null,
            'part_api_url_login'         => null,
            'part_api_url_export_prods'  => '/api/export',
            'part_api_url_restore_prods' => '/api/restore',
            'is_active'                  => true,
            'options'                    => [
                'product_restore_endpoint' => '/api/restore',
            ],
        ]);

        $product = Product::query()->create([
            'product_import_item_id' => 10,
            'model'                  => 'MODEL-RESTORE-1',
            'sku'                    => 'SKU-RESTORE-1',
            'ean'                    => 'EAN-RESTORE-1',
            'quantity'               => 10,
            'minimum'                => 1,
            'image'                  => null,
            'price'                  => 100,
            'is_active'              => true,
            'date_available'         => null,
            'date_added'             => null,
        ]);

        ProductShop::query()->create([
            'product_import_batch_id' => null,
            'product_id'              => (int) $product->id,
            'shop_id'                 => (int) $shop->id,
            'external_product_id'     => 555,
        ]);

        ShopLanguage::query()->create([
            'shop_id'    => (int) $shop->id,
            'code'       => 'uk',
            'name'       => 'Ukrainian',
            'is_active'  => true,
            'is_default' => true,
        ]);

        $backup = ProductBackups::query()->create([
            'backupable_type'     => Product::class,
            'backupable_id'       => (int) $product->id,
            'backup_source'       => 'external_api',
            'backup_kind'         => 'external_product_snapshot',
            'shop_id'             => (int) $shop->id,
            'external_product_id' => '555',
            'payload'             => [
                'id'   => 555,
                'data' => [
                    'name' => 'Remote product snapshot',
                ],
            ],
            'is_used' => false,
        ]);

        $update_item = ProductUpdateItem::query()->create([
            'product_update_batch_id' => (int) $batch->id,
            'product_id'              => (int) $product->id,
            'payload'                 => [
                'operation'           => 'restore',
                'shop_id'             => (int) $shop->id,
                'external_product_id' => 555,
            ],
            'status'        => ProductUpdateItemsStatusEnum::PROCESSING->value,
            'error_message' => null,
            'processed_at'  => null,
        ]);

        (new ProcessCatalogProductRestoreItemJob((int) $update_item->id))->handle(app(ProductBackupRestoreService::class));

        $update_item->refresh();
        $backup->refresh();

        self::assertSame(ProductUpdateItemsStatusEnum::SUCCESSED->value, (string) $update_item->status);
        self::assertNull($update_item->error_message);
        self::assertTrue((bool) $backup->is_used);
        self::assertIsArray($update_item->payload);
        self::assertIsArray($update_item->payload['request_payload'] ?? null);
        self::assertSame('full', (string) ($update_item->payload['request_payload']['payload_mode'] ?? ''));
        self::assertIsArray($update_item->payload['request_payload']['product'] ?? null);
        self::assertSame('MODEL-RESTORE-1', (string) ($update_item->payload['request_payload']['product']['model'] ?? ''));
        self::assertSame('EAN-RESTORE-1', (string) ($update_item->payload['request_payload']['product']['ean'] ?? ''));
        self::assertArrayNotHasKey('update_directives', $update_item->payload['request_payload']);

        $product_export_item = ProductExportItem::query()->first();
        self::assertInstanceOf(ProductExportItem::class, $product_export_item);
        self::assertSame(ProductExportItemsStatusEnum::EXPORTED->value, (string) $product_export_item->status);
        self::assertSame(ProductUpdateBatch::class, (string) $product_export_item->batchable_type);
        self::assertSame((int) $batch->id, (int) $product_export_item->batchable_id);

        Http::assertSentCount(1);
        Http::assertSent(static function (Request $request): bool {
            if (! str_contains($request->url(), '/api/restore')) {
                return false;
            }

            $data = $request->data();

            return ($data['operation'] ?? null) === 'restore'
                && (int) ($data['external_product_id'] ?? 0) === 555;
        });
    }

    public function test_it_marks_item_as_failed_when_external_backup_is_missing(): void
    {
        Http::preventStrayRequests();
        Http::fake();

        $batch = ProductUpdateBatch::query()->create([
            'user_id'         => null,
            'source_type'     => 'Local Products',
            'source_name'     => 'catalog restore',
            'source_path'     => null,
            'status'          => ProductUpdateBatchesStatusEnum::NEW->value,
            'total_items'     => 1,
            'processed_items' => 0,
            'failed_items'    => 0,
            'options'         => [],
        ]);

        $shop = Shop::query()->create([
            'name'                       => 'Test Shop',
            'type'                       => 'custom',
            'base_url'                   => 'http://shop.example.test',
            'api_url'                    => null,
            'api_token'                  => null,
            'part_api_url_login'         => null,
            'part_api_url_export_prods'  => '/api/export',
            'part_api_url_restore_prods' => '/api/restore',
            'is_active'                  => true,
            'options'                    => [
                'product_restore_endpoint' => '/api/restore',
            ],
        ]);

        $product = Product::query()->create([
            'product_import_item_id' => 20,
            'model'                  => 'MODEL-RESTORE-2',
            'sku'                    => 'SKU-RESTORE-2',
            'ean'                    => 'EAN-RESTORE-2',
            'quantity'               => 7,
            'minimum'                => 1,
            'image'                  => null,
            'price'                  => 120,
            'is_active'              => true,
            'date_available'         => null,
            'date_added'             => null,
        ]);

        ProductShop::query()->create([
            'product_import_batch_id' => null,
            'product_id'              => (int) $product->id,
            'shop_id'                 => (int) $shop->id,
            'external_product_id'     => 777,
        ]);

        $update_item = ProductUpdateItem::query()->create([
            'product_update_batch_id' => (int) $batch->id,
            'product_id'              => (int) $product->id,
            'payload'                 => [
                'operation'           => 'restore',
                'shop_id'             => (int) $shop->id,
                'external_product_id' => 777,
            ],
            'status'        => ProductUpdateItemsStatusEnum::PROCESSING->value,
            'error_message' => null,
            'processed_at'  => null,
        ]);

        (new ProcessCatalogProductRestoreItemJob((int) $update_item->id))->handle(app(ProductBackupRestoreService::class));

        $update_item->refresh();

        self::assertSame(ProductUpdateItemsStatusEnum::FAILED->value, (string) $update_item->status);
        self::assertStringContainsString('Valid unused external backup', (string) $update_item->error_message);

        Http::assertNothingSent();
    }

    public function test_it_returns_the_shop_snapshot_unchanged(): void
    {
        Http::preventStrayRequests();
        Http::fake(['shop.example.test/api/restore' => Http::response(['product_id' => 555], 200)]);

        $snapshot                       = '{"tables":{"ku_product":[{"product_id":555,"image":null,"name":"Лялька &amp; Ко"}],"ku_review":[]},"variant_product_ids":[]}';
        [$update_item, $backup, $batch] = $this->createSnapshotRestore($snapshot);

        (new ProcessCatalogProductRestoreItemJob((int) $update_item->id))->handle(app(ProductBackupRestoreService::class));

        Http::assertSentCount(1);
        Http::assertSent(static function (Request $request) use ($snapshot): bool {
            parse_str($request->body(), $form);

            return $form === [
                'operation'           => 'restore',
                'external_product_id' => '555',
                'snapshot_version'    => '1',
                'snapshot'            => $snapshot,
                'snapshot_sha256'     => hash('sha256', $snapshot),
            ];
        });

        $update_item->refresh();
        self::assertSame(ProductUpdateItemsStatusEnum::SUCCESSED->value, (string) $update_item->status);
        $payload = $update_item->payload;
        self::assertIsArray($payload);
        self::assertIsArray($payload['request_payload'] ?? null);
        self::assertArrayNotHasKey('snapshot', $payload['request_payload']);
        self::assertSame((int) $backup->id, $payload['backup_id'] ?? null);
        self::assertTrue((bool) $backup->refresh()->is_used);
        self::assertSame(ProductUpdateBatchesStatusEnum::COMPLETED->value, (string) $batch->refresh()->status);
    }

    public function test_it_keeps_the_backup_when_the_shop_reports_a_conflict(): void
    {
        Http::preventStrayRequests();
        Http::fake(['shop.example.test/api/restore' => Http::response(['error' => 'The model "M-1" already belongs to product 777.'], 409)]);

        [$update_item, $backup, $batch] = $this->createSnapshotRestore('{"tables":{}}');

        (new ProcessCatalogProductRestoreItemJob((int) $update_item->id))->handle(app(ProductBackupRestoreService::class));

        $update_item->refresh();
        self::assertSame(ProductUpdateItemsStatusEnum::FAILED->value, (string) $update_item->status);
        self::assertStringContainsString('already belongs to product 777', (string) $update_item->error_message);
        self::assertFalse((bool) $backup->refresh()->is_used);
        $this->assertErrorFile($batch->refresh(), $update_item);
    }

    public function test_the_last_item_finishes_a_batch_with_an_earlier_failure_as_partly_failed(): void
    {
        Http::fake(['shop.example.test/api/restore' => Http::response(['product_id' => 555])]);

        [$update_item, , $batch] = $this->createSnapshotRestore('{"tables":{}}');
        ProductUpdateItem::query()->create([
            'product_update_batch_id' => (int) $batch->id,
            'payload'                 => ['operation' => 'restore'],
            'status'                  => ProductUpdateItemsStatusEnum::FAILED->value,
        ]);

        (new ProcessCatalogProductRestoreItemJob((int) $update_item->id))->handle(app(ProductBackupRestoreService::class));

        $batch->refresh();
        self::assertSame(ProductUpdateBatchesStatusEnum::PARTIAL_FAILED->value, $batch->status);
        self::assertSame([2, 2, 1], [(int) $batch->total_items, (int) $batch->processed_items, (int) $batch->failed_items]);
        self::assertNotNull($batch->finished_at);
    }

    public function test_an_item_stopped_by_the_timeout_fails_with_an_unknown_result(): void
    {
        [$update_item, $backup, $batch] = $this->createSnapshotRestore('{"tables":{}}');
        $export_item                    = $this->createPairedExportItem($update_item);

        (new ProcessCatalogProductRestoreItemJob((int) $update_item->id))->failed(new TimeoutExceededException('The job has timed out.'));

        $this->assertStoppedRestore($update_item, $export_item, $backup, $batch);
    }

    public function test_an_abandoned_item_fails_without_a_second_request(): void
    {
        Http::fake();
        [$update_item, $backup, $batch] = $this->createSnapshotRestore('{"tables":{}}');
        $export_item                    = $this->createPairedExportItem($update_item);
        $this->queueAbandonedJob($update_item);

        $this->runWorker();

        Http::assertNothingSent();
        self::assertSame(0, DB::table('jobs')->count());
        $this->assertStoppedRestore($update_item, $export_item, $backup, $batch);
    }

    public function test_an_abandoned_item_keeps_its_saved_result_and_finishes_the_batch(): void
    {
        Http::fake();
        [$update_item, , $batch] = $this->createSnapshotRestore('{"tables":{}}');
        $export_item             = $this->createPairedExportItem($update_item);
        $update_item->update(['status' => ProductUpdateItemsStatusEnum::SUCCESSED->value]);
        $export_item->update(['status' => ProductExportItemsStatusEnum::EXPORTED->value]);
        $this->queueAbandonedJob($update_item);

        $this->runWorker();

        Http::assertNothingSent();
        self::assertSame(ProductUpdateItemsStatusEnum::SUCCESSED->value, $update_item->refresh()->status);
        self::assertNull($update_item->error_message);
        self::assertSame(ProductExportItemsStatusEnum::EXPORTED->value, $export_item->refresh()->status);
        self::assertSame(ProductUpdateBatchesStatusEnum::COMPLETED->value, $batch->refresh()->status);
        self::assertNotNull($batch->finished_at);
    }

    public function test_a_result_that_cannot_be_saved_leaves_no_half_saved_success(): void
    {
        Http::fake(['shop.example.test/api/restore' => Http::response(['product_id' => 555])]);
        ProductExportItem::updating(static function (ProductExportItem $item): void {
            if ($item->status === ProductExportItemsStatusEnum::EXPORTED->value) {
                throw new RuntimeException('Paired row is not saved');
            }
        });
        [$update_item, $backup, $batch] = $this->createSnapshotRestore('{"tables":{}}');

        (new ProcessCatalogProductRestoreItemJob((int) $update_item->id))->handle(app(ProductBackupRestoreService::class));

        $update_item->refresh();
        self::assertSame(ProductUpdateItemsStatusEnum::FAILED->value, $update_item->status);
        self::assertSame('Paired row is not saved', $update_item->error_message);
        self::assertNotNull($update_item->processed_at);
        self::assertIsArray($update_item->payload);
        self::assertArrayNotHasKey('response_status', $update_item->payload);
        self::assertFalse((bool) $backup->refresh()->is_used);
        $export_item = ProductExportItem::query()->sole();
        self::assertSame(ProductExportItemsStatusEnum::FAILED->value, $export_item->status);
        self::assertNotNull($export_item->processed_at);
        self::assertIsArray($export_item->payload);
        self::assertArrayNotHasKey('response_status', $export_item->payload);
        self::assertSame(ProductUpdateBatchesStatusEnum::FAILED->value, $batch->refresh()->status);
    }

    private function assertStoppedRestore(
        ProductUpdateItem $update_item,
        ProductExportItem $export_item,
        ProductBackups $backup,
        ProductUpdateBatch $batch,
    ): void {
        self::assertSame(ProductUpdateItemsStatusEnum::FAILED->value, $update_item->refresh()->status);
        self::assertStringContainsString('result in the shop is unknown', (string) $update_item->error_message);
        self::assertNotNull($update_item->processed_at);
        self::assertSame(ProductExportItemsStatusEnum::FAILED->value, $export_item->refresh()->status);
        self::assertSame($update_item->error_message, $export_item->error_message);
        self::assertNotNull($export_item->processed_at);
        self::assertFalse((bool) $backup->refresh()->is_used);
        self::assertSame(ProductUpdateBatchesStatusEnum::FAILED->value, $batch->refresh()->status);
        self::assertNotNull($batch->finished_at);
        $this->assertErrorFile($batch, $update_item);
    }

    private function assertErrorFile(ProductUpdateBatch $batch, ProductUpdateItem $failed_item): void
    {
        self::assertSame($failed_item->error_message, $batch->getOption('last_error'));
        $path = $batch->getErrorLogPath();
        self::assertNotNull($path);
        $content = (string) Storage::disk('local')->get($path);
        self::assertStringContainsString('failed_rows: 1' . PHP_EOL, $content);
        self::assertStringContainsString("item_id={$failed_item->id} product_id={$failed_item->product_id} ", $content);
        self::assertStringContainsString('message=' . $failed_item->error_message, $content);
    }

    /**
     * The row that handle() creates before it sends the request.
     */
    private function createPairedExportItem(ProductUpdateItem $update_item): ProductExportItem
    {
        return ProductExportItem::query()->create([
            'batchable_type' => ProductUpdateBatch::class,
            'batchable_id'   => $update_item->product_update_batch_id,
            'product_id'     => $update_item->product_id,
            'payload'        => $update_item->payload,
            'status'         => ProductExportItemsStatusEnum::PROCESSING->value,
        ]);
    }

    /**
     * A killed worker leaves its job reserved, with the attempt counted.
     */
    private function queueAbandonedJob(ProductUpdateItem $update_item): void
    {
        config(['queue.default' => 'database', 'queue.failed.driver' => 'null']);
        ProcessCatalogProductRestoreItemJob::dispatch((int) $update_item->id);
        DB::table('jobs')->update(['attempts' => 1, 'reserved_at' => now()->subHour()->getTimestamp()]);
    }

    private function runWorker(): void
    {
        Artisan::call('queue:work', ['--stop-when-empty' => true, '--tries' => 1, '--memory' => 1024]);
    }

    /**
     * @return array{ProductUpdateItem, ProductBackups, ProductUpdateBatch}
     */
    private function createSnapshotRestore(string $snapshot): array
    {
        $batch = ProductUpdateBatch::query()->create([
            'source_type' => 'Local Products',
            'source_name' => 'catalog restore',
            'status'      => ProductUpdateBatchesStatusEnum::NEW->value,
            'total_items' => 1,
            'options'     => [],
        ]);
        $shop = Shop::query()->create([
            'name'      => 'Test Shop',
            'type'      => 'custom',
            'base_url'  => 'http://shop.example.test',
            'is_active' => true,
            'options'   => ['product_restore_endpoint' => '/api/restore'],
        ]);
        $product = Product::query()->create([
            'product_import_item_id' => 30,
            'model'                  => 'M-1',
            'sku'                    => 'S-1',
            'ean'                    => 'E-1',
            'quantity'               => 1,
            'minimum'                => 1,
            'price'                  => 100,
            'is_active'              => true,
        ]);
        ProductShop::query()->create([
            'product_id'          => (int) $product->id,
            'shop_id'             => (int) $shop->id,
            'external_product_id' => 555,
        ]);
        // The same form as the update and delete jobs store.
        $backup = ProductBackups::createUsingBackupForProduct((int) $product->id, [
            'shop_id'             => (int) $shop->id,
            'external_product_id' => 555,
            'backup_product_id'   => 555,
            'backup_payload'      => [
                'product_id'          => 555,
                'external_product_id' => 555,
                'snapshot_version'    => 1,
                'snapshot'            => $snapshot,
                'snapshot_sha256'     => hash('sha256', $snapshot),
            ],
            'received_at' => now()->toDateTimeString(),
        ], (int) $shop->id, '555');
        $update_item = ProductUpdateItem::query()->create([
            'product_update_batch_id' => (int) $batch->id,
            'product_id'              => (int) $product->id,
            'payload'                 => ['operation' => 'restore', 'shop_id' => (int) $shop->id, 'external_product_id' => 555],
            'status'                  => ProductUpdateItemsStatusEnum::PROCESSING->value,
        ]);

        return [$update_item, $backup, $batch];
    }

    private function recreateSchema(): void
    {
        Schema::dropIfExists('jobs');
        Schema::dropIfExists('product_backups');
        Schema::dropIfExists('product_export_items');
        Schema::dropIfExists('product_update_items');
        Schema::dropIfExists('product_update_batches');
        Schema::dropIfExists('product_discounts');
        Schema::dropIfExists('product_specials');
        Schema::dropIfExists('seo_urls');
        Schema::dropIfExists('product_to_manufacturer_brand');
        Schema::dropIfExists('brand_shop');
        Schema::dropIfExists('manufacturer_shop');
        Schema::dropIfExists('attribute_shop');
        Schema::dropIfExists('category_shop');
        Schema::dropIfExists('brand_descriptions');
        Schema::dropIfExists('manufacturer_descriptions');
        Schema::dropIfExists('attribute_descriptions');
        Schema::dropIfExists('category_descriptions');
        Schema::dropIfExists('brands');
        Schema::dropIfExists('manufacturers');
        Schema::dropIfExists('product_to_attributes');
        Schema::dropIfExists('attributes');
        Schema::dropIfExists('category_product');
        Schema::dropIfExists('categories');
        Schema::dropIfExists('product_images');
        Schema::dropIfExists('product_descriptions');
        Schema::dropIfExists('shop_languages');
        Schema::dropIfExists('product_shop');
        Schema::dropIfExists('products');
        Schema::dropIfExists('shops');

        Schema::create('jobs', static function (Blueprint $table): void {
            $table->id();
            $table->string('queue')->index();
            $table->longText('payload');
            $table->unsignedTinyInteger('attempts');
            $table->unsignedInteger('reserved_at')->nullable();
            $table->unsignedInteger('available_at');
            $table->unsignedInteger('created_at');
        });

        Schema::create('shops', static function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('type', 50);
            $table->string('base_url');
            $table->string('api_url')->nullable();
            $table->string('api_token', 500)->nullable();
            $table->string('part_api_url_login')->nullable();
            $table->string('part_api_url_export_prods')->nullable();
            $table->string('part_api_url_restore_prods')->nullable();
            $table->boolean('is_active')->default(true);
            $table->json('options')->nullable();
            $table->timestamps();
        });

        Schema::create('products', static function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('product_import_item_id')->nullable();
            $table->string('family_ulid', 26)->nullable();
            $table->string('marked_to_shop')->nullable();
            $table->string('model')->nullable();
            $table->string('sku')->nullable();
            $table->string('ean')->nullable();
            $table->integer('quantity')->default(0);
            $table->integer('minimum')->default(1);
            $table->string('image')->nullable();
            $table->decimal('price', 15, 4)->default(0);
            $table->boolean('is_active')->default(false);
            $table->timestamp('date_available')->nullable();
            $table->timestamp('date_added')->nullable();
            $table->timestamps();
        });

        Schema::create('product_shop', static function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('product_import_batch_id')->nullable();
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('shop_id');
            $table->unsignedInteger('external_product_id')->nullable();
            $table->timestamps();
        });

        Schema::create('shop_languages', static function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('shop_id');
            $table->string('code', 20);
            $table->string('name');
            $table->boolean('is_active')->default(true);
            $table->boolean('is_default')->default(false);
            $table->timestamps();
        });

        Schema::create('product_descriptions', static function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('shop_language_id');
            $table->string('name')->nullable();
            $table->text('description')->nullable();
            $table->string('meta_title')->nullable();
            $table->string('meta_description')->nullable();
            $table->string('meta_keywords')->nullable();
            $table->timestamps();
        });

        Schema::create('product_images', static function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('product_id');
            $table->string('image')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('categories', static function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('parent_id')->default(0);
            $table->unsignedBigInteger('shop_id')->nullable();
            $table->string('family_ulid', 26)->nullable();
            $table->timestamps();
        });

        Schema::create('category_product', static function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('category_id');
            $table->timestamps();
        });

        Schema::create('category_descriptions', static function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('category_id');
            $table->unsignedBigInteger('shop_language_id');
            $table->string('name')->nullable();
            $table->text('description')->nullable();
            $table->string('h1_title')->nullable();
            $table->string('meta_title')->nullable();
            $table->string('meta_description')->nullable();
            $table->string('meta_keywords')->nullable();
            $table->timestamps();
        });

        Schema::create('attributes', static function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('shop_id')->nullable();
            $table->string('family_ulid', 26)->nullable();
            $table->timestamps();
        });

        Schema::create('product_to_attributes', static function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('attribute_id');
            $table->unsignedBigInteger('shop_language_id')->nullable();
            $table->text('text')->nullable();
            $table->timestamps();
        });

        Schema::create('attribute_descriptions', static function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('attribute_id');
            $table->unsignedBigInteger('shop_language_id');
            $table->string('name')->nullable();
            $table->timestamps();
        });

        Schema::create('manufacturers', static function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('shop_id')->nullable();
            $table->string('family_ulid', 26)->nullable();
            $table->string('manufacturer_name')->nullable();
            $table->timestamps();
        });

        Schema::create('brands', static function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('shop_id')->nullable();
            $table->string('family_ulid', 26)->nullable();
            $table->string('brand_name')->nullable();
            $table->timestamps();
        });

        Schema::create('manufacturer_descriptions', static function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('manufacturer_id');
            $table->unsignedBigInteger('shop_language_id');
            $table->string('name')->nullable();
            $table->timestamps();
        });

        Schema::create('brand_descriptions', static function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('brand_id');
            $table->unsignedBigInteger('shop_language_id');
            $table->string('name')->nullable();
            $table->timestamps();
        });

        Schema::create('category_shop', static function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('category_id');
            $table->unsignedBigInteger('shop_id');
            $table->unsignedBigInteger('external_category_id')->nullable();
            $table->timestamps();
        });

        Schema::create('attribute_shop', static function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('attribute_id');
            $table->unsignedBigInteger('shop_id');
            $table->unsignedBigInteger('external_attribute_id')->nullable();
            $table->timestamps();
        });

        Schema::create('manufacturer_shop', static function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('manufacturer_id');
            $table->unsignedBigInteger('shop_id');
            $table->unsignedBigInteger('external_manufacturer_id')->nullable();
            $table->timestamps();
        });

        Schema::create('brand_shop', static function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('brand_id');
            $table->unsignedBigInteger('shop_id');
            $table->unsignedBigInteger('external_brand_id')->nullable();
            $table->timestamps();
        });

        Schema::create('product_to_manufacturer_brand', static function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('manufacturer_id')->nullable();
            $table->unsignedBigInteger('brand_id')->nullable();
            $table->timestamps();
        });

        Schema::create('seo_urls', static function (Blueprint $table): void {
            $table->id();
            $table->string('seoable_type');
            $table->unsignedBigInteger('seoable_id');
            $table->unsignedBigInteger('shop_language_id')->nullable();
            $table->string('query_value')->nullable();
            $table->string('keyword')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('product_specials', static function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('user_group_id')->nullable();
            $table->decimal('price', 15, 4)->default(0);
            $table->integer('priority')->default(0);
            $table->timestamp('date_start')->nullable();
            $table->timestamp('date_end')->nullable();
            $table->timestamps();
        });

        Schema::create('product_discounts', static function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('user_group_id')->nullable();
            $table->unsignedBigInteger('quantity')->default(0);
            $table->decimal('price', 15, 4)->default(0);
            $table->integer('priority')->default(0);
            $table->timestamp('date_start')->nullable();
            $table->timestamp('date_end')->nullable();
            $table->timestamps();
        });

        Schema::create('product_update_batches', static function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('source_type', 100)->default('excel_file');
            $table->string('source_name', 2000)->nullable();
            $table->string('source_path')->nullable();
            $table->string('status', 100)->default('new');
            $table->unsignedInteger('total_items')->default(0);
            $table->unsignedInteger('processed_items')->default(0);
            $table->unsignedInteger('failed_items')->default(0);
            $table->json('options')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->timestamps();
        });

        Schema::create('product_update_items', static function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('product_update_batch_id');
            $table->unsignedBigInteger('product_id')->nullable();
            $table->json('payload')->nullable();
            $table->string('status', 100)->nullable()->default('new');
            $table->text('error_message')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('product_export_items', static function (Blueprint $table): void {
            $table->id();
            $table->string('batchable_type');
            $table->unsignedBigInteger('batchable_id');
            $table->unsignedBigInteger('product_id')->nullable();
            $table->json('payload')->nullable();
            $table->string('status', 100)->nullable();
            $table->text('error_message')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('product_backups', static function (Blueprint $table): void {
            $table->id();
            $table->string('backupable_type')->nullable();
            $table->unsignedBigInteger('backupable_id')->nullable();
            $table->string('backup_source', 100)->nullable();
            $table->string('backup_kind', 150)->nullable();
            $table->unsignedBigInteger('shop_id')->nullable();
            $table->string('external_product_id')->nullable();
            $table->json('payload')->nullable();
            $table->boolean('is_used')->default(false);
            $table->timestamps();
        });
    }
}
