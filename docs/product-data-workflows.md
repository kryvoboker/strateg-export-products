[← Supports Reference](supports.md) · [Back to README](../README.md) · [Product Import →](product-import-batch-resource.md)

# Product Data Workflows

This page describes the complete product lifecycle from source document or admin form to the local catalog and, when requested, a remote shop.

## Workflow overview

```text
Excel / Google Sheets / Admin form
              |
              v
      Product import batch
              |
              v
   Normalize rows and persist items
              |
              v
       Local product catalog
              |
       bind to a shop
              |
              v
  export -> update -> delete / restore
              |
              v
       Remote shop product
```

Every long-running operation is represented by a batch and item model. Jobs update item status and the parent batch counters. Failures are kept in the item error message and in the batch error audit metadata, with a detailed snapshot stored on the private storage disk.

## Import and create products

The Product Imports form accepts three input modes:

| Source        | Form input                                                                                                     | Preparation job                | Result                                                                                                      |
|---------------|----------------------------------------------------------------------------------------------------------------|--------------------------------|-------------------------------------------------------------------------------------------------------------|
| Local Excel   | `.xlsx` or `.xls` upload                                                                                       | `ProcessProductImportBatchJob` | One normalized import item per product row                                                                  |
| Google Sheets | Spreadsheet URL containing the document ID                                                                     | `ProcessProductImportBatchJob` | Sheets are read through `revolution/laravel-google-sheets`, exported to local Excel chunks, then normalized |
| Admin form    | Product fields, multilingual descriptions, images, discounts, specials, categories, attributes, and SEO values | `ProcessProductImportBatchJob` | One manual import item with a normalized payload                                                            |

Excel imports are checked before the batch is created. The required worksheets are `Product`, `Description`, `Image`, `Product Category`, `Product Attribute`, `Seo Url`, `Special`, and `Discount`. The import job performs the same sheet and header checks for Google Sheets and records row-level failures. The accepted spellings of a column header are the same as in [update files](#update-products).

The rows of a file or Google Sheet are linked in one way for the whole document ([ADR 0051](adr/2026/12/0051-link-import-rows-by-product-id.md)):

- **By row number**, when no sheet other than `Product` has a `Product Id`. Row 5 of each sheet belongs to the product in row 5, so a product has one row in each sheet.
- **By `Product Id`**, when at least one row of another sheet has it. A product then gets all rows with its value, in any order. Fill it in all sheets: a sheet with data and without any `Product Id` stops the import before a product is created.

`Product Id` is only a key inside the file. It can be a number or a text such as `NEW-A`, and it never selects or changes a stored product. `1`, `1.0` and `001` are equal; the text `1,000` is not `1`.

For example, a product with descriptions in two languages and two discounts:

| Sheet         | Rows                                                            |
|---------------|-----------------------------------------------------------------|
| `Product`     | `Product Id` 1, `Model` A-100, `Shop Id` 3                      |
| `Description` | 1, `Стіл`, `uk` and 1, `Table`, `en`                            |
| `Discount`    | 1, quantity 5, price 90 and 1, quantity 10, price 80            |

Rows that cannot be used are reported:

- A row that belongs to no product is listed in the error file with its sheet and row number, and the import is partly failed. The products are imported. Add the missing row on the page of the product or with an update file: importing the corrected file again would create the products a second time.
- When the rows are linked by `Product Id`, a `Product` row without it, or several `Product` rows with one value, create no product.
- Two descriptions or SEO keywords in one language, two values of one attribute in one language, or two repeating prices fail their product with both row numbers. The same category in two rows is one link.
- A row with only a `Product Id` has no effect.
- A shift of rows in a file without `Product Id` cannot be found. The page of the import shows how the rows were linked.

A Google Sheet is one document, also when the application saves it in parts of 500 rows. Messages name the row of the Google Sheet.

Each category row of the admin form links the product to one category ([ADR 0047](adr/2026/12/0047-import-categories-of-the-manual-form.md)):

- The parent category is optional. `>` separates levels in both fields: the category `Android` with the parent `Electronics > Phones` is `Electronics > Phones > Android`. The product is linked to the last level only, and missing levels are created.
- An empty row has no effect.
- The form refuses a parent without a category name, a name of only spaces and `>`, and the character `|`. An import that was stored with such a row fails with a message, and no product is created.
- The import finds only categories that belong to no shop. When the product is bound, an equal category of the shop is used instead of a second one (see below).

A binding uses the categories, attributes, manufacturers and brands that the shop already has ([ADR 0048](adr/2026/12/0048-reuse-equal-shop-catalog-records.md)). This holds for every import source:

- Names are equal when they differ only in case or outer spaces. A category must also have the same parent.
- The record of the shop keeps its texts, parent, external ID, sort order and active flag. Only empty translations are filled.
- When the shop has several equal records, one with an external ID is preferred, then the oldest.
- Known limitation: equal records that a shop already had before this rule are not merged.

A product can have several discounts and specials for one customer group ([ADR 0049](adr/2026/12/0049-keep-several-prices-of-a-group.md)). The manual form, product editing and the shop use the same rules:

- Two prices repeat each other when the group, quantity (discounts), priority, start day and end day are equal. A repeat is refused, even with another price.
- An empty end date means no time limit; the shop receives `2079-01-01`. An empty start date means the moment of the import or the save.
- A price of 0 needs an end date.
- A price row of the manual form that nobody filled in has no effect.

An import stores each description, attribute value and SEO URL in the language that its row names ([ADR 0050](adr/2026/12/0050-keep-the-languages-of-an-import.md)). The languages come from the shop: the field "Магазин" of the manual form or `Shop Id` of a file.

- An empty language code means the default language of the shop.
- A code that is not an active language of the shop is an error. The form shows it at the row; a file row fails, and no product is created.
- For several languages of one attribute, repeat the same attribute name in the manual form. The form refuses two texts for the same language.
- Without a shop, the manual form accepts one language only. The texts get their language when the product is bound.
- A shop in the manual form binds the product to it, but does not send the product there. The binding translates only the languages that the import does not name; this can be paid.
- Until this rule, files ignored the code of descriptions and attributes and used the default language. Check the codes in older files before you use them again.

Number columns of an import are price, quantity, minimum, priority, sort order and user group ID ([ADR 0043](adr/2026/12/0043-import-real-number-values.md)):

- A numeric Excel cell is imported with its real value, whatever its number format. This also holds for `Shop Id`.
- A number written as text may have a decimal comma or point, thousands separators and a currency or unit: `199,50`, `1 234,50`, `$1,234.50`, `12 pcs`. A quantity is cut to a whole number.
- One comma before exactly three digits separates thousands: `1,234` is 1234. `0,500` is 0.5. One point is always decimal: `1.234` is 1.234, and `1.200` is 1.2.
- An empty cell gives the default: price 0, quantity 0, minimum 1.
- Any other value (`abc`, `10-20`, `#DIV/0!`, a date) fails its row with a message that names the column and the value.
- Google Sheets return the displayed text. A price of 199.5 that the sheet shows as `200` is imported as 200, so show all decimals in the sheet.

Import preparation creates or updates local products and related catalog rows. A product can then be bound to one or more shops. An import can also bind its products to shops automatically. The binding rules are in [Description](DESCRIPTION.md#product-to-shop-binding).

An import that was stopped by the worker timeout or by the loss of its worker ends as failed or partly failed ([ADR 0035](adr/2026/12/0035-finish-stopped-product-jobs.md)). The finished rows keep their products and their queued bindings. The other rows fail with a message that they were not imported and leave no incomplete product. Import only these rows again; split a file that is stopped each time.

## Export products to a shop

Export is initiated from an import batch, import item, or the catalog product table. `ProductExportQueueService` creates export items and dispatches `ProcessProductExportItemJob`.

Export items use `queued` while waiting in the queue and switch to `processing` only after a worker claims them. Terminal outcomes are `exported` or `failed`. A terminal queue failure is recorded on the item even when writing diagnostic logs fails.

An export item is eligible only when:

- the local product exists;
- the selected shop exists;
- a `spme_product_shop` binding exists for the product and shop; and
- the export item is not already processing or successfully exported.

`ProductPayloadBuilderService` builds a shop-scoped payload containing the product, descriptions, images, categories, attributes, manufacturer, brand, specials, discounts, and active shop languages. A successful remote response must contain an external product ID. That ID is saved to `spme_product_shop.external_product_id` and is required for later update, delete, and restore operations.

## Update products

Product Updates accepts Excel or Google Sheets documents. Its `Product` sheet identifies each row by at least one of `Product Id`, `External Product Id`, `Model`, or `EAN`. When a lookup uses `External Product Id`, `Model`, or `EAN`, `Shop Id` is required. Multiple supplied identifiers must resolve to the same product. `Product Id` is the exception: next to it the other identifiers are not compared.

Import, update and delete files recognize a column header in any letter case, with spaces, hyphens or underscores between its words: `Shop Id`, `SHOP ID`, `shop_id`. Without separators each word must start with a capital letter: `ShopId`, `ShopID`. A column with any other header, such as `Shop` or `SHOPID`, is ignored without a message. Use each column once: of two spellings of the same header the last column counts ([ADR 0041](adr/2026/12/0041-recognize-file-header-variants.md), [ADR 0042](adr/2026/12/0042-recognize-import-header-variants.md)).

`Shop Id` next to `Product Id` names the shop of the row, in update and delete files ([ADR 0029](adr/2026/12/0029-file-row-acts-on-named-shop.md)). The row fails and changes nothing when the product is not bound to that shop or the value is not a positive whole number. With an empty `Shop Id` or `x` the row takes the shop of the latest binding. An update row for a product without a binding must leave `Shop Id` empty.

A row that fails, in an update or delete file, is recorded with its own error, leaves no local changes and no backup, and does not stop the other rows ([ADR 0030](adr/2026/12/0030-isolate-failed-file-rows.md)). An `External Product Id` used for the lookup must be a positive whole number, otherwise the row fails.

The update preparation job:

1. Reads each worksheet and normalizes headers and cell values.
2. Resolves the local product and shop binding.
3. Saves a local backup before applying local field, description, image, category, attribute, manufacturer, brand, SEO, special, and discount changes.
4. Stores update instructions and the list rows it touched (`touched_rows`) in `ProductUpdateItem`.
5. Lets an operator queue updates for selected shops.

A file can name one product in several rows, for example to change two images. Each row is then an update of its own, with its own request, backup and result, and the counters of the batch count rows ([ADR 0044](adr/2026/12/0044-send-every-update-file-row.md)). The requests go in the order of the file. If one row deletes a field with `x` and a later row sets it, do not retry the first row alone: it clears the field in the shop again.

The rows of the other sheets belong to the product in the same row of `Product` ([ADR 0052](adr/2026/12/0052-check-update-file-rows.md)):

- A filled `Product Id` in another sheet must name the product of that row, otherwise the whole row fails and changes nothing. An empty one or `x` is not checked. The file is not sorted: put the rows of all sheets in the same order.
- A filled row without a product in the same row of `Product` is recorded as a failed row with its sheet and number, and the batch is partly failed. The products are prepared.
- A row that is empty or has only a `Product Id` is ignored. Any other value counts, so a column filled down below the last product, such as `Sort Order`, gives a failed row for each line.
- Correct these rows and load the file again before you send the batch: after sending, its status and error file cover only the sent updates. The item list still has the rows; turn on its column with the error text.
- Without a `Product Id` in the other sheets a shift of rows cannot be found.

A file changes only the list rows it names: other categories, attributes, images and prices in the shop stay. `x` in `Attribute Name` removes the attributes from the product in all languages.

A row changes one discount or special of a customer group ([ADR 0049](adr/2026/12/0049-keep-several-prices-of-a-group.md)):

- The group has one price: the row changes it.
- The group has several prices: the filled `Quantity` (discounts) and `Priority` name the price. When both are filled, both must fit.
- No price fits: the row adds one if all its columns are filled. For no time limit write `x` in `Date End`.
- The row fails and names the columns to fill when it fits several prices or none is named. `x` in `Quantity` or `Priority` names no price.
- `x` in all columns of the sheet removes all discounts or specials of the product. `x` in one column clears it in the named price only.

A row changes the texts of one language ([ADR 0046](adr/2026/12/0046-choose-update-language-and-image.md)). The column `Shop Language Code` or `Language Code` in the sheet `Description` names it, for example `en`; when both are filled, `Shop Language Code` counts:

- An empty code or a file without the column means the default language of the shop. Until this rule such a file changed the texts of all languages, so check older files before you use them again.
- A code that is not an active language of the shop fails the row, also when the row changes no text.
- To change two languages of a product, use two rows.
- `x` in a text column clears the text in this language only. The name cannot be deleted while the shop has another active language.
- A product without a shop, or a shop without active languages, has no language to choose: leave the code empty, and the row changes all local texts.

A row changes one image. The column `Current Image` in the sheet `Image` holds the path that the product has now:

| `Current Image` | `Image` | `Sort Order` | Result |
|---|---|---|---|
| `b.jpg` | `c.jpg` | empty or a number | `c.jpg` replaces `b.jpg` and keeps its order, or gets the number |
| `b.jpg` | `x` | any | `b.jpg` is deleted |
| `b.jpg` | empty | a number or `x` | `b.jpg` gets the number, or 0 |
| empty | `c.jpg` | empty or a number | `c.jpg` is added; if the product has it already, only its order changes |
| empty | `x` | any | the row fails |
| empty | empty | a number or `x` | the row fails |

- To change two images of a product, use two rows. For example, `a.jpg` → `c.jpg` in one row and `b.jpg` → `d.jpg` in the next.
- The path must match exactly, including the letter case. A path that the product does not have fails the row, and so does a new path that belongs to another image of the product.
- A path that the product has several times is one image for the shop: a new path replaces all its copies with one image, and `x` deletes them all.
- All rows change the local product before the first request goes out. When one row replaces `a.jpg` with `b.jpg` and the next replaces `b.jpg` with `c.jpg`, the shop gets only the last path.
- Until this rule a file changed the first image of the product. A file without `Current Image` now adds its image to the others, so check older files before you use them again.

An empty cell changes nothing. `FALSE` in `Is Active` deactivates the product, also as a boolean Excel cell or a formula result. In any other column of an Excel file a boolean `FALSE` counts as an empty cell ([ADR 0026](adr/2026/12/0026-false-cell-in-is-active.md)).

Number columns of an update file are price, quantity, minimum, priority, sort order and user group ID ([ADR 0045](adr/2026/12/0045-read-complete-update-numbers.md)):

- A number written as text is read by the same rule as in an [import](#import-and-create-products): `199,50`, `1 234,50`, `$1,234.50`, `12 pcs`. The shop gets the same value.
- Any other value (`abc`, `10-20`, `#DIV/0!`, an Excel date) fails its row with a message that names the sheet, the column and the value. Correct the row in the file and send it again.
- A number that the row does not use is not checked, for example `Sort Order` next to `x` in `Image`.
- A Google Sheets price that is displayed rounded is stored rounded, so show all decimals in the sheet.

An item without a field to set or delete fails before any request. The API update job creates an external backup before the remote update, builds a shop-scoped payload, and calls the configured update endpoint. Products without a shop binding or external ID are skipped and reported in the action summary.

The catalog edit page and both catalog update actions use the same update queue service for field-level API modes. Each field can be skipped, deleted, or updated, and the resulting instructions are stored with the update item.

When the last item of a sent update ends, the batch gets its result. If it is failed or partly failed, it has a last error and an error file with the row number of the file, the product, shop and message of every item that failed in a shop ([ADR 0038](adr/2026/12/0038-error-file-of-sent-updates-and-deletes.md)). During a retry the earlier file stays available; when everything succeeds, it is removed. Rows that failed during the preparation of a file are then only in the item list.

An update from the catalog or the product page for which nothing could be queued ends as failed, with the error `No update items were queued` ([ADR 0040](adr/2026/12/0040-finish-update-batch-without-items.md)). A catalog update that an unexpected error interrupts gets the result of the items queued before it.

An update that was stopped by the worker timeout or by the loss of its worker ends as failed ([ADR 0035](adr/2026/12/0035-finish-stopped-product-jobs.md)):

- A stopped item says that the result in the shop is unknown. It is not sent again by itself. Check the product in the shop before a retry.
- When the preparation of a file was stopped, the batch fails and no local product is changed. Split a file that is stopped each time.

## Delete products from a shop

Product Deletes accepts Excel or Google Sheets documents. The `Product` sheet resolves a target by `Product Id`, with an optional `Shop Id` that must be a shop of the product (see [Update products](#update-products)), or by a combination of `Shop Id` and one or more of `External Product Id`, `Model`, or `EAN`. Several lookup values are intersected and must resolve to one product. An ambiguous, unresolved or empty row becomes a failed delete item that keeps its source row and error message.

Delete preparation creates `ProductDeleteItem` records. The operator then queues individual or bulk deletion. The item job first requests a remote backup, then calls the remote delete endpoint. A delete is shop-specific and does not remove the local product row. Failed items can be retried from the relation manager. A failed item without a shop cannot be sent; a retry skips it and keeps its message. A retry changes only the batches in which it queued an item; every other selected batch keeps its status and error file ([ADR 0039](adr/2026/12/0039-empty-delete-retry-keeps-batch.md)).

A delete batch is in progress from the moment an item is queued. It gets its result, last error and error file in the same way as an [update](#update-products); its file lists all failed items, with the row number for a file ([ADR 0038](adr/2026/12/0038-error-file-of-sent-updates-and-deletes.md)).

A stopped delete ends as failed in the same way as a stopped [update](#update-products): the item says that the result in the shop is unknown, and a stopped preparation saves no items. Check the shop before a retry: it asks for a backup first and can fail when the product is already deleted there.

## Restore products

Restore has two scopes:

| Scope                 | Input                                             | Job/service                                                               | Effect                                                        |
|-----------------------|---------------------------------------------------|---------------------------------------------------------------------------|---------------------------------------------------------------|
| Local catalog restore | Existing import items or catalog products         | `ProductRestoreQueueService`, restore jobs, `ProductBackupRestoreService` | Replaces local product and related rows from a local snapshot |
| Remote shop restore   | Exported product binding with a valid external ID | Update/restore queue and remote restore job                               | Sends an external backup payload back to the selected shop    |

Restore is available only when a valid, unused backup exists for the relevant product and shop context. The tuple `(product_id, shop_id, external_product_id)` identifies external snapshots. Remote restores are tracked in update batch items. Each update and delete stores a new backup; the newest 15 per product and shop stay (`PRODUCT_BACKUPS_MAX_PER_SCOPE`, [ADR 0022](adr/2026/12/0022-several-backups-per-product-and-shop.md)). A restore takes the newest unused backup, so undoing several file rows of one product needs one restore per row.

A local restore gives every discount and special the start and end date it had before the change, also from older backups ([ADR 0053](adr/2026/12/0053-restore-price-dates.md)).

A remote restore returns the snapshot of the shop unchanged ([ADR 0021](adr/2026/12/0021-restore-sends-shop-snapshot.md)). The product in the shop gets everything the snapshot has, **including the old price and stock**. The local product does not change. When the shop reports a conflict, for example a model that another product uses now, the item fails with that message and the backup stays available.

The result of a remote restore batch follows from its items ([ADR 0032](adr/2026/12/0032-restore-batch-result-from-items.md)): completed when all succeeded, failed when none succeeded or there are no items, partly failed otherwise. Items that cannot be restored, for example without a backup, or cannot be queued fail during the preparation and count at once.

A restore batch that ends failed or partly failed has a last error and an error file with the product, shop and message of every failed item ([ADR 0037](adr/2026/12/0037-error-file-of-restore-batches.md)). They appear when no item is in progress any more. A batch without items says that there were no products to restore.

A restore that was stopped by the worker timeout or by the loss of its worker ends as failed ([ADR 0034](adr/2026/12/0034-finish-stopped-restores.md)):

- A stopped item says that the result in the shop is unknown. It is not sent again by itself and its backup stays available. Check the product in the shop before a new restore.
- When the preparation of a batch was stopped, every product that was not prepared gets a failed item with that message. Items that are already queued continue.

## Status and audit behavior

| Layer                      | Typical states                                                           | Stored in         |
|----------------------------|--------------------------------------------------------------------------|-------------------|
| Import/update/delete batch | `new`, `processing`, `completed`, `failed`, `partial_failed`, `canceled` | Batch table       |
| Import/update item         | `new`, `processing`, `normalized`, `successed`, `failed`, `not_queued`   | Item table        |
| Delete item                | `new`, `processing`, `deleted`, `failed`                                 | Delete item table |
| Export item                | `queued`, `processing`, `normalized`, `exported`, `partial_failed`, `failed` | Export item table |

The scheduled stale-export recovery checks aged queued or processing items against pending, delayed, and reserved database queue jobs before changing state. Its effective stale threshold is at least 300 seconds and is raised when necessary to exceed twice the configured queue `retry_after`, the worker timeout, and one scheduler interval; `PRODUCT_EXPORT_STALE_AFTER_SECONDS` can increase the configured threshold. The worker timeout defaults to 60 seconds and is constrained to remain at least 10 seconds below `retry_after`.

Items with no corresponding queue job are marked failed for operator review. An item recovered from `processing` is explicitly recorded as having an unknown remote outcome; a missing queued job is recorded separately. Recovery never re-dispatches an export. The batch status and queued, processing, exported, failed, and total counters are recalculated from persisted item records. The `products:recover-stale-exports` command is also available for an operator to inspect its recovery count.

An export that fails by itself gets the same mark when its request may have reached the shop: after a timeout, a closed connection, a 5xx status, a `warning`, a successful answer without a product ID, or a job that was stopped while it ran. It gets no mark when the shop refused it (a 4xx status, or an `error` without a 5xx status) or when nothing was sent. A batch with a marked item shows that the export requires review, with the message of one such item.

A retry of failed exports follows one rule for batches, selected items and one item ([ADR 0033](adr/2026/12/0033-guard-export-retry.md)):

- An item whose product is not bound to its shop at this moment is skipped and keeps its error.
- An item with an unknown result is skipped, unless the user confirms in the dialog that the shop was checked. Inspect the item error and the shop first: a repeated export can overwrite changes made there.
- The message shows how many items were found, queued and skipped for each reason. It is a warning when nothing was queued.

An import row that ends with an error fails on its own with its message, and the import goes on with the next row ([ADR 0036](adr/2026/12/0036-isolate-failed-import-rows.md)): the batch ends `partial_failed`, or `failed` when every row failed. A row with mismatched attribute pairs keeps its product without these attributes; after any other error nothing of the row is stored. An error of the whole source, such as a missing file or sheet, still fails the batch.

Use the batch counters and item records as the operational source of truth. Check `options.last_error`, `options.error_log_path`, and the error log when a batch is partially or fully failed. A signed-in user downloads the error log in the admin panel, from the batch page or from the error log column of the batch list; it has no public address.

## See Also

- [Product Imports](product-import-batch-resource.md) — import resource pages and actions.
- [Product Updates](product-update-batch-resource.md) — update-specific document rules.
- [Remote API Integration](remote-api-integration.md) — outbound shop requests and API status.
