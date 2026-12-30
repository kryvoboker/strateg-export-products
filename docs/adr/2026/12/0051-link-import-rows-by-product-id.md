[Back to ADR index](../../README.md) · [Documentation index](../../../README.md)

# 0051. Link the rows of an import file by Product Id

- **Date:** 2026-12-30
- **Status:** Accepted
- **Related work:** Beads `strateg-export-products-6ha`; OpenSpec change `link-import-file-rows`

## Context

An import file has a sheet `Product` and seven sheets with the lists of a product. The import gave each product the rows with its own row number and ignored `Product Id`. A product could have only one description, image or discount row. More rows went to the next products, and rows below the last product were lost without a message.

A Google Sheet is saved in parts of 500 rows, and each part was imported as its own file with its own row numbers.

All known files have no `Product Id` and depend on the row number.

## Decision

1. The whole document is linked in one way. When a data row of a sheet other than `Product` has a `Product Id`, all rows are linked by it. Otherwise they are linked by row number, as before.
2. `Product Id` is a key inside the document. It never selects or changes a stored product.
3. Values are compared as numbers without leading zeros and zero decimals, or as exact text. The reader takes the real value of a number cell, not the displayed one. A text such as `1,000` stays text, because the zeros can be thousands.
4. In a document linked by `Product Id` a product gets all its rows of each sheet. Two rows that contradict each other fail the product with both row numbers: one language twice, one attribute twice in a language, or equal prices (ADR 0049).
5. A data row that belongs to no product is listed in the error file with its sheet and row, and the import is partly failed. This holds for both ways, and for a stopped import.
6. A `Product` row without a `Product Id`, or with one that repeats, creates no product when the document is linked by it.
7. A whole sheet with data and without any `Product Id` stops such an import before a product is created.
8. All parts of a Google Sheet are one document with the row numbers of the sheet. When a saved part is missing, the sheet is read again.
9. The page of an import shows how its rows were linked. The form explains both ways.

## Alternatives Considered

- **Choose the link for each row or sheet:** a file with a few forgotten values would mix products again.
- **Only `Product Id`:** every known file would stop working.
- **A switch in the form:** it can contradict the file.
- **Link by `Model`:** it repeats in the files, and the other sheets do not have it.
- **Continue without a forgotten sheet:** each import creates new products, so the second try would double them.

## Consequences

- A file that has a `Product Id` in the other sheets and depended on the row number is now linked by `Product Id`.
- A file with extra rows was completed without a message and is now partly failed.
- A shift of rows inside a file without `Product Id` still cannot be found.
- The products next to a reported row are imported. Importing the corrected file creates them again, so the missing row is added on the page of the product or with an update file.
- Reading and linking moved out of `ProcessProductImportBatchJob` into `ImportDocument`, `ImportDocumentReader`, `ImportRowLinker` and `ImportRowMapper`.

## See Also

- [Product Data Workflows](../../../product-data-workflows.md) — the rules for the operator.
- [Architecture](../../../ARCHITECTURE.md) — current module boundaries.
