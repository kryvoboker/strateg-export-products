[← Product Deletes](product-delete-batch-resource.md) · [Back to README](../README.md) · [Remote API Integration →](remote-api-integration.md)

# ProductResource (Catalog → Products)

## Purpose

The resource lists local products and allows users to edit products, bind products to stores, export products, and queue API updates.

## Resource Pages

- index (ListProducts): product list.
- create (CreateProduct): create a product.
- edit (EditProduct): edit a product.

Total: 3 pages.

## How to Use

Use filters and search for name, SKU, model, EAN, external product ID, quantity, price, category, attribute, or store. Toolbar actions support binding, export, updates, and restore. The delete action queues remote deletion through the shared Product Deletes service after a shop is selected. On the edit page, save local changes and optionally select Update through API in an online store.

Product description and SEO URL fields in the catalog editor and product import-item editor are built from the selected shop's active languages, ordered by language ID. Language metadata is cached as scalar ID, name, and code values; inactive languages are excluded from these generated fields.

Choosing a shop selects its default language and fills the empty fields of that language with the imported data that has no language: description, attributes and SEO URL. Check them before saving. While no shop is chosen, the description and SEO URL cannot be edited and are kept as they are ([ADR 0028](adr/2026/12/0028-show-data-without-language-in-default-tab.md)).

A customer group can have several discounts and specials. A repeat or a price of 0 without an end date stops the save, and an empty end date means no time limit ([ADR 0049](adr/2026/12/0049-keep-several-prices-of-a-group.md)).

## API Update Settings

The API Update Settings tab provides Skip, Delete, and Update modes for each field. These modes become update_instructions for API updates. The catalog has the same choice: the row action and the bulk action "update in stores" open a form with all fields. Only the chosen fields change in the store; when none is chosen, nothing is queued ([ADR 0020](adr/2026/12/0020-point-product-updates.md)).

The page and both catalog forms also offer the active languages of the shops, all selected at first. Update and Delete change the texts only in the selected languages; the other languages in the store stay as they are. The page still saves the texts of all languages locally. A text with no selected language is not queued. The name cannot be deleted in only some languages ([ADR 0046](adr/2026/12/0046-choose-update-language-and-image.md)).

Update and Delete on a list (images, categories, attributes, specials, discounts) apply to the whole list: the list in the store becomes the list of the local product.

Only the page can limit the image list. It offers the image paths of the form, none selected at first. With images selected, Update sends only them and removes nothing in the store, and Delete removes only them in the store; the local product keeps its images. To rename an image, select none: the whole list is sent and the old path leaves the store. When the saved product no longer has a selected path, the page is saved, nothing is queued and a message names the path ([ADR 0046](adr/2026/12/0046-choose-update-language-and-image.md)). The store skips an additional image that equals the main image.

## List Columns and Indicators

- Stores linked to the product.
- Batch IDs linked to the product.
- Processed import state.
- Exported state based on external_product_id.

## See Also

- [Documentation index](README.md) — all documents.
- [Product Updates](product-update-batch-resource.md) — update batches.
- [Stores](shop-resource.md) — store integrations.
