<?php

declare(strict_types=1);

namespace App\Services\Products\Import;

use Generator;

/**
 * Decides which rows of the other sheets belong to each row of the sheet Product.
 *
 * @phpstan-type RowProblem array{sheet: string, row: int, source_path: string, message: string}
 */
final class ImportRowLinker
{
    public function __construct(private readonly ImportDocument $document)
    {
    }

    /**
     * The rows that belong to no product, with the reason. Asked before `products()`, which empties the document.
     *
     * @return list<RowProblem>
     */
    public function rowsWithoutProduct(): array
    {
        $problems = [];

        foreach (array_keys(ImportRowMapper::LISTS) as $sheet) {
            foreach ($this->document->rowNumbers($sheet) as $number) {
                if (! $this->document->hasRow('Product', $number)) {
                    $problems[] = $this->problem($sheet, $number, 'the sheet Product has no product in this row');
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
            $rows = [];

            foreach (array_keys(ImportRowMapper::LISTS) as $sheet) {
                if ($this->document->hasRow($sheet, $number)) {
                    $rows[$sheet] = [$number => $this->document->takeRow($sheet, $number)];
                }
            }

            yield $number => ['product' => $this->document->takeRow('Product', $number), 'rows' => $rows];
        }
    }

    /**
     * The page of an import shows only the text of the first problem, so the text names the row itself.
     *
     * @return RowProblem
     */
    private function problem(string $sheet, int $number, string $reason): array
    {
        return [
            'sheet'       => $sheet,
            'row'         => $number,
            'source_path' => $this->document->pathOf($number),
            'message'     => "$sheet, row $number: $reason",
        ];
    }
}
