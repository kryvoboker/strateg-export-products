[← Users](user-resource.md) · [Back to README](../README.md) · [Security →](SECURITY.md)

# Project: Strateg Export Products

## Overview
Strateg Export Products is an internal admin application for maintaining a shared product catalog and synchronizing it with multiple external shops. The application imports catalog data from Excel or Google Sheets, stores a normalized local representation in PostgreSQL, binds products to one or more shops, translates multilingual content, exports products to shop APIs, updates already exported products, deletes remote products, and restores products from saved backups.

The application is not a simple CRUD panel. The important business logic is concentrated in queue jobs and services that prepare batches, normalize row payloads, duplicate products when a product family must exist in more than one shop, synchronize shop-scoped catalog entities, maintain multilingual rows, and keep traceable statuses in batch/item tables.

## Tech Stack
- **Language:** PHP 8.5.3
- **Framework:** Laravel 13
- **Admin/UI:** Filament 5, Livewire 4, Tailwind CSS 4
- **Database:** PostgreSQL 18
- **Spreadsheet Integration:** `phpoffice/phpspreadsheet`, `revolution/laravel-google-sheets`
- **AI/Translation:** `openai-php/client`
- **Other Integrations:** Telegram bot notifications, external shop APIs including OpenCart-like flows

## What The Application Does
- Imports products from Excel files, Google Sheets, or manual admin input into local catalog tables.
- Keeps import/update/delete work traceable through batch and item tables with statuses and payload snapshots.
- Binds one logical product family to one or many shops.
- Duplicates products when one local product is already bound to another shop and a separate shop-specific copy is required.
- Synchronizes categories, attributes, manufacturer, brand, descriptions, SEO URLs, specials, discounts, and multilingual content to the target shop scope.
- Builds outbound product payloads and sends them to remote shop APIs.
- Stores external IDs per shop so later update/delete/restore operations target the right remote product.
- Saves local and external product backups and uses them for restore flows.
- Uses AI-backed translation helpers and translation caches to fill multilingual rows.

## Business Rules By Workflow

