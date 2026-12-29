<?php

declare(strict_types=1);

namespace Tests\Feature\Jobs;

use App\Enums\Product\Import\ProductImportBatchesSourceTypeEnum;
use App\Jobs\ProcessProductImportBatchJob;
use App\Models\Attributes\Attribute;
use App\Models\Attributes\AttributeDescription;
use App\Models\Brands\Brand;
use App\Models\Brands\BrandDescription;
use App\Models\Categories\Category;
use App\Models\Categories\CategoryDescription;
use App\Models\Manufacturers\Manufacturer;
use App\Models\Manufacturers\ManufacturerDescription;
use App\Models\Products\Imports\ProductImportBatch;
use App\Models\Products\Imports\ProductImportItem;
use App\Models\Products\Product;
use App\Models\Users\User;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\Concerns\RunsApplicationMigrations;
use Tests\TestCase;

class ProcessProductImportBatchJobValuesTest extends TestCase
{
    use RunsApplicationMigrations;

    protected function setUp(): void
    {
        parent::setUp();

        Queue::fake();
        $this->runApplicationMigrations();
    }

    public function test_every_list_of_the_manual_form_is_imported(): void
    {
        $product = $this->importManually([
            'admin_quantity'     => '7',
            'admin_minimum'      => '2',
            'admin_price'        => '10.5',
            'admin_is_active'    => true,
            'admin_descriptions' => [
                'first' => ['shop_language_code' => 'uk', 'name' => 'Phone', 'description' => 'Text', 'meta_title' => 'Title'],
            ],
            'admin_images'     => ['first' => ['image' => 'products/phone.jpg', 'sort_order' => '3'], 'second' => ['sort_order' => '4']],
            'admin_attributes' => ['first' => ['attribute_name' => 'Color', 'text' => 'Black']],
            'admin_seo_urls'   => ['first' => ['shop_language_code' => 'uk', 'keyword' => 'My Phone', 'sort_order' => '2']],
            'admin_specials'   => ['first' => ['user_group_id' => '3', 'price' => '9.5', 'priority' => '2', 'date_start' => '2026-01-01 00:00:00', 'date_end' => '2026-02-01 00:00:00']],
            'admin_discounts'  => ['first' => ['user_group_id' => '2', 'quantity' => '5', 'price' => '8.5', 'priority' => '4', 'date_start' => '2026-01-01 00:00:00', 'date_end' => '2026-02-01 00:00:00']],
        ]);

        self::assertSame([7, 2, 10.5, true], [$product->quantity, $product->minimum, (float) $product->price, $product->is_active]);

        $key = ['product_id' => $product->id];
        self::assertDatabaseHas('product_descriptions', [...$key, 'name' => 'Phone', 'description' => 'Text', 'meta_title' => 'Title']);
        self::assertDatabaseCount('product_images', 1);
        self::assertDatabaseHas('product_images', [...$key, 'image' => 'products/phone.jpg', 'sort_order' => 3]);
        self::assertDatabaseHas('product_to_attributes', [...$key, 'text' => 'Black']);
        self::assertDatabaseHas('seo_urls', ['seoable_id' => $product->id, 'keyword' => 'my-phone', 'sort_order' => 2]);
        self::assertDatabaseHas('product_specials', [...$key, 'user_group_id' => 3, 'price' => 9.5, 'priority' => 2, 'date_start' => '2026-01-01 00:00:00']);
        self::assertDatabaseHas('product_discounts', [...$key, 'user_group_id' => 2, 'quantity' => 5, 'price' => 8.5, 'priority' => 4, 'date_end' => '2026-02-01 00:00:00']);
    }

    public function test_missing_values_of_the_manual_form_get_their_defaults(): void
    {
        $product = $this->importManually([
            'admin_images'    => [['image' => 'products/phone.jpg']],
            'admin_seo_urls'  => [['sort_order' => '0']],
            'admin_specials'  => [['price' => '9']],
            'admin_discounts' => [['price' => '8']],
        ]);

        self::assertSame([0, 1, 0.0, false], [$product->quantity, $product->minimum, (float) $product->price, $product->is_active]);
        self::assertDatabaseHas('product_images', ['image' => 'products/phone.jpg', 'sort_order' => 1]);
        self::assertDatabaseHas('seo_urls', ['seoable_id' => $product->id, 'keyword' => 'model-1', 'sort_order' => 1]);
        self::assertDatabaseHas('product_specials', ['user_group_id' => 1, 'price' => 9, 'priority' => 1]);
        self::assertDatabaseHas('product_discounts', ['user_group_id' => 1, 'quantity' => 1, 'price' => 8, 'priority' => 1]);
    }

