[Back to ADR index](../../README.md) · [Documentation index](../../../README.md)

# 0043. Imports Read Real and Complete Numbers

- **Date:** 2026-12-29
- **Status:** Accepted
- **Related work:** Beads `strateg-export-products-tt5`, OpenSpec change `import-real-number-values`

## Context

A product import read the displayed text of an Excel cell and used only the digits before the first other character. The number 1234.5 shown as `1,234.50` became the price 1, shown as `$1,234.50` it became 0, and the text `199,50` became 199. No message was given.

Google Sheets return displayed text. In the 33 import files on DEV, all from Google Sheets, 16269 of 16500 product prices are texts with a decimal comma.

## Decision

1. A numeric cell of a number column is imported with its real value (`ProductImportWorksheetReader`). All other cells keep their displayed text, so dates and the leading zeros of an EAN stay.
2. A number in text is read completely (`ProductNumberText`). One comma before exactly three digits separates thousands, unless the number starts with zero or has more than three digits before the comma. One point is always decimal, because that is the form of a real value.
3. A value that is not exactly one number fails its row, and the message names the column and the value. An empty value gives the default.
4. A number cell that Excel stores as a date is not a number. The reader passes it on as a full date, because a display such as `Mar-26` would be read as -26.
5. `Shop Id` gets the real value of a numeric cell, but keeps its own check.

## Alternatives Considered

- **Real values of all cells:** dates become serial numbers, and an EAN loses its leading zeros. Rejected.
- **`NumberFormatter` with a locale:** the locale of a file is not known. Rejected.
- **`1,234` as an unreadable value:** quantities shown as `1,200` in a Google Sheet would all fail. Rejected.
- **0 for an unreadable value:** the product would be free in the shop. Rejected.
- **`UNFORMATTED_VALUE` for Google Sheets:** it changes booleans and codes with leading zeros in all columns. Rejected for this change.

## Consequences

- Prices keep their decimals and thousands.
- Rows that were imported with 0 or with a part of a number now fail and must be corrected in the file.
- `1.200` meant as 1200 is still read as 1.2.
- A Google Sheets value that is displayed rounded is imported rounded.
- Products imported earlier do not change. Update files have their own number rule (`strateg-export-products-flw`).

## See Also

- [Product Data Workflows](../../../product-data-workflows.md) — number rules of import files.