Code owners for each workflow are listed in the [Architecture module map](ARCHITECTURE.md#module-map).

### Product Import
- Sources: Excel file, Google Sheets, or manual admin input.
- Spreadsheet imports expect the sheets `Product`, `Description`, `Image`, `Product Category`, `Product Attribute`, `Seo Url`, `Special`, and `Discount`.
- Import normalizes row payloads, creates or updates local catalog entities, records row-level failures, and can auto-bind imported products to shops.

### Product-To-Shop Binding
- An unbound product is bound directly to the target shop.
- If a member of the same product family is already bound to the target shop, binding is skipped and that member is reused.
- If the product is bound to another shop, a duplicated product may be created for the new shop. `family_ulid` links the per-shop copies.
- After binding, shop-scoped categories, attributes, manufacturer, brand, descriptions, attribute texts, and SEO URLs are synchronized for all active shop languages.
- Before a product is bound, edit forms resolve readable labels in the order: requested `shop_language_id` → `NULL` language row from import → any other readable row → raw `#id` only when no readable row exists. Attribute rows with `shop_language_id = NULL` are shown through a virtual pre-bind tab instead of the empty-state message.
- The catalog product edit page and the import-item edit modal hydrate their state from the same service.

### Product Export
- Requires a valid local `product_id`, a valid target `shop_id`, and an existing binding in `spme_product_shop`.
- A successful export stores `spme_product_shop.external_product_id`, which later update, delete, and restore operations depend on.

### Product Update
- Update documents identify target records by keys such as `product_id`, `external_product_id`, `model`, and `ean`.
- The same queue rules apply to update resources, catalog bulk updates, and the edit-page API update action.
- Restores of already exported products are tracked in update batch items and use external backups tied to a concrete `(product_id, shop_id, external_product_id)` tuple.

### Product Delete
- Deletion is shop-specific and requires a bound product with a non-empty `external_product_id`.

### Product Restore And Backups
- Local snapshots restore local catalog state.
- External snapshots restore already exported remote product state.

### Translation And SEO
- AI-backed translation fills multilingual rows and caches prompts and answers in `spme_ai_translation_caches`.
- Every active shop language receives descriptions, attribute texts, and SEO URLs.

## Main Business Entities And Tables

### Products
- `spme_products`
  - base product record
  - fields include `product_import_item_id`, `family_ulid`, `marked_to_shop`, `model`, `sku`, `ean`, `quantity`, `minimum`, `image`, `price`, `is_active`, dates
- `spme_product_descriptions`
  - localized product texts by `shop_language_id`
- `spme_product_images`
  - additional images
- `spme_product_specials`
  - special prices
- `spme_product_discounts`
  - discount tiers
- `spme_product_to_attributes`
  - product attribute values by `attribute_id` and `shop_language_id`
- `spme_product_to_manufacturer_brand`
  - selected manufacturer and brand for product

### Import / Update / Delete Tracking
- `spme_product_import_batches` -> one import session
- `spme_product_import_items` -> one normalized/imported product row
- `spme_product_update_batches` -> one update/restore session
- `spme_product_update_items` -> one update/restore operation row
- `spme_product_delete_batches` -> one delete session
- `spme_product_delete_items` -> one delete operation row
- These tables persist `payload`, `status`, `error_message`, `processed_at`, counters, and options JSON for traceability.
- Batch-level operator-facing error audit is persisted in two layers:
  - concise metadata in batch `options`:
    - `last_error`
    - `error_log_path`
  - full human-readable snapshot file on the private storage disk under `storage/app/private/logs/product-batches/...`, downloaded in the admin panel
- `ProductBatchErrorAuditService` is the shared owner of these snapshots.

### Shop Binding And Remote IDs
- `spme_product_shop`
  - the central binding table between local products and shops
  - stores `product_import_batch_id`, `product_id`, `shop_id`, `external_product_id`
  - this table answers:
    - is product bound to shop?
    - what remote product id was assigned by that shop?
    - which import batch created the binding?

### Catalog Taxonomy And Shop Scope
- `spme_categories`
  - categories, optionally scoped by `shop_id`, grouped by `family_ulid`
- `spme_category_descriptions`
  - localized category texts
- `spme_category_product`
  - product to category relation
- `spme_category_shop`
  - external category ID mapping per shop
- `spme_attributes`
  - attributes, optionally scoped by `shop_id`, grouped by `family_ulid`
- `spme_attribute_descriptions`
  - localized attribute names
- `spme_attribute_shop`
  - external attribute ID mapping per shop
- `spme_manufacturers`, `spme_brands`
  - manufacturer and brand entities, also can be shop-scoped and grouped by `family_ulid`
- `spme_manufacturer_descriptions`, `spme_brand_descriptions`
  - localized names
- `spme_manufacturer_shop`, `spme_brand_shop`
  - external IDs per shop

### Shops And Languages
- `spme_shops`
  - shop metadata and API configuration
  - important fields: `type`, `base_url`, `api_url`, `options`, API endpoint path fragments, tokens
- `spme_shop_languages`
  - active/default languages per shop
  - default language is always active
  - cache-backed methods on `ShopLanguage` are used heavily in binding/translation flows

### SEO And AI
- `spme_seo_urls`
  - polymorphic SEO table by `seoable_type`, `seoable_id`, `shop_language_id`
  - used for products and catalog entities
- `spme_ai_translation_caches`
  - caches AI prompts and answers for repeated translation requests

### Backups
- `spme_product_backups`
  - polymorphic backup table with `backupable_type`, `backupable_id`, `backup_source`, `backup_kind`, `shop_id`, `external_product_id`, `payload`, `is_used`

## Key Relationships
- `spme_product_import_batches.id -> spme_product_import_items.product_import_batch_id`
- `spme_product_import_items.id -> spme_products.product_import_item_id`
- `spme_products.id -> spme_product_descriptions.product_id`
- `spme_products.id -> spme_product_images.product_id`
- `spme_products.id -> spme_product_to_attributes.product_id`
- `spme_products.id -> spme_product_to_manufacturer_brand.product_id`
- `spme_products.id -> spme_product_shop.product_id`
- `spme_products.id -> spme_category_product.product_id`
- `spme_categories.id -> spme_category_descriptions.category_id`
- `spme_categories.id -> spme_category_shop.category_id`
- `spme_attributes.id -> spme_attribute_descriptions.attribute_id`
- `spme_attributes.id -> spme_attribute_shop.attribute_id`
- `spme_manufacturers.id -> spme_manufacturer_descriptions.manufacturer_id`
- `spme_manufacturers.id -> spme_manufacturer_shop.manufacturer_id`
- `spme_brands.id -> spme_brand_descriptions.brand_id`
- `spme_brands.id -> spme_brand_shop.brand_id`
- `spme_shops.id -> spme_shop_languages.shop_id`
- `spme_shop_languages.id` is referenced by product/category/attribute/manufacturer/brand localized rows and `spme_seo_urls`

## See Also

- [Architecture](ARCHITECTURE.md) — module map, dependency rules, and investigation guide.
- [Product Data Workflows](product-data-workflows.md) — operation flows.
- [Roadmap](ROADMAP.md) — planned work.
