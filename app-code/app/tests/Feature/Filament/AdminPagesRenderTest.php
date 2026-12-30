<?php

declare(strict_types=1);

namespace Tests\Feature\Filament;

use App\Filament\Resources\Catalog\Attributes\Pages\CreateAttribute;
use App\Filament\Resources\Catalog\Attributes\Pages\ListAttributes;
use App\Filament\Resources\Catalog\Brands\BrandResource;
use App\Filament\Resources\Catalog\Brands\Pages\CreateBrand;
use App\Filament\Resources\Catalog\Brands\Pages\EditBrand;
use App\Filament\Resources\Catalog\Brands\Pages\ListBrands;
use App\Filament\Resources\Catalog\Categories\Pages\CreateCategory;
use App\Filament\Resources\Catalog\Categories\Pages\ListCategories;
use App\Filament\Resources\Catalog\Manufacturers\Pages\CreateManufacturer;
use App\Filament\Resources\Catalog\Manufacturers\Pages\ListManufacturers;
use App\Filament\Resources\Catalog\Products\Pages\CreateProduct;
use App\Filament\Resources\Catalog\Products\Pages\ListProducts;
use App\Filament\Resources\ProductDeletes\Pages\CreateProductDelete;
use App\Filament\Resources\ProductDeletes\Pages\ListProductDeletes;
use App\Filament\Resources\ProductImports\Pages\CreateProductImportBatch;
use App\Filament\Resources\ProductImports\Pages\ListProductImportBatches;
use App\Filament\Resources\ProductUpdates\Pages\CreateProductUpdateBatch;
use App\Filament\Resources\ProductUpdates\Pages\ListProductUpdateBatches;
use App\Filament\Resources\Shops\ShopLanguages\Pages\CreateShopLanguage;
use App\Filament\Resources\Shops\ShopLanguages\Pages\EditShopLanguage;
use App\Filament\Resources\Shops\ShopLanguages\Pages\ListShopLanguages;
use App\Filament\Resources\Shops\Shops\Pages\CreateShop;
use App\Filament\Resources\Shops\Shops\Pages\EditShop;
use App\Filament\Resources\Shops\Shops\Pages\ListShops;
use App\Filament\Resources\Users\Users\Pages\CreateUser;
use App\Filament\Resources\Users\Users\Pages\EditUser;
use App\Filament\Resources\Users\Users\Pages\ListUsers;
use App\Models\Brands\Brand;
use App\Models\Shops\Shop;
use App\Models\Shops\ShopLanguage;
use App\Models\Users\User;
use Filament\Facades\Filament;
use Livewire\Component;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Concerns\RunsApplicationMigrations;
use Tests\TestCase;

class AdminPagesRenderTest extends TestCase
{
    use RunsApplicationMigrations;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->runApplicationMigrations();
        Filament::setCurrentPanel('opa-chirik');

        $this->user = User::query()->create([
            'name'      => 'Page Viewer',
            'email'     => 'page-viewer@example.test',
            'password'  => 'password',
            'is_active' => true,
        ]);
        $this->actingAs($this->user);
    }

    /**
     * @param class-string<Component> $page
     */
    #[DataProvider('listAndCreatePages')]
    public function test_the_page_renders(string $page): void
    {
        Livewire::test($page)->assertSuccessful();
    }

    /**
     * @return array<string, array{class-string<Component>}>
     */
    public static function listAndCreatePages(): array
    {
        $pages = [
            ListAttributes::class, CreateAttribute::class,
            ListBrands::class, CreateBrand::class,
            ListCategories::class, CreateCategory::class,
            ListManufacturers::class, CreateManufacturer::class,
            ListProducts::class, CreateProduct::class,
            ListProductDeletes::class, CreateProductDelete::class,
            ListProductImportBatches::class, CreateProductImportBatch::class,
            ListProductUpdateBatches::class, CreateProductUpdateBatch::class,
            ListShopLanguages::class, CreateShopLanguage::class,
            ListShops::class, CreateShop::class,
            ListUsers::class, CreateUser::class,
        ];

        return array_combine(array_map(class_basename(...), $pages), array_map(static fn (string $page): array => [$page], $pages));
    }

    public function test_the_update_form_explains_at_both_fields_how_rows_are_linked(): void
    {
        $html = Livewire::test(CreateProductUpdateBatch::class)->assertSuccessful()->html();

        self::assertSame(2, substr_count($html, 'Рядки всіх листів належать товару з тим самим номером рядка в листі Product.'));
    }

    public function test_edit_pages_with_shared_fields_render_their_records(): void
    {
        $shop     = $this->createShop();
        $language = $this->createLanguage($shop, 'uk');

        Livewire::test(EditUser::class, ['record' => $this->user->getKey()])
            ->assertSuccessful()
            ->assertFormSet(['email' => 'page-viewer@example.test']);
        Livewire::test(EditShop::class, ['record' => $shop->getKey()])
            ->assertSuccessful()
            ->assertFormSet(['name' => 'Shop']);
        Livewire::test(EditShopLanguage::class, ['record' => $language->getKey()])
            ->assertSuccessful()
            ->assertFormSet(['code' => 'uk']);
    }

    public function test_the_edit_title_uses_the_description_name_or_the_record_title(): void
    {
        $brand = Brand::query()->create(['is_active' => true]);

        $page = Livewire::test(EditBrand::class, ['record' => $brand->getKey()])->instance();
        self::assertInstanceOf(EditBrand::class, $page);
        self::assertSame(
            __('filament-panels::resources/pages/edit-record.title', ['label' => $page->getRecordTitle()]),
            $page->getTitle(),
        );

        $brand->descriptions()->create(['name' => 'Acme']);

        self::assertSame(
            __('filament-panels::resources/pages/edit-record.title', ['label' => '"Acme"']),
            $page->getTitle(),
        );
    }

    public function test_the_navigation_badge_shows_the_number_of_records(): void
    {
        self::assertSame('0', BrandResource::getNavigationBadge());

        Brand::query()->create(['is_active' => true]);

        self::assertSame('1', BrandResource::getNavigationBadge());
    }

    public function test_a_language_code_is_unique_only_inside_one_shop(): void
    {
        $shop       = $this->createShop();
        $other_shop = $this->createShop('Other Shop');
        $this->createLanguage($shop, 'uk');

        $form = ['name' => 'Ukrainian', 'code' => 'uk', 'is_default' => true];

        Livewire::test(CreateShopLanguage::class)
            ->fillForm([...$form, 'shop_id' => $shop->id])
            ->call('create')
            ->assertNotified(__('admin/default.errors.title'));
        self::assertSame(1, ShopLanguage::query()->count());

        Livewire::test(CreateShopLanguage::class)
            ->fillForm([...$form, 'shop_id' => $other_shop->id])
            ->call('create')
            ->assertHasNoFormErrors();
        self::assertSame(2, ShopLanguage::query()->count());
    }

    private function createShop(string $name = 'Shop'): Shop
    {
        return Shop::query()->create([
            'name'      => $name,
            'type'      => 'opencart 4',
            'base_url'  => 'https://shop.example.test',
            'is_active' => true,
        ]);
    }

    private function createLanguage(Shop $shop, string $code): ShopLanguage
    {
        return ShopLanguage::query()->create([
            'shop_id'    => $shop->id,
            'name'       => 'Language',
            'code'       => $code,
            'is_active'  => true,
            'is_default' => true,
        ]);
    }
}
