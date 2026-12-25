<?php

declare(strict_types=1);

namespace Tests\Unit\Models;

use App\Models\Attributes\Attribute;
use App\Models\Attributes\AttributeDescription;
use App\Models\Attributes\AttributeShop;
use App\Models\Brands\BrandDescription;
use App\Models\Brands\BrandShop;
use App\Models\Categories\Category;
use App\Models\Categories\CategoryDescription;
use App\Models\Categories\CategoryProduct;
use App\Models\Categories\CategoryShop;
use App\Models\Manufacturers\ManufacturerDescription;
use App\Models\Manufacturers\ManufacturerShop;
use App\Models\Products\Deletes\ProductDeleteBatch;
use App\Models\Products\Deletes\ProductDeleteItem;
use App\Models\Products\Exports\ProductExportItem;
use App\Models\Products\Imports\ProductImportBatch;
use App\Models\Products\Imports\ProductImportItem;
use App\Models\Products\ProductShop;
use App\Models\Products\ProductToAttribute;
use App\Models\Products\Updates\ProductUpdateBatch;
use App\Models\Products\Updates\ProductUpdateItem;
use App\Models\Shops\ShopLanguage;
use App\Models\Users\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;
use Throwable;

/**
 * Fixes the results and PHP types of the model read methods.
 */
class ModelReadMethodsTest extends TestCase
{
    /** @var array<string, list<string>> Table name => nullable columns; `*_id` columns are integers. */
    private const array TABLES = [
        'shop_languages'            => ['shop_id', 'code', 'name', 'is_active', 'is_default'],
        'attributes'                => ['family_ulid', 'shop_id', 'sort_order', 'is_active'],
        'attribute_descriptions'    => ['attribute_id', 'shop_language_id', 'name'],
        'attribute_shop'            => ['attribute_id', 'shop_id', 'external_attribute_id'],
        'brand_descriptions'        => ['brand_id', 'shop_language_id', 'name'],
        'brand_shop'                => ['brand_id', 'shop_id', 'external_brand_id'],
        'manufacturer_descriptions' => ['manufacturer_id', 'shop_language_id', 'name'],
        'manufacturer_shop'         => ['manufacturer_id', 'shop_id', 'external_manufacturer_id'],
        'categories'                => ['family_ulid', 'shop_id', 'parent_id', 'sort_order', 'is_active'],
        'category_descriptions'     => ['category_id', 'shop_language_id', 'name', 'description', 'h1_title', 'meta_title', 'meta_description', 'meta_keywords'],
        'category_shop'             => ['category_id', 'shop_id', 'external_category_id'],
        'category_product'          => ['category_id', 'product_id'],
        'products'                  => ['family_ulid'],
        'product_shop'              => ['product_import_batch_id', 'product_id', 'shop_id', 'external_product_id'],
        'product_to_attributes'     => ['product_id', 'attribute_id', 'shop_language_id', 'text'],
        'product_import_items'      => ['product_import_batch_id', 'product_id', 'payload', 'status'],
        'product_export_items'      => ['batchable_type', 'batchable_id', 'product_id', 'payload', 'status'],
        'product_delete_items'      => ['product_delete_batch_id', 'product_id', 'payload', 'status'],
        'product_update_items'      => ['product_update_batch_id', 'product_id', 'payload', 'status'],
        'users'                     => ['name', 'email', 'password', 'telephone'],
    ];

    protected function setUp(): void
    {
        parent::setUp();

        $this->createTables();
    }

    private function createTables(): void
    {
        foreach (self::TABLES as $table_name => $columns) {
            Schema::dropIfExists($table_name);
            Schema::create($table_name, static function (Blueprint $table) use ($columns): void {
                $table->id();
                foreach ($columns as $column) {
                    Str::endsWith($column, ['_id', 'is_active', 'is_default', 'sort_order'])
                        ? $table->integer($column)->nullable()
                        : $table->text($column)->nullable();
                }
                $table->timestamps();
            });
        }
    }

