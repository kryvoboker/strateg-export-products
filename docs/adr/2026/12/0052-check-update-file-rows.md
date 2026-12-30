[Back to ADR index](../../README.md) · [Documentation index](../../../README.md)

# 0052. Check the rows of the other sheets of an update file

- **Date:** 2026-12-30
- **Status:** Accepted
- **Related work:** Beads `strateg-export-products-46r`; OpenSpec change `check-update-file-rows`

## Context

An update file links its sheets by row number. The `Product Id` of the other sheets was never compared. When a sheet listed the products in another order, a product got the name, image or price of another one. A row without a product in the same row of `Product` was lost. In both cases the batch was completed without a message.

An import file links its rows by `Product Id` (ADR 0051). There it is a key inside the file; in an update file it is the ID of a stored product. An update file may name a product in several rows, and each row is an update of its own (ADR 0044).

## Decision

1. The link stays the row number.
2. A filled `Product Id` in another sheet must name the product that the `Product` row resolved to, also when that row uses `Model`, `EAN` or `External Product Id`. Otherwise the whole row fails before its backup and changes nothing. One message names all contradicting sheets.
3. The values are compared as in an import: `1`, `1.0` and `001` are equal. An empty value or `x` is not checked.
4. A filled row without a product in the same row of `Product` becomes a failed item with its sheet and row. The other products are prepared, and the batch is partly failed.
5. A row that is empty or has only a `Product Id` has no data. It is neither checked nor reported.
6. The error file of the preparation names the sheet of a reported row. The upload form explains the link.

## Alternatives Considered

- **Link by `Product Id`, as in an import:** when a product repeats in `Product`, nobody can tell which of its updates gets a row of another sheet. Extra rows would need extra requests and backups.
- **Link by `Product Id` and forbid repeated products:** breaks ADR 0044.
- **Skip only the contradicting sheet and apply the rest:** leaves a half-applied row.
- **Only lines in the error file for rows without a product:** the status and counters would need their own rule, and the page would not show the rows.

## Consequences

- A file with extra filled rows, or with a contradicting `Product Id`, was completed and is now failed or partly failed. A column filled down below the last product gives one failed row for each line.
- A file in another order is not sorted. The operator corrects it and loads it again, which creates nothing twice.
- A shift of rows without a `Product Id` in the other sheets still cannot be found.
- After sending, the batch status and the error file cover only the sent updates, so a reported row is then only in the list of items.
- No migration. The queue workers must be restarted after the deployment.

## See Also

- [Product Data Workflows](../../../product-data-workflows.md#update-products) — the rules for the operator.
- [Architecture](../../../ARCHITECTURE.md) — current module boundaries.
