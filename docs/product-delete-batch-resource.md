[← Product Updates](product-update-batch-resource.md) · [Back to README](../README.md) · [Product Catalog →](product-resource.md)

# ProductDeleteResource

## Purpose

Product Deletes removes products from a selected remote shop. It does not delete the local catalog row. Each deletion is recorded as a batch item and is executed only after a remote backup request succeeds.

Deletion can be started from a Product Deletes batch, an import or update item, or the catalog product table. The shared `ProductDeleteQueueService` keeps the shop selection, duplicate prevention, retry rules, and batch status handling consistent across those entry points.

## Input modes

The create form accepts an Excel file or a Google Sheets URL with a `Product` worksheet. Row identification, the backup before deletion, and the item flow are in [Product Data Workflows](product-data-workflows.md#delete-products-from-a-shop).

The relation manager queues one item or a bulk selection and retries failed items.

## Statuses

Batch statuses are `new`, `processing`, `completed`, `failed`, `partial_failed`, and `canceled`. Item statuses are `new`, `processing`, `deleted`, and `failed`.

## See Also

- [Product Data Workflows](product-data-workflows.md) — complete product lifecycle.
- [Remote API Integration](remote-api-integration.md) — delete, backup, and restore request configuration.
- [Stores](shop-resource.md) — remote endpoint settings.