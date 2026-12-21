[Back to ADR index](../../README.md) · [Documentation index](../../../README.md)

# 0009. Mailpit as the Dev Mail Catcher

- **Date:** 2026-12-21
- **Status:** Accepted
- **Decided by:** the developer, 2026-12-21 (a minimal mail catcher now, as a prerequisite of agent slots; UI host `mailpit.dev.strateg-export-products.com` through Traefik, added to `/etc/hosts` by the developer)
- **Related work:** Beads `strateg-export-products-6vt.2` (epic `strateg-export-products-6vt`), OpenSpec change `add-mailpit-dev-mail`; [ADR 0005](0005-subagent-orchestration-bindings.md), [ADR 0007](0007-redis-cache-and-lock-store.md)

## Context

Agent slots (ADR 0005) each get a mail address `agent-<n>@agents.test`, and a slice that sends mail must be able to read what it sent. The dev stack had no mail service: `config/mail.php` defaults to the `log` mailer, and its `smtp` mailer reads `MAIL_HOST` and `MAIL_PORT`. The application itself sends almost no mail today. The neighbouring project `dev.strateg.ua` runs its own Mailpit (`axllent/mailpit:v1.34.1`) with an unprivileged user, tmpfs storage, `MP_MAX_MESSAGES=500` and Traefik labels.

Mailpit behaviour was checked in its documentation through Context7 (`/axllent/mailpit`): without `MP_DATABASE` the store is a temporary file; without `MP_SMTP_RELAY_*` or a relay config the SMTP server only stores mail; `GET /api/v1/search?query=to:<address>` filters by recipient.

## Decision

- **Service.** `dev-strateg-export-products-mailpit`, built from `.docker/dev/mailpit/Dockerfile` (`axllent/mailpit:v1.34.1`, `TZ=Europe/Kyiv`, unprivileged user from the `UID`/`GID`/`USERNAME` build args). SMTP on port `1025`, UI and API on port `8025`.
- **Storage.** No `MP_DATABASE`; `/tmp` is a 256 MB tmpfs; `MP_MAX_MESSAGES=500` drops the oldest messages first. Every restart starts empty. The container is `read_only: true` with the same hardening as Redis (ADR 0007).
- **No relay, no host port.** No `MP_SMTP_RELAY_*` variable and no `ports:` entry. Mail never leaves the machine.
- **Networks.** `dev-strateg-export-products-net` for SMTP from `php-fpm` and `cron`; `traefik-network` for the UI at `http://mailpit.dev.strateg-export-products.com` (label `traefik.docker.network=traefik-network`). Attaching it to the agents' internal network is task `strateg-export-products-6vt.3`.
- **No `depends_on`.** `php-fpm` and `cron` start without the catcher; only a send fails while it is stopped.
- **Selection in the environment.** The developer sets `MAIL_MAILER=smtp`, `MAIL_HOST=dev-strateg-export-products-mailpit`, `MAIL_PORT=1025` in `.docker/dev/env/.env`, without `MAIL_USERNAME`/`MAIL_PASSWORD`. No application code or config changes; rollback is `MAIL_MAILER=log`.
- **Reading mail.** Agents search their own address through the API at the Traefik host with `agent web-get` (`/api/v1/search?query=to:agent-<n>@agents.test`); the command guard blocks `curl` to the container name. The developer uses the UI.

## Alternatives Considered

- **Reuse `dev-strateg-mailpit` of `dev.strateg.ua`:** couples two projects' lifecycles and mixes their mail in one mailbox. Rejected.
- **The bare upstream image in Compose:** runs as root and differs from the other services. Rejected.
- **A persistent `MP_DATABASE` volume:** mail is a test artifact; an empty store after a restart is wanted. Rejected.
- **`depends_on` with a health check from `php-fpm` and `cron`:** ties app start to a test tool. Rejected.
- **A `sendmail` binary in the PHP images** (as `dev.strateg.ua` does): the application sends over SMTP. Rejected.

## Consequences

- With `MAIL_MAILER=smtp`, mail from the web and scheduler runtimes lands in the catcher; nothing reaches a real mailbox.
- The mailbox is shared: any client of the API can read or delete any message. Briefs tell agents to search only their own address; acceptable on a dev stand without real data.
- A stopped catcher makes sends fail until it is back (`restart: unless-stopped`) or the developer switches to `log`.
- PHPUnit keeps the `array` mailer (ADR 0006); the catcher is verified by manual sends, not by the suite.
- Production mail is unaffected.
