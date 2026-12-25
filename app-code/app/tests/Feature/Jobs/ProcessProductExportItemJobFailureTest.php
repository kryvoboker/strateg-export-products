<?php

declare(strict_types=1);

namespace Tests\Feature\Jobs;

use App\Enums\Product\Export\ProductExportItemsStatusEnum;
use App\Enums\Product\Import\ProductImportBatchesSourceTypeEnum;
use App\Enums\Product\Import\ProductImportBatchesStatusEnum;
use App\Enums\Product\Import\ProductImportItemsStatusEnum;
use App\Jobs\ProcessProductExportItemJob;
use App\Models\Products\Exports\ProductExportItem;
use App\Models\Products\Imports\ProductImportBatch;
use App\Models\Products\Imports\ProductImportItem;
use App\Models\Products\Product;
use App\Models\Products\ProductShop;
use App\Models\Shops\Shop;
use App\Services\Products\ProductExportQueueService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Client\Request;
use Illuminate\Log\Events\MessageLogged;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\TestWith;
use RuntimeException;
use Tests\TestCase;

class ProcessProductExportItemJobFailureTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->recreateSchema();
    }

    public function test_it_marks_export_as_failed_when_opencart_master_token_is_missing(): void
    {
        Http::preventStrayRequests();
        Http::fake();

        [$export_item, $shop] = $this->makeOpenCartExportItem([
            'api_token' => null,
        ]);

        (new ProcessProductExportItemJob((int) $export_item->id))->handle();

        $export_item->refresh();

        self::assertSame(ProductExportItemsStatusEnum::FAILED->value, (string) $export_item->status);
        self::assertStringContainsString('Missing api_token for OpenCart login API request', (string) $export_item->error_message);
        $this->assertFailedExport($export_item, false);
        self::assertNull(
            ProductShop::query()
                ->where('product_id', (int) $export_item->product_id)
                ->where('shop_id', (int) $shop->id)
                ->value('external_product_id'),
        );
        Http::assertNothingSent();
    }

    public function test_it_persists_failed_status_when_failure_logging_throws(): void
    {
        Http::preventStrayRequests();
        Http::fake();

        [$export_item] = $this->makeOpenCartExportItem([
            'api_token' => null,
        ]);

        $log_manager = Log::getFacadeRoot();
        Log::shouldReceive('channel')
            ->with('daily')
            ->andReturn($log_manager->channel('daily'));
        Log::shouldReceive('channel')
            ->with('stack')
            ->andThrow(new RuntimeException('simulated log disk failure'));

        (new ProcessProductExportItemJob((int) $export_item->id))->handle();

        $export_item->refresh();

        self::assertSame(ProductExportItemsStatusEnum::FAILED->value, (string) $export_item->status);
        self::assertNotNull($export_item->processed_at);
        self::assertStringContainsString('Missing api_token', (string) $export_item->error_message);
        Http::assertNothingSent();
    }

    public function test_failed_queue_callback_persists_terminal_status_and_recalculates_batch(): void
    {
        [$export_item] = $this->makeOpenCartExportItem([
            'api_token' => 'master-token',
        ]);

        (new ProcessProductExportItemJob((int) $export_item->id))->failed(new RuntimeException('worker timeout'));

        $export_item->refresh();
        $batch = ProductImportBatch::query()->findOrFail((int) $export_item->batchable_id);

        self::assertSame(ProductExportItemsStatusEnum::FAILED->value, (string) $export_item->status);
        self::assertSame('worker timeout. The remote outcome is unknown; inspect the shop before retrying.', $export_item->error_message);
        self::assertNotNull($export_item->processed_at);
        self::assertSame(ProductImportBatchesStatusEnum::FAILED->value, (string) $batch->status);
        self::assertSame('finished', $batch->getOption('export_state'));
    }

    public function test_it_marks_export_as_failed_when_opencart_api_returns_server_error(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'shop-export-test.local/api/login' => Http::response([
                'api_token' => 'auth-token-1',
            ], 200),
            'shop-export-test.local/api/export*' => Http::response([
                'error' => 'export failed',
            ], 500),
        ]);

        [$export_item] = $this->makeOpenCartExportItem([
            'api_token' => 'master-token',
        ]);

        (new ProcessProductExportItemJob((int) $export_item->id))->handle();

        $export_item->refresh();

        self::assertSame(ProductExportItemsStatusEnum::FAILED->value, (string) $export_item->status);
        self::assertStringContainsString('OpenCart response contained error: export failed', (string) $export_item->error_message);
        Http::assertSentCount(2);
        Http::assertSent(static fn (Request $request): bool => str_contains($request->url(), '/api/login'));
        Http::assertSent(static fn (Request $request): bool => str_contains($request->url(), '/api/export'));
    }

    public function test_it_marks_export_as_failed_when_api_response_has_no_external_product_id(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'shop-export-test.local/api/login' => Http::response([
                'api_token' => 'auth-token-2',
            ], 200),
            'shop-export-test.local/api/export*' => Http::response([
                'success' => true,
                'id'      => null,
            ], 200),
        ]);

        [$export_item] = $this->makeOpenCartExportItem([
            'api_token' => 'master-token',
        ]);

        (new ProcessProductExportItemJob((int) $export_item->id))->handle();

        $export_item->refresh();

        self::assertSame(ProductExportItemsStatusEnum::FAILED->value, (string) $export_item->status);
        self::assertStringContainsString('does not contain external product id', (string) $export_item->error_message);
    }

    public function test_it_stops_when_login_response_contains_an_error_even_with_success_status(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'shop-export-test.local/api/login'   => Http::response(['error' => 'Access denied for this IP'], 200),
            'shop-export-test.local/api/export*' => Http::response(['id' => 777], 200),
        ]);

        [$export_item, $shop] = $this->makeOpenCartExportItem(['api_token' => 'master-token']);

        (new ProcessProductExportItemJob((int) $export_item->id))->handle();

        $export_item->refresh();

        self::assertSame(ProductExportItemsStatusEnum::FAILED->value, (string) $export_item->status);
        self::assertStringContainsString('OpenCart response contained error: Access denied for this IP', (string) $export_item->error_message);
        Http::assertSentCount(1);
    }

    public function test_it_stops_when_login_response_contains_a_warning_even_with_success_status(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'shop-export-test.local/api/login'   => Http::response(['warning' => 'Maintenance in progress'], 200),
            'shop-export-test.local/api/export*' => Http::response(['id' => 777], 200),
        ]);

        [$export_item, $shop] = $this->makeOpenCartExportItem(['api_token' => 'master-token']);

        (new ProcessProductExportItemJob((int) $export_item->id))->handle();

        $export_item->refresh();

        self::assertSame(ProductExportItemsStatusEnum::FAILED->value, (string) $export_item->status);
        self::assertStringContainsString('OpenCart response contained warning: Maintenance in progress', (string) $export_item->error_message);
        Http::assertSentCount(1);
    }

    public function test_it_does_not_treat_an_opencart_warning_as_a_successful_export(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'shop-export-test.local/api/login'   => Http::response(['api_token' => 'auth-token-warning'], 200),
            'shop-export-test.local/api/export*' => Http::response(['warning' => 'Product requires review', 'id' => 777], 200),
        ]);

        [$export_item, $shop] = $this->makeOpenCartExportItem(['api_token' => 'master-token']);

        (new ProcessProductExportItemJob((int) $export_item->id))->handle();

        $export_item->refresh();

        self::assertSame(ProductExportItemsStatusEnum::FAILED->value, (string) $export_item->status);
        self::assertStringContainsString('OpenCart response contained warning: Product requires review', (string) $export_item->error_message);
        self::assertNull(
            ProductShop::query()
                ->where('product_id', (int) $export_item->product_id)
                ->where('shop_id', (int) $shop->id)
                ->value('external_product_id'),
        );
        Http::assertSentCount(2);
    }

    public function test_it_refreshes_the_session_token_once_after_an_unauthorized_response(): void
    {
        Cache::store('array')->flush();
        Http::preventStrayRequests();

        $login_sequence = Http::sequence()
            ->push(['api_token' => 'auth-token-1'], 200)
            ->push(['api_token' => 'auth-token-2'], 200);
        $export_sequence = Http::sequence()
            ->push('Unauthorized', 401)
            ->push(['success' => true, 'id' => 777], 200);

        Http::fake([
            'shop-export-test.local/api/login'   => $login_sequence,
            'shop-export-test.local/api/export*' => $export_sequence,
        ]);

        [$export_item, $shop] = $this->makeOpenCartExportItem(['api_token' => 'master-token']);

        (new ProcessProductExportItemJob((int) $export_item->id))->handle();

        $export_item->refresh();
        $shop->refresh();

        self::assertSame(ProductExportItemsStatusEnum::EXPORTED->value, (string) $export_item->status);
        self::assertSame('auth-token-2', data_get($shop->options, 'auth_api_token'));
        Http::assertSentCount(4);
        Http::assertSent(static fn (Request $request): bool => str_contains($request->url(), '/api/login')
            && $request['username'] === 'api-user'
            && $request['key'] === 'master-token');

        (new ProcessProductExportItemJob((int) $export_item->id))->handle();

        Http::assertSentCount(4);
    }

    public function test_it_refreshes_the_session_token_once_when_opencart_returns_an_invalid_token_error_message(): void
    {
        Cache::store('array')->flush();
        Http::preventStrayRequests();

        $login_sequence = Http::sequence()
            ->push(['api_token' => 'auth-token-2'], 200);
        $export_sequence = Http::sequence()
            ->push(['error' => 'API token is missing or invalid!'], 200)
            ->push(['success' => true, 'id' => 777], 200);

        Http::fake([
            'shop-export-test.local/api/login'   => $login_sequence,
            'shop-export-test.local/api/export*' => $export_sequence,
        ]);

        [$export_item, $shop] = $this->makeOpenCartExportItem([
            'api_token' => 'master-token',
            'options'   => [
                'api_timeout'    => 10,
                'api_username'   => 'api-user',
                'auth_api_token' => 'rejected-auth-token',
            ],
        ]);

        (new ProcessProductExportItemJob((int) $export_item->id))->handle();

        $export_item->refresh();
        $shop->refresh();

        self::assertSame(ProductExportItemsStatusEnum::EXPORTED->value, (string) $export_item->status);
        self::assertSame('auth-token-2', data_get($shop->options, 'auth_api_token'));
        Http::assertSentCount(3);
        Http::assertSent(static fn (Request $request): bool => str_contains($request->url(), '/api/login')
            && $request['username'] === 'api-user'
            && $request['key'] === 'master-token');
        Http::assertSent(static fn (Request $request): bool => str_contains($request->url(), '/api/export')
            && str_contains($request->url(), 'api_token=rejected-auth-token'));
        Http::assertSent(static fn (Request $request): bool => str_contains($request->url(), '/api/export')
            && str_contains($request->url(), 'api_token=auth-token-2'));
    }

    public function test_it_does_not_refresh_the_session_token_for_a_non_authentication_error_message(): void
    {
        Cache::store('array')->flush();
        Http::preventStrayRequests();

        Http::fake([
            'shop-export-test.local/api/login'   => Http::response(['api_token' => 'auth-token-1'], 200),
            'shop-export-test.local/api/export*' => Http::response(['error' => 'Product data was rejected'], 200),
        ]);

        [$export_item] = $this->makeOpenCartExportItem(['api_token' => 'master-token']);

        (new ProcessProductExportItemJob((int) $export_item->id))->handle();

        $export_item->refresh();

        self::assertSame(ProductExportItemsStatusEnum::FAILED->value, (string) $export_item->status);
        self::assertStringContainsString('OpenCart response contained error: Product data was rejected', (string) $export_item->error_message);
        Http::assertSentCount(2);
    }

    public function test_it_marks_export_as_failed_when_default_export_url_is_invalid(): void
    {
        Http::preventStrayRequests();
        Http::fake();

        [$export_item] = $this->makeOpenCartExportItem([
            'type'                      => 'custom',
            'base_url'                  => 'invalid-url',
            'api_url'                   => null,
            'part_api_url_export_prods' => '/api/export',
            'options'                   => [
                'api_timeout' => 10,
            ],
        ]);

        (new ProcessProductExportItemJob((int) $export_item->id))->handle();

        $export_item->refresh();

        self::assertSame(ProductExportItemsStatusEnum::FAILED->value, (string) $export_item->status);
        self::assertStringContainsString('Invalid URL for product export request', (string) $export_item->error_message);
        Http::assertNothingSent();
    }

    public function test_it_masks_sensitive_tokens_in_error_message_for_failed_export_api_response(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'shop-export-test.local/api/login' => Http::response([
                'api_token' => 'auth-token-1',
            ], 200),
            'shop-export-test.local/api/export*' => Http::response(
                'error=failed api_token=secret-token-123 token=another-secret Bearer eyJhbGciOiJIUzI1NiJ9',
                500,
            ),
        ]);

        [$export_item] = $this->makeOpenCartExportItem([
            'api_token' => 'master-token',
        ]);

        (new ProcessProductExportItemJob((int) $export_item->id))->handle();

        $export_item->refresh();

        self::assertSame(ProductExportItemsStatusEnum::FAILED->value, (string) $export_item->status);
        self::assertStringContainsString('Export API failed with status 500', (string) $export_item->error_message);
        self::assertStringContainsString('[REDACTED]', (string) $export_item->error_message);
        self::assertStringNotContainsString('secret-token-123', (string) $export_item->error_message);
        self::assertStringNotContainsString('another-secret', (string) $export_item->error_message);
    }

    public function test_it_marks_export_as_failed_when_the_response_is_not_a_json_object(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'shop-export-test.local/custom/export' => Http::response('"accepted"', 200, ['Content-Type' => 'application/json']),
        ]);

        [$export_item] = $this->makeOpenCartExportItem([
            'type'    => 'custom',
            'options' => ['product_export_endpoint' => '/custom/export'],
        ]);

        (new ProcessProductExportItemJob((int) $export_item->id))->handle();

        $export_item->refresh();

        self::assertSame(ProductExportItemsStatusEnum::FAILED->value, $export_item->status);
        self::assertSame('Export API response does not contain external product id. The remote outcome is unknown; inspect the shop before retrying.', $export_item->error_message);
    }

    public function test_it_exports_to_a_default_shop_with_the_configured_token_and_header(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'shop-export-test.local/custom/export' => Http::response(['data' => ['id' => '888']], 200),
        ]);

        [$export_item, $shop] = $this->makeOpenCartExportItem([
            'type'    => 'custom',
            'options' => [
                'product_export_endpoint' => ' /custom/export ',
                'api_timeout'             => '20',
                'api_token'               => ' option-token ',
                'api_header_name'         => 'X-Shop-Key',
                'api_header_value'        => 12345,
            ],
        ]);

        (new ProcessProductExportItemJob((int) $export_item->id))->handle();

        $export_item->refresh();

        self::assertSame(ProductExportItemsStatusEnum::EXPORTED->value, $export_item->status);
        self::assertSame(888, (int) ProductShop::query()
            ->where('product_id', $export_item->product_id)
            ->where('shop_id', $shop->id)
            ->value('external_product_id'));
        Http::assertSentCount(1);
        Http::assertSent(static fn (Request $request): bool => $request->hasHeader('Authorization', 'Bearer option-token')
            && $request->hasHeader('X-Shop-Key', '12345')
            && $request->isForm());
    }

    public function test_it_logs_the_exported_entity_ids(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'shop-export-test.local/api/login'   => Http::response(['api_token' => 'auth-token-log'], 200),
            'shop-export-test.local/api/export*' => Http::response(['id' => 777], 200),
        ]);

        [$export_item, $shop] = $this->makeOpenCartExportItem();

        $connection  = Schema::getConnection();
        $language_id = $connection->table('shop_languages')->insertGetId([
            'shop_id'    => $shop->id,
            'code'       => 'uk',
            'name'       => 'Ukrainian',
            'is_default' => true,
            'is_active'  => true,
        ]);
        $category_id = $connection->table('categories')->insertGetId([
            'family_ulid' => (string) Str::ulid(),
            'shop_id'     => $shop->id,
        ]);
        $connection->table('category_product')->insert([
            'product_id'  => $export_item->product_id,
            'category_id' => $category_id,
        ]);
        $attribute_id = $connection->table('attributes')->insertGetId([
            'family_ulid' => (string) Str::ulid(),
            'shop_id'     => $shop->id,
        ]);
        $connection->table('product_to_attributes')->insert([
            'product_id'       => $export_item->product_id,
            'attribute_id'     => $attribute_id,
            'shop_language_id' => $language_id,
            'text'             => 'Blue',
        ]);

        $contexts = [];
        Log::listen(static function (MessageLogged $message) use (&$contexts): void {
            $contexts[$message->message] = $message->context;
        });

        (new ProcessProductExportItemJob((int) $export_item->id))->handle();

        self::assertSame([
            'product_id'        => $export_item->product_id,
            'shop_id'           => $shop->id,
            'category_ids'      => [$category_id],
            'attribute_ids'     => [$attribute_id],
            'manufacturer_id'   => 0,
            'brand_id'          => 0,
            'shop_language_ids' => [$language_id],
        ], $contexts['Prepared export payload with shop-scoped catalog entities'] ?? null);

        $summary = $contexts['Export payload entity resolution summary'] ?? [];
        self::assertSame(1, $summary['categories_total'] ?? null);
        self::assertSame(1, $summary['attributes_total'] ?? null);
        self::assertSame(0, $summary['specials_total'] ?? null);
        self::assertSame(0, $summary['discounts_total'] ?? null);
    }

    /**
     * @param  int|array{0: mixed, 1: int}  $answer  a cURL error number, or the body and status of the answer
     */
    #[DataProvider('exportAnswers')]
    public function test_it_marks_a_failed_export_only_when_its_result_in_the_shop_is_unknown(int|array $answer, bool $is_unknown): void
    {
        Http::fake([
            'shop-export-test.local/api/login'   => Http::response(['api_token' => 'auth-token-1'], 200),
            'shop-export-test.local/api/export*' => is_array($answer)
                ? Http::response(...$answer)
                : Http::failedConnection("cURL error $answer: failed (see docs) for https://shop-export-test.local/api/export?api_token=auth-token-1"),
        ]);

        [$export_item] = $this->makeOpenCartExportItem();

        (new ProcessProductExportItemJob((int) $export_item->id))->handle();

        $this->assertFailedExport($export_item, $is_unknown);
        self::assertStringNotContainsString('auth-token-1', (string) $export_item->error_message);
    }

    /**
     * @return array<string, array{0: int|array{0: mixed, 1: int}, 1: bool}>
     */
    public static function exportAnswers(): array
    {
        return [
            'timeout'                         => [28, true],
            'connection closed'               => [52, true],
            'host not found'                  => [6, false],
            'connection refused'              => [7, false],
            'server error'                    => [['', 503], true],
            'server error with a message'     => [[['error' => 'cache failed'], 500], true],
            'success without a product ID'    => [[['success' => true], 200], true],
            'warning'                         => [[['warning' => 'Check the product', 'id' => 777], 200], true],
            'warning next to an empty error'  => [[['error' => [], 'warning' => 'Check the product'], 200], true],
            'client error'                    => [['Unprocessable', 422], false],
            'error message with success code' => [[['error' => 'Product data was rejected'], 200], false],
        ];
    }

    public function test_a_failed_login_after_a_refused_token_does_not_mark_the_export(): void
    {
        Http::fake([
            'shop-export-test.local/api/login'   => Http::failedConnection('cURL error 28: timed out'),
            'shop-export-test.local/api/export*' => Http::response('Unauthorized', 401),
        ]);

        [$export_item] = $this->makeOpenCartExportItem(['options' => ['auth_api_token' => 'old-token']]);

        (new ProcessProductExportItemJob((int) $export_item->id))->handle();

        $this->assertFailedExport($export_item, false);
        Http::assertSent(static fn (Request $request): bool => str_contains($request->url(), '/api/export'));
    }

    #[TestWith([ProductExportItemsStatusEnum::PROCESSING, true])]
    #[TestWith([ProductExportItemsStatusEnum::QUEUED, false])]
    public function test_the_failed_callback_marks_only_an_export_that_was_running(ProductExportItemsStatusEnum $status, bool $is_unknown): void
    {
        [$export_item] = $this->makeOpenCartExportItem();
        $export_item->update(['status' => $status->value]);

        (new ProcessProductExportItemJob((int) $export_item->id))->failed(new RuntimeException('worker timeout'));

        $this->assertFailedExport($export_item, $is_unknown);
    }

    public function test_a_batch_requires_review_until_its_unknown_export_succeeds(): void
    {
        Http::fake([
            'shop-export-test.local/api/login'   => Http::response(['api_token' => 'auth-token-1'], 200),
            'shop-export-test.local/api/export*' => Http::sequence()->push('', 503)->push(['id' => 777], 200),
        ]);

        [$export_item] = $this->makeOpenCartExportItem();
        $batch         = ProductImportBatch::query()->findOrFail((int) $export_item->batchable_id);

        (new ProcessProductExportItemJob((int) $export_item->id))->handle();

        $batch->refresh();
        self::assertTrue($batch->getOption('export_review_required'));
        self::assertStringContainsString('Product #' . $export_item->product_id, (string) $batch->getOption('export_review_message'));

        // The sync queue of the tests runs the job at once.
        app(ProductExportQueueService::class)->retryFailedForImportBatches(collect([$batch]), true);

        $batch->refresh();
        self::assertSame(ProductExportItemsStatusEnum::EXPORTED->value, $export_item->refresh()->status);
        self::assertFalse($batch->getOption('export_review_required'));
        self::assertNull($batch->getOption('export_review_message'));
    }

    private function assertFailedExport(ProductExportItem $export_item, bool $is_unknown): void
    {
        $export_item->refresh();
        $payload = (array) $export_item->payload;

        self::assertSame(ProductExportItemsStatusEnum::FAILED->value, $export_item->status);
        self::assertSame($is_unknown ? true : null, $payload['remote_outcome_ambiguous'] ?? null);
        self::assertSame($is_unknown ? 'remote_outcome_unknown' : null, $payload['failure_reason'] ?? null);
        self::assertSame($is_unknown, str_contains((string) $export_item->error_message, 'inspect the shop before retrying'));
    }

    /**
     * @param  array<string, mixed>  $shop_override
     * @return array{0: ProductExportItem, 1: Shop}
     */
    private function makeOpenCartExportItem(array $shop_override = []): array
    {
        $import_batch = ProductImportBatch::query()->create([
            'user_id'         => null,
            'source_type'     => ProductImportBatchesSourceTypeEnum::ADMIN_PANEL->value,
            'source_name'     => 'export-failure-test',
            'source_path'     => null,
            'status'          => ProductImportBatchesStatusEnum::NEW->value,
            'total_items'     => 1,
            'processed_items' => 0,
            'failed_items'    => 0,
            'options'         => [],
            'started_at'      => now(),
            'finished_at'     => null,
        ]);

        $import_item = ProductImportItem::query()->create([
            'product_import_batch_id' => (int) $import_batch->id,
            'product_id'              => null,
            'payload'                 => ['source_meta' => ['row_number' => 1]],
            'status'                  => ProductImportItemsStatusEnum::SUCCESSED->value,
            'error_message'           => null,
            'processed_at'            => now(),
        ]);

        $product = Product::query()->create([
            'product_import_item_id' => (int) $import_item->id,
            'family_ulid'            => (string) Str::ulid(),
            'marked_to_shop'         => null,
            'model'                  => 'FAILED-EXPORT-MODEL',
            'sku'                    => 'FAILED-EXPORT-SKU',
            'ean'                    => '5900000000001',
            'quantity'               => 10,
            'minimum'                => 1,
            'image'                  => null,
            'price'                  => 100.50,
            'is_active'              => true,
            'date_available'         => now(),
            'date_added'             => now(),
        ]);

        $import_item->update([
            'product_id' => (int) $product->id,
        ]);

        $shop = Shop::query()->create(array_merge([
            'name'                       => 'OpenCart Test Shop',
            'type'                       => 'opencart 3',
            'base_url'                   => 'https://shop-export-test.local',
            'api_url'                    => 'https://shop-export-test.local',
            'api_token'                  => 'master-token',
            'part_api_url_login'         => '/api/login',
            'part_api_url_export_prods'  => '/api/export',
            'part_api_url_update_prods'  => '/api/update',
            'part_api_url_restore_prods' => '/api/restore',
            'is_active'                  => true,
            'options'                    => [
                'api_timeout'  => 10,
                'api_username' => 'api-user',
            ],
        ], $shop_override));

        ProductShop::query()->create([
            'product_import_batch_id' => (int) $import_batch->id,
            'product_id'              => (int) $product->id,
            'shop_id'                 => (int) $shop->id,
            'external_product_id'     => null,
        ]);

        $export_item = ProductExportItem::query()->create([
            'batchable_type' => ProductImportBatch::class,
            'batchable_id'   => (int) $import_batch->id,
            'product_id'     => (int) $product->id,
            'payload'        => [
                'operation'            => 'export',
                'shop_id'              => (int) $shop->id,
                'requested_product_id' => (int) $product->id,
            ],
            'status'        => ProductExportItemsStatusEnum::PROCESSING->value,
            'error_message' => null,
            'processed_at'  => null,
        ]);

        return [$export_item, $shop];
    }

    private function recreateSchema(): void
    {
        Schema::dropIfExists('brand_shop');
        Schema::dropIfExists('manufacturer_shop');
        Schema::dropIfExists('attribute_shop');
        Schema::dropIfExists('category_shop');
        Schema::dropIfExists('product_to_manufacturer_brand');
        Schema::dropIfExists('brand_descriptions');
        Schema::dropIfExists('manufacturer_descriptions');
        Schema::dropIfExists('brands');
        Schema::dropIfExists('manufacturers');
        Schema::dropIfExists('attribute_descriptions');
        Schema::dropIfExists('attributes');
        Schema::dropIfExists('product_discounts');
        Schema::dropIfExists('product_specials');
        Schema::dropIfExists('product_to_attributes');
        Schema::dropIfExists('category_descriptions');
        Schema::dropIfExists('categories');
        Schema::dropIfExists('category_product');
        Schema::dropIfExists('product_images');
        Schema::dropIfExists('product_descriptions');
        Schema::dropIfExists('seo_urls');
        Schema::dropIfExists('product_export_items');
        Schema::dropIfExists('product_shop');
        Schema::dropIfExists('products');
        Schema::dropIfExists('product_import_items');
        Schema::dropIfExists('product_import_batches');
        Schema::dropIfExists('shop_languages');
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
            $table->string('part_api_url_update_prods')->nullable();
            $table->string('part_api_url_restore_prods')->nullable();
            $table->boolean('is_active')->default(true);
            $table->json('options')->nullable();
            $table->timestamps();
        });

        Schema::create('shop_languages', static function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('shop_id');
            $table->string('code');
            $table->string('name');
            $table->boolean('is_default')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('product_import_batches', static function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('source_type', 100)->default('admin_panel');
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

        Schema::create('product_import_items', static function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('product_import_batch_id');
            $table->unsignedBigInteger('product_id')->nullable();
            $table->json('payload')->nullable();
            $table->string('status', 100)->nullable()->default('new');
            $table->text('error_message')->nullable();
            $table->timestamp('processed_at')->nullable();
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

        Schema::create('product_descriptions', static function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('shop_language_id')->nullable();
            $table->string('name')->nullable();
            $table->text('description')->nullable();
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->text('meta_keywords')->nullable();
            $table->timestamps();
        });

        Schema::create('product_images', static function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('product_id');
            $table->string('image')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('category_product', static function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('category_id');
            $table->timestamps();
        });

        Schema::create('categories', static function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('shop_id')->nullable();
            $table->string('family_ulid', 26)->nullable();
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('category_shop', static function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('category_id');
            $table->unsignedBigInteger('shop_id');
            $table->unsignedBigInteger('external_category_id')->nullable();
            $table->timestamps();
            $table->unique(['category_id', 'shop_id']);
        });

        Schema::create('category_descriptions', static function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('category_id');
            $table->unsignedBigInteger('shop_language_id')->nullable();
            $table->string('name')->nullable();
            $table->text('description')->nullable();
            $table->string('h1_title')->nullable();
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->text('meta_keywords')->nullable();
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

        Schema::create('attributes', static function (Blueprint $table): void {
            $table->id();
            $table->string('family_ulid', 26)->nullable();
            $table->unsignedBigInteger('shop_id')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(1);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('attribute_descriptions', static function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('attribute_id');
            $table->unsignedBigInteger('shop_language_id')->nullable();
            $table->string('name')->nullable();
            $table->timestamps();
        });

        Schema::create('attribute_shop', static function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('attribute_id');
            $table->unsignedBigInteger('shop_id');
            $table->unsignedBigInteger('external_attribute_id')->nullable();
            $table->timestamps();
            $table->unique(['attribute_id', 'shop_id']);
        });

        Schema::create('manufacturers', static function (Blueprint $table): void {
            $table->id();
            $table->string('family_ulid', 26)->nullable();
            $table->unsignedBigInteger('shop_id')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(1);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('manufacturer_descriptions', static function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('manufacturer_id');
            $table->unsignedBigInteger('shop_language_id')->nullable();
            $table->string('name')->nullable();
            $table->timestamps();
        });

        Schema::create('manufacturer_shop', static function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('manufacturer_id');
            $table->unsignedBigInteger('shop_id');
            $table->unsignedBigInteger('external_manufacturer_id')->nullable();
            $table->timestamps();
            $table->unique(['manufacturer_id', 'shop_id']);
        });

        Schema::create('brands', static function (Blueprint $table): void {
            $table->id();
            $table->string('family_ulid', 26)->nullable();
            $table->unsignedBigInteger('shop_id')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(1);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('brand_descriptions', static function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('brand_id');
            $table->unsignedBigInteger('shop_language_id')->nullable();
            $table->string('name')->nullable();
            $table->timestamps();
        });

        Schema::create('brand_shop', static function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('brand_id');
            $table->unsignedBigInteger('shop_id');
            $table->unsignedBigInteger('external_brand_id')->nullable();
            $table->timestamps();
            $table->unique(['brand_id', 'shop_id']);
        });

        Schema::create('product_to_manufacturer_brand', static function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('manufacturer_id')->nullable();
            $table->unsignedBigInteger('brand_id')->nullable();
            $table->timestamps();
            $table->unique('product_id');
        });

        Schema::create('product_specials', static function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('user_group_id')->nullable();
            $table->decimal('price', 15, 4)->default(0);
            $table->integer('priority')->default(0);
            $table->string('date_start')->nullable();
            $table->string('date_end')->nullable();
            $table->timestamps();
        });

        Schema::create('product_discounts', static function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('user_group_id')->nullable();
            $table->integer('quantity')->default(0);
            $table->decimal('price', 15, 4)->default(0);
            $table->integer('priority')->default(0);
            $table->string('date_start')->nullable();
            $table->string('date_end')->nullable();
            $table->timestamps();
        });

        Schema::create('seo_urls', static function (Blueprint $table): void {
            $table->id();
            $table->morphs('seoable');
            $table->unsignedBigInteger('shop_language_id')->nullable();
            $table->string('query_value')->nullable();
            $table->string('keyword')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }
}
