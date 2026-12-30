[← Getting Started](getting-started.md) · [Back to README](../README.md) · [Configuration →](configuration.md)

# Architecture: Modular Monolith

## Overview
Strateg Export Products should be maintained as a modular monolith on Laravel 13. The application is deployed as one codebase and one database, but its business behavior is already split into strong modules: imports, bindings, exports, updates, deletes, restores, translations, SEO synchronization, and external shop integrations.

This is the right fit for the current system because the domain is rich and stateful, but operational simplicity still matters more than independent deployment. The hard part here is not service boundaries across infrastructure. The hard part is keeping product families, shop scope, multilingual content, backups, and remote IDs consistent across many queued workflows.

## Processing Flow
```text
Filament actions
      ↓
Queue preparation services
      ↓
Queued batch and item jobs
      ↓
Local PostgreSQL + external store API
```

What each operation does is in [Product Data Workflows](product-data-workflows.md).

Paths in this document are relative to `app-code/app/app/` unless they start with `app-code/` or `docs/`.

## Decision Rationale
- **Key factor:** The same logical product can exist as multiple local rows per shop, while still sharing family identity, localized content rules, and export/update/delete/restore workflows.

## Folder Structure
```text
app-code/app/app/
├── Filament/
│   ├── Resources/                         # Admin UI: forms, tables, pages, relation managers, actions
│   └── Navigation/
├── Jobs/                                  # Batch preparation and queued workflow execution
│   ├── Traits/
│   ├── ProcessProductImportBatchJob.php
│   ├── ProcessProductShopBindingJob.php
│   ├── ProcessProductExportItemJob.php
│   ├── ProcessProductUpdateBatchJob.php
│   ├── ProcessProductDeleteBatchJob.php
│   ├── ProcessProductRestoreBatchJob.php
│   └── ...
├── Models/                                # Eloquent models grouped by domain
│   ├── Products/
│   ├── Categories/
│   ├── Attributes/
│   ├── Manufacturers/
│   ├── Brands/
│   ├── Shops/
│   ├── Seo/
│   └── Users/
├── Services/
│   ├── Api/                               # Remote API integrations
│   └── Products/                          # Application-facing product services
├── Supports/
│   ├── Services/
│   │   ├── Products/                      # Core business logic and restore/binding helpers
│   │   ├── SeoSlug/                       # Language-specific slug generation
│   │   ├── Translations/                  # Entity-specific translation services
│   │   └── Ai/                            # AI prompt/caching/translation orchestration
│   └── helpers.php
├── Enums/
├── Exceptions/
├── Http/
└── Providers/
```

## Module Map

### Supports Layer
- Main code:
  - `app-code/app/app/Supports/helpers.php`
  - `app-code/app/app/Supports/Services/Ai/*`
  - `app-code/app/app/Supports/Services/Products/*`
  - `app-code/app/app/Supports/Services/SeoSlug/*`
  - `app-code/app/app/Supports/Services/Translations/*`
- Responsibility:
  - provide small, framework-wide value and normalization helpers
  - isolate product binding, deletion queues, and backup restoration rules
  - generate language-specific SEO keywords
  - coordinate translation prompts, caching, rate limiting, and multilingual payload expansion
- Boundary:
  - application jobs and Filament resources may call public Support service methods
  - private and protected methods remain implementation details of their owning service
  - helpers must stay dependency-light and must not contain workflow orchestration

The complete function and method inventory is maintained in [Supports Reference](supports.md); helper functions are in [Helper Functions](helpers.md).

#### Support Service Groups

| Group                | Primary responsibility                                                                      |
|----------------------|---------------------------------------------------------------------------------------------|
| AI translation       | Prompt normalization, translation calls, caching, and rate limiting                         |
| Product binding      | Family locking, shop-scoped duplication, relation synchronization, and language propagation |
| Product backup       | Snapshot validation, local restore, and relation replacement                                |
| Product deletion     | Queue preparation, retry handling, and batch status synchronization                         |
| SEO slugs            | Transliteration and language-specific keyword normalization                                 |
| Translation adapters | Entity scope resolution for product, category, attribute, brand, and manufacturer text      |

