[Back to ADR index](../../README.md) · [Documentation index](../../../README.md)

# 0019. Shop Column for the Product Backup URL

- **Date:** 2026-12-23
- **Status:** Accepted
- **Related work:** Beads `strateg-export-products-44u`; [ADR 0018](0018-update-url-source-order.md)

## Context

Product update and delete request a remote backup before the main request. The backup URL was read only from `shops.options`, where it had to be typed as a key of the generic options field. The admin form did not name it, so both dev shops had none and every update and delete item failed.

## Decision

Add the nullable column `shops.part_api_url_backup_prods` and a field for it in the admin shop form. The update and delete jobs take the first filled value in this order:

1. `product_backup_endpoint` in options (default shops only, as before);
2. `part_api_url_backup_prods` in options;
3. the column `part_api_url_backup_prods`.

The field is optional: a shop that is only exported to does not need it.

## Alternatives Considered

- **Named form field stored in options:** needs no migration, but differs from the other URL fields and shares one JSON value with the session token that jobs rewrite. Rejected.
- **Column before options:** changes the result for shops that already set the URL in options. Rejected.
- **Update and delete without a backup:** a deleted product could not be restored. Rejected.

## Consequences

- The migration must run before the new code is used: saving a shop writes the new column.
- URLs already stored in options keep working and win over the field.
- The field alone does not make update and delete work. The source of `dev.strateg.ua` has no `backup`, `update`, `delete` or `restore` route; they are separate work.

## See Also

- [Remote API Integration](../../../remote-api-integration.md) — endpoint sources of every operation.
- [Stores](../../../shop-resource.md) — shop form fields.
