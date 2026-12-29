<?php

declare(strict_types=1);

namespace Tests\Feature\Jobs;

use App\Enums\Product\Export\ProductExportItemsStatusEnum;
use App\Enums\Product\Import\ProductImportBatchesSourceTypeEnum;
use App\Enums\Product\Import\ProductImportBatchesStatusEnum;
use App\Enums\Product\Import\ProductImportItemsStatusEnum;
use App\Enums\Product\Update\ProductUpdateBatchesStatusEnum;
use App\Enums\Product\Update\ProductUpdateItemsStatusEnum;
use App\Jobs\ProcessProductUpdateBatchJob;
use App\Jobs\ProcessProductUpdateItemJob;
use App\Models\Products\Exports\ProductExportItem;
use App\Models\Products\Imports\ProductImportBatch;
use App\Models\Products\Imports\ProductImportItem;
use App\Models\Products\Product;
use App\Models\Products\ProductBackups;
use App\Models\Products\ProductShop;
use App\Models\Products\Updates\ProductUpdateBatch;
use App\Models\Products\Updates\ProductUpdateItem;
use App\Models\Shops\Shop;
use App\Models\Users\User;
use App\Services\Products\ProductUpdateQueueService;
use App\Services\Products\Update\ProductUpdateSheet;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use ReflectionMethod;
use Tests\Concerns\RunsApplicationMigrations;
use Tests\TestCase;

/**
 * An update file can name one product in several rows. Every row is an update of its own.
 */
class UpdateFileRowsOfOneProductTest extends TestCase
{
    use RunsApplicationMigrations;

    private const int FIRST_ROW = 2;

    private const int SECOND_ROW = 3;

    private Product $product;

    private int $shop_id;

    private ProductUpdateBatch $batch;

    protected function setUp(): void
    {
        parent::setUp();

        $this->runApplicationMigrations();
        Queue::fake();
        Storage::fake('local');

        $user         = User::query()->create(['name' => 'Tester', 'email' => 'tester@example.test', 'password' => 'password', 'is_active' => true]);
        $import_batch = ProductImportBatch::query()->create([
            'user_id'     => $user->id,
            'source_type' => ProductImportBatchesSourceTypeEnum::ADMIN_PANEL->value,
            'source_name' => 'rows-of-one-product-test',
            'status'      => ProductImportBatchesStatusEnum::NEW->value,
        ]);
        $import_item = ProductImportItem::query()->create([
            'product_import_batch_id' => $import_batch->id,
            'payload'                 => [],
            'status'                  => ProductImportItemsStatusEnum::SUCCESSED->value,
        ]);
        $this->shop_id = $this->createShop('first');
        $this->product = Product::query()->create([
            'product_import_item_id' => $import_item->id,
            'family_ulid'            => (string) Str::ulid(),
            'model'                  => 'MODEL',
            'sku'                    => 'OLD-SKU',
            'ean'                    => 'EAN',
            'quantity'               => 1,
            'minimum'                => 1,
            'price'                  => 10,
            'is_active'              => true,
        ]);
        $this->bindProduct($this->shop_id);
        $this->batch = ProductUpdateBatch::query()->create([
            'user_id'     => $user->id,
            'source_type' => 'excel_file',
            'source_name' => 'update.xlsx',
            'status'      => ProductUpdateBatchesStatusEnum::NEW->value,
        ]);
    }

    public function test_every_row_reaches_the_shop_with_its_own_changes(): void
    {
        $this->fakeShop();
        $this->prepareTwoRows();

        $summary = $this->queueBatch([$this->shop_id]);
        $this->runUpdateJobs();

        self::assertSame(1, $summary['products_total']);
        self::assertSame(2, $summary['updates_queued']);

        [$first, $second] = $this->sentUpdates();
        self::assertSame(['sku'], $this->changedFields($first, 'Product'));
        self::assertSame(['3'], array_map(string_value(...), Arr::pluck(array_value($first['specials'] ?? []), 'user_group_id')));
        self::assertSame(['quantity'], $this->changedFields($second, 'Product'));
        self::assertSame(['4'], array_map(string_value(...), Arr::pluck(array_value($second['specials'] ?? []), 'user_group_id')));

        self::assertSame([self::FIRST_ROW, self::SECOND_ROW], $this->updateItems()->map(static fn (ProductUpdateItem $item): ?int => $item->getSourceRowNumber())->all());
        $this->assertBatchResult(ProductUpdateBatchesStatusEnum::COMPLETED, 2, 0);
        self::assertSame(2, ProductBackups::query()->where('backup_source', 'external_api')->count());
        $this->assertPairedExports(['exported', 'exported']);
    }

