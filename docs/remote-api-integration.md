[← Product Catalog](product-resource.md) · [Back to README](../README.md) · [OpenCart API Token Lifecycle →](opencart-api-token-lifecycle.md)

# Remote API Integration

This page explains how the outbound integration with remote shops is configured. The application has no inbound API (see [API reference](api.md)); the Swagger-readable outbound contract is in [openapi.yaml](openapi.yaml).

## Remote request prerequisites

Before export, update, delete, or remote restore, the workflow needs:

- an active shop with `base_url` or `api_url`;
- the matching endpoint field in the shop record or operation options;
- credentials accepted by the remote shop;
- a local `spme_product_shop` binding; and
- an `external_product_id` for update, delete, and restore.

The default client sends form-encoded `POST` requests. A configured `api_token` is sent as a bearer token; optional `api_header_name` and `api_header_value` are also supported. The timeout is configurable through `options.api_timeout` and defaults to 30 seconds, with a minimum of 5 seconds.

## Remote operations

| Operation                              | Endpoint source                                                                         | Payload builder or job                                           | Success requirement                                             |
|----------------------------------------|-----------------------------------------------------------------------------------------|------------------------------------------------------------------|-----------------------------------------------------------------|
| Authentication for OpenCart-like shops | `part_api_url_login`                                                                    | `InteractsWithShopApi`                                           | Response contains `api_token`                                   |
| Export                                 | `product_export_endpoint` or `part_api_url_export_prods`                                | `ProcessProductExportItemJob` and `ProductPayloadBuilderService` | Response contains an external product ID                        |
| Update                                 | `product_update_endpoint`, `part_api_url_update_prods`, or the export endpoint fallback | `ProcessProductUpdateItemJob`                                    | Successful HTTP response                                        |
| Backup before update/delete            | `product_backup_endpoint` or `part_api_url_backup_prods`                                | Update/delete item jobs                                          | Successful backup response is persisted as an external snapshot |
| Delete                                 | `product_delete_endpoint` or `part_api_url_delete_prods`                                | `ProcessProductDeleteItemJob`                                    | Successful HTTP response                                        |
| Restore                                | `product_restore_endpoint` or `part_api_url_restore_prods`                              | `ProcessCatalogProductRestoreItemJob`                            | Successful HTTP response                                        |

The update job takes the first filled value in this order ([ADR 0018](adr/2026/12/0018-update-url-source-order.md)):

1. `product_update_endpoint` in options (default shops only);
2. `part_api_url_update_prods` in options;
3. the shop field `part_api_url_update_prods`;
4. the shop field `part_api_url_export_prods`.

The update and delete jobs take the backup URL in this order ([ADR 0019](adr/2026/12/0019-backup-url-shop-column.md)):

1. `product_backup_endpoint` in options (default shops only);
2. `part_api_url_backup_prods` in options;
3. the shop field `part_api_url_backup_prods`.

Without a backup URL an update or delete item fails before any request. The item also fails, and stores no backup, when the returned product ID differs from the `external_product_id` of the binding. The shop must implement the route: `dev.strateg.ua` has `api/product/import` and, on the branch `feat/shop-product-lifecycle-api`, `api/product/backup`, `api/product/update`, `api/product/restore` and `api/product/delete`. Its delete is physical and keeps orders and statistics.

An update request names the fields to change in `update_directives[Sheet][field][action]` (`set` or `delete`); values come from the payload. Each changed list also needs `update_scopes[Sheet]`: `mode` is `replace` (the shop list becomes the payload list) or `rows` (the payload list has only the rows to write, `removed` has the rows to take away, all other rows stay). See [ADR 0020](adr/2026/12/0020-point-product-updates.md).

A restore request returns `snapshot_version`, `snapshot` and `snapshot_sha256` exactly as the backup response had them. A backup without these fields is sent in the older form, as `backup_payload` with the full local product. See [ADR 0021](adr/2026/12/0021-restore-sends-shop-snapshot.md).

For OpenCart-like shops, item jobs reuse the saved session token, obtain one when absent, and refresh and retry once when the response indicates an invalid token. A cache lock coordinates refreshes per shop. Responses containing a non-empty `error` or `warning` are treated as failures even when the HTTP status is successful. See [OpenCart API Token Lifecycle](opencart-api-token-lifecycle.md) for the authentication and retry details.

## Payload identity and scope

Remote product operations are scoped by both `product_id` and `shop_id`. The payload builder filters shop-scoped categories, attributes, manufacturer, brand, descriptions, and language rows for the selected shop. The remote product identifier is read from the product/shop binding rather than guessed from model or EAN.

## Failure handling

Non-successful responses, missing endpoint configuration, invalid URLs, missing credentials, missing product bindings, and missing response identifiers are converted into failed item records. Jobs retain a truncated response body or error message for operator diagnostics and synchronize the parent batch status.

## OpenAPI limitations

The specification documents the logical operations implemented by the application. Map its logical paths to each shop's configured endpoint fields. Remote shops may require additional fields or return different response shapes, so verify the document against the contract of each configured shop before using it as a client-generation source.

## See Also

- [Product Data Workflows](product-data-workflows.md) — lifecycle and prerequisites.
- [Stores](shop-resource.md) — shop endpoint configuration.
- [Product Updates](product-update-batch-resource.md) — update inputs and queue actions.