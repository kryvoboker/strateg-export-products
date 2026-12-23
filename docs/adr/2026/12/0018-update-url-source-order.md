[Back to ADR index](../../README.md) · [Documentation index](../../../README.md)

# 0018. Source Order of the Product Update URL

- **Date:** 2026-12-23
- **Status:** Accepted
- **Related work:** Beads `strateg-export-products-035`, `strateg-export-products-44u`

## Context

The admin shop form saves the update URL in the column `shops.part_api_url_update_prods`. `ProcessProductUpdateItemJob` read `part_api_url_update_prods` only from `shops.options` and then used the export URL, so a value entered in the form had no effect and an update was addressed to the export endpoint. The restore job already reads its option first and then its own column.

## Decision

The update job takes the first filled value in this order:

1. `product_update_endpoint` in options (default shops only, as before);
2. `part_api_url_update_prods` in options;
3. the column `part_api_url_update_prods`;
4. the column `part_api_url_export_prods`.

## Alternatives Considered

- **Column before options:** changes the result for shops that override the URL in options, and differs from the restore job. Rejected.
- **Remove the export fallback:** shops with one endpoint for both operations would stop updating. Rejected.
- **One shared URL resolver for all item jobs:** a refactoring of four jobs, outside this fix. Not done.

## Consequences

- Shops with a filled update field and no option now send updates to that URL instead of the export URL.
- The export fallback works only when the shop's export endpoint accepts `operation=update`. The receiver copy in `docs/staging-remote/` accepts only `export`.
- The backup request that precedes every update still needs its URL in options (`strateg-export-products-44u`).

## See Also

- [Remote API Integration](../../../remote-api-integration.md) — endpoint sources of every operation.
