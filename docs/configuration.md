[← Architecture](ARCHITECTURE.md) · [Back to README](../README.md) · [Deployment →](deployment.md)

# Configuration

## Environment Files

Development Docker configuration is stored in .docker/dev/env/. The .docker/dev/docker-compose.yml file loads shared and PostgreSQL variables into containers.

The Laravel application is located in app-code/app. Its standard Laravel settings (.env and config/*.php) are applied inside PHP-FPM.

Do not add passwords, API tokens, or other secrets to documentation or Git. Use container environment values for database access.

## Stores

Configure a store in the administration panel through the Shops resource. Fields are described in [Stores](shop-resource.md); endpoint resolution, credentials, and timeouts in [Remote API Integration](remote-api-integration.md). The external product identifier is stored separately for each product-to-store relationship.

## Languages

Create store languages through Store Languages. Each store must have one default language. Language records are used for descriptions, attributes, and SEO URLs.

## Queues and Background Tasks

Import, binding, export, update, deletion, and restoration run as queued jobs.

| Setting            | Value                                                                                               |
|--------------------|-----------------------------------------------------------------------------------------------------|
| Queue driver       | `QUEUE_CONNECTION`, default `database`                                                              |
| Queue database     | `DB_QUEUE_CONNECTION`, default empty: the database of the application. Keep it so: an update, delete or restore item, or an import row with its binding to a shop, is saved in one transaction with its job ([ADR 0034](adr/2026/12/0034-finish-stopped-restores.md), [ADR 0035](adr/2026/12/0035-finish-stopped-product-jobs.md)) |
| Cache store        | `CACHE_STORE`, default `database`; the dev stack sets `redis` (see [Cache and Locks](#cache-and-locks)) |
| Worker             | The `cron` container runs `php artisan schedule:run` every minute                                   |
| Scheduled command  | `ProcessQueueOnceCommand` (`app:process-queue-once-command`) runs `queue:work` once and exits       |
| Overlap protection | `withoutOverlapping(181)` prevents a second worker from starting for up to 181 minutes              |
| Stale export recovery | `RecoverStaleProductExportsCommand` runs every minute (`withoutOverlapping(5)`); see [ADR 0003](adr/2026/10/0003-recover-stale-product-export-status.md) |

No separate queue worker container is defined in `.docker/dev/docker-compose.yml`; jobs start within a minute after dispatch while the `cron` container is running.

Check batch and item statuses in the administration panel. External API errors are stored at operation level so the operation can be retried.

## Cache and Locks

The dev stack keeps cache entries and locks (shop session-token lock, product-family binding lock, scheduler `withoutOverlapping` mutexes) in the Redis service `dev-strateg-export-products-redis` ([ADR 0007](adr/2026/12/0007-redis-cache-and-lock-store.md)). Without these variables the application falls back to the `database` store (`cache` and `cache_locks` tables).

| Variable (`.docker/dev/env/.env`) | Dev value | Meaning |
|---|---|---|
| `CACHE_STORE` | `redis` | Cache and lock store |
| `REDIS_HOST` | `dev-strateg-export-products-redis` | Service name on `dev-strateg-export-products-net` |
| `REDIS_PORT` | `6379` | Port inside the network; the host reaches Redis at `127.0.0.1:3344` |
| `REDIS_USERNAME`, `REDIS_PASSWORD` | the dev user of `.docker/dev/redis/redis.conf` | The `default` user is off; never commit or print the values |
| `REDIS_DB` | `0` | Locks (the `redis` store's lock connection is `default`) |
| `REDIS_CACHE_DB` | `1` | Cache entries; `cache:clear` flushes only this database |

Agent worktrees have their own Redis ([Setup](setup/README.md#worktrees)). Redis keeps no data on disk: every restart empties it. Switching the store follows [Deployment](deployment.md#redis-cache-and-lock-store).

## Mail

The dev stack sends mail to the Mailpit service `dev-strateg-export-products-mailpit` ([ADR 0009](adr/2026/12/0009-mailpit-dev-mail.md)). Without these variables the application uses the `log` mailer.

| Variable (`.docker/dev/env/.env`) | Dev value | Meaning |
|---|---|---|
| `MAIL_MAILER` | `smtp` | Send over SMTP; `log` is the rollback |
| `MAIL_HOST` | `dev-strateg-export-products-mailpit` | Service name on `dev-strateg-export-products-net` |
| `MAIL_PORT` | `1025` | Mailpit SMTP port; no `MAIL_USERNAME`/`MAIL_PASSWORD` |

- **Reading mail.** The developer opens `http://mailpit.dev.strateg-export-products.com` (through Traefik; the host name is in `/etc/hosts`). The API searches by recipient: `http://mailpit.dev.strateg-export-products.com/api/v1/search?query=to:<address>`. AI agents read it only with `agent web-get <url>`: the command guard blocks `curl` to the container name `dev-strateg-export-products-mailpit:8025`, while the Traefik host name maps to loopback and is allowed.
- **No relay.** Mailpit only stores mail; no message reaches a real mailbox. No host port is published.
- **Temporary.** Mail lives on a tmpfs, at most 500 messages (oldest dropped first); every restart empties the store.

## See Also

- [Getting Started](getting-started.md) — start the containers.
- [Stores](shop-resource.md) — store resource fields.
- [Store Languages](shop-language-resource.md) — configure languages.