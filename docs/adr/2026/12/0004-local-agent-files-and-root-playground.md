[Back to ADR index](../../README.md) · [Documentation index](../../../README.md)

# 0004. Local Agent Files and Root Playground

- **Date:** 2026-12-11
- **Status:** Accepted
- **Related work:** Beads issue `strateg-export-products-9c3.1`
- **Partly supersedes:** [0001](../10/0001-canonical-documentation-structure.md) (AI Factory paths, playground location)

## Context

Tracked documents linked to a root `AGENTS.md` as the canonical agent instruction file, but `AGENTS.md` and `CLAUDE.md` are excluded from git through `.git/info/exclude`, so the links were broken in every clone. The documents also referenced `.ai-factory/config.yaml`, which no longer exists, and placed the playground at `docs/playground/`, while the global agent rules require `playground/` at the repository root. `docs/patches/` and `docs/plans/` are also local-only but were presented as tracked.

## Decision

- Keep agent instruction files local-only. A self-contained local `CLAUDE.md` holds agent guidance; tracked documents never link to it. `docs/setup/README.md` is the tracked entry point.
- Remove AI Factory references from maintained documents.
- Place the playground at the repository root (`playground/`), never under `docs/`.
- Mark `docs/patches/` and `docs/plans/` as local-only wherever they are referenced.

## Alternatives Considered

- A local `AGENTS.md` with `CLAUDE.md` as a pointer: not chosen; only Claude Code is used here.
- Track `AGENTS.md` and `CLAUDE.md` in git: not chosen; the developer keeps agent files local.
- Keep `docs/playground/`: rejected, it conflicts with the global agent rules.

## Consequences

- No tracked document links to a file missing from the repository.
- Agents in a fresh clone start from `docs/setup/README.md` and `docs/RULES.md`.
- Regression notes in `docs/patches/` are available only on machines that have them.
