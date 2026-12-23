[Back to ADR index](../../README.md) · [Documentation index](../../../README.md)

# 0021. A Restore Returns the Shop's Snapshot Unchanged

- **Date:** 2026-12-23
- **Status:** Accepted
- **Related work:** Beads `strateg-export-products-inn.4`; OpenSpec change `add-shop-product-lifecycle-api`; shop ADR 0044 in `dev.strateg.ua`

## Context

The restore job sent the current local product together with the backup as nested form fields. Form encoding drops null values and empty lists, and `dev.strateg.ua` limits a request to 2000 input variables, so the shop could not get the backup back as it was. The local product is also not the state that has to be restored.

## Decision

1. When the stored backup has `snapshot` and `snapshot_sha256`, the restore request has only `operation`, `external_product_id`, `snapshot_version`, `snapshot` and `snapshot_sha256`. The snapshot is the text the shop returned, not decoded and encoded again.
2. A backup without a snapshot is sent as before, for shops with another format.
3. The backup is marked as used only after a successful answer. A conflict fails the item with the shop's message, and the backup stays available.
4. The items do not store the snapshot again. They name it by `backup_id`.

## Alternatives Considered

- **Send both the snapshot and the local product:** the shop would have two sources for the same values. Rejected.

## Consequences

- A restore returns the old price and stock too (developer decision 2026-12-23). They stay until the next update or BAS exchange.
- The local product does not change. If it was edited after the backup, it differs from the shop after the restore.

## See Also

- [Product Data Workflows](../../../product-data-workflows.md)
- [Remote API Integration](../../../remote-api-integration.md)
