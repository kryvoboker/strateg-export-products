[Back to ADR index](../../README.md) · [Documentation index](../../../README.md)

# 0025. Slice Worktrees Without Questions

- **Date:** 2026-12-25
- **Status:** Accepted; the slice folder and slot databases are superseded by [ADR 0031](0031-own-services-per-worktree.md)
- **Decided by:** the developer, 2026-12-25 (agents work without asking; temporary files belong in `playground/`)
- **Supersedes:** the slice folder location in [ADR 0024](0024-worktrees-in-claude-directory.md), and the rule of [ADR 0008](0008-worktree-scripts.md) that the developer runs the create and remove scripts
- **Related work:** Beads `strateg-export-products-44f`

## Context

A slice needed the developer four times: to create the worktree, to create the slot database, to remove the worktree, and to confirm the deletion of the slice folder. The developer wants agents to do this alone. The shared gateway now has commands for it that do not ask and refuse when work could be lost.

## Decision

- The slice folder (`test.env`, `run.env`, `storage/`) is `<root>/playground/worktrees/<id>`. It is disposable, and `agent clean-scratch` deletes it without a question.
- `playground/` is ignored through the tracked `.gitignore`.
- The orchestrator creates a worktree with `worktree-up.sh`, creates a slot database with `agent db-confirm`, and removes a merged slice with `agent worktree-remove`, `git branch -d` and `agent clean-scratch`.
- `worktree-down.sh` stays as the developer's fallback.

## Alternatives Considered

- **Exclude `worktree-down.sh` from the sandbox:** the shared rules leave scripts that delete with the developer, and `agent worktree-remove` does the same with a backup. Rejected.
- **Slice folder in `tmp/`:** also free to delete, but the developer keeps one place for temporary files. Rejected.

## Consequences

- The developer still confirms the orchestration plan, drops used slot databases and clears slot Redis databases.
- The worktree of the post-merge checks has no own commits, so `agent worktree-remove` refuses it and the developer removes it.
- Creating a slot database through the gateway was checked with `spme_agent_2`.
- The whole cycle (create, run PHPUnit, commit, merge, remove, clean up) was run once in this repository with the slice `strateg-export-products-44f`.
