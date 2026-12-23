<?php

declare(strict_types=1);

namespace App\Services\Products;

use App\Models\Attributes\AttributeDescription;
use App\Models\Categories\Category;
use App\Models\Products\Product;
use App\Models\Products\ProductDescription;
use App\Models\Products\ProductToAttribute;
use App\Models\Seo\SeoUrl;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

/**
 * Turns the field modes chosen in the admin panel into update instructions for one product.
 */
class ProductUpdateInstructionsBuilder
{
    /**
     * @var array<string, array{sheet:string, fields:list<string>}>
     */
    private const array API_UPDATE_FIELD_MAP = [
        'product' => [
            'sheet'  => 'Product',
            'fields' => ['sku', 'quantity', 'minimum', 'image', 'price', 'manufacturer', 'brand', 'is_active', 'date_available', 'date_added'],
        ],
        'description' => [
            'sheet'  => 'Description',
            'fields' => ['name', 'description', 'meta_title', 'meta_description', 'meta_keywords'],
        ],
        'image' => [
            'sheet'  => 'Image',
            'fields' => ['image', 'sort_order'],
        ],
        'product_category' => [
            'sheet'  => 'Product Category',
            'fields' => ['category_name'],
        ],
        'product_attribute' => [
            'sheet'  => 'Product Attribute',
            'fields' => ['attribute_name', 'attribute_text'],
        ],
        'seo_url' => [
            'sheet'  => 'Seo Url',
            'fields' => ['query_key', 'query_value', 'keyword', 'sort_order'],
        ],
        'special' => [
            'sheet'  => 'Special',
            'fields' => ['user_group_id', 'price', 'priority', 'date_start', 'date_end'],
        ],
        'discount' => [
            'sheet'  => 'Discount',
            'fields' => ['user_group_id', 'quantity', 'price', 'priority', 'date_start', 'date_end'],
        ],
    ];

    /**
     * @param  array<mixed>  $mode_state  Group => field => `skip`, `delete` or `update`.
     * @return array<string, mixed>
     */
    public function build(Product $product, array $mode_state): array
    {
        if (! $this->hasSelectedFields($mode_state)) {
            return [];
        }

        $value_map    = $this->resolveUpdateInstructionValueMap($product);
        $instructions = [];

        foreach (self::API_UPDATE_FIELD_MAP as $group_key => $group_config) {
            $sheet_fields = [];

            foreach ($group_config['fields'] as $field_key) {
                $mode   = Str::lower(Str::trim(string_value(Arr::get($mode_state, $group_key . '.' . $field_key))));
                $action = $this->resolveUpdateInstructionActionByMode($mode);
                if ($action === 'skip') {
                    continue;
                }

                $sheet_fields[$field_key] = [
                    'action' => $action,
                    'value'  => $action === 'delete' ? null : Arr::get($value_map, $group_key . '.' . $field_key),
                ];
            }

            if ($sheet_fields === []) {
                continue;
            }

            $instructions[$group_config['sheet']] = [
                'fields' => $sheet_fields,
            ];
        }

        return $instructions;
    }

    /**
     * @param  array<mixed>  $mode_state
     */
    public function hasSelectedFields(array $mode_state): bool
    {
        return array_any(Arr::flatten($mode_state), static fn (mixed $mode): bool => in_array($mode, ['update', 'delete'], true));
    }

    private function resolveUpdateInstructionActionByMode(string $mode): string
    {
        return match ($mode) {
            'delete' => 'delete',
            'update' => 'set',
            default  => 'skip',
        };
    }