    public function test_attribute_descriptions_resolve_names_and_ids_with_language_fallback(): void
    {
        DB::table('attribute_descriptions')->insert([
            ['attribute_id' => 1, 'shop_language_id' => 5, 'name' => ' Color '],
            ['attribute_id' => 1, 'shop_language_id' => null, 'name' => 'Base'],
            ['attribute_id' => 2, 'shop_language_id' => 6, 'name' => 'Only other'],
            ['attribute_id' => 3, 'shop_language_id' => null, 'name' => 'color'],
        ]);

        self::assertSame('Color', AttributeDescription::resolveNameByAttributeAndLanguage(1, 5));
        self::assertSame('Base', AttributeDescription::resolveNameByAttributeAndLanguage(1, 99));
        self::assertSame('Only other', AttributeDescription::resolveNameByAttributeAndLanguage(2, 5));
        self::assertSame('', AttributeDescription::resolveNameByAttributeAndLanguage(404, 5));
        self::assertSame(3, AttributeDescription::findAttributeIdByNameForLanguage(' COLOR ', 5));
        self::assertSame(0, AttributeDescription::findAttributeIdByNameForLanguage('missing', 5));
    }

    public function test_external_id_maps_keep_integer_keys_and_null_values(): void
    {
        DB::table('attribute_shop')->insert([
            ['attribute_id' => 1, 'shop_id' => 7, 'external_attribute_id' => 100],
            ['attribute_id' => 2, 'shop_id' => 7, 'external_attribute_id' => null],
            ['attribute_id' => 1, 'shop_id' => 8, 'external_attribute_id' => 200],
        ]);
        DB::table('category_shop')->insert([
            ['category_id' => 1, 'shop_id' => 7, 'external_category_id' => 100],
            ['category_id' => 2, 'shop_id' => 7, 'external_category_id' => null],
        ]);

        self::assertSame([1 => 100, 2 => null], AttributeShop::resolveExternalIdMapByAttributeIds(7, [1, 2]));
        self::assertSame([], AttributeShop::resolveExternalIdMapByAttributeIds(7, []));
        self::assertSame([1 => 100, 2 => null], CategoryShop::resolveExternalIdMapByCategoryIds(7, [1, 2]));
    }

    public function test_brand_and_manufacturer_lookups_return_zero_when_nothing_matches(): void
    {
        DB::table('brand_descriptions')->insert(['brand_id' => 4, 'shop_language_id' => 5, 'name' => 'Acme']);
        DB::table('manufacturer_descriptions')->insert(['manufacturer_id' => 6, 'shop_language_id' => null, 'name' => 'Acme']);
        DB::table('brand_shop')->insert(['brand_id' => 4, 'shop_id' => 7, 'external_brand_id' => 40]);
        DB::table('manufacturer_shop')->insert(['manufacturer_id' => 6, 'shop_id' => 7, 'external_manufacturer_id' => null]);

        self::assertSame(4, BrandDescription::findBrandIdByNameForLanguage(' acme ', 5));
        self::assertSame(0, BrandDescription::findBrandIdByNameForLanguage('none', 5));
        self::assertSame(6, ManufacturerDescription::findManufacturerIdByNameForLanguage('ACME', 5));
        self::assertSame(0, ManufacturerDescription::findManufacturerIdByNameForLanguage('none', 5));
        self::assertSame(40, BrandShop::resolveExternalBrandId(4, 7));
        self::assertSame(0, BrandShop::resolveExternalBrandId(4, 8));
        self::assertSame(0, ManufacturerShop::resolveExternalManufacturerId(6, 7));
    }

    public function test_category_lookup_by_parent_and_name_prefers_the_row_without_language(): void
    {
        DB::table('categories')->insert([
            ['id' => 1, 'parent_id' => null],
            ['id' => 2, 'parent_id' => null],
            ['id' => 3, 'parent_id' => 1],
        ]);
        DB::table('category_descriptions')->insert([
            ['category_id' => 1, 'shop_language_id' => 5, 'name' => 'Toys'],
            ['category_id' => 2, 'shop_language_id' => null, 'name' => 'toys'],
            ['category_id' => 3, 'shop_language_id' => 5, 'name' => 'Toys'],
        ]);

        self::assertSame(2, CategoryDescription::findCategoryIdByParentAndName(null, ' TOYS '));
        self::assertSame(3, CategoryDescription::findCategoryIdByParentAndName(1, 'Toys'));
        self::assertNull(CategoryDescription::findCategoryIdByParentAndName(2, 'Toys'));
    }

    public function test_category_lookup_for_language_works_with_a_table_prefix(): void
    {
        DB::connection()->setTablePrefix('spme_');
        $this->createTables();

        DB::table('categories')->insert([
            ['id' => 1, 'parent_id' => null],
            ['id' => 2, 'parent_id' => null],
            ['id' => 3, 'parent_id' => 1],
        ]);
        DB::table('category_descriptions')->insert([
            ['category_id' => 1, 'shop_language_id' => 5, 'name' => 'Toys'],
            ['category_id' => 2, 'shop_language_id' => 6, 'name' => 'toys'],
            ['category_id' => 3, 'shop_language_id' => 5, 'name' => 'Toys'],
        ]);

        self::assertSame(1, Category::findCategoryIdByParentAndNameForLanguage(null, ' TOYS ', 5));
        self::assertSame(2, Category::findCategoryIdByParentAndNameForLanguage(null, 'Toys', 6));
        self::assertSame(1, Category::findCategoryIdByParentAndNameForLanguage(null, 'Toys', 0));
        self::assertSame(3, Category::findCategoryIdByParentAndNameForLanguage(1, 'Toys', 6));
        self::assertNull(Category::findCategoryIdByParentAndNameForLanguage(2, 'Toys', 5));
    }

    public function test_category_description_upsert_trims_the_name(): void
    {
        $description = CategoryDescription::upsertByCategoryAndLanguage(1, 0, ['name' => ' Toys ', 'h1_title' => 'H1']);

        self::assertSame('Toys', $description->getAttribute('name'));
        self::assertNull($description->getAttribute('shop_language_id'));
        self::assertSame('', CategoryDescription::upsertByCategoryAndLanguage(2, 5, [])->getAttribute('name'));
    }

    public function test_unique_id_lists_are_integers_with_sequential_keys(): void
    {
        DB::table('category_product')->insert([
            ['product_id' => 1, 'category_id' => 9],
            ['product_id' => 1, 'category_id' => 9],
            ['product_id' => 1, 'category_id' => 8],
        ]);
        DB::table('product_to_attributes')->insert([
            ['product_id' => 1, 'attribute_id' => 9],
            ['product_id' => 1, 'attribute_id' => 9],
            ['product_id' => 1, 'attribute_id' => 8],
        ]);

        self::assertSame([9, 8], CategoryProduct::getUniqueCategoryIdsByProductId(1));
        self::assertSame([9, 8], ProductToAttribute::getUniqueAttributeIdsByProductId(1));
    }

    public function test_shop_language_lookups(): void
    {
        DB::table('shop_languages')->insert([
            ['id' => 1, 'shop_id' => 7, 'code' => 'UA', 'is_active' => 1, 'is_default' => 0],
            ['id' => 2, 'shop_id' => 8, 'code' => 'ua', 'is_active' => 1, 'is_default' => 1],
            ['id' => 3, 'shop_id' => 7, 'code' => 'ru', 'is_active' => 0, 'is_default' => 1],
            ['id' => 4, 'shop_id' => 7, 'code' => ' EN ', 'is_active' => 1, 'is_default' => 0],
        ]);

        self::assertSame(['ua', 'en'], ShopLanguage::getActiveCodes());
        self::assertSame(3, ShopLanguage::getDefaultLanguageIdByShopId(7));
        self::assertSame(0, ShopLanguage::getDefaultLanguageIdByShopId(9));
        self::assertSame('en', ShopLanguage::getCodeById(4));
        self::assertSame('', ShopLanguage::getCodeById(404));
        self::assertSame([1, 2], ShopLanguage::resolveOrderedLanguageIdsByCode('Ua', 7));
        self::assertSame([2, 1], ShopLanguage::resolveOrderedLanguageIdsByCode('ua', 8));
    }

