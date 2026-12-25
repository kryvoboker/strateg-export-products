[Back to ADR index](../../README.md) · [Documentation index](../../../README.md)

# 0032. The Result of a Restore Batch Follows from Its Items

- **Date:** 2026-12-25
- **Status:** Accepted
- **Related work:** Beads `strateg-export-products-lka`, OpenSpec change `finish-restore-batches`

## Context

Only the item jobs of a remote restore calculated the result of the batch. A batch in which every item failed during the preparation has no item job, so it stayed in `processing` with 0 processed and 0 failed items.

The end of the preparation also replaced the start time and wrote `processing` into the options of a batch whose items had already finished. An item that failed after a finished one was not counted, so such a batch could end as completed. An item whose job could not be queued stayed in `processing` and blocked its batch.

## Decision

- `ProductRestoreBatchStatusService` alone calculates the status, counters and times. The item job calls it after each item, the batch job at the end of the preparation.
- It locks the batch row before it counts the items, so parallel jobs run one after the other and the last one sees every finished item.
- A batch without items is failed. The start time is set only when it is empty.
- An item whose job cannot be queued is marked as failed with `Restore could not be queued`. The technical error is in the log.

## Alternatives Considered

- **Correct only the last update of the batch job:** the rule would exist twice, and an item could finish between the count and the write. Rejected.
- **A separate preparation state:** a batch would never look finished too early, but every reader of the status would have to know the new state. Rejected for this bug.

## Consequences

- With several workers a batch can look finished for a moment while its preparation still creates items. The end of the preparation corrects it.
- Batches that were stuck before this change are not repaired. A worker that is killed or timed out can still leave an item in `processing` (Beads `strateg-export-products-6zl`).
- PHPUnit runs on SQLite, which ignores row locks. A change of the service needs a run on PostgreSQL with two workers.
