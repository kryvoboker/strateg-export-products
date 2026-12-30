<?php

declare(strict_types=1);

namespace App\Services\Products\Import;

use Generator;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Decides which rows of the other sheets belong to each row of the sheet Product.
 *
 * The whole document is linked in one way: by `Product Id` when a sheet other than Product has it, by row number otherwise.
 *
 * @phpstan-type RowProblem array{sheet: string, row: int, source_path: string, message: string}
 */
final class ImportRowLinker
{
    public const string BY_PRODUCT_ID = 'product_id';

    public const string BY_ROW_NUMBER = 'row_number';

    /** Only the sheet Product has a `Product Id`, so it links nothing. */
    public const string BY_ROW_NUMBER_IDS_ONLY_IN_PRODUCT = 'row_number_ids_only_in_product';

    public readonly string $link;

    /** @var array<string, array<array-key, list<int>>> Row numbers by sheet and `Product Id`, only for a document linked by it */
    private array $rows_by_id = [];

    /**
     * @throws RuntimeException when a whole sheet has no `Product Id` in a document linked by it
     */
    public function __construct(private readonly ImportDocument $document)
    {
        $has_ids    = $this->hasProductId(array_keys(ImportRowMapper::LISTS));
        $this->link = match (true) {
            $has_ids                         => self::BY_PRODUCT_ID,
            $this->hasProductId(['Product']) => self::BY_ROW_NUMBER_IDS_ONLY_IN_PRODUCT,
            default                          => self::BY_ROW_NUMBER,
        };

        if ($has_ids) {
            foreach (ProductImportSheet::sheetNames() as $sheet) {
                $this->rows_by_id[$sheet] = $this->rowsById($sheet);
            }
        }
    }

    /**
     * The value by which rows are compared: 1, `1.0`, ` 1 ` and `001` are one `Product Id`.
     *
     * The numbers stay text, so a long one loses no digit. Exactly three zeros after a separator can be thousands,
     * so `1,000` is not 1.
     */
    public static function key(string $product_id): string
    {
        $key = Str::trim((string) preg_replace('/[\s\x{00A0}\x{202F}\x{2009}]+/u', ' ', $product_id));

        return preg_match('/^0*(\d+)(?:[.,](?!000$)0+)?$/', $key, $matches) === 1 ? $matches[1] : $key;
    }

    /**
     * The rows that belong to no product, with the reason. Asked before `products()`, which empties the document.
     *
     * @return list<RowProblem>
     */
    public function rowsWithoutProduct(): array
    {
        $problems = [];

        foreach (ProductImportSheet::sheetNames() as $sheet) {
            foreach ($this->document->rowNumbers($sheet) as $number) {
                $reason = $this->link === self::BY_PRODUCT_ID ? $this->idProblem($sheet, $number) : $this->numberProblem($number);

                if ($reason !== null) {
                    // The page of an import shows only the text of the first problem, so the text names the row itself.
                    $problems[] = [
                        'sheet'       => $sheet,
                        'row'         => $number,
                        'source_path' => $this->document->pathOf($number),
                        'message'     => "$sheet, row $number: $reason",
                    ];
                }
            }
        }

        return $problems;
    }

    /**
     * The products by their row number, each with its rows by sheet and row number. The document forgets the rows it gave.
     *
     * @return Generator<int, array{product: array<string, string>, rows: array<string, array<int, array<string, string>>>}>
     */
    public function products(): Generator
    {
        foreach ($this->document->rowNumbers('Product') as $number) {
            if ($this->link === self::BY_PRODUCT_ID && $this->idProblem('Product', $number) !== null) {
                continue;
            }

            $rows = [];

            foreach (array_keys(ImportRowMapper::LISTS) as $sheet) {
                foreach ($this->rowNumbersOfProduct($sheet, $number) as $row_number) {
                    $rows[$sheet][$row_number] = $this->document->takeRow($sheet, $row_number);
                }
            }

            yield $number => ['product' => $this->document->takeRow('Product', $number), 'rows' => $rows];
        }
    }

    /**
     * @param  list<string>  $sheets
     */
    private function hasProductId(array $sheets): bool
    {
        foreach ($sheets as $sheet) {
            foreach ($this->document->rowNumbers($sheet) as $number) {
                if ($this->idOf($sheet, $number) !== '') {
                    return true;
                }
            }
        }

        return false;
    }

    private function idOf(string $sheet, int $number): string
    {
        return self::key($this->document->productIdOf($sheet, $number));
    }

    /**
     * @return array<array-key, list<int>>
     */
    private function rowsById(string $sheet): array
    {
        $rows        = [];
        $row_numbers = $this->document->rowNumbers($sheet);

        foreach ($row_numbers as $number) {
            $id = $this->idOf($sheet, $number);

            if ($id !== '') {
                $rows[$id][] = $number;
            }
        }

        if ($rows === [] && $row_numbers !== []) {
            throw new RuntimeException("The sheet $sheet has no Product Id, but other sheets have it. Fill it in all sheets, or remove it from all sheets except Product");
        }

        return $rows;
    }

    /**
     * @return list<int>
     */
    private function rowNumbersOfProduct(string $sheet, int $product_row): array
    {
        if ($this->link === self::BY_PRODUCT_ID) {
            return $this->rows_by_id[$sheet][$this->idOf('Product', $product_row)] ?? [];
        }

        return $this->document->hasRow($sheet, $product_row) ? [$product_row] : [];
    }

    private function numberProblem(int $number): ?string
    {
        return $this->document->hasRow('Product', $number) ? null : 'the sheet Product has no product in this row';
    }

    private function idProblem(string $sheet, int $number): ?string
    {
        $id = $this->idOf($sheet, $number);

        if ($id === '') {
            return 'the row has no Product Id';
        }

        $product_rows = $this->rows_by_id['Product'][$id] ?? [];
        $shown_id     = Str::limit($id, 100);

        return match (count($product_rows)) {
            0       => "the sheet Product has no Product Id \"$shown_id\"",
            1       => null,
            default => "several products have the Product Id \"$shown_id\", the first one in row $product_rows[0] of the sheet Product",
        };
    }
}