    public function test_queueing_again_creates_no_second_update_of_a_row(): void
    {
        $this->prepareTwoRows();
        $this->queueBatch([$this->shop_id]);
        $service = app(ProductUpdateQueueService::class);

        $this->batch->refresh()->update(['status' => ProductUpdateBatchesStatusEnum::COMPLETED->value]);
        $batch_summary = $this->queueBatch([$this->shop_id]);
        $items_summary = $service->queueForUpdateItems($this->preparedItems(), [$this->shop_id]);
        $item_summary  = $service->queueForSingleUpdateItem($this->preparedItems()->firstOrFail(), [$this->shop_id]);

        self::assertSame([0, 2], [$batch_summary['updates_queued'], $batch_summary['already_queued_or_exported']]);
        self::assertSame([0, 2], [$items_summary['updates_queued'], $items_summary['already_queued_or_exported']]);
        self::assertSame([0, 1], [$item_summary['updates_queued'], $item_summary['already_queued_or_exported']]);
        self::assertCount(2, $this->updateItems());
    }

    public function test_one_row_is_queued_alone_and_the_batch_adds_the_rest(): void
    {
        $this->prepareTwoRows();
        $prepared_ids = $this->preparedItems()->modelKeys();

        app(ProductUpdateQueueService::class)->queueForSingleUpdateItem($this->preparedItems()->firstOrFail(), [$this->shop_id]);
        self::assertSame([$prepared_ids[0]], $this->linkedPreparedIds());

        $this->batch->refresh()->update(['status' => ProductUpdateBatchesStatusEnum::COMPLETED->value]);
        $summary = $this->queueBatch([$this->shop_id]);

        self::assertSame([1, 1], [$summary['updates_queued'], $summary['already_queued_or_exported']]);
        self::assertSame($prepared_ids, $this->linkedPreparedIds());
    }

    public function test_a_sent_row_goes_to_another_shop_with_the_changes_of_the_same_row(): void
    {
        $this->prepareTwoRows();
        $this->queueBatch([$this->shop_id]);
        $other_shop_id = $this->createShop('second');
        $this->bindProduct($other_shop_id);

        app(ProductUpdateQueueService::class)->queueForSingleUpdateItem(
            tap($this->updateItems()->firstOrFail())->update(['status' => ProductUpdateItemsStatusEnum::SUCCESSED->value]),
            [$other_shop_id],
        );

        $item = $this->updateItems()->last();
        self::assertInstanceOf(ProductUpdateItem::class, $item);
        self::assertSame($other_shop_id, $item->getPayloadValue('shop_id'));
        self::assertSame($this->preparedItems()->modelKeys()[0], $item->getPayloadValue('prepared_item_id'));
        self::assertSame('NEW-SKU', $item->getPayloadValue('update_instructions.Product.fields.sku.value'));
    }

