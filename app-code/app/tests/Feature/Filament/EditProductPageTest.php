<?php

declare(strict_types=1);

namespace Tests\Feature\Filament;

use App\Enums\Product\Import\ProductImportBatchesSourceTypeEnum;
use App\Enums\Product\Import\ProductImportBatchesStatusEnum;
use App\Enums\Product\Import\ProductImportItemsStatusEnum;
use App\Filament\Resources\Catalog\Products\Pages\EditProduct;
use App\Models\Attributes\Attribute;
use App\Models\Products\Imports\ProductImportBatch;
use App\Models\Products\Imports\ProductImportItem;
use App\Models\Products\Product;
use App\Models\Products\ProductShop;
use App\Models\Products\ProductToAttribute;
use App\Models\Seo\SeoUrl;
use App\Models\Shops\Shop;
use App\Models\Shops\ShopLanguage;
use App\Models\Users\User;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Tests\Concerns\RunsApplicationMigrations;
use Tests\TestCase;

class EditProductPageTest extends TestCase
{
    use RunsApplicationMigrations;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->runApplicationMigrations();
        Filament::setCurrentPanel('opa-chirik');
        Queue::fake();

        $this->user = User::query()->create([
            'name'      => 'Product Editor',
            'email'     => 'product-editor@example.test',
            'password'  => 'password',
            'is_active' => true,
        ]);
        $this->actingAs($this->user);
    }

    public function test_saving_an_unbound_product_keeps_its_attributes_without_a_language(): void
    {
        $product = $this->createProduct();
        $this->addAttribute($product, 'Cable length', '3 m');
        $this->addAttribute($product, 'Color', 'Black');

        Livewire::test(EditProduct::class, ['record' => $product->getKey()])
            ->call('save')
            ->assertHasNoFormErrors();

        self::assertSame(
            [['Cable length', null, '3 m'], ['Color', null, 'Black']],
            $this->attributeRows($product),
        );
        self::assertSame(2, Attribute::query()->count());
    }

    public function test_saving_an_unbound_product_keeps_its_description_and_seo_url_without_a_language(): void
    {
        $product = $this->createProduct();
        $product->descriptions()->create(['name' => 'Cable', 'description' => 'A long cable']);
        SeoUrl::query()->create([
            'seoable_type' => Product::class,
            'seoable_id'   => $product->id,
            'query_key'    => 'product_id',
            'query_value'  => (string) $product->id,
            'keyword'      => 'cable',
            'sort_order'   => 1,
        ]);

        Livewire::test(EditProduct::class, ['record' => $product->getKey()])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('product_descriptions', [
            'product_id'       => $product->id,
            'shop_language_id' => null,
            'name'             => 'Cable',
            'description'      => 'A long cable',
        ]);
        $this->assertDatabaseHas('seo_urls', ['seoable_id' => $product->id, 'shop_language_id' => null, 'keyword' => 'cable']);
    }

    public function test_an_attribute_without_a_language_keeps_its_id_when_another_attribute_has_the_same_name(): void
    {
        $language = $this->createShopLanguage();
        $other    = Attribute::query()->create(['sort_order' => 1, 'is_active' => true]);
        $other->descriptions()->create(['name' => 'Color', 'shop_language_id' => $language->id]);
        $product = $this->createProduct();
        $this->addAttribute($product, 'Color', 'Black');
        $attribute_id = ProductToAttribute::query()->where('product_id', $product->id)->value('attribute_id');

        Livewire::test(EditProduct::class, ['record' => $product->getKey()])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('product_to_attributes', [
            'product_id'       => $product->id,
            'attribute_id'     => $attribute_id,
            'shop_language_id' => null,
            'text'             => 'Black',
        ]);
    }

    public function test_removing_the_attributes_of_an_unbound_product_in_the_form_deletes_them(): void
    {
        $product = $this->createProduct();
        $this->addAttribute($product, 'Cable length', '3 m');

        Livewire::test(EditProduct::class, ['record' => $product->getKey()])
            ->set('data.attributes_selected_by_language.0', [])
            ->set('data.attributes_custom_by_language.0', [])
            ->call('save')
            ->assertHasNoFormErrors();

        self::assertSame([], $this->attributeRows($product));
    }

    public function test_saving_a_bound_product_keeps_its_attributes_and_description_in_the_shop_language(): void
    {
        $language = $this->createShopLanguage();
        $product  = $this->createProduct();
        ProductShop::query()->create([
            'product_id'              => $product->id,
            'shop_id'                 => $language->shop_id,
            'product_import_batch_id' => ProductImportBatch::query()->value('id'),
        ]);
        $product->descriptions()->create(['name' => 'Cable', 'shop_language_id' => $language->id]);
        $this->addAttribute($product, 'Cable length', '3 m', $language->id);

        Livewire::test(EditProduct::class, ['record' => $product->getKey()])
            ->call('save')
            ->assertHasNoFormErrors();

        self::assertSame([['Cable length', $language->id, '3 m']], $this->attributeRows($product));
        self::assertSame(
            [['name' => 'Cable', 'shop_language_id' => $language->id]],
            $product->descriptions()->get(['name', 'shop_language_id'])->toArray(),
        );
    }

    public function test_choosing_a_shop_moves_the_data_without_a_language_to_its_default_language(): void
    {
        $language = $this->createShopLanguage();
        $product  = $this->createImportedProduct();

        Livewire::test(EditProduct::class, ['record' => $product->getKey()])
            ->set('data.bind_shop_id', $language->shop_id)
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertImportedDataHasLanguage($product, $language->id);
        self::assertSame(1, Attribute::query()->count());
        self::assertFalse(ProductShop::query()->where('product_id', $product->id)->exists());
    }

    public function test_saving_an_unbound_product_twice_keeps_its_data_without_a_language(): void
    {
        $this->createShopLanguage();
        $product = $this->createImportedProduct();

        for ($save = 1; $save <= 2; $save++) {
            Livewire::test(EditProduct::class, ['record' => $product->getKey()])
                ->call('save')
                ->assertHasNoFormErrors();
        }

        $this->assertImportedDataHasLanguage($product, null);
    }

    public function test_opening_a_product_with_a_shop_from_its_seo_url_keeps_the_data_without_a_language(): void
    {
        $language = $this->createShopLanguage();
        $product  = $this->createImportedProduct();
        SeoUrl::query()->where('seoable_id', $product->id)->update(['shop_language_id' => $language->id]);

        for ($save = 1; $save <= 2; $save++) {
            Livewire::test(EditProduct::class, ['record' => $product->getKey()])
                ->assertSet('data.bind_shop_id', $language->shop_id)
                ->call('save')
                ->assertHasNoFormErrors();
        }

        $this->assertImportedDataHasLanguage($product, $language->id);
    }

    public function test_saving_again_after_a_shop_was_chosen_keeps_the_data(): void
    {
        $language = $this->createShopLanguage();
        $product  = $this->createImportedProduct();

        Livewire::test(EditProduct::class, ['record' => $product->getKey()])
            ->set('data.bind_shop_id', $language->shop_id)
            ->call('save');
        Livewire::test(EditProduct::class, ['record' => $product->getKey()])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertImportedDataHasLanguage($product, $language->id);
    }

    public function test_the_default_language_is_selected_when_it_is_not_the_first_by_name(): void
    {
        $default = $this->createShopLanguage();
        ShopLanguage::query()->create(['shop_id' => $default->shop_id, 'name' => 'English', 'code' => 'en', 'is_active' => true, 'is_default' => false]);
        $product = $this->createImportedProduct();

        Livewire::test(EditProduct::class, ['record' => $product->getKey()])
            ->set('data.bind_shop_id', $default->shop_id)
            ->assertSet('data.bind_shop_language_id', $default->id)
            ->assertSet("data.descriptions_by_language.{$default->id}.name", 'Cable')
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('product_descriptions', ['product_id' => $product->id, 'shop_language_id' => $default->id, 'name' => 'Cable']);
        self::assertSame([['Cable length', $default->id, '3 m']], $this->attributeRows($product));
    }

    public function test_choosing_another_shop_before_saving_moves_the_data_to_that_shop_only(): void
    {
        $first   = $this->createShopLanguage();
        $second  = $this->createShopLanguage();
        $product = $this->createImportedProduct();

        Livewire::test(EditProduct::class, ['record' => $product->getKey()])
            ->set('data.bind_shop_id', $first->shop_id)
            ->set('data.bind_shop_id', $second->shop_id)
            ->assertSet('data.bind_shop_language_id', $second->id)
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertImportedDataHasLanguage($product, $second->id);
    }

    public function test_a_description_cleared_after_a_shop_was_chosen_is_saved_empty(): void
    {
        $language = $this->createShopLanguage();
        $product  = $this->createImportedProduct();

        Livewire::test(EditProduct::class, ['record' => $product->getKey()])
            ->set('data.bind_shop_id', $language->shop_id)
            ->set("data.descriptions_by_language.{$language->id}.description", null)
            ->call('save')
            ->assertHasNoFormErrors();

        self::assertSame(
            [['name' => 'Cable', 'description' => null]],
            $product->descriptions()->get(['name', 'description'])->toArray(),
        );
    }

    public function test_choosing_a_shop_without_active_languages_keeps_the_data_without_a_language(): void
    {
        $language = $this->createShopLanguage();
        ShopLanguage::query()->whereKey($language->id)->update(['is_active' => false]);
        $product = $this->createImportedProduct();

        Livewire::test(EditProduct::class, ['record' => $product->getKey()])
            ->set('data.bind_shop_id', $language->shop_id)
            ->assertSet('data.bind_shop_language_id', null)
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertImportedDataHasLanguage($product, null);
    }

    private function createImportedProduct(): Product
    {
        $product = $this->createProduct();
        $product->descriptions()->create(['name' => 'Cable', 'description' => 'A long cable']);
        $this->addAttribute($product, 'Cable length', '3 m');
        SeoUrl::query()->create([
            'seoable_type' => Product::class,
            'seoable_id'   => $product->id,
            'query_key'    => '',
            'query_value'  => (string) $product->id,
            'keyword'      => 'cable',
            'sort_order'   => 1,
        ]);

        return $product;
    }

    private function assertImportedDataHasLanguage(Product $product, ?int $shop_language_id): void
    {
        self::assertSame(
            [['name' => 'Cable', 'description' => 'A long cable', 'shop_language_id' => $shop_language_id]],
            $product->descriptions()->get(['name', 'description', 'shop_language_id'])->toArray(),
        );
        self::assertSame([['Cable length', $shop_language_id, '3 m']], $this->attributeRows($product));
        self::assertSame(
            [['keyword' => 'cable', 'shop_language_id' => $shop_language_id]],
            SeoUrl::query()->where('seoable_id', $product->id)->get(['keyword', 'shop_language_id'])->toArray(),
        );
    }

    private function createProduct(): Product
    {
        $batch = ProductImportBatch::query()->create([
            'user_id'     => $this->user->id,
            'source_type' => ProductImportBatchesSourceTypeEnum::ADMIN_PANEL->value,
            'source_name' => 'edit-product-test',
            'status'      => ProductImportBatchesStatusEnum::NEW->value,
        ]);
        $item = ProductImportItem::query()->create([
            'product_import_batch_id' => $batch->id,
            'status'                  => ProductImportItemsStatusEnum::NORMALIZED->value,
        ]);

        return Product::query()->create([
            'product_import_item_id' => $item->id,
            'family_ulid'            => (string) Str::ulid(),
            'model'                  => 'MODEL-1',
            'sku'                    => 'SKU-1',
            'ean'                    => '4820000000001',
            'quantity'               => 5,
            'price'                  => 10,
            'is_active'              => true,
        ]);
    }

    private function createShopLanguage(): ShopLanguage
    {
        $shop = Shop::query()->create([
            'name'      => 'Shop',
            'type'      => 'opencart 4',
            'base_url'  => 'https://shop.example.test',
            'is_active' => true,
        ]);

        return ShopLanguage::query()->create([
            'shop_id'    => $shop->id,
            'name'       => 'Ukrainian',
            'code'       => 'uk',
            'is_active'  => true,
            'is_default' => true,
        ]);
    }

    private function addAttribute(Product $product, string $name, string $text, ?int $shop_language_id = null): void
    {
        $attribute = Attribute::query()->create(['sort_order' => 1, 'is_active' => true]);
        $attribute->descriptions()->create(['name' => $name, 'shop_language_id' => $shop_language_id]);
        ProductToAttribute::query()->create([
            'product_id'       => $product->id,
            'attribute_id'     => $attribute->id,
            'shop_language_id' => $shop_language_id,
            'text'             => $text,
        ]);
    }

    /**
     * @return list<array{string, int|null, string|null}>
     */
    private function attributeRows(Product $product): array
    {
        $rows = [];
        foreach (ProductToAttribute::query()->where('product_id', $product->id)->orderBy('attribute_id')->get() as $row) {
            $name   = Attribute::query()->findOrFail($row->attribute_id)->descriptions()->orderBy('id')->value('name');
            $rows[] = [string_value($name), $row->shop_language_id, $row->text];
        }

        return $rows;
    }
}
