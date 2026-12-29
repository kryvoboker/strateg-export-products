[Back to ADR index](../../README.md) · [Documentation index](../../../README.md)

# 0048. Reuse equal catalog records when a product is bound to a shop

- **Date:** 2026-12-29
- **Status:** Accepted
- **Related work:** Beads `strateg-export-products-tfi`; OpenSpec change `reuse-shop-catalog-entities`

## Context

An import finds only categories, attributes, manufacturers and brands that belong to no shop. A binding then gave these records to the shop. The next import found nothing without a shop, created the same records again, and the next binding gave them to the same shop too. Every import with a binding added one more equal category, attribute, manufacturer and brand, and an export could create them in the remote shop.

## Decision

1. The binding decides, because only it knows the shop. For each record it uses the first that applies:
   1. the record is already in the shop;
   2. the shop has a copy of the same family (`family_ulid`);
   3. the shop has a record with an equal name (new);
   4. a record without a shop is given to the shop, and a record of another shop is duplicated.
2. `ShopCatalogEntityMatcher` compares names without case and outer spaces, in the languages of the shop or without a language. A category must also have the same parent in the shop. When several records are equal, the order is: a match in the default language or without a language, a record with an external ID, the lowest ID. Inactive records count.
3. A reused record keeps its texts, parent, external ID, sort order and active flag. The translation step fills only empty texts.
4. The record without a shop stays. Other products may use it, and the next import finds it again.
5. The attribute chosen by the binding stays when its name has no `|`. Before, the translation step could replace it with an equal older one.
6. The binding transaction first locks the row of the shop with `FOR NO KEY UPDATE`. A second binding to the same shop waits and then sees the records of the first.
7. A record is given to a shop only while it has no shop. If a binding to another shop took it meanwhile, the order of point 1 starts again. The transaction has 3 attempts, because two shops can take the same records in a different order and deadlock. Each attempt reads the product again.

## Alternatives Considered

- **Search the shop records in the import:** the shop may not be known yet, and a later binding would still create duplicates.
- **Unique index on names:** names are in other tables, one per language. It needs a normalized key in four tables, a backfill and a merge of the existing duplicates first.
- **Cache lock per shop:** it expires by time while the work can still run.
- **`lockForUpdate()` on the shop:** it also blocks inserts that refer to the shop.
- **Delete the unused record without a shop:** it can break an import that is running.

## Consequences

- Repeated imports and bindings no longer multiply the records of a shop. The binding summary and the log count a match by name as `reused`.
- **Price of the lock:** the catalog part of bindings to one shop runs one at a time. It contains no AI or HTTP call; translations run after the transaction.
- Duplicates that exist before this change are not merged. New products use one of them by the order of point 2.
- Two attributes of one product that match one record, with values for the same language, keep only the first non-empty value.
- A typing error still creates a new record; similar names are not compared.
- Queue workers must be restarted after the deployment. There is no migration.

## See Also

- [Product data workflows](../../../product-data-workflows.md)
- [Architecture](../../../ARCHITECTURE.md)
