<?php

declare(strict_types=1);

namespace App\Services\Products\Update;

use App\Models\Attributes\Attribute;
use App\Models\Attributes\AttributeDescription;
use App\Models\Brands\Brand;
use App\Models\Brands\BrandDescription;
use App\Models\Categories\Category;
use App\Models\Categories\CategoryDescription;
use App\Models\Manufacturers\Manufacturer;
use App\Models\Manufacturers\ManufacturerDescription;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Throwable;

/**
 * Finds or creates the categories, attributes, manufacturers and brands a document names.
 *
 * Keeps the found manufacturers and brands: use one instance for one run of the batch job, and a new one after a rollback.
 */
class ProductUpdateCatalogEntityResolver
{
    /**
     * @var array<string, int>
     */
    private array $manufacturer_id_cache_by_name = [];

    /**
     * @var array<string, int>
     */
    private array $brand_id_cache_by_name = [];

    /**
     * @param  list<string>  $category_path
     */
    public function resolveOrCreateCategoryIdByPath(array $category_path, int $shop_language_id, int $shop_id = 0): int
    {
        $category_path = array_values(array_filter(
            array_map(static fn ($segment): string => Str::trim((string) $segment), $category_path),
            static fn (string $segment): bool => $segment !== '',
        ));

        if ($category_path === []) {
            return 0;
        }

        $parent_category_id = null;

        foreach ($category_path as $category_name) {
            $existing_category_id = CategoryDescription::findCategoryIdByParentAndName($parent_category_id, $category_name);

            if ($existing_category_id === null) {
                $category = Category::query()->create([
                    'shop_id'    => $shop_id > 0 && $this->hasCatalogEntityShopScopeColumns('categories') ? $shop_id : null,
                    'parent_id'  => $parent_category_id,
                    'sort_order' => 0,
                    'is_active'  => true,
                ]);

                $existing_category_id = (int) $category->id;
            } elseif ($shop_id > 0 && $this->hasCatalogEntityShopScopeColumns('categories')) {
                $existing_category = Category::query()->find((int) $existing_category_id);
                if ($existing_category instanceof Category) {
                    $existing_category_id = (int) $existing_category->duplicateForShop($shop_id, $parent_category_id)->id;
                }
            }

            CategoryDescription::ensureDefaultDescription(
                $existing_category_id,
                $shop_language_id > 0 ? $shop_language_id : null,
                $category_name,
            );

            $parent_category_id = $existing_category_id;
        }

        return (int) $parent_category_id;
    }

    public function resolveOrCreateAttributeIdByName(string $attribute_name, int $shop_language_id, int $shop_id = 0): int
    {
        $clean_attribute_name = Str::trim($attribute_name);
        if ($clean_attribute_name === '') {
            return 0;
        }

        $attribute_id = AttributeDescription::findAttributeIdByNameForLanguage(
            $clean_attribute_name,
            $shop_language_id,
        );

        if ($attribute_id <= 0) {
            $attribute = Attribute::query()->create([
                'shop_id'    => $shop_id > 0 && $this->hasCatalogEntityShopScopeColumns('attributes') ? $shop_id : null,
                'sort_order' => 1,
                'is_active'  => true,
            ]);

            $attribute_id = (int) $attribute->id;
        } elseif ($shop_id > 0 && $this->hasCatalogEntityShopScopeColumns('attributes')) {
            $attribute = Attribute::query()->find($attribute_id);
            if ($attribute instanceof Attribute) {
                $attribute_id = (int) $attribute->duplicateForShop($shop_id)->id;
            }
        }

        AttributeDescription::upsertName(
            $attribute_id,
            $shop_language_id,
            $clean_attribute_name,
        );

        return $attribute_id;
    }

    public function resolveOrCreateManufacturerIdByName(string $manufacturer_name, int $shop_language_id, int $shop_id = 0): int
    {
        $clean_name = Str::trim($manufacturer_name);
        if ($clean_name === '') {
            return 0;
        }

        $cache_key = Str::lower($clean_name) . ':' . $shop_language_id . ':' . $shop_id;
        if (array_key_exists($cache_key, $this->manufacturer_id_cache_by_name)) {
            return $this->manufacturer_id_cache_by_name[$cache_key];
        }

        $manufacturer_id = ManufacturerDescription::findManufacturerIdByNameForLanguage($clean_name, $shop_language_id);
        if ($manufacturer_id <= 0) {
            $manufacturer = Manufacturer::query()->create([
                'shop_id'    => $shop_id > 0 && $this->hasCatalogEntityShopScopeColumns('manufacturers') ? $shop_id : null,
                'sort_order' => 1,
                'is_active'  => true,
            ]);

            $manufacturer_id = (int) $manufacturer->id;
        } elseif ($shop_id > 0 && $this->hasCatalogEntityShopScopeColumns('manufacturers')) {
            $manufacturer = Manufacturer::query()->find($manufacturer_id);
            if ($manufacturer instanceof Manufacturer) {
                $manufacturer_id = (int) $manufacturer->duplicateForShop($shop_id)->id;
            }
        }

        ManufacturerDescription::upsertName($manufacturer_id, $shop_language_id, $clean_name);
        $this->manufacturer_id_cache_by_name[$cache_key] = $manufacturer_id;

        return $manufacturer_id;
    }

    public function resolveOrCreateBrandIdByName(string $brand_name, int $shop_language_id, int $shop_id = 0): int
    {
        $clean_name = Str::trim($brand_name);
        if ($clean_name === '') {
            return 0;
        }

        $cache_key = Str::lower($clean_name) . ':' . $shop_language_id . ':' . $shop_id;
        if (array_key_exists($cache_key, $this->brand_id_cache_by_name)) {
            return $this->brand_id_cache_by_name[$cache_key];
        }

        $brand_id = BrandDescription::findBrandIdByNameForLanguage($clean_name, $shop_language_id);
        if ($brand_id <= 0) {
            $brand = Brand::query()->create([
                'shop_id'    => $shop_id > 0 && $this->hasCatalogEntityShopScopeColumns('brands') ? $shop_id : null,
                'sort_order' => 1,
                'is_active'  => true,
            ]);

            $brand_id = (int) $brand->id;
        } elseif ($shop_id > 0 && $this->hasCatalogEntityShopScopeColumns('brands')) {
            $brand = Brand::query()->find($brand_id);
            if ($brand instanceof Brand) {
                $brand_id = (int) $brand->duplicateForShop($shop_id)->id;
            }
        }

        BrandDescription::upsertName($brand_id, $shop_language_id, $clean_name);
        $this->brand_id_cache_by_name[$cache_key] = $brand_id;

        return $brand_id;
    }

    private function hasCatalogEntityShopScopeColumns(string $table_name): bool
    {
        try {
            $schema_builder = DB::connection()->getSchemaBuilder();

            return $schema_builder->hasColumn($table_name, 'shop_id')
                && $schema_builder->hasColumn($table_name, 'family_ulid');
        } catch (Throwable) {
            return false;
        }
    }
}
