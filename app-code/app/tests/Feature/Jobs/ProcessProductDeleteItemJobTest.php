<?php

declare(strict_types=1);

namespace Tests\Feature\Jobs;

use App\Enums\Product\Delete\ProductDeleteBatchesStatusEnum;
use App\Enums\Product\Delete\ProductDeleteItemsStatusEnum;
use App\Jobs\ProcessProductDeleteItemJob;
use App\Models\Products\Deletes\ProductDeleteBatch;
use App\Models\Products\Deletes\ProductDeleteItem;
use App\Models\Products\Product;
use App\Models\Products\ProductBackups;
use App\Models\Products\ProductShop;
use App\Models\Shops\Shop;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Client\Request;
use Illuminate\Queue\TimeoutExceededException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Concerns\RunsAbandonedJobs;
use Tests\TestCase;

class ProcessProductDeleteItemJobTest extends TestCase
{
    use RunsAbandonedJobs;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
        $this->recreateSchema();
    }

    public function test_it_fails_delete_when_backup_payload_is_invalid(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'shop.example.test/api/backup' => Http::response(['status' => 'ok'], 200),
            'shop.example.test/api/delete' => Http::response(['status' => 'ok'], 200),
        ]);

        [$delete_item] = $this->seedDeleteItem();

        (new ProcessProductDeleteItemJob((int) $delete_item->id))->handle();

        $delete_item->refresh();

        self::assertSame(ProductDeleteItemsStatusEnum::FAILED->value, (string) $delete_item->status);
        self::assertStringContainsString('Backup payload does not contain valid product id', (string) $delete_item->error_message);
        self::assertSame(0, ProductBackups::query()->count());

        Http::assertSentCount(1);
        Http::assertSent(static fn (Request $request): bool => str_contains($request->url(), '/api/backup'));
        Http::assertNotSent(static fn (Request $request): bool => str_contains($request->url(), '/api/delete'));
    }

    public function test_it_stops_delete_when_the_backup_belongs_to_another_product(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'shop.example.test/api/backup' => Http::response(['product_id' => 777], 200),
        ]);

        [$delete_item] = $this->seedDeleteItem();

        (new ProcessProductDeleteItemJob((int) $delete_item->id))->handle();

        $delete_item->refresh();

        self::assertSame(ProductDeleteItemsStatusEnum::FAILED->value, (string) $delete_item->status);
        self::assertStringContainsString('Backup belongs to product 777 instead of 333', (string) $delete_item->error_message);
        self::assertSame(0, ProductBackups::query()->count());

        Http::assertSentCount(1);
    }

    public function test_a_shop_error_gives_the_batch_an_error_file_and_a_successful_retry_removes_it(): void
    {
        Http::fake([
            'shop.example.test/api/backup' => Http::response(['product_id' => 333], 200),
            'shop.example.test/api/delete' => Http::sequence()->push(['error' => 'The shop is closed'], 500)->push(['status' => 'ok'], 200),
        ]);
        [$delete_item, $batch] = $this->seedDeleteItem();

        (new ProcessProductDeleteItemJob((int) $delete_item->id))->handle();

        self::assertSame(ProductDeleteBatchesStatusEnum::FAILED->value, $batch->refresh()->status);
        self::assertNotNull($delete_item->refresh()->error_message);
        $this->assertErrorFileLists($batch, $delete_item);

        (new ProcessProductDeleteItemJob((int) $delete_item->id))->handle();

        self::assertSame(ProductDeleteBatchesStatusEnum::COMPLETED->value, $batch->refresh()->status);
        self::assertNull($batch->getOption('last_error'));
        self::assertNull($batch->getErrorLogPath());
        self::assertSame([], Storage::disk('local')->allFiles('logs'));
    }

    public function test_it_deletes_product_when_backup_payload_is_valid(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'shop.example.test/api/backup' => Http::response(['product_id' => 333, 'name' => 'Test'], 200),
            'shop.example.test/api/delete' => Http::response(['status' => 'ok'], 200),
        ]);

        [$delete_item, $batch] = $this->seedDeleteItem();

        (new ProcessProductDeleteItemJob((int) $delete_item->id))->handle();

        $delete_item->refresh();
        $batch->refresh();

        self::assertSame(ProductDeleteItemsStatusEnum::DELETED->value, (string) $delete_item->status);
        self::assertNull($delete_item->error_message);
        self::assertSame(ProductDeleteBatchesStatusEnum::COMPLETED->value, (string) $batch->status);

        $backup = ProductBackups::query()->first();
        self::assertInstanceOf(ProductBackups::class, $backup);
        self::assertSame((int) $delete_item->product_id, (int) $backup->backupable_id);
        self::assertSame('external_api', (string) $backup->backup_source);
        self::assertSame('external_product_snapshot', (string) $backup->backup_kind);

        Http::assertSentCount(2);
        Http::assertSent(static fn (Request $request): bool => str_contains($request->url(), '/api/backup'));
        Http::assertSent(static fn (Request $request): bool => str_contains($request->url(), '/api/delete'));
    }

    /**
     * @param array<string, string> $url_options
     */
    #[DataProvider('backupUrlProvider')]
    public function test_it_takes_the_backup_url_from_options_then_from_the_shop_column(
        string $shop_type,
        array $url_options,
        string $expected_path,
    ): void {
        Http::fake([
            'shop.example.test/api/login' => Http::response(['api_token' => 'auth-token'], 200),
            'shop.example.test/*'         => Http::response(['product_id' => 333], 200),
        ]);

        [$delete_item] = $this->seedDeleteItem([
            'type'                      => $shop_type,
            'part_api_url_backup_prods' => ' /api/column-backup ',
            'options'                   => $url_options,
        ]);

        (new ProcessProductDeleteItemJob((int) $delete_item->id))->handle();

        $delete_item->refresh();

        $sent_paths = Http::recorded(static fn (Request $request): bool => isset($request['operation']))
            ->map(static fn (array $record): mixed => parse_url($record[0]->url(), PHP_URL_PATH))
            ->all();

        self::assertNull($delete_item->error_message);
        self::assertSame(ProductDeleteItemsStatusEnum::DELETED->value, $delete_item->status);
        self::assertSame([$expected_path, '/api/delete'], array_values($sent_paths));
    }

    /**
     * @return array<string, array{string, array<string, string>, string}>
     */
    public static function backupUrlProvider(): array
    {
        $option = ['part_api_url_backup_prods' => '/api/option-backup'];
        $blank  = ['part_api_url_backup_prods' => ' '];

        return [
            'default, column only'         => ['custom', [], '/api/column-backup'],
            'default, blank option'        => ['custom', $blank, '/api/column-backup'],
            'default, option and column'   => ['custom', $option, '/api/option-backup'],
            'default, endpoint and option' => ['custom', ['product_backup_endpoint' => '/api/endpoint-backup', ...$option], '/api/endpoint-backup'],
            'opencart, column only'        => ['opencart 4', [], '/api/column-backup'],
            'opencart, blank option'       => ['opencart 4', $blank, '/api/column-backup'],
            'opencart, option and column'  => ['opencart 4', $option, '/api/option-backup'],
        ];
    }

    #[DataProvider('missingBackupUrlProvider')]
    public function test_it_sends_nothing_without_a_backup_url(string $shop_type, string $expected_error): void
    {
        Http::fake();

        [$delete_item] = $this->seedDeleteItem([
            'type'    => $shop_type,
            'options' => [],
        ]);

        (new ProcessProductDeleteItemJob((int) $delete_item->id))->handle();

        $delete_item->refresh();

        self::assertSame(ProductDeleteItemsStatusEnum::FAILED->value, $delete_item->status);
        self::assertSame($expected_error, $delete_item->error_message);
        Http::assertNothingSent();
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function missingBackupUrlProvider(): array
    {
        return [
            'default'  => ['custom', 'Missing product backup endpoint'],
            'opencart' => ['opencart 4', 'Shop backup API path is missing'],
        ];
    }

    public function test_an_item_stopped_by_the_timeout_fails_with_an_unknown_result(): void
    {
        [$delete_item, $batch] = $this->seedDeleteItem();

        (new ProcessProductDeleteItemJob((int) $delete_item->id))->failed(new TimeoutExceededException('The job has timed out.'));

        $this->assertStoppedDelete($delete_item, $batch);
    }

    public function test_an_abandoned_item_fails_without_a_second_request(): void
    {
        Http::fake();
        [$delete_item, $batch] = $this->seedDeleteItem();

        $this->runAbandonedJob(new ProcessProductDeleteItemJob((int) $delete_item->id));

        Http::assertNothingSent();
        $this->assertStoppedDelete($delete_item, $batch);
    }

    public function test_an_abandoned_item_keeps_its_saved_result_and_finishes_the_batch(): void
    {
        Http::fake();
        [$delete_item, $batch] = $this->seedDeleteItem();
        $delete_item->update(['status' => ProductDeleteItemsStatusEnum::DELETED->value]);

        $this->runAbandonedJob(new ProcessProductDeleteItemJob((int) $delete_item->id));

        Http::assertNothingSent();
        self::assertSame(ProductDeleteItemsStatusEnum::DELETED->value, $delete_item->refresh()->status);
        self::assertNull($delete_item->error_message);
        self::assertSame(ProductDeleteBatchesStatusEnum::COMPLETED->value, $batch->refresh()->status);
        self::assertNotNull($batch->finished_at);
    }

    private function assertStoppedDelete(ProductDeleteItem $delete_item, ProductDeleteBatch $batch): void
    {
        self::assertSame(ProductDeleteItemsStatusEnum::FAILED->value, $delete_item->refresh()->status);
        self::assertStringContainsString('result in the shop is unknown', (string) $delete_item->error_message);
        self::assertNotNull($delete_item->processed_at);
        self::assertSame(ProductDeleteBatchesStatusEnum::FAILED->value, $batch->refresh()->status);
        self::assertNotNull($batch->finished_at);
        $this->assertErrorFileLists($batch, $delete_item);
    }

    private function assertErrorFileLists(ProductDeleteBatch $batch, ProductDeleteItem $delete_item): void
    {
        self::assertSame($delete_item->error_message, $batch->getOption('last_error'));
        $path = $batch->getErrorLogPath();
        self::assertNotNull($path);
        $content = (string) Storage::disk('local')->get($path);
        self::assertStringContainsString('failed_rows: 1' . PHP_EOL, $content);
        self::assertStringContainsString("item_id={$delete_item->id} product_id={$delete_item->product_id} ", $content);
        self::assertStringContainsString('message=' . $delete_item->error_message, $content);
    }

    /**
     * @param array<string, mixed> $shop_override
     *
     * @return array{0: ProductDeleteItem, 1: ProductDeleteBatch}
     */
    private function seedDeleteItem(array $shop_override = []): array
    {
        $batch = ProductDeleteBatch::query()->create([
            'user_id'         => null,
            'source_type'     => 'Excel File',
            'source_name'     => 'delete.xlsx',
            'source_path'     => '/tmp/delete.xlsx',
            'status'          => ProductDeleteBatchesStatusEnum::PROCESSING->value,
            'total_items'     => 1,
            'processed_items' => 0,
            'failed_items'    => 0,
            'options'         => [],
        ]);

        $shop = Shop::query()->create([
            'name'                      => 'Test Shop',
            'type'                      => 'custom',
            'base_url'                  => 'http://shop.example.test',
            'api_url'                   => null,
            'api_token'                 => 'master-token',
            'part_api_url_login'        => '/api/login',
            'part_api_url_export_prods' => null,
            'part_api_url_update_prods' => null,
            'part_api_url_restore_prods'=> null,
            'part_api_url_delete_prods' => '/api/delete',
            'is_active'                 => true,
            'options'                   => [
                'part_api_url_backup_prods' => '/api/backup',
                'api_timeout'               => 10,
            ],
            ...$shop_override,
        ]);

        $product = Product::query()->create([
            'product_import_item_id' => 1,
            'family_ulid'            => '01K3MTKP37TZCVQKEVJ47X5NBH',
            'model'                  => 'MODEL-DELETE-1',
            'sku'                    => 'SKU-DELETE-1',
            'ean'                    => 'EAN-DELETE-1',
            'quantity'               => 5,
            'minimum'                => 1,
            'image'                  => null,
            'price'                  => 10,
            'is_active'              => true,
            'date_available'         => null,
            'date_added'             => null,
        ]);

        ProductShop::query()->create([
            'product_import_batch_id' => null,
            'product_id'              => (int) $product->id,
            'shop_id'                 => (int) $shop->id,
            'external_product_id'     => 333,
        ]);

        $item = ProductDeleteItem::query()->create([
            'product_delete_batch_id' => (int) $batch->id,
            'product_id'              => (int) $product->id,
            'payload'                 => [
                'operation'           => 'delete',
                'shop_id'             => (int) $shop->id,
                'external_product_id' => 333,
            ],
            'status'        => ProductDeleteItemsStatusEnum::PROCESSING->value,
            'error_message' => null,
            'processed_at'  => null,
        ]);

        return [$item, $batch];
    }

    private function recreateSchema(): void
    {
        Schema::dropIfExists('jobs');
        Schema::dropIfExists('product_backups');
        Schema::dropIfExists('product_delete_items');
        Schema::dropIfExists('product_delete_batches');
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
            $table->string('part_api_url_update_prods')->nullable();
            $table->string('part_api_url_backup_prods')->nullable();
            $table->string('part_api_url_restore_prods')->nullable();
            $table->string('part_api_url_delete_prods')->nullable();
            $table->boolean('is_active')->default(true);
            $table->json('options')->nullable();
            $table->timestamps();
        });

        Schema::create('products', static function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('product_import_item_id')->nullable();
            $table->char('family_ulid', 26)->nullable();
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

        Schema::create('product_delete_batches', static function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('source_type', 100)->nullable();
            $table->string('source_name', 2000)->nullable();
            $table->string('source_path')->nullable();
            $table->string('status', 100)->nullable();
            $table->unsignedInteger('total_items')->default(0);
            $table->unsignedInteger('processed_items')->default(0);
            $table->unsignedInteger('failed_items')->default(0);
            $table->json('options')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->timestamps();
        });

        Schema::create('product_delete_items', static function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('product_delete_batch_id');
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
