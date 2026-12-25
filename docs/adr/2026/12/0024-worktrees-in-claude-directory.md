[Back to ADR index](../../README.md) · [Documentation index](../../../README.md)

# 0024. Agent Worktrees in `.claude/worktrees/`

- **Date:** 2026-12-25
- **Status:** Accepted; the slice folder location is superseded by [ADR 0025](0025-silent-slice-worktrees.md)
- **Decided by:** the developer, 2026-12-25
- **Supersedes:** the worktree location in [ADR 0008](0008-worktree-scripts.md) and [ADR 0005](0005-subagent-orchestration-bindings.md); their other decisions stay in force
- **Related work:** Beads `strateg-export-products-c2a`; [ADR 0011](0011-agent-container-script.md), [ADR 0012](0012-agent-commit-script.md)

## Context

ADR 0008 keeps every worktree of this project in `<root>/.worktrees/<id>`. The shared agent rules (`~/.agents/AGENTS.md` 9.2, outside this repository) now require `<root>/.claude/worktrees/<name>` in every project and do not let a project move worktrees elsewhere. The two rules contradict each other.

## Decision

- Every agent worktree of this project lives in `<root>/.claude/worktrees/<id>` and nowhere else.
- The slice folder with `test.env`, `run.env` and `storage/` moves with it, to `<root>/.claude/worktrees/.work/<id>`. An id starts with a letter or a digit, so it cannot collide with `.work`.
- The tracked `.gitignore` ignores `/.claude/worktrees/`: `.claude/` itself is ignored only through the local `.git/info/exclude`, which a fresh clone does not have.
- `worktree-up.sh` refuses when `.claude` or `.claude/worktrees` is a link, because the path now has two levels.

## Alternatives Considered

- **Keep `.worktrees/` as a project exception:** no change here, but agents would get two opposite rules, and the shared one wins. Rejected by the developer.
- **Move only the worktrees and keep `.worktrees/.work/`:** one more top-level folder for files that belong to the same slice. Rejected.

## Consequences

- The four `worktree-*.sh` scripts keep their names, arguments and place, so their sandbox exclusions stay valid.
- No worktree was registered at the time of the change, so none had to be moved.
- Earlier ADRs keep the old path in their text as history.
