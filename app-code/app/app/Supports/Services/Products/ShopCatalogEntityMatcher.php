<?php

declare(strict_types=1);

namespace App\Supports\Services\Products;

use App\Models\Attributes\Attribute;
use App\Models\Brands\Brand;
use App\Models\Categories\Category;
use App\Models\Manufacturers\Manufacturer;
use App\Models\Shops\ShopLanguage;
use Illuminate\Database\Query\Builder;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Finds the catalog record of a shop that has the same name as a given record. It only reads.
 *
 * Letter case and outer spaces are ignored. Among several equal records the order is: a name in the default
 * language or without a language, a filled external ID, the oldest record.
 */
final class ShopCatalogEntityMatcher
{
    /**
     * @param  int|null  $target_parent_id  The parent in the target shop; null means a root category.
     */
    public function findCategoryId(Category $source, int $target_shop_id, ?int $target_parent_id): ?int
    {
        return $this->findId(
            'categories',
            'category',
            $this->sourceName($source),
            $target_shop_id,
            static fn (Builder $query): Builder => $target_parent_id === null
                ? $query->whereNull('categories.parent_id')
                : $query->where('categories.parent_id', $target_parent_id),
        );
    }

    public function findAttributeId(Attribute $source, int $target_shop_id): ?int
    {
        return $this->findId('attributes', 'attribute', $this->sourceName($source), $target_shop_id);
    }

    public function findManufacturerId(Manufacturer $source, int $target_shop_id): ?int
    {
        return $this->findId('manufacturers', 'manufacturer', $this->sourceName($source), $target_shop_id);
    }

    public function findBrandId(Brand $source, int $target_shop_id): ?int
    {
        return $this->findId('brands', 'brand', $this->sourceName($source), $target_shop_id);
    }

    /**
     * The imported name has no language; a record of another shop is known by its default name there.
     */
    private function sourceName(Attribute|Brand|Category|Manufacturer $source): string
    {
        $default_language_id = ShopLanguage::getDefaultLanguageIdByShopId((int) $source->shop_id);

        return Str::trim(string_value($source->descriptions()
            ->whereNotNull('name')
            ->where('name', '!=', '')
            ->where(static fn ($query) => $query
                ->whereNull('shop_language_id')
                ->orWhere('shop_language_id', $default_language_id))
            ->orderByRaw('CASE WHEN shop_language_id IS NULL THEN 0 ELSE 1 END')
            ->value('name')));
    }

    /**
     * @param  literal-string  $entity
     * @param  (callable(Builder): Builder)|null  $scope
     */
    private function findId(string $table, string $entity, string $name, int $target_shop_id, ?callable $scope = null): ?int
    {
        $normalized_name = Str::lower(Str::trim($name));
        if ($normalized_name === '' || $target_shop_id <= 0) {
            return null;
        }

        $query = DB::table($table)
            ->join("{$entity}_descriptions", "{$entity}_descriptions.{$entity}_id", '=', "{$table}.id")
            ->leftJoin("{$entity}_shop", static fn (JoinClause $join): JoinClause => $join
                ->on("{$entity}_shop.{$entity}_id", '=', "{$table}.id")
                ->where("{$entity}_shop.shop_id", $target_shop_id))
            ->where("{$table}.shop_id", $target_shop_id)
            ->whereRaw('LOWER(TRIM(name)) = ?', [$normalized_name])
            ->where(static fn (Builder $languages): Builder => $languages
                ->whereNull('shop_language_id')
                ->orWhereIn('shop_language_id', DB::table('shop_languages')->select('id')->where('shop_id', $target_shop_id)));

        if ($scope !== null) {
            $query = $scope($query);
        }

        $id = $query
            ->orderByRaw(
                'CASE WHEN shop_language_id IS NULL OR shop_language_id = ? THEN 0 ELSE 1 END',
                [ShopLanguage::getDefaultLanguageIdByShopId($target_shop_id)],
            )
            ->orderByRaw("CASE WHEN external_{$entity}_id IS NULL THEN 1 ELSE 0 END")
            ->orderBy("{$table}.id")
            ->value("{$table}.id");

        return $id === null ? null : integer_value($id);
    }
}
