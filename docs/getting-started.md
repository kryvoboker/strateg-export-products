[← Setup and Operations](setup/README.md) · [Back to README](../README.md) · [Architecture →](ARCHITECTURE.md)

# Getting Started

## Requirements

- Docker Compose.
- GNU Make.
- Access to the local domain configured in `.docker/dev/docker-compose.yml`.

The application runs in Docker containers with PHP 8.5, Laravel 13, Filament 5, Livewire 4, and PostgreSQL 18.

## Start the Development Environment

Run from the repository root:

    make build-dev
    make up-dev

`make build-dev` builds local images; `make up-dev` starts PHP-FPM, Nginx, PostgreSQL, and cron (services are listed in [Deployment](deployment.md)). If images already exist, run only `make up-dev`.

## Check the Status

    docker compose -f .docker/dev/docker-compose.yml ps

PHP-FPM, Nginx, and cron should be Up; PostgreSQL should pass its health check (`pg_isready`).

## Application Commands

Run Artisan commands inside the PHP-FPM container:

    docker compose -f .docker/dev/docker-compose.yml exec -T dev-strateg-export-products-php-fpm php artisan route:list

Tests and their limits are described in [Testing](testing.md).

## Stop the Environment

    make down-dev

## Next Steps

Configure the environment and stores using [Configuration](configuration.md), then read [Architecture](ARCHITECTURE.md).

## See Also

- [Configuration](configuration.md) — environment and store settings.
- [Architecture](ARCHITECTURE.md) — modules and queues.
