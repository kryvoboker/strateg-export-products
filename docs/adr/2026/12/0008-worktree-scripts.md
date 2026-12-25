[Back to ADR index](../../README.md) · [Documentation index](../../../README.md)

# 0008. Worktree Scripts

- **Date:** 2026-12-21
- **Status:** Accepted; the worktree location is superseded by [ADR 0024](0024-worktrees-in-claude-directory.md)
- **Decided by:** the developer, 2026-12-21 (every worktree strictly in `.worktrees/`; scripts after the pattern of another project's `.docker/dev/bin/`; create and remove scripts now, the run script later)
- **Related work:** Beads `strateg-export-products-6vt.8` (epic `strateg-export-products-6vt`), follow-up `strateg-export-products-6vt.9`; [ADR 0005](0005-subagent-orchestration-bindings.md)

## Context

ADR 0005 put slice worktrees in `.worktrees/<id>` and left their creation and removal to hand-typed `git worktree` commands. Those commands fail inside the Claude Code sandbox, because `.git/worktrees` is read-only there, so the developer has to type them. Hand-typed commands can put a worktree in any folder, branch it from the wrong base, or remove a worktree whose branch is not merged yet.

## Decision

- Every worktree of this project lives in `<root>/.worktrees/<id>` and nowhere else. `.worktrees/` is git-ignored through the tracked `.gitignore` as well as `.git/info/exclude`, so a fresh clone ignores it too.
- Two scripts in `.docker/dev/bin/` create and remove worktrees; the developer runs them with `!`:
  - `worktree-up.sh <id> [base]` creates `.worktrees/<id>` on a new branch `task/<id>` from `base` (default `main`). It accepts only a Beads id (lowercase letters, digits, dots, dashes, no `..`), so the path cannot leave `.worktrees/`, and refuses an existing worktree, a missing base and a linked `.worktrees`.
  - `worktree-down.sh <id>` refuses an unregistered worktree and a branch not merged into `main`, stops leftover agent containers labelled `spme.worktree=<id>`, removes the worktree (git refuses uncommitted or untracked files) and deletes the branch with `git branch -d`.
- A script that runs commands in the agent container of a worktree (`worktree-run.sh`) comes in `6vt.9`, after the agent network, mailpit and the agent database role exist (`6vt.2`–`6vt.4`). It sets the `spme.worktree=<id>` label that `worktree-down.sh` looks for.

## Alternatives Considered

- **Keep the hand-typed commands of ADR 0005:** no new files, but nothing keeps worktrees in one folder or checks the merge before removal. Rejected by the developer.
- **All three scripts now, as in the pattern project:** `worktree-run.sh` could not be checked end to end before the agent network and database role exist. Deferred to `6vt.9`.
- **The folder name `.worktree/`:** considered and dropped by the developer; `.worktrees/` matches ADR 0005 and the developer's other projects.

## Consequences

- `docs/orchestration.md` and `CLAUDE.md` name the scripts as the only way to create and remove worktrees.
- Removing a worktree with uncommitted work or an unmerged branch needs the developer's own `git` commands; the scripts never force.
- The scripts are tested on a scratch repository with a stand-in `docker`; their first real run is the developer's.
