<?php

declare(strict_types=1);

namespace Tests\Feature\Filament;

use App\Filament\Resources\Catalog\Attributes\Pages\CreateAttribute;
use App\Filament\Resources\Catalog\Attributes\Pages\EditAttribute;
use App\Filament\Resources\Catalog\Attributes\Pages\ListAttributes;
use App\Filament\Resources\Catalog\Brands\Pages\CreateBrand;
use App\Filament\Resources\Catalog\Brands\Pages\ListBrands;
use App\Filament\Resources\Catalog\Categories\Pages\ListCategories;
use App\Filament\Resources\Catalog\Categories\Schemas\CategoryForm;
use App\Filament\Resources\Catalog\Manufacturers\Pages\CreateManufacturer;
use App\Filament\Resources\Catalog\Manufacturers\Pages\ListManufacturers;
use App\Jobs\ProcessAttributeNameTranslationJob;
use App\Models\Attributes\Attribute;
use App\Models\Brands\Brand;
use App\Models\Categories\Category;
use App\Models\Manufacturers\Manufacturer;
use App\Models\Shops\Shop;
use App\Models\Shops\ShopLanguage;
use App\Models\Users\User;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Queue;
use Livewire\Component;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Concerns\RunsApplicationMigrations;
use Tests\TestCase;

class CatalogReferenceResourcesTest extends TestCase
{
    use RunsApplicationMigrations;

    private Shop $first_shop;

    private Shop $second_shop;

    protected function setUp(): void
    {
        parent::setUp();

        $this->runApplicationMigrations();
        Filament::setCurrentPanel('opa-chirik');
        Queue::fake();

        $this->actingAs(User::query()->create([
            'name'      => 'Catalog Editor',
            'email'     => 'catalog-editor@example.test',
            'password'  => 'password',
            'is_active' => true,
        ]));

        $this->first_shop  = $this->createShop('A Shop');
        $this->second_shop = $this->createShop('B Shop');
    }

