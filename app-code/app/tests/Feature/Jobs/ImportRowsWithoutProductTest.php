<?php

declare(strict_types=1);

namespace Tests\Feature\Jobs;

use App\Models\Products\Product;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\Concerns\ImportsDocuments;
use Tests\TestCase;

/**
 * Files without a Product Id: a row belongs to the product with the same row number.
 */
class ImportRowsWithoutProductTest extends TestCase
{
    use ImportsDocuments;

    protected function setUp(): void
    {
        parent::setUp();

        $this->setUpLanguageImports();
    }

    #[TestWith(['Description'])]
    #[TestWith(['Image'])]
    #[TestWith(['Product Category'])]
    #[TestWith(['Product Attribute'])]
    #[TestWith(['Seo Url'])]
    #[TestWith(['Special'])]
    #[TestWith(['Discount'])]
    public function test_an_extra_row_is_reported_and_the_product_is_imported(string $sheet): void
    {
        $sheets           = $this->sheetsOf($this->rowsOf('A', ''));
        $sheets[$sheet][] = $this->rowsOf('B', '')[$sheet];

        $batch = $this->importSheets($sheets);

        self::assertSame('partial_failed', $batch->status);
        self::assertSame([1, 1], [(int) $batch->total_items, (int) $batch->failed_items]);
        self::assertStringStartsWith("$sheet, row 3: ", string_value($batch->getOption('last_error')));
        $this->assertReportedRows(["$sheet 3"], $batch);
        self::assertSame($this->dataOf('A'), $this->storedDataOf('MODEL-A'));
        self::assertNull($batch->getOption('rows_without_product'));
    }

    public function test_rows_next_to_an_empty_product_row_are_reported(): void
    {
        $empty_product_row = [...$this->rowsOf('B', ''), 'Product' => ['', ' ', "\u{00a0}"]];

        $batch = $this->importSheets($this->sheetsOf($this->rowsOf('A', ''), $empty_product_row, $this->rowsOf('C', '')));

        self::assertSame('partial_failed', $batch->status);
        self::assertSame([2, 7], [(int) $batch->total_items, (int) $batch->failed_items]);
        $this->assertReportedRows(['Description 3', 'Image 3', 'Product Category 3', 'Product Attribute 3', 'Seo Url 3', 'Special 3', 'Discount 3'], $batch);
        self::assertSame($this->dataOf('C'), $this->storedDataOf('MODEL-C'));
    }

    public function test_a_document_with_rows_but_without_products_names_the_first_row(): void
    {
        $batch = $this->importSheets(['Discount' => [['', 80, 5]]]);

        self::assertSame('failed', $batch->status);
        self::assertSame([0, 1], [(int) $batch->total_items, (int) $batch->failed_items]);
        self::assertStringStartsWith('Discount, row 2: ', string_value($batch->getOption('last_error')));
        self::assertSame(0, Product::query()->count());
    }

    public function test_empty_rows_and_gaps_are_not_errors(): void
    {
        $sheets                  = $this->sheetsOf($this->rowsOf('A', ' '), $this->rowsOf('B', ''));
        $sheets['Description'][] = [' ', "\u{00a0}", ''];
        $sheets['Discount'][]    = ['', '', ''];
        $sheets['Image'][0]      = [];

        $batch = $this->importSheets($sheets);

        self::assertSame('completed', $batch->status);
        self::assertNull($batch->getErrorLogPath());
        self::assertSame([...$this->dataOf('A'), 'Image' => []], $this->storedDataOf('MODEL-A'));
        self::assertSame($this->dataOf('B'), $this->storedDataOf('MODEL-B'));
    }
}
