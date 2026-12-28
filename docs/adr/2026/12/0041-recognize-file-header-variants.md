[Back to ADR index](../../README.md) · [Documentation index](../../../README.md)

# 0041. Recognize the Usual Spellings of File Headers

- **Date:** 2026-12-28
- **Status:** Accepted. Refines point 6 of the decision in [ADR 0020](0020-point-product-updates.md)
- **Related work:** Beads `strateg-export-products-aev`, OpenSpec change `recognize-file-header-variants`

## Context

A header became a key with `Str::snake()`, which splits before every capital letter: `Shop ID` became `shop_i_d`. A column with an unknown key is ignored without a message. A delete or update row with `Product Id` and `Shop ID` therefore acted on the shop of the latest binding instead of the named one, against [ADR 0029](0029-file-row-acts-on-named-shop.md).

Delete files had their own copy of the rule, without the correction of ADR 0020. They also ignored `Ean`, `ean`, `MODEL` and `SHOP ID`, so a row with `Model` and `Ean` was found by the model alone.

## Decision

1. A header is split at spaces, hyphens, underscores, and between a small letter and a capital letter that follows it. Letter case does not matter otherwise.
2. Update and delete files use the same rule, `ProductUpdateSheet::normalizeHeaderKey()`, and read the identifiers of a row with `ProductUpdateProductResolver`. The copies in the delete job are removed.

## Alternatives Considered

- **A list of aliases such as `shop_i_d`:** each new spelling needs an entry. Rejected.
- **Lowercase without splitting:** `ProductId`, which worked before, would stop working. Rejected.
- **Correct both copies of the rule:** they had already drifted apart. Rejected.

## Consequences

- A column that was ignored because of its header now counts. Rows can fail that were accepted before, for example when `Shop ID` names a shop the product is not bound to.
- The keys of all headers that were recognized before stay the same.
- A failed delete row stores the EAN of the file under `ean` instead of `e_a_n`. Older items keep the old key; no code reads it.
- Unknown headers are still ignored without a message. Of two spellings of one header the last column counts.
- Product import files keep their own rule (`strateg-export-products-tva`).

## See Also

- [Product Data Workflows](../../../product-data-workflows.md) — update and delete files.