    public function test_product_shop_lookups_return_the_latest_ids(): void
    {
        DB::table('products')->insert([['id' => 1, 'family_ulid' => 'F1'], ['id' => 2, 'family_ulid' => 'F1']]);
        DB::table('product_shop')->insert([
            ['product_import_batch_id' => 10, 'product_id' => 1, 'shop_id' => 7, 'external_product_id' => 900],
            ['product_import_batch_id' => 11, 'product_id' => 2, 'shop_id' => 7, 'external_product_id' => null],
        ]);

        self::assertSame(900, ProductShop::resolveExternalProductId(1, 7));
        self::assertSame(0, ProductShop::resolveExternalProductId(2, 7));
        self::assertSame(2, ProductShop::resolveLatestBoundProductIdByFamilyUlidAndShop('F1', 7));
        self::assertSame(0, ProductShop::resolveLatestBoundProductIdByFamilyUlidAndShop('F2', 7));
        self::assertSame(11, ProductShop::resolveLatestBatchIdByProductId(2));
        self::assertSame(1, ProductShop::resolveLatestByProductAndShop(1, 7)?->product_id);
    }

    public function test_import_item_lookups_and_export_item_scopes(): void
    {
        DB::table('product_import_items')->insert([
            ['id' => 1, 'product_import_batch_id' => 10, 'product_id' => 5],
            ['id' => 2, 'product_import_batch_id' => 11, 'product_id' => 5],
        ]);
        DB::table('product_export_items')->insert([
            ['batchable_type' => ProductImportBatch::class, 'batchable_id' => 10, 'product_id' => 5, 'payload' => '{"shop_id":7,"operation":"update"}'],
            ['batchable_type' => ProductImportBatch::class, 'batchable_id' => 10, 'product_id' => 5, 'payload' => '{"shop_id":8,"operation":"export"}'],
        ]);

        self::assertSame(10, ProductImportItem::resolveBatchIdByProductImportItemId(1));
        self::assertSame(0, ProductImportItem::resolveBatchIdByProductImportItemId(404));
        self::assertSame(11, ProductImportItem::resolveLatestBatchIdByProductId(5));
        self::assertSame(1, ProductExportItem::query()->forBatchProductShop(10, 5, 7)->count());
        self::assertSame(2, ProductExportItem::query()->forBatchable(ProductImportBatch::class, 10)->count());
        self::assertSame(0, ProductExportItem::query()->forBatchable('', 10)->count());
        self::assertSame(1, ProductExportItem::query()->forOperation(' UPDATE ')->count());
        self::assertSame(2, ProductExportItem::query()->forOperation('')->count());
    }

    public function test_status_counters_are_integers(): void
    {
        DB::table('product_delete_items')->insert([
            ['product_delete_batch_id' => 1, 'status' => 'processing'],
            ['product_delete_batch_id' => 1, 'status' => 'deleted'],
            ['product_delete_batch_id' => 1, 'status' => 'deleted'],
        ]);
        DB::table('product_update_items')->insert([
            ['product_update_batch_id' => 1, 'status' => 'processing', 'payload' => '{"operation":"update"}'],
            ['product_update_batch_id' => 1, 'status' => 'failed', 'payload' => '{"operation":"update"}'],
            ['product_update_batch_id' => 1, 'status' => 'failed', 'payload' => '{"operation":"other"}'],
            ['product_update_batch_id' => 1, 'status' => 'successed', 'payload' => '{"operation":"restore"}'],
        ]);

        self::assertSame(['total' => 3, 'processing' => 1, 'deleted' => 2, 'failed' => 0], ProductDeleteItem::resolveStatusCountersByBatchId(1));
        self::assertSame(['total' => 2, 'processing' => 1, 'successed' => 0, 'failed' => 1], ProductUpdateItem::resolveStatusCountersByBatchId(1));
        self::assertSame(['total' => 1, 'processing' => 0, 'successed' => 1, 'failed' => 0], ProductUpdateItem::resolveStatusCountersByBatchId(1, 'restore'));
    }

    /**
     * @return iterable<string, array{class-string<ProductImportBatch|ProductDeleteBatch|ProductUpdateBatch>}>
     */
    public static function batchClasses(): iterable
    {
        yield 'import' => [ProductImportBatch::class];
        yield 'delete' => [ProductDeleteBatch::class];
        yield 'update' => [ProductUpdateBatch::class];
    }

    /**
     * @param  class-string<ProductImportBatch|ProductDeleteBatch|ProductUpdateBatch>  $batch_class
     */
    #[DataProvider('batchClasses')]
    public function test_batch_error_log_path_is_trimmed_or_null(string $batch_class): void
    {
        $batch = new $batch_class();
        self::assertNull($batch->getErrorLogPath());

        $batch->setAttribute('options', ['error_log_path' => ' logs/a.log ']);
        self::assertSame('logs/a.log', $batch->getErrorLogPath());

        $batch->setAttribute('options', ['error_log_path' => null]);
        self::assertNull($batch->getErrorLogPath());
    }