    /**
     * @param class-string<Component> $page
     * @param class-string<Attribute|Brand|Manufacturer> $model
     */
    #[DataProvider('createPages')]
    public function test_a_record_is_created_with_its_name_and_shops(string $page, string $model, string $name_field): void
    {
        Livewire::test($page)
            ->fillForm([
                $name_field => 'Acme',
                'shop_ids'  => [(string) $this->first_shop->id, (string) $this->second_shop->id],
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $record = $model::query()->sole();
        self::assertSame('Acme', $record->descriptions()->sole()->getAttribute('name'));
        self::assertEqualsCanonicalizing(
            [$this->first_shop->id, $this->second_shop->id],
            $record->shops()->pluck('shops.id')->all(),
        );
    }

    /**
     * @return array<string, array{class-string<Component>, class-string<Model>, string}>
     */
    public static function createPages(): array
    {
        return [
            'attribute'    => [CreateAttribute::class, Attribute::class, 'attribute_name'],
            'brand'        => [CreateBrand::class, Brand::class, 'brand_name'],
            'manufacturer' => [CreateManufacturer::class, Manufacturer::class, 'manufacturer_name'],
        ];
    }

    public function test_attribute_pages_queue_the_translation_for_the_selected_shops(): void
    {
        Livewire::test(CreateAttribute::class)
            ->fillForm(['attribute_name' => 'Color', 'shop_ids' => [$this->first_shop->id, $this->second_shop->id]])
            ->call('create')
            ->assertHasNoFormErrors();
        $attribute = Attribute::query()->sole();

        Queue::assertPushed(
            ProcessAttributeNameTranslationJob::class,
            fn (ProcessAttributeNameTranslationJob $job): bool => $job->attribute_id === $attribute->id
                && $job->shop_ids === [$this->first_shop->id, $this->second_shop->id],
        );

        Livewire::test(EditAttribute::class, ['record' => $attribute->getKey()])
            ->fillForm(['shop_ids' => [$this->second_shop->id]])
            ->call('save')
            ->assertHasNoFormErrors();

        Queue::assertPushed(
            ProcessAttributeNameTranslationJob::class,
            fn (ProcessAttributeNameTranslationJob $job): bool => $job->shop_ids === [$this->second_shop->id],
        );
        self::assertSame([$this->second_shop->id], $attribute->shops()->pluck('shops.id')->all());
    }

    /**
     * @param class-string<Component> $page
     * @param class-string<Attribute|Brand|Category|Manufacturer> $model
     */
    #[DataProvider('listPages')]
    public function test_the_bulk_binding_copies_a_record_to_every_selected_shop(string $page, string $model, string $action): void
    {
        $record = $model::query()->create(['shop_id' => $this->first_shop->id, 'is_active' => true]);
        $record->descriptions()->create(['name' => 'Acme']);

        Livewire::test($page)
            ->assertTableColumnStateSet('shop_context', 'A Shop', $record)
            ->selectTableRecords([$record->getKey()])
            ->callAction(TestAction::make($action)->table()->bulk(), [
                'shop_ids' => [(string) $this->first_shop->id, (string) $this->second_shop->id],
            ])
            ->assertHasNoFormErrors();

        self::assertSame(
            [$this->first_shop->id, $this->second_shop->id],
            $model::query()->orderBy('id')->pluck('shop_id')->all(),
        );
    }

    /**
     * @return array<string, array{class-string<Component>, class-string<Model>, string}>
     */
    public static function listPages(): array
    {
        return [
            'attributes'    => [ListAttributes::class, Attribute::class, 'bindAttributesToShops'],
            'brands'        => [ListBrands::class, Brand::class, 'bindBrandsToShops'],
            'categories'    => [ListCategories::class, Category::class, 'bindCategoriesToShops'],
            'manufacturers' => [ListManufacturers::class, Manufacturer::class, 'bindManufacturersToShops'],
        ];
    }

    #[DataProvider('categorySortColumns')]
    public function test_categories_are_sorted_in_both_directions(string $column): void
    {
        $first  = $this->createCategory('Apples', $this->first_shop);
        $second = $this->createCategory('Bananas', $this->second_shop);

        Livewire::test(ListCategories::class)
            ->sortTable($column)
            ->assertCanSeeTableRecords([$first, $second], inOrder: true)
            ->sortTable($column, 'desc')
            ->assertCanSeeTableRecords([$second, $first], inOrder: true);
    }

    /**
     * @return array<string, array{string}>
     */
    public static function categorySortColumns(): array
    {
        return ['name' => ['category_name'], 'shops' => ['shops'], 'shop scope' => ['shop_context']];
    }

    public function test_the_children_browser_shows_the_children_of_a_category(): void
    {
        $parent  = $this->createCategory('Garden', $this->first_shop);
        $child   = $this->createCategory('Tools', $this->first_shop, $parent);
        $no_shop = $this->createCategory('Seeds', null, $parent);
        $this->createCategory('Shovels', $this->first_shop, $child);

        $page = Livewire::test(ListCategories::class)
            ->call('showCategoryChildren', $parent->id)
            ->assertSet('selected_category_id', $parent->id)
            ->assertSet('selected_category_name', 'Garden')
            ->assertSee('Tools')
            ->instance();

        self::assertInstanceOf(ListCategories::class, $page);
        self::assertSame(
            [
                [$child->id, 'Tools', 'A Shop', 1, true],
                [$no_shop->id, 'Seeds', __('admin/categories/categories.columns.no_shops'), 0, true],
            ],
            array_map(
                static fn (array $row): array => [$row['id'], $row['name'], $row['shop_name'], $row['children_count'], $row['can_edit']],
                $page->children_by_parent_id[$parent->id],
            ),
        );
    }

    public function test_parent_options_are_a_tree_and_fall_back_to_the_id(): void
    {
        $parent  = $this->createCategory('Garden');
        $child   = $this->createCategory('Tools', null, $parent);
        $unnamed = Category::query()->create(['is_active' => true]);

        self::assertSame(
            [$parent->id => 'Garden', $child->id => '  Tools', $unnamed->id => '#' . $unnamed->id],
            CategoryForm::getParentCategoryOptions(null),
        );
        self::assertSame([$unnamed->id => '#' . $unnamed->id], CategoryForm::getParentCategoryOptions($parent));
    }

    public function test_selected_shop_ids_skip_invalid_and_repeated_bindings(): void
    {
        self::assertSame([5, 7], CategoryForm::getSelectedShopIds(['shop_bindings' => [
            'a' => ['shop_id' => '5'],
            'b' => 'broken',
            'c' => ['shop_id' => null],
            'd' => ['shop_id' => 5],
            'e' => ['shop_id' => 7],
        ]]));
        self::assertSame([], CategoryForm::getSelectedShopIds([]));
    }

    private function createShop(string $name): Shop
    {
        $shop = Shop::query()->create([
            'name'      => $name,
            'type'      => 'opencart 4',
            'base_url'  => 'https://shop.example.test',
            'is_active' => true,
        ]);
        ShopLanguage::query()->create([
            'shop_id'    => $shop->id,
            'name'       => 'Ukrainian',
            'code'       => 'uk',
            'is_active'  => true,
            'is_default' => true,
        ]);

        return $shop;
    }

    private function createCategory(string $name, ?Shop $shop = null, ?Category $parent = null): Category
    {
        $category = Category::query()->create([
            'shop_id'   => $shop?->id,
            'parent_id' => $parent?->id,
            'is_active' => true,
        ]);
        $category->descriptions()->create(['name' => $name]);

        return $category;
    }
}
