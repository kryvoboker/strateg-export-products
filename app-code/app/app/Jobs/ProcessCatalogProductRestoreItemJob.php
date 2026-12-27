<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Enums\Product\Export\ProductExportItemsStatusEnum;
use App\Enums\Product\Update\ProductUpdateItemsStatusEnum;
use App\Jobs\Traits\InteractsWithShopApi;
use App\Models\Products\Exports\ProductExportItem;
use App\Models\Products\Product;
use App\Models\Products\ProductShop;
use App\Models\Products\Updates\ProductUpdateBatch;
use App\Models\Products\Updates\ProductUpdateItem;
use App\Models\Shops\Shop;
use App\Services\Products\Payload\ProductPayloadBuilderService;
use App\Services\Products\ProductRestoreBatchStatusService;
use App\Supports\Services\Products\ProductBackupRestoreService;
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

class ProcessCatalogProductRestoreItemJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;
    use InteractsWithShopApi;

    /**
     * For shops without their own snapshot format: the full local product goes with the backup.
     * For partial updates use ProcessProductUpdateItemJob.
     */
    private const string RESTORE_PAYLOAD_MODE = 'full';

    private const string STOPPED_MESSAGE = 'The restore was stopped before its result was saved. The result in the shop is unknown; check the product in the shop.';

    public function __construct(public int $product_update_item_id)
    {
    }

    public function handle(ProductBackupRestoreService $backup_restore_service): void
    {
        $product_update_item = ProductUpdateItem::query()->find($this->product_update_item_id);
        if (! $product_update_item instanceof ProductUpdateItem) {
            return;
        }

        $payload    = is_array($product_update_item->payload) ? $product_update_item->payload : [];
        $shop_id    = (int) Arr::get($payload, 'shop_id', 0);
        $product_id = (int) ($product_update_item->product_id ?? 0);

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
                throw new RuntimeException('Missing shop_id or product_id for restore');
            }

            $shop = Shop::query()->find($shop_id);
            if (! $shop instanceof Shop) {
                throw new RuntimeException('Shop not found for restore');
            }

            $product = Product::query()->find($product_id);
            if (! $product instanceof Product) {
                throw new RuntimeException('Product not found for restore');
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
                throw new RuntimeException('External product id is missing for restore');
            }

            $backup = $backup_restore_service->resolveLatestValidExternalSnapshotForProductShop(
                $product_id,
                $shop_id,
                $external_product_id,
            );

            if ($backup === null) {
                throw new RuntimeException('Valid unused external backup for product/shop not found');
            }

            $backup_payload = is_array($backup->payload) ? $backup->payload : [];
            // The update and delete jobs keep the shop's answer under this key, next to their own data.
            $shop_backup = array_value($backup_payload['backup_payload'] ?? null);

            $request_payload = $this->isShopSnapshot($shop_backup)
                ? $this->buildSnapshotRequestPayload($shop_backup, $external_product_id)
                : [
                    ...$this->buildRestoreProductPayload($product, $shop_id, $external_product_id),
                    'payload_mode'        => self::RESTORE_PAYLOAD_MODE,
                    'operation'           => 'restore',
                    'shop_id'             => $shop_id,
                    'product_id'          => $product_id,
                    'external_product_id' => $external_product_id,
                    'backup_id'           => (int) $backup->id,
                    'backup_source'       => (string) ($backup->backup_source ?? ''),
                    'backup_kind'         => (string) ($backup->backup_kind ?? ''),
                    'backup_payload'      => $backup_payload,
                ];

            $response = $this->sendRestoreRequest($shop, $request_payload);
            if (! $response->successful()) {
                throw new RuntimeException($this->buildFailedApiResponseMessage('Restore API', $response));
            }

            // The backup keeps the snapshot, so the two items do not store more copies of it.
            $logged_request_payload = Arr::except($request_payload, ['snapshot']);

            DB::transaction(function () use ($backup, $product_update_item, $product_export_item, $payload, $logged_request_payload, $response): void {
                $backup->markAsUsed();

                $product_update_item->update([
                    'status'        => ProductUpdateItemsStatusEnum::SUCCESSED->value,
                    'error_message' => null,
                    'processed_at'  => now(),
                    'payload'       => [
                        ...$payload,
                        'operation'       => 'restore',
                        'request_payload' => $logged_request_payload,
                        'response_status' => $response->status(),
                        'response_body'   => $this->truncateResponseBody($response->body()),
                        'backup_id'       => (int) $backup->id,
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
                            'operation'       => 'restore',
                            'request_payload' => $logged_request_payload,
                            'response_status' => $response->status(),
                            'response_body'   => $this->truncateResponseBody($response->body()),
                            'backup_id'       => (int) $backup->id,
                        ],
                    ]);
                }
            });
        } catch (Throwable $exception) {
            Log::channel('stack')->error('Failed to restore product with id ' . $product_id . ' for shop with id ' . $shop_id, [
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
                            'operation' => 'restore',
                        ],
                    ]);
                }
            });
        } finally {
            app(ProductRestoreBatchStatusService::class)->recalculate((int) $product_update_item->product_update_batch_id);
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

        $batch_id = integer_value($product_update_item->product_update_batch_id);
        $result   = ['error_message' => self::STOPPED_MESSAGE, 'processed_at' => now()];

        DB::transaction(function () use ($product_update_item, $batch_id, $result): void {
            ProductUpdateItem::query()
                ->whereKey($product_update_item->id)
                ->where('status', ProductUpdateItemsStatusEnum::PROCESSING->value)
                ->update(['status' => ProductUpdateItemsStatusEnum::FAILED->value, ...$result]);

            $this->pairedExportItemQuery(
                $batch_id,
                integer_value($product_update_item->product_id),
                integer_value($product_update_item->getPayloadValue('shop_id')),
            )
                ->where('status', ProductExportItemsStatusEnum::PROCESSING->value)
                ->update(['status' => ProductExportItemsStatusEnum::FAILED->value, ...$result]);
        });

        // Also for a saved result: the worker can stop before it updates the batch.
        app(ProductRestoreBatchStatusService::class)->recalculate($batch_id);

        Log::channel('stack')->error('Restore job was stopped', [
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
            ->where('payload->operation', 'restore');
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
                'operation' => 'restore',
            ],
            'status'        => ProductExportItemsStatusEnum::PROCESSING->value,
            'error_message' => null,
            'processed_at'  => null,
        ]);
    }

    /**
     * A shop that returns its own snapshot gets it back instead of the local product data.
     *
     * @param  array<mixed>  $shop_backup
     */
    private function isShopSnapshot(array $shop_backup): bool
    {
        return is_string($shop_backup['snapshot'] ?? null) && is_string($shop_backup['snapshot_sha256'] ?? null);
    }

    /**
     * The snapshot is sent as the text the shop returned: decoding it would lose nulls and empty lists in the form
     * encoding and break the checksum.
     *
     * @param  array<mixed>  $shop_backup
     * @return array<string, mixed>
     */
    private function buildSnapshotRequestPayload(array $shop_backup, int $external_product_id): array
    {
        return [
            'operation'           => 'restore',
            'external_product_id' => $external_product_id,
            'snapshot_version'    => $shop_backup['snapshot_version'] ?? null,
            'snapshot'            => $shop_backup['snapshot'],
            'snapshot_sha256'     => $shop_backup['snapshot_sha256'],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function buildRestoreProductPayload(
        Product $product,
        int $shop_id,
        int $external_product_id,
    ): array {
        $payload = app(ProductPayloadBuilderService::class)->build($product, $shop_id, [
            'include_product_binding_fields' => true,
        ]);
        $payload['product']['external_product_id'] = $external_product_id > 0 ? $external_product_id : null;

        Log::channel('daily')->debug('Restore payload entity resolution summary', [
            'product_id'               => (int) $product->id,
            'shop_id'                  => $shop_id,
            'payload_mode'             => self::RESTORE_PAYLOAD_MODE,
            'categories_total'         => count(Arr::get($payload, 'categories', [])),
            'attributes_total'         => count(Arr::get($payload, 'attributes', [])),
            'specials_total'           => count(Arr::get($payload, 'specials', [])),
            'discounts_total'          => count(Arr::get($payload, 'discounts', [])),
            'external_product_id'      => Arr::get($payload, 'product.external_product_id'),
            'external_manufacturer_id' => Arr::get($payload, 'manufacturer_brand.external_manufacturer_id'),
            'external_brand_id'        => Arr::get($payload, 'manufacturer_brand.external_brand_id'),
        ]);

        return $payload;
    }

    /**
     * @param  array<string, mixed>  $request_payload
     *
     * @throws ConnectionException
     */
    private function sendRestoreRequest(Shop $shop, array $request_payload): Response
    {
        if ($this->isOpenCartShop($shop)) {
            return $this->sendOpenCartRestoreRequest($shop, $request_payload);
        }

        return $this->sendDefaultRestoreRequest($shop, $request_payload);
    }

    /**
     * @param  array<string, mixed>  $request_payload
     *
     * @throws ConnectionException
     */
    private function sendDefaultRestoreRequest(Shop $shop, array $request_payload): Response
    {
        $options = is_array($shop->options) ? $shop->options : [];

        $endpoint = Str::trim((string) Arr::get($options, 'product_restore_endpoint', ''));
        if ($endpoint === '') {
            $endpoint = Str::trim((string) Arr::get($options, 'part_api_url_restore_prods', ''));
        }

        if ($endpoint === '') {
            $endpoint = Str::trim((string) ($shop->part_api_url_restore_prods ?? ''));
        }

        if ($endpoint === '') {
            throw new RuntimeException('Missing product restore endpoint');
        }

        $base_url = $this->resolveBaseUrlForDefaultApi($shop);
        $timeout  = max((int) Arr::get($options, 'api_timeout', 30), 5);
        $url      = $this->resolveAbsoluteEndpointUrl($base_url, $endpoint, 'product restore');

        $request = Http::timeout($timeout)
            ->asForm();
        $request = $this->applyDebugCookieForDevelopment($request);

        $api_token = Str::trim((string) Arr::get($options, 'api_token', ''));
        if ($api_token !== '') {
            $request = $request->withToken($api_token);
        }

        return $request->post($url, $request_payload);
    }

    /**
     * @param  array<string, mixed>  $request_payload
     *
     * @throws ConnectionException
     */
    private function sendOpenCartRestoreRequest(Shop $shop, array $request_payload): Response
    {
        $options      = is_array($shop->options) ? $shop->options : [];
        $timeout      = max((int) Arr::get($options, 'api_timeout', 30), 5);
        $api_base_url = $this->resolveApiBaseUrl($shop);
        $restore_url  = $this->resolveRestoreUrl($shop, $api_base_url);

        return $this->shopApiSendAuthenticatedOpenCartRequest(
            $shop,
            $api_base_url,
            $timeout,
            'Restore API',
            fn (string $auth_api_token): Response => $this->sendOpenCartRequestWithAuthApiToken($restore_url, $auth_api_token, $request_payload, $timeout),
        );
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

    private function resolveRestoreUrl(Shop $shop, string $api_base_url): string
    {
        $options                    = is_array($shop->options) ? $shop->options : [];
        $part_api_url_restore_prods = Str::trim((string) Arr::get($options, 'part_api_url_restore_prods', ''));

        if ($part_api_url_restore_prods === '') {
            $part_api_url_restore_prods = Str::trim((string) ($shop->part_api_url_restore_prods ?? ''));
        }

        if ($part_api_url_restore_prods === '') {
            throw new RuntimeException('Missing part_api_url_restore_prods for restore API');
        }

        return $this->resolveAbsoluteEndpointUrl($api_base_url, $part_api_url_restore_prods, 'opencart product restore');
    }

    private function resolveOpenCartLoginUrl(Shop $shop, string $api_base_url): string
    {
        return $this->shopApiResolveOpenCartLoginUrl($shop, $api_base_url);
    }

    private function resolveStoredAuthApiToken(Shop $shop): string
    {
        return $this->shopApiResolveStoredAuthApiToken($shop);
    }

    private function persistOpenCartAuthApiToken(Shop $shop, string $auth_api_token): void
    {
        $this->shopApiPersistOpenCartAuthApiToken($shop, $auth_api_token);
    }

    /**
     * @throws ConnectionException
     */
    private function requestOpenCartAuthApiToken(Shop $shop, string $api_base_url, int $timeout): string
    {
        return $this->shopApiRequestOpenCartAuthApiTokenWithKey($shop, $api_base_url, $timeout);
    }

    /**
     * @param  array<string, mixed>  $request_payload
     *
     * @throws ConnectionException
     */
    private function sendOpenCartRequestWithAuthApiToken(
        string $request_url,
        string $auth_api_token,
        array $request_payload,
        int $timeout,
    ): Response {
        return $this->shopApiSendOpenCartRequestWithQueryAuthToken(
            $request_url,
            $auth_api_token,
            $request_payload,
            $timeout,
        );
    }

    private function applyDebugCookieForDevelopment(PendingRequest $request): PendingRequest
    {
        return $this->shopApiApplyDebugCookieForDevelopment($request);
    }

    private function isInvalidOpenCartAuthTokenResponse(Response $response): bool
    {
        return $this->shopApiIsInvalidOpenCartAuthTokenResponse($response);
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

    private function normalizeDateTimeValue(mixed $value): ?string
    {
        return $this->shopApiNormalizeDateTimeValue($value);
    }
}