### Presentation Module
- Main code:
  - `app-code/app/app/Filament/Resources/*`
  - `Services/Products/ProductEditStateBuilderService` (shared edit-state hydration for the catalog edit page and the import-item edit modal)
  - `Services/Products/ProductResourceOptionsService` (cached shop-scoped select options)
- Responsibility:
  - render admin resources
  - collect action input
  - dispatch jobs or call thin application services
- Rule:
  - no heavy business logic in tables, forms, actions, or pages

### Import Module
- Main code:
  - `ProcessProductImportBatchJob`
  - `Services/Products/Import/ProductImportSheet` (the required sheets and columns, their check and the check for data rows, shared by the create form and the job; also the number columns and the reading of their values)
  - `Services/Products/Import/ProductImportWorksheetReader` (the rows of a sheet as Excel displays them, but the number columns and `Product Id` with their real values)
  - `Services/Products/Import/ImportDocumentReader` and `ImportDocument` (a file, or all saved parts of a Google Sheet, as one document with the row numbers of the original)
  - `Services/Products/Import/ImportRowLinker` (which rows belong to which product: by `Product Id` or by row number; the rows without a product, [ADR 0051](adr/2026/12/0051-link-import-rows-by-product-id.md))
  - `Services/Products/Import/ImportRowMapper` (the payload of an import item from the rows of a product)
  - `Services/Products/Import/ManualCategoryRows` (turns the category rows of the manual form into the rows of a file import, and refuses unusable ones; the form uses the same check of a name)
  - `Services/Products/Import/ImportLanguages` (the shop language of each text row and the wrong or repeated codes, for the form and the job)
  - `Services/Products/PriceRules` (defaults, empty end date and repeat of discounts and specials, for the form, the import, product editing and update files)
  - `Services/Products/ProductNumberText` (reads a number from text: decimal comma, thousands separators, currency)
  - `ProductImportBatch`
  - `ProductImportItem`
- Responsibility:
  - load documents
  - validate required sheets and headers
  - normalize row payloads
  - create local catalog state
  - record batch/item statuses

### Binding Module
- Main code:
  - `ProcessProductShopBindingJob`
  - `ProductShopBindingService`
  - `ShopCatalogEntityMatcher`
  - `ProductShopBindingQueueService`
  - `ProductShop`
- Responsibility:
  - bind local product families to shops
  - duplicate products when required by shop isolation
  - synchronize shop-scoped catalog entities
  - synchronize multilingual rows and SEO URLs
- This is the most sensitive module in the whole application.

### Export Module
- Main code:
  - `ProcessProductExportItemJob`
  - `ProductExportQueueService` (export and retry queue preparation for batch and item actions)
  - `ProductPayloadBuilderService`
  - `InteractsWithShopApi`
- Responsibility:
  - resolve shop-specific payload
  - call remote API
  - persist returned `external_product_id`

### Remote API Boundary
- Main code:
  - `app-code/app/app/Jobs/Traits/InteractsWithShopApi.php`
  - `app-code/app/app/Jobs/ProcessProductExportItemJob.php`
  - `app-code/app/app/Jobs/ProcessProductUpdateItemJob.php`
  - `app-code/app/app/Jobs/ProcessProductDeleteItemJob.php`
  - `app-code/app/app/Jobs/ProcessCatalogProductRestoreItemJob.php`
- Responsibility:
  - resolve configurable remote endpoints and API base URLs
  - authenticate OpenCart-like shops, reuse session tokens, and coordinate reactive refresh with a per-shop cache lock
  - send form-encoded export, update, backup, delete, and restore requests
  - persist remote IDs and external backup snapshots
  - treat non-empty remote `error` and `warning` messages as failures, including on successful HTTP statuses
- Boundary:
  - this application has no inbound `routes/api.php`
  - `docs/openapi.yaml` documents the outbound remote-shop integration as a configurable contract template
  - the remote shop contract remains external and must be verified per integration
  - endpoint configuration alone does not define every request or response field

### Update / Delete / Restore Modules
- Main code:
  - `ProcessProductUpdateBatchJob` (runs the document update; its parts are in `Services/Products/Update/`, see below)
  - `ProductUpdateQueueService`
  - `ProductUpdateScopeService`, `ProductUpdateLanguageScopeService` (in `Services/Products/Payload/`: limit the lists and the languages of an update request)
  - `UpdateLanguageChoice` (next to `ApiUpdateModeSchema`: the languages that the edit page and the catalog actions send)
  - `UpdateImageChoice` (next to `ApiUpdateModeSchema`: the images that the edit page sends)
  - `ProcessProductDeleteBatchJob`
  - `ProductDeleteQueueService`
  - `ProcessProductRestoreBatchJob`
  - `ProcessCatalogProductRestoreBatchJob`
  - `ProductUpdateBatchStatusService`, `ProductDeleteBatchStatusService` (the only places that set the result of a batch after its items were sent to a shop)
  - `ProductRestoreBatchStatusService` (the only place that sets the result of a remote restore batch)
  - `ProductBackupRestoreService`
- Responsibility:
  - build operation items from documents or selections
  - validate shop binding and remote IDs
  - restore local or external state from backups

Parts of a document update (`Services/Products/Update/`):

| Class | Responsibility |
|---|---|
| `ProductUpdateDocumentReader` | Read the Excel file or Google sheet into sheets, headers and rows |
| `ProductUpdateSheet` | Known sheets and headers, header keys, the instruction in a cell (`set`, `delete`, `no_change`), value types, numbers (an unreadable one fails the row); import and delete files use its header keys too |
| `ProductUpdateProductResolver` | Find the product and shop of a row by its unique values; delete files use it too |
| `ProductUpdateRowCheck` | Fail a row whose other sheets name another product, and find filled rows without a product |
| `ProductUpdateBackupSnapshot` | Save the local product before the change; restore reads this snapshot |
| `ProductUpdateLocalApplier` | Apply the instructions of a row to the local product and return the touched rows |
| `ProductUpdateDescriptionApplier` | Change the texts of the language that the row names |
| `ProductUpdateImageApplier` | Change the image that the row names, or add a new one |
| `ProductUpdatePriceApplier` | Change the discount or special that the row names, or add a new one |
| `ProductUpdateCatalogEntityResolver` | Find or create the named categories, attributes, manufacturers and brands; it keeps found manufacturers and brands, so never register it as a singleton |

### Translation And SEO Module
- Main code:
  - `ProcessProductTranslationJob`
  - `AiTranslationService`
  - `ProductImportPayloadTranslationService`
  - `ProductShopBindingService`
  - `ShopCatalogEntityMatcher`
  - `ShopLanguage`
  - `SeoUrl`
- Responsibility:
  - generate or fill multilingual texts
  - keep translated rows aligned with active shop languages
  - maintain per-language SEO URLs

## Dependency Rules
- ✅ Filament resources may dispatch jobs or call dedicated services.
- ✅ Jobs may orchestrate workflows, update status tables, and call services.
- ✅ Services may coordinate models, helpers, translation services, and integration adapters.
- ✅ Models may expose relationship helpers, query helpers, and small domain-specific static lookups.
- ✅ Cross-cutting helpers that are genuinely shared may live in `app/Supports/helpers.php`.
- ✅ Shared Filament read-model assembly should live in a dedicated service when multiple resources hydrate the same workflow state.
- ❌ Filament resource classes must not parse spreadsheets, build remote payloads, or implement binding rules inline.
- ❌ Controllers, pages, or actions must not directly mutate `spme_*_shop` mapping tables unless that logic belongs to a dedicated service.
- ❌ Export/update/delete code must not guess remote identifiers from fuzzy local fields when `spme_product_shop.external_product_id` is missing.
- ❌ Translation logic must not assume one default language row is enough for a multilingual shop.
- ❌ One module must not bypass another module's authoritative service when invariants are involved.

## Layer/Module Communication
- UI actions -> dispatch queue jobs for long-running operations.
- Batch jobs -> create item records and synchronize batch counters/statuses.
- Item jobs -> perform one concrete remote or local operation and persist the result.
- Binding service -> owns duplication, family locking, shop-scoped entity sync, and translation fan-out.
- Queue-preparation service -> owns bulk action summaries, skip rules, and dispatch preparation before jobs are pushed.
- Update/delete queue-preparation services -> own batch/item retry rules so Filament resources do not duplicate operation guards.
- `ProductUpdateQueueService` should be the single update queue owner across:
  - update resources
  - catalog table actions
  - edit-page API update actions
