[Back to ADR index](../../README.md) · [Documentation index](../../../README.md)

# 0022. A Product Keeps Several Backups per Shop

- **Date:** 2026-12-24
- **Status:** Accepted
- **Related work:** Beads `strateg-export-products-inn.7`; OpenSpec change `add-shop-product-lifecycle-api`

## Context

Each update and delete stores a backup of the product in the shop. `ProductBackups` keeps the newest `app.product_backups_max_per_scope` of them (15 by default) and removes the older ones. The unique index `product_backups_unique_scope` allowed only one per product, source, kind and shop. The second update or delete of a product therefore failed on the insert, before the request to the shop. The live check on dev showed it.

## Decision

Remove the unique index with a migration. The limit in `ProductBackups` alone decides how many backups stay.

## Alternatives Considered

- **Keep one row and overwrite it:** a failed update would replace the last good backup, and the limit would have no meaning. Rejected.

## Consequences

- A product can be updated and deleted any number of times, and each operation has its own backup.
- The migration must run on production before the update and delete of products are used there.
- The rollback fails when a product already has several backups. The extra rows must be chosen and removed by hand first.

## See Also

- [Product Data Workflows](../../../product-data-workflows.md)
- [ADR 0021](0021-restore-sends-shop-snapshot.md)
