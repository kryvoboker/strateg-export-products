[← Decisions (ADR)](adr/README.md) · [Back to README](../README.md)

# Project Rules

What this project adds to the shared agent rules (`~/.agents/AGENTS.md`). Each rule has one home; this page holds the safety rules and says where the others live.

## Safety

1. Never run `docker system prune`, `docker volume rm`, `DROP DATABASE`, or `TRUNCATE`. Prefer read-only database queries.
2. Do not update Docker images or restart containers. Ask the developer.
3. Never call a real shop API from tests or scripts without explicit authorization.

## Where the Other Rules Live

| Topic | Owner |
|---|---|
| Naming, types, comments, logging | [Base rules](rules/base.md) |
| Layers, module boundaries, data invariants | [Architecture](ARCHITECTURE.md) |
| Tests and static analysis | [Testing](testing.md) |
| Secrets, access, untrusted input | [Security](SECURITY.md) |
| Document locations, ADRs, regression notes | [Document conventions](DOCUMENTS.md) |
