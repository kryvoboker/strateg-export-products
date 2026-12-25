<?php

declare(strict_types=1);

namespace App\Services\Products\Update;

use App\Models\Categories\Category;
use App\Models\Categories\CategoryDescription;
use App\Models\Products\Product;
use App\Models\Products\ProductBackups;
use App\Models\Seo\SeoUrl;

/**
 * Saves the local product with its related rows before a document changes them; a restore reads this snapshot.
 */
class ProductUpdateBackupSnapshot
{
    public function save(int $product_id, int $resolved_shop_id): void
    {
        if ($product_id <= 0) {
            return;
        }

        $product = Product::query()->find($product_id);
        if (! $product instanceof Product) {
            return;
        }

        $product->loadMissing([
            'descriptions',
            'images',
            'categories.descriptions',
            'productToAttributes',
            'specials',
            'discounts',
            'productShops',
        ]);

        $single_shop_id = $resolved_shop_id > 0
            ? $resolved_shop_id
            : (int) ($product->productShops->first()->shop_id ?? 0);

        $snapshot_payload = [
            'captured_at'  => now()->toDateTimeString(),
            'product'      => $this->productFields($product),
            'descriptions' => $this->descriptions($product),
            'images'       => $product->images
                ->map(static fn ($image): array => [
                    'id'         => (int) $image->id,
                    'image'      => $image->image,
                    'sort_order' => (int) ($image->sort_order ?? 0),
                ])->values()->all(),
            'categories' => $this->categories($product),
            'attributes' => $product->productToAttributes
                ->map(static fn ($attribute): array => [
                    'id'               => (int) $attribute->id,
                    'attribute_id'     => $attribute->attribute_id !== null ? (int) $attribute->attribute_id : null,
                    'shop_language_id' => $attribute->shop_language_id !== null ? (int) $attribute->shop_language_id : null,
                    'text'             => $attribute->text,
                ])->values()->all(),
            'seo_urls'      => $this->seoUrls($product_id),
            'specials'      => $this->specials($product),
            'discounts'     => $this->discounts($product),
            'product_shops' => $single_shop_id > 0 ? $single_shop_id : null,
        ];

        ProductBackups::createOrUpdateInternalProductBackup($product_id, $snapshot_payload);
    }

    /**
     * @return array<string, mixed>
     */
    private function productFields(Product $product): array
    {
        return [
            'id'                     => (int) $product->id,
            'product_import_item_id' => $product->product_import_item_id !== null ? (int) $product->product_import_item_id : null,
            'marked_to_shop'         => $product->marked_to_shop,
            'model'                  => $product->model,
            'sku'                    => $product->sku,
            'ean'                    => $product->ean,
            'quantity'               => (int) ($product->quantity ?? 0),
            'minimum'                => (int) ($product->minimum ?? 1),
            'image'                  => $product->image,
            'price'                  => (string) ($product->price ?? '0'),
            'is_active'              => (bool) $product->is_active,
            'date_available'         => ProductUpdateSheet::normalizeDateTimeValue((string) ($product->date_available ?? '')),
            'date_added'             => ProductUpdateSheet::normalizeDateTimeValue((string) ($product->date_added ?? '')),
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function descriptions(Product $product): array
    {
        return $product->descriptions
            ->map(static fn ($description): array => [
                'id'               => (int) $description->id,
                'shop_language_id' => $description->shop_language_id !== null ? (int) $description->shop_language_id : null,
                'name'             => $description->name,
                'description'      => $description->description,
                'meta_title'       => $description->meta_title,
                'meta_description' => $description->meta_description,
                'meta_keywords'    => $description->meta_keywords,
            ])->values()->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function categories(Product $product): array
    {
        return $product->categories
            ->map(static fn (Category $category): array => [
                'id'           => (int) $category->id,
                'parent_id'    => $category->parent_id !== null ? (int) $category->parent_id : null,
                'sort_order'   => (int) ($category->sort_order ?? 0),
                'is_active'    => (bool) $category->is_active,
                'descriptions' => $category->descriptions
                    ->map(static fn (CategoryDescription $description): array => [
                        'id'               => (int) $description->id,
                        'shop_language_id' => $description->shop_language_id !== null ? (int) $description->shop_language_id : null,
                        'name'             => $description->name,
                        'description'      => $description->description,
                        'h1_title'         => $description->h1_title,
                        'meta_title'       => $description->meta_title,
                        'meta_description' => $description->meta_description,
                        'meta_keywords'    => $description->meta_keywords,
                    ])->values()->all(),
            ])->values()->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function seoUrls(int $product_id): array
    {
        return SeoUrl::query()
            ->where('seoable_type', Product::class)
            ->where('seoable_id', $product_id)
            ->orderBy('id')
            ->get()
            ->map(static fn (SeoUrl $seo_url): array => [
                'id'               => (int) $seo_url->id,
                'shop_language_id' => $seo_url->shop_language_id !== null ? (int) $seo_url->shop_language_id : null,
                'query_key'        => $seo_url->query_key,
                'query_value'      => $seo_url->query_value,
                'keyword'          => $seo_url->keyword,
                'sort_order'       => (int) ($seo_url->sort_order ?? 0),
            ])
            ->values()
            ->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function specials(Product $product): array
    {
        return $product->specials
            ->map(static fn ($special): array => [
                'id'            => (int) $special->id,
                'user_group_id' => $special->user_group_id !== null ? (int) $special->user_group_id : null,
                'price'         => (string) ($special->price ?? '0'),
                'priority'      => (int) ($special->priority ?? 0),
                'date_start'    => $special->date_start,
                'date_end'      => $special->date_end,
            ])->values()->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function discounts(Product $product): array
    {
        return $product->discounts
            ->map(static fn ($discount): array => [
                'id'            => (int) $discount->id,
                'user_group_id' => $discount->user_group_id !== null ? (int) $discount->user_group_id : null,
                'quantity'      => (int) ($discount->quantity ?? 0),
                'price'         => (string) ($discount->price ?? '0'),
                'priority'      => (int) ($discount->priority ?? 0),
                'date_start'    => $discount->date_start,
                'date_end'      => $discount->date_end,
            ])->values()->all();
    }
}
