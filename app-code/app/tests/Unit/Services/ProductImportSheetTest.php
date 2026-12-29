<?php

declare(strict_types=1);

namespace Tests\Unit\Services;

use App\Services\Products\Import\ProductImportSheet;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class ProductImportSheetTest extends TestCase
{
    private const array DOCUMENT = [
        'Product'           => [['Product Id', 'Model', 'SKU', 'EAN', 'Quantity', 'Minimum', 'Image', 'Price', 'Manufacturer', 'Brand', 'Is Active', 'Date Available', 'Date Added']],
        'Description'       => [['Product Id', 'Name', 'Description', 'Meta Title', 'Meta Description', 'Meta Keywords']],
        'Image'             => [['Product Id', 'Image', 'Sort Order']],
        'Product Category'  => [['Product Id', 'Category Name']],
        'Product Attribute' => [['Product Id', 'Attribute Name', 'Attribute Text']],
        'Seo Url'           => [['Product Id', 'Query Key', 'Query Value', 'Keyword', 'Sort Order']],
        'Special'           => [['Product Id', 'User Group Id', 'Price', 'Priority', 'Date Start', 'Date End']],
        'Discount'          => [['Product Id', 'User Group Id', 'Quantity', 'Price', 'Priority', 'Date Start', 'Date End']],
    ];

    public function test_it_requires_the_documented_sheets_and_columns(): void
    {
        self::assertSame(array_keys(self::DOCUMENT), ProductImportSheet::sheetNames());
        self::assertSame(array_map(static fn (array $rows): array => $rows[0], self::DOCUMENT), ProductImportSheet::REQUIRED_HEADERS);
    }

    public function test_it_lists_the_missing_sheets(): void
    {
        self::assertSame([], ProductImportSheet::missingSheets(['Notes', ...array_reverse(array_keys(self::DOCUMENT))]));
        self::assertSame(['Image', 'Discount'], ProductImportSheet::missingSheets(array_diff(array_keys(self::DOCUMENT), ['Image', 'Discount'])));
    }

    /**
     * @param  array<string, list<list<string>>>  $changed_sheets
     */
    #[TestWith([[]], 'documented')]
    #[TestWith([['Image' => [['SORT_ORDER', 'Note', 'image', 'ProductID']]]], 'other spelling, order and column')]
    #[TestWith([['Product Attribute' => [['Product Id', 'Attribute Name', 'Attibute Text']]]], 'misspelled attribute text')]
    public function test_a_complete_document_has_no_problem(array $changed_sheets): void
    {
        self::assertNull(ProductImportSheet::findHeaderProblem([...self::DOCUMENT, ...$changed_sheets]));
    }

    /**
     * @param  array<string, list<list<string>>>  $changed_sheets
     * @param  list<string>  $missing_headers
     */
    #[TestWith([['Image' => []], 'Image', []], 'empty sheet')]
    #[TestWith([['Image' => [['Image']], 'Discount' => []], 'Image', ['Product Id', 'Sort Order']], 'first of two problems')]
    #[TestWith([['Image' => [[]]], 'Image', ['Product Id', 'Image', 'Sort Order']], 'empty header row')]
    public function test_it_finds_the_first_problem(array $changed_sheets, string $sheet, array $missing_headers): void
    {
        self::assertSame(
            ['sheet' => $sheet, 'missing_headers' => $missing_headers],
            ProductImportSheet::findHeaderProblem([...self::DOCUMENT, ...$changed_sheets]),
        );
    }

    /**
     * @param  list<list<string>>  $rows
     */
    #[TestWith([[], false], 'empty sheet')]
    #[TestWith([[['Model', 'SKU']], false], 'only the header')]
    #[TestWith([[['Model', 'SKU'], [], ['', ''], [' ', "\u{00a0}"]], false], 'blank rows')]
    #[TestWith([[['Model', 'SKU'], ['', ''], ['', 'SKU-1']], true], 'data below a blank row')]
    #[TestWith([[['Model', 'SKU'], ['0', '']], true], 'zero')]
    public function test_it_finds_data_below_the_header(array $rows, bool $has_data): void
    {
        self::assertSame($has_data, ProductImportSheet::hasDataRows($rows));
    }
}
