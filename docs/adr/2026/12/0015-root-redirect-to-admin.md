[Back to ADR index](../../README.md) · [Documentation index](../../../README.md)

# 0015. Redirect the Root Page to the Admin Panel

- **Date:** 2026-12-23
- **Status:** Accepted
- **Related work:** Beads `strateg-export-products-3m3`

## Context

`/` showed the Laravel starter page. Its view loaded `resources/css/app.css` and `resources/js/app.js` through `@vite`, but commit `6ee1894` removed both files and `vite.config.ts` builds only the Filament theme. With a build manifest present, every request to `/` ended in HTTP 500. The application has no public pages: the admin panel at `/opa-chirik` is its only interface.

## Decision

`routes/web.php` redirects `/` to `/opa-chirik` with HTTP 302, and `welcome.blade.php` is removed. Guests then reach the Filament login through the panel's own middleware.

## Alternatives Considered

- **Remove only the `@vite` call:** fixes the error but keeps a starter page that nobody uses. Rejected.
- **Permanent redirect (301):** browsers cache it, which makes a later page at `/` hard to introduce. Rejected.

## Consequences

- `/` reveals the address of the admin panel to anyone who opens it. Access still requires a login.
- The path is written in `routes/web.php` and in `OpaChirikPanelProvider`; change both together. `Tests\Feature\ExampleTest` checks the redirect.

## See Also

- [API reference](../../../api.md) — inbound routes.
