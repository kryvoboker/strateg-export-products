<?php

declare(strict_types=1);

namespace Tests\Unit\Services;

use App\Models\Attributes\Attribute;
use App\Models\Brands\Brand;
use App\Models\Categories\Category;
use App\Models\Manufacturers\Manufacturer;
use App\Models\Shops\Shop;
use App\Models\Shops\ShopLanguage;
use App\Supports\Services\Products\ShopCatalogEntityMatcher;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Pdo\Sqlite;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Concerns\RunsApplicationMigrations;
use Tests\TestCase;

class ShopCatalogEntityMatcherTest extends TestCase
{
    use RunsApplicationMigrations;

    private const int SHOP = 1;

    private const int OTHER_SHOP = 2;

    private int $default_language_id = 0;

    private int $second_language_id = 0;

    private int $other_shop_language_id = 0;

    protected function setUp(): void
    {
        parent::setUp();

        $this->runApplicationMigrations();

        foreach ([self::SHOP, self::OTHER_SHOP] as $shop_id) {
            (new Shop())->forceFill([
                'id'        => $shop_id,
                'name'      => "Shop {$shop_id}",
                'is_active' => true,
                'base_url'  => "https://shop-{$shop_id}.test",
                'api_url'   => "https://shop-{$shop_id}.test/api",
                'api_token' => 'token',
                'type'      => 'opencart',
            ])->save();
        }

        $this->default_language_id    = $this->createLanguage(self::SHOP, 'uk', true);
        $this->second_language_id     = $this->createLanguage(self::SHOP, 'ru', false);
        $this->other_shop_language_id = $this->createLanguage(self::OTHER_SHOP, 'uk', true);
    }

    /**
     * @return array<string, array{class-string<Attribute>|class-string<Brand>|class-string<Category>|class-string<Manufacturer>}>
     */
    public static function kinds(): array
    {
        return [
            'category'     => [Category::class],
            'attribute'    => [Attribute::class],
            'manufacturer' => [Manufacturer::class],
            'brand'        => [Brand::class],
        ];
    }

    /**
     * @param  class-string<Attribute>|class-string<Brand>|class-string<Category>|class-string<Manufacturer>  $kind
     */
    #[DataProvider('kinds')]
    public function test_it_ignores_letter_case_and_outer_spaces_only(string $kind): void
    {
        $expected = $this->create($kind, self::SHOP, [$this->default_language_id => ' Screen Size ']);

        self::assertSame($expected->id, $this->find($this->create($kind, null, [0 => '  SCREEN size '])));
        self::assertNull($this->find($this->create($kind, null, [0 => 'Screen-size'])));
        self::assertNull($this->find($this->create($kind, null, [0 => 'Screen  size'])));
    }

    /**
     * @param  class-string<Attribute>|class-string<Brand>|class-string<Category>|class-string<Manufacturer>  $kind
     */
    #[DataProvider('kinds')]
    public function test_it_ignores_the_case_of_cyrillic_letters(string $kind): void
    {
        $this->useUnicodeLower();
        $expected = $this->create($kind, self::SHOP, [$this->default_language_id => 'Завод Кабель']);

        self::assertSame($expected->id, $this->find($this->create($kind, null, [0 => ' ЗАВОД КАБЕЛЬ '])));
    }

    /**
     * @param  class-string<Attribute>|class-string<Brand>|class-string<Category>|class-string<Manufacturer>  $kind
     */
    #[DataProvider('kinds')]
    public function test_an_empty_name_matches_nothing(string $kind): void
    {
        $this->create($kind, self::SHOP, [0 => '']);

        self::assertNull($this->find($this->create($kind, null, [0 => '  '])));
        self::assertNull($this->find($this->create($kind, null, [])));
    }

    /**
     * @param  class-string<Attribute>|class-string<Brand>|class-string<Category>|class-string<Manufacturer>  $kind
     */
    #[DataProvider('kinds')]
    public function test_it_compares_names_without_a_language_and_in_a_second_language(string $kind): void
    {
        $without_language = $this->create($kind, self::SHOP, [0 => 'Weight']);
        $second_language  = $this->create($kind, self::SHOP, [
            $this->default_language_id => 'Kolir',
            $this->second_language_id  => 'Cvet',
        ]);

        self::assertSame($without_language->id, $this->find($this->create($kind, null, [0 => 'weight'])));
        self::assertSame($second_language->id, $this->find($this->create($kind, null, [0 => 'cvet'])));
    }

    /**
     * @param  class-string<Attribute>|class-string<Brand>|class-string<Category>|class-string<Manufacturer>  $kind
     */
    #[DataProvider('kinds')]
    public function test_it_ignores_other_shops_and_their_languages(string $kind): void
    {
        $this->create($kind, self::OTHER_SHOP, [$this->other_shop_language_id => 'Weight']);
        $this->create($kind, null, [0 => 'Weight']);
        $this->create($kind, self::SHOP, [
            $this->default_language_id    => 'Size',
            $this->other_shop_language_id => 'Weight',
        ]);

        self::assertNull($this->find($this->create($kind, null, [0 => 'Weight'])));
    }

    /**
     * @param  class-string<Attribute>|class-string<Brand>|class-string<Category>|class-string<Manufacturer>  $kind
     */
    #[DataProvider('kinds')]
    public function test_the_name_of_a_record_of_another_shop_is_its_default_name(string $kind): void
    {
        $expected = $this->create($kind, self::SHOP, [$this->default_language_id => 'Weight']);
        $this->create($kind, self::SHOP, [$this->default_language_id => 'Masse']);
        $source = $this->create($kind, self::OTHER_SHOP, [
            $this->createLanguage(self::OTHER_SHOP, 'fr', false) => 'Masse',
            $this->other_shop_language_id                        => 'Weight',
        ]);

        self::assertSame($expected->id, $this->find($source));
    }

