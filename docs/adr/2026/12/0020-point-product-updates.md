[Back to ADR index](../../README.md) · [Documentation index](../../../README.md)

# 0020. Point Product Updates With a Field Choice and a List Scope

- **Date:** 2026-12-23
- **Status:** Accepted
- **Related work:** Beads `strateg-export-products-inn.3`; OpenSpec change `add-shop-product-lifecycle-api`; shop ADR 0043 in `dev.strateg.ua`

## Context

An update must change only what the operator chose (developer decision 2026-12-23). Three things prevented it:

- both catalog update actions sent no field choice, so the shop could only refuse the request or overwrite the whole product;
- a file names single rows of a list, such as one category, while the payload always has the whole local list. The shop could not tell a row that was removed from a row that only the shop has;
- `Str::snake('SKU')` gives `s_k_u`, so the file columns `SKU` and `EAN` were not recognized.

## Decision

1. The Skip, Delete and Update modes are one form schema, `ApiUpdateModeSchema`, used by the edit page and by both catalog actions. `ProductUpdateInstructionsBuilder` turns the modes into instructions with the values of each product. When no field is chosen, the action keeps its form open and queues nothing.
2. An update item without a `set` or `delete` directive fails before the backup request.
3. For every changed list (images, categories, attributes, specials, discounts) the request has `update_scopes`. The edit page and the catalog send `replace`. A file sends `rows`: the payload list has only the rows the file touched, and `removed` names the rows that are gone.
4. The preparation job stores the local keys of the touched rows in `touched_rows`. `ProductUpdateScopeService` turns them into shop IDs when the request is built; the ID mapping outlives the deleted product row.
5. Deleting attributes through a file removes them from the product in all languages. Before, only the default language was removed locally, while the shop keeps one attribute for all languages.
6. A file header in capitals is read as one word. `shop_id` and `external_product_id` identify a row and are never sent as fields to change.

## Alternatives Considered

- **Send the whole local list for a file too:** would delete rows that only the shop has. Rejected.
- **Update every field from the catalog by default:** would overwrite prices and stock edited in the shop. Rejected by the developer.

## Consequences

- File update items that were prepared before this change have no `touched_rows`. If they change a list, they fail with a request to create the update again; other fields still work.
- A shop that receives updates must understand `update_scopes`. `dev.strateg.ua` rejects a list without it.
- The bulk action reads the relations of every selected product, because the values belong to the product.

## See Also

- [Product Resource](../../../product-resource.md) — the field modes.
- [Product Data Workflows](../../../product-data-workflows.md) — file updates.
- [Remote API Integration](../../../remote-api-integration.md) — endpoints.
