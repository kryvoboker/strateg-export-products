# Strateg Export Products

> An administration system for preparing a product catalog and synchronizing products with online stores.

The project imports products from Excel, Google Sheets, and the administration panel, normalizes the catalog in PostgreSQL, links products to stores, and performs export, update, deletion, and restoration through store APIs.

## Quick Start

    make build-dev
    make up-dev

Open the administration panel at `http://dev.strateg-export-products.com/opa-chirik` (the host is set by the Traefik rule in `.docker/dev/docker-compose.yml`). Stop the containers with `make down-dev`.

## Example workflow

1. Create a Product Import batch from an Excel file or Google Sheets URL.
2. Wait for normalization, then bind successful products to a store.
3. Export the bound products and use the saved external IDs for later updates, deletion, or restore.

## Features

- Import products from Excel, Google Sheets, and manual entries.
- Manage products, categories, attributes, brands, and manufacturers.
- Link product families to multiple stores.
- Queue-based bulk export, update, deletion, and restoration.
- Multilingual store descriptions and SEO URLs.
- Integration with OpenCart-like and configurable external APIs.

## Documentation

| Section | Description |
|---|---|
| [Documentation Index](docs/README.md) | Every page, by topic |
| [Setup and Operations](docs/setup/README.md) | Environment and required tool checks |
| [Getting Started](docs/getting-started.md) | Requirements, startup, and environment checks |
| [Architecture](docs/ARCHITECTURE.md) | Modules, boundaries, and data flow |
| [Testing](docs/testing.md) | Suites, static analysis, and limits |

## License

The project is distributed under the MIT license.