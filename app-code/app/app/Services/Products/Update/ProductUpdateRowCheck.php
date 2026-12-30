<?php

declare(strict_types=1);

namespace App\Services\Products\Update;

use App\Services\Products\Import\ImportDocument;
use App\Services\Products\Import\ImportRowLinker;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Finds rows of the other sheets that do not belong to the product in the same row of the sheet Product.
 */
final readonly class ProductUpdateRowCheck
{
    /**
     * @param  array<string, array{headers:array<string,int>,rows:array<int,array<string,string>>}>  $document
     */
    public function __construct(private array $document)
    {
    }

    /**
     * A row without a `Product Id` is accepted: the row number alone links it.
     *
     * @throws RuntimeException when a filled row names another product
     */
    public function assertRowNamesProduct(int $row_number, int $product_id): void
    {
        $other_products = [];

        foreach (ProductUpdateSheet::relatedSheetNames() as $sheet) {
            $row    = $this->document[$sheet]['rows'][$row_number] ?? [];
            $row_id = $row[ImportDocument::PRODUCT_ID] ?? '';

            // An `x` is no ID, the same as in the sheet Product.
            if (! $this->isFilled($row) || ProductUpdateSheet::buildFieldInstruction($row_id)['action'] !== 'set') {
                continue;
            }

            $row_key = ImportRowLinker::key($row_id);

            if ($row_key !== (string) $product_id) {
                $other_products[] = sprintf('"%s" in %s', Str::limit($row_key, 100), $sheet);
            }
        }

        if ($other_products !== []) {
            throw new RuntimeException(sprintf(
                'Row %d: the sheet Product has product %d, but the Product Id is %s',
                $row_number,
                $product_id,
                implode(', ', $other_products),
            ));
        }
    }

    /**
     * @return list<array{sheet:string,row_number:int,row:array<string,string>,message:string}>
     */
    public function rowsWithoutProduct(): array
    {
        $rows_without_product = [];

        foreach (ProductUpdateSheet::relatedSheetNames() as $sheet) {
            foreach ($this->document[$sheet]['rows'] ?? [] as $row_number => $row) {
                if (isset($this->document['Product']['rows'][$row_number]) || ! $this->isFilled($row)) {
                    continue;
                }

                $rows_without_product[] = [
                    'sheet'      => $sheet,
                    'row_number' => $row_number,
                    'row'        => $row,
                    // The list of items shows only the message, so it names the row itself.
                    'message' => "$sheet, row $row_number: the sheet Product has no product in this row",
                ];
            }
        }

        return $rows_without_product;
    }

    /**
     * A row with only a `Product Id` was prepared for later: it has no data.
     *
     * @param  array<string, string>  $row
     */
    private function isFilled(array $row): bool
    {
        foreach ($row as $column => $value) {
            if ($column !== ImportDocument::PRODUCT_ID && Str::trim($value) !== '') {
                return true;
            }
        }

        return false;
    }
}