    /**
     * The whole number of a text is used, and whole-number columns drop its decimals.
     */
    #[TestWith(['199,50', 199.5, 199])]
    #[TestWith(['1 200', 1200.0, 1200])]
    #[TestWith(['12abc', 12.0, 12])]
    public function test_a_number_with_other_characters_is_read_completely(string $text, float $price, int $number): void
    {
        $product = $this->importManually($this->numbersOfTheForm($text));

        self::assertSame([$number, $number, $price], [$product->quantity, $product->minimum, (float) $product->price]);
        self::assertDatabaseHas('product_specials', ['price' => $price, 'priority' => $number]);
        self::assertDatabaseHas('product_discounts', ['price' => $price, 'quantity' => $number, 'priority' => $number]);
    }

    public function test_a_text_without_a_number_fails_the_row(): void
    {
        $batch = $this->runManualImport($this->numbersOfTheForm('abc'));

        self::assertSame('failed', $batch->status);
        self::assertStringContainsString('abc', string_value(ProductImportItem::query()->sole()->error_message));
        self::assertDatabaseCount('products', 0);
    }

    public function test_existing_catalog_entities_are_found_in_any_letter_case(): void
    {
        $category_id     = Category::query()->create(['sort_order' => 0, 'is_active' => true])->id;
        $attribute_id    = Attribute::query()->create(['sort_order' => 1, 'is_active' => true])->id;
        $manufacturer_id = Manufacturer::query()->create(['sort_order' => 1, 'is_active' => true])->id;
        $brand_id        = Brand::query()->create(['sort_order' => 1, 'is_active' => true])->id;
        CategoryDescription::query()->create(['category_id' => $category_id, 'name' => 'Phones']);
        AttributeDescription::query()->create(['attribute_id' => $attribute_id, 'name' => 'Color']);
        ManufacturerDescription::query()->create(['manufacturer_id' => $manufacturer_id, 'name' => 'Apple']);
        BrandDescription::query()->create(['brand_id' => $brand_id, 'name' => 'iPhone']);

        $product = $this->importManually([
            'admin_manufacturer' => 'APPLE',
            'admin_brand'        => 'IPHONE',
            'admin_categories'   => [['category_name' => 'PHONES']],
            'admin_attributes'   => [['attribute_name' => 'COLOR', 'text' => 'Black']],
        ]);

        $key = ['product_id' => $product->id];
        self::assertDatabaseHas('category_product', [...$key, 'category_id' => $category_id]);
        self::assertDatabaseHas('product_to_attributes', [...$key, 'attribute_id' => $attribute_id]);
        self::assertDatabaseHas('product_to_manufacturer_brand', [...$key, 'manufacturer_id' => $manufacturer_id, 'brand_id' => $brand_id]);

        foreach (['categories', 'attributes', 'manufacturers', 'brands'] as $table) {
            self::assertDatabaseCount($table, 1);
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function numbersOfTheForm(string $text): array
    {
        return [
            'admin_quantity'  => $text,
            'admin_minimum'   => $text,
            'admin_price'     => $text,
            'admin_specials'  => [['price' => $text, 'priority' => $text]],
            'admin_discounts' => [['price' => $text, 'quantity' => $text, 'priority' => $text]],
        ];
    }

    /**
     * @param  array<string, mixed>  $raw_data
     */
    private function importManually(array $raw_data): Product
    {
        $batch = $this->runManualImport($raw_data);
        $error = ProductImportItem::query()->value('error_message') ?? $batch->getOption('last_error');
        self::assertSame('completed', $batch->status, string_value($error));

        return Product::query()->sole();
    }

    /**
     * @param  array<string, mixed>  $raw_data
     */
    private function runManualImport(array $raw_data): ProductImportBatch
    {
        $batch = ProductImportBatch::query()->create([
            'user_id' => User::query()->create([
                'name'      => 'Batch Owner',
                'email'     => 'batch-owner@example.test',
                'password'  => 'password',
                'is_active' => true,
            ])->id,
            'source_type' => ProductImportBatchesSourceTypeEnum::ADMIN_PANEL->value,
            'source_name' => 'Manual import',
            'status'      => 'new',
            'options'     => ['raw_data' => ['admin_model' => 'MODEL-1', ...$raw_data]],
        ]);

        (new ProcessProductImportBatchJob((int) $batch->id))->handle();

        return $batch->refresh();
    }
}
