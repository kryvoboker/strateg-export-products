# Graph Report - strateg-export-products  (2026-12-25)

## Corpus Check
- 399 files · ~151,120 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 35 file(s) not represented in the graph (top: (none) 19, .xml 9, .neon 5)

## Summary
- 4281 nodes · 10687 edges · 228 communities (100 shown, 128 thin omitted)
- Extraction: 97% EXTRACTED · 3% INFERRED · 0% AMBIGUOUS · INFERRED: 302 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `f29efbad`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- ProductImportItem
- TestCase
- Illuminate\Support\Str
- Filament\Schemas\Schema
- Illuminate\Bus\Queueable
- Illuminate\Database\Eloquent\Builder
- ProductShopBindingService
- Illuminate\Database\Eloquent\Relations\BelongsTo
- AttributeDescription
- ProductForm.php
- ProductShopBindingService.php
- ProductBackups
- ProcessProductImportBatchJobExcelFullCycleDuplicatesTest.php
- Illuminate\Support\Collection
- BrandResource
- ProductImportItemsRelationManager.php
- ProductUpdateBatchesStatusEnum
- ProductImportItemsRelationManager
- ProductRestoreQueueServiceTest.php
- ProductUpdateItem
- ProductDeleteResource
- ShopLanguage
- ProductDeleteItem
- Illuminate\Support\Facades\Schema
- Illuminate\Database\Schema\Blueprint
- ManufacturerResource
- ProcessProductRestoreBatchJobTest.php
- ProcessCatalogProductRestoreItemJob
- ProductsTableDeleteQueueTest.php
- ProductDeleteItemsStatusEnum
- ProductImportBatch
- HelpersTest
- UserResource
- Illuminate\Database\Eloquent\Collection
- CatalogProductActionsTest.php
- integer_value
- ProductShop
- ProductUpdateItemsRelationManager
- ProductExportItem
- ProductEditPersistenceService.php
- Category
- InteractsWithShopApiTest.php
- Shop
- InteractsWithShopApi
- ProductImportItemProductLinkingTest.php
- .buildProductsPayloadFromSheetsRowBased
- Product.php
- ProductBatchJobsErrorAuditTest
- ProcessProductImportBatchJob
- ProductUpdateBatchesTable.php
- ModelReadMethodsTest
- ProcessProductImportBatchJob.php
- Illuminate\Database\Capsule\Manager
- Illuminate\Http\Client\Response
- ProcessProductDeleteBatchJob
- Attribute
- CatalogReferenceResourcesTest
- Filament\Resources\Pages\CreateRecord
- ProductBackupRestoreService
- ProductUpdateQueueService
- Filament\Tables\Table
- User
- SdkClientGuardTest.php
- ProductEditPersistenceService
- ProcessProductUpdateItemJobTest
- ProcessProductExportItemJob
- Product
- CategoryDescription
- OpaChirikPanelProvider.php
- ProductShopBindingQueueService.php
- ProductUpdateQueueService.php
- ProductResourceOptionsService.php
- Manufacturer
- ProductForm
- ProductUpdateBackupSnapshot.php
- ProcessProductUpdateBatchJob
- ProductUpdateSheet
- ProductsTable
- ProductUpdateLocalApplier
- CreateProduct
- ProductDeleteBatch
- ProcessProductExportItemJobFailureTest.php
- ProcessProductDeleteBatchJob.php
- Throwable
- ProductExportRecoveryServiceTest
- AdminPagesRenderTest
- ProcessProductShopBindingJob
- ProcessProductImportBatchJobExcelFullCycleDuplicatesTest
- CreateProductDelete
- .parent
- ProductUpdateCatalogEntityResolver
- BatchErrorLogDownloadTest
- EditProductPageTest
- ProcessProductDeleteItemJob
- AttributeResource
- ApiTelegramMessageService
- Filament\Resources\Pages\ListRecords
- ProductUpdateBatch
- ProcessProductUpdateBatchJobDocumentTest
- ProductDeleteQueueService
- ProcessProductImportBatchSeoUrlsLanguagesTest
- ProductBatchErrorAuditServiceTest
- AiTranslationHashCacheServicesTest.php
- ProductExportRecoveryService.php
- UserFactory.php
- DownloadBatchErrorLogAction
- BrandsTable.php
- ProductRestoreQueueService.php
- ProductUpdateQueueServiceTest.php
- ProductImportPayloadTranslationService
- CommonTextFormTrait
- EditProduct
- CatalogProductActionsTest
- ProcessProductUpdateBatchJobTouchedRowsTest
- CommonTrait
- ProductShopBindingQueueServiceTest
- ShopResource
- autoload-dev
- 0001_01_01_000002_create_jobs_table.php
- ApiUpdateModeSchema
- ProductUpdateInstructionsBuilder
- ProductUpdateScopeService.php
- helpers.php
- AiTranslationService
- Category.php
- ProductUpdateDocumentReader
- CreateProductUpdateBatch
- PHPUnit\Framework\TestCase
- ProcessProductImportBatchJobCategoryTreeTest
- string_value
- ProductImportItemsDeleteVisibilityTest
- ProcessProductUpdateItemJob
- .saveEditedProduct
- OpenAiTranslatorService
- CategoryDescriptionAiTranslatorService
- ProductUpdateProductResolver.php
- NormalizesSeoSlug
- BrandNameAiTranslatorService
- CategoryNameAiTranslatorService
- compilerOptions
- AiTranslationService.php
- ProductsTableLocalUpdateQueueTest.php
- package.json
- AttributesTable.php
- ProductNameAiTranslatorService
- CreateProductImportBatchGoogleSheetsAsyncTest
- 2026_02_13_192252_add_jsonb_indexes_to_product_update_items_table.php
- DatabaseSeeder.php
- .test_it_queues_only_products_with_valid_external_backups_and_creates_failed_items_for_others
- ProductRestoreQueueServiceTest
- .getShopLanguageOptions
- .getManufacturerOptionsByScope
- .getCategoryOptionsByScope
- .normalizeHeaderKey
- 2025_12_05_103404_create_product_discounts_table.php
- CategoryResource
- CreateProductImportBatch
- .getBrandOptionsByScope
- .handle
- Longman\TelegramBot\Entities\Update
- Illuminate\Database\Eloquent\Model
- require
- AiDbCachedTranslatorAbstract
- TelegramChatMessageActionEnum
- composer.json
- NamingConventionSniff
- ProductTranslationDispatchTest
- require-dev
- scripts
- File
- config
- Strateg Export Products
- ProcessProductImportBatchJobGoogleSheetsAsyncExportTest
- AppServiceProvider.php
- psr-4
- category-children-browser.blade.php
- category-children-browser-node.blade.php
- vite-env.d.ts
- Controller.php

