[← Product Data Workflows](product-data-workflows.md) · [Back to README](../README.md) · [Product Updates →](product-update-batch-resource.md)

# ProductImportBatchResource

## Purpose

The ProductImports resource manages product imports from Excel, Google Sheets, or manual administration-panel input. It shows batch processing state and supports binding and exporting products to stores.

## Resource Pages

- index (ListProductImportBatches): import batch list.
- create (CreateProductImportBatch): create an import batch.
- view (ViewProductImportBatch): batch details and import items (ProductImportItemsRelationManager).

Total: 3 pages.

## Input modes

The create form accepts an Excel file, a Google Sheets URL, or a manual admin form. Excel files must be `.xlsx` or `.xls` and contain the required worksheets and headers described in [Product Data Workflows](product-data-workflows.md). Google Sheets must expose the same worksheet structure to the configured Google service account.

## How to Use

1. Open Product Imports → Upload New Products.
2. Select an Excel file, a Google Sheets URL, or Administration panel input. For texts in several languages, choose the shop in the administration panel input.
3. The batch is processed by ProcessProductImportBatchJob.
4. Check on the view page how the rows of a file were linked: by `Product Id` or by row number ([rules](product-data-workflows.md#import-and-create-products)).
5. Review statuses, payloads, product edits, store bindings, exports, and retries on the list or view page.

## Statuses

Source values: EXCEL, Google Sheets, and Administration panel.

Batch statuses: New, Processing, Exporting to API, Completed, Failed, Partially failed, and Cancelled.

Import item statuses: New, Processing, Normalized, Succeeded, and Failed.

Export statuses: Not queued, Queued, Exporting, Exported, Export failed, and Partially failed. Queued indicates a job waiting for a worker; Exporting indicates a worker has claimed it. Stale items are described in [Product Data Workflows](product-data-workflows.md#status-and-audit-behavior).

## Main Actions

- View result.
- Download the error log, from the list or the view page. The action is shown only when the file exists.
- Delete the error log (list only, and only the user who created the batch).
- Bulk-link products to stores.
- Bulk-export products to stores.
- Retry failed exports. The dialog has a checkbox, off by default, that includes exports with an unknown result in the shop.
- For an item: view payload, edit the product, export to stores, or retry failed exports with the same dialog.

Export conditions are in [Product Data Workflows](product-data-workflows.md#export-products-to-a-shop), the retry rule in [Status and audit behavior](product-data-workflows.md#status-and-audit-behavior).

## Common Validation Messages

- Excel file is missing.
- Google Sheets URL is invalid.
- A required sheet or column is missing.
- The Product sheet has no data.
- A category row of the manual form has a parent without a name, a name without text, or the character `|`.
- Two discounts or two specials of the manual form repeat each other, or a price of 0 has no end date.
- A language code is not an active language of the shop, two texts have the same language, or the manual form has several languages and no shop.
- A row of a file belongs to no product. The error file names its sheet and row.
- A sheet has no `Product Id`, but other sheets have it.
- Two rows of a file give one product the same language, attribute or price.
- The user is not authenticated.
- The product is not linked to a store.

## See Also

- [Documentation index](README.md) — all documents.
- [Product Catalog](product-resource.md) — local product operations.
- [Stores](shop-resource.md) — store integrations.
