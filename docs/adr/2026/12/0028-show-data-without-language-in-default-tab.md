[Back to ADR index](../../README.md) · [Documentation index](../../../README.md)

# 0028. Data Without a Language Is Shown in the Default Language of the Chosen Shop

- **Date:** 2026-12-25
- **Status:** Accepted
- **Extends:** [ADR 0027](0027-keep-rows-without-language-on-save.md)
- **Related work:** Beads `strateg-export-products-j4s`, OpenSpec change `keep-product-texts-on-shop-choice`

## Context

ADR 0027 keeps the imported rows without a language when a product is saved without a shop. Two ways to lose them remained:

- An administrator chose a shop for an unbound product. The form showed empty tabs for the shop languages, and the save replaced the imported rows with them.
- An administrator saved an unbound product twice. The form showed the SEO URL without a language under a language of an arbitrary shop, and the first save stored it there. The next opening took the shop from that SEO URL, and the second save replaced the description and attributes with empty values.

The form also selected the first language of the shop by name, not its default language.

## Decision

- When a shop is known, the form copies the description, attributes and SEO URL without a language into the tab of the shop's default language. This happens when the form opens and when a shop is chosen, on the catalog edit page and in the import-item window.
- Only gaps are filled: blank description fields, attributes missing in the tab, and the SEO URL when the tab has no keyword.
- Choosing a shop selects its default language.
- An SEO URL without a language stays without a language until a shop is known.

The rule is in `ProductEditStateBuilderService::fillDefaultLanguageTabs()`.

## Alternatives Considered

- **Move the rows during the save:** the tabs would still look empty, and a field cleared on purpose would get its value back. Rejected.

## Consequences

- The administrator sees the imported data before saving and can change or clear it.
- The SEO URL of an unbound product cannot be edited until a shop is chosen, like its description.
- Saving on the catalog edit page still does not bind the product. Its data then has a language of the chosen shop, and the form finds that shop again through the SEO URL.
