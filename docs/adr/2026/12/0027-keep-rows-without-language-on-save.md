[Back to ADR index](../../README.md) · [Documentation index](../../../README.md)

# 0027. Saving an Unbound Product Keeps Its Rows Without a Language

- **Date:** 2026-12-25
- **Status:** Accepted
- **Related work:** Beads `strateg-export-products-28v`

## Context

An import stores the description and the attributes of a product with `shop_language_id = NULL`; binding to a shop gives them a language. `ProductEditPersistenceService` deleted all these rows on every save and wrote back only rows with a language. Saving an unbound product in the admin panel therefore erased its name, description, and attributes.

## Decision

When a save has no shop language:

- description rows without a language are kept, because the form has no fields for them;
- attribute rows without a language, shown in the pre-bind tab, are written back without a language; if the form did not show them, they are kept;
- SEO rows without a language are kept when the form submitted no SEO rows.

An attribute name without a language is matched first to an attribute whose name also has no language, so the product keeps its attribute.

Saving a product that has a shop language does not change.

## Alternatives Considered

- **Add description fields without a language to the form:** a new feature, not needed to stop the data loss. Rejected.
- **Give the rows the default language of some shop:** the product may be bound to another shop later. Rejected.

## Consequences

- Attributes removed in the pre-bind tab are still deleted on save.
- The description of an unbound product cannot be edited until the product is bound, as before.

## See Also

- [Attributes of unbound products](../../../patches/2026-03-09-18.05.md)