    /**
     * @return iterable<string, array{class-string<ProductImportItem|ProductDeleteItem|ProductUpdateItem>}>
     */
    public static function itemClasses(): iterable
    {
        yield 'import' => [ProductImportItem::class];
        yield 'delete' => [ProductDeleteItem::class];
        yield 'update' => [ProductUpdateItem::class];
    }

    /**
     * @param  class-string<ProductImportItem|ProductDeleteItem|ProductUpdateItem>  $item_class
     */
    #[DataProvider('itemClasses')]
    public function test_item_source_file_path_is_trimmed_or_null(string $item_class): void
    {
        $item = new $item_class();
        self::assertNull($item->getSourceFilePath());

        $item->setAttribute('payload', ['source_meta' => ['path' => ' a.xlsx ', 'row_number' => '4']]);
        self::assertSame('a.xlsx', $item->getSourceFilePath());
        self::assertSame(4, $item->getSourceRowNumber());
    }

    public function test_family_ulid_is_generated_only_when_missing(): void
    {
        $ulid = Str::ulid();

        self::assertSame((string) $ulid, (string) Attribute::query()->create(['family_ulid' => $ulid])->family_ulid);
        self::assertSame(26, Str::length((string) Attribute::query()->create(['family_ulid' => ' '])->family_ulid));
        self::assertSame(26, Str::length((string) Category::query()->create([])->family_ulid));
    }

    public function test_entity_name_uses_loaded_descriptions_then_the_database_then_the_id(): void
    {
        $category = Category::query()->create([]);
        self::assertSame('#' . $category->id, $category->getCategoryNameAttribute());

        DB::table('category_descriptions')->insert([
            ['category_id' => $category->id, 'shop_language_id' => 5, 'name' => 'Localized'],
            ['category_id' => $category->id, 'shop_language_id' => null, 'name' => ' Base '],
        ]);

        self::assertSame('Base', $category->getCategoryNameAttribute());

        $category->load('descriptions');
        self::assertSame('Localized', $category->getCategoryNameAttribute());
    }

    public function test_category_duplication_copies_the_source_description(): void
    {
        $category = $this->createCategoryWithLanguages();
        DB::table('category_descriptions')->insert(['category_id' => $category->id, 'shop_language_id' => null, 'name' => 'Toys', 'h1_title' => 'H1']);

        $duplicate = $category->duplicateForShop(8, 3);

        self::assertSame(3, $duplicate->parent_id);
        self::assertSame($category->family_ulid, $duplicate->family_ulid);
        $this->assertDatabaseHas('category_descriptions', ['category_id' => $duplicate->id, 'shop_language_id' => 2, 'name' => 'Toys', 'h1_title' => 'H1']);
    }

    public function test_category_duplication_fails_without_a_source_description(): void
    {
        $category = $this->createCategoryWithLanguages();

        try {
            $category->duplicateForShop(8);
            self::fail('Duplication without a source description must fail.');
        } catch (Throwable $exception) {
            self::assertStringNotContainsString('must fail', $exception->getMessage());
        }

        self::assertSame(0, DB::table('category_descriptions')->count());
    }

    public function test_user_keeps_the_stored_password_when_an_empty_one_is_saved(): void
    {
        $user            = User::query()->create(['name' => 'A', 'email' => 'a@example.test', 'password' => 'secret-1', 'telephone' => '+38 (050) 111-22-33']);
        $stored_password = DB::table('users')->value('password');

        $user->update(['password' => null]);

        self::assertSame($stored_password, DB::table('users')->value('password'));
        self::assertSame('380501112233', $user->telephone);
    }

    private function createCategoryWithLanguages(): Category
    {
        DB::table('shop_languages')->insert([
            ['id' => 1, 'shop_id' => 7, 'code' => 'ua', 'is_active' => 1, 'is_default' => 1],
            ['id' => 2, 'shop_id' => 8, 'code' => 'ua', 'is_active' => 1, 'is_default' => 1],
        ]);

        return Category::query()->create(['shop_id' => 7, 'sort_order' => 1, 'is_active' => true]);
    }
}
