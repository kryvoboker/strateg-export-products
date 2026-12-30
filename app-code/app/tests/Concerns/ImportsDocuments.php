<?php

declare(strict_types=1);

namespace Tests\Concerns;

use App\Enums\Product\Import\ProductImportBatchesSourceTypeEnum;
use App\Models\Products\Imports\ProductImportBatch;
use App\Models\Products\Product;
use App\Services\Products\Import\ProductImportSheet;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Revolution\Google\Sheets\Facades\Sheets;

/**
 * Imports files and Google Sheets with any rows in any sheet, and reads what each product got.
 */
trait ImportsDocuments
{
    use ImportsLanguageTexts;

    /** The columns that the rows of a test fill, in their order. The other required columns follow them and stay empty. */
    private const array FILLED_COLUMNS = [
        'Product'           => ['Product Id', 'Model', 'Shop Id'],
        'Description'       => ['Product Id', 'Name', 'Shop Language Code'],
        'Image'             => ['Product Id', 'Image'],
        'Product Category'  => ['Product Id', 'Category Name'],
        'Product Attribute' => ['Product Id', 'Attribute Name', 'Attribute Text', 'Shop Language Code'],
        'Seo Url'           => ['Product Id', 'Keyword', 'Shop Language Code'],
        'Special'           => ['Product Id', 'Price', 'Priority'],
        'Discount'          => ['Product Id', 'Price', 'Quantity'],
    ];

    /**
     * One row for a product in every sheet. Each value ends with the letter of the product.
     *
     * @return array<string, list<mixed>>
     */
    private function rowsOf(string $letter, int|float|string $product_id): array
    {
        $price = ord($letter);

        return [
            'Product'           => [$product_id, "MODEL-$letter"],
            'Description'       => [$product_id, "Name $letter"],
            'Image'             => [$product_id, "image-$letter.jpg"],
            'Product Category'  => [$product_id, "Category $letter"],
            'Product Attribute' => [$product_id, 'Color', "Color $letter"],
            'Seo Url'           => [$product_id, 'keyword-' . strtolower($letter)],
            'Special'           => [$product_id, $price, 1],
            'Discount'          => [$product_id, $price, 5],
        ];
    }

    /**
     * What a product has when it got exactly the rows of its own letter.
     *
     * @return array<string, list<string>>
     */
    private function dataOf(string $letter): array
    {
        $price = (string) ord($letter);

        return [
            'Description'       => ["Name $letter"],
            'Image'             => ["image-$letter.jpg"],
            'Product Category'  => ["Category $letter"],
            'Product Attribute' => ["Color: Color $letter"],
            'Seo Url'           => ['keyword-' . strtolower($letter)],
            'Special'           => [$price],
            'Discount'          => ["5: $price"],
        ];
    }

    /**
     * @return array<string, list<string>>
     */
    private function storedDataOf(string $model): array
    {
        $id   = (int) Product::query()->where('model', $model)->sole()->id;
        $read = static fn (string $table, string $column, string $owner = 'product_id'): array => array_values(
            DB::table($table)->where($owner, $id)->orderBy('id')->pluck($column)->map(string_value(...))->all(),
        );

        return [
            'Description'      => $read('product_descriptions', 'name'),
            'Image'            => $read('product_images', 'image'),
            'Product Category' => array_values(DB::table('category_product')
                ->join('category_descriptions', 'category_descriptions.category_id', '=', 'category_product.category_id')
                ->where('category_product.product_id', $id)
                ->orderBy('category_product.category_id')
                ->pluck('category_descriptions.name')
                ->map(string_value(...))
                ->all()),
            'Product Attribute' => array_values(DB::table('product_to_attributes')
                ->join('attribute_descriptions', 'attribute_descriptions.attribute_id', '=', 'product_to_attributes.attribute_id')
                ->where('product_to_attributes.product_id', $id)
                ->orderBy('product_to_attributes.attribute_id')
                ->get(['attribute_descriptions.name', 'product_to_attributes.text'])
                ->map(static fn (object $row): string => "$row->name: $row->text")
                ->all()),
            'Seo Url'  => $read('seo_urls', 'keyword', 'seoable_id'),
            'Special'  => array_map(static fn (string $price): string => (string) (float) $price, $read('product_specials', 'price')),
            'Discount' => array_values(DB::table('product_discounts')
                ->where('product_id', $id)
                ->orderBy('id')
                ->get(['quantity', 'price'])
                ->map(static fn (object $row): string => $row->quantity . ': ' . (float) $row->price)
                ->all()),
        ];
    }

    /**
     * @param  array<string, array<int, list<mixed>>>  $sheets  Data rows by sheet, the first one becomes row 2
     */
    private function importSheets(array $sheets): ProductImportBatch
    {
        $path = 'upload/excel/document.xlsx';
        $this->saveSheets($path, $sheets);

        return $this->processBatch(['source_type' => ProductImportBatchesSourceTypeEnum::EXCEL_FILE->value, 'source_path' => $path, 'options' => []]);
    }

    /**
     * @param  array<string, array<int, list<mixed>>>  $sheets
     * @param  list<string>  $exported_files
     */
    private function importGoogleSheet(array $sheets, array $exported_files = []): ProductImportBatch
    {
        $rows = $this->withColumnTitles($sheets);
        Sheets::shouldReceive('spreadsheet')->with('sheet_123')->andReturnSelf();
        Sheets::shouldReceive('sheetList')->andReturn(array_keys($rows));
        Sheets::shouldReceive('sheet')->andReturnSelf();
        Sheets::shouldReceive('all')->andReturn(...array_values($rows));

        return $this->processBatch([
            'source_type' => ProductImportBatchesSourceTypeEnum::GOOGLE_SHEET->value,
            'options'     => ['spreadsheet_id' => 'sheet_123', 'exported_files' => $exported_files],
        ]);
    }

    /**
     * @param  array<string, list<mixed>>  ...$products  Rows of `rowsOf()`
     * @return array<string, list<list<mixed>>>
     */
    private function sheetsOf(array ...$products): array
    {
        $sheets = [];

        foreach ($products as $rows) {
            foreach ($rows as $sheet => $row) {
                $sheets[$sheet][] = $row;
            }
        }

        return $sheets;
    }

    /**
     * @param  array<string, array<int, list<mixed>>>  $sheets
     */
    private function saveSheets(string $path, array $sheets): void
    {
        $spreadsheet = new Spreadsheet();
        $spreadsheet->removeSheetByIndex(0);

        foreach ($this->withColumnTitles($sheets) as $title => $rows) {
            $spreadsheet->createSheet()->setTitle($title)->fromArray($rows, null, 'A1', true);
        }

        File::ensureDirectoryExists(dirname(Storage::path($path)));
        (new Xlsx($spreadsheet))->save(Storage::path($path));
        $spreadsheet->disconnectWorksheets();
    }

    /**
     * @param  array<string, array<int, list<mixed>>>  $sheets
     * @return array<string, list<list<mixed>>>
     */
    private function withColumnTitles(array $sheets): array
    {
        $rows = [];

        foreach (self::FILLED_COLUMNS as $sheet => $columns) {
            $rows[$sheet] = [[...$columns, ...array_values(array_diff(ProductImportSheet::REQUIRED_HEADERS[$sheet], $columns))], ...array_values($sheets[$sheet] ?? [])];
        }

        return $rows;
    }

    private function errorFileOf(ProductImportBatch $batch): string
    {
        return (string) Storage::disk('local')->get((string) $batch->getErrorLogPath());
    }

    /**
     * @param  list<string>  $rows  Expected rows as "Discount 3", in the order of the error file
     */
    private function assertReportedRows(array $rows, ProductImportBatch $batch): void
    {
        preg_match_all('/ sheet=(\D+) row=(\d+) source=\S+ message=\1, row \2: /', $this->errorFileOf($batch), $matches, PREG_SET_ORDER);

        self::assertSame($rows, array_map(static fn (array $match): string => "$match[1] $match[2]", $matches));
    }
}
