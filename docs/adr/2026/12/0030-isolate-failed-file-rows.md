[Back to ADR index](../../README.md) · [Documentation index](../../../README.md)

# 0030. A Failed File Row Is Isolated by a Savepoint

- **Date:** 2026-12-25
- **Status:** Accepted
- **Related work:** Beads `strateg-export-products-ul9`, OpenSpec change `isolate-failed-file-rows`

## Context

The update and delete batch jobs prepare all rows of a file in one database transaction and catch errors per row. On PostgreSQL a database error blocks every later query of the transaction (`25P02`), also the one that records the row as failed. One row with text in `External Product Id` therefore failed the whole file, and the real error was lost.

An update row that failed halfway also kept the changes made before the error.

## Decision

- Each row runs in its own savepoint inside the existing transaction. When a row fails, the job rolls back to the savepoint, then records the row as failed with its own error and goes on.
- The savepoint is set with `DB::beginTransaction()`, `commit()` and `rollBack()`. A nested `DB::transaction()` does not roll back to the savepoint after a deadlock, and PostgreSQL stays blocked.
- After a rollback the update job takes a new `ProductUpdateLocalApplier`: the old one remembers the IDs of brands and manufacturers that the rollback removed.
- An `External Product Id` used for the lookup that is not a positive whole number fails the row with `external_product_id must be a positive whole number`. Next to a `Product Id` it is not checked, because it is not compared there ([ADR 0029](0029-file-row-acts-on-named-shop.md)).

## Alternatives Considered

- **A transaction per row:** an interrupted job would leave the file half applied, and a repeated run would back up products that are already changed. Rejected.
- **Only check the `External Product Id`:** any other database error would still fail the whole file. Rejected.

## Consequences

- A failed row leaves no product changes, no backup and no new catalog entities.
- A database error the checks do not cover, such as a number too large for the column, fails only its row, with a technical message.
- PHPUnit runs on SQLite, which does not block a transaction after an error. A change of this code needs a run on PostgreSQL ([Orchestration](../../../orchestration.md), agent slot).
- Product import is not affected: its rows share no transaction. A failed import row can keep partial changes.