    /**
     * @param  class-string<Attribute>|class-string<Brand>|class-string<Category>|class-string<Manufacturer>  $kind
     */
    #[DataProvider('kinds')]
    public function test_equal_records_are_ordered_by_language_then_external_id_then_age(string $kind): void
    {
        $source          = $this->create($kind, null, [0 => 'Weight']);
        $second_language = $this->create($kind, self::SHOP, [$this->second_language_id => 'Weight']);
        $this->addExternalId($second_language, self::SHOP, 5);
        self::assertSame($second_language->id, $this->find($source));

        $oldest = $this->create($kind, self::SHOP, [$this->default_language_id => 'Weight'], is_active: false);
        $this->addExternalId($oldest, self::SHOP, null);
        $this->create($kind, self::SHOP, [0 => 'Weight']);
        self::assertSame($oldest->id, $this->find($source));

        $exported = $this->create($kind, self::SHOP, [$this->default_language_id => 'Weight']);
        $this->addExternalId($exported, self::SHOP, 7);
        self::assertSame($exported->id, $this->find($source));
    }

    public function test_an_external_id_of_another_shop_does_not_count(): void
    {
        $oldest = $this->create(Attribute::class, self::SHOP, [0 => 'Weight']);
        $newer  = $this->create(Attribute::class, self::SHOP, [0 => 'Weight']);
        $this->addExternalId($newer, self::OTHER_SHOP, 7);

        self::assertSame($oldest->id, $this->find($this->create(Attribute::class, null, [0 => 'Weight'])));
    }

    public function test_a_category_matches_only_under_the_same_parent(): void
    {
        $phones  = $this->create(Category::class, self::SHOP, [0 => 'Phones']);
        $laptops = $this->create(Category::class, self::SHOP, [0 => 'Laptops']);
        $nested  = $this->create(Category::class, self::SHOP, [0 => 'Accessories'], $phones->id);
        $source  = $this->create(Category::class, null, [0 => 'Accessories']);
        $matcher = new ShopCatalogEntityMatcher();

        self::assertSame($nested->id, $matcher->findCategoryId($source, self::SHOP, $phones->id));
        self::assertNull($matcher->findCategoryId($source, self::SHOP, $laptops->id));
        self::assertNull($matcher->findCategoryId($source, self::SHOP, null));

        $root = $this->create(Category::class, self::SHOP, [0 => 'Accessories']);
        self::assertSame($root->id, $matcher->findCategoryId($source, self::SHOP, null));
    }

    public function test_a_manufacturer_is_not_a_brand(): void
    {
        $this->create(Manufacturer::class, self::SHOP, [0 => 'Bosch']);

        self::assertNull($this->find($this->create(Brand::class, null, [0 => 'Bosch'])));
    }

    private function find(Attribute|Brand|Category|Manufacturer $source): ?int
    {
        $matcher = new ShopCatalogEntityMatcher();

        return match (true) {
            $source instanceof Category     => $matcher->findCategoryId($source, self::SHOP, null),
            $source instanceof Attribute    => $matcher->findAttributeId($source, self::SHOP),
            $source instanceof Manufacturer => $matcher->findManufacturerId($source, self::SHOP),
            $source instanceof Brand        => $matcher->findBrandId($source, self::SHOP),
        };
    }

    private function createLanguage(int $shop_id, string $code, bool $is_default): int
    {
        return (int) ShopLanguage::query()->create([
            'shop_id'    => $shop_id,
            'code'       => $code,
            'name'       => $code,
            'is_active'  => true,
            'is_default' => $is_default,
        ])->id;
    }

    /**
     * @param  class-string<Attribute>|class-string<Brand>|class-string<Category>|class-string<Manufacturer>  $kind
     * @param  array<int, string>  $names  Name by language ID; 0 means a name without a language.
     */
    private function create(string $kind, ?int $shop_id, array $names, ?int $parent_id = null, bool $is_active = true): Attribute|Brand|Category|Manufacturer
    {
        $record = $kind::query()->create([
            'shop_id'    => $shop_id,
            'sort_order' => 1,
            'is_active'  => $is_active,
            ...($kind === Category::class ? ['parent_id' => $parent_id] : []),
        ]);

        foreach ($names as $language_id => $name) {
            $record->descriptions()->create([
                'shop_language_id' => $language_id > 0 ? $language_id : null,
                'name'             => $name,
            ]);
        }

        return $record->fresh() ?? $record;
    }

    private function addExternalId(Attribute|Brand|Category|Manufacturer $record, int $shop_id, ?int $external_id): void
    {
        $entity = Str::snake(class_basename($record));

        DB::table("{$entity}_shop")->insert([
            "{$entity}_id"          => $record->id,
            'shop_id'               => $shop_id,
            "external_{$entity}_id" => $external_id,
        ]);
    }

    /**
     * SQLite lowers ASCII letters only, PostgreSQL lowers all of them.
     */
    private function useUnicodeLower(): void
    {
        $pdo = DB::connection()->getPdo();
        self::assertInstanceOf(Sqlite::class, $pdo);
        $pdo->createFunction('LOWER', static fn (?string $value): ?string => $value === null ? null : Str::lower($value), 1);
    }
}