    public function test_a_failed_row_keeps_the_result_of_the_other_row_and_is_retried_alone(): void
    {
        $this->fakeShop(first_update_status: 500);
        $this->prepareTwoRows();
        $this->queueBatch([$this->shop_id]);

        $this->runUpdateJobs();

        $this->assertBatchResult(ProductUpdateBatchesStatusEnum::PARTIAL_FAILED, 2, 1);
        $this->assertPairedExports(['failed', 'exported']);
        $error_path = $this->batch->refresh()->getErrorLogPath();
        self::assertNotNull($error_path);
        self::assertStringContainsString('row=' . self::FIRST_ROW, (string) Storage::disk('local')->get($error_path));

        $retried = app(ProductUpdateQueueService::class)->retryFailedForUpdateBatches(new Collection([$this->batch]));
        (new ProcessProductUpdateItemJob($this->updateItems()->firstOrFail()->id))->handle();

        self::assertSame(1, $retried['queued']);
        self::assertCount(3, $this->sentUpdates());
        self::assertSame(['sku'], $this->changedFields($this->sentUpdates()[2], 'Product'));
        $this->assertBatchResult(ProductUpdateBatchesStatusEnum::COMPLETED, 2, 0);
        $this->assertPairedExports(['exported', 'exported']);
    }

    public function test_a_stopped_row_fails_only_its_own_export_record(): void
    {
        $this->prepareTwoRows();
        $this->queueBatch([$this->shop_id]);
        foreach ($this->updateItems() as $item) {
            ProductExportItem::query()->create([
                'batchable_type' => ProductUpdateBatch::class,
                'batchable_id'   => $this->batch->id,
                'product_id'     => $this->product->id,
                'payload'        => $item->payload,
                'status'         => ProductExportItemsStatusEnum::PROCESSING->value,
            ]);
        }

        (new ProcessProductUpdateItemJob($this->updateItems()->firstOrFail()->id))->failed(null);

        $this->assertPairedExports(['failed', 'processing']);
    }

    public function test_an_update_sent_before_rows_had_their_own_updates_is_not_sent_again(): void
    {
        $this->prepareTwoRows();
        ProductUpdateItem::query()->create([
            'product_update_batch_id' => $this->batch->id,
            'product_id'              => $this->product->id,
            'payload'                 => ['operation' => 'update', 'shop_id' => $this->shop_id],
            'status'                  => ProductUpdateItemsStatusEnum::SUCCESSED->value,
        ]);

        $summary = $this->queueBatch([$this->shop_id]);

        self::assertSame([0, 2], [$summary['updates_queued'], $summary['already_queued_or_exported']]);
        self::assertCount(1, $this->updateItems());
    }

    /**
     * Row 2 changes the SKU and the special of user group 3, row 3 the quantity and the special of user group 4.
     */
    private function prepareTwoRows(): void
    {
        $identity = ['Model' => 'MODEL', 'Shop Id' => (string) $this->shop_id];
        $special  = ['Price' => '5', 'Date Start' => '2026-01-01', 'Date End' => '2026-12-31'];
        $sheets   = [
            'Product' => [
                self::FIRST_ROW  => [...$identity, 'SKU' => 'NEW-SKU', 'Quantity' => ''],
                self::SECOND_ROW => [...$identity, 'SKU' => '', 'Quantity' => '7'],
            ],
            'Special' => [
                self::FIRST_ROW  => ['User Group Id' => '3', ...$special],
                self::SECOND_ROW => ['User Group Id' => '4', ...$special],
            ],
        ];
        $document = [];

        foreach ($sheets as $sheet => $rows) {
            $headers          = array_map(ProductUpdateSheet::normalizeHeaderKey(...), array_keys($rows[self::FIRST_ROW]));
            $document[$sheet] = [
                'headers' => array_combine($headers, range(1, count($headers))),
                'rows'    => array_map(static fn (array $row): array => array_combine($headers, array_values($row)), $rows),
            ];
        }

        $job = new ProcessProductUpdateBatchJob($this->batch->id);
        (new ReflectionMethod($job, 'prepareUpdateItemsFromDocument'))->invoke($job, $this->batch->id, $document);

        self::assertSame([null, null], $this->preparedItems()->pluck('error_message')->all());
        self::assertSame(['NEW-SKU', 7], [$this->product->refresh()->sku, (int) $this->product->quantity]);
    }

    /**
     * @param list<int> $shop_ids
     *
     * @return array<string, int>
     */
    private function queueBatch(array $shop_ids): array
    {
        return app(ProductUpdateQueueService::class)->queueForUpdateBatches(
            ProductUpdateBatch::query()->whereKey($this->batch->id)->get(),
            $shop_ids,
        );
    }

