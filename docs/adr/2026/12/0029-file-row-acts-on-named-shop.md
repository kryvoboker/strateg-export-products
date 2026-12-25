[Back to ADR index](../../README.md) · [Documentation index](../../../README.md)

# 0029. A File Row Acts Only on the Shop It Names

- **Date:** 2026-12-25
- **Status:** Accepted
- **Related work:** Beads `strateg-export-products-3un`, OpenSpec change `fail-file-rows-of-unbound-shop`

## Context

A row of a delete or update file can hold a `Product Id` and a `Shop Id`. The application took the shop of the latest binding of the product and ignored the `Shop Id` without a message. Each shop has its own copy of a product with its own `Product Id`, so a row with the ID of one copy and the `Shop Id` of another shop deleted or updated the product in a shop the operator did not name.

Delete and update files had two copies of the product lookup.

## Decision

- A row with `Product Id` and `Shop Id` acts only on the binding of that product to that shop. Without the binding the row fails with `Product is not bound to shop_id <id>`.
- A `Shop Id` that is not a positive whole number fails the row with `shop_id must be a positive whole number`.
- A failed row changes no local data and prepares no remote operation. The other rows are processed.
- An empty `Shop Id` or `x` keeps the earlier behavior: the shop of the latest binding.
- Both file types use `ProductUpdateProductResolver::resolveProductByUniqueValues()`, which holds the rule.

## Alternatives Considered

- **Use the latest binding and show a warning:** the delete would still run in the wrong shop. Rejected.
- **Add the rule to both copies of the lookup:** they could drift apart again. Rejected.

## Consequences

- Files with a wrong `Shop Id` next to a `Product Id` now report failed rows.
- An update row for a product that is not bound yet must leave `Shop Id` empty. Before, the shop was ignored and the local data changed.
- The rule does not limit where a prepared update is sent: the row action sends it to every bound shop, the bulk actions to the shops the operator selects.
- Next to a `Product Id`, a different `Model`, `EAN` or `External Product Id` is still not reported.
