[← Testing](testing.md) · [Back to README](../README.md) · [Helper Functions →](helpers.md)

# API Reference

## Inbound Routes

The application does not expose an integration API. It has no `routes/api.php`; `app-code/app/routes/web.php` contains only the redirect from `/` to the admin panel, and the administration panel is a Filament panel with login.

| Surface         | Path                                | Authentication                |
|-----------------|-------------------------------------|-------------------------------|
| Admin panel     | `/opa-chirik`                       | Filament login (users table)  |
| Root page       | `/` (redirects to `/opa-chirik`)    | None                          |

## Outbound Integration

The application is an API client of external shops. Endpoint paths, credentials, and the OpenCart session token are configured per shop:

- [Remote API Integration](remote-api-integration.md) — shop fields, endpoint resolution, implemented operations, and failure handling.
- [OpenCart API Token Lifecycle](opencart-api-token-lifecycle.md) — login, reuse, and refresh.
- [OpenAPI specification](openapi.yaml) — logical operation contract. The remote shop's real contract remains authoritative.

## See Also

- [Configuration](configuration.md) — store settings.
- [Stores](shop-resource.md) — the Shops resource.
- [Security](SECURITY.md) — credential handling.
