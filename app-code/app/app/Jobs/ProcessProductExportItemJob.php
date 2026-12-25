<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Enums\Product\Export\ProductExportItemsStatusEnum;
use App\Jobs\Traits\InteractsWithShopApi;
use App\Models\Products\Exports\ProductExportItem;
use App\Models\Products\Imports\ProductImportBatch;
use App\Models\Products\Product;
use App\Models\Products\ProductShop;
use App\Models\Shops\Shop;
use App\Services\Products\Payload\ProductPayloadBuilderService;
use App\Services\Products\ProductExportBatchStatusService;
use Closure;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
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

class ProcessProductExportItemJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;
    use InteractsWithShopApi;

    /**
     * True while the last export request may have changed the shop and the shop did not clearly refuse it.
     */
    private bool $is_remote_outcome_unknown = false;

    public function __construct(public int $product_export_item_id)
    {
    }

    public function handle(): void
    {
        $product_export_item = ProductExportItem::query()->find($this->product_export_item_id);
        if ($product_export_item === null) {
            return;
        }

        if (! $this->claimForExecution($product_export_item)) {
            return;
        }

        $product_export_item->refresh();
        $this->syncBatchStatusByExportItems($product_export_item);

        $payload    = is_array($product_export_item->payload) ? $product_export_item->payload : [];
        $shop_id    = integer_value(Arr::get($payload, 'shop_id', 0));
        $product_id = (int) ($product_export_item->product_id ?? 0);

        try {
            if ($shop_id <= 0 || $product_id <= 0) {
                throw new RuntimeException('Missing shop_id or product_id for export');
            }

            $shop = Shop::query()->find($shop_id);
            if ($shop === null) {
                throw new RuntimeException('Shop not found for export');
            }

            $product = Product::query()->find($product_id);
            if ($product === null) {
                throw new RuntimeException('Product not found for export');
            }

            $is_bound_to_shop = ProductShop::isProductBoundToShop($product_id, $shop_id);

            if (! $is_bound_to_shop) {
                throw new RuntimeException('Product is not bound to selected shop');
            }

            $request_payload = $this->buildRequestPayload($product, $shop_id);
            Log::channel('daily')->info('Prepared export payload with shop-scoped catalog entities', [
                'product_id'        => $product_id,
                'shop_id'           => $shop_id,
                'category_ids'      => $this->pluckEntityIds($request_payload, 'categories', 'id'),
                'attribute_ids'     => $this->pluckEntityIds($request_payload, 'attributes', 'attribute_id'),
                'manufacturer_id'   => integer_value(Arr::get($request_payload, 'manufacturer_brand.manufacturer_id')),
                'brand_id'          => integer_value(Arr::get($request_payload, 'manufacturer_brand.brand_id')),
                'shop_language_ids' => $this->pluckEntityIds($request_payload, 'shop_languages', 'id'),
            ]);
            $response = $this->sendExportRequest($shop, $request_payload);

            if (! $response->successful()) {
                throw new RuntimeException($this->buildFailedApiResponseMessage('Export API', $response));
            }

            $response_data       = $response->json();
            $external_product_id = $this->resolveExternalProductIdFromResponse($response_data);

            if ($external_product_id <= 0) {
                throw new RuntimeException('Export API response does not contain external product id');
            }

            ProductShop::updateExternalProductId($product_id, $shop_id, $external_product_id);

            $product_export_item->update([
                'status'        => ProductExportItemsStatusEnum::EXPORTED->value,
                'error_message' => null,
                'processed_at'  => now(),
                'payload'       => [
                    ...$payload,
                    'request_payload'     => $request_payload,
                    'response_status'     => $response->status(),
                    'response_body'       => $this->truncateResponseBody($response->body()),
                    'external_product_id' => $external_product_id,
                ],
            ]);
        } catch (Throwable $exception) {
            $this->markAsFailed($product_export_item, $exception->getMessage(), $this->is_remote_outcome_unknown);

            $this->writeFailureLogBestEffort($exception, $product_id, $shop_id);
        } finally {
            $this->syncBatchStatusByExportItems($product_export_item);
        }
    }

    public function failed(?Throwable $exception): void
    {
        $product_export_item = ProductExportItem::query()
            ->whereKey($this->product_export_item_id)
            ->whereIn('status', [
                ProductExportItemsStatusEnum::QUEUED->value,
                ProductExportItemsStatusEnum::PROCESSING->value,
            ])
            ->first();

        if (! $product_export_item instanceof ProductExportItem) {
            return;
        }

        // The queue calls this method on a new job object, so only the status tells whether the export had started.
        $error_message = $this->markAsFailed(
            $product_export_item,
            $exception === null ? 'Export job failed after exhausting its allowed attempts.' : $exception->getMessage(),
            $product_export_item->status === ProductExportItemsStatusEnum::PROCESSING->value,
        );

        $this->syncBatchStatusByExportItems($product_export_item);

        try {
            Log::channel('stack')->error('Product export queue job failed permanently', [
                'product_export_item_id' => $this->product_export_item_id,
                'message'                => $error_message,
            ]);
        } catch (Throwable) {
        }
    }

    /**
     * @return string the stored error message
     */
    private function markAsFailed(ProductExportItem $product_export_item, string $message, bool $is_outcome_unknown): string
    {
        // A connection error names the request URL, which contains the API token.
        $error_message = Str::limit(Str::trim($this->shopApiSanitizeSensitiveText($message)), 10000);
        $attributes    = [
            'status'       => ProductExportItemsStatusEnum::FAILED->value,
            'processed_at' => now(),
        ];

        if ($is_outcome_unknown) {
            $error_message         = Str::finish($error_message, '.') . ' The remote outcome is unknown; inspect the shop before retrying.';
            $attributes['payload'] = [
                ...(is_array($product_export_item->payload) ? $product_export_item->payload : []),
                'failure_reason'           => 'remote_outcome_unknown',
                'remote_outcome_ambiguous' => true,
            ];
        }

        $product_export_item->update([...$attributes, 'error_message' => $error_message]);

        return $error_message;
    }

    private function claimForExecution(ProductExportItem $product_export_item): bool
    {
        return DB::transaction(function () use ($product_export_item): bool {
            $locked_item = ProductExportItem::query()
                ->whereKey($product_export_item->id)
                ->lockForUpdate()
                ->first();

            if (! $locked_item instanceof ProductExportItem || ! in_array($locked_item->status, [
                ProductExportItemsStatusEnum::QUEUED->value,
                ProductExportItemsStatusEnum::PROCESSING->value,
            ], true)) {
                return false;
            }

            $payload = is_array($locked_item->payload) ? $locked_item->payload : [];
            if (isset($payload['execution_claimed_at'])) {
                return false;
            }

            $locked_item->update([
                'status'        => ProductExportItemsStatusEnum::PROCESSING->value,
                'error_message' => null,
                'processed_at'  => null,
                'payload'       => [
                    ...$payload,
                    'execution_claimed_at' => now()->toDateTimeString(),
                ],
            ]);

            return true;
        });
    }

    private function writeFailureLogBestEffort(Throwable $exception, int $product_id, int $shop_id): void
    {
        try {
            Log::channel('stack')->error('Failed to export product with id ' . $product_id . ' for shop with id ' . $shop_id, [
                'error_msg'  => $this->shopApiSanitizeSensitiveText($exception->getMessage()),
                'file'       => $exception->getFile(),
                'line'       => $exception->getLine(),
                'product_id' => $product_id,
                'shop_id'    => $shop_id,
            ]);
        } catch (Throwable) {
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function buildRequestPayload(Product $product, int $shop_id): array
    {
        $payload = app(ProductPayloadBuilderService::class)->build($product, $shop_id, [
            'include_product_binding_fields' => false,
        ]);

        Log::channel('daily')->debug('Export payload entity resolution summary', [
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
     * @param  array<string, mixed>  $request_payload
     *
     * @throws ConnectionException
     */
    private function sendExportRequest(Shop $shop, array $request_payload): Response
    {
        if ($this->isOpenCartShop($shop)) {
            return $this->sendOpenCartExportRequest($shop, $request_payload);
        }

        return $this->sendDefaultExportRequest($shop, $request_payload);
    }

    /**
     * @param  Closure(): Response  $send_request
     *
     * @throws ConnectionException
     */
    private function trackRemoteOutcome(Closure $send_request): Response
    {
        $this->is_remote_outcome_unknown = true;

        try {
            $response = $send_request();
        } catch (ConnectionException $exception) {
            // cURL errors 6 and 7: the host was not found or refused the connection, so nothing was sent.
            $this->is_remote_outcome_unknown = preg_match('/^cURL error [67]:/', $exception->getMessage()) !== 1;

            throw $exception;
        }

        $this->is_remote_outcome_unknown = ! $this->isClearRefusal($response);

        return $response;
    }

    /**
     * A warning is not a refusal: the shop may have saved the product.
     */
    private function isClearRefusal(Response $response): bool
    {
        if ($response->clientError()) {
            return true;
        }

        $response_data = $response->json();

        return ! $response->serverError()
            && is_array($response_data)
            && ! in_array($response_data['error'] ?? null, [null, '', false, []], true);
    }

    /**
     * @param  array<string, mixed>  $request_payload
     *
     * @throws ConnectionException
     */
    private function sendDefaultExportRequest(Shop $shop, array $request_payload): Response
    {
        $options = is_array($shop->options) ? $shop->options : [];

        $endpoint = Str::trim(string_value(Arr::get($options, 'product_export_endpoint')));
        if ($endpoint === '') {
            $endpoint = Str::trim((string) ($shop->part_api_url_export_prods ?? ''));
        }

        if ($endpoint === '') {
            throw new RuntimeException('Missing product export endpoint!');
        }

        $api_url  = Str::trim((string) ($shop->api_url ?? ''));
        $base_url = $api_url !== ''
            ? $api_url
            : Str::trim((string) $shop->base_url);

        $timeout = max((int) string_value(Arr::get($options, 'api_timeout', 30)), 5);
        $url     = $this->resolveAbsoluteEndpointUrl($base_url, $endpoint, 'product export');

        $request = Http::timeout($timeout)
            ->asForm();
        $request = $this->applyDebugCookieForDevelopment($request);

        $api_token = Str::trim(string_value(Arr::get($options, 'api_token', '')));

        if ($api_token !== '') {
            $request = $request->withToken($api_token);
        }

        $header_name  = Str::trim(string_value(Arr::get($options, 'api_header_name', '')));
        $header_value = Str::trim(string_value(Arr::get($options, 'api_header_value', '')));

        if ($header_name !== '' && $header_value !== '') {
            $request = $request->withHeaders([
                $header_name => $header_value,
            ]);
        }

        return $this->trackRemoteOutcome(static fn (): Response => $request->post($url, $request_payload));
    }

    /**
     * @param  array<string, mixed>  $request_payload
     *
     * @throws ConnectionException
     */
    private function sendOpenCartExportRequest(Shop $shop, array $request_payload): Response
    {
        $options = is_array($shop->options) ? $shop->options : [];

        $timeout      = max((int) string_value(Arr::get($options, 'api_timeout', 30)), 5);
        $api_base_url = $this->resolveApiBaseUrl($shop);
        $export_url   = $this->resolveExportUrl($shop, $api_base_url);

        return $this->shopApiSendAuthenticatedOpenCartRequest(
            $shop,
            $api_base_url,
            $timeout,
            'Export API',
            fn (string $auth_api_token): Response => $this->trackRemoteOutcome(fn (): Response => $this->sendOpenCartRequestWithAuthApiToken(
                $export_url,
                $auth_api_token,
                $request_payload,
                $timeout,
            )),
        );
    }

    private function isOpenCartShop(Shop $shop): bool
    {
        return $this->shopApiIsOpenCartShop($shop);
    }

    private function resolveApiBaseUrl(Shop $shop): string
    {
        return $this->shopApiResolveApiBaseUrl($shop);
    }

    private function resolveExportUrl(Shop $shop, string $api_base_url): string
    {
        $part_api_url_export_prods = Str::trim((string) ($shop->part_api_url_export_prods ?? ''));
        if ($part_api_url_export_prods === '') {
            throw new RuntimeException('Missing part_api_url_export_prods for export API');
        }

        return $this->resolveAbsoluteEndpointUrl($api_base_url, $part_api_url_export_prods, 'opencart product export');
    }

    /**
     * @param  array<string, mixed>  $request_payload
     *
     * @throws ConnectionException
     */
    private function sendOpenCartRequestWithAuthApiToken(
        string $export_url,
        string $auth_api_token,
        array $request_payload,
        int $timeout,
    ): Response {
        return $this->shopApiSendOpenCartRequestWithQueryAuthToken(
            $export_url,
            $auth_api_token,
            $request_payload,
            $timeout,
        );
    }

    private function applyDebugCookieForDevelopment(PendingRequest $request): PendingRequest
    {
        return $this->shopApiApplyDebugCookieForDevelopment($request);
    }

    protected function shopApiShouldApplyDebugCookieForDevelopment(): bool
    {
        return config('app.debug', false)
            && config('app.enable_xdebug_session', false)
            && app()->isLocal();
    }

    private function resolveExternalProductIdFromResponse(mixed $response_data): int
    {
        if (! is_array($response_data)) {
            return 0;
        }

        $candidate_paths = [
            'external_product_id',
            'external.id',
            'external.product_id',
            'data.external_product_id',
            'data.id',
            'result.external_product_id',
            'result.id',
            'product.id',
            'id',
        ];

        foreach ($candidate_paths as $candidate_path) {
            $candidate_id = Arr::get($response_data, $candidate_path);
            if (is_numeric($candidate_id) && (int) $candidate_id > 0) {
                return (int) $candidate_id;
            }
        }

        return 0;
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

    private function syncBatchStatusByExportItems(ProductExportItem $product_export_item): void
    {
        $batchable_type = Str::trim((string) ($product_export_item->batchable_type ?? ''));
        $batchable_id   = (int) ($product_export_item->batchable_id ?? 0);

        if ($batchable_type !== ProductImportBatch::class || $batchable_id <= 0) {
            return;
        }

        app(ProductExportBatchStatusService::class)->recalculate($batchable_id);
    }
}
