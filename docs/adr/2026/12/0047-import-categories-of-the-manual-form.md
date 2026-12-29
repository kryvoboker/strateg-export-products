[Back to ADR index](../../README.md) · [Documentation index](../../../README.md)

# 0047. Import the categories of the manual form

- **Date:** 2026-12-29
- **Status:** Accepted
- **Related work:** Beads `strateg-export-products-d2o`

## Context

The manual import form stores each category row as `name` and `parent_name`. The import job reads only `category_name` and `category_id`, as in a file import. It skipped every row of the form, so the product was created without categories and without a message.

## Decision

1. `ManualCategoryRows` turns the rows of the form into `category_name` rows when the job prepares a manual batch. The parent, when given, comes first: `parent_name > name`. The rest of the import is shared with file imports and does not change.
2. An empty row has no effect. A row that would lose data is an error: a parent without a name, a name of only spaces and `>`, or the character `|`, which file imports read as a list and which would give the parent to the first category only.
3. The form shows these errors at the field. The job checks them again, because a batch can be stored before this change; such a batch fails with a message in `options.last_error`, and no product is created.
4. A parent of only spaces and `>` with a usable name is not an error: the category becomes a root category, and nothing is lost.

## Alternatives Considered

- **Rename the form fields to `category_name`:** stored batches would keep the old keys, and the separate parent field would be lost.
- **Read `name` and `parent_name` in the shared category code:** changes file imports for a problem that only the form has.
- **Drop unusable rows silently:** repeats the original problem.

## Consequences

- A manual import links its product to the categories of the form and creates missing ones, so a typing error creates a new category.
- The import finds only categories that belong to no shop. The manual form can therefore now create duplicates of shop categories, as file imports already do (`strateg-export-products-tfi`).
- Products imported earlier are not corrected.
- Queue workers must be restarted after the deployment.

## See Also

- [Product data workflows](../../../product-data-workflows.md)
- [Product import batch resource](../../../product-import-batch-resource.md)
