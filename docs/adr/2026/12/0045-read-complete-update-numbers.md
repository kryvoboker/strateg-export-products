[Back to ADR index](../../README.md) · [Documentation index](../../../README.md)

# 0045. Update Files Read Complete Numbers

- **Date:** 2026-12-29
- **Status:** Accepted
- **Related work:** Beads `strateg-export-products-flw`, OpenSpec change `read-complete-update-numbers`

## Context

A number in an update file that PHP does not accept as numeric became 0 without a message. The price `199,50` set the product to 0, locally and in the shop. The same happened to `1 234,50`, `12 pcs`, `abc` and `#DIV/0!`, and to quantities, specials, discounts and sort orders. An Excel cell that holds a date gave its serial number as the price.

Imports read such numbers completely since [ADR 0043](0043-import-real-number-values.md).

## Decision

1. Update files use the number rule of the import (`ProductNumberText`), through `ProductUpdateSheet::number()`. It applies to price, quantity, minimum, priority, user group ID and sort order on every sheet.
2. A value that is not exactly one number fails its row. The message names the sheet, the column and the value, because `Price` is on three sheets. The other rows are applied ([ADR 0030](0030-isolate-failed-file-rows.md)).
3. A date cell in a number column is passed on as a full date and therefore fails its row, as in the import. Date columns keep their serial number.
4. An empty cell still changes nothing and `x` still resets the field. A number that the row does not use is not checked.

## Alternatives Considered

- **0 or no change for an unreadable value:** the product would be free in the shop, or the mistake would stay unnoticed. Rejected.
- **`ProductImportSheet::number()`:** it gives a default for an empty value and does not name the sheet. Rejected.
- **Converting the numbers when the instructions are built:** the stored instruction would no longer show what the file had. Rejected.

## Consequences

- Prices keep their decimals and thousands, locally and in the shop.
- Rows that were applied with 0 now fail and must be corrected in the file. One bad number also stops the other fields of its row.
- `1.200` meant as 1200 is read as 1.2, as in the import.
- A Google Sheets value that is displayed rounded is stored rounded.
- Prices that an earlier update set to 0 do not change.
- Ranges are not checked: a negative price is still accepted.

## See Also

- [Product Data Workflows](../../../product-data-workflows.md) — number rules of update files.
