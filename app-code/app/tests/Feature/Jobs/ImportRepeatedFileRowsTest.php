<?php

declare(strict_types=1);

namespace Tests\Feature\Jobs;

use App\Models\Products\Imports\ProductImportBatch;
use App\Models\Products\Product;
use App\Models\Products\ProductToAttribute;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Concerns\ImportsDocuments;
use Tests\TestCase;

/**
 * Several rows of one product in a file that contradict each other.
 */
class ImportRepeatedFileRowsTest extends TestCase
{
    use ImportsDocuments;

    protected function setUp(): void
    {
        parent::setUp();

        $this->setUpLanguageImports();
    }

    /**
     * @return iterable<string, array{string, list<list<mixed>>, string}>
     */
    public static function repeats(): iterable
    {
        yield 'description' => ['Description', [[1, 'First', 'uk'], [2, 'Name B', 'uk'], [1, 'Second', ' UK ']], 'Description: rows 2 and 4 have the same language "uk"'];
        yield 'default language' => ['Description', [[2, 'Name B'], [1, 'First', 'uk'], [1, 'Second']], 'Description: rows 3 and 4 have the same language "uk"'];
        yield 'keyword' => ['Seo Url', [[1, 'first', 'en'], [], [1, 'second', 'en']], 'Seo Url: rows 2 and 4 have the same language "en"'];
        yield 'attribute' => ['Product Attribute', [[1, 'Color|Size', 'Red|L', 'uk'], [2, 'Color', 'Red', 'uk'], [1, ' color ', 'Blue', 'uk']], 'Product Attribute: rows 2 and 4 have the same attribute "color" and language "uk"'];
        yield 'discount' => ['Discount', [[2, 80, 5], [1, 80, 5], [1, 90, 10], [1, 70, 5]], 'Discount: rows 3 and 5 of the product have the same customer group, quantity, priority and dates.'];
        yield 'special' => ['Special', [[1, 80, 1], [1, 70, 1]], 'Special: rows 2 and 3 of the product have the same customer group, priority and dates.'];
        yield 'free for ever' => ['Discount', [[2, 80, 5], [1, 80, 5], [1, 0, 10]], 'Discount: row 4 has no end date, so its value must be above zero.'];
        yield 'unknown language' => ['Description', [[1, 'First', 'uk'], [1, 'Second', 'pl']], 'Description: the shop Shop (ID 1) has no active language "pl". Its languages: uk, en'];
    }

    /**
     * @param  list<list<mixed>>  $rows
     */
    #[DataProvider('repeats')]
    public function test_a_repeat_fails_its_product_and_names_the_rows(string $sheet, array $rows, string $message): void
    {
        $shop = $this->createShop('Shop', ['uk' => true, 'en' => true]);

        $batch = $this->importSheets(['Product' => [[1, 'MODEL-A', $shop->id], [2, 'MODEL-B', $shop->id]], $sheet => $rows]);

        $this->assertFirstProductFailed($message, $batch);
    }

    public function test_several_languages_without_a_shop_need_a_shop(): void
    {
        $batch = $this->importSheets(['Product' => [[1, 'MODEL-A'], [2, 'MODEL-B']], 'Description' => [[1, 'Name uk', 'uk'], [1, 'Name en', 'en'], [2, 'Name B', 'uk']]]);

        $this->assertFirstProductFailed('Choose a shop: without a shop an import has one language and one text for each place', $batch);
    }

    public function test_an_equal_attribute_without_a_shop_names_its_rows(): void
    {
        $batch = $this->importSheets(['Product' => [[1, 'MODEL-A'], [2, 'MODEL-B']], 'Product Attribute' => [[1, 'Color', 'Red'], [1, 'Color', 'Blue']]]);

        $this->assertFirstProductFailed('Product Attribute: rows 2 and 3 have the same attribute "color" and language "-"', $batch);
    }

    public function test_one_text_for_each_place_needs_no_shop(): void
    {
        $batch = $this->importSheets(['Product' => [[1, 'MODEL-A']], 'Description' => [[1, 'Name uk', 'uk']], 'Seo Url' => [[1, 'name-en', 'en']]]);

        self::assertSame('completed', $batch->status);
        self::assertSame(['descriptions' => ['-: Name uk'], 'attributes' => [], 'seo_urls' => ['-: name-en']], $this->textsOf('MODEL-A'));
    }

    public function test_a_mismatched_attribute_row_leaves_no_attributes(): void
    {
        $batch = $this->importSheets(['Product' => [[1, 'MODEL-A'], [2, 'MODEL-B']], 'Product Attribute' => [[1, 'Color', 'Red'], [2, 'Color', 'Blue'], [1, 'Size|Weight', 'L']]]);

        self::assertSame(['partial_failed', 1], [$batch->status, (int) $batch->failed_items]);
        self::assertStringStartsWith('Invalid product attribute mapping', string_value($batch->getOption('last_error')));
        self::assertSame(['MODEL-A', 'MODEL-B'], Product::query()->orderBy('id')->pluck('model')->all());
        self::assertSame(['Blue'], ProductToAttribute::query()->pluck('text')->all());
    }

    private function assertFirstProductFailed(string $message, ProductImportBatch $batch): void
    {
        self::assertSame($message, $batch->getOption('last_error'));
        self::assertSame(['partial_failed', 1], [$batch->status, (int) $batch->failed_items]);
        self::assertSame(['MODEL-B'], Product::query()->pluck('model')->all());
    }
}
