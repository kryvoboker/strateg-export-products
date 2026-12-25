<?php

declare(strict_types=1);

namespace Tests\Feature\Jobs;

use App\Enums\Product\Update\ProductUpdateBatchesStatusEnum;
use App\Enums\Product\Update\ProductUpdateItemsStatusEnum;
use App\Jobs\ProcessCatalogProductRestoreBatchJob;
use App\Jobs\ProcessCatalogProductRestoreItemJob;
use App\Models\Products\Product;
use App\Models\Products\ProductBackups;
use App\Models\Products\ProductShop;
use App\Models\Products\Updates\ProductUpdateBatch;
use App\Models\Products\Updates\ProductUpdateItem;
use App\Models\Shops\Shop;
use App\Supports\Services\Products\ProductBackupRestoreService;
use Illuminate\Database\QueryException;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Queue\Events\JobQueueing;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use PDOException;
use Tests\TestCase;

class ProcessCatalogProductRestoreBatchJobTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->recreateSchema();
    }

    public function test_it_queues_only_products_with_valid_external_backups_and_creates_failed_items_for_others(): void
    {
        Queue::fake();

        $batch = ProductUpdateBatch::query()->create([
            'user_id'         => null,
            'source_type'     => 'Local Products',
            'source_name'     => 'catalog restore',
            'source_path'     => null,
            'status'          => ProductUpdateBatchesStatusEnum::NEW->value,
            'total_items'     => 0,
            'processed_items' => 0,
            'failed_items'    => 0,
            'options'         => [],
        ]);

        $shop = Shop::query()->create([
            'name'                       => 'Restore Shop',
            'type'                       => 'custom',
            'base_url'                   => 'http://shop.example.test',
            'api_url'                    => null,
            'api_token'                  => null,
            'part_api_url_login'         => null,
            'part_api_url_export_prods'  => '/api/export',
            'part_api_url_restore_prods' => '/api/restore',
            'is_active'                  => true,
            'options'                    => [],
        ]);

        $product_valid = Product::query()->create([
            'product_import_item_id' => 1,
            'model'                  => 'MODEL-VALID',
            'sku'                    => 'SKU-VALID',
            'ean'                    => 'EAN-VALID',
            'quantity'               => 1,
            'minimum'                => 1,
            'image'                  => null,
            'price'                  => 10,
            'is_active'              => true,
            'date_available'         => null,
            'date_added'             => null,
        ]);

        $product_missing_backup = Product::query()->create([
            'product_import_item_id' => 2,
            'model'                  => 'MODEL-MISSING',
            'sku'                    => 'SKU-MISSING',
            'ean'                    => 'EAN-MISSING',
            'quantity'               => 1,
            'minimum'                => 1,
            'image'                  => null,
            'price'                  => 10,
            'is_active'              => true,
            'date_available'         => null,
            'date_added'             => null,
        ]);

        $product_invalid_backup = Product::query()->create([
            'product_import_item_id' => 3,
            'model'                  => 'MODEL-INVALID',
            'sku'                    => 'SKU-INVALID',
            'ean'                    => 'EAN-INVALID',
            'quantity'               => 1,
            'minimum'                => 1,
            'image'                  => null,
            'price'                  => 10,
            'is_active'              => true,
            'date_available'         => null,
            'date_added'             => null,
        ]);

        ProductShop::query()->create([
            'product_import_batch_id' => null,
            'product_id'              => (int) $product_valid->id,
            'shop_id'                 => (int) $shop->id,
            'external_product_id'     => 111,
        ]);

        ProductShop::query()->create([
            'product_import_batch_id' => null,
            'product_id'              => (int) $product_missing_backup->id,
            'shop_id'                 => (int) $shop->id,
            'external_product_id'     => 222,
        ]);

        ProductShop::query()->create([
            'product_import_batch_id' => null,
            'product_id'              => (int) $product_invalid_backup->id,
            'shop_id'                 => (int) $shop->id,
            'external_product_id'     => 333,
        ]);

        ProductBackups::query()->create([
            'backupable_type'     => Product::class,
            'backupable_id'       => (int) $product_valid->id,
            'backup_source'       => 'external_api',
            'backup_kind'         => 'external_product_snapshot',
            'shop_id'             => (int) $shop->id,
            'external_product_id' => '111',
            'payload'             => [
                'id'       => 111,
                'snapshot' => ['name' => 'valid backup'],
            ],
            'is_used' => false,
        ]);

        ProductBackups::query()->create([
            'backupable_type'     => Product::class,
            'backupable_id'       => (int) $product_invalid_backup->id,
            'backup_source'       => 'external_api',
            'backup_kind'         => 'external_product_snapshot',
            'shop_id'             => (int) $shop->id,
            'external_product_id' => '333',
            'payload'             => [],
            'is_used'             => false,
        ]);

        $job = new ProcessCatalogProductRestoreBatchJob(
            (int) $batch->id,
            [(int) $product_valid->id, (int) $product_missing_backup->id, (int) $product_invalid_backup->id],
            [(int) $shop->id],
            1
        );

        $job->handle(app(ProductBackupRestoreService::class));

        Queue::assertPushed(ProcessCatalogProductRestoreItemJob::class, 1);

        $queued_item = ProductUpdateItem::query()
            ->where('product_update_batch_id', (int) $batch->id)
            ->where('product_id', (int) $product_valid->id)
            ->first();

        self::assertInstanceOf(ProductUpdateItem::class, $queued_item);
        self::assertSame(ProductUpdateItemsStatusEnum::PROCESSING->value, (string) $queued_item->status);

        $missing_backup_item = ProductUpdateItem::query()
            ->where('product_update_batch_id', (int) $batch->id)
            ->where('product_id', (int) $product_missing_backup->id)
            ->first();

        self::assertInstanceOf(ProductUpdateItem::class, $missing_backup_item);
        self::assertSame(ProductUpdateItemsStatusEnum::FAILED->value, (string) $missing_backup_item->status);
        self::assertStringContainsString('backup is missing', Str::lower((string) $missing_backup_item->error_message));

        $invalid_backup_item = ProductUpdateItem::query()
            ->where('product_update_batch_id', (int) $batch->id)
            ->where('product_id', (int) $product_invalid_backup->id)
            ->first();

        self::assertInstanceOf(ProductUpdateItem::class, $invalid_backup_item);
        self::assertSame(ProductUpdateItemsStatusEnum::FAILED->value, (string) $invalid_backup_item->status);
        self::assertStringContainsString('payload is invalid', Str::lower((string) $invalid_backup_item->error_message));

        $this->assertBatchResult($batch, ProductUpdateBatchesStatusEnum::PROCESSING, total: 3, processed: 2, failed: 2);
        $options = $batch->options;
        self::assertIsArray($options);
        self::assertSame('processing', $options['restore_state'] ?? null);
        self::assertSame(1, $options['restore_summary']['queued'] ?? null);
        self::assertSame(2, $options['restore_summary']['failed_created'] ?? null);
    }

    public function test_a_batch_fails_when_no_product_can_be_restored(): void
    {
        Queue::fake();

        $batch       = $this->createBatch();
        $shop        = $this->createShop();
        $product_ids = [
            $this->createProduct($shop, null),
            $this->createProduct($shop, 0),
            $this->createProduct($shop, 111),
        ];

        $this->prepareBatch($batch, $product_ids, $shop);

        Queue::assertNothingPushed();
        $this->assertBatchResult($batch, ProductUpdateBatchesStatusEnum::FAILED, total: 3, processed: 3, failed: 3);
        self::assertSame('finished', $batch->options['restore_state'] ?? null);
    }

    public function test_a_batch_without_existing_products_fails_without_items(): void
    {
        Queue::fake();

        $batch = $this->createBatch();

        $this->prepareBatch($batch, [404, 405], $this->createShop());

        $this->assertBatchResult($batch, ProductUpdateBatchesStatusEnum::FAILED, total: 0, processed: 0, failed: 0);
        self::assertSame(2, $batch->options['restore_summary']['skipped_invalid_product'] ?? null);
    }

    public function test_the_end_of_the_preparation_keeps_the_results_of_finished_items(): void
    {
        config(['queue.default' => 'sync']);
        Http::fake(['shop.example.test/api/restore' => Http::response(['status' => 'ok'])]);

        $batch       = $this->createBatch();
        $shop        = $this->createShop();
        $product_ids = [
            $this->createProduct($shop, 111, with_backup: true),
            $this->createProduct($shop, 222, with_backup: true),
        ];

        $this->prepareBatch($batch, $product_ids, $shop);

        Http::assertSentCount(2);
        $this->assertBatchResult($batch, ProductUpdateBatchesStatusEnum::COMPLETED, total: 2, processed: 2, failed: 0);
        self::assertSame(2, $batch->options['restore_summary']['queued'] ?? null);
        self::assertSame('finished', $batch->options['restore_state'] ?? null);
        self::assertSame(2, $batch->options['restore_success_items'] ?? null);
        self::assertNotNull($batch->options['restore_finished_at'] ?? null);
    }

    public function test_an_item_that_fails_after_a_finished_one_is_counted(): void
    {
        config(['queue.default' => 'sync']);
        Http::fake(['shop.example.test/api/restore' => Http::response(['status' => 'ok'])]);

        $batch       = $this->createBatch();
        $shop        = $this->createShop();
        $product_ids = [
            $this->createProduct($shop, 111, with_backup: true),
            $this->createProduct($shop, 222),
        ];

        $this->prepareBatch($batch, $product_ids, $shop);

        $this->assertBatchResult($batch, ProductUpdateBatchesStatusEnum::PARTIAL_FAILED, total: 2, processed: 2, failed: 1);
    }

    public function test_the_end_of_the_preparation_keeps_the_start_time(): void
    {
        Queue::fake();

        $batch = $this->createBatch(['started_at' => '2026-01-02 03:04:05']);
        $shop  = $this->createShop();

        $this->prepareBatch($batch, [$this->createProduct($shop, 111, with_backup: true)], $shop);

        self::assertSame('2026-01-02 03:04:05', $batch->refresh()->started_at?->toDateTimeString());
    }

    public function test_an_item_that_cannot_be_queued_fails_and_the_others_are_queued(): void
    {
        config(['queue.default' => 'database']);
        // The database queue reports a job that it cannot store in this way.
        Event::listen(JobQueueing::class, static function (JobQueueing $event): void {
            if ($event->job instanceof ProcessCatalogProductRestoreItemJob && $event->job->product_update_item_id === 1) {
                throw new QueryException('sqlite', 'insert into jobs', [], new PDOException('queue is down'));
            }
        });
        Http::fake(['shop.example.test/api/restore' => Http::response(['status' => 'ok'])]);

        $batch       = $this->createBatch();
        $shop        = $this->createShop();
        $product_ids = [
            $this->createProduct($shop, 111, with_backup: true),
            $this->createProduct($shop, 222, with_backup: true),
        ];

        $this->prepareBatch($batch, $product_ids, $shop);

        $failed_item = ProductUpdateItem::query()->findOrFail(1);
        self::assertSame(ProductUpdateItemsStatusEnum::FAILED->value, $failed_item->status);
        self::assertStringContainsString('could not be queued', (string) $failed_item->error_message);
        self::assertNotNull($failed_item->processed_at);
        self::assertSame(ProductUpdateItemsStatusEnum::PROCESSING->value, ProductUpdateItem::query()->findOrFail(2)->status);
        self::assertSame(1, DB::table('jobs')->count());
        $this->assertBatchResult($batch, ProductUpdateBatchesStatusEnum::PROCESSING, total: 2, processed: 1, failed: 1);
        self::assertSame(1, $batch->options['restore_summary']['queued'] ?? null);
        self::assertSame(1, $batch->options['restore_summary']['errors'] ?? null);

        (new ProcessCatalogProductRestoreItemJob(2))->handle(app(ProductBackupRestoreService::class));

        $this->assertBatchResult($batch, ProductUpdateBatchesStatusEnum::PARTIAL_FAILED, total: 2, processed: 2, failed: 1);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function createBatch(array $attributes = []): ProductUpdateBatch
    {
        return ProductUpdateBatch::query()->create([
            'source_type' => 'Local Products',
            'source_name' => 'catalog restore',
            'status'      => ProductUpdateBatchesStatusEnum::PROCESSING->value,
            'options'     => [],
            ...$attributes,
        ]);
    }

    private function createShop(): Shop
    {
        return Shop::query()->create([
            'name'      => 'Restore Shop',
            'type'      => 'custom',
            'base_url'  => 'http://shop.example.test',
            'is_active' => true,
            'options'   => ['product_restore_endpoint' => '/api/restore'],
        ]);
    }

    /**
     * Without an external product ID (null) the product is not bound to the shop.
     */
    private function createProduct(Shop $shop, ?int $external_product_id, bool $with_backup = false): int
    {
        $product_id = (int) Product::query()->create(['model' => 'MODEL', 'sku' => 'SKU', 'ean' => 'EAN', 'price' => 10])->id;

        if ($external_product_id !== null) {
            ProductShop::query()->create([
                'product_id'          => $product_id,
                'shop_id'             => (int) $shop->id,
                'external_product_id' => $external_product_id,
            ]);
        }

        if ($with_backup) {
            ProductBackups::createUsingBackupForProduct($product_id, [
                'shop_id'             => (int) $shop->id,
                'external_product_id' => $external_product_id,
                'backup_payload'      => ['snapshot_version' => 1, 'snapshot' => '{}', 'snapshot_sha256' => hash('sha256', '{}')],
            ], (int) $shop->id, (string) $external_product_id);
        }

        return $product_id;
    }

    /**
     * @param  list<int>  $product_ids
     */
    private function prepareBatch(ProductUpdateBatch $batch, array $product_ids, Shop $shop): void
    {
        (new ProcessCatalogProductRestoreBatchJob((int) $batch->id, $product_ids, [(int) $shop->id], 1))
            ->handle(app(ProductBackupRestoreService::class));
    }

    private function assertBatchResult(
        ProductUpdateBatch $batch,
        ProductUpdateBatchesStatusEnum $status,
        int $total,
        int $processed,
        int $failed,
    ): void {
        $batch->refresh();

        self::assertSame(
            [$status->value, $total, $processed, $failed],
            [$batch->status, (int) $batch->total_items, (int) $batch->processed_items, (int) $batch->failed_items],
        );
        self::assertSame($status === ProductUpdateBatchesStatusEnum::PROCESSING, $batch->finished_at === null);
    }

    private function recreateSchema(): void
    {
        Schema::dropIfExists('jobs');
        Schema::dropIfExists('product_export_items');
        Schema::dropIfExists('product_backups');
        Schema::dropIfExists('product_update_items');
        Schema::dropIfExists('product_update_batches');
        Schema::dropIfExists('product_shop');
        Schema::dropIfExists('products');
        Schema::dropIfExists('shops');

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

        Schema::create('jobs', static function (Blueprint $table): void {
            $table->id();
            $table->string('queue')->index();
            $table->longText('payload');
            $table->unsignedTinyInteger('attempts');
            $table->unsignedInteger('reserved_at')->nullable();
            $table->unsignedInteger('available_at');
            $table->unsignedInteger('created_at');
        });
    }
}
