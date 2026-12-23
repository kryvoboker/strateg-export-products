[Back to ADR index](../../README.md) · [Documentation index](../../../README.md)

# 0012. Agent Commit Script

- **Date:** 2026-12-23
- **Status:** Accepted
- **Decided by:** the developer, 2026-12-23 (a script instead of a wider sandbox exclusion or commits by hand)
- **Related work:** Beads `strateg-export-products-dfy` (epic `strateg-export-products-6vt`); [ADR 0005](0005-subagent-orchestration-bindings.md), [ADR 0008](0008-worktree-scripts.md), [ADR 0011](0011-agent-container-script.md)

## Context

The implementer and the tester commit on the slice branch `task/<id>`, and the reviewer and the merge work with those commits. The Claude Code sandbox keeps `.git/worktrees` read-only, so in a slice worktree even `git add` fails with `Read-only file system`. A trial worktree showed this on 2026-12-23, before the first orchestrated slice.

## Decision

- `.docker/dev/bin/worktree-commit.sh <id> <message> <file>...` is the only way agents commit. It commits the named files, and nothing else, in `.worktrees/<id>` on `task/<id>`.
- It refuses an unregistered worktree, another branch, a folder, an absolute path or one with `..`, and a message without a `Co-Authored-By` line. Git itself refuses ignored files and paths through a link.
- The script runs outside the sandbox on files an agent can edit. It therefore takes the repository from the main checkout and ignores the worktree's `.git` file, which could point to a repository with its own commands in its config, and it runs no git hooks. The project's hooks are in `.beads/hooks`, which agents can write to, and they call `bd`, which agents must not run.
- The developer excludes it from the sandbox by its absolute path in the main checkout only, like `worktree-run.sh`.

## Alternatives Considered

- **Exclude `git -C <worktree>` from the sandbox:** no new file, but every git command of an agent would run outside it, hooks and config included. Rejected.
- **The developer commits with `!`:** nothing to set up, but at least two manual commands per slice, and agents wait for them. Rejected.

## Consequences

- Agents cannot amend, merge, rebase or push through the script; a wrong commit is corrected by a further commit.
- The Beads hooks do not run on slice commits. The orchestrator exports the issues itself.
- Whether the commit stays in the slice's write scope is still checked by the reviewer and the orchestrator.
