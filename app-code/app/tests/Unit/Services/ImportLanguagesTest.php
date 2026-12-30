<?php

declare(strict_types=1);

namespace Tests\Unit\Services;

use App\Models\Shops\Shop;
use App\Services\Products\Import\ImportLanguageProblem;
use App\Services\Products\Import\ImportLanguages;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\Concerns\ImportsLanguageTexts;
use Tests\TestCase;

class ImportLanguagesTest extends TestCase
{
    use ImportsLanguageTexts;

    private const array UK = ['shop_language_code' => 'uk', 'name' => 'Стіл'];

    private const array EN = ['shop_language_code' => 'en', 'name' => 'Table'];

    private const array NO_CODE = ['name' => 'Стіл'];

    private Shop $shop;

    protected function setUp(): void
    {
        parent::setUp();

        $this->setUpLanguageImports();
        $this->shop = $this->createShop('Strateg', ['uk' => true, 'en' => true, 'pl' => false]);
    }

    public function test_a_row_belongs_to_the_language_that_it_names(): void
    {
        $languages = ImportLanguages::ofShop($this->shop);
        $ids       = $this->shop->shopLanguage()->pluck('id', 'code');

        self::assertSame($ids['en'], $languages->idOf(['shop_language_code' => ' EN ']));
        self::assertSame($ids['uk'], $languages->idOf(self::NO_CODE));
        self::assertNull(ImportLanguages::withoutShop()->idOf(self::EN));
        self::assertNull(ImportLanguages::ofShop($this->createShop('AvStore', []))->idOf(self::NO_CODE));
    }

    #[TestWith(['pl'])]
    #[TestWith(['de'])]
    public function test_a_language_that_the_shop_does_not_use_is_a_problem(string $code): void
    {
        $payload  = ['descriptions' => [self::UK], 'seo_urls' => ['key' => ['shop_language_code' => $code, 'keyword' => 'stil']]];
        $problems = ImportLanguages::ofShop($this->shop)->findUnknown($payload);

        self::assertCount(1, $problems);
        self::assertSame([ImportLanguageProblem::UNKNOWN, 'seo_urls', 'key'], [$problems[0]->type, $problems[0]->list, $problems[0]->row]);
        self::assertSame("Seo Url: the shop Strateg (ID {$this->shop->id}) has no active language \"$code\". Its languages: uk, en", $problems[0]->describe());
        self::assertSame([], ImportLanguages::withoutShop()->findUnknown($payload));
    }

    public function test_a_shop_without_languages_accepts_only_rows_without_a_code(): void
    {
        $languages = ImportLanguages::ofShop($this->createShop('AvStore', []));

        self::assertSame([], $languages->findProblems(['descriptions' => [self::NO_CODE], 'attributes' => [['attribute_name' => 'Color', 'text' => 'Red']]]));
        self::assertStringEndsWith('Its languages: -', $languages->findProblems(['descriptions' => [self::UK]])[0]->describe());
    }

    /**
     * @param  array<string, list<array<string, string|int|null>>>  $payload
     */
    #[TestWith([['descriptions' => [self::UK, self::EN]], null])]
    #[TestWith([['descriptions' => [self::UK, self::EN, ['shop_language_code' => 'UK'] + self::UK]], 'Description: rows 1 and 3 have the same language "uk"'])]
    #[TestWith([['descriptions' => [self::NO_CODE, self::UK]], 'Description: rows 1 and 2 have the same language "uk"'])]
    #[TestWith([['descriptions' => [self::UK, ['shop_language_code' => null, 'name' => null]]], null])]
    #[TestWith([['seo_urls' => [['keyword' => 'a'], ['keyword' => 'b', 'sort_order' => 1]]], 'Seo Url: rows 1 and 2 have the same language "uk"'])]
    #[TestWith([['seo_urls' => [['keyword' => 'a'], ['keyword' => null, 'sort_order' => 1]]], null])]
    #[TestWith([['attributes' => [['attribute_name' => 'Color', 'text' => 'Red'], ['attribute_name' => 'Size', 'text' => 'L']]], null])]
    #[TestWith([['attributes' => [['attribute_name' => 'Color', 'text' => 'Red'], ['attribute_name' => ' color ', 'text' => 'Blue']]], 'Product Attribute: rows 1 and 2 have the same attribute "color" and language "uk"'])]
    #[TestWith([['attributes' => [['attribute_name' => 'Size|Колір', 'text' => 'L|Red'], ['attribute_name' => 'КОЛІР', 'text' => 'Blue']]], 'Product Attribute: rows 1 and 2 have the same attribute "колір" and language "uk"'])]
    #[TestWith([['attributes' => [['attribute_name' => 'Color', 'text' => 'Red'], ['attribute_name' => 'Color', 'text' => 'Red', 'shop_language_code' => 'en']]], null])]
    public function test_a_place_has_one_text_per_language(array $payload, ?string $problem): void
    {
        $problems = ImportLanguages::ofShop($this->shop)->findProblems($payload);

        self::assertSame($problem === null ? [] : [$problem], array_map(static fn (ImportLanguageProblem $found): string => $found->describe(), $problems));
    }

    /**
     * @param  array<string, list<array<string, string|int|null>>>  $payload
     */
    #[TestWith([['descriptions' => [self::UK], 'seo_urls' => [['keyword' => 'stil']]], false])]
    #[TestWith([['descriptions' => [self::EN], 'attributes' => [['attribute_name' => 'Color', 'text' => 'Red'], ['attribute_name' => 'Size', 'text' => 'L']]], false])]
    #[TestWith([['descriptions' => [self::UK, self::EN]], true])]
    #[TestWith([['descriptions' => [self::UK], 'seo_urls' => [['shop_language_code' => 'en', 'keyword' => 'table']]], true])]
    #[TestWith([['descriptions' => [self::NO_CODE, self::NO_CODE]], true])]
    #[TestWith([['attributes' => [['attribute_name' => 'Color', 'text' => 'Red'], ['attribute_name' => 'color', 'text' => 'Blue']]], true])]
    public function test_several_languages_or_texts_need_a_shop(array $payload, bool $needs_shop): void
    {
        $problems = ImportLanguages::withoutShop()->findProblems($payload);

        self::assertSame(
            $needs_shop ? [[ImportLanguageProblem::SHOP_REQUIRED, null]] : [],
            array_map(static fn (ImportLanguageProblem $problem): array => [$problem->type, $problem->list], $problems),
        );
    }

    public function test_the_generated_keyword_is_ukrainian_when_the_shop_has_this_language(): void
    {
        self::assertSame('uk', ImportLanguages::withoutShop()->generatedKeywordCode());
        self::assertSame('uk', ImportLanguages::ofShop($this->createShop('First', ['en' => true, 'uk' => true]))->generatedKeywordCode());
        self::assertSame('en', ImportLanguages::ofShop($this->createShop('Second', ['en' => true, 'uk' => false]))->generatedKeywordCode());
        self::assertSame('', ImportLanguages::ofShop($this->createShop('AvStore', []))->generatedKeywordCode());
    }
}
