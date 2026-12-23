<?php

declare(strict_types=1);

namespace App\Services\Products\Payload;

use App\Models\Attributes\Attribute;
use App\Models\Attributes\AttributeShop;
use App\Models\Categories\Category;
use App\Models\Categories\CategoryShop;
use Illuminate\Support\Arr;
use RuntimeException;

/**
 * Tells the shop how the lists of an update payload apply to the lists it has.
 *
 * The edit page and the catalog send whole lists (`replace`). A file names single rows, so its payload keeps only those
 * rows (`rows`), and the rows that are gone from the local catalog are listed as removed.
 */
class ProductUpdateScopeService
{
    public const string MODE_REPLACE = 'replace';

    public const string MODE_ROWS = 'rows';

    /**
     * @var array<string, array{list: string, key: string}>
     */
    private const array LISTS = [
        'Image'             => ['list' => 'images', 'key' => 'image'],
        'Product Category'  => ['list' => 'categories', 'key' => 'id'],
        'Product Attribute' => ['list' => 'attributes', 'key' => 'attribute_id'],
        'Special'           => ['list' => 'specials', 'key' => 'user_group_id'],
        'Discount'          => ['list' => 'discounts', 'key' => 'user_group_id'],
    ];

    /**
     * @param  array<string, mixed>  $payload  Result of `ProductPayloadBuilderService::build()` with directives.
     * @param  array<string, mixed>  $scope  `mode`, and for `rows` also `touched_rows`: sheet => local row keys.
     * @return array<string, mixed>
     */
    public function apply(array $payload, int $shop_id, array $scope): array
    {
        $directives    = array_value(Arr::get($payload, 'update_directives'));
        $mode          = Arr::get($scope, 'mode');
        $update_scopes = [];

        foreach (self::LISTS as $sheet => $config) {
            if (! $this->hasChange(array_value($directives[$sheet] ?? []))) {
                continue;
            }

            if ($mode === self::MODE_REPLACE) {
                $update_scopes[$sheet] = ['mode' => self::MODE_REPLACE];

                continue;
            }

            if ($mode !== self::MODE_ROWS) {
                throw new RuntimeException('The update does not say which rows of "' . $sheet . '" it changes. Create the update again.');
            }

            $touched_keys = array_map(string_value(...), array_values(array_value(Arr::get($scope, 'touched_rows.' . $sheet))));
            $rows         = array_values(array_filter(
                array_value($payload[$config['list']] ?? []),
                static fn (mixed $row): bool => is_array($row)
                    && in_array(string_value($row[$config['key']] ?? ''), $touched_keys, true),
            ));
            $written_keys = array_map(static fn (array $row): string => string_value($row[$config['key']] ?? ''), $rows);
            $removed_keys = array_values(array_diff(array_unique($touched_keys), $written_keys));
            $removed_rows = $this->makeRemovedRows($sheet, $config['key'], $removed_keys, $shop_id);

            if ($rows === [] && $removed_rows === [] && $this->hasChange(array_value($directives[$sheet]), ['set'])) {
                throw new RuntimeException('The file row names nothing to update in "' . $sheet . '" for this shop.');
            }

            $payload[$config['list']] = $rows;
            $update_scopes[$sheet]    = ['mode' => self::MODE_ROWS, 'removed' => $removed_rows];
        }

        if ($update_scopes !== []) {
            $payload['update_scopes'] = $update_scopes;
        }

        return $payload;
    }

    /**
     * @param  array<mixed>  $fields
     * @param  list<string>  $actions
     */
    public function hasChange(array $fields, array $actions = ['set', 'delete']): bool
    {
        return array_any(
            $fields,
            static fn (mixed $directive): bool => is_array($directive) && in_array($directive['action'] ?? null, $actions, true),
        );
    }

    /**
     * @param  list<string>  $keys
     * @return list<array<string, mixed>>
     */
    private function makeRemovedRows(string $sheet, string $key, array $keys, int $shop_id): array
    {
        if ($keys === []) {
            return [];
        }

        $ids = array_map(integer_value(...), $keys);

        if ($sheet === 'Product Category') {
            $external_ids = CategoryShop::resolveExternalIdMapByCategoryIds($shop_id, $ids);

            return array_values(Category::query()
                ->with('descriptions')
                ->whereKey($ids)
                ->where('shop_id', $shop_id)
                ->get()
                ->map(static fn (Category $category): array => [
                    'external_category_id' => $external_ids[(int) $category->id] ?? null,
                    'name'                 => $category->descriptions->first()?->name,
                ])
                ->all());
        }

        if ($sheet === 'Product Attribute') {
            $external_ids = AttributeShop::resolveExternalIdMapByAttributeIds($shop_id, $ids);

            return array_values(Attribute::query()
                ->with('descriptions')
                ->whereKey($ids)
                ->where('shop_id', $shop_id)
                ->get()
                ->map(static fn (Attribute $attribute): array => [
                    'external_attribute_id' => $external_ids[(int) $attribute->id] ?? null,
                    'attribute_name'        => $attribute->descriptions->first()?->name,
                ])
                ->all());
        }

        return array_map(static fn (string $value): array => [$key => $value], $keys);
    }
}
