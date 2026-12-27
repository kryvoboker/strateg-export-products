<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Enums\Product\Export\ProductExportItemsStatusEnum;
use App\Enums\Product\Update\ProductUpdateBatchesStatusEnum;
use App\Enums\Product\Update\ProductUpdateItemsStatusEnum;
use App\Jobs\Traits\InteractsWithShopApi;
use App\Models\Products\Exports\ProductExportItem;
use App\Models\Products\Product;
use App\Models\Products\ProductBackups;
use App\Models\Products\ProductShop;
use App\Models\Products\Updates\ProductUpdateBatch;
use App\Models\Products\Updates\ProductUpdateItem;
use App\Models\Shops\Shop;
use App\Services\Products\Payload\ProductPayloadBuilderService;
use App\Services\Products\Payload\ProductUpdateScopeService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class ProcessProductUpdateItemJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;
    use InteractsWithShopApi;

    private const string STOPPED_MESSAGE = 'The update was stopped before its result was saved. The result in the shop is unknown; check the product in the shop.';

    public function __construct(public int $product_update_item_id)
    {
    }

    public function handle(): void
    {
        $product_update_item = ProductUpdateItem::query()->find($this->product_update_item_id);
        if (! $product_update_item instanceof ProductUpdateItem) {
            return;
        }

        $payload             = normalize_array_payload($product_update_item->payload);
        $shop_id             = integer_value(Arr::get($payload, 'shop_id', 0));
        $product_id          = (int) ($product_update_item->product_id ?? 0);
        $product_export_item = $this->resolveOrCreateProductExportItem($product_update_item, $product_id, $shop_id, $payload);

        $product_update_item->update([
            'status'        => ProductUpdateItemsStatusEnum::PROCESSING->value,
            'error_message' => null,
            'processed_at'  => null,
        ]);

        if ($product_export_item instanceof ProductExportItem) {
            $product_export_item->update([
                'status'        => ProductExportItemsStatusEnum::PROCESSING->value,
                'error_message' => null,
                'processed_at'  => null,
            ]);
        }

        try {
            if ($shop_id <= 0 || $product_id <= 0) {
                throw new RuntimeException('Missing shop_id or product_id for update');
            }

            $shop = Shop::query()->find($shop_id);
            if (! $shop instanceof Shop) {
                throw new RuntimeException('Shop not found for update');
            }

            $product = Product::query()->find($product_id);
            if (! $product instanceof Product) {
                throw new RuntimeException('Product not found for update');
            }

            $product_shop = ProductShop::query()
                ->where('product_id', $product_id)
                ->where('shop_id', $shop_id)
                ->orderByDesc('id')
                ->first();

            if (! $product_shop instanceof ProductShop) {
                throw new RuntimeException('Product is not bound to selected shop');
            }

            $external_product_id = (int) ($product_shop->external_product_id ?? 0);
            if ($external_product_id <= 0) {
                throw new RuntimeException('External product id is missing for update');
            }

            $update_directives = $this->buildApiUpdateDirectives(normalize_array_payload(Arr::get($payload, 'update_instructions')));
            $scope_service     = app(ProductUpdateScopeService::class);

            if (! array_any($update_directives, static fn (array $fields): bool => $scope_service->hasChange($fields))) {
                throw new RuntimeException('No fields are selected for the update');
            }

            $backup_response = $this->sendBackupRequest($shop, $product, $external_product_id);
            if (! $backup_response->successful()) {
                throw new RuntimeException($this->buildFailedApiResponseMessage('Backup API', $backup_response));
            }

            $backup_payload = $backup_response->json();
            if (! is_array($backup_payload)) {
                throw new RuntimeException('Backup API response is not a JSON object');
            }

            $backup_product_id = $this->resolveProductIdFromBackupPayload($backup_payload);
            if ($backup_product_id <= 0) {
                throw new RuntimeException('Backup payload does not contain valid product id');
            }

            if ($backup_product_id !== $external_product_id) {
                throw new RuntimeException('Backup belongs to product ' . $backup_product_id . ' instead of ' . $external_product_id);
            }

            $created_backup = ProductBackups::createUsingBackupForProduct($product_id, [
                'shop_id'             => $shop_id,
                'external_product_id' => $external_product_id,
                'backup_product_id'   => $backup_product_id,
                'backup_payload'      => $backup_payload,
                'received_at'         => now()->toDateTimeString(),
            ], $shop_id, (string) $external_product_id);

            $request_payload = $this->buildRequestPayload(
                $product,
                $shop_id,
                normalize_array_payload(Arr::get($payload, 'update_instructions')),
                normalize_array_payload(Arr::get($payload, 'update_scope')),
            );
            Log::channel('daily')->info('Prepared update payload with shop-scoped catalog entities', [
                'product_id'        => $product_id,
                'shop_id'           => $shop_id,
                'category_ids'      => $this->pluckEntityIds($request_payload, 'categories', 'id'),
                'attribute_ids'     => $this->pluckEntityIds($request_payload, 'attributes', 'attribute_id'),
                'manufacturer_id'   => integer_value(Arr::get($request_payload, 'product.manufacturer_id')),
                'brand_id'          => integer_value(Arr::get($request_payload, 'product.brand_id')),
                'shop_language_ids' => $this->pluckEntityIds($request_payload, 'shop_languages', 'id'),
            ]);
            $response = $this->sendUpdateRequest($shop, $request_payload, $external_product_id);

            if (! $response->successful()) {
                throw new RuntimeException($this->buildFailedApiResponseMessage('Update API', $response));
            }

            DB::transaction(function () use ($product_update_item, $product_export_item, $payload, $request_payload, $response, $created_backup, $backup_product_id): void {
                $product_update_item->update([
                    'status'        => ProductUpdateItemsStatusEnum::SUCCESSED->value,
                    'error_message' => null,
                    'processed_at'  => now(),
                    'payload'       => [
                        ...$payload,
                        'operation'         => 'update',
                        'request_payload'   => $request_payload,
                        'response_status'   => $response->status(),
                        'response_body'     => $this->truncateResponseBody($response->body()),
                        'backup_id'         => (int) $created_backup->id,
                        'backup_product_id' => $backup_product_id,
                    ],
                ]);

                if ($product_export_item instanceof ProductExportItem) {
                    $product_export_item->update([
                        'status'        => ProductExportItemsStatusEnum::EXPORTED->value,
                        'error_message' => null,
                        'processed_at'  => now(),
                        'payload'       => [
                            ...(is_array($product_export_item->payload) ? $product_export_item->payload : []),
                            ...$payload,
                            'operation'         => 'update',
                            'request_payload'   => $request_payload,
                            'response_status'   => $response->status(),
                            'response_body'     => $this->truncateResponseBody($response->body()),
                            'backup_id'         => (int) $created_backup->id,
                            'backup_product_id' => $backup_product_id,
                        ],
                    ]);
                }
            });
        } catch (Throwable $exception) {
            Log::channel('stack')->error('Failed to update product with id ' . $product_id . ' for shop with id ' . $shop_id, [
                'error_msg'  => $exception->getMessage(),
                'file'       => $exception->getFile(),
                'line'       => $exception->getLine(),
                'product_id' => $product_id,
                'shop_id'    => $shop_id,
            ]);

            DB::transaction(static function () use ($product_update_item, $product_export_item, $payload, $exception): void {
                // A rolled back success is still in the models, and they would not save what they think is stored.
                $product_update_item->refresh();
                $product_export_item?->refresh();

                $product_update_item->update([
                    'status'        => ProductUpdateItemsStatusEnum::FAILED->value,
                    'error_message' => Str::limit(Str::trim($exception->getMessage()), 10000),
                    'processed_at'  => now(),
                ]);

                if ($product_export_item instanceof ProductExportItem) {
                    $product_export_item->update([
                        'status'        => ProductExportItemsStatusEnum::FAILED->value,
                        'error_message' => Str::limit(Str::trim($exception->getMessage()), 10000),
                        'processed_at'  => now(),
                        'payload'       => [
                            ...(is_array($product_export_item->payload) ? $product_export_item->payload : []),
                            ...$payload,
                            'operation' => 'update',
                        ],
                    ]);
                }
            });
        } finally {
            $this->syncBatchStatusByUpdateItems((int) $product_update_item->product_update_batch_id);
        }
    }

    /**
     * The queue calls this after a timeout, and for the abandoned job of a killed worker instead of handle().
     */
    public function failed(?Throwable $exception): void
    {
        $product_update_item = ProductUpdateItem::query()->find($this->product_update_item_id);
        if (! $product_update_item instanceof ProductUpdateItem) {
            return;
        }

        $batch_id = (int) $product_update_item->product_update_batch_id;
        $result   = ['error_message' => self::STOPPED_MESSAGE, 'processed_at' => now()];

        DB::transaction(function () use ($product_update_item, $batch_id, $result): void {
            ProductUpdateItem::query()
                ->whereKey($product_update_item->id)
                ->where('status', ProductUpdateItemsStatusEnum::PROCESSING->value)
                ->update(['status' => ProductUpdateItemsStatusEnum::FAILED->value, ...$result]);

            $this->pairedExportItemQuery($batch_id, (int) $product_update_item->product_id, integer_value($product_update_item->getPayloadValue('shop_id')))
                ->where('status', ProductExportItemsStatusEnum::PROCESSING->value)
                ->update(['status' => ProductExportItemsStatusEnum::FAILED->value, ...$result]);
        });

        // Also for a saved result: the worker can stop before it updates the batch.
        $this->syncBatchStatusByUpdateItems($batch_id);

        Log::channel('stack')->error('Update job was stopped', [
            'product_update_item_id' => $this->product_update_item_id,
            'error_msg'              => $exception?->getMessage(),
        ]);
    }

    /**
     * @return Builder<ProductExportItem>
     */
    private function pairedExportItemQuery(int $batch_id, int $product_id, int $shop_id): Builder
    {
        return ProductExportItem::query()
            ->forBatchable(ProductUpdateBatch::class, $batch_id)
            ->where('product_id', $product_id)
            ->where('payload->shop_id', $shop_id)
            ->where('payload->operation', 'update');
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function resolveOrCreateProductExportItem(
        ProductUpdateItem $product_update_item,
        int $product_id,
        int $shop_id,
        array $payload,
    ): ?ProductExportItem {
        $batch_id = (int) ($product_update_item->product_update_batch_id ?? 0);
        if ($batch_id <= 0 || $product_id <= 0 || $shop_id <= 0) {
            return null;
        }

        $existing_product_export_item = $this->pairedExportItemQuery($batch_id, $product_id, $shop_id)
            ->orderByDesc('id')
            ->first();

        if ($existing_product_export_item instanceof ProductExportItem) {
            return $existing_product_export_item;
        }

        return ProductExportItem::query()->create([
            'batchable_type' => ProductUpdateBatch::class,
            'batchable_id'   => $batch_id,
            'product_id'     => $product_id,
            'payload'        => [
                ...$payload,
                'operation' => 'update',
            ],
            'status'        => ProductExportItemsStatusEnum::PROCESSING->value,
            'error_message' => null,
            'processed_at'  => null,
        ]);
    }

    /**
     * @param  array<string, mixed>  $update_instructions
     * @param  array<string, mixed>  $update_scope
     * @return array<string, mixed>
     */
    private function buildRequestPayload(Product $product, int $shop_id, array $update_instructions = [], array $update_scope = []): array
    {
        $payload = app(ProductPayloadBuilderService::class)->build($product, $shop_id, [
            'include_product_binding_fields' => true,
            'update_directives'              => $this->buildApiUpdateDirectives($update_instructions),
        ]);
        $payload = app(ProductUpdateScopeService::class)->apply($payload, $shop_id, $update_scope);

        Log::channel('daily')->debug('Update payload entity resolution summary', [
            'product_id'               => (int) $product->id,
            'shop_id'                  => $shop_id,
            'categories_total'         => count(array_value(Arr::get($payload, 'categories'))),
            'attributes_total'         => count(array_value(Arr::get($payload, 'attributes'))),
            'specials_total'           => count(array_value(Arr::get($payload, 'specials'))),
            'discounts_total'          => count(array_value(Arr::get($payload, 'discounts'))),
            'external_product_id'      => Arr::get($payload, 'product.external_product_id'),
            'external_manufacturer_id' => Arr::get($payload, 'manufacturer_brand.external_manufacturer_id'),
            'external_brand_id'        => Arr::get($payload, 'manufacturer_brand.external_brand_id'),
        ]);

        return $payload;
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return list<int>
     */
    private function pluckEntityIds(array $payload, string $entities_key, string $id_key): array
    {
        return array_map(
            integer_value(...),
            array_values(Arr::pluck(array_value(Arr::get($payload, $entities_key)), $id_key)),
        );
    }

    /**
     * @param  array<string, mixed>  $update_instructions
     * @return array<string, array<string, array{action:string,value:mixed}>>
     */
    private function buildApiUpdateDirectives(array $update_instructions): array
    {
        $result = [];

        foreach ($update_instructions as $sheet_name => $sheet_data) {
            if (! is_array($sheet_data)) {
                continue;
            }

            $sheet_fields = Arr::get($sheet_data, 'fields', []);
            if (! is_array($sheet_fields) || $sheet_fields === []) {
                continue;
            }

            $normalized_fields = [];
            foreach ($sheet_fields as $field_key => $field_instruction) {
                if (! is_array($field_instruction)) {
                    continue;
                }

                $action = Str::trim(string_value(Arr::get($field_instruction, 'action', '')));
                if (! in_array($action, ['set', 'delete', 'no_change', 'skip'], true)) {
                    continue;
                }

                if ($action === 'skip') {
                    continue;
                }

                $normalized_fields[(string) $field_key] = [
                    'action' => $action,
                    'value'  => Arr::get($field_instruction, 'value'),
                ];
            }

            if ($normalized_fields === []) {
                continue;
            }

            $result[(string) $sheet_name] = $normalized_fields;
        }

        return $result;
    }

    /**
     * @throws ConnectionException
     */
    private function sendBackupRequest(Shop $shop, Product $product, int $external_product_id): Response
    {
        if ($this->isOpenCartShop($shop)) {
            return $this->sendOpenCartBackupRequest($shop, $product, $external_product_id);
        }

        return $this->sendDefaultBackupRequest($shop, $product, $external_product_id);
    }

    /**
     * @param  array<string, mixed>  $request_payload
     *
     * @throws ConnectionException
     */
    private function sendUpdateRequest(Shop $shop, array $request_payload, int $external_product_id): Response
    {
        if ($this->isOpenCartShop($shop)) {
            return $this->sendOpenCartUpdateRequest($shop, $request_payload, $external_product_id);
        }

        return $this->sendDefaultUpdateRequest($shop, $request_payload, $external_product_id);
    }

    /**
     * @throws ConnectionException
     */
    private function sendDefaultBackupRequest(Shop $shop, Product $product, int $external_product_id): Response
    {
        $options  = is_array($shop->options) ? $shop->options : [];
        $endpoint = Str::trim(string_value(Arr::get($options, 'product_backup_endpoint', '')));
        if ($endpoint === '') {
            $endpoint = Str::trim(string_value(Arr::get($options, 'part_api_url_backup_prods', '')));
        }

        if ($endpoint === '') {
            $endpoint = Str::trim((string) ($shop->part_api_url_backup_prods ?? ''));
        }

        if ($endpoint === '') {
            throw new RuntimeException('Missing product backup endpoint');
        }

        $base_url = $this->resolveBaseUrlForDefaultApi($shop);
        $timeout  = max((int) string_value(Arr::get($options, 'api_timeout', 30)), 5);
        $url      = $this->resolveAbsoluteEndpointUrl($base_url, $endpoint, 'product backup');

        $request = Http::timeout($timeout)->asForm();
        $request = $this->applyDebugCookieForDevelopment($request);

        $api_token = Str::trim(string_value(Arr::get($options, 'api_token', '')));
        if ($api_token !== '') {
            $request = $request->withToken($api_token);
        }

        return $request->post($url, [
            'shop_id'             => (int) $shop->id,
            'product_id'          => (int) $product->id,
            'external_product_id' => $external_product_id,
            'operation'           => 'backup',
        ]);
    }

    /**
     * @param  array<string, mixed>  $request_payload
     *
     * @throws ConnectionException
     */
    private function sendDefaultUpdateRequest(Shop $shop, array $request_payload, int $external_product_id): Response
    {
        $options = is_array($shop->options) ? $shop->options : [];

        $endpoint = Str::trim(string_value(Arr::get($options, 'product_update_endpoint', '')));
        if ($endpoint === '') {
            $endpoint = Str::trim(string_value(Arr::get($options, 'part_api_url_update_prods', '')));
        }

        if ($endpoint === '') {
            $endpoint = Str::trim((string) ($shop->part_api_url_update_prods ?? ''));
        }

        if ($endpoint === '') {
            $endpoint = Str::trim((string) ($shop->part_api_url_export_prods ?? ''));
        }

        if ($endpoint === '') {
            throw new RuntimeException('Missing product update endpoint');
        }

        $base_url = $this->resolveBaseUrlForDefaultApi($shop);
        $timeout  = max((int) string_value(Arr::get($options, 'api_timeout', 30)), 5);
        $url      = $this->resolveAbsoluteEndpointUrl($base_url, $endpoint, 'product update');

        $request = Http::timeout($timeout)->asForm();
        $request = $this->applyDebugCookieForDevelopment($request);

        $api_token = Str::trim(string_value(Arr::get($options, 'api_token', '')));
        if ($api_token !== '') {
            $request = $request->withToken($api_token);
        }

        return $request->post($url, [
            ...$request_payload,
            'operation'           => 'update',
            'external_product_id' => $external_product_id,
        ]);
    }

    /**
     * @throws ConnectionException
     */
    private function sendOpenCartBackupRequest(Shop $shop, Product $product, int $external_product_id): Response
    {
        $options      = is_array($shop->options) ? $shop->options : [];
        $timeout      = max((int) string_value(Arr::get($options, 'api_timeout', 30)), 5);
        $api_base_url = $this->resolveApiBaseUrl($shop);
        $backup_url   = $this->resolveBackupUrl($shop, $api_base_url);

        $payload = [
            'shop_id'             => (int) $shop->id,
            'product_id'          => (int) $product->id,
            'external_product_id' => $external_product_id,
            'operation'           => 'backup',
        ];

        return $this->shopApiSendAuthenticatedOpenCartRequest(
            $shop,
            $api_base_url,
            $timeout,
            'Update backup API',
            fn (string $auth_api_token): Response => $this->sendOpenCartRequestWithAuthApiToken($backup_url, $auth_api_token, $payload, $timeout),
        );
    }

    /**
     * @param  array<string, mixed>  $request_payload
     *
     * @throws ConnectionException
     */
    private function sendOpenCartUpdateRequest(Shop $shop, array $request_payload, int $external_product_id): Response
    {
        $options      = is_array($shop->options) ? $shop->options : [];
        $timeout      = max((int) string_value(Arr::get($options, 'api_timeout', 30)), 5);
        $api_base_url = $this->resolveApiBaseUrl($shop);
        $update_url   = $this->resolveUpdateUrl($shop, $api_base_url);

        $payload = [
            ...$request_payload,
            'operation'           => 'update',
            'external_product_id' => $external_product_id,
        ];

        return $this->shopApiSendAuthenticatedOpenCartRequest(
            $shop,
            $api_base_url,
            $timeout,
            'Update API',
            fn (string $auth_api_token): Response => $this->sendOpenCartRequestWithAuthApiToken($update_url, $auth_api_token, $payload, $timeout),
        );
    }

    /**
     * @param  array<mixed>  $backup_payload
     */
    private function resolveProductIdFromBackupPayload(array $backup_payload): int
    {
        $candidate_paths = [
            'product_id',
            'id',
            'data.product_id',
            'data.id',
            'product.id',
            'product.product_id',
            'result.id',
            'result.product_id',
        ];

        foreach ($candidate_paths as $candidate_path) {
            $candidate_id = Arr::get($backup_payload, $candidate_path);
            if (is_numeric($candidate_id) && (int) $candidate_id > 0) {
                return (int) $candidate_id;
            }
        }

        return 0;
    }

    private function isOpenCartShop(Shop $shop): bool
    {
        return $this->shopApiIsOpenCartShop($shop);
    }

    private function resolveBaseUrlForDefaultApi(Shop $shop): string
    {
        return $this->shopApiResolveBaseUrlForDefaultApi($shop);
    }

    private function resolveApiBaseUrl(Shop $shop): string
    {
        return $this->shopApiResolveApiBaseUrl($shop);
    }

    private function resolveUpdateUrl(Shop $shop, string $api_base_url): string
    {
        $options                   = is_array($shop->options) ? $shop->options : [];
        $part_api_url_update_prods = Str::trim(string_value(Arr::get($options, 'part_api_url_update_prods', '')));
        if ($part_api_url_update_prods === '') {
            $part_api_url_update_prods = Str::trim((string) ($shop->part_api_url_update_prods ?? ''));
        }

        if ($part_api_url_update_prods === '') {
            $part_api_url_update_prods = Str::trim((string) ($shop->part_api_url_export_prods ?? ''));
        }

        if ($part_api_url_update_prods === '') {
            throw new RuntimeException('Missing part_api_url_update_prods/part_api_url_export_prods for update API');
        }

        return $this->resolveAbsoluteEndpointUrl($api_base_url, $part_api_url_update_prods, 'opencart product update');
    }

    private function resolveBackupUrl(Shop $shop, string $api_base_url): string
    {
        $options                   = is_array($shop->options) ? $shop->options : [];
        $part_api_url_backup_prods = Str::trim(string_value(Arr::get($options, 'part_api_url_backup_prods', '')));
        if ($part_api_url_backup_prods === '') {
            $part_api_url_backup_prods = Str::trim((string) ($shop->part_api_url_backup_prods ?? ''));
        }

        if ($part_api_url_backup_prods === '') {
            throw new RuntimeException('Missing part_api_url_backup_prods for backup API');
        }

        return $this->resolveAbsoluteEndpointUrl($api_base_url, $part_api_url_backup_prods, 'opencart product backup');
    }

    /**
     * @param  array<string, mixed>  $request_payload
     *
     * @throws ConnectionException
     */
    private function sendOpenCartRequestWithAuthApiToken(
        string $url,
        string $auth_api_token,
        array $request_payload,
        int $timeout,
    ): Response {
        return $this->shopApiSendOpenCartRequestWithQueryAuthToken(
            $url,
            $auth_api_token,
            $request_payload,
            $timeout,
        );
    }

    private function applyDebugCookieForDevelopment(PendingRequest $request): PendingRequest
    {
        return $this->shopApiApplyDebugCookieForDevelopment($request);
    }

    private function truncateResponseBody(string $response_body): string
    {
        return $this->shopApiTruncateResponseBody($response_body);
    }

    private function resolveAbsoluteEndpointUrl(string $base_url, string $endpoint, string $operation): string
    {
        return $this->shopApiResolveAbsoluteEndpointUrl($base_url, $endpoint, $operation);
    }

    private function buildFailedApiResponseMessage(string $operation, Response $response): string
    {
        return $this->shopApiBuildFailedResponseMessage($operation, $response);
    }

    private function syncBatchStatusByUpdateItems(int $batch_id): void
    {
        if ($batch_id <= 0) {
            return;
        }

        $batch = ProductUpdateBatch::query()->find($batch_id);
        if (! $batch instanceof ProductUpdateBatch) {
            return;
        }

        $status_rows = ProductUpdateItem::query()
            ->selectRaw('status, COUNT(*) AS status_total')
            ->where('product_update_batch_id', $batch_id)
            ->whereRaw("(payload->>'operation') = 'update'")
            ->groupBy('status')
            ->get();

        $status_totals      = $status_rows->pluck('status_total', 'status')->map(integer_value(...));
        $total_update_items = integer_value($status_totals->sum());

        if ($total_update_items <= 0) {
            return;
        }

        $processing_count = $status_totals->get(ProductUpdateItemsStatusEnum::PROCESSING->value, 0);
        $failed_count     = $status_totals->get(ProductUpdateItemsStatusEnum::FAILED->value, 0);
        $updated_count    = $status_totals->get(ProductUpdateItemsStatusEnum::SUCCESSED->value, 0);

        if ($processing_count > 0) {
            $batch->update([
                'status'          => ProductUpdateBatchesStatusEnum::PROCESSING->value,
                'total_items'     => $total_update_items,
                'processed_items' => max($updated_count + $failed_count, 0),
                'failed_items'    => max($failed_count, 0),
                'finished_at'     => null,
                'options'         => [
                    ...($batch->options ?? []),
                    'update_state'         => 'processing',
                    'update_total_items'   => $total_update_items,
                    'update_success_items' => $updated_count,
                    'update_failed_items'  => $failed_count,
                    'update_finished_at'   => null,
                ],
            ]);

            return;
        }

        $final_status = match (true) {
            $failed_count > 0 && $updated_count > 0   => ProductUpdateBatchesStatusEnum::PARTIAL_FAILED->value,
            $failed_count > 0 && $updated_count === 0 => ProductUpdateBatchesStatusEnum::FAILED->value,
            default                                   => ProductUpdateBatchesStatusEnum::COMPLETED->value,
        };

        $batch->update([
            'status'          => $final_status,
            'total_items'     => $total_update_items,
            'processed_items' => max($updated_count + $failed_count, 0),
            'failed_items'    => max($failed_count, 0),
            'finished_at'     => now(),
            'options'         => [
                ...($batch->options ?? []),
                'update_state'         => 'finished',
                'update_total_items'   => $total_update_items,
                'update_success_items' => $updated_count,
                'update_failed_items'  => $failed_count,
                'update_finished_at'   => now()->toDateTimeString(),
            ],
        ]);
    }
}
