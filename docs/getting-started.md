[← Setup and Operations](setup/README.md) · [Back to README](../README.md) · [Architecture →](ARCHITECTURE.md)

# Getting Started

## Requirements

- Docker Compose.
- GNU Make.
- Access to the local domain configured in `.docker/dev/docker-compose.yml`.

## Start the Development Environment

Run from the repository root:

    make build-dev
    make up-dev

`make build-dev` builds local images; `make up-dev` starts PHP-FPM, Nginx, PostgreSQL, and cron (services are listed in [Deployment](deployment.md)). If images already exist, run only `make up-dev`.

## Check the Status

    docker compose -f .docker/dev/docker-compose.yml ps

PHP-FPM, Nginx, and cron should be Up; PostgreSQL should pass its health check (`pg_isready`).

## Application Commands

[Setup and Operations](setup/README.md#environment) gives the command prefix for the PHP container; [Testing](testing.md) covers tests.

The developer builds frontend assets on the host: `make vite` starts the Vite dev server, `make vite-build` makes a production build.

## Stop the Environment

    make down-dev

## Next Steps

Configure the environment and stores using [Configuration](configuration.md), then read [Architecture](ARCHITECTURE.md).

## See Also

- [Configuration](configuration.md) — environment and store settings.
- [Architecture](ARCHITECTURE.md) — modules and queues.
