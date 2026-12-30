<?php

declare(strict_types=1);

namespace Tests\Feature\Jobs;

use App\Jobs\ProcessProductImportBatchJob;
use App\Models\Products\Imports\ProductImportItem;
use App\Models\Products\Product;
use App\Models\Products\ProductDiscount;
use Illuminate\Support\Facades\Storage;
use Tests\Concerns\ImportsDocuments;
use Tests\TestCase;

/**
 * A Google Sheet with more than 500 rows is saved in parts, but it stays one document.
 */
class ImportGoogleSheetPartsTest extends TestCase
{
    use ImportsDocuments;

    protected function setUp(): void
    {
        parent::setUp();

        $this->setUpLanguageImports();
    }

    public function test_every_product_is_imported_once_with_its_row_in_the_google_sheet(): void
    {
        $batch = $this->importGoogleSheet(['Product' => $this->productRows(502), 'Discount' => [...array_fill(0, 500, []), ['', 80, 5]]]);

        self::assertSame('completed', $batch->status);
        self::assertCount(2, array_value($batch->getOption('exported_files')));
        self::assertSame(range(2, 503), $this->rowNumbers());
        $this->assertStored(502, 1);

        (new ProcessProductImportBatchJob((int) $batch->id))->handle();

        $this->assertStored(502, 1);
        self::assertSame(502, ProductImportItem::query()->count());
    }

    public function test_a_row_without_a_product_has_its_row_in_the_google_sheet(): void
    {
        $batch = $this->importGoogleSheet(['Product' => $this->productRows(502), 'Discount' => [...array_fill(0, 600, []), ['', 80, 5]]]);

        self::assertSame('partial_failed', $batch->status);
        $this->assertReportedRows(['Discount 602'], $batch);
        self::assertSame(502, Product::query()->count());
    }

    public function test_a_missing_saved_part_is_read_from_the_google_sheet_again(): void
    {
        $rows = $this->productRows(502);
        $this->saveSheets('upload/excel/old/part_01.xlsx', ['Product' => array_slice($rows, 0, 500)]);

        $batch = $this->importGoogleSheet(['Product' => $rows], ['upload/excel/old/part_01.xlsx', 'upload/excel/old/part_02.xlsx']);

        self::assertSame('completed', $batch->status);
        self::assertSame(502, Product::query()->count());
        self::assertSame(502, Product::query()->distinct()->count('model'));

        foreach (array_value($batch->getOption('exported_files')) as $file) {
            self::assertTrue(Storage::exists(string_value($file)));
        }
    }

    public function test_a_product_gets_its_rows_from_every_part(): void
    {
        $batch = $this->importGoogleSheet([
            'Product'  => $this->productRows(502, true),
            'Discount' => [['1', 80, 5], ...array_fill(0, 598, []), ['1', 70, 10], ['502', 60, 5], ['999', 50, 5]],
        ]);

        self::assertSame('partial_failed', $batch->status);
        $this->assertReportedRows(['Discount 603'], $batch);
        self::assertSame(502, Product::query()->count());
        self::assertSame(['5: 80', '10: 70'], $this->storedDataOf('MODEL-1')['Discount']);
        self::assertSame(['5: 60'], $this->storedDataOf('MODEL-502')['Discount']);
    }

    public function test_product_ids_only_in_the_second_part_link_the_whole_google_sheet(): void
    {
        $batch = $this->importGoogleSheet([
            'Product'  => $this->productRows(502, true),
            'Discount' => [['', 80, 5], ...array_fill(0, 599, []), ['502', 60, 5]],
        ]);

        self::assertSame('product_id', $batch->getOption('row_link'));
        $this->assertReportedRows(['Discount 2'], $batch);
        self::assertSame([], $this->storedDataOf('MODEL-1')['Discount']);
        self::assertSame(['5: 60'], $this->storedDataOf('MODEL-502')['Discount']);
    }

    public function test_a_product_id_repeated_in_another_part_is_reported(): void
    {
        $rows      = $this->productRows(502, true);
        $rows[501] = ['1', 'MODEL-502'];

        $batch = $this->importGoogleSheet(['Product' => $rows, 'Discount' => [['2', 80, 5]]]);

        $this->assertReportedRows(['Product 2', 'Product 503'], $batch);
        self::assertSame(500, Product::query()->count());
        self::assertSame(['5: 80'], $this->storedDataOf('MODEL-2')['Discount']);
    }

    /**
     * @return list<list<string>>
     */
    private function productRows(int $count, bool $with_ids = false): array
    {
        return array_map(static fn (int $number): array => [$with_ids ? (string) $number : '', "MODEL-$number"], range(1, $count));
    }

    /**
     * @return list<int>
     */
    private function rowNumbers(): array
    {
        return array_values(ProductImportItem::query()->orderBy('id')->get()
            ->map(static fn (ProductImportItem $item): int => integer_value($item->getPayloadValue('source_meta.row_number')))
            ->all());
    }

    private function assertStored(int $products, int $discounts): void
    {
        self::assertSame($products, Product::query()->count());
        self::assertSame($products, Product::query()->distinct()->count('model'));
        self::assertSame($discounts, ProductDiscount::query()->count());
    }
}
