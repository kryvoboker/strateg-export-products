<?php

declare(strict_types=1);

namespace Tests\Feature\Products;

use App\Models\Shops\Shop;
use App\Models\Shops\ShopLanguage;
use App\Services\Products\ProductEditStateBuilderService;
use Tests\Concerns\RunsApplicationMigrations;
use Tests\TestCase;

class ProductEditStateBuilderServiceTest extends TestCase
{
    use RunsApplicationMigrations;

    private ShopLanguage $language;

    protected function setUp(): void
    {
        parent::setUp();

        $this->runApplicationMigrations();
        $shop           = Shop::query()->create(['name' => 'Shop', 'type' => 'opencart 4', 'base_url' => 'https://shop.example.test', 'is_active' => true]);
        $this->language = ShopLanguage::query()->create(['shop_id' => $shop->id, 'name' => 'Ukrainian', 'code' => 'uk', 'is_active' => true, 'is_default' => true]);
    }

    public function test_only_blank_description_fields_are_filled(): void
    {
        $tabs = $this->fill(['descriptions_by_language' => [
            0                   => ['name' => 'Imported', 'description' => 'Imported text', 'meta_title' => 'Imported title'],
            $this->language->id => ['name' => 'Shop name', 'description' => null, 'meta_title' => ' '],
        ]]);

        self::assertSame(
            ['name' => 'Shop name', 'description' => 'Imported text', 'meta_title' => 'Imported title'],
            $tabs['descriptions_by_language'][$this->language->id],
        );
    }

    public function test_only_attributes_missing_in_the_tab_are_added(): void
    {
        $tabs = $this->fill([
            'attributes_selected_by_language' => [0 => [5, 7], $this->language->id => ['5']],
            'attributes_custom_by_language'   => [
                0                   => [['attribute_name' => ' color', 'text' => 'White'], ['attribute_name' => 'Length', 'text' => '3 m']],
                $this->language->id => ['row' => ['attribute_name' => 'Color', 'text' => 'Black']],
            ],
        ]);

        self::assertSame([5, 7], $tabs['attributes_selected_by_language'][$this->language->id]);
        self::assertSame(
            [['attribute_name' => 'Color', 'text' => 'Black'], ['attribute_name' => 'Length', 'text' => '3 m']],
            array_values((array) $tabs['attributes_custom_by_language'][$this->language->id]),
        );
    }

    public function test_the_seo_url_is_filled_only_when_the_tab_has_no_keyword(): void
    {
        $imported = [['keyword' => 'imported']];

        $blank  = $this->fill(['seo_urls_by_language' => [0 => $imported, $this->language->id => [['keyword' => '']]]]);
        $filled = $this->fill(['seo_urls_by_language' => [0 => $imported, $this->language->id => [['keyword' => 'shop']]]]);

        self::assertSame($imported, $blank['seo_urls_by_language'][$this->language->id]);
        self::assertSame([['keyword' => 'shop']], $filled['seo_urls_by_language'][$this->language->id]);
    }

    public function test_nothing_is_filled_without_data_without_a_language_or_without_a_shop(): void
    {
        $bound   = ['descriptions_by_language' => [$this->language->id => ['name' => null]]];
        $unbound = ['descriptions_by_language' => [0 => ['name' => 'Imported']]];

        self::assertSame($bound['descriptions_by_language'], $this->fill($bound)['descriptions_by_language']);
        self::assertSame(
            $unbound['descriptions_by_language'],
            app(ProductEditStateBuilderService::class)->fillDefaultLanguageTabs($unbound, 0)['descriptions_by_language'],
        );
    }

    /**
     * @param  array<string, mixed>  $state
     * @return array<string, array<array-key, mixed>>
     */
    private function fill(array $state): array
    {
        return app(ProductEditStateBuilderService::class)->fillDefaultLanguageTabs($state, $this->language->shop_id);
    }
}