    private function runUpdateJobs(): void
    {
        foreach ($this->updateItems() as $item) {
            Queue::assertPushed(ProcessProductUpdateItemJob::class, static fn (ProcessProductUpdateItemJob $job): bool => $job->product_update_item_id === $item->id);
            (new ProcessProductUpdateItemJob($item->id))->handle();
        }
    }

    /**
     * @return Collection<int, ProductUpdateItem>
     */
    private function preparedItems(): Collection
    {
        return ProductUpdateItem::query()->where('payload->operation', 'prepare_update')->orderBy('id')->get();
    }

    /**
     * @return Collection<int, ProductUpdateItem>
     */
    private function updateItems(): Collection
    {
        return ProductUpdateItem::query()->where('payload->operation', 'update')->orderBy('id')->get();
    }

    /**
     * @return list<mixed>
     */
    private function linkedPreparedIds(): array
    {
        return array_values($this->updateItems()->map(static fn (ProductUpdateItem $item): mixed => $item->getPayloadValue('prepared_item_id'))->all());
    }

    /**
     * @return list<array<mixed>>
     */
    private function sentUpdates(): array
    {
        return array_values(Http::recorded(static fn (Request $request): bool => str_contains($request->url(), '/api/update'))
            ->map(static fn (array $pair): array => $pair[0]->data())
            ->all());
    }

    /**
     * @param array<mixed> $request
     *
     * @return list<int|string>
     */
    private function changedFields(array $request, string $sheet): array
    {
        return array_keys(array_filter(
            array_value(Arr::get($request, 'update_directives.' . $sheet)),
            static fn (mixed $directive): bool => is_array($directive) && $directive['action'] !== 'no_change',
        ));
    }

    /**
     * @param list<string> $statuses In the order of the update items.
     */
    private function assertPairedExports(array $statuses): void
    {
        $exports = ProductExportItem::query()->orderBy('id')->get();

        self::assertSame($statuses, $exports->pluck('status')->all());
        self::assertSame($this->linkedPreparedIds(), $exports->map(static fn (ProductExportItem $item): mixed => Arr::get($item->payload ?? [], 'prepared_item_id'))->all());
    }

    private function assertBatchResult(ProductUpdateBatchesStatusEnum $status, int $total, int $failed): void
    {
        $this->batch->refresh();

        self::assertSame(
            [$status->value, $total, $total, $failed],
            [$this->batch->status, (int) $this->batch->total_items, (int) $this->batch->processed_items, (int) $this->batch->failed_items],
        );
        self::assertNotNull($this->batch->finished_at);
    }

    private function fakeShop(int $first_update_status = 200): void
    {
        Http::fake([
            '*/api/backup' => Http::response(['data' => ['product_id' => '333']]),
            '*/api/update' => Http::sequence()->push(['status' => 'first'], $first_update_status)->whenEmpty(Http::response(['status' => 'ok'])),
        ]);
    }

    private function createShop(string $name): int
    {
        return Shop::query()->create([
            'name'      => $name,
            'type'      => 'custom',
            'base_url'  => "https://{$name}.example.test",
            'is_active' => true,
            'options'   => ['part_api_url_backup_prods' => '/api/backup', 'part_api_url_update_prods' => '/api/update'],
        ])->id;
    }

    private function bindProduct(int $shop_id): void
    {
        // One import binds a product to one shop only.
        $import_batch = ProductImportBatch::query()->create([
            'user_id'     => User::query()->sole()->id,
            'source_type' => ProductImportBatchesSourceTypeEnum::ADMIN_PANEL->value,
            'source_name' => 'binding',
            'status'      => ProductImportBatchesStatusEnum::NEW->value,
        ]);
        ProductShop::query()->create([
            'product_import_batch_id' => $import_batch->id,
            'product_id'              => $this->product->id,
            'shop_id'                 => $shop_id,
            'external_product_id'     => 333,
        ]);
    }
}
