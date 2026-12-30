[Back to ADR index](../../README.md) · [Documentation index](../../../README.md)

# 0050. Keep the languages of an import

- **Date:** 2026-12-30
- **Status:** Accepted
- **Related work:** Beads `strateg-export-products-izr.2`; OpenSpec change `keep-manual-import-rows`

## Context

The manual import form accepts texts in several languages, each with a language code. The import ignored the code of descriptions and attributes and stored every text without a language, so the last row replaced the others without a message. The same happened to one text of a file in a language that is not the default: the binding took it for the default language. The form had no shop, and only a shop says which languages exist.

## Decision

1. The manual form has an optional field for an active shop. The product is then bound to this shop as a file row with `Shop Id` is: only here, without an export.
2. `ImportLanguages` finds the language of each description, attribute value and SEO URL before the product is created. The form and the import job use the same class.
3. With a shop, a code must be an active language of the shop. An empty code means the default language. Any other code is an error: the form shows it at the row, a file row fails and creates no product. Update files do the same (ADR 0046).
4. The form refuses two texts for one language: two descriptions, two SEO URLs, or two values of one attribute. Attribute names are equal when they differ only in case or outer spaces.
5. Without a shop, the form accepts one language and one text for each place. Such texts have no language until the binding, as before.
6. A shop without languages gives texts without a language, as before, but refuses every code.
7. A generated SEO keyword is for `uk`. When the shop has no active `uk`, it is for the default language.
8. A binding keeps the attribute values that the import names for a language, also when they equal the value in the default language. An attribute that exists only in another language is translated from it.
9. A manual import that was stored before this decision passes the same checks in the job and fails with a message instead of losing texts.

## Alternatives Considered

- **Refuse the second language in the form:** the operator would add the other languages by hand after the binding.
- **Store the code without a shop:** the same code belongs to another language record in each shop, and the binding would have to guess.
- **Use the default language for an unknown code:** this is the error that was reported.

## Consequences

- An old file with a code of another active language now stores the text there; the binding translates the default language from it. A file with an unknown code, for example `ua`, now fails its rows.
- The binding may call the paid translation for the languages that the import does not name. The form says so.
- Two different names, such as `Колір` and `Color`, are two attributes unless the shop has one attribute with both names (ADR 0048).

## See Also

- [Product Data Workflows](../../../product-data-workflows.md) — the rules for the operator.
- [Architecture](../../../ARCHITECTURE.md) — current module boundaries.