    /**
     * @return array<string, mixed>
     */
    private function resolveUpdateInstructionValueMap(Product $product): array
    {
        $product->loadMissing([
            'descriptions',
            'images',
            'categories.descriptions',
            'productToAttributes',
            'specials',
            'discounts',
            'productToManufacturerBrand.manufacturer.descriptions',
            'productToManufacturerBrand.brand.descriptions',
        ]);

        $category_names = $product->categories
            ->map(static fn (Category $category): string => (string) ($category->descriptions->sortBy('id')->first()?->name ?? ''))
            ->filter(static fn (string $name): bool => Str::trim($name) !== '')
            ->values()
            ->all();

        $attribute_pairs = $product->productToAttributes
            ->map(static fn (ProductToAttribute $attribute): array => [
                'attribute_id'     => (int) ($attribute->attribute_id ?? 0),
                'shop_language_id' => (int) ($attribute->shop_language_id ?? 0),
            ])
            ->filter(static fn (array $pair): bool => $pair['attribute_id'] > 0 && $pair['shop_language_id'] > 0)
            ->values()
            ->all();

        $attribute_name_map = AttributeDescription::getNameMapByAttributeLanguagePairs($attribute_pairs);

        $attribute_names = [];
        $attribute_texts = [];
        foreach ($product->productToAttributes as $product_to_attribute) {
            $attribute_id     = (int) ($product_to_attribute->attribute_id ?? 0);
            $shop_language_id = (int) ($product_to_attribute->shop_language_id ?? 0);
            if ($attribute_id <= 0 || $shop_language_id <= 0) {
                continue;
            }

            $attribute_name = (string) ($attribute_name_map[$attribute_id . ':' . $shop_language_id] ?? '');
            if (Str::trim($attribute_name) !== '') {
                $attribute_names[] = $attribute_name;
            }

            $attribute_text = Str::trim((string) ($product_to_attribute->text ?? ''));
            if ($attribute_text !== '') {
                $attribute_texts[] = $attribute_text;
            }
        }

        $seo_urls = SeoUrl::query()
            ->where('seoable_type', Product::class)
            ->where('seoable_id', (int) $product->id)
            ->orderBy('id')
            ->get();

        $product_descriptions = $product->descriptions
            ->mapWithKeys(static fn (ProductDescription $description): array => [
                (int) $description->shop_language_id => [
                    'name'             => $description->name,
                    'description'      => $description->description,
                    'meta_title'       => $description->meta_title,
                    'meta_description' => $description->meta_description,
                    'meta_keywords'    => $description->meta_keywords,
                ],
            ])
            ->toArray();

        return [
            'product' => [
                'model'          => $product->model,
                'sku'            => $product->sku,
                'ean'            => $product->ean,
                'quantity'       => $product->quantity,
                'minimum'        => $product->minimum,
                'image'          => $product->image,
                'price'          => $product->price,
                'manufacturer'   => (string) ($product->productToManufacturerBrand?->manufacturer?->descriptions->sortBy('id')->first()?->name ?? ''),
                'brand'          => (string) ($product->productToManufacturerBrand?->brand?->descriptions->sortBy('id')->first()?->name ?? ''),
                'is_active'      => (bool) $product->is_active,
                'date_available' => $this->normalizeDateTimeValue($product->date_available),
                'date_added'     => $this->normalizeDateTimeValue($product->date_added),
            ],
            'description' => [
                'name'             => collect($product_descriptions)->map(static fn (array $row): mixed => Arr::get($row, 'name'))->toArray(),
                'description'      => collect($product_descriptions)->map(static fn (array $row): mixed => Arr::get($row, 'description'))->toArray(),
                'meta_title'       => collect($product_descriptions)->map(static fn (array $row): mixed => Arr::get($row, 'meta_title'))->toArray(),
                'meta_description' => collect($product_descriptions)->map(static fn (array $row): mixed => Arr::get($row, 'meta_description'))->toArray(),
                'meta_keywords'    => collect($product_descriptions)->map(static fn (array $row): mixed => Arr::get($row, 'meta_keywords'))->toArray(),
            ],
            'image' => [
                'image'      => $product->images->pluck('image')->values()->all(),
                'sort_order' => $product->images->pluck('sort_order')->values()->all(),
            ],
            'product_category' => [
                'category_name' => array_values(array_unique($category_names)),
            ],
            'product_attribute' => [
                'attribute_name' => array_values(array_unique($attribute_names)),
                'attribute_text' => array_values($attribute_texts),
            ],
            'seo_url' => [
                'query_key'   => $seo_urls->pluck('query_key')->values()->all(),
                'query_value' => $seo_urls->pluck('query_value')->values()->all(),
                'keyword'     => $seo_urls->pluck('keyword')->values()->all(),
                'sort_order'  => $seo_urls->pluck('sort_order')->values()->all(),
            ],
            'special' => [
                'user_group_id' => $product->specials->pluck('user_group_id')->values()->all(),
                'price'         => $product->specials->pluck('price')->values()->all(),
                'priority'      => $product->specials->pluck('priority')->values()->all(),
                'date_start'    => $product->specials->pluck('date_start')->values()->all(),
                'date_end'      => $product->specials->pluck('date_end')->values()->all(),
            ],
            'discount' => [
                'user_group_id' => $product->discounts->pluck('user_group_id')->values()->all(),
                'quantity'      => $product->discounts->pluck('quantity')->values()->all(),
                'price'         => $product->discounts->pluck('price')->values()->all(),
                'priority'      => $product->discounts->pluck('priority')->values()->all(),
                'date_start'    => $product->discounts->pluck('date_start')->values()->all(),
                'date_end'      => $product->discounts->pluck('date_end')->values()->all(),
            ],
        ];
    }

    private function normalizeDateTimeValue(mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }

        if (is_object($value) && method_exists($value, 'toDateTimeString')) {
            return (string) $value->toDateTimeString();
        }

        $clean_value = trim((string) $value);

        return $clean_value !== '' ? $clean_value : null;
    }
}