## God Nodes (most connected - your core abstractions)
1. `Product` - 258 edges
2. `Shop` - 206 edges
3. `ProductShop` - 141 edges
4. `ProductImportItem` - 140 edges
5. `ProductImportBatch` - 133 edges
6. `Category` - 120 edges
7. `ShopLanguage` - 116 edges
8. `TestCase` - 114 edges
9. `ProductUpdateItem` - 108 edges
10. `ProcessProductImportBatchJob` - 101 edges

## Surprising Connections (you probably didn't know these)
- `{closure#1}()` --calls--> `integer_value()`  [INFERRED]
  app-code/app/app/Models/Categories/CategoryProduct.php → app-code/app/app/Supports/helpers.php
- `{closure#5}()` --calls--> `integer_value()`  [INFERRED]
  app-code/app/app/Models/Products/ProductBackups.php → app-code/app/app/Supports/helpers.php
- `{closure#1}()` --calls--> `integer_value()`  [INFERRED]
  app-code/app/app/Models/Products/ProductShop.php → app-code/app/app/Supports/helpers.php
- `{closure#1}()` --calls--> `integer_value()`  [INFERRED]
  app-code/app/app/Models/Products/ProductToAttribute.php → app-code/app/app/Supports/helpers.php
- `{closure#1}()` --calls--> `string_value()`  [INFERRED]
  app-code/app/app/Models/Shops/Shop.php → app-code/app/app/Supports/helpers.php

## Import Cycles
- None detected.

## Communities (228 total, 128 thin omitted)

