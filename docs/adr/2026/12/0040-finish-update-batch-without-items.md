[Back to ADR index](../../README.md) · [Documentation index](../../../README.md)

# 0040. An Update Batch Without Items Ends as Failed

- **Date:** 2026-12-28
- **Status:** Accepted
- **Related work:** Beads `strateg-export-products-ntd`, OpenSpec change `finish-empty-update-batches`

## Context

An update from the catalog or from the product page creates its batch in progress and then queues the items. When an item cannot be queued, it is not kept. If that happened to every item, the batch had no items, and the calculation of [ADR 0038](0038-error-file-of-sent-updates-and-deletes.md) skipped it: a batch without sent items keeps the result of its preparation. The batch stayed in progress forever, without an error.

An unexpected error between two products of a catalog update skipped the calculation too.

## Decision

- An update batch that is in progress and has no items of any kind ends as failed, with zero counters, a finish time, the last error `No update items were queued` and an error file. Deletes and restores already work this way.
- Every other batch without sent items still keeps the result of its preparation.
- A catalog update calculates the result of its batch also when an error interrupts it. The error still reaches the operator.

## Alternatives Considered

- **Fail every batch without sent items, as deletes do:** a prepared batch from a file would lose its result. Rejected.
- **Let the queue service write the failed status:** a second place would decide the result of a batch, against ADR 0038. Rejected.
- **Count an unexpected error per product and continue:** the action would report success for a programming error. Rejected.

## Consequences

- The operator sees that nothing was sent. The cause is in the log.
- A batch in which only some items could not be queued gets the result of the queued ones. The others are only in the notification and the log.
- A process that is killed while it queues the items still leaves the batch in progress. Stored batches are not repaired.

## See Also

- [Product data workflows](../../../product-data-workflows.md) — what the operator sees.
