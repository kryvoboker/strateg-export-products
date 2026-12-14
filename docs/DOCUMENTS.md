[← Roadmap](ROADMAP.md) · [Back to README](../README.md) · [Decisions (ADR) →](adr/README.md)

# Document Conventions

## Rules

- All maintained documentation, plans, ADRs, and skill instructions are written in English.
- Human-authored documentation lives under `docs/`. Skill packages stay in agent skill directories.
- The root `README.md` is a landing page. Topic pages live under `docs/`. Do not create duplicate manuals at the root.
- Agent instruction files (`CLAUDE.md`, `AGENTS.md`) are local-only (`.git/info/exclude`). Tracked documents must not link to them; `docs/setup/README.md` is the tracked entry point.
- Task decomposition, status, and acceptance criteria live in Beads. `docs/tasks/` is retired and must not be used.
- Every application change that alters behavior or appearance, adds functionality, or removes functionality requires an ADR (see below).
- Create optional artifacts only when needed.

## Artifact Locations

| Artifact                | Path                                                  | Notes                                               |
|-------------------------|-------------------------------------------------------|-----------------------------------------------------|
| Project description     | `docs/DESCRIPTION.md`                                 | Purpose and implemented capabilities                |
| Architecture            | `docs/ARCHITECTURE.md`                                | Single architecture file; no lowercase duplicate    |
| Rules                   | `docs/RULES.md`, `docs/rules/base.md`                 | Axioms and detailed conventions                     |
| Roadmap                 | `docs/ROADMAP.md`                                     |                                                     |
| Security                | `docs/SECURITY.md`                                    |                                                     |
| Orchestration bindings  | `docs/orchestration.md`                               | Project bindings of the shared subagent rules       |
| ADRs                    | `docs/adr/<YYYY>/<MM>/<NNNN>-<short-title>.md`        | Indexed in `docs/adr/README.md`                     |
| Plans                   | `docs/plans/<Y-m-d>-<plan-name>.md`                   | Implementation plans; local-only, not in git        |
| Patches                 | `docs/patches/<Y-m-d-H.i>.md`                         | Regression notes; local-only, not in git            |
| Reviews                 | `docs/reviews/<YYYY>/<MM>/<NNNN>-<short-title>.md`    | Code review history; created on first review        |
| Playground              | `playground/` (repository root, never under `docs/`)  | Disposable experiments; nothing may depend on it    |
| OpenSpec                | `openspec/`                                           | Tool-managed; native workspace stays at repo root   |
| Integration contract    | `docs/openapi.yaml`                                   | Outbound remote-shop contract, not an inbound API   |
| Database migrations     | `app-code/app/database/migrations/`                   | Laravel migrations; no separate `docs/database/` SQL |

## ADR Naming

Use the decision date for `<YYYY>/<MM>`. `<NNNN>` is a zero-padded four-digit serial that increases globally across all ADRs; never restart it by month or year. Follow it with a hyphen and a concise kebab-case title. Preserve accepted records; supersede them through linked successor ADRs. Each ADR states context, date, status, alternatives, decision, and consequences, and is added to [docs/adr/README.md](adr/README.md). ADRs keep rationale; they do not replace Beads.

## Link Conventions

- Relative links only.
- Documentation pages follow the navigation order of the root README table: header line with previous and next links, "See Also" at the end.

## See Also

- [Documentation index](README.md) — all documents.
- [Decisions](adr/README.md) — ADR index.
- [Project rules](RULES.md) — universal rules.
