[← Helper Functions](helpers.md) · [Back to README](../README.md) · [Product Data Workflows →](product-data-workflows.md)

# Supports Services

This reference covers every public method declared under `app-code/app/app/Supports/Services`. Global functions are in [Helper Functions](helpers.md).

## Scope

- Only public service methods are documented as application-facing entry points.
- Protected and private implementation details are intentionally omitted.

## Public service methods

### AiPromptHasherService

File: app-code/app/app/Supports/Services/Ai/AiPromptHasherService.php

| Method    | Responsibility                                |
|-----------|-----------------------------------------------|
| normalize | Normalizes text before hashing or comparison. |
| hash      | Creates a stable prompt hash.                 |

### AiTranslationPromptBuilderService

File: app-code/app/app/Supports/Services/Ai/AiTranslationPromptBuilderService.php

| Method               | Responsibility                                               |
|----------------------|--------------------------------------------------------------|
| buildTranslatePrompt | Builds a translation prompt for source and target languages. |

### AiTranslationService

File: app-code/app/app/Supports/Services/Ai/AiTranslationService.php

| Method                  | Responsibility                    |
|-------------------------|-----------------------------------|
| __construct             | Injects required collaborators.   |
| attributeName           | Handles attribute name.           |
| categoryName            | Handles category name.            |
| attributeDescription    | Handles attribute description.    |
| categoryDescription     | Handles category description.     |
| brandName               | Handles brand name.               |
| brandDescription        | Handles brand description.        |
| manufacturerName        | Handles manufacturer name.        |
| manufacturerDescription | Handles manufacturer description. |
| productName             | Handles product name.             |
| productDescription      | Handles product description.      |
| productAttributeText    | Handles product attribute text.   |

### OpenAiRateLimiterService

File: app-code/app/app/Supports/Services/Ai/OpenAiRateLimiterService.php

| Method   | Responsibility                               |
|----------|----------------------------------------------|
| throttle | Applies the external translation rate limit. |

### ProductBackupPayloadRestoreService

File: app-code/app/app/Supports/Services/Products/Backup/ProductBackupPayloadRestoreService.php

| Method                 | Responsibility                                          |
|------------------------|---------------------------------------------------------|
| applySnapshotToProduct | Applies a validated backup snapshot to a local product. |

### ProductBackupRestoreService

File: app-code/app/app/Supports/Services/Products/ProductBackupRestoreService.php

| Method                                           | Responsibility                                                  |
|--------------------------------------------------|-----------------------------------------------------------------|
| hasValidLatestLocalSnapshotForProduct            | Checks whether valid latest local snapshot for product.         |
| resolveLatestValidLocalSnapshotForProduct        | Resolves latest valid local snapshot for product.               |
| isBackupPayloadValid                             | Checks whether backup payload valid.                            |
| isExternalBackupPayloadValid                     | Checks whether external backup payload valid.                   |
| hasValidLatestExternalSnapshotForProductShop     | Checks whether valid latest external snapshot for product shop. |
| resolveLatestValidExternalSnapshotForProductShop | Resolves latest valid external snapshot for product shop.       |
| restoreLatestSnapshotForProduct                  | Handles restore latest snapshot for product.                    |
| restoreFromBackup                                | Handles restore from backup.                                    |

### ProductDeleteQueueService

File: app-code/app/app/Supports/Services/Products/ProductDeleteQueueService.php

| Method                       | Responsibility                       |
|------------------------------|--------------------------------------|
| queueForDeleteBatches        | Queues for delete batches.           |
| retryFailedForDeleteBatches  | Retries failed for delete batches.   |
| queueForDeleteItems          | Queues for delete items.             |
| retryFailedForDeleteItems    | Retries failed for delete items.     |
| queueForProductIdsAndShopIds | Queues for product ids and shop ids. |
| queueSingleProductShopDelete | Queues single product shop delete.   |
| queueDeleteItem              | Queues delete item.                  |
| syncBatchStatusByItems       | Synchronizes batch status by items.  |

### ProductShopBindingService

File: app-code/app/app/Supports/Services/Products/ProductShopBindingService.php

| Method                                    | Responsibility                                          |
|-------------------------------------------|---------------------------------------------------------|
| bindProductToShopAndReturnTargetProduct   | Handles bind product to shop and return target product. |
| bindProductToShopsAndReturnTargets        | Handles bind product to shops and return targets.       |
| bindProductsToShops                       | Handles bind products to shops.                         |
| applyDefaultLanguageToProductTranslations | Handles apply default language to product translations. |
| synchronizeProductTranslations            | Synchronizes product translations.              |
| synchronizeProductTranslationsForShop     | Synchronizes product translations for shop.     |

### DeSeoSlugService

File: app-code/app/app/Supports/Services/SeoSlug/DeSeoSlugService.php

| Method | Responsibility                       |
|--------|--------------------------------------|
| make   | Builds a language-specific SEO slug. |

### DefaultSeoSlugService

File: app-code/app/app/Supports/Services/SeoSlug/DefaultSeoSlugService.php

| Method | Responsibility                       |
|--------|--------------------------------------|
| make   | Builds a language-specific SEO slug. |

### EnSeoSlugService

File: app-code/app/app/Supports/Services/SeoSlug/EnSeoSlugService.php

| Method | Responsibility                       |
|--------|--------------------------------------|
| make   | Builds a language-specific SEO slug. |

### ProductSeoKeywordService

File: app-code/app/app/Supports/Services/SeoSlug/ProductSeoKeywordService.php

| Method | Responsibility                       |
|--------|--------------------------------------|
| make   | Builds a language-specific SEO slug. |

### RuSeoSlugService

File: app-code/app/app/Supports/Services/SeoSlug/RuSeoSlugService.php

| Method | Responsibility                       |
|--------|--------------------------------------|
| make   | Builds a language-specific SEO slug. |

### UaSeoSlugService

File: app-code/app/app/Supports/Services/SeoSlug/UaSeoSlugService.php

| Method | Responsibility                       |
|--------|--------------------------------------|
| make   | Builds a language-specific SEO slug. |

### AttributeDescriptionAiTranslatorService

File: app-code/app/app/Supports/Services/Translations/Attribute/AttributeDescriptionAiTranslatorService.php

| Method      | Responsibility                  |
|-------------|---------------------------------|
| __construct | Injects required collaborators. |

### AttributeNameAiTranslatorService

File: app-code/app/app/Supports/Services/Translations/Attribute/AttributeNameAiTranslatorService.php

| Method      | Responsibility                  |
|-------------|---------------------------------|
| __construct | Injects required collaborators. |

### BrandDescriptionAiTranslatorService

File: app-code/app/app/Supports/Services/Translations/Brand/BrandDescriptionAiTranslatorService.php

| Method      | Responsibility                  |
|-------------|---------------------------------|
| __construct | Injects required collaborators. |

### BrandNameAiTranslatorService

File: app-code/app/app/Supports/Services/Translations/Brand/BrandNameAiTranslatorService.php

| Method      | Responsibility                  |
|-------------|---------------------------------|
| __construct | Injects required collaborators. |

### CategoryDescriptionAiTranslatorService

File: app-code/app/app/Supports/Services/Translations/Category/CategoryDescriptionAiTranslatorService.php

| Method      | Responsibility                  |
|-------------|---------------------------------|
| __construct | Injects required collaborators. |

### CategoryNameAiTranslatorService

File: app-code/app/app/Supports/Services/Translations/Category/CategoryNameAiTranslatorService.php

| Method      | Responsibility                  |
|-------------|---------------------------------|
| __construct | Injects required collaborators. |

### ManufacturerDescriptionAiTranslatorService

File: app-code/app/app/Supports/Services/Translations/Manufacturer/ManufacturerDescriptionAiTranslatorService.php

| Method      | Responsibility                  |
|-------------|---------------------------------|
| __construct | Injects required collaborators. |

### ManufacturerNameAiTranslatorService

File: app-code/app/app/Supports/Services/Translations/Manufacturer/ManufacturerNameAiTranslatorService.php

| Method      | Responsibility                  |
|-------------|---------------------------------|
| __construct | Injects required collaborators. |

### ProductAttributeTextAiTranslatorService

File: app-code/app/app/Supports/Services/Translations/Product/ProductAttributeTextAiTranslatorService.php

| Method      | Responsibility                  |
|-------------|---------------------------------|
| __construct | Injects required collaborators. |

### ProductDescriptionAiTranslatorService

File: app-code/app/app/Supports/Services/Translations/Product/ProductDescriptionAiTranslatorService.php

| Method      | Responsibility                  |
|-------------|---------------------------------|
| __construct | Injects required collaborators. |

### ProductImportPayloadTranslationService

File: app-code/app/app/Supports/Services/Translations/Product/ProductImportPayloadTranslationService.php

| Method                         | Responsibility                                       |
|--------------------------------|------------------------------------------------------|
| __construct                    | Injects required collaborators.                      |
| translatePayloadToAllLanguages | Expands an imported payload to all active languages. |

### ProductNameAiTranslatorService

File: app-code/app/app/Supports/Services/Translations/Product/ProductNameAiTranslatorService.php

| Method      | Responsibility                  |
|-------------|---------------------------------|
| __construct | Injects required collaborators. |

## See Also

- [Architecture](ARCHITECTURE.md) — module boundaries and data flow.
- [Configuration](configuration.md) — store and queue settings.
- [Product Import](product-import-batch-resource.md) — workflows that consume these services.