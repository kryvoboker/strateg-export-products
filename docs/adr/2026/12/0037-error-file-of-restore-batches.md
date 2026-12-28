[Back to ADR index](../../README.md) · [Documentation index](../../../README.md)

# 0037. A Failed Restore Batch Has an Error File

- **Date:** 2026-12-28
- **Status:** Accepted
- **Related work:** Beads `strateg-export-products-12j`, OpenSpec change `finish-restore-error-files`

## Context

Every failed or partly failed batch must show a last error and offer an error file ([ADR 0014](0014-private-batch-error-files.md)). Remote restore batches did neither, so the operator had to open the items one by one to learn which products were not restored and why.

## Decision

- `ProductRestoreBatchStatusService`, which alone calculates the result of a restore batch ([ADR 0032](0032-restore-batch-result-from-items.md)), also records its errors through `ProductBatchErrorAuditService`. The file lists every failed item with its product, shop and message.
- The errors are recorded only when no item is in progress. A completed batch loses an earlier error and its file.
- The file is written while the batch row is locked. Jobs that end the batch at the same time run one after the other, and the later one replaces the file of the earlier one.
- A batch without items gets the error `There were no products to restore`.
- A batch job with an empty selection uses the same service instead of writing the result itself.

## Alternatives Considered

- **Record the errors in the restore jobs:** four places to keep equal, and a second write outside the lock. Rejected.
- **No error file for restores:** the operator needs the reasons, and the admin panel already shows them for these batches. Rejected.

## Consequences

- The batch row stays locked while the file is written. Only jobs of the same batch wait.
- When the transaction fails after the write, the new file stays without a reference. The next calculation writes another one.
- Restore batches that ended before this change get no file.
- The same gap after updates and deletes are sent to a shop stays open (Beads `strateg-export-products-9cv`).

## See Also

- [Product data workflows](../../../product-data-workflows.md) — what the operator sees.
