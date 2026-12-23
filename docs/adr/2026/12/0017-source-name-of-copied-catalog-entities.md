[Back to ADR index](../../README.md) · [Documentation index](../../../README.md)

# 0017. Source Name of Copied Attributes, Brands and Manufacturers

- **Date:** 2026-12-23
- **Status:** Accepted
- **Related work:** Beads `strateg-export-products-9vz`

## Context

`duplicateForShop()` copies a shop-scoped attribute, brand or manufacturer to another shop with one description in the target shop's default language. It looked for the source name with the shop ID in place of a language ID, so the copy got an empty or an unrelated name. A correct filter alone is not enough: an entity that was assigned to its shop in place can still have only the imported description without a language.

## Decision

The source name is the first filled name in this order:

1. the default language of the source shop;
2. the description without a language;
3. any other description, by ID.

`DescriptionsTrait::getNameForShopDefaultLanguage()` implements it for the three models. `ProductResourceOptionsService` already uses the same order for its labels. When no description has a name, the copy still gets an empty name, as before.

## Alternatives Considered

- **Default language only:** leaves an empty name for entities that have only the imported description. Rejected.
- **Throw an exception when the default language has no name, as `Category` does:** stops the binding of a whole product because of one missing translation. Rejected.

## Consequences

- A copy can start with a name in another language when the source has no better one. The later language synchronization of the binding works from that name.
- Existing copies are not changed.

## See Also

- [Architecture](../../../ARCHITECTURE.md) — binding and shop scope.
