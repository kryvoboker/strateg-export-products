[Back to ADR index](../../README.md) · [Documentation index](../../../README.md)

# 0023. One Owning Document per Topic

- **Date:** 2026-12-24
- **Status:** Accepted
- **Related work:** Beads `strateg-export-products-dbm`
- **Partly supersedes:** [0004](0004-local-agent-files-and-root-playground.md) ("self-contained" `CLAUDE.md`)

## Context

Layering rules, data invariants, queue facts, test policy and quality commands were repeated in `CLAUDE.md`, `docs/`, the project skills and the agent files. The shared agent rules in `~/.agents/` were copied too. The copies drifted: the setup guide still forbade commits, used `bd update --claim` and called Context7 through `npx`, and the security page still said that batch error files were public.

## Decision

- Each topic has one owner, listed in [Document conventions](../../../DOCUMENTS.md#topic-owners). Other documents, `CLAUDE.md`, the agent files and the skills link to it.
- Shared agent rules are named by section, not copied.
- Skills are self-contained: they refer only to their own files, to other project skills and to project documents, never to files or sites outside the repository. Project documents may refer to skills.

## Alternatives Considered

- **Keep short copies for convenience:** rejected, the stale copies above came from this.
- **Put all project rules into `CLAUDE.md`:** rejected, the file is not in git and is loaded into every session.

## Consequences

- An agent reads the owning page before it works on a topic; `CLAUDE.md` says which one.
- The documents rely on `~/.agents/AGENTS.md` for the general working rules. A clone on a machine without it has only the project-specific rules.
