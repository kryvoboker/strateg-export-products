<?php

declare(strict_types=1);

namespace Tests\Feature\Jobs;

use App\Enums\Product\Export\ProductExportItemsStatusEnum;
use App\Enums\Product\Import\ProductImportBatchesSourceTypeEnum;
use App\Enums\Product\Import\ProductImportBatchesStatusEnum;
use App\Enums\Product\Import\ProductImportItemsStatusEnum;
use App\Enums\Product\Update\ProductUpdateBatchesStatusEnum;
use App\Enums\Product\Update\ProductUpdateItemsStatusEnum;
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
use Closure;
use Illuminate\Http\Client\Request;
use Illuminate\Log\Events\MessageLogged;
use Illuminate\Queue\TimeoutExceededException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\DataProvider;
use RuntimeException;
use Tests\Concerns\RunsAbandonedJobs;
use Tests\Concerns\RunsApplicationMigrations;
use Tests\TestCase;

class ProcessProductUpdateItemJobTest extends TestCase
{
    use RunsAbandonedJobs;
    use RunsApplicationMigrations;

    private const int EXTERNAL_PRODUCT_ID = 333;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
        $this->runApplicationMigrations();
        Http::preventStrayRequests();
    }

    public function test_it_updates_an_opencart_product_and_logs_the_sent_entity_ids(): void
    {
        Http::fake([
            'shop-update-test.local/api/login'   => Http::response(['api_token' => 'auth-token'], 200),
            'shop-update-test.local/api/backup*' => Http::response(['data' => ['product_id' => '333']], 200),
            'shop-update-test.local/api/update*' => Http::response(['status' => 'ok'], 200),
        ]);

        $update_item = $this->makeUpdateItem([
            'options' => [
                'part_api_url_backup_prods' => ' /api/backup ',
                'part_api_url_update_prods' => ' /api/update ',
                'api_timeout'               => '10',
                'api_username'              => 'api-user',
            ],
        ]);
        $shop_id    = Shop::query()->sole()->id;
        $entity_ids = $this->attachCatalogEntities($update_item, $shop_id);

        $contexts = [];
        Log::listen(static function (MessageLogged $message) use (&$contexts): void {
            $contexts[$message->message] = $message->context;
        });

        (new ProcessProductUpdateItemJob($update_item->id))->handle();

        $update_item->refresh();
        $backup = ProductBackups::query()->sole();

        self::assertNull($update_item->error_message);
        self::assertSame(ProductUpdateItemsStatusEnum::SUCCESSED->value, $update_item->status);
        self::assertSame($backup->id, $update_item->getPayloadValue('backup_id'));
        self::assertSame(333, $update_item->getPayloadValue('backup_product_id'));
        self::assertSame('SKU-NEW', $update_item->getPayloadValue('request_payload.update_directives.Product.sku.value'));

        $export_item = ProductExportItem::query()->sole();
        self::assertSame(ProductExportItemsStatusEnum::EXPORTED->value, $export_item->status);

        self::assertSame([
            'product_id' => $update_item->product_id,
            'shop_id'    => $shop_id,
            ...$entity_ids,
        ], $contexts['Prepared update payload with shop-scoped catalog entities'] ?? null);

        $summary = $contexts['Update payload entity resolution summary'] ?? [];
        self::assertSame(1, $summary['categories_total'] ?? null);
        self::assertSame(1, $summary['attributes_total'] ?? null);
        self::assertSame(0, $summary['specials_total'] ?? null);
        self::assertSame(0, $summary['discounts_total'] ?? null);

        Http::assertSentCount(3);
        Http::assertSent(static fn (Request $request): bool => $request->url() === 'https://shop-update-test.local/api/update?api_token=auth-token'
            && $request['external_product_id'] === self::EXTERNAL_PRODUCT_ID
            && $request['operation'] === 'update');
    }

    public function test_it_updates_a_default_shop_with_its_own_endpoints_and_token(): void
    {
        Http::fake([
            'shop-update-test.local/custom/backup' => Http::response(['id' => 333], 200),
            'shop-update-test.local/custom/update' => Http::response(['status' => 'ok'], 200),
        ]);

        $update_item = $this->makeUpdateItem([
            'type'    => 'custom',
            'options' => [
                'product_backup_endpoint'   => ' /custom/backup ',
                'product_update_endpoint'   => ' /custom/update ',
                'part_api_url_backup_prods' => '/api/backup',
                'part_api_url_update_prods' => '/api/update',
                'api_token'                 => ' option-token ',
            ],
        ]);

        (new ProcessProductUpdateItemJob($update_item->id))->handle();

        $update_item->refresh();

        self::assertNull($update_item->error_message);
        self::assertSame(ProductUpdateItemsStatusEnum::SUCCESSED->value, $update_item->status);
        Http::assertSentCount(2);
        Http::assertNotSent(static fn (Request $request): bool => ! $request->hasHeader('Authorization', 'Bearer option-token'));
    }

    /**
     * @param array<string, string> $url_options
     */
    #[DataProvider('updateUrlProvider')]
    public function test_it_takes_the_update_url_from_options_then_from_the_shop_column(
        string $shop_type,
        array $url_options,
        string $expected_path,
    ): void {
        Http::fake([
            'shop-update-test.local/api/login' => Http::response(['api_token' => 'auth-token'], 200),
            'shop-update-test.local/*'         => Http::response(['id' => 333], 200),
        ]);

        $update_item = $this->makeUpdateItem([
            'type'                      => $shop_type,
            'part_api_url_update_prods' => ' /api/column-update ',
            'options'                   => ['part_api_url_backup_prods' => '/api/backup', ...$url_options],
        ]);

        (new ProcessProductUpdateItemJob($update_item->id))->handle();

        $update_item->refresh();

        $update_paths = Http::recorded(static fn (Request $request): bool => ($request['operation'] ?? null) === 'update')
            ->map(static fn (array $record): mixed => parse_url($record[0]->url(), PHP_URL_PATH))
            ->all();

        self::assertNull($update_item->error_message);
        self::assertSame(ProductUpdateItemsStatusEnum::SUCCESSED->value, $update_item->status);
        self::assertSame([$expected_path], array_values($update_paths));
    }

    /**
     * @return array<string, array{string, array<string, string>, string}>
     */
    public static function updateUrlProvider(): array
    {
        $option = ['part_api_url_update_prods' => '/api/option-update'];
        $blank  = ['part_api_url_update_prods' => ' '];

        return [
            'default, column only'        => ['custom', [], '/api/column-update'],
            'default, blank option'       => ['custom', $blank, '/api/column-update'],
            'default, option and column'  => ['custom', $option, '/api/option-update'],
            'opencart, column only'       => ['opencart 4', [], '/api/column-update'],
            'opencart, blank option'      => ['opencart 4', $blank, '/api/column-update'],
            'opencart, option and column' => ['opencart 4', $option, '/api/option-update'],
        ];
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
            'shop-update-test.local/api/login' => Http::response(['api_token' => 'auth-token'], 200),
            'shop-update-test.local/*'         => Http::response(['id' => 333], 200),
        ]);

        $update_item = $this->makeUpdateItem([
            'type'                      => $shop_type,
            'part_api_url_backup_prods' => ' /api/column-backup ',
            'options'                   => $url_options,
        ]);

        (new ProcessProductUpdateItemJob($update_item->id))->handle();

        $update_item->refresh();

        $backup_paths = Http::recorded(static fn (Request $request): bool => ($request['operation'] ?? null) === 'backup')
            ->map(static fn (array $record): mixed => parse_url($record[0]->url(), PHP_URL_PATH))
            ->all();

        self::assertNull($update_item->error_message);
        self::assertSame(ProductUpdateItemsStatusEnum::SUCCESSED->value, $update_item->status);
        self::assertSame([$expected_path], array_values($backup_paths));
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

        $update_item = $this->makeUpdateItem([
            'type'                      => $shop_type,
            'part_api_url_backup_prods' => ' ',
        ]);

        (new ProcessProductUpdateItemJob($update_item->id))->handle();

        $update_item->refresh();

        self::assertSame(ProductUpdateItemsStatusEnum::FAILED->value, $update_item->status);
        self::assertSame($expected_error, $update_item->error_message);
        Http::assertNothingSent();
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function missingBackupUrlProvider(): array
    {
        return [
            'default'  => ['custom', 'Missing product backup endpoint'],
            'opencart' => ['opencart 4', 'Missing part_api_url_backup_prods for backup API'],
        ];
    }

    #[DataProvider('shopTypeProvider')]
    public function test_it_falls_back_to_the_export_endpoint(string $shop_type): void
    {
        Http::fake([
            'shop-update-test.local/api/login'   => Http::response(['api_token' => 'auth-token'], 200),
            'shop-update-test.local/api/backup*' => Http::response(['id' => 333], 200),
            'shop-update-test.local/api/export*' => Http::response(['status' => 'ok'], 200),
        ]);

        $update_item = $this->makeUpdateItem([
            'type'    => $shop_type,
            'options' => ['part_api_url_backup_prods' => '/api/backup'],
        ]);

        (new ProcessProductUpdateItemJob($update_item->id))->handle();

        $update_item->refresh();

        self::assertNull($update_item->error_message);
        self::assertSame(ProductUpdateItemsStatusEnum::SUCCESSED->value, $update_item->status);
        Http::assertSent(static fn (Request $request): bool => str_contains($request->url(), '/api/export'));
    }

    /**
     * @return array<string, array{string}>
     */
    public static function shopTypeProvider(): array
    {
        return [
            'default'  => ['custom'],
            'opencart' => ['opencart 3'],
        ];
    }

    #[DataProvider('unusableBackupProvider')]
    public function test_it_does_not_update_without_a_usable_backup(string $backup_body, string $expected_error): void
    {
        Http::fake([
            'shop-update-test.local/api/backup' => Http::response($backup_body, 200, ['Content-Type' => 'application/json']),
        ]);

        $update_item = $this->makeUpdateItem([
            'type'    => 'custom',
            'options' => ['part_api_url_backup_prods' => '/api/backup'],
        ]);

        (new ProcessProductUpdateItemJob($update_item->id))->handle();

        $update_item->refresh();

        self::assertSame(ProductUpdateItemsStatusEnum::FAILED->value, $update_item->status);
        self::assertSame($expected_error, $update_item->error_message);
        self::assertSame(0, ProductBackups::query()->count());
        Http::assertSentCount(1);
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function unusableBackupProvider(): array
    {
        return [
            'not an object'          => ['"accepted"', 'Backup API response is not a JSON object'],
            'without a product id'   => ['{"data": {"id": "none"}}', 'Backup payload does not contain valid product id'],
            'with a zero product id' => ['{"product_id": 0}', 'Backup payload does not contain valid product id'],
            'of another product'     => ['{"product_id": 777}', 'Backup belongs to product 777 instead of 333'],
        ];
    }

    public function test_it_fails_an_item_without_a_shop_and_sends_nothing(): void
    {
        Http::fake();

        $update_item = $this->makeUpdateItem([]);
        $update_item->update(['payload' => ['operation' => 'update']]);

        (new ProcessProductUpdateItemJob($update_item->id))->handle();

        $update_item->refresh();

        self::assertSame(ProductUpdateItemsStatusEnum::FAILED->value, $update_item->status);
        self::assertSame('Missing shop_id or product_id for update', $update_item->error_message);
        self::assertSame(0, ProductExportItem::query()->count());
        Http::assertNothingSent();
    }

    /**
     * @param list<string> $other_item_statuses
     */
    #[DataProvider('batchProgressProvider')]
    public function test_it_counts_the_batch_items_by_status(
        array $other_item_statuses,
        string $expected_status,
        int $expected_processed,
        int $expected_failed,
        string $expected_state,
    ): void {
        Http::fake(['shop-update-test.local/*' => Http::response(['id' => 333], 200)]);

        $update_item = $this->makeUpdateItem([
            'type'    => 'custom',
            'options' => ['part_api_url_backup_prods' => '/api/backup'],
        ]);

        foreach ($other_item_statuses as $other_item_status) {
            ProductUpdateItem::query()->create([
                'product_update_batch_id' => $update_item->product_update_batch_id,
                'payload'                 => ['operation' => 'update'],
                'status'                  => $other_item_status,
            ]);
        }

        (new ProcessProductUpdateItemJob($update_item->id))->handle();

        $batch       = ProductUpdateBatch::query()->sole();
        $total_items = count($other_item_statuses) + 1;

        self::assertSame($expected_status, $batch->status);
        self::assertSame($total_items, $batch->total_items);
        self::assertSame($expected_processed, $batch->processed_items);
        self::assertSame($expected_failed, $batch->failed_items);
        self::assertSame($expected_state, $batch->options['update_state'] ?? null);
        self::assertSame($total_items, $batch->options['update_total_items'] ?? null);
        self::assertSame($expected_processed - $expected_failed, $batch->options['update_success_items'] ?? null);
        self::assertSame('kept', $batch->options['source_option'] ?? null);
    }

    /**
     * @return array<string, array{list<string>, string, int, int, string}>
     */
    public static function batchProgressProvider(): array
    {
        $successed  = ProductUpdateItemsStatusEnum::SUCCESSED->value;
        $failed     = ProductUpdateItemsStatusEnum::FAILED->value;
        $processing = ProductUpdateItemsStatusEnum::PROCESSING->value;

        return [
            'all updated'      => [[$successed], ProductUpdateBatchesStatusEnum::COMPLETED->value, 2, 0, 'finished'],
            'some failed'      => [[$failed, $failed], ProductUpdateBatchesStatusEnum::PARTIAL_FAILED->value, 3, 2, 'finished'],
            'some in progress' => [[$processing, $failed], ProductUpdateBatchesStatusEnum::PROCESSING->value, 2, 1, 'processing'],
        ];
    }

    /**
     * @param array<string, mixed> $instructions
     */
    #[DataProvider('unusableInstructionsProvider')]
    public function test_it_sends_nothing_when_no_field_is_selected(array $instructions): void
    {
        Http::fake();
        $update_item = $this->makeUpdateItem(['options' => self::apiOptions()]);
        $this->setUpdate($update_item, $instructions, ['mode' => 'replace']);

        (new ProcessProductUpdateItemJob($update_item->id))->handle();

        $update_item->refresh();
        self::assertSame(ProductUpdateItemsStatusEnum::FAILED->value, $update_item->status);
        self::assertSame('No fields are selected for the update', $update_item->error_message);
        Http::assertNothingSent();
    }

    /**
     * @return array<string, array{array<string, mixed>}>
     */
    public static function unusableInstructionsProvider(): array
    {
        return [
            'no instructions' => [[]],
            'only skip'       => [['Product' => ['fields' => ['price' => ['action' => 'skip', 'value' => null]]]]],
            'only no change'  => [['Description' => ['fields' => ['name' => ['action' => 'no_change', 'value' => null]]]]],
        ];
    }

    public function test_a_price_update_sends_no_list_scope(): void
    {
        $sent = $this->runUpdate(['Product' => ['fields' => ['price' => ['action' => 'set', 'value' => 10]]]], ['mode' => 'replace']);

        self::assertSame(['Product'], array_keys(array_value($sent['update_directives'])));
        self::assertArrayNotHasKey('update_scopes', $sent);
    }

    public function test_the_edit_page_and_the_catalog_replace_only_the_selected_lists(): void
    {
        $sent = $this->runUpdate(
            ['Product Category' => ['fields' => ['category_name' => ['action' => 'set', 'value' => null]]]],
            ['mode' => 'replace'],
        );

        self::assertSame(['Product Category' => ['mode' => 'replace']], $sent['update_scopes']);
        self::assertCount(1, array_value($sent['categories']));
    }

    public function test_a_file_sends_only_the_rows_it_touched_and_names_the_removed_ones(): void
    {
        $sent = $this->runUpdate(
            [
                'Product Category'  => ['fields' => ['category_name' => ['action' => 'set', 'value' => 'New']]],
                'Product Attribute' => ['fields' => ['attribute_name' => ['action' => 'delete', 'value' => null]]],
                'Special'           => ['fields' => ['user_group_id' => ['action' => 'delete', 'value' => null]]],
            ],
            static function (int $product_id, int $shop_id, int $attribute_id, int $language_id): array {
                $connection = Schema::getConnection();
                $new_id     = $connection->table('categories')->insertGetId(['family_ulid' => (string) Str::ulid(), 'shop_id' => $shop_id]);
                $connection->table('category_product')->insert(['product_id' => $product_id, 'category_id' => $new_id]);
                $connection->table('attribute_shop')->insert([
                    'attribute_id'          => $attribute_id,
                    'shop_id'               => $shop_id,
                    'external_attribute_id' => 71,
                ]);
                $connection->table('attribute_descriptions')->insert([
                    'attribute_id'     => $attribute_id,
                    'shop_language_id' => $language_id,
                    'name'             => 'Color',
                ]);
                $connection->table('product_to_attributes')->where('product_id', $product_id)->delete();

                return ['mode' => 'rows', 'touched_rows' => [
                    'Product Category'  => [$new_id],
                    'Product Attribute' => [$attribute_id],
                    'Special'           => [2],
                ]];
            },
        );

        self::assertCount(1, array_value($sent['categories']));
        self::assertEquals([
            'Product Category'  => ['mode' => 'rows', 'removed' => []],
            'Product Attribute' => ['mode' => 'rows', 'removed' => [['external_attribute_id' => 71, 'attribute_name' => 'Color']]],
            'Special'           => ['mode' => 'rows', 'removed' => [['user_group_id' => 2]]],
        ], $sent['update_scopes']);
    }

    /**
     * @param array<string, mixed> $scope
     */
    #[DataProvider('unusableScopeProvider')]
    public function test_it_does_not_update_a_list_without_knowing_its_rows(array $scope, string $expected_error): void
    {
        $this->fakeShop();
        $update_item = $this->makeUpdateItem(['options' => self::apiOptions()]);
        $this->setUpdate($update_item, ['Product Category' => ['fields' => ['category_name' => ['action' => 'set', 'value' => 'A']]]], $scope);

        (new ProcessProductUpdateItemJob($update_item->id))->handle();

        $update_item->refresh();
        self::assertSame(ProductUpdateItemsStatusEnum::FAILED->value, $update_item->status);
        self::assertStringContainsString($expected_error, (string) $update_item->error_message);
        Http::assertNotSent(static fn (Request $request): bool => str_contains($request->url(), '/api/update'));
    }

    /**
     * @return array<string, array{array<string, mixed>, string}>
     */
    public static function unusableScopeProvider(): array
    {
        return [
            'an item created before scopes existed' => [[], 'Create the update again'],
            'a file row that touched nothing'       => [['mode' => 'rows', 'touched_rows' => []], 'names nothing to update'],
        ];
    }

    /**
     * @param array<string, mixed> $instructions
     * @param array<string, mixed>|Closure(int, int, int, int): array<string, mixed> $scope
     *
     * @return array<mixed> The update request the shop received
     */
    private function runUpdate(array $instructions, array|Closure $scope): array
    {
        $this->fakeShop();
        $update_item = $this->makeUpdateItem(['options' => self::apiOptions()]);
        $shop_id     = Shop::query()->sole()->id;
        $entity_ids  = $this->attachCatalogEntities($update_item, $shop_id);
        $this->setUpdate($update_item, $instructions, is_array($scope) ? $scope : $scope(
            (int) $update_item->product_id,
            $shop_id,
            $entity_ids['attribute_ids'][0],
            $entity_ids['shop_language_ids'][0],
        ));

        (new ProcessProductUpdateItemJob($update_item->id))->handle();

        self::assertNull($update_item->refresh()->error_message);

        return array_value($update_item->getPayloadValue('request_payload'));
    }

    public function test_a_shop_error_gives_the_batch_an_error_file(): void
    {
        Http::fake([
            'shop-update-test.local/api/backup*' => Http::response(['data' => ['product_id' => '333']], 200),
            'shop-update-test.local/api/update*' => Http::response(['error' => 'The shop is closed'], 500),
        ]);
        $update_item = $this->makeUpdateItem(['type' => 'custom', 'options' => self::apiOptions()]);

        (new ProcessProductUpdateItemJob($update_item->id))->handle();

        $batch = ProductUpdateBatch::query()->sole();
        self::assertSame(ProductUpdateBatchesStatusEnum::FAILED->value, $batch->status);
        self::assertNotNull($update_item->refresh()->error_message);
        $this->assertErrorFileLists($batch, $update_item);
        self::assertSame('kept', $batch->getOption('source_option'));
    }

    public function test_an_item_stopped_by_the_timeout_fails_with_an_unknown_result(): void
    {
        [$update_item, $export_item] = $this->makeStartedUpdate();

        (new ProcessProductUpdateItemJob($update_item->id))->failed(new TimeoutExceededException('The job has timed out.'));

        $this->assertStoppedUpdate($update_item, $export_item);
    }

    public function test_an_abandoned_item_fails_without_a_second_request(): void
    {
        Http::fake();
        [$update_item, $export_item] = $this->makeStartedUpdate();

        $this->runAbandonedJob(new ProcessProductUpdateItemJob($update_item->id));

        Http::assertNothingSent();
        $this->assertStoppedUpdate($update_item, $export_item);
    }

    public function test_an_abandoned_item_keeps_its_saved_result_and_finishes_the_batch(): void
    {
        Http::fake();
        [$update_item, $export_item] = $this->makeStartedUpdate();
        $update_item->update(['status' => ProductUpdateItemsStatusEnum::SUCCESSED->value]);
        $export_item->update(['status' => ProductExportItemsStatusEnum::EXPORTED->value]);

        $this->runAbandonedJob(new ProcessProductUpdateItemJob($update_item->id));

        Http::assertNothingSent();
        self::assertSame(ProductUpdateItemsStatusEnum::SUCCESSED->value, $update_item->refresh()->status);
        self::assertNull($update_item->error_message);
        self::assertSame(ProductExportItemsStatusEnum::EXPORTED->value, $export_item->refresh()->status);
        $batch = ProductUpdateBatch::query()->sole();
        self::assertSame(ProductUpdateBatchesStatusEnum::COMPLETED->value, $batch->status);
        self::assertNotNull($batch->finished_at);
    }

    public function test_a_result_that_cannot_be_saved_leaves_no_half_saved_success(): void
    {
        $this->fakeShop();
        ProductExportItem::updating(static function (ProductExportItem $item): void {
            if ($item->status === ProductExportItemsStatusEnum::EXPORTED->value) {
                throw new RuntimeException('Paired row is not saved');
            }
        });
        $update_item = $this->makeUpdateItem(['options' => self::apiOptions()]);

        (new ProcessProductUpdateItemJob($update_item->id))->handle();

        foreach ([$update_item->refresh(), ProductExportItem::query()->sole()] as $item) {
            self::assertSame('failed', $item->status);
            self::assertSame('Paired row is not saved', $item->error_message);
            self::assertNotNull($item->processed_at);
            self::assertArrayNotHasKey('response_status', normalize_array_payload($item->payload));
        }
        self::assertSame(ProductUpdateBatchesStatusEnum::FAILED->value, ProductUpdateBatch::query()->sole()->status);
    }

    private function assertStoppedUpdate(ProductUpdateItem $update_item, ProductExportItem $export_item): void
    {
        self::assertSame(ProductUpdateItemsStatusEnum::FAILED->value, $update_item->refresh()->status);
        self::assertStringContainsString('result in the shop is unknown', (string) $update_item->error_message);
        self::assertNotNull($update_item->processed_at);
        self::assertSame(ProductExportItemsStatusEnum::FAILED->value, $export_item->refresh()->status);
        self::assertSame($update_item->error_message, $export_item->error_message);
        self::assertNotNull($export_item->processed_at);
        $batch = ProductUpdateBatch::query()->sole();
        self::assertSame(ProductUpdateBatchesStatusEnum::FAILED->value, $batch->status);
        self::assertNotNull($batch->finished_at);
        $this->assertErrorFileLists($batch, $update_item);
    }

    private function assertErrorFileLists(ProductUpdateBatch $batch, ProductUpdateItem $update_item): void
    {
        self::assertSame($update_item->error_message, $batch->getOption('last_error'));
        $path = $batch->getErrorLogPath();
        self::assertNotNull($path);
        $content = (string) Storage::disk('local')->get($path);
        self::assertStringContainsString('failed_rows: 1' . PHP_EOL, $content);
        self::assertStringContainsString("item_id={$update_item->id} product_id={$update_item->product_id} ", $content);
        self::assertStringContainsString('message=' . $update_item->error_message, $content);
    }

    /**
     * The rows that handle() leaves before it sends a request.
     *
     * @return array{ProductUpdateItem, ProductExportItem}
     */
    private function makeStartedUpdate(): array
    {
        $update_item = $this->makeUpdateItem([]);
        $update_item->update([
            'status'  => ProductUpdateItemsStatusEnum::PROCESSING->value,
            'payload' => [...normalize_array_payload($update_item->payload), 'shop_id' => Shop::query()->sole()->id],
        ]);

        return [$update_item, ProductExportItem::query()->create([
            'batchable_type' => ProductUpdateBatch::class,
            'batchable_id'   => $update_item->product_update_batch_id,
            'product_id'     => $update_item->product_id,
            'payload'        => $update_item->payload,
            'status'         => ProductExportItemsStatusEnum::PROCESSING->value,
        ])];
    }

    private function fakeShop(): void
    {
        Http::fake([
            'shop-update-test.local/api/login'   => Http::response(['api_token' => 'auth-token'], 200),
            'shop-update-test.local/api/backup*' => Http::response(['data' => ['product_id' => '333']], 200),
            'shop-update-test.local/api/update*' => Http::response(['status' => 'ok'], 200),
        ]);
    }

    /**
     * @return array<string, string>
     */
    private static function apiOptions(): array
    {
        return [
            'part_api_url_backup_prods' => '/api/backup',
            'part_api_url_update_prods' => '/api/update',
            'api_username'              => 'api-user',
        ];
    }

    /**
     * @param array<string, mixed> $instructions
     * @param array<string, mixed> $scope
     */
    private function setUpdate(ProductUpdateItem $update_item, array $instructions, array $scope): void
    {
        $update_item->update(['payload' => [
            ...normalize_array_payload($update_item->payload),
            'update_instructions' => $instructions,
            'update_scope'        => $scope,
        ]]);
    }

    /**
     * @param array<string, mixed> $shop_override
     */
    private function makeUpdateItem(array $shop_override): ProductUpdateItem
    {
        $shop = Shop::query()->create([
            'name'                      => 'Update Test Shop',
            'type'                      => 'opencart 3',
            'base_url'                  => 'https://shop-update-test.local',
            'api_url'                   => 'https://shop-update-test.local',
            'api_token'                 => 'master-token',
            'part_api_url_login'        => '/api/login',
            'part_api_url_export_prods' => '/api/export',
            'is_active'                 => true,
            'options'                   => [],
            ...$shop_override,
        ]);

        $user = User::query()->create([
            'name'      => 'Update Tester',
            'email'     => 'update-tester@example.test',
            'password'  => 'password',
            'is_active' => true,
        ]);

        $import_batch = ProductImportBatch::query()->create([
            'user_id'     => $user->id,
            'source_type' => ProductImportBatchesSourceTypeEnum::ADMIN_PANEL->value,
            'source_name' => 'update-item-test',
            'status'      => ProductImportBatchesStatusEnum::NEW->value,
        ]);
        $import_item = ProductImportItem::query()->create([
            'product_import_batch_id' => $import_batch->id,
            'payload'                 => [],
            'status'                  => ProductImportItemsStatusEnum::SUCCESSED->value,
        ]);

        $product = Product::query()->create([
            'product_import_item_id' => $import_item->id,
            'family_ulid'            => (string) Str::ulid(),
            'model'                  => 'UPDATE-MODEL',
            'sku'                    => 'UPDATE-SKU',
            'ean'                    => '5900000000002',
            'quantity'               => 5,
            'minimum'                => 1,
            'price'                  => 10,
            'is_active'              => true,
        ]);

        ProductShop::query()->create([
            'product_import_batch_id' => $import_batch->id,
            'product_id'              => $product->id,
            'shop_id'                 => $shop->id,
            'external_product_id'     => self::EXTERNAL_PRODUCT_ID,
        ]);

        $batch = ProductUpdateBatch::query()->create([
            'user_id'     => $user->id,
            'source_type' => 'excel_file',
            'source_name' => 'update.xlsx',
            'status'      => ProductUpdateBatchesStatusEnum::NEW->value,
            'options'     => ['source_option' => 'kept'],
        ]);

        return ProductUpdateItem::query()->create([
            'product_update_batch_id' => $batch->id,
            'product_id'              => $product->id,
            'payload'                 => [
                'operation'           => 'update',
                'shop_id'             => (string) $shop->id,
                'update_instructions' => [
                    'Product' => ['fields' => ['sku' => ['action' => 'set', 'value' => 'SKU-NEW']]],
                ],
            ],
            'status' => ProductUpdateItemsStatusEnum::NEW->value,
        ]);
    }

    /**
     * @return array{category_ids: list<int>, attribute_ids: list<int>, manufacturer_id: int, brand_id: int, shop_language_ids: list<int>}
     */
    private function attachCatalogEntities(ProductUpdateItem $update_item, int $shop_id): array
    {
        $connection = Schema::getConnection();
        $entity     = static fn (): array => ['family_ulid' => (string) Str::ulid(), 'shop_id' => $shop_id];

        $language_id = $connection->table('shop_languages')->insertGetId([
            'shop_id'    => $shop_id,
            'code'       => 'uk',
            'name'       => 'Ukrainian',
            'is_default' => true,
            'is_active'  => true,
        ]);
        $category_id     = $connection->table('categories')->insertGetId($entity());
        $attribute_id    = $connection->table('attributes')->insertGetId($entity());
        $manufacturer_id = $connection->table('manufacturers')->insertGetId($entity());
        $brand_id        = $connection->table('brands')->insertGetId($entity());

        $connection->table('category_product')->insert([
            'product_id'  => $update_item->product_id,
            'category_id' => $category_id,
        ]);
        $connection->table('product_to_attributes')->insert([
            'product_id'       => $update_item->product_id,
            'attribute_id'     => $attribute_id,
            'shop_language_id' => $language_id,
            'text'             => 'Blue',
        ]);
        $connection->table('product_to_manufacturer_brand')->insert([
            'product_id'      => $update_item->product_id,
            'manufacturer_id' => $manufacturer_id,
            'brand_id'        => $brand_id,
        ]);

        return [
            'category_ids'      => [$category_id],
            'attribute_ids'     => [$attribute_id],
            'manufacturer_id'   => $manufacturer_id,
            'brand_id'          => $brand_id,
            'shop_language_ids' => [$language_id],
        ];
    }
}