- `ProductRestoreQueueService` should be the UI-level restore owner across:
  - catalog table restore actions
  - import-item bulk restore actions
  - while execution details remain in restore jobs
- Edit state builder -> owns shared product edit hydration arrays used by more than one Filament surface.
- Payload builder -> is the only place that should assemble export/update product payloads from local models.
- Remote API jobs -> own HTTP authentication, endpoint resolution, response validation, and remote failure state; Filament resources must not call shop APIs directly.
- Backup restore service -> validates backup payloads before restore and delegates actual apply logic to dedicated restore helpers.

## Data And Table Rules
- `spme_product_shop` is the authoritative local-to-shop binding table.
- `family_ulid` is the authoritative identity for one logical product family across duplicated local product rows.
- `shop_id` on category/attribute/manufacturer/brand tables defines shop-scoped catalog entities.
- A binding gives a catalog entity to a shop only when the shop has no own record, no copy of the same family and no record with an equal name; `ShopCatalogEntityMatcher` finds the equal name ([ADR 0048](adr/2026/12/0048-reuse-equal-shop-catalog-records.md)).
- The binding transaction starts with a `FOR NO KEY UPDATE` lock on the shop row, so the catalog part of bindings to one shop runs one at a time. Keep AI and HTTP calls out of this transaction. `shop_id` of a catalog entity is set only while it is empty. The transaction can run up to 3 times, so its closure must read what it changes.
- `*_shop` mapping tables hold external IDs for remote catalogs and must be kept in sync during export/update flows.
- Tables use the `spme_` prefix.
- `spme_product_shop.external_product_id` holds the remote product ID; update, delete, and restore require it.
- `spme_shop_languages` defines the active language set that drives translation and SEO fan-out: normalize the default language, then write descriptions, attribute texts and SEO URLs for every active language.
- After a binding changes shop-scoped categories, attributes, manufacturers or brands, invalidate the `ProductResourceOptionsService` caches for that shop after the transaction commits.
- `spme_*_batches` and `spme_*_items` tables are not audit noise. They are operational state and must stay accurate.
- `spme_product_backups` is the source of truth for restore operations.
- `options.last_error` + `options.error_log_path` on batch tables are the operator-facing error audit contract for import/update/delete preparation flows, for updates and deletes sent to a shop ([ADR 0038](adr/2026/12/0038-error-file-of-sent-updates-and-deletes.md)) and for remote restore batches ([ADR 0037](adr/2026/12/0037-error-file-of-restore-batches.md)). A batch marked `FAILED` must also have `failed_items` set.
- Detailed batch error text lives in a private storage snapshot (`storage/app/private/logs/product-batches/...`) written by `ProductBatchErrorAuditService` and downloaded through `DownloadBatchErrorLogAction` ([ADR 0014](adr/2026/12/0014-private-batch-error-files.md)), not reconstructed ad hoc in Filament resources.

## Investigation Guide

### If import is broken
Start with:
- `ProcessProductImportBatchJob`
- `spme_product_import_batches`
- `spme_product_import_items`

Questions:
- Were required sheets present?
- Were headers normalized correctly?
- Was local product created or relinked to an import item?
- Did import options record `error_log_path` or partial failures?

### If binding is broken
Start with:
- `ProductShopBindingService`
- `ProcessProductShopBindingJob`
- `ProductShop`
- `spme_product_shop`

Questions:
- Is the product already bound to the target shop?
- Does another product in the same `family_ulid` already exist in that shop?
- Did the flow bind directly or duplicate the product?
- Were shop-scoped categories/attributes/manufacturer/brand created or reused?
- Did all active shop languages receive synchronized rows?
- Were `ProductResourceOptionsService` caches invalidated after commit for the target shop?
- If the product is still unbound, does the UI resolve labels from `requested language -> NULL language row -> any readable row` before falling back to raw `#id`?
- If the product is still unbound, does the `Attributes` tab derive context from existing `spme_product_to_attributes.shop_language_id` rows, including `NULL`, instead of hiding attributes behind the no-languages placeholder?

### If export/update/delete is broken
Start with:
- `ProcessProductExportItemJob`
- `ProductPayloadBuilderService`
- `ProductDeleteQueueService`
- `ProcessProductUpdateBatchJob`
- `ProductUpdateBatchStatusService`, `ProductDeleteBatchStatusService` (status, counters and error file of a sent batch)
- `spme_product_shop`

