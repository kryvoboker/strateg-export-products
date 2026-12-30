<?php

declare(strict_types=1);

namespace App\Services\Products\Import;

use Generator;

/**
 * Decides which rows of the other sheets belong to each row of the sheet Product.
 */
final class ImportRowLinker
{
    public function __construct(private readonly ImportDocument $document)
    {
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
}
