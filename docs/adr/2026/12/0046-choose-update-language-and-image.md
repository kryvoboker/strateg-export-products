[Back to ADR index](../../README.md) · [Documentation index](../../../README.md)

# 0046. An Update Can Name One Language and One Image

- **Date:** 2026-12-29
- **Status:** Accepted
- **Related work:** Beads `strateg-export-products-e4a`

## Context

A row of an update file changed the texts of a product in every language and sent all of them to the shop, although import files already have a language column. The product page and the catalog had no choice of the language either, so correcting one language overwrote the others in the shop.

A row always changed the first image of the product, so a file could not change the second one. The page sent the whole list of images.

## Decision

### Languages

- `Shop Language Code` or `Language Code` in the sheet `Description` names the language of a file row. Without a code the row changes the default language of the shop. An unknown or inactive code fails the row.
- The product page and both catalog actions offer the active languages of the shops, all selected at first. The page still saves all languages locally; the choice only limits what is sent.
- The chosen languages are stored as codes in `update_scope.touched_rows.Description` of the update item, because the same language has another ID in each shop. An item without this key sends all languages, so older items keep their effect.
- The request holds only the chosen languages. The shop leaves the others as they are.
- The shop deletes a text in all its languages. Deleting it in some of them is therefore sent as an empty text, and the name cannot be deleted in only some languages.
- The languages are checked before the backup request, so a wrong choice sends nothing to the shop.

### Images

- `Current Image` in the sheet `Image` names the image of a file row by its path. `Image` then replaces it, `x` deletes it, and `Sort Order` alone moves it. All other images stay.
- Without a current image a path is added to the product. `x` or a lone `Sort Order` without a current image fails the row, and so does a path that the product does not have.
- The product page offers the images of the form, none selected at first. Nothing selected sends the whole list, as before. The catalog has no image choice.
- The selected paths are stored in `update_scope.touched_rows.Image`. The request then lists single images: Update removes nothing, and Delete removes the selected images only in the shop.
- The paths are checked against the saved product. A renamed image stops the update with a message, because the page does not know which old path was meant.
- The path is the key because the shop knows an image only by its path. Local IDs mean nothing to the author of a file.

## Alternatives Considered

- **Without a code, change all languages as before:** one text would still overwrite the translations. Rejected by the developer.
- **Without a current image, change the first image as before:** the author of the file does not see which image that is. Rejected by the developer.
- **Name an image by its order:** several images can have the same order. Rejected.
- **Store language IDs:** a prepared row can be sent to several shops, and each has its own IDs. Rejected.
- **A new mode in the shop API:** the shop already keeps the languages that a request does not name. Not needed.

## Consequences

- Older files without a language column now change only the default language, without a message.
- Older files without `Current Image` now add their image instead of changing the first one, and a row with only `Sort Order` fails.
- The queue workers must be restarted with the release: an old worker ignores the choice and sends all languages.
- Attributes and SEO URLs have no language choice.

## See Also

- [Product data workflows](../../../product-data-workflows.md#update-products) — the rules for files.
- [Products](../../../product-resource.md#api-update-settings) — the choice on the page and in the catalog.
- [ADR 0044](0044-send-every-update-file-row.md) — every row of a file is an update of its own.
