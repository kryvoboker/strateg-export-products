[Back to ADR index](../../README.md) · [Documentation index](../../../README.md)

# 0038. Updates and Deletes Sent to a Shop Have an Error File

- **Date:** 2026-12-28
- **Status:** Accepted
- **Related work:** Beads `strateg-export-products-9cv`, OpenSpec change `finish-send-error-files`

## Context

[ADR 0014](0014-private-batch-error-files.md) promises a last error and an error file for every failed batch, and [ADR 0037](0037-error-file-of-restore-batches.md) closed the gap for restores. After updates and deletes were sent to a shop, the batch still showed neither.

The result of such a batch was calculated in three places without a lock. A calculation with options that were read earlier could overwrite what a finished job had stored. When the jobs ended before the action that queued them, a retried batch went back to `processing` and stayed there.

## Decision

- `ProductUpdateBatchStatusService` and `ProductDeleteBatchStatusService` alone calculate the result of a batch after its items were sent. They lock the batch row, count the items and record the errors through `ProductBatchErrorAuditService`, as `ProductRestoreBatchStatusService` does.
- The errors are recorded only when no item is in progress. During a retry the earlier file stays available. A completed batch loses it.
- The file lists the items that count in the result: failed items sent to a shop for updates, all failed items for deletes.
- Each queue action recalculates every batch it changed once, after all its items were queued.
- A retry of update batches changes only the selected batches that have failed items.
- A failed delete item without a shop keeps its message when it is retried. The retry cannot send it, and the message says why.

## Alternatives Considered

- **Add only the error file to the three calculations:** old options could still overwrite the path, and two jobs that end together could leave two files or a batch in progress. Rejected.
- **One service for updates, deletes, restores and exports:** their statuses, options and counted items differ. Rejected.
- **Keep the failed file rows in the file of a sent update:** a completed batch would show an error. The rows stay in the item list with their messages. Rejected.

## Consequences

- The batch row stays locked while the file is written. Only work on the same batch waits.
- A delete batch is in progress as soon as one of its items is queued, so its result cannot be opened from the batch list until the item ends. Before, this changed only when the job started.
- After an update from a file is sent, its error file no longer lists the rows that failed during the preparation.
- Batches that ended before this change get no file.

## See Also

- [Product data workflows](../../../product-data-workflows.md) — what the operator sees.