### Community 0 - "ProductImportItem"
Cohesion: 0.06
Nodes (25): {closure#10}(), {closure#11}(), {closure#12}(), {closure#14}(), {closure#21}(), {closure#22}(), {closure#31}(), {closure#33}() (+17 more)

### Community 1 - "TestCase"
Cohesion: 0.04
Nodes (24): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), ExampleTest, OpaChirikPanelLoginPageLoadsTest, {closure#1}(), {closure#2}() (+16 more)

### Community 2 - "Illuminate\Support\Str"
Cohesion: 0.10
Nodes (8): ProductUpdateItemsStatusEnum, FAILED, NEW, NORMALIZED, NOT_QUEUED, PROCESSING, SUCCESSED, AiPromptHasherService

### Community 3 - "Filament\Schemas\Schema"
Cohesion: 0.11
Nodes (6): AttributeForm, BrandForm, ProductDeleteForm, ProductImportBatchForm, ProductUpdateBatchForm, ShopLanguageForm

### Community 4 - "Illuminate\Bus\Queueable"
Cohesion: 0.11
Nodes (5): ProcessAttributeNameTranslationJob, ProcessCatalogProductRestoreBatchJob, ProcessCategoryNameTranslationJob, ProcessProductRestoreBatchJob, ProcessProductTranslationJob

### Community 5 - "Illuminate\Database\Eloquent\Builder"
Cohesion: 0.05
Nodes (44): {closure#1}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#17}(), {closure#18}(), {closure#20}(), {closure#21}() (+36 more)

### Community 6 - "ProductShopBindingService"
Cohesion: 0.08
Nodes (3): {closure#11}(), {closure#4}(), ProductShopBindingService

### Community 7 - "Illuminate\Database\Eloquent\Relations\BelongsTo"
Cohesion: 0.04
Nodes (8): {closure#2}(), AttributeShop, BrandShop, {closure#1}(), CategoryShop, ManufacturerShop, {closure#1}(), {closure#5}()

### Community 9 - "ProductForm.php"
Cohesion: 0.04
Nodes (9): {closure#2}(), {closure#2}(), {closure#3}(), {closure#7}(), {closure#2}(), {closure#1}(), {closure#14}(), {closure#15}() (+1 more)

### Community 10 - "ProductShopBindingService.php"
Cohesion: 0.03
Nodes (38): ProductDiscount, ProductImage, ProductSpecial, {closure#1}(), ProductToAttribute, SeoUrl, {closure#1}(), {closure#1}() (+30 more)

### Community 11 - "ProductBackups"
Cohesion: 0.07
Nodes (7): ProductBackups, ProcessProductRestoreBatchJobTest, ProductBackupsMigrationTest, channel(), ProductBackupsRetentionTest, channel(), ProductBackupRestoreServiceUnusedSelectionTest

### Community 12 - "ProcessProductImportBatchJobExcelFullCycleDuplicatesTest.php"
Cohesion: 0.09
Nodes (21): {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#17}() (+13 more)

### Community 14 - "Illuminate\Support\Collection"
Cohesion: 0.18
Nodes (7): {closure#15}(), {closure#16}(), {closure#20}(), {closure#24}(), {closure#27}(), {closure#2}(), ProductExportQueueService

### Community 16 - "ProductImportItemsRelationManager.php"
Cohesion: 0.03
Nodes (17): {closure#1}(), {closure#24}(), {closure#63}(), {closure#70}(), {closure#74}(), {closure#79}(), {closure#80}(), {closure#81}() (+9 more)

### Community 17 - "ProductUpdateBatchesStatusEnum"
Cohesion: 0.16
Nodes (8): ProductUpdateBatchesStatusEnum, CANCELED, COMPLETED, FAILED, NEW, PARTIAL_FAILED, PROCESSING, ProductUpdateQueueServiceTest

### Community 18 - "ProductImportItemsRelationManager"
Cohesion: 0.08
Nodes (8): {closure#108}(), {closure#23}(), {closure#42}(), {closure#44}(), {closure#45}(), {closure#92}(), ProductImportItemsRelationManager, ProductImportItemsEditSanitizationTest

### Community 19 - "ProductRestoreQueueServiceTest.php"
Cohesion: 0.15
Nodes (10): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#1}(), {closure#2}(), {closure#3}() (+2 more)

### Community 20 - "ProductUpdateItem"
Cohesion: 0.04
Nodes (36): {closure#1}(), {closure#10}(), {closure#12}(), {closure#14}(), {closure#16}(), {closure#17}(), {closure#18}(), {closure#19}() (+28 more)

### Community 21 - "ProductDeleteResource"
Cohesion: 0.11
Nodes (5): ListProductDeletes, ProductDeleteResource, {closure#6}(), {closure#7}(), ProductDeletesTable

### Community 22 - "ShopLanguage"
Cohesion: 0.06
Nodes (12): {closure#112}(), BrandDescription, CategoryProduct, ManufacturerDescription, ProductDescription, ShopLanguage, ProductEditStateBuilderService, {closure#13}() (+4 more)

### Community 23 - "ProductDeleteItem"
Cohesion: 0.13
Nodes (14): {closure#1}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#3}(), {closure#4}(), {closure#5}() (+6 more)

### Community 24 - "Illuminate\Support\Facades\Schema"
Cohesion: 0.02
Nodes (45): {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}(), {closure#1}(), {closure#1}(), {closure#1}(), {closure#1}() (+37 more)

### Community 25 - "Illuminate\Database\Schema\Blueprint"
Cohesion: 0.03
Nodes (117): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}(), {closure#1}() (+109 more)

### Community 26 - "ManufacturerResource"
Cohesion: 0.16
Nodes (4): ManufacturerResource, CreateManufacturer, ListManufacturers, ManufacturerForm

### Community 27 - "ProcessProductRestoreBatchJobTest.php"
Cohesion: 0.08
Nodes (16): {closure#1}(), {closure#2}(), {closure#3}(), channel(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}() (+8 more)

### Community 29 - "ProductsTableDeleteQueueTest.php"
Cohesion: 0.09
Nodes (3): channel(), ProductsTableDeleteQueueTest, setUser()

### Community 30 - "ProductDeleteItemsStatusEnum"
Cohesion: 0.12
Nodes (11): ProductDeleteBatchesSourceTypeEnum, ADMIN_PANEL, EXCEL_FILE, GOOGLE_SHEET, LOCAL_PRODUCTS, ProductDeleteItemsStatusEnum, DELETED, FAILED (+3 more)

### Community 31 - "ProductImportBatch"
Cohesion: 0.07
Nodes (18): {closure#2}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}() (+10 more)

### Community 32 - "HelpersTest"
Cohesion: 0.13
Nodes (8): {closure#1}(), {closure#2}(), clear_telephone(), parse_telephone(), string_to_array(), trim_strs_in_arr(), HelpersTest, run()

### Community 33 - "UserResource"
Cohesion: 0.15
Nodes (3): CreateUser, EditUser, UserResource

### Community 34 - "Illuminate\Database\Eloquent\Collection"
Cohesion: 0.10
Nodes (11): {closure#12}(), {closure#12}(), {closure#20}(), {closure#12}(), {closure#41}(), {closure#43}(), {closure#50}(), {closure#52}() (+3 more)

### Community 35 - "CatalogProductActionsTest.php"
Cohesion: 0.03
Nodes (52): ProductExportItemsStatusEnum, EXPORTED, FAILED, NORMALIZED, PARTIAL_FAILED, PROCESSING, QUEUED, ProductImportBatchesSourceTypeEnum (+44 more)

### Community 36 - "integer_value"
Cohesion: 0.12
Nodes (4): {closure#18}(), ProductUpdateProductResolver, integer_value(), {closure#3}()

### Community 37 - "ProductShop"
Cohesion: 0.07
Nodes (9): {closure#65}(), {closure#72}(), {closure#13}(), {closure#20}(), {closure#36}(), {closure#52}(), ProductShop, ProductTableActionService (+1 more)

### Community 38 - "ProductUpdateItemsRelationManager"
Cohesion: 0.21
Nodes (3): {closure#11}(), ProductUpdateItemsRelationManager, ProductUpdateItemsDeleteVisibilityTest

### Community 39 - "ProductExportItem"
Cohesion: 0.12
Nodes (4): {closure#1}(), ProductExportItem, {closure#1}(), ProductExportBatchStatusService

### Community 40 - "ProductEditPersistenceService.php"
Cohesion: 0.09
Nodes (11): {closure#1}(), {closure#10}(), {closure#2}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#8}(), {closure#9}() (+3 more)

### Community 41 - "Category"
Cohesion: 0.06
Nodes (17): CategoriesTable, {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}() (+9 more)

### Community 42 - "InteractsWithShopApiTest.php"
Cohesion: 0.16
Nodes (8): {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), dateTime(), InteractsWithShopApiTest, isOpenCart(), send()

### Community 43 - "Shop"
Cohesion: 0.14
Nodes (3): Shop, ShopBackupUrlFieldTest, ProductShopReadModelTest

### Community 44 - "InteractsWithShopApi"
Cohesion: 0.16
Nodes (3): {closure#1}(), InteractsWithShopApi, validate_url()

### Community 47 - "Product.php"
Cohesion: 0.08
Nodes (9): {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}(), {closure#1}(), AiTranslationCacheRelationTrait, {closure#1}(), DescriptionsTrait (+1 more)

### Community 49 - "ProcessProductImportBatchJob"
Cohesion: 0.12
Nodes (3): {closure#9}(), ProcessProductImportBatchJob, {closure#1}()

### Community 50 - "ProductUpdateBatchesTable.php"
Cohesion: 0.11
Nodes (11): ProductUpdateBatchResource, {closure#10}(), {closure#13}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+3 more)

### Community 54 - "Illuminate\Http\Client\Response"
Cohesion: 0.26
Nodes (6): {closure#1}(), {closure#1}(), {closure#2}(), {closure#2}(), {closure#2}(), {closure#3}()

### Community 56 - "Attribute"
Cohesion: 0.05
Nodes (5): Attribute, Brand, ProductToManufacturerBrand, CatalogEntityShopScopedDuplicationTest, ProductShopBindingServiceExternalMappingsTest

### Community 57 - "CatalogReferenceResourcesTest"
Cohesion: 0.11
Nodes (3): CategoryForm, CategoryFormExternalCategoryIdTest, CatalogReferenceResourcesTest

### Community 62 - "Filament\Tables\Table"
Cohesion: 0.09
Nodes (11): AdminNavigationGroupEnum, Catalog, ProductManagement, Shops, Users, ProductResource, ProductUpdateBatchesTable, ShopLanguageResource (+3 more)

### Community 63 - "User"
Cohesion: 0.13
Nodes (3): {closure#1}(), User, ViewProductImportBatchItemsPageTest

### Community 64 - "SdkClientGuardTest.php"
Cohesion: 0.12
Nodes (4): {closure#1}(), {closure#2}(), {closure#3}(), SdkClientGuardTest

### Community 65 - "ProductEditPersistenceService"
Cohesion: 0.16
Nodes (3): ProductEditPersistenceService, channel(), EditProductExternalProductIdTest

### Community 68 - "Product"
Cohesion: 0.09
Nodes (15): {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#4}(), {closure#42}(), {closure#44}(), {closure#45}() (+7 more)

### Community 69 - "CategoryDescription"
Cohesion: 0.07
Nodes (13): {closure#7}(), CategoryDescription, {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#17}(), {closure#2}() (+5 more)

### Community 72 - "ProductUpdateQueueService.php"
Cohesion: 0.18
Nodes (7): ProductUpdateBatchesSourceTypeEnum, CSV_FILE, EDIT_PRODUCT_API, EXCEL_FILE, GOOGLE_SHEET, LOCAL_PRODUCTS, {closure#2}()

### Community 73 - "ProductResourceOptionsService.php"
Cohesion: 0.05
Nodes (10): {closure#1}(), {closure#11}(), {closure#15}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#7}() (+2 more)

### Community 74 - "Manufacturer"
Cohesion: 0.07
Nodes (14): {closure#1}(), {closure#10}(), {closure#11}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}() (+6 more)

### Community 77 - "ProductUpdateBackupSnapshot.php"
Cohesion: 0.16
Nodes (4): {closure#4}(), {closure#5}(), {closure#6}(), ProductUpdateBackupSnapshot

### Community 84 - "ProductDeleteBatch"
Cohesion: 0.13
Nodes (5): {closure#1}(), {closure#2}(), {closure#2}(), ProductDeleteBatch, ProductDeleteQueueServiceTest

### Community 85 - "ProcessProductExportItemJobFailureTest.php"
Cohesion: 0.03
Nodes (64): {closure#1}(), {closure#2}(), {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#2}(), {closure#3}() (+56 more)

### Community 86 - "ProcessProductDeleteBatchJob.php"
Cohesion: 0.09
Nodes (7): ProductDeleteBatchesStatusEnum, CANCELED, COMPLETED, FAILED, NEW, PARTIAL_FAILED, PROCESSING

### Community 90 - "ProcessProductShopBindingJob"
Cohesion: 0.11
Nodes (5): ProcessProductShopBindingJob, channel(), ProcessProductShopBindingJobLoggingTest, ProcessProductShopBindingUniqueDispatchTest, ProcessProductShopBindingJobTest

### Community 94 - ".parent"
Cohesion: 0.13
Nodes (3): CategoryAttributeDeletionCascadeTest, ProcessProductUpdateItemJobBackupFlowTest, channel()

### Community 103 - "Filament\Resources\Pages\ListRecords"
Cohesion: 0.07
Nodes (7): ListAttributes, ListBrands, ListProducts, ListProductImportBatches, ProductImportBatchResource, ListShops, ListUsers

### Community 110 - "ProductExportRecoveryService.php"
Cohesion: 0.13
Nodes (5): ProcessQueueOnceCommand, RecoverStaleProductExportsCommand, {closure#1}(), {closure#2}(), ProductExportRecoveryService

### Community 112 - "DownloadBatchErrorLogAction"
Cohesion: 0.16
Nodes (4): DownloadBatchErrorLogAction, ViewProductDeleteBatch, ViewProductImportBatch, ViewProductUpdateBatch

### Community 113 - "BrandsTable.php"
Cohesion: 0.06
Nodes (18): {closure#1}(), {closure#10}(), {closure#11}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}() (+10 more)

### Community 114 - "ProductRestoreQueueService.php"
Cohesion: 0.17
Nodes (3): {closure#2}(), {closure#5}(), ProductRestoreQueueService

### Community 115 - "ProductUpdateQueueServiceTest.php"
Cohesion: 0.25
Nodes (7): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}()

### Community 116 - "ProductImportPayloadTranslationService"
Cohesion: 0.12
Nodes (3): AiTranslationPromptBuilderService, ProductImportPayloadTranslationService, FakeAiTranslationService

### Community 117 - "CommonTextFormTrait"
Cohesion: 0.07
Nodes (8): ProductDeleteItemsRelationManager, ShopLanguagesRelationManager, ShopForm, CommonTextFormTrait, DateFormTrait, ImageFormTrait, ToggleCheckboxFormTrait, UserForm

### Community 118 - "EditProduct"
Cohesion: 0.15
Nodes (4): {closure#3}(), EditProduct, EditProductApiSaveSanitizationTest, EditProductImmutableFieldsTest

### Community 121 - "CommonTrait"
Cohesion: 0.20
Nodes (3): EditShopLanguage, ListShopLanguages, CommonTrait

### Community 124 - "autoload-dev"
Cohesion: 0.67
Nodes (3): autoload-dev, psr-4, Tests\\

### Community 125 - "0001_01_01_000002_create_jobs_table.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 128 - "ProductUpdateScopeService.php"
Cohesion: 0.22
Nodes (5): {closure#1}(), {closure#2}(), {closure#4}(), {closure#5}(), ProductUpdateScopeService

### Community 129 - "helpers.php"
Cohesion: 0.08
Nodes (20): {closure#11}(), {closure#12}(), {closure#24}(), decode_html_entities(), escape_special_html(), from_json(), get_now_date(), json_decode_throw() (+12 more)

### Community 130 - "AiTranslationService"
Cohesion: 0.11
Nodes (3): AiTranslationService, ManufacturerNameAiTranslatorService, AiTranslationServiceRoutingTest

### Community 131 - "Category.php"
Cohesion: 0.24
Nodes (6): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}()

### Community 134 - "PHPUnit\Framework\TestCase"
Cohesion: 0.11
Nodes (6): ListProductUpdateBatches, ProductFormImmutableFieldsTest, ExampleTest, ProductUpdateItemsNoInlineEditTest, ProcessProductImportBatchJobAutoBindShopIdTest, UpdateInstructionsImmutableFieldsTest

### Community 136 - "string_value"
Cohesion: 0.16
Nodes (6): {closure#1}(), {closure#3}(), {closure#5}(), {closure#7}(), {closure#8}(), string_value()

### Community 140 - "OpenAiTranslatorService"
Cohesion: 0.15
Nodes (4): OpenAiTranslatorService, OpenAiRateLimiterService, BrandDescriptionAiTranslatorService, ManufacturerDescriptionAiTranslatorService

### Community 143 - "NormalizesSeoSlug"
Cohesion: 0.11
Nodes (9): HasCyrillicTransliterationMaps, NormalizesSeoSlug, DefaultSeoSlugService, DeSeoSlugService, EnSeoSlugService, ProductSeoKeywordService, RuSeoSlugService, UaSeoSlugService (+1 more)

### Community 146 - "compilerOptions"
Cohesion: 0.07
Nodes (29): compilerOptions, allowImportingTsExtensions, allowJs, allowSyntheticDefaultImports, baseUrl, declaration, downlevelIteration, esModuleInterop (+21 more)

### Community 147 - "AiTranslationService.php"
Cohesion: 0.12
Nodes (4): AttributeDescriptionAiTranslatorService, AttributeNameAiTranslatorService, ProductAttributeTextAiTranslatorService, ProductDescriptionAiTranslatorService

### Community 149 - "package.json"
Cohesion: 0.07
Nodes (27): author, email, name, devDependencies, concurrently, laravel-vite-plugin, tailwindcss, @tailwindcss/vite (+19 more)

### Community 150 - "AttributesTable.php"
Cohesion: 0.08
Nodes (16): {closure#1}(), {closure#10}(), {closure#11}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}() (+8 more)

### Community 160 - ".normalizeHeaderKey"
Cohesion: 0.33
Nodes (3): {closure#21}(), {closure#22}(), {closure#4}()

### Community 168 - "CategoryResource"
Cohesion: 0.11
Nodes (4): CategoryResource, {closure#5}(), {closure#6}(), ListCategories

### Community 199 - ".handle"
Cohesion: 0.15
Nodes (6): LogFilamentErrors, SetDefaultLocalePrefix, get_allowed_locales(), {closure#1}(), {closure#2}(), {closure#3}()

### Community 200 - "Longman\TelegramBot\Entities\Update"
Cohesion: 0.44
Nodes (5): get_telegram_doc(), get_telegram_message(), get_telegram_photo(), is_telegram_has_doc(), is_telegram_has_photo()

### Community 204 - "Illuminate\Database\Eloquent\Model"
Cohesion: 0.06
Nodes (7): EditAttribute, EditBrand, EditCategory, EditManufacturer, EditProductDelete, EditPageTrait, UserGroupToShop

### Community 205 - "require"
Cohesion: 0.13
Nodes (15): require, ext-pdo, ext-xhprof, filament/filament, laravel/framework, laravel-lang/lang, laravel/tinker, livewire/livewire (+7 more)

### Community 214 - "TelegramChatMessageActionEnum"
Cohesion: 0.15
Nodes (12): TelegramChatMessageActionEnum, CHOOSE_STICKER, FIND_LOCATION, RECORD_VIDEO, RECORD_VIDEO_NOTE, RECORD_VOICE, TYPING, UPLOAD_DOCUMENT (+4 more)

### Community 215 - "composer.json"
Cohesion: 0.15
Nodes (12): authors, description, extra, laravel, keywords, dont-discover, license, minimum-stability (+4 more)

### Community 227 - "require-dev"
Cohesion: 0.18
Nodes (11): require-dev, barryvdh/laravel-debugbar, fakerphp/faker, filament/upgrade, larastan/larastan, laravel/pail, laravel/pint, laravel/sail (+3 more)

### Community 237 - "scripts"
Cohesion: 0.20
Nodes (10): scripts, dev, post-autoload-dump, post-create-project-cmd, post-install-cmd, post-root-package-install, post-update-cmd, pre-package-uninstall (+2 more)

### Community 245 - "config"
Cohesion: 0.29
Nodes (7): pestphp/pest-plugin, php-http/discovery, config, allow-plugins, optimize-autoloader, preferred-install, sort-packages

### Community 246 - "Strateg Export Products"
Cohesion: 0.29
Nodes (6): Development, Frontend, Production, Stop Containers, Strateg Export Products, Tests

### Community 248 - "AppServiceProvider.php"
Cohesion: 0.15
Nodes (5): AppServiceProvider, {closure#1}(), {closure#2}(), {closure#3}(), AppServiceProviderTest

### Community 249 - "psr-4"
Cohesion: 0.33
Nodes (6): autoload, files, psr-4, App\\, Database\\Factories\\, Database\\Seeders\\

## Knowledge Gaps
- **76 isolated node(s):** `EXCEL_FILE`, `GOOGLE_SHEET`, `ADMIN_PANEL`, `LOCAL_PRODUCTS`, `NEW` (+71 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 1266 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **128 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Shop` connect `Shop` to `ProductImportItem`, `TestCase`, `Illuminate\Support\Str`, `Category.php`, `Illuminate\Database\Eloquent\Builder`, `ProductShopBindingService`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `string_value`, `ProductForm.php`, `ProcessProductUpdateItemJob`, `ProductShopBindingService.php`, `ProductImportItemsRelationManager.php`, `ProductImportItemsRelationManager`, `ProductUpdateItem`, `AttributesTable.php`, `ProductDeleteItem`, `ShopLanguage`, `Illuminate\Database\Schema\Blueprint`, `.test_it_queues_only_products_with_valid_external_backups_and_creates_failed_items_for_others`, `ProcessCatalogProductRestoreItemJob`, `ProductImportBatch`, `CatalogProductActionsTest.php`, `ProductShop`, `Category`, `InteractsWithShopApiTest.php`, `InteractsWithShopApi`, `Product.php`, `ProcessProductImportBatchJob`, `ProductUpdateBatchesTable.php`, `ProcessProductImportBatchJob.php`, `Attribute`, `CatalogReferenceResourcesTest`, `Filament\Tables\Table`, `ProcessProductUpdateItemJobTest`, `ProcessProductExportItemJob`, `Manufacturer`, `CatalogEntityShopScopedDuplicationTest.php`, `ProductForm`, `Illuminate\Database\Eloquent\Model`, `ProductShopBindingServiceAttributeTranslationTest.php`, `ProcessProductExportItemJobFailureTest.php`, `AdminPagesRenderTest`, `EditProductPageTest`, `ProcessProductDeleteItemJob`, `Illuminate\Database\Eloquent\Relations\BelongsToMany`, `ProcessProductUpdateBatchJobDocumentTest`, `BrandsTable.php`, `CommonTextFormTrait`, `CatalogProductActionsTest`, `ProcessProductUpdateBatchJobTouchedRowsTest`?**
  _High betweenness centrality (0.134) - this node is a cross-community bridge._
- **What connects `EXCEL_FILE`, `GOOGLE_SHEET`, `ADMIN_PANEL` to the rest of the system?**
  _76 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `ProductImportItem` be split into smaller, more focused modules?**
  _Cohesion score 0.0613107822410148 - nodes in this community are weakly interconnected._
- **Why does `Product` connect `Product` to `ProductImportItem`, `TestCase`, `Illuminate\Support\Str`, `Illuminate\Bus\Queueable`, `Illuminate\Database\Eloquent\Builder`, `ProductShopBindingService`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `AttributeDescription`, `ProductForm.php`, `ProductShopBindingService.php`, `ProductBackups`, `ProcessProductImportBatchJobExcelFullCycleDuplicatesTest.php`, `ProductImportItemsRestoreFromBackupTest.php`, `ProductImportItemsRelationManager.php`, `ProductUpdateBatchesStatusEnum`, `ProductImportItemsRelationManager`, `ProductRestoreQueueServiceTest.php`, `ProductUpdateItem`, `ShopLanguage`, `Illuminate\Support\Facades\Schema`, `Illuminate\Database\Schema\Blueprint`, `ProcessProductRestoreBatchJobTest.php`, `ProcessCatalogProductRestoreItemJob`, `ProductsTableDeleteQueueTest.php`, `Illuminate\Database\Eloquent\Collection`, `CatalogProductActionsTest.php`, `integer_value`, `ProductShop`, `ProductExportItem`, `ProductEditPersistenceService.php`, `Shop`, `ProductImportItemProductLinkingTest.php`, `Product.php`, `ProductBatchJobsErrorAuditTest`, `ProcessProductImportBatchJob`, `ProcessProductImportBatchJob.php`, `Illuminate\Database\Capsule\Manager`, `ProcessProductDeleteBatchJob`, `Attribute`, `Filament\Resources\Pages\CreateRecord`, `ProductBackupRestoreService`, `ProductUpdateQueueService`, `Filament\Tables\Table`, `ProductEditPersistenceService`, `ProcessProductUpdateItemJobTest`, `ProcessProductExportItemJob`, `CategoryDescription`, `ProductUpdateQueueService.php`, `ProductForm`, `ProductUpdateBackupSnapshot.php`, `ProductsTable`, `ProductUpdateLocalApplier`, `ProductShopBindingServiceAttributeTranslationTest.php`, `ProcessProductExportItemJobFailureTest.php`, `ProcessProductDeleteBatchJob.php`, `ProductSearchTablesTest.php`, `ProcessProductImportBatchJobExcelFullCycleDuplicatesTest`, `ProductUpdateCatalogEntityResolver`, `EditProductPageTest`, `ProcessProductDeleteItemJob`, `Illuminate\Database\Eloquent\Relations\BelongsToMany`, `ProductUpdateBatch`, `ProcessProductUpdateBatchJobDocumentTest`, `ProcessProductImportBatchSeoUrlsLanguagesTest`, `AiTranslationHashCacheServicesTest.php`, `ProductRestoreQueueService.php`, `ProductUpdateQueueServiceTest.php`, `EditProduct`, `CatalogProductActionsTest`, `ProcessProductUpdateBatchJobTouchedRowsTest`, `ProductUpdateInstructionsBuilder`, `Category.php`, `string_value`, `ProcessProductUpdateItemJob`, `.saveEditedProduct`, `ProductUpdateProductResolver.php`, `AiTranslationService.php`, `ProductsTableLocalUpdateQueueTest.php`, `ProductNameAiTranslatorService`, `.test_it_queues_only_products_with_valid_external_backups_and_creates_failed_items_for_others`, `ProductRestoreQueueServiceTest`, `Illuminate\Database\Eloquent\Model`, `ProductTranslationDispatchTest`?**
  _High betweenness centrality (0.102) - this node is a cross-community bridge._
- **Should `TestCase` be split into smaller, more focused modules?**
  _Cohesion score 0.036036036036036036 - nodes in this community are weakly interconnected._
- **Why does `Category` connect `Category` to `ProductUpdateScopeService.php`, `TestCase`, `Category.php`, `ProductShopBindingService`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `ProcessProductImportBatchJobCategoryTreeTest`, `ProductForm.php`, `ProductShopBindingService.php`, `AttributeDescription`, `ProcessProductImportBatchJobExcelFullCycleDuplicatesTest.php`, `CategoryDescriptionAiTranslatorService`, `ProductImportItemsRelationManager.php`, `CategoryNameAiTranslatorService`, `ProductImportItemsRelationManager`, `ShopLanguage`, `Illuminate\Database\Schema\Blueprint`, `CatalogProductActionsTest.php`, `integer_value`, `CategoryResource`, `ProductEditPersistenceService.php`, `ProductImportItemProductLinkingTest.php`, `Product.php`, `ProcessProductImportBatchJob`, `ModelReadMethodsTest`, `ProcessProductImportBatchJob.php`, `Attribute`, `CatalogReferenceResourcesTest`, `Filament\Resources\Pages\CreateRecord`, `ProductShopBindingServiceExternalMappingsTest.php`, `Filament\Tables\Table`, `ProductEditPersistenceService`, `CategoryDescription`, `ProductResourceOptionsService.php`, `CatalogEntityShopScopedDuplicationTest.php`, `Illuminate\Database\Eloquent\Model`, `ProductUpdateBackupSnapshot.php`, `ProductShopBindingServiceAttributeTranslationTest.php`, `ProcessProductDeleteBatchJob.php`, `ProductSearchTablesTest.php`, `.parent`, `ProductUpdateCatalogEntityResolver`, `Illuminate\Database\Eloquent\Relations\BelongsToMany`, `ProcessProductUpdateBatchJobDocumentTest`, `AiTranslationHashCacheServicesTest.php`, `CatalogProductActionsTest`?**
  _High betweenness centrality (0.056) - this node is a cross-community bridge._
- **Should `Illuminate\Support\Str` be split into smaller, more focused modules?**
  _Cohesion score 0.10121457489878542 - nodes in this community are weakly interconnected._