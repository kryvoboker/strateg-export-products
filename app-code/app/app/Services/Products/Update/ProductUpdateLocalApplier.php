<?php

declare(strict_types=1);

namespace App\Services\Products\Update;

use App\Models\Brands\BrandShop;
use App\Models\Categories\CategoryProduct;
use App\Models\Manufacturers\ManufacturerShop;
use App\Models\Products\Product;
use App\Models\Products\ProductDescription;
use App\Models\Products\ProductDiscount;
use App\Models\Products\ProductImage;
use App\Models\Products\ProductSpecial;
use App\Models\Products\ProductToAttribute;
use App\Models\Products\ProductToManufacturerBrand;
use App\Models\Seo\SeoUrl;
use App\Models\Shops\ShopLanguage;
use Closure;
use Illuminate\Support\Str;

/**
 * Applies the instructions of one document row to the local product and its related rows.
 */
class ProductUpdateLocalApplier
{
    /**
     * @var array<string, array{column:string,type:string,default:mixed,is_unique:bool}>
     */
    private const array PRODUCT_FIELD_MAP = [
        'model'          => ['column' => 'model', 'type' => 'string', 'default' => null, 'is_unique' => true],
        'sku'            => ['column' => 'sku', 'type' => 'string', 'default' => null, 'is_unique' => false],
        'ean'            => ['column' => 'ean', 'type' => 'string', 'default' => null, 'is_unique' => true],
        'quantity'       => ['column' => 'quantity', 'type' => 'int', 'default' => 0, 'is_unique' => false],
        'minimum'        => ['column' => 'minimum', 'type' => 'int', 'default' => 1, 'is_unique' => false],
        'image'          => ['column' => 'image', 'type' => 'string', 'default' => null, 'is_unique' => false],
        'price'          => ['column' => 'price', 'type' => 'float', 'default' => 0, 'is_unique' => false],
        'is_active'      => ['column' => 'is_active', 'type' => 'bool', 'default' => false, 'is_unique' => false],
        'date_available' => ['column' => 'date_available', 'type' => 'datetime', 'default' => null, 'is_unique' => false],
        'date_added'     => ['column' => 'date_added', 'type' => 'datetime', 'default' => null, 'is_unique' => false],
    ];

    public function __construct(private readonly ProductUpdateCatalogEntityResolver $entity_resolver)
    {
    }

    /**
     * @param  array<string, array{fields:array<string,array{action:string,value:mixed}>}>  $row_instructions
     * @return array<string, non-empty-list<int>|non-empty-list<string>>  Sheet => the rows the document changed
     */
    public function apply(int $product_id, int $resolved_shop_id, array $row_instructions): array
    {
        $this->applyLocalProductUpdates($product_id, $row_instructions['Product']['fields'] ?? []);
        $this->applyLocalProductDescriptionUpdates($product_id, $row_instructions['Description']['fields'] ?? []);

        $touched_rows          = [];
        $touched_rows['Image'] = $this->applyLocalImageUpdates($product_id, $row_instructions['Image']['fields'] ?? []);

        $touched_rows['Product Category'] = $this->applyLocalCategoryUpdates(
            $product_id,
            $resolved_shop_id,
            $row_instructions['Product Category']['fields'] ?? [],
        );
        $touched_rows['Product Attribute'] = $this->applyLocalAttributeUpdates(
            $product_id,
            $resolved_shop_id,
            $row_instructions['Product Attribute']['fields'] ?? [],
        );
        $this->applyLocalManufacturerBrandUpdates(
            $product_id,
            $resolved_shop_id,
            $row_instructions['Product']['fields'] ?? [],
        );
        $this->applyLocalSeoUrlUpdates(
            $product_id,
            $resolved_shop_id,
            $row_instructions['Seo Url']['fields'] ?? [],
        );
        $touched_rows['Special']  = $this->applyLocalSpecialUpdates($product_id, $row_instructions['Special']['fields'] ?? []);
        $touched_rows['Discount'] = $this->applyLocalDiscountUpdates($product_id, $row_instructions['Discount']['fields'] ?? []);

        return array_filter($touched_rows);
    }

    /**
     * @param  array<string,array{action:string,value:mixed}>  $product_fields
     */
    private function applyLocalProductUpdates(int $product_id, array $product_fields): void
    {
        if ($product_id <= 0 || $product_fields === []) {
            return;
        }

        $updates = [];

        foreach (self::PRODUCT_FIELD_MAP as $normalized_header => $field_config) {
            $instruction = ProductUpdateSheet::resolveSheetFieldInstruction($product_fields, $normalized_header);

            if (! is_array($instruction)) {
                continue;
            }
            $action = (string) ($instruction['action'] ?? 'skip');

            if ($action === 'skip' || $action === 'no_change') {
                continue;
            }

            $column = (string) $field_config['column'];
            if ($action === 'delete') {
                $updates[$column] = $field_config['default'];

                continue;
            }

            if ($action === 'set') {
                $updates[$column] = $this->typedValue('Product', $normalized_header, (string) $field_config['type'], $instruction['value']);
            }
        }

        if ($updates === []) {
            return;
        }

        Product::query()
            ->whereKey($product_id)
            ->update($updates);
    }

    /**
     * @param  array<string,array{action:string,value:mixed}>  $description_fields
     */
    private function applyLocalProductDescriptionUpdates(int $product_id, array $description_fields): void
    {
        if ($product_id <= 0 || $description_fields === []) {
            return;
        }

        $column_map = [
            ProductUpdateSheet::normalizeHeaderKey('Name')             => 'name',
            ProductUpdateSheet::normalizeHeaderKey('Description')      => 'description',
            ProductUpdateSheet::normalizeHeaderKey('Meta Title')       => 'meta_title',
            ProductUpdateSheet::normalizeHeaderKey('Meta Description') => 'meta_description',
            ProductUpdateSheet::normalizeHeaderKey('Meta Keywords')    => 'meta_keywords',
        ];

        $updates = [];

        foreach ($column_map as $normalized_header => $column) {
            if (! array_key_exists($normalized_header, $description_fields)) {
                continue;
            }

            $instruction = $description_fields[$normalized_header];
            $action      = (string) $instruction['action'];

            if ($action === 'skip' || $action === 'no_change') {
                continue;
            }

            if ($action === 'delete') {
                $updates[$column] = null;

                continue;
            }

            if ($action === 'set') {
                $updates[$column] = Str::trim(string_value($instruction['value']));
            }
        }

        if ($updates === []) {
            return;
        }

        $updated_rows = ProductDescription::query()
            ->where('product_id', $product_id)
            ->update($updates);

        if ($updated_rows > 0) {
            return;
        }

        ProductDescription::query()->create([
            'product_id'       => $product_id,
            'shop_language_id' => null,
            'name'             => array_key_exists('name', $updates) ? $updates['name'] : null,
            'description'      => array_key_exists('description', $updates) ? $updates['description'] : null,
            'meta_title'       => array_key_exists('meta_title', $updates) ? $updates['meta_title'] : null,
            'meta_description' => array_key_exists('meta_description', $updates) ? $updates['meta_description'] : null,
            'meta_keywords'    => array_key_exists('meta_keywords', $updates) ? $updates['meta_keywords'] : null,
        ]);
    }

    /**
     * @param  array<string,array{action:string,value:mixed}>  $image_fields
     * @return list<string>  Paths of the image before and after the change
     */
    private function applyLocalImageUpdates(int $product_id, array $image_fields): array
    {
        if ($product_id <= 0 || $image_fields === []) {
            return [];
        }

        $image_instruction = $image_fields[ProductUpdateSheet::normalizeHeaderKey('Image')] ?? ['action' => 'skip', 'value' => null];
        $sort_instruction  = $image_fields[ProductUpdateSheet::normalizeHeaderKey('Sort Order')] ?? ['action' => 'skip', 'value' => null];

        $image_action = (string) ($image_instruction['action'] ?? 'skip');
        $sort_action  = (string) ($sort_instruction['action'] ?? 'skip');

        if (in_array($image_action, ['skip', 'no_change'], true) && in_array($sort_action, ['skip', 'no_change'], true)) {
            return [];
        }

        $existing_image = ProductImage::query()
            ->where('product_id', $product_id)
            ->orderBy('id')
            ->first();

        $old_paths = $existing_image instanceof ProductImage ? [(string) $existing_image->image] : [];

        if ($image_action === 'delete') {
            if ($existing_image instanceof ProductImage) {
                $existing_image->delete();
            }

            return $old_paths;
        }

        $updates = [];

        if ($image_action === 'set') {
            $updates['image'] = Str::trim(string_value($image_instruction['value']));
        }

        if ($sort_action === 'set') {
            $updates['sort_order'] = (int) ProductUpdateSheet::number('Image', 'Sort Order', $sort_instruction['value']);
        } elseif ($sort_action === 'delete') {
            $updates['sort_order'] = 0;
        }

        if ($updates === []) {
            return [];
        }

        if ($existing_image instanceof ProductImage) {
            $existing_image->update($updates);

            return array_values(array_unique([...$old_paths, (string) $existing_image->image]));
        }

        ProductImage::query()->create([
            'product_id' => $product_id,
            'image'      => (string) ($updates['image'] ?? ''),
            'sort_order' => (int) ($updates['sort_order'] ?? 0),
        ]);

        return [(string) ($updates['image'] ?? '')];
    }

    /**
     * @param  array<string,array{action:string,value:mixed}>  $category_fields
     * @return list<int>  IDs of the categories the row adds or removes
     */
    private function applyLocalCategoryUpdates(int $product_id, int $resolved_shop_id, array $category_fields): array
    {
        if ($product_id <= 0 || $category_fields === []) {
            return [];
        }

        $category_name_instruction = $category_fields[ProductUpdateSheet::normalizeHeaderKey('Category Name')] ?? ['action' => 'skip', 'value' => null];
        $category_name_action      = (string) ($category_name_instruction['action'] ?? 'skip');

        if (in_array($category_name_action, ['skip', 'no_change'], true)) {
            return [];
        }

        if ($category_name_action === 'delete') {
            $removed_category_ids = CategoryProduct::query()->where('product_id', $product_id)->pluck('category_id');
            CategoryProduct::query()->where('product_id', $product_id)->delete();

            return array_values($removed_category_ids->map(integer_value(...))->all());
        }

        if ($category_name_action !== 'set') {
            return [];
        }

        $raw_category_path = Str::trim(string_value($category_name_instruction['value']));
        if ($raw_category_path === '') {
            return [];
        }

        $category_segments = array_values(array_filter(
            preg_split('/\s*>\s*/u', $raw_category_path) ?: [],
            static fn ($segment): bool => Str::trim((string) $segment) !== '',
        ));

        if ($category_segments === []) {
            return [];
        }

        $default_shop_language_id = $this->resolveDefaultShopLanguageId($resolved_shop_id);
        $category_id              = $this->entity_resolver->resolveOrCreateCategoryIdByPath($category_segments, $default_shop_language_id, $resolved_shop_id);

        if ($category_id <= 0) {
            return [];
        }

        CategoryProduct::query()->firstOrCreate([
            'product_id'  => $product_id,
            'category_id' => $category_id,
        ]);

        return [$category_id];
    }

    /**
     * @param  array<string,array{action:string,value:mixed}>  $attribute_fields
     * @return list<int>  IDs of the attributes the row changes or removes
     */
    private function applyLocalAttributeUpdates(int $product_id, int $resolved_shop_id, array $attribute_fields): array
    {
        if ($product_id <= 0 || $attribute_fields === []) {
            return [];
        }

        $attribute_name_instruction = $attribute_fields[ProductUpdateSheet::normalizeHeaderKey('Attribute Name')] ?? ['action' => 'skip', 'value' => null];
        $attribute_text_instruction = $attribute_fields[ProductUpdateSheet::normalizeHeaderKey('Attribute Text')] ?? ['action' => 'skip', 'value' => null];

        $attribute_name_action = (string) ($attribute_name_instruction['action'] ?? 'skip');
        $attribute_text_action = (string) ($attribute_text_instruction['action'] ?? 'skip');

        if (in_array($attribute_name_action, ['skip', 'no_change'], true) && in_array($attribute_text_action, ['skip', 'no_change'], true)) {
            return [];
        }

        $default_shop_language_id = $this->resolveDefaultShopLanguageId($resolved_shop_id);

        if ($attribute_name_action === 'delete') {
            // The names are in the default language, but an attribute leaves the product in all languages.
            $removed_attribute_ids = ProductToAttribute::query()->where('product_id', $product_id)->pluck('attribute_id');
            ProductToAttribute::query()->where('product_id', $product_id)->delete();

            return array_values($removed_attribute_ids->map(integer_value(...))->unique()->all());
        }

        if ($attribute_name_action !== 'set') {
            return [];
        }

        $attribute_name_parts = $this->splitAttributeParts($attribute_name_instruction['value']);

        if ($attribute_name_parts === []) {
            return [];
        }

        $attribute_text_parts = $this->splitAttributeParts($attribute_text_instruction['value']);

        $touched_attribute_ids = [];

        foreach ($attribute_name_parts as $part_index => $attribute_name_part) {
            $attribute_name_part = Str::trim((string) $attribute_name_part);
            if ($attribute_name_part === '') {
                continue;
            }

            $attribute_id = $this->entity_resolver->resolveOrCreateAttributeIdByName($attribute_name_part, $default_shop_language_id, $resolved_shop_id);
            if ($attribute_id <= 0) {
                continue;
            }

            $touched_attribute_ids[] = $attribute_id;

            $attribute_text = $attribute_text_action === 'set'
                ? Str::trim((string) ($attribute_text_parts[$part_index] ?? $attribute_text_parts[0] ?? ''))
                : '';
            $this->saveAttributeText($product_id, $attribute_id, $default_shop_language_id, $attribute_text_action, $attribute_text);
        }

        return array_values(array_unique($touched_attribute_ids));
    }

    /**
     * @return list<string>  Values of a cell separated by `|`
     */
    private function splitAttributeParts(mixed $value): array
    {
        return array_values(array_filter(
            preg_split('/\s*\|\s*/u', Str::trim(string_value($value))) ?: [],
            static fn (string $part): bool => Str::trim($part) !== '',
        ));
    }

    private function saveAttributeText(int $product_id, int $attribute_id, int $shop_language_id, string $text_action, string $attribute_text): void
    {
        if ($text_action === 'delete') {
            ProductToAttribute::query()
                ->where('product_id', $product_id)
                ->where('attribute_id', $attribute_id)
                ->delete();

            return;
        }

        ProductToAttribute::query()->updateOrCreate(
            [
                'product_id'       => $product_id,
                'attribute_id'     => $attribute_id,
                'shop_language_id' => $shop_language_id > 0 ? $shop_language_id : null,
            ],
            [
                'text' => $attribute_text,
            ],
        );
    }

    /**
     * @param  array<string,array{action:string,value:mixed}>  $product_fields
     */
    private function applyLocalManufacturerBrandUpdates(int $product_id, int $resolved_shop_id, array $product_fields): void
    {
        if ($product_id <= 0 || $product_fields === []) {
            return;
        }

        $manufacturer_instruction = ProductUpdateSheet::resolveSheetFieldInstruction(
            $product_fields,
            ProductUpdateSheet::normalizeHeaderKey('Manufacturer'),
        );
        $brand_instruction = ProductUpdateSheet::resolveSheetFieldInstruction(
            $product_fields,
            ProductUpdateSheet::normalizeHeaderKey('Brand'),
        );

        if (! is_array($manufacturer_instruction) && ! is_array($brand_instruction)) {
            return;
        }

        $default_shop_language_id = $this->resolveDefaultShopLanguageId($resolved_shop_id);

        $existing_binding = ProductToManufacturerBrand::query()
            ->where('product_id', $product_id)
            ->first();

        $manufacturer_id = (int) ($existing_binding->manufacturer_id ?? 0);
        $brand_id        = (int) ($existing_binding->brand_id ?? 0);

        $manufacturer_id = $this->resolveNamedEntityId(
            $manufacturer_instruction,
            $manufacturer_id,
            fn (string $name): int => $this->entity_resolver->resolveOrCreateManufacturerIdByName($name, $default_shop_language_id, $resolved_shop_id),
        );
        $brand_id = $this->resolveNamedEntityId(
            $brand_instruction,
            $brand_id,
            fn (string $name): int => $this->entity_resolver->resolveOrCreateBrandIdByName($name, $default_shop_language_id, $resolved_shop_id),
        );

        if ($manufacturer_id <= 0 && $brand_id <= 0) {
            ProductToManufacturerBrand::query()
                ->where('product_id', $product_id)
                ->delete();

            return;
        }

        ProductToManufacturerBrand::query()->updateOrCreate(
            [
                'product_id' => $product_id,
            ],
            [
                'manufacturer_id' => $manufacturer_id > 0 ? $manufacturer_id : null,
                'brand_id'        => $brand_id > 0 ? $brand_id : null,
            ],
        );

        $this->bindManufacturerAndBrandToShop($manufacturer_id, $brand_id, $resolved_shop_id);
    }

    /**
     * @param  array{action:string,value:mixed}|null  $instruction
     * @param  Closure(string): int  $resolve_id  Finds or creates the entity by its name
     */
    private function resolveNamedEntityId(?array $instruction, int $current_id, Closure $resolve_id): int
    {
        if ($instruction === null) {
            return $current_id;
        }

        if ($instruction['action'] === 'delete') {
            return 0;
        }

        if ($instruction['action'] !== 'set') {
            return $current_id;
        }

        $name = Str::trim(string_value($instruction['value']));

        return $name !== '' ? $resolve_id($name) : 0;
    }

    private function bindManufacturerAndBrandToShop(int $manufacturer_id, int $brand_id, int $resolved_shop_id): void
    {
        if ($resolved_shop_id > 0 && $manufacturer_id > 0) {
            ManufacturerShop::query()->firstOrCreate(
                [
                    'manufacturer_id' => $manufacturer_id,
                    'shop_id'         => $resolved_shop_id,
                ],
                [
                    'external_manufacturer_id' => null,
                ],
            );
        }

        if ($resolved_shop_id > 0 && $brand_id > 0) {
            BrandShop::query()->firstOrCreate(
                [
                    'brand_id' => $brand_id,
                    'shop_id'  => $resolved_shop_id,
                ],
                [
                    'external_brand_id' => null,
                ],
            );
        }
    }

    /**
     * @param  array<string,array{action:string,value:mixed}>  $seo_fields
     */
    private function applyLocalSeoUrlUpdates(int $product_id, int $resolved_shop_id, array $seo_fields): void
    {
        if ($product_id <= 0 || $seo_fields === []) {
            return;
        }

        $query_value_instruction = $seo_fields[ProductUpdateSheet::normalizeHeaderKey('Query Value')] ?? ['action' => 'skip', 'value' => null];
        $keyword_instruction     = $seo_fields[ProductUpdateSheet::normalizeHeaderKey('Keyword')] ?? ['action' => 'skip', 'value' => null];
        $sort_instruction        = $seo_fields[ProductUpdateSheet::normalizeHeaderKey('Sort Order')] ?? ['action' => 'skip', 'value' => null];

        $query_value_action = (string) ($query_value_instruction['action'] ?? 'skip');
        $keyword_action     = (string) ($keyword_instruction['action'] ?? 'skip');
        $sort_action        = (string) ($sort_instruction['action'] ?? 'skip');

        if (
            in_array($query_value_action, ['skip', 'no_change'], true)
            && in_array($keyword_action, ['skip', 'no_change'], true)
            && in_array($sort_action, ['skip', 'no_change'], true)
        ) {
            return;
        }

        $default_shop_language_id = $this->resolveDefaultShopLanguageId($resolved_shop_id);

        $seo_query = SeoUrl::query()
            ->where('seoable_type', Product::class)
            ->where('seoable_id', $product_id)
            ->where('shop_language_id', $default_shop_language_id > 0 ? $default_shop_language_id : null);

        $query_value = '';
        if ($query_value_action === 'set') {
            $query_value = Str::trim(string_value($query_value_instruction['value']));

            if ($query_value !== '') {
                $seo_query->where('query_value', $query_value);
            }
        }

        if ($keyword_action === 'delete') {
            $seo_query->delete();

            return;
        }

        $updates = $this->buildSeoUrlUpdates($product_id, $query_value, $query_value_action, $keyword_instruction, $sort_instruction);

        if ($updates === []) {
            return;
        }

        $existing_seo = $seo_query->orderBy('id')->first();

        if ($existing_seo instanceof SeoUrl) {
            $existing_seo->update($updates);

            return;
        }

        SeoUrl::query()->create([
            'seoable_type'     => Product::class,
            'seoable_id'       => $product_id,
            'shop_language_id' => $default_shop_language_id > 0 ? $default_shop_language_id : null,
            'query_value'      => (string) ($updates['query_value'] ?? $product_id),
            'keyword'          => $updates['keyword'] ?? null,
            'sort_order'       => (int) ($updates['sort_order'] ?? 0),
        ]);
    }

    /**
     * The caller handles the deletion of the keyword: it removes the whole row.
     *
     * @param  array{action:string,value:mixed}  $keyword_instruction
     * @param  array{action:string,value:mixed}  $sort_instruction
     * @return array<string, int|string>
     */
    private function buildSeoUrlUpdates(int $product_id, string $query_value, string $query_value_action, array $keyword_instruction, array $sort_instruction): array
    {
        $updates = [];

        if ($query_value_action === 'set' && $query_value !== '') {
            $updates['query_value'] = $query_value;
        } elseif ($query_value_action === 'delete') {
            $updates['query_value'] = (string) $product_id;
        }

        if ($keyword_instruction['action'] === 'set') {
            $updates['keyword'] = Str::trim(string_value($keyword_instruction['value']));
        }

        if ($sort_instruction['action'] === 'set') {
            $updates['sort_order'] = (int) ProductUpdateSheet::number('Seo Url', 'Sort Order', $sort_instruction['value']);
        } elseif ($sort_instruction['action'] === 'delete') {
            $updates['sort_order'] = 0;
        }

        return $updates;
    }

    /**
     * @param  array<string,array{action:string,value:mixed}>  $special_fields
     * @return list<int>  IDs of the customer groups the row changes or removes
     */
    private function applyLocalSpecialUpdates(int $product_id, array $special_fields): array
    {
        if ($product_id <= 0 || $special_fields === []) {
            return [];
        }

        $special_updates = $this->buildPriceRuleUpdates('Special', $special_fields);
        if ($special_updates === null) {
            return [];
        }

        if (($special_updates['__delete_all'] ?? false) === true) {
            $removed_group_ids = ProductSpecial::query()->where('product_id', $product_id)->pluck('user_group_id');
            ProductSpecial::query()->where('product_id', $product_id)->delete();

            return array_values($removed_group_ids->map(integer_value(...))->unique()->all());
        }

        $user_group_id = integer_value($special_updates['user_group_id'] ?? 1);
        unset($special_updates['user_group_id'], $special_updates['__delete_all']);

        ProductSpecial::query()->updateOrCreate(
            [
                'product_id'    => $product_id,
                'user_group_id' => $user_group_id,
            ],
            $special_updates,
        );

        return [$user_group_id];
    }

    /**
     * @param  array<string,array{action:string,value:mixed}>  $discount_fields
     * @return list<int>  IDs of the customer groups the row changes or removes
     */
    private function applyLocalDiscountUpdates(int $product_id, array $discount_fields): array
    {
        if ($product_id <= 0 || $discount_fields === []) {
            return [];
        }

        $discount_updates = $this->buildPriceRuleUpdates('Discount', $discount_fields);
        if ($discount_updates === null) {
            return [];
        }

        if (($discount_updates['__delete_all'] ?? false) === true) {
            $removed_group_ids = ProductDiscount::query()->where('product_id', $product_id)->pluck('user_group_id');
            ProductDiscount::query()->where('product_id', $product_id)->delete();

            return array_values($removed_group_ids->map(integer_value(...))->unique()->all());
        }

        $user_group_id = integer_value($discount_updates['user_group_id'] ?? 1);
        unset($discount_updates['user_group_id'], $discount_updates['__delete_all']);

        ProductDiscount::query()->updateOrCreate(
            [
                'product_id'    => $product_id,
                'user_group_id' => $user_group_id,
            ],
            $discount_updates,
        );

        return [$user_group_id];
    }

    /**
     * @param  array<string,array{action:string,value:mixed}>  $fields
     * @return array<string, mixed>|null
     */
    private function buildPriceRuleUpdates(string $sheet, array $fields): ?array
    {
        $field_map = [
            ProductUpdateSheet::normalizeHeaderKey('User Group Id') => ['column' => 'user_group_id', 'type' => 'int', 'default' => 1],
            ProductUpdateSheet::normalizeHeaderKey('Price')         => ['column' => 'price', 'type' => 'float', 'default' => 0],
            ProductUpdateSheet::normalizeHeaderKey('Priority')      => ['column' => 'priority', 'type' => 'int', 'default' => 1],
            ProductUpdateSheet::normalizeHeaderKey('Date Start')    => ['column' => 'date_start', 'type' => 'datetime', 'default' => null],
            ProductUpdateSheet::normalizeHeaderKey('Date End')      => ['column' => 'date_end', 'type' => 'datetime', 'default' => null],
        ];

        if ($sheet === 'Discount') {
            $field_map[ProductUpdateSheet::normalizeHeaderKey('Quantity')] = ['column' => 'quantity', 'type' => 'int', 'default' => 1];
        }

        $has_any_action = false;
        $all_delete     = true;
        $updates        = [];

        foreach ($field_map as $normalized_header => $config) {
            if (! array_key_exists($normalized_header, $fields)) {
                continue;
            }

            $instruction = $fields[$normalized_header];
            $action      = (string) $instruction['action'];

            if (in_array($action, ['skip', 'no_change'], true)) {
                $all_delete = false;

                continue;
            }

            $has_any_action = true;

            if ($action !== 'delete') {
                $all_delete = false;
            }

            if ($action === 'delete') {
                $updates[(string) $config['column']] = $config['default'];

                continue;
            }

            if ($action === 'set') {
                $updates[(string) $config['column']] = $this->typedValue($sheet, $normalized_header, (string) $config['type'], $instruction['value'] ?? null);
            }
        }

        if (! $has_any_action) {
            return null;
        }

        if ($all_delete) {
            return ['__delete_all' => true];
        }

        if (! array_key_exists('user_group_id', $updates)) {
            $updates['user_group_id'] = 1;
        }

        return $updates;
    }

    private function typedValue(string $sheet, string $normalized_header, string $type, mixed $value): mixed
    {
        return match ($type) {
            'int'   => (int) ProductUpdateSheet::number($sheet, Str::headline($normalized_header), $value),
            'float' => ProductUpdateSheet::number($sheet, Str::headline($normalized_header), $value),
            default => ProductUpdateSheet::normalizeValueByType($type, $value),
        };
    }

    private function resolveDefaultShopLanguageId(int $shop_id): int
    {
        return ShopLanguage::getDefaultLanguageIdByShopId($shop_id);
    }
}
