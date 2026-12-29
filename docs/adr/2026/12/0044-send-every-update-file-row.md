[Back to ADR index](../../README.md) · [Documentation index](../../../README.md)

# 0044. Every Row of an Update File Is Sent to the Shop

- **Date:** 2026-12-29
- **Status:** Accepted
- **Related work:** Beads `strateg-export-products-drg`

## Context

An update file can name one product in several rows. The preparation applied every row to the local product, but the shop received the instructions of the last row only, and no message said so. The queue looked for one update per batch, product and shop, took the instructions of the latest prepared row, and a unique index allowed one such update.

## Decision

- Each prepared row gets its own update item for each shop, with its own request, backup and result. The item stores the ID of the prepared row in `payload.prepared_item_id` and the row number in `payload.source_meta`.
- A row that already has an update for the shop is not queued again. The unique index `product_update_items_unique_update_row` guards batch, product, shop and row. Updates without a row, from the catalog and the product page, keep the limit of one per batch, product and shop.
- The export record of an update belongs to the row too.
- The error file of a sent update names the row number.
- An update sent before this change has no link to its row and counts for every row of its product. An old batch therefore never sends its lost rows by itself.

## Alternatives Considered

- **Merge the rows into one request:** a field named in one row would be sent for the list rows or the language of another row, and one invalid row would fail all. Rejected.
- **Refuse a product that is named twice:** two images or two languages of one product need two rows. Rejected.
- **Link stored updates to their rows in the migration:** a repeated bulk update of an old batch would then send old changes. Rejected.

## Consequences

- The counters of a sent batch count rows, not products.
- Undoing two rows of one product in the shop needs two restores: the first returns the state before the second row, the second the state before the first. The newest 15 backups per product and shop stay ([ADR 0022](0022-several-backups-per-product-and-shop.md)), so a file with more rows for one product cannot be undone completely.
- The values come from the local product, which already has the changes of all rows. The order matters only when one row deletes a field with `x` and a later row sets it: the requests go in the order of the file, but a later retry of the first row clears the field in the shop again.
- Changes that were lost before this decision must be sent with a new file.
- The migration must run before files with several rows of one product are sent. Until then the old index refuses the second row, and the action reports an error. A rollback of the migration fails once such updates exist.

## See Also

- [Product data workflows](../../../product-data-workflows.md#update-products) — what the operator sees.
