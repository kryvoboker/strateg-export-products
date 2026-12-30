[Back to ADR index](../../README.md) · [Documentation index](../../../README.md)

# 0049. Keep several prices of a customer group

- **Date:** 2026-12-30
- **Status:** Accepted
- **Related work:** Beads `strateg-export-products-izr.1`, `strateg-export-products-97c`; OpenSpec change `keep-manual-import-rows`

## Context

The manual import form accepts several discounts and specials for one customer group, for example 5 pieces for 9 and 10 pieces for 7. The database allowed one row per product and group, so the import kept the last row without a message, and product editing failed with a database error. An empty end date became the moment of the import, so the price was over at once.

The shop allows several prices of a group. Its unique key is product, group, quantity (discounts), priority, start day and end day.

## Decision

1. The unique index on product and group becomes a normal index. Both dates may be empty.
2. Two prices are a repeat when their key of the shop is equal. The price and the time of day do not count. The manual form, the import job and product editing refuse a repeat; `PriceRules` holds the rule.
3. An empty end date means "no time limit" and is stored as `NULL`. An empty start date means the moment of the import or the save, as before. The shop receives `2079-01-01` for a missing end date: its import reads an empty date as today.
4. A price of zero without an end date is refused everywhere. An untouched form row would otherwise make a product free for ever. The price lists of the manual form start empty, and an import that was stored with the untouched rows of the old form ignores them.
5. A row of an update file changes one price of a group. With one price in the group, it changes that price. With several, the filled `Quantity` (discounts) and `Priority` name the price. When none has these values and every column is filled, the row adds a price. Any other row fails and changes nothing.
6. When a file row clears a field of one price with `x`, the shop receives the prices of the group with their values and the action `set`. The shop applies `delete` to every price of a group. `x` in every column still removes all prices of the product.
7. The migration can be undone only while every group has one price with both dates. Otherwise the rollback stops before the first change and gives the numbers.

## Alternatives Considered

- **Refuse the second price in the form:** the shop and the developer need quantity discounts.
- **Unique index with the key of the shop:** our dates have a time and may be empty, so the index would not match the rule.
- **Store 2079-01-01:** the form would show a date that nobody entered.
- **Name a price in a file by its dates too:** the dates are what files usually change.

## Consequences

- Update files for products with one price per group work as before.
- A file row for a group with several prices needs a quantity or a priority.
- The migration must run before the new code imports or edits prices.

## See Also

- [Product Data Workflows](../../../product-data-workflows.md) — the rules for the operator.
- [Architecture](../../../ARCHITECTURE.md) — current module boundaries.
