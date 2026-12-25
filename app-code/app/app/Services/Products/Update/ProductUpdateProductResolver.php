<?php

declare(strict_types=1);

namespace App\Services\Products\Update;

use App\Models\Products\Product;
use App\Models\Products\ProductShop;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Str;

/**
 * Finds the product and shop of an update or delete document row by its unique values.
 */
class ProductUpdateProductResolver
{
    /**
     * @var list<string>
     */
    private const array UNIQUE_KEYS = ['product_id', 'external_product_id', 'model', 'ean'];

    /**
     * @param  array<string,string>  $product_row
     * @return array{product_id:string,shop_id:string,external_product_id:string,model:string,ean:string}
     */
    public function extractUniqueValuesFromProductRow(array $product_row): array
    {
        $product_id          = $this->normalizeLookupIdentifierValue((string) ($product_row[ProductUpdateSheet::normalizeHeaderKey('Product Id')] ?? ''));
        $shop_id             = $this->normalizeLookupIdentifierValue((string) ($product_row[ProductUpdateSheet::normalizeHeaderKey('Shop Id')] ?? ''));
        $external_product_id = $this->normalizeLookupIdentifierValue((string) ($product_row[ProductUpdateSheet::normalizeHeaderKey('External Product Id')] ?? ''));
        $model               = $this->normalizeLookupIdentifierValue((string) ($product_row[ProductUpdateSheet::normalizeHeaderKey('Model')] ?? ''));
        $ean                 = $this->normalizeLookupIdentifierValue((string) ($product_row[ProductUpdateSheet::normalizeHeaderKey('EAN')] ?? ''));

        return [
            'product_id'          => $product_id,
            'shop_id'             => $shop_id,
            'external_product_id' => $external_product_id,
            'model'               => $model,
            'ean'                 => $ean,
        ];
    }

    /**
     * @param  array{product_id:string,shop_id:string,external_product_id:string,model:string,ean:string}  $unique_values
     */
    public function isAllUniqueValuesEmpty(array $unique_values): bool
    {
        foreach (self::UNIQUE_KEYS as $unique_key) {
            if (Str::trim((string) ($unique_values[$unique_key] ?? '')) !== '') {
                return false;
            }
        }

        return true;
    }

    /**
     * @param  array{product_id:string,shop_id:string,external_product_id:string,model:string,ean:string}  $unique_values
     * @return array{0:int,1:int,2:string}
     */
    public function resolveProductByUniqueValues(array $unique_values): array
    {
        $product_id = Str::trim((string) ($unique_values['product_id'] ?? ''));
        $shop_id    = Str::trim((string) ($unique_values['shop_id'] ?? ''));
        if ($product_id !== '' && ctype_digit($product_id)) {
            return $this->resolveByProductId((int) $product_id, $shop_id);
        }

        if ($shop_id === '' || ! ctype_digit($shop_id) || (int) $shop_id <= 0) {
            return [0, 0, 'shop_id is required when resolving by external_product_id, model or ean'];
        }

        $resolved_shop_id = (int) $shop_id;

        $external_product_id = Str::trim((string) ($unique_values['external_product_id'] ?? ''));
        $model               = Str::trim((string) ($unique_values['model'] ?? ''));
        $ean                 = Str::trim((string) ($unique_values['ean'] ?? ''));

        if ($external_product_id !== '' && (! ctype_digit($external_product_id) || (int) $external_product_id <= 0)) {
            return [0, 0, 'external_product_id must be a positive whole number'];
        }

        $candidate_sets = [];

        if ($external_product_id !== '') {
            $candidate_sets['external_product_id'] = ProductShop::query()
                ->where('shop_id', $resolved_shop_id)
                ->where('external_product_id', $external_product_id)
                ->pluck('product_id')
                ->map(integer_value(...))
                ->filter(static fn (int $id): bool => $id > 0)
                ->unique()
                ->values()
                ->all();
        }

        if ($model !== '') {
            $candidate_sets['model'] = $this->boundProductIdsBy('model', $model, $resolved_shop_id);
        }

        if ($ean !== '') {
            $candidate_sets['ean'] = $this->boundProductIdsBy('ean', $ean, $resolved_shop_id);
        }

        return $this->resolveSingleCandidate($candidate_sets, $resolved_shop_id);
    }

    /**
     * A named shop must be a shop of the product; without one the latest binding gives the shop.
     *
     * @return array{0:int,1:int,2:string}
     */
    private function resolveByProductId(int $product_id, string $shop_id): array
    {
        if (! Product::query()->whereKey($product_id)->exists()) {
            return [0, 0, 'Product not found by product_id'];
        }

        if ($shop_id === '') {
            $latest_shop_id = integer_value(ProductShop::query()
                ->where('product_id', $product_id)
                ->orderByDesc('id')
                ->value('shop_id'));

            return [$product_id, $latest_shop_id, ''];
        }

        if (! ctype_digit($shop_id) || (int) $shop_id <= 0) {
            return [0, 0, 'shop_id must be a positive whole number'];
        }

        if (! ProductShop::isProductBoundToShop($product_id, (int) $shop_id)) {
            return [0, 0, 'Product is not bound to shop_id ' . $shop_id];
        }

        return [$product_id, (int) $shop_id, ''];
    }

    /**
     * @return array<int, int>  Products of the shop with this value
     */
    private function boundProductIdsBy(string $column, string $value, int $resolved_shop_id): array
    {
        return Product::query()
            ->where($column, $value)
            ->whereExists(static function (Builder $query) use ($resolved_shop_id): void {
                $query
                    ->selectRaw('1')
                    ->from('product_shop')
                    ->whereColumn('product_shop.product_id', 'products.id')
                    ->where('product_shop.shop_id', $resolved_shop_id);
            })
            ->pluck('id')
            ->map(integer_value(...))
            ->filter(static fn (int $id): bool => $id > 0)
            ->unique()
            ->values()
            ->all();
    }

    /**
     * @param  array<string, array<int, int>>  $candidate_sets  Unique key => products it matches
     * @return array{0:int,1:int,2:string}
     */
    private function resolveSingleCandidate(array $candidate_sets, int $resolved_shop_id): array
    {
        if ($candidate_sets === []) {
            return [0, 0, 'Product not found by unique values'];
        }

        foreach ($candidate_sets as $key => $candidate_ids) {
            if ($candidate_ids === []) {
                return [0, 0, 'Product not found by ' . $key];
            }
        }

        $resolved_product_ids = null;
        foreach ($candidate_sets as $candidate_ids) {
            if ($resolved_product_ids === null) {
                $resolved_product_ids = $candidate_ids;

                continue;
            }

            $resolved_product_ids = array_values(array_intersect($resolved_product_ids, $candidate_ids));
        }

        $resolved_product_ids = $resolved_product_ids ?? [];

        if (count($resolved_product_ids) === 1) {
            return [(int) $resolved_product_ids[0], $resolved_shop_id, ''];
        }

        if (count($resolved_product_ids) > 1) {
            $used_keys = implode(', ', array_keys($candidate_sets));

            return [0, 0, 'Multiple products found by: ' . $used_keys];
        }

        return [0, 0, 'Product not found by combined unique values'];
    }

    private function normalizeLookupIdentifierValue(string $raw_value): string
    {
        $normalized_value = Str::trim($raw_value);

        if (preg_match('/^\s*[xх]\s*$/iu', $normalized_value) === 1) {
            return '';
        }

        return $normalized_value;
    }
}
