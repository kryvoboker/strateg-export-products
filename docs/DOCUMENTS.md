[← Roadmap](ROADMAP.md) · [Back to README](../README.md) · [Decisions (ADR) →](adr/README.md)

# Document Conventions

The shared agent rules (`~/.agents/AGENTS.md` section 8) define the common document map, the language, the playground, and the path, numbering and content of ADRs. This page holds only what this project adds or changes.

## Single Owner

Every fact has one owning document; others link to it ([ADR 0023](adr/2026/12/0023-single-owner-per-topic.md)).

- Do not copy shared agent rules into this project. Name the section instead.
- Before adding a fact, find its owner below and write it there. When a fact changes, change the owner.
- Skills hold their own guidance and link to project documents by repository path. They never refer to files or sites outside the repository. Documents may refer to skills.

## Topic Owners

| Topic | Owner |
|---|---|
| Tasks, status, blockers | Beads (`bd`); `docs/tasks/` is retired |
| Environment facts, container command, tool checks | [setup/README.md](setup/README.md) |
| Starting and stopping the stack | [getting-started.md](getting-started.md) |
| Containers, release, store switchover | [deployment.md](deployment.md) |
| Environment variables, queue, scheduler, cache, mail | [configuration.md](configuration.md) |
| Safety rules | [RULES.md](RULES.md) |
| Code conventions | [rules/base.md](rules/base.md) |
| Modules, layers, dependency rules, data invariants, investigation | [ARCHITECTURE.md](ARCHITECTURE.md) |
| Purpose, binding rules, tables | [DESCRIPTION.md](DESCRIPTION.md) |
| Import, export, update, delete and restore behavior, statuses | [product-data-workflows.md](product-data-workflows.md) |
| Pages, fields and actions of one admin resource | `*-resource.md` |
| Shop requests, endpoint order, failures | [remote-api-integration.md](remote-api-integration.md), [opencart-api-token-lifecycle.md](opencart-api-token-lifecycle.md) |
| Helper functions; Support service methods | [helpers.md](helpers.md); [supports.md](supports.md) |
| Tests and static analysis | [testing.md](testing.md) |
| Subagent bindings and agent environment | [orchestration.md](orchestration.md) |
| Decisions and rationale | [adr/README.md](adr/README.md) |

## Artifact Locations

Only paths that differ from the shared map or that it does not name:

| Artifact | Path | Notes |
|---|---|---|
| Plans | `docs/plans/<Y-m-d>-<plan-name>.md` | Local-only, not in git |
| Regression notes | `docs/patches/<Y-m-d-H.i>.md` | Local-only, not in git |
| Integration contract | `docs/openapi.yaml` | Outbound remote-shop contract, not an inbound API |
| Database migrations | `app-code/app/database/migrations/` | Laravel migrations; no separate `docs/database/` SQL |
| Agent files and skills | `CLAUDE.md`, `.claude/`, `.agents/skills/` | Local-only (`.git/info/exclude`); tracked documents may name them but not link to them |

## Link Conventions

- Relative links only.
- A page starts with a header line of previous and next links and ends with "See Also".

## See Also

- [Documentation index](README.md) — all documents.
- [Decisions](adr/README.md) — ADR index.
- [Project rules](RULES.md) — safety rules.
