[Back to ADR index](../../README.md) · [Documentation index](../../../README.md)

# 0026. A Boolean FALSE in "Is Active" Deactivates the Product

- **Date:** 2026-12-25
- **Status:** Accepted
- **Related work:** Beads `strateg-export-products-2hw`

## Context

The product update reads Excel cells as text, and an empty text means "no change". PHP turns the boolean `false` into an empty string, so `FALSE` in `Is Active`, typed in Excel or returned by a formula, did not deactivate the product. `TRUE` worked. Google Sheets returns the text `FALSE` and was not affected.

## Decision

In an Excel file, a boolean `FALSE` in the `Is Active` column of the `Product` sheet is read as `0`, which deactivates the product. In every other column it still means "no change".

A row whose only value is this `FALSE` is still skipped as empty.

## Alternatives Considered

- **Read `FALSE` as a value in every column:** `=IF(condition, value)` without an "else" part returns `FALSE`. In `Price` or `Quantity` it would write 0. Rejected.
- **Count a row with only `FALSE` as filled:** a column filled down below the last product, or Excel checkboxes, would give a failed item for each such row. Rejected.

## Consequences

- Files whose `FALSE` was ignored before now deactivate products.
- Google Sheets behavior does not change: there the text `FALSE` is a value in every column, and a row with only `FALSE` fails because it has no product key.

## See Also

- [Product Data Workflows](../../../product-data-workflows.md#update-products)
