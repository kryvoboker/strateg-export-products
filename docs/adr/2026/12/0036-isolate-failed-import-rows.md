[Back to ADR index](../../README.md) · [Documentation index](../../../README.md)

# 0036. A Failed Import Row Does Not Stop the Import

- **Date:** 2026-12-27
- **Status:** Accepted
- **Related work:** Beads `strateg-export-products-005`, OpenSpec change `isolate-failed-import-rows`

## Context

An unexpected error in one import row, for example an invalid date, failed the row and then the whole batch. The later rows stayed `new` without a message, so the operator did not see that they were never tried. Updates and deletes already isolate a failed row ([ADR 0030](0030-isolate-failed-file-rows.md)), and each import row is one transaction ([ADR 0035](0035-finish-stopped-product-jobs.md)).

## Decision

- After an unexpected error the import rolls the row back, marks it as failed with the message of the error and goes on with the next row. The batch status, the counters and the error file follow from all rows.
- After a rollback the import forgets the IDs of categories, attributes, manufacturers and brands that it remembered. Some of them may belong to entities that the rollback removed, and a later valid row would fail with them.
- When the failure of a row cannot be saved, the import still stops and the batch fails: the database is most likely unavailable.

## Alternatives Considered

- **Forget only the IDs that the failed row added:** more code to save a few queries after an error. Rejected.
- **Create catalog entities outside the transaction of the row:** a failed row would leave new entities behind, against ADR 0035. Rejected.
- **Stop after a number of failed rows:** updates and deletes have no such limit, and the operator would again not see every affected row. Rejected.

## Consequences

- A problem common to all rows gives one error for each row.
- A database error is shown to the operator with its technical message, as in ADR 0030.
- This replaces the last consequence of ADR 0035: an unexpected error in one row no longer stops the whole import.

## See Also

- [Product data workflows](../../../product-data-workflows.md) — what the operator sees.
