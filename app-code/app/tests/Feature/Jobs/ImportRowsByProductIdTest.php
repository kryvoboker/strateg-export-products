<?php

declare(strict_types=1);

namespace Tests\Feature\Jobs;

use App\Models\Products\Imports\ProductImportItem;
use App\Models\Products\Product;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\Concerns\ImportsDocuments;
use Tests\TestCase;

/**
 * Files with a Product Id in the other sheets: a row belongs to the product with the same value.
 */
class ImportRowsByProductIdTest extends TestCase
{
    use ImportsDocuments;

    protected function setUp(): void
    {
        parent::setUp();

        $this->setUpLanguageImports();
    }

    public function test_rows_in_another_order_belong_to_their_products(): void
    {
        $sheets            = $this->sheetsOf($this->rowsOf('B', 2), $this->rowsOf('A', 1));
        $sheets['Product'] = array_reverse($sheets['Product']);

        $batch = $this->importSheets($sheets);

        self::assertSame('completed', $batch->status);
        self::assertSame('product_id', $batch->getOption('row_link'));
        self::assertSame($this->dataOf('A'), $this->storedDataOf('MODEL-A'));
        self::assertSame($this->dataOf('B'), $this->storedDataOf('MODEL-B'));
    }

    public function test_a_product_id_only_in_the_sheet_product_links_by_row_number(): void
    {
        $batch = $this->importSheets($this->sheetsOf(
            [...$this->rowsOf('A', ''), 'Product' => [1, 'MODEL-A']],
            [...$this->rowsOf('B', ' '), 'Product' => [1, 'MODEL-B']],
        ));

        self::assertSame('completed', $batch->status);
        self::assertSame('row_number_ids_only_in_product', $batch->getOption('row_link'));
        self::assertSame($this->dataOf('A'), $this->storedDataOf('MODEL-A'));
        self::assertSame($this->dataOf('B'), $this->storedDataOf('MODEL-B'));
    }

    public function test_prepared_rows_with_only_a_product_id_have_no_effect(): void
    {
        $sheets = $this->sheetsOf($this->rowsOf('A', ''), $this->rowsOf('B', ''));
        // One more prepared row than products.
        $sheets['Special'] = [[1], [2], [3]];

        $batch = $this->importSheets($sheets);

        self::assertSame('completed', $batch->status);
        self::assertSame('row_number', $batch->getOption('row_link'));
        self::assertSame([...$this->dataOf('A'), 'Special' => []], $this->storedDataOf('MODEL-A'));
    }

    public function test_a_product_id_is_not_the_id_of_a_stored_product(): void
    {
        $this->importSheets($this->sheetsOf($this->rowsOf('A', '')));
        $stored = Product::query()->sole();

        $this->importSheets($this->sheetsOf($this->rowsOf('B', $stored->id)));

        self::assertSame(2, Product::query()->count());
        self::assertSame($stored->getAttributes(), $stored->fresh()?->getAttributes());
        self::assertSame($this->dataOf('A'), $this->storedDataOf('MODEL-A'));
        self::assertSame($this->dataOf('B'), $this->storedDataOf('MODEL-B'));
    }

    public function test_a_product_gets_all_its_rows_from_every_sheet(): void
    {
        $shop = $this->createShop('Shop', ['uk' => true, 'en' => true]);

        $batch = $this->importSheets([
            'Product'     => [['NEW-A', 'MODEL-A', $shop->id], [7, 'MODEL-B', $shop->id]],
            'Description' => [['NEW-A', 'Name uk', 'uk'], [7, 'Name B', 'uk'], ['NEW-A', 'Name en', 'en']],
            'Image'       => [['NEW-A', '1.jpg'], ['NEW-A', '2.jpg'], ['NEW-A', '3.jpg'], ['NEW-A', '3.jpg']],
            // The same category in two rows is one link.
            'Product Category'  => [['NEW-A', 'Phones|Sale'], ['NEW-A', 'Sale|New']],
            'Product Attribute' => [['NEW-A', 'Color|Size', 'Red|L', 'uk'], ['NEW-A', 'Weight', '5', 'uk'], ['NEW-A', 'Color', 'Red en', 'en']],
            'Seo Url'           => [['NEW-A', 'name-en', 'en'], ['NEW-A', 'name-uk', 'uk']],
            'Special'           => [['NEW-A', 50, 1], ['NEW-A', 60, 2]],
            'Discount'          => [['NEW-A', 80, 5], ['NEW-A', 70, 10]],
        ]);

        self::assertSame('completed', $batch->status);
        self::assertSame([
            'Description'       => ['Name uk', 'Name en'],
            'Image'             => ['1.jpg', '2.jpg', '3.jpg', '3.jpg'],
            'Product Category'  => ['Phones', 'Sale', 'New'],
            'Product Attribute' => ['Color: Red', 'Color: Red en', 'Size: L', 'Weight: 5'],
            'Seo Url'           => ['name-en', 'name-uk'],
            'Special'           => ['50', '60'],
            'Discount'          => ['5: 80', '10: 70'],
        ], $this->storedDataOf('MODEL-A'));
        self::assertSame(['Name B'], $this->storedDataOf('MODEL-B')['Description']);
        self::assertSame(['uk: Name uk', 'en: Name en'], $this->textsOf('MODEL-A')['descriptions']);
    }

