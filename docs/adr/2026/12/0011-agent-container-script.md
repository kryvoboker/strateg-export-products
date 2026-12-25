[Back to ADR index](../../README.md) · [Documentation index](../../../README.md)

# 0011. Agent Container Script

- **Date:** 2026-12-23
- **Status:** Accepted; the slots and slot env files are superseded by [ADR 0031](0031-own-services-per-worktree.md)
- **Decided by:** the developer, 2026-12-21 (a run script after the pattern of another project's `.docker/dev/bin/`, as a follow-up of ADR 0008)
- **Related work:** Beads `strateg-export-products-6vt.9` (epic `strateg-export-products-6vt`); [ADR 0005](0005-subagent-orchestration-bindings.md), [ADR 0008](0008-worktree-scripts.md), [ADR 0010](0010-agent-network.md)

## Context

ADR 0005 gave agents a `docker run` line of about ten options to copy for every test, artisan or lint call. A mistake in it can join the wrong network, use another slot's files or leave a container that `worktree-down.sh` cannot find, because the line did not set the `spme.worktree=<id>` label. The first runs in slot 7 also showed that the documented slot settings were incomplete: a worktree has no `app-code/app/.env`, so the application fell back to its defaults.

## Decision

- `.docker/dev/bin/worktree-run.sh <id> <slot> <test|run> <php arguments>` is the only way agents run PHP tooling. Docker options are fixed in the script; the caller chooses only the worktree, the slot, one of the two slice env files and the arguments of `php`.
- The container is named `spme-agent-<slot>` and labelled `spme.worktree=<id>`: a slot runs one command at a time, and `worktree-down.sh` stops a leftover one.
- The script refuses an unregistered worktree, a missing env file, storage folder or network, an env file whose `DB_DATABASE` belongs to another slot, and a link in place of the app folder, the storage folder or the slice env file. Agents write in those folders and the script runs outside the sandbox, so a link could mount a folder outside the slice.
- It is excluded from the Claude Code sandbox by its absolute path in the main checkout only, never by a relative path, which would also match the editable copy in every worktree.
- The slot env template in `docs/orchestration.md` gets the non-secret settings the application normally reads from `app-code/app/.env`: `DB_PREFIX`, locales, time zone, `ALLOWED_OPENCART_PROJECTS_TYPES`, disk, log and path settings, and `AI_TRANSLATION_ENABLED=false`.

## Alternatives Considered

- **Keep the copied `docker run` line:** no new file, but every call can get it wrong. Rejected.
- **A second worktree path for checks of the main checkout:** the script would need another mount mode. Post-merge checks use a worktree of the merged `main` instead.
- **Mount `app-code/app/.env` into the container:** the settings would always match the dev stack, but agents would get its secrets. Rejected.

## Consequences

- Without `DB_PREFIX=spme_`, `artisan migrate` in a slot would create a second, unprefixed set of tables; without `ALLOWED_OPENCART_PROJECTS_TYPES`, no shop is treated as OpenCart. A new setting in `app-code/app/.env` that changes behavior must also be added to the template.
- A change to the container options is made in the script, by the developer or with the developer's approval.
