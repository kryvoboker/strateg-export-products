[Back to ADR index](../../README.md) · [Documentation index](../../../README.md)

# 0034. A Stopped Restore Ends as Failed

- **Date:** 2026-12-27
- **Status:** Accepted
- **Related work:** Beads `strateg-export-products-6zl`, OpenSpec change `finish-stopped-restores`

## Context

When the queue worker was killed or ran into its timeout during a remote restore, the restore item or the whole batch stayed in `processing`. The operator could not tell a stopped restore from a running one and did not learn that the product in the shop needs a check. [ADR 0032](0032-restore-batch-result-from-items.md) left this case open.

After a timeout Laravel calls `failed()` of the job. The job of a killed worker stays reserved; after `retry_after` the next worker calls `failed()` without running the job again. The restore jobs did not have this method.

## Decision

- Both restore jobs have `failed()`. No restore is sent again by itself.
- A stopped item fails with a message that the result in the shop is unknown, together with its paired export item. Its backup stays available. A result that was saved before the stop is kept, and the batch is calculated in every case.
- A stopped preparation creates a failed item for every selected existing product and shop without an item. Queued items continue, and the result of the batch still follows from its items.
- The used backup, the item and the paired row are saved in one transaction. The request to the shop is outside it.
- An item and its queued job are saved in one transaction, so no item is in progress without a job. The job is therefore dispatched with `beforeCommit()`, against the usual PHPStan rule.

## Alternatives Considered

- **A scheduled recovery, as exports have:** needs a time limit and a search through queue payloads, and adds only the case of a job that vanished from the queue. Rejected.
- **Mark only the batch as failed when its preparation stops:** the next finished item recalculates the batch and could complete it, and the missing products would not be visible. Rejected.

## Consequences

- The jobs must be in the database of the application (`DB_QUEUE_CONNECTION` empty). With another connection or driver a stop can leave an item without a job again.
- PHP handles the timeout only after a running shop request or query returns, so an item can fail later than the worker timeout. The job of a killed worker is noticed after `retry_after` by the next worker.
- An item still stays in progress when its job is removed from the queue by hand or when `failed()` itself is interrupted, for example because the database is down.
- Batches that were stuck before this change are not repaired. Updates, deletes and imports have the same defect (Beads `strateg-export-products-ei0`).
- PHPUnit cannot kill a worker. A change of this behavior needs a real timeout and a real kill on PostgreSQL.