Questions:
- Is product bound to the selected shop?
- Does binding have `external_product_id`?
- Is payload filtered to entities inside the selected shop scope?
- Did the remote response update external IDs correctly?

### If restore is broken
Start with:
- `ProductBackupRestoreService`
- `ProductBackupPayloadRestoreService`
- `ProcessProductRestoreBatchJob`
- `ProcessCatalogProductRestoreBatchJob`
- `ProductRestoreBatchStatusService` (status and counters of a remote restore batch)
- `spme_product_backups`

Questions:
- Is there an unused valid backup?
- Is it a local snapshot or external snapshot?
- Is restore targeting local product state or remote shop state?

### If batch and item actions behave differently
Every surface that enqueues the same workflow must delegate to the same queue service. Compare:

| Workflow | Queue service | Surfaces that must match | Job |
|---|---|---|---|
| Bind | `ProductShopBindingQueueService` | `ProductImportBatchesTable`, `ProductImportItemsRelationManager` | `ProcessProductShopBindingJob` |
| Export / retry | `ProductExportQueueService` | `ProductImportBatchesTable`, `ProductImportItemsRelationManager` | `ProcessProductExportItemJob` |
| Update | `ProductUpdateQueueService` | `ProductUpdateBatchesTable`, `ProductUpdateItemsRelationManager`, `ProductsTable`, `EditProduct` | `ProcessProductUpdateItemJob` |
| Delete / retry | `ProductDeleteQueueService` | `ProductDeletesTable`, `ProductDeleteItemsRelationManager` | `ProcessProductDeleteItemJob` |
| Restore | `ProductRestoreQueueService` | `ProductsTable`, `ProductImportItemsRelationManager` | `ProcessCatalogProductRestoreBatchJob`, `ProcessProductRestoreBatchJob` |

### If the edit form shows stale options or raw `#id` labels
Start with `ProductResourceOptionsService`, `ProductEditStateBuilderService`, `ProductForm`, `ProductImportItemsRelationManager`, and `EditProduct`. Stale options right after binding usually mean the shop cache was not invalidated after commit; raw `#id` before binding usually means the label fallback skipped an existing `NULL`-language or cross-language description row.

### If translations or SEO are broken
Start with:
- `ShopLanguage`
- `ProductShopBindingService`
- `AiTranslationService`
- `spme_seo_urls`
- `spme_*_descriptions`
- `spme_product_to_attributes`

Questions:
- Did the target shop languages load correctly from cache?
- Is default-language normalization present?
- Is multilingual fan-out present for every active language?
- Are stale copied non-default texts preventing re-translation?

## Key Principles
1. Keep shop scope explicit. Never infer the target shop from product text, model similarity, or indirect relations when `shop_id` or `spme_product_shop` already defines it.
2. Keep remote operations traceable. Every export/update/delete/restore flow must leave observable state in batch/item tables and logs.
3. Preserve recoverability. Backup creation, restore validation, and skip-with-status behavior are more important than optimistic mutation.
4. Keep repeated read lookups in one place. When several Filament resources need the same `shop_id` / `shop_name` / `external_product_id` / bound-shop / active-shop logic, put the query into `ProductShop` or `Shop` helpers instead of repeating joins and plucks.

## Known Traps
- ❌ Copying non-default translated text into duplicated product rows and assuming translation pipeline will still fix it later.
- ❌ Hydrating cached `ShopLanguage` rows in a way that drops primary keys and breaks translation loops.
- ❌ Rendering pre-bind manufacturer / brand / category / attribute labels directly from a single requested language row; the label order is in [Description](DESCRIPTION.md#product-to-shop-binding).

## Patch Awareness
Always review `docs/patches/` (local-only, not in git) before changing binding, translation, SEO, or shop-language behavior. Those notes document high-severity regressions that already happened in this codebase and show where hidden invariants live.

## See Also
- [Getting Started](getting-started.md) — start the local environment.
- [Configuration](configuration.md) — queue and store settings.
- [Helper Functions](helpers.md) — shared application functions.
- [Supports Reference](supports.md) — every public Support service method.
- [Remote API Integration](remote-api-integration.md) — implemented outbound shop operations and API availability status.
