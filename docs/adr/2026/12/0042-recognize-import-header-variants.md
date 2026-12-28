[Back to ADR index](../../README.md) · [Documentation index](../../../README.md)

# 0042. Import Files Use the Shared Header Rule

- **Date:** 2026-12-28
- **Status:** Accepted. Extends [ADR 0041](0041-recognize-file-header-variants.md) to product import files
- **Related work:** Beads `strateg-export-products-tva`, OpenSpec change `recognize-import-header-variants`

## Context

The import form and the import job had their own copies of the header rule that ADR 0041 replaced for update and delete files. They split a header before every capital letter, so `Ean` and `EAN` gave different keys.

- A required column in another spelling (`Ean`, `MODEL`, `Product ID`) was reported as missing, and the import was refused.
- An optional column was ignored without a message. Products of a file with `Shop ID` were imported without a shop binding. An SEO keyword under `SHOP LANGUAGE CODE` was stored for the default language `uk` instead of its own.

The form checks the headers of Excel files, the job those of Google Sheets, and the job reads the rows of both.

## Decision

1. The form and the job use `ProductUpdateSheet::normalizeHeaderKey()`. Their copies are removed.
2. `E A N` and `S K U`, with a space, hyphen or underscore between the letters, are not recognized. The old rule accepted them by accident.

## Alternatives Considered

- **Move the rule to a class with a neutral name:** about 50 calls in the update and delete code would change without a change in behavior. Rejected.
- **Correct both copies:** the copies of the update and delete rule had drifted apart. Rejected.
- **An alias for `E A N`:** a second rule for a spelling that nobody documented. Rejected.

## Consequences

- Import, update and delete files recognize the same spellings.
- A `Shop ID` or language column that was ignored now counts, so such an import queues shop bindings.
- A file with `E A N` or `S K U` is refused, and the message names the missing column.
- Unknown headers are still ignored without a message. Of two spellings of one header the last column counts.
- Products imported earlier do not change.

## See Also

- [Product Data Workflows](../../../product-data-workflows.md) — spellings of the column headers.
