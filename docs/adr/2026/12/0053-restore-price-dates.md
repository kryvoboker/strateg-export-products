[Back to ADR index](../../README.md) · [Documentation index](../../../README.md)

# 0053. Restore the dates of prices in the application time zone

- **Date:** 2026-12-30
- **Status:** Accepted
- **Related work:** Beads `strateg-export-products-724`; OpenSpec change `restore-price-dates`

## Context

A local backup stores the dates of discounts and specials as JSON in UTC: 2026-01-01 00:00 in Kyiv is `2025-12-31T22:00:00.000000Z`. The restore gave this text to the model, which stores the clock time of a text without converting it. Every restored date moved back by 2 hours in winter and 3 hours in summer. The day changed, and the day is part of the key of a price in the shop (ADR 0049).

## Decision

1. The local restore converts the start and end dates of discounts and specials to `app.timezone` before it saves them. An empty date stays empty.
2. The format of the backups does not change.
3. A text without an offset is read in the time zone of the application, so it stays as it is.

## Alternatives Considered

- **Write local time into the backup:** existing backups would still be restored with the shift. UTC is also clear in the repeated hour at the end of summer time.
- **Change the date format of the models:** it affects every JSON of these models and does not help existing backups.

## Consequences

- Backups from before this decision are restored correctly too.
- Prices that were restored with shifted dates earlier are not repaired.
- When `APP_TIMEZONE` changes between a backup and its restore, the restored clock time follows the new zone.
- No migration. The queue workers must be restarted after the deployment.

## See Also

- [Product Data Workflows](../../../product-data-workflows.md#restore-products) — the rules for the operator.
