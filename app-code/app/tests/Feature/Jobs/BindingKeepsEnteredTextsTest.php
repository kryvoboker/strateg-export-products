<?php

declare(strict_types=1);

namespace Tests\Feature\Jobs;

use App\Jobs\ProcessProductShopBindingJob;
use App\Models\Shops\Shop;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\Concerns\ImportsLanguageTexts;
use Tests\TestCase;

class BindingKeepsEnteredTextsTest extends TestCase
{
    use ImportsLanguageTexts;

    private Shop $shop;

    protected function setUp(): void
    {
        parent::setUp();

        $this->setUpLanguageImports();
        $this->shop = $this->createShop('Strateg', ['uk' => true, 'en' => true, 'de' => true]);
    }

    public function test_only_the_missing_languages_of_a_manual_import_are_translated(): void
    {
        $this->importManual([
            'admin_shop_id'      => $this->shop->id,
            'admin_descriptions' => [['shop_language_code' => 'uk', 'name' => 'Стіл'], ['shop_language_code' => 'en', 'name' => 'Table']],
            'admin_attributes'   => $this->values('Color', ['uk' => 'Червоний', 'en' => 'Red']),
            'admin_seo_urls'     => [['shop_language_code' => 'uk', 'keyword' => 'stil'], ['shop_language_code' => 'en', 'keyword' => 'table']],
        ]);
        $this->runBindings();

        $texts = $this->textsOf();
        self::assertSame(['uk: Стіл', 'en: Table', 'de: translated'], $texts['descriptions']);
        self::assertSame(['uk: Червоний', 'en: Red', 'de: translated'], $texts['attributes']);
        self::assertCount(3, $texts['seo_urls']);
        self::assertSame(['uk: stil', 'en: table'], array_slice($texts['seo_urls'], 0, 2));
    }

    public function test_the_texts_of_a_file_row_keep_their_language(): void
    {
        $this->importFile([['shop' => $this->shop->id, 'description' => ['en', 'Table'], 'attribute' => ['en', 'Color', 'Red'], 'seo' => ['en', 'table']]]);
        $this->runBindings();

        $texts = $this->textsOf();
        self::assertSame(['uk: translated', 'en: Table', 'de: translated'], $texts['descriptions']);
        self::assertSame(['uk: translated', 'en: Red', 'de: translated'], $texts['attributes']);
        self::assertContains('en: table', $texts['seo_urls']);
        self::assertCount(3, $texts['seo_urls']);
    }

    public function test_an_entered_value_equal_to_the_default_language_is_not_translated(): void
    {
        $this->importManual([
            'admin_shop_id'      => $this->shop->id,
            'admin_descriptions' => [['name' => 'Стіл']],
            'admin_attributes'   => $this->values('Size', ['uk' => 'XL', 'en' => 'XL']),
        ]);
        $this->runBindings();

        self::assertSame(['uk: XL', 'en: XL', 'de: translated'], $this->textsOf()['attributes']);
    }

    public function test_an_attribute_only_in_another_language_is_translated_into_the_default_one(): void
    {
        $this->importManual([
            'admin_shop_id'      => $this->shop->id,
            'admin_descriptions' => [['name' => 'Стіл']],
            'admin_attributes'   => [...$this->values('Size', ['uk' => 'Великий']), ...$this->values('Color', ['en' => 'Red'])],
        ]);
        $this->runBindings();

        self::assertEqualsCanonicalizing(
            ['uk: Великий', 'uk: translated', 'en: Red', 'en: translated', 'de: translated', 'de: translated'],
            $this->textsOf()['attributes'],
        );
    }

    /**
     * The name is in lower case, because LOWER() of SQLite leaves Cyrillic letters as they are.
     */
    #[TestWith([true, 1])]
    #[TestWith([false, 2])]
    public function test_two_names_are_one_attribute_only_when_the_shop_joins_them(bool $shop_has_both, int $attributes): void
    {
        if ($shop_has_both) {
            $this->createShopAttribute(['uk' => 'колір', 'en' => 'Color']);
        }

        $this->importManual([
            'admin_shop_id'      => $this->shop->id,
            'admin_descriptions' => [['name' => 'Стіл']],
            'admin_attributes'   => [...$this->values('колір', ['uk' => 'Червоний']), ...$this->values('Color', ['en' => 'Red'])],
        ]);
        $this->runBindings();

        $texts = $this->textsOf()['attributes'];
        self::assertContains('uk: Червоний', $texts);
        self::assertContains('en: Red', $texts);
        self::assertCount(3 * $attributes, $texts);
    }

    public function test_a_text_without_a_language_gets_the_default_one(): void
    {
        $this->importManual(['admin_descriptions' => [['shop_language_code' => 'en', 'name' => 'Стіл']], 'admin_attributes' => $this->values('Size', ['en' => 'XL'])]);

        ProcessProductShopBindingJob::dispatch((int) DB::table('products')->value('id'), [$this->shop->id]);
        $this->runBindings();

        self::assertSame(['uk: Стіл', 'en: translated', 'de: translated'], $this->textsOf()['descriptions']);
        self::assertSame(['uk: XL', 'en: translated', 'de: translated'], $this->textsOf()['attributes']);
    }

    /**
     * @param  array<string, string>  $texts  Value by language code
     * @return list<array<string, string>>
     */
    private function values(string $attribute, array $texts): array
    {
        return array_map(static fn (string $code): array => ['attribute_name' => $attribute, 'shop_language_code' => $code, 'text' => $texts[$code]], array_keys($texts));
    }

    /**
     * @param  array<string, string>  $names  Name by language code
     */
    private function createShopAttribute(array $names): void
    {
        $attribute_id = DB::table('attributes')->insertGetId(['family_ulid' => (string) Str::ulid(), 'shop_id' => $this->shop->id, 'sort_order' => 1, 'is_active' => true]);
        DB::table('attribute_shop')->insert(['attribute_id' => $attribute_id, 'shop_id' => $this->shop->id]);

        foreach ($names as $code => $name) {
            DB::table('attribute_descriptions')->insert([
                'attribute_id'     => $attribute_id,
                'shop_language_id' => $this->shop->shopLanguage()->where('code', $code)->value('id'),
                'name'             => $name,
            ]);
        }
    }
}