    #[TestWith(['Description'])]
    #[TestWith(['Image'])]
    #[TestWith(['Product Category'])]
    #[TestWith(['Product Attribute'])]
    #[TestWith(['Seo Url'])]
    #[TestWith(['Special'])]
    #[TestWith(['Discount'])]
    public function test_rows_with_an_unknown_or_empty_product_id_are_reported(string $sheet): void
    {
        $sheets         = $this->sheetsOf($this->rowsOf('A', 1), $this->rowsOf('B', 2));
        $sheets[$sheet] = [$this->rowsOf('C', 99)[$sheet], $this->rowsOf('B', 2)[$sheet], $this->rowsOf('D', ' ')[$sheet], $this->rowsOf('A', 1)[$sheet]];

        $batch = $this->importSheets($sheets);

        self::assertSame('partial_failed', $batch->status);
        self::assertSame([2, 2], [(int) $batch->total_items, (int) $batch->failed_items]);
        self::assertSame("$sheet, row 2: the sheet Product has no Product Id \"99\"", $batch->getOption('last_error'));
        $this->assertReportedRows(["$sheet 2", "$sheet 4"], $batch);
        self::assertSame($this->dataOf('A'), $this->storedDataOf('MODEL-A'));
        self::assertSame($this->dataOf('B'), $this->storedDataOf('MODEL-B'));
    }

    public function test_a_product_row_without_a_product_id_creates_no_product(): void
    {
        $batch = $this->importSheets($this->sheetsOf($this->rowsOf('A', 1), ['Product' => ['', 'MODEL-B']], $this->rowsOf('C', 3)));

        self::assertSame('partial_failed', $batch->status);
        $this->assertReportedRows(['Product 3'], $batch);
        self::assertSame(['MODEL-A', 'MODEL-C'], Product::query()->orderBy('id')->pluck('model')->all());
        self::assertSame($this->dataOf('C'), $this->storedDataOf('MODEL-C'));
        self::assertSame(4, ProductImportItem::query()->orderByDesc('id')->firstOrFail()->getPayloadValue('source_meta.row_number'));
    }

    public function test_products_with_one_product_id_are_not_created(): void
    {
        $batch = $this->importSheets($this->sheetsOf(
            ['Product' => [1, 'MODEL-A'], 'Description' => [1, 'Name A']],
            ['Product' => ['1.0', 'MODEL-B'], 'Description' => [2, 'Name C']],
            ['Product' => [2, 'MODEL-C']],
        ));

        self::assertSame('partial_failed', $batch->status);
        $this->assertReportedRows(['Product 2', 'Product 3', 'Description 2'], $batch);
        self::assertSame(['MODEL-C'], Product::query()->pluck('model')->all());
        self::assertSame(['Name C'], $this->storedDataOf('MODEL-C')['Description']);
    }

    public function test_a_document_without_a_usable_product_fails(): void
    {
        $batch = $this->importSheets($this->sheetsOf($this->rowsOf('A', 1), ['Product' => [1, 'MODEL-B']]));

        self::assertSame('failed', $batch->status);
        self::assertSame([0, 9], [(int) $batch->total_items, (int) $batch->failed_items]);
        self::assertStringStartsWith('Product, row 2: ', string_value($batch->getOption('last_error')));
        self::assertSame(0, Product::query()->count());
    }

    #[TestWith(['Description'])]
    #[TestWith(['Product'])]
    public function test_a_sheet_without_any_product_id_stops_the_import(string $sheet): void
    {
        $sheets = $this->sheetsOf($this->rowsOf('A', 1), $this->rowsOf('B', 2));

        foreach (array_keys($sheets[$sheet]) as $index) {
            $sheets[$sheet][$index][0] = '';
        }

        $batch = $this->importSheets($sheets);

        self::assertSame('failed', $batch->status);
        self::assertStringStartsWith("The sheet $sheet has no Product Id", string_value($batch->getOption('last_error')));
        self::assertSame(0, Product::query()->count());
        self::assertSame(0, ProductImportItem::query()->count());
    }
}
