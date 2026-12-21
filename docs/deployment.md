[← Configuration](configuration.md) · [Back to README](../README.md) · [Testing →](testing.md)

# Deployment

## Development Stack

Docker Compose file: `.docker/dev/docker-compose.yml`. Services:

| Service        | Container                                  | Role                                          |
|----------------|--------------------------------------------|-----------------------------------------------|
| PHP-FPM        | `dev-strateg-export-products-php-fpm`      | Laravel application                           |
| Cron           | `dev-strateg-export-products-cron`         | Runs `schedule:run` every minute (queue worker) |
| Nginx          | `dev-strateg-export-products-nginx`        | Web server behind Traefik (`dev.strateg-export-products.com`) |
| PostgreSQL     | `dev-strateg-export-products-postgresql`   | Database, host port `3343`                    |
| Redis          | `dev-strateg-export-products-redis`        | Cache and locks, no persistence, host port `127.0.0.1:3344` |
| Mailpit        | `dev-strateg-export-products-mailpit`      | Dev-only mail catcher, no relay, no host port, UI through Traefik (`mailpit.dev.strateg-export-products.com`), [ADR 0009](adr/2026/12/0009-mailpit-dev-mail.md) |

Commands: `make build-dev`, `make up-dev`, `make down-dev`, `make restart-dev`, `make rebuild-dev`.

### Redis Cache and Lock Store

[ADR 0007](adr/2026/12/0007-redis-cache-and-lock-store.md). `dev-strateg-export-products-redis` is built from `.docker/dev/redis/` and reads the git-ignored `.docker/dev/redis/redis.conf` (copy of `redis.conf.example` with real passwords). It runs with a read-only root filesystem, logs to `docker logs`, and keeps no data: `save ""`, `appendonly no`, `dir /tmp` on a tmpfs, no volume. The port is published on `127.0.0.1:3344` only; a production Redis publishes no port.

`php-fpm` and `cron` start after Redis is healthy and Compose restarts them when Redis is restarted through Compose. **Never restart Redis alone while `cron` runs** (for example `docker restart dev-strateg-export-products-redis`): the scheduler mutex and other locks vanish while the worker keeps running. Use `docker compose -f .docker/dev/docker-compose.yml restart dev-strateg-export-products-redis` or restart the whole stack.

**Switchover from `database` to `redis`:**

1. Preflight (read-only): no `queue:work` process in `docker exec dev-strateg-export-products-cron ps`; no row in `jobs` with `reserved_at` set; no `processing` row in the `spme_*_batches` / `spme_*_items` tables. Waiting, unreserved jobs are fine.
2. Drain: start no new admin operations and repeat the preflight until it is clean; the worker exits by itself (`--stop-when-empty`).
3. While `CACHE_STORE` is still `database`, in `php-fpm`: `php artisan schedule:clear-cache`, then `php artisan cache:clear database`.
4. `make down-dev`; create `.docker/dev/redis/redis.conf` and set the `REDIS_*` variables and `CACHE_STORE=redis` ([Configuration](configuration.md#cache-and-locks)); `make build-dev`; `make up-dev`.
5. Check: Redis `healthy`, `php -m` lists `redis`, `config('cache.default')` is `redis` in `php-fpm` and `cron`, waiting jobs are processed.

**Rollback to `database`:** steps 1–2; then, while the stack still runs on Redis, `php artisan schedule:clear-cache` and `php artisan cache:clear redis`; then set `CACHE_STORE=database` and restart the stack.

## Production

The `Makefile` defines `up-prod`, `down-prod`, `build-prod`, `restart-prod`, and `rebuild-prod` against `.docker/prod/docker-compose.yml`. That file is not in the repository, so these targets do not work as shipped. Add the production compose configuration before relying on them.

## Release Flow

There is no automated release pipeline in the repository. Before a release:

1. Review `git status` and the diff for secrets (see [Security](SECURITY.md)).
2. Install dependencies and build assets (`composer install`, `npm run build`) — done by the developer.
3. Run database migrations (`php artisan migrate`) in the PHP container after reviewing them.
4. Confirm the `cron` container is running so queued jobs are processed.
5. Check batch and item statuses in the administration panel after the first operations.

`.rsyncignore` lists paths excluded when files are synchronized to a server (VCS data, `.env` files, caches, logs, `graphify-out/`).

Do not deploy without explicit authorization.

## See Also

- [Getting Started](getting-started.md) — local startup.
- [Configuration](configuration.md) — environment and queues.
- [Security](SECURITY.md) — pre-release checklist.
