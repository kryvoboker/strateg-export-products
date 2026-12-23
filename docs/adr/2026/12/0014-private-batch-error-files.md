[Back to ADR index](../../README.md) · [Documentation index](../../../README.md)

# 0014. Private Batch Error Files, Downloaded in the Admin Panel

- **Date:** 2026-12-23
- **Status:** Accepted
- **Related work:** Beads `strateg-export-products-e7a`, `strateg-export-products-7o6`

## Context

Import, update and delete batches store `options.last_error` and `options.error_log_path`, the path of a readable error file. Commit `e5f6fb1` (2026-09-29) replaced the file with an entry in the `audit` log channel and stopped returning the path. The batch jobs still read it, so every batch ended with an exception.

The earlier file was on the public disk under a `.log` name. The dev nginx configuration denies `*.log`, so its link could not open; allowing it would show the file to anyone with the address.

## Decision

- `ProductBatchErrorAuditService` writes the error file again and returns `last_error` and `error_log_path`. The `audit` entry stays and also names the file.
- Files are on the private `local` disk, `storage/app/private/logs/product-batches/...`. `ProductBatchErrorAuditService::ERROR_LOG_DISK` is the only place that names the disk.
- The admin panel sends the file through a Filament action (`DownloadBatchErrorLogAction`). There is no address, so `getErrorLogUrl()` is removed from the batch models.
- An import batch counts rows with mismatched attribute pairs as failed: it ends `partial_failed`, or `failed` when every row failed, with these rows in the file. Before, it ended `completed`. Any other row exception still stops the whole batch.
- A storage problem is logged to the `stack` channel and does not change the batch result: `last_error` is kept and `error_log_path` is `null`.

## Alternatives Considered

- **Only the log channel, with an empty path:** operators have no access to server logs and would lose the list of failed rows. Rejected.
- **The public disk with another file extension:** readable without a login. Rejected.
- **An authenticated download route:** needs its own middleware and authorization, and nginx blocks addresses that end in `.log`. Rejected.

## Consequences

- Any active admin user can download the file, as they can open the batch. Only the user who created an import batch can delete its file.
- Livewire holds the whole file in memory during a download. Use a streamed route if the files grow far beyond a few megabytes.
- The private disk creates its directories with mode `0700`, so the queue worker and PHP-FPM must run as the same system user, as they do in the dev containers.
- Files written to the public disk before this change are not shown until they are moved to the private disk under the same relative path.

## See Also

- [Architecture](../../../ARCHITECTURE.md) — the batch error contract.
- [Security](../../../SECURITY.md) — protected assets.
