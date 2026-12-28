# Graph Report - finish-empty-update-batches  (2026-12-28)

## Corpus Check
- 414 files · ~165,672 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 35 file(s) not represented in the graph (top: (none) 19, .xml 9, .neon 5)

## Summary
- 4679 nodes · 12538 edges · 226 communities (107 shown, 119 thin omitted)
- Extraction: 96% EXTRACTED · 4% INFERRED · 0% AMBIGUOUS · INFERRED: 501 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `f744cc27`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- Category
- TestCase
- CategoryResource
- Illuminate\Support\Facades\DB
- Illuminate\Database\Eloquent\Builder
- ProductShopBindingService
- Illuminate\Database\Eloquent\Relations\BelongsTo
- Illuminate\Database\Eloquent\Model
- ProductForm.php
- array_value
- ProductBackups
- ProductUpdateDeleteActionsTest
- ProductImportItemsRestoreFromBackupTest.php
- ProductEditStateBuilderService
- User
- ProductImportItem
- ProductUpdateBatchesStatusEnum
- ProductImportItemsRelationManager
- ProductImportActionsTest.php
- ProductUpdateItem
- EditProduct.php
- Category.php
- ProductDeleteItem
- .schema
- Illuminate\Database\Schema\Blueprint
- ModelReadMethodsTest
- Shop
- ProductsTableDeleteQueueTest.php
- ProductBatchJobsErrorAuditTest.php
- ProductImportBatch
- parse_telephone
- ProductPayloadBuilderService.php
- ManufacturerResource
- ShopLanguage
- integer_value
- ProductShop
- ProcessProductDeleteBatchJobDocumentTest
- ProductExportItem
- ShopLanguage.php
- Brand
- InteractsWithShopApiTest.php
- OpaChirikPanelProvider.php
- InteractsWithShopApi
- ProcessCatalogProductRestoreItemJobTest
- Product
- ProductExportQueueService.php
- ProductBatchJobsErrorAuditTest
- ProcessProductImportBatchJob
- ProductImportItemsRelationManager.php
- Illuminate\Support\Collection
- ProcessProductImportBatchJob.php
- PHPUnit\Framework\TestCase
- ProcessProductDeleteBatchJob
- ProductsTable
- ProductDeleteBatchStatusServiceTest
- ProductDeleteResource
- ProductImportItemProductLinkingTest.php
- CategoryDescription
- Filament\Tables\Table
- ProductUpdateBatchStatusServiceTest
- SdkClientGuardTest.php
- ProductEditPersistenceService
- ProcessProductUpdateItemJob
- ProcessProductExportItemJob
- ProcessAttributeNameTranslationJob
- ProcessCatalogProductRestoreBatchJobTest.php
- ProcessProductImportBatchJobAutoBindShopIdTest
- ProductUpdateScopeService.php
- ProductResourceOptionsService.php
- StoppedProductImportTest
- FakeAiTranslationService
- Attribute
- string_value
- ProductUpdateSheet
- ProcessProductUpdateItemJobBackupFlowTest.php
- ProductUpdateLocalApplier
- Illuminate\Http\Client\Response
- ProductDeleteBatch
- ProcessProductExportItemJobFailureTest.php
- UserResource
- Throwable
- ProductExportRecoveryServiceTest.php
- ProductUpdateBatch
- ProcessProductShopBindingJob
- StoppedProductImportTest.php
- ProcessProductImportBatchJobExcelFullCycleDuplicatesTest
- ProcessProductRestoreBatchJobTest.php
- .test_it_builds_export_payload_only_from_target_shop_scoped_categories_and_attributes
- ProductShopBindingQueueService.php
- ProductUpdateCatalogEntityResolver
- ProductRestoreBatchStatusServiceTest
- ProcessProductDeleteItemJob
- ShopResource
- Filament\Forms\Components\DateTimePicker
- ApiTelegramMessageService
- AdminPagesRenderTest.php
- ProductUpdateQueueService
- ProcessProductUpdateBatchJobDocumentTest
- ProductImportPayloadTranslationService
- ProcessProductImportBatchSeoUrlsLanguagesTest.php
- ProductBatchErrorAuditServiceTest.php
- AiTranslationHashCacheServicesTest.php
- RecoverStaleProductExportsCommand.php
- AiDbCachedTranslatorAbstract.php
- AttributeDescription
- BrandsTable.php
- ProcessCatalogProductRestoreBatchJob
- CatalogReferenceResourcesTest
- RetryFailedExportsDialog
- Filament\Schemas\Schema
- EditProduct
- CatalogProductActionsTest
- ProductExportRecoveryService.php
- ListProductUpdateBatches
- BatchErrorLogDownloadTest
- BrandResource
- autoload-dev
- ItemsFinishedWhileQueueingTest
- ProductForm
- ShopLanguageResource
- helpers.php
- AiDbCachedTranslatorAbstract
- ProductImportActionsTest
- ProductUpdateDocumentReader
- ProductUpdateInstructionsBuilder
- .setUp
- ProductDeleteItemsRelationManager
- Illuminate\Database\Eloquent\Collection
- CreateProductDelete
- .normalizeOrGenerateSeoUrls
- .parent
- ProductDeleteBatchesStatusEnum
- ProductUpdateBackupSnapshot.php
- ProductTranslationDispatchTest
- NormalizesSeoSlug
- ProductUpdateBackupSnapshot
- 0001_01_01_000002_create_jobs_table.php
- compilerOptions
- 0001_01_01_000000_create_users_table.php
- EditProductPageTest
- package.json
- 2026_02_19_190100_create_manufacturers_tables.php
- CatalogUpdateFieldModesTest
- CreateProductImportBatchGoogleSheetsAsyncTest
- ProductImportItemsDeleteVisibilityTest
- {closure#11}
- ProductShopBindingService.php
- CategoryAttributeDeletionCascadeTest
- .saveEditedProduct
- 2026_02_19_160545_add_jsonb_indexes_to_product_export_items_table.php
- 2026_12_24_110000_drop_unique_scope_from_product_backups_table.php
- TestIsolationGuardTest
- NormalizesProductServiceInput
- ProcessProductRestoreBatchJobTest
- .getManufacturerOptionsByScope
- .getBrandOptionsByScope
- CreateProductImportBatch
- Longman\TelegramBot\Entities\Update
- require
- TelegramChatMessageActionEnum
- composer.json
- NamingConventionSniff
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
1. `Product` - 284 edges
2. `Shop` - 225 edges
3. `ProductUpdateItem` - 173 edges
4. `ProductImportItem` - 166 edges
5. `ProductShop` - 159 edges
6. `ProductImportBatch` - 157 edges
7. `ProductUpdateBatch` - 150 edges
8. `TestCase` - 134 edges
9. `ShopLanguage` - 125 edges
10. `Category` - 117 edges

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

## Communities (226 total, 119 thin omitted)

### Community 0 - "Category"
Cohesion: 0.06
Nodes (20): CategoriesTable, {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}() (+12 more)

### Community 2 - "TestCase"
Cohesion: 0.07
Nodes (9): ExampleTest, OpaChirikPanelLoginPageLoadsTest, ViewProductImportBatchItemsPageTest, TestCase, ProductFormAttributeTabsFallbackTest, ProductImportItemsEditModalStayOpenTest, RelationManagerQueryContextTest, HelpersTest (+1 more)

### Community 3 - "CategoryResource"
Cohesion: 0.11
Nodes (4): CategoryResource, {closure#5}(), {closure#6}(), ListCategories

### Community 4 - "Illuminate\Support\Facades\DB"
Cohesion: 0.13
Nodes (4): {closure#1}(), ProcessProductRestoreBatchJob, ProcessProductTranslationJob, ProcessProductUpdateBatchJob

### Community 5 - "Illuminate\Database\Eloquent\Builder"
Cohesion: 0.04
Nodes (59): {closure#1}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#17}(), {closure#18}(), {closure#20}(), {closure#21}() (+51 more)

### Community 6 - "ProductShopBindingService"
Cohesion: 0.05
Nodes (8): CategoryProduct, {closure#1}(), ProductToManufacturerBrand, {closure#11}(), {closure#4}(), {closure#8}(), ProductShopBindingService, ProductShopBindingServiceExternalMappingsTest

### Community 7 - "Illuminate\Database\Eloquent\Relations\BelongsTo"
Cohesion: 0.04
Nodes (8): {closure#2}(), AttributeShop, BrandShop, CategoryShop, ManufacturerDescription, ManufacturerShop, {closure#1}(), {closure#5}()

### Community 8 - "Illuminate\Database\Eloquent\Model"
Cohesion: 0.10
Nodes (4): CreateShopLanguage, EditShopLanguage, CommonTrait, UserGroupToShop

### Community 9 - "ProductForm.php"
Cohesion: 0.04
Nodes (9): {closure#2}(), {closure#2}(), {closure#3}(), {closure#7}(), {closure#2}(), {closure#1}(), {closure#14}(), {closure#15}() (+1 more)

### Community 10 - "array_value"
Cohesion: 0.10
Nodes (15): AttributeForm, {closure#12}(), CategoryForm, {closure#20}(), {closure#41}(), {closure#43}(), {closure#64}(), {closure#66}() (+7 more)

### Community 11 - "ProductBackups"
Cohesion: 0.07
Nodes (6): ProductBackups, ProductBackupRestoreService, channel(), ProductBackupsRetentionTest, channel(), ProductBackupRestoreServiceUnusedSelectionTest

### Community 15 - "User"
Cohesion: 0.12
Nodes (4): {closure#1}(), User, DatabaseSeeder, AdminPagesRenderTest

### Community 16 - "ProductImportItem"
Cohesion: 0.07
Nodes (27): {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#20}(), {closure#21}(), {closure#22}() (+19 more)

### Community 17 - "ProductUpdateBatchesStatusEnum"
Cohesion: 0.20
Nodes (8): ProductUpdateBatchesStatusEnum, CANCELED, COMPLETED, FAILED, NEW, PARTIAL_FAILED, PROCESSING, ProcessCatalogProductRestoreBatchJobTest

### Community 18 - "ProductImportItemsRelationManager"
Cohesion: 0.08
Nodes (10): {closure#36}(), {closure#42}(), {closure#43}(), {closure#44}(), {closure#45}(), {closure#81}(), {closure#87}(), ProductImportItemsRelationManager (+2 more)

### Community 19 - "ProductImportActionsTest.php"
Cohesion: 0.07
Nodes (24): ProductImportBatchesSourceTypeEnum, ADMIN_PANEL, CSV_FILE, EXCEL_FILE, GOOGLE_SHEET, ProductImportBatchesStatusEnum, CANCELED, COMPLETED (+16 more)

### Community 20 - "ProductUpdateItem"
Cohesion: 0.05
Nodes (36): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#14}(), {closure#16}(), {closure#17}(), {closure#18}() (+28 more)

### Community 21 - "EditProduct.php"
Cohesion: 0.08
Nodes (6): EditAttribute, EditBrand, EditCategory, EditManufacturer, EditProductDelete, EditPageTrait

### Community 22 - "Category.php"
Cohesion: 0.09
Nodes (11): {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}(), {closure#1}(), AiTranslationCacheRelationTrait (+3 more)

### Community 23 - "ProductDeleteItem"
Cohesion: 0.10
Nodes (18): {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+10 more)

### Community 24 - ".schema"
Cohesion: 0.02
Nodes (93): {closure#1}(), {closure#2}(), down(), up(), {closure#1}(), down(), up(), {closure#1}() (+85 more)

### Community 25 - "Illuminate\Database\Schema\Blueprint"
Cohesion: 0.03
Nodes (126): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}(), {closure#1}() (+118 more)

### Community 28 - "Shop"
Cohesion: 0.11
Nodes (5): {closure#4}(), {closure#1}(), ProcessCatalogProductRestoreItemJob, Shop, ProductShopReadModelTest

### Community 29 - "ProductsTableDeleteQueueTest.php"
Cohesion: 0.09
Nodes (3): channel(), ProductsTableDeleteQueueTest, setUser()

### Community 30 - "ProductBatchJobsErrorAuditTest.php"
Cohesion: 0.11
Nodes (11): ProductDeleteBatchesSourceTypeEnum, ADMIN_PANEL, EXCEL_FILE, GOOGLE_SHEET, LOCAL_PRODUCTS, ProductUpdateBatchesSourceTypeEnum, CSV_FILE, EDIT_PRODUCT_API (+3 more)

### Community 31 - "ProductImportBatch"
Cohesion: 0.08
Nodes (18): {closure#2}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}() (+10 more)

### Community 32 - "parse_telephone"
Cohesion: 0.40
Nodes (4): {closure#1}(), {closure#2}(), clear_telephone(), parse_telephone()

### Community 33 - "ProductPayloadBuilderService.php"
Cohesion: 0.11
Nodes (10): {closure#13}(), {closure#16}(), {closure#17}(), {closure#18}(), {closure#2}(), {closure#20}(), {closure#3}(), {closure#8}() (+2 more)

### Community 34 - "ManufacturerResource"
Cohesion: 0.17
Nodes (3): ManufacturerResource, CreateManufacturer, ManufacturerForm

### Community 35 - "ShopLanguage"
Cohesion: 0.10
Nodes (12): {closure#91}(), ProductDescription, ShopLanguage, {closure#1}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}() (+4 more)

### Community 36 - "integer_value"
Cohesion: 0.10
Nodes (5): {closure#3}(), {closure#1}(), ProductUpdateProductResolver, integer_value(), {closure#3}()

### Community 37 - "ProductShop"
Cohesion: 0.09
Nodes (5): {closure#65}(), {closure#72}(), ProductShop, ProductTableActionService, ProductExportQueueServiceTest

### Community 39 - "ProductExportItem"
Cohesion: 0.07
Nodes (9): {closure#1}(), ProductExportItem, {closure#1}(), {closure#2}(), ProductExportBatchStatusService, {closure#3}(), ProcessProductUpdateItemJobBackupFlowTest, {closure#11}() (+1 more)

### Community 40 - "ShopLanguage.php"
Cohesion: 0.15
Nodes (8): {closure#1}(), {closure#10}(), {closure#2}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#8}(), {closure#9}()

### Community 41 - "Brand"
Cohesion: 0.05
Nodes (16): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+8 more)

### Community 42 - "InteractsWithShopApiTest.php"
Cohesion: 0.16
Nodes (8): {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), dateTime(), InteractsWithShopApiTest, isOpenCart(), send()

### Community 43 - "OpaChirikPanelProvider.php"
Cohesion: 0.06
Nodes (8): LogFilamentErrors, SetDefaultLocalePrefix, OpaChirikPanelProvider, get_allowed_locales(), string_to_array(), {closure#1}(), {closure#2}(), {closure#3}()

### Community 44 - "InteractsWithShopApi"
Cohesion: 0.16
Nodes (3): {closure#1}(), InteractsWithShopApi, validate_url()

### Community 46 - "Product"
Cohesion: 0.09
Nodes (15): {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#4}(), {closure#42}(), {closure#44}(), {closure#45}() (+7 more)

### Community 47 - "ProductExportQueueService.php"
Cohesion: 0.17
Nodes (6): {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), ProductExportQueueService

### Community 50 - "ProductImportItemsRelationManager.php"
Cohesion: 0.05
Nodes (8): {closure#1}(), {closure#23}(), {closure#24}(), {closure#37}(), {closure#38}(), {closure#61}(), {closure#63}(), {closure#65}()

### Community 51 - "Illuminate\Support\Collection"
Cohesion: 0.10
Nodes (15): {closure#15}(), {closure#16}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#8}(), {closure#9}(), {closure#60}() (+7 more)

### Community 52 - "ProcessProductImportBatchJob.php"
Cohesion: 0.08
Nodes (7): ProductImportAttributePairsException, {closure#1}(), {closure#10}(), {closure#23}(), {closure#24}(), {closure#5}(), {closure#9}()

### Community 53 - "PHPUnit\Framework\TestCase"
Cohesion: 0.06
Nodes (4): ProductFormImmutableFieldsTest, ExampleTest, ProductUpdateItemsNoInlineEditTest, ProductExportItemBatchableCompatibilityTest

### Community 58 - "ProductDeleteResource"
Cohesion: 0.05
Nodes (11): DownloadBatchErrorLogAction, ViewProductDeleteBatch, ProductDeleteResource, {closure#6}(), {closure#7}(), ProductDeletesTable, ViewProductImportBatch, ProductImportBatchResource (+3 more)

### Community 60 - "CategoryDescription"
Cohesion: 0.11
Nodes (5): {closure#7}(), CategoryDescription, {closure#14}(), {closure#15}(), ProductSearchTablesTest

### Community 62 - "Filament\Tables\Table"
Cohesion: 0.10
Nodes (10): AdminNavigationGroupEnum, Catalog, ProductManagement, Shops, Users, AttributeResource, ProductResource, ShopsTable (+2 more)

### Community 64 - "SdkClientGuardTest.php"
Cohesion: 0.12
Nodes (4): {closure#1}(), {closure#2}(), {closure#3}(), SdkClientGuardTest

### Community 66 - "ProcessProductUpdateItemJob"
Cohesion: 0.08
Nodes (5): {closure#2}(), {closure#4}(), ProcessProductUpdateItemJob, normalize_array_payload(), ProcessProductUpdateItemJobTest

### Community 67 - "ProcessProductExportItemJob"
Cohesion: 0.10
Nodes (9): ProductExportItemsStatusEnum, EXPORTED, FAILED, NORMALIZED, PARTIAL_FAILED, PROCESSING, QUEUED, ProcessProductExportItemJob (+1 more)

### Community 69 - "ProcessAttributeNameTranslationJob"
Cohesion: 0.10
Nodes (8): CreateCategory, CreateProduct, ProcessAttributeNameTranslationJob, ProcessCategoryNameTranslationJob, AiTranslationPromptBuilderService, {closure#4}(), {closure#1}(), {closure#2}()

### Community 70 - "ProcessCatalogProductRestoreBatchJobTest.php"
Cohesion: 0.06
Nodes (18): {closure#2}(), {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}() (+10 more)

### Community 72 - "ProductUpdateScopeService.php"
Cohesion: 0.22
Nodes (5): {closure#1}(), {closure#2}(), {closure#4}(), {closure#5}(), ProductUpdateScopeService

### Community 73 - "ProductResourceOptionsService.php"
Cohesion: 0.05
Nodes (9): {closure#1}(), {closure#11}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#7}(), {closure#9}() (+1 more)

### Community 76 - "Attribute"
Cohesion: 0.09
Nodes (14): AttributesTable, {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#3}(), {closure#4}(), {closure#5}() (+6 more)

### Community 77 - "string_value"
Cohesion: 0.14
Nodes (7): {closure#1}(), {closure#3}(), {closure#5}(), {closure#7}(), {closure#8}(), string_value(), {closure#4}()

### Community 80 - "ProcessProductUpdateItemJobBackupFlowTest.php"
Cohesion: 0.09
Nodes (19): ProductUpdateItemsStatusEnum, FAILED, NEW, NORMALIZED, NOT_QUEUED, PROCESSING, SUCCESSED, {closure#1}() (+11 more)

### Community 83 - "Illuminate\Http\Client\Response"
Cohesion: 0.13
Nodes (8): {closure#4}(), {closure#1}(), {closure#2}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}()

### Community 84 - "ProductDeleteBatch"
Cohesion: 0.14
Nodes (6): {closure#1}(), {closure#2}(), {closure#2}(), ProductDeleteBatch, {closure#1}(), StoppedDocumentPreparationTest

### Community 85 - "ProcessProductExportItemJobFailureTest.php"
Cohesion: 0.04
Nodes (58): {closure#1}(), {closure#2}(), {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#2}() (+50 more)

### Community 86 - "UserResource"
Cohesion: 0.14
Nodes (3): CreateUser, EditUser, UserResource

### Community 87 - "Throwable"
Cohesion: 0.10
Nodes (3): ProductBatchErrorAuditService, ProductRestoreBatchStatusService, ProductUpdateBatchStatusService

### Community 88 - "ProductExportRecoveryServiceTest.php"
Cohesion: 0.24
Nodes (4): {closure#1}(), {closure#2}(), {closure#3}(), ProductExportRecoveryServiceTest

### Community 89 - "ProductUpdateBatch"
Cohesion: 0.08
Nodes (18): CreateProductUpdateBatch, {closure#2}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}() (+10 more)

### Community 90 - "ProcessProductShopBindingJob"
Cohesion: 0.09
Nodes (9): ProcessProductShopBindingJob, channel(), ProcessProductShopBindingJobLoggingTest, ProcessProductShopBindingUniqueDispatchTest, ProcessProductShopBindingJobTest, {closure#1}(), {closure#2}(), {closure#3}() (+1 more)

### Community 91 - "StoppedProductImportTest.php"
Cohesion: 0.12
Nodes (10): {closure#2}(), RunsAbandonedJobs, {closure#1}(), {closure#3}(), {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}() (+2 more)

### Community 93 - "ProcessProductRestoreBatchJobTest.php"
Cohesion: 0.11
Nodes (13): channel(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#2}(), {closure#3}(), {closure#4}() (+5 more)

### Community 100 - "ShopResource"
Cohesion: 0.15
Nodes (3): CreateShop, EditShop, ShopResource

### Community 103 - "AdminPagesRenderTest.php"
Cohesion: 0.08
Nodes (9): CreateAttribute, ListAttributes, ListBrands, ListManufacturers, ListProducts, ListProductDeletes, ListProductImportBatches, ListShops (+1 more)

### Community 104 - "ProductUpdateQueueService"
Cohesion: 0.07
Nodes (24): ProductUpdateQueueService, {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#2}(), {closure#3}(), {closure#4}() (+16 more)

### Community 107 - "ProcessProductImportBatchSeoUrlsLanguagesTest.php"
Cohesion: 0.06
Nodes (28): {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#17}() (+20 more)

### Community 108 - "ProductBatchErrorAuditServiceTest.php"
Cohesion: 0.14
Nodes (4): {closure#1}(), {closure#2}(), {closure#3}(), ProductBatchErrorAuditServiceTest

### Community 109 - "AiTranslationHashCacheServicesTest.php"
Cohesion: 0.09
Nodes (3): {closure#1}(), AiTranslationCache, AiTranslationHashCacheServicesTest

### Community 112 - "AttributeDescription"
Cohesion: 0.09
Nodes (3): AttributeDescription, {closure#2}(), {closure#4}()

### Community 113 - "BrandsTable.php"
Cohesion: 0.07
Nodes (17): {closure#1}(), {closure#10}(), {closure#11}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}() (+9 more)

### Community 114 - "ProcessCatalogProductRestoreBatchJob"
Cohesion: 0.09
Nodes (10): ProcessCatalogProductRestoreBatchJob, {closure#2}(), {closure#5}(), ProductRestoreQueueService, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}() (+2 more)

### Community 116 - "RetryFailedExportsDialog"
Cohesion: 0.22
Nodes (4): RetryFailedExportsDialog, {closure#56}(), {closure#67}(), {closure#23}()

### Community 117 - "Filament\Schemas\Schema"
Cohesion: 0.08
Nodes (11): ProductDeleteForm, ProductImportBatchForm, ProductUpdateBatchForm, ShopLanguageForm, ShopLanguagesTable, ShopLanguagesRelationManager, ShopForm, CommonTextFormTrait (+3 more)

### Community 118 - "EditProduct"
Cohesion: 0.15
Nodes (4): {closure#3}(), EditProduct, EditProductApiSaveSanitizationTest, EditProductImmutableFieldsTest

### Community 120 - "ProductExportRecoveryService.php"
Cohesion: 0.31
Nodes (3): {closure#1}(), {closure#2}(), ProductExportRecoveryService

### Community 123 - "BrandResource"
Cohesion: 0.11
Nodes (4): BrandResource, CreateBrand, BrandForm, BrandsTable

### Community 124 - "autoload-dev"
Cohesion: 0.67
Nodes (3): autoload-dev, psr-4, Tests\\

### Community 129 - "helpers.php"
Cohesion: 0.07
Nodes (21): {closure#13}(), {closure#14}(), {closure#26}(), decode_html_entities(), escape_special_html(), from_json(), get_now_date(), json_decode_throw() (+13 more)

### Community 130 - "AiDbCachedTranslatorAbstract"
Cohesion: 0.05
Nodes (16): AiDbCachedTranslatorAbstract, OpenAiTranslatorService, AiTranslationService, OpenAiRateLimiterService, AttributeDescriptionAiTranslatorService, AttributeNameAiTranslatorService, BrandDescriptionAiTranslatorService, BrandNameAiTranslatorService (+8 more)

### Community 136 - "Illuminate\Database\Eloquent\Collection"
Cohesion: 0.10
Nodes (10): {closure#48}(), {closure#50}(), {closure#52}(), {closure#54}(), {closure#56}(), {closure#1}(), {closure#2}(), {closure#3}() (+2 more)

### Community 139 - ".parent"
Cohesion: 0.09
Nodes (5): channel(), EditProductExternalProductIdTest, ProductFormSeoTabsFallbackTest, ProcessProductImportBatchJobCategoryTreeTest, channel()

### Community 140 - "ProductDeleteBatchesStatusEnum"
Cohesion: 0.13
Nodes (13): ProductDeleteBatchesStatusEnum, CANCELED, COMPLETED, FAILED, NEW, PARTIAL_FAILED, PROCESSING, ProductDeleteItemsStatusEnum (+5 more)

### Community 141 - "ProductUpdateBackupSnapshot.php"
Cohesion: 0.22
Nodes (3): {closure#4}(), {closure#5}(), {closure#6}()

### Community 143 - "NormalizesSeoSlug"
Cohesion: 0.11
Nodes (9): HasCyrillicTransliterationMaps, NormalizesSeoSlug, DefaultSeoSlugService, DeSeoSlugService, EnSeoSlugService, ProductSeoKeywordService, RuSeoSlugService, UaSeoSlugService (+1 more)

### Community 145 - "0001_01_01_000002_create_jobs_table.php"
Cohesion: 0.33
Nodes (5): {closure#1}(), {closure#2}(), {closure#3}(), down(), up()

### Community 146 - "compilerOptions"
Cohesion: 0.07
Nodes (29): compilerOptions, allowImportingTsExtensions, allowJs, allowSyntheticDefaultImports, baseUrl, declaration, downlevelIteration, esModuleInterop (+21 more)

### Community 147 - "0001_01_01_000000_create_users_table.php"
Cohesion: 0.33
Nodes (5): {closure#1}(), {closure#2}(), {closure#3}(), down(), up()

### Community 149 - "package.json"
Cohesion: 0.07
Nodes (27): author, email, name, devDependencies, concurrently, laravel-vite-plugin, tailwindcss, @tailwindcss/vite (+19 more)

### Community 150 - "2026_02_19_190100_create_manufacturers_tables.php"
Cohesion: 0.05
Nodes (26): {closure#1}(), {closure#2}(), down(), up(), {closure#1}(), {closure#2}(), down(), up() (+18 more)

### Community 155 - "ProductShopBindingService.php"
Cohesion: 0.03
Nodes (35): ProductDiscount, ProductImage, ProductSpecial, ProductToAttribute, SeoUrl, {closure#1}(), {closure#1}(), {closure#2}() (+27 more)

### Community 158 - "2026_02_19_160545_add_jsonb_indexes_to_product_export_items_table.php"
Cohesion: 0.40
Nodes (4): {closure#1}(), {closure#2}(), down(), up()

### Community 159 - "2026_12_24_110000_drop_unique_scope_from_product_backups_table.php"
Cohesion: 0.40
Nodes (4): {closure#1}(), {closure#2}(), down(), up()

### Community 200 - "Longman\TelegramBot\Entities\Update"
Cohesion: 0.44
Nodes (5): get_telegram_doc(), get_telegram_message(), get_telegram_photo(), is_telegram_has_doc(), is_telegram_has_photo()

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
Cohesion: 0.18
Nodes (4): AppServiceProvider, {closure#1}(), {closure#3}(), AppServiceProviderTest

### Community 249 - "psr-4"
Cohesion: 0.33
Nodes (6): autoload, files, psr-4, App\\, Database\\Factories\\, Database\\Seeders\\

## Knowledge Gaps
- **76 isolated node(s):** `EXCEL_FILE`, `GOOGLE_SHEET`, `ADMIN_PANEL`, `LOCAL_PRODUCTS`, `NEW` (+71 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 1171 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **119 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Product` connect `Product` to `Illuminate\Support\Str`, `TestCase`, `Illuminate\Support\Facades\DB`, `Illuminate\Database\Eloquent\Builder`, `ProductShopBindingService`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `Illuminate\Database\Eloquent\Model`, `ProductForm.php`, `array_value`, `ProductBackups`, `ProductUpdateDeleteActionsTest`, `ProductImportItemsRestoreFromBackupTest.php`, `ProductEditStateBuilderService`, `ProductImportItem`, `ProductUpdateBatchesStatusEnum`, `ProductImportItemsRelationManager`, `ProductImportActionsTest.php`, `EditProduct.php`, `Category.php`, `.schema`, `Illuminate\Database\Schema\Blueprint`, `Illuminate\Database\Eloquent\Relations\HasMany`, `Shop`, `ProductsTableDeleteQueueTest.php`, `ProductBatchJobsErrorAuditTest.php`, `ProductPayloadBuilderService.php`, `ShopLanguage`, `integer_value`, `ProductShop`, `ProcessProductDeleteBatchJobDocumentTest`, `ProductExportItem`, `Brand`, `ProcessCatalogProductRestoreItemJobTest`, `ProductBatchJobsErrorAuditTest`, `ProductImportItemsRelationManager.php`, `ProcessProductImportBatchJob.php`, `PHPUnit\Framework\TestCase`, `ProductSearchTablesTest.php`, `ProductsTable`, `ProductImportItemProductLinkingTest.php`, `CategoryDescription`, `Filament\Tables\Table`, `ProductEditPersistenceService`, `ProcessProductUpdateItemJob`, `ProcessProductExportItemJob`, `.sendDefaultBackupRequest`, `ProcessAttributeNameTranslationJob`, `ProcessCatalogProductRestoreBatchJobTest.php`, `StoppedProductImportTest`, `string_value`, `ProcessProductUpdateItemJobBackupFlowTest.php`, `ProductUpdateLocalApplier`, `ProductShopBindingServiceAttributeTranslationTest.php`, `ProcessProductExportItemJobFailureTest.php`, `Throwable`, `ProductUpdateBatch`, `StoppedProductImportTest.php`, `ProcessProductImportBatchJobExcelFullCycleDuplicatesTest`, `ProcessProductRestoreBatchJobTest.php`, `.test_it_builds_export_payload_only_from_target_shop_scoped_categories_and_attributes`, `Illuminate\Database\Eloquent\Relations\BelongsToMany`, `ProductUpdateCatalogEntityResolver`, `ProcessProductDeleteItemJob`, `ProductUpdateQueueService`, `ProcessProductUpdateBatchJobDocumentTest`, `ProcessProductImportBatchSeoUrlsLanguagesTest.php`, `AiTranslationHashCacheServicesTest.php`, `AttributeDescription`, `ProcessCatalogProductRestoreBatchJob`, `EditProduct`, `CatalogProductActionsTest`, `ItemsFinishedWhileQueueingTest`, `ProductForm`, `.buildProductsPayloadFromSheetsRowBased`, `AiDbCachedTranslatorAbstract`, `ProductImportActionsTest`, `ProductUpdateInstructionsBuilder`, `.setUp`, `ProductUpdateBackupSnapshot.php`, `ProductTranslationDispatchTest`, `ProductUpdateBackupSnapshot`, `EditProductPageTest`, `CatalogUpdateFieldModesTest`, `ProductShopBindingService.php`, `.saveEditedProduct`, `ProcessProductRestoreBatchJobTest`?**
  _High betweenness centrality (0.118) - this node is a cross-community bridge._
- **What connects `EXCEL_FILE`, `GOOGLE_SHEET`, `ADMIN_PANEL` to the rest of the system?**
  _76 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `Category` be split into smaller, more focused modules?**
  _Cohesion score 0.05858585858585859 - nodes in this community are weakly interconnected._
- **Why does `Shop` connect `Shop` to `Category`, `TestCase`, `ProductImportActionsTest`, `Illuminate\Support\Facades\DB`, `Illuminate\Database\Eloquent\Builder`, `ProductShopBindingService`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `Illuminate\Database\Eloquent\Model`, `ProductForm.php`, `.setUp`, `ProductBackups`, `ProductUpdateDeleteActionsTest`, `User`, `ProductUpdateBatchesStatusEnum`, `ProductImportItemsRelationManager`, `ProductImportActionsTest.php`, `ProductUpdateItem`, `EditProductPageTest`, `Category.php`, `ProductDeleteItem`, `CatalogUpdateFieldModesTest`, `Illuminate\Database\Schema\Blueprint`, `{closure#11}`, `Illuminate\Database\Eloquent\Relations\HasMany`, `ProductShopBindingService.php`, `ProductBatchJobsErrorAuditTest.php`, `ProductImportBatch`, `ProcessProductDeleteBatchJobDocumentTest`, `ProductExportItem`, `Brand`, `InteractsWithShopApiTest.php`, `InteractsWithShopApi`, `ProcessCatalogProductRestoreItemJobTest`, `ProductImportItemsRelationManager.php`, `ProcessProductImportBatchJob.php`, `Filament\Tables\Table`, `ProcessProductUpdateItemJob`, `ProcessProductExportItemJob`, `.sendDefaultBackupRequest`, `ProcessCatalogProductRestoreBatchJobTest.php`, `StoppedProductImportTest`, `Attribute`, `string_value`, `CatalogEntityShopScopedDuplicationTest.php`, `ProcessProductUpdateItemJobBackupFlowTest.php`, `ProductShopBindingServiceAttributeTranslationTest.php`, `Illuminate\Http\Client\Response`, `ProcessProductExportItemJobFailureTest.php`, `ProductUpdateBatch`, `StoppedProductImportTest.php`, `.test_it_builds_export_payload_only_from_target_shop_scoped_categories_and_attributes`, `Illuminate\Database\Eloquent\Relations\BelongsToMany`, `ProcessProductDeleteItemJob`, `AdminPagesRenderTest.php`, `ProductUpdateQueueService`, `ProcessProductUpdateBatchJobDocumentTest`, `BrandsTable.php`, `CatalogReferenceResourcesTest`, `Filament\Schemas\Schema`, `CatalogProductActionsTest`, `ItemsFinishedWhileQueueingTest`, `ProductForm`?**
  _High betweenness centrality (0.102) - this node is a cross-community bridge._
- **Should `Illuminate\Support\Str` be split into smaller, more focused modules?**
  _Cohesion score 0.09359605911330049 - nodes in this community are weakly interconnected._
- **Why does `TestCase` connect `TestCase` to `ProductImportActionsTest`, `.setUp`, `array_value`, `.parent`, `ProductUpdateDeleteActionsTest`, `ProductDeleteBatchesStatusEnum`, `ProductTranslationDispatchTest`, `User`, `ProductUpdateBatchesStatusEnum`, `ProductImportActionsTest.php`, `EditProductPageTest`, `CatalogUpdateFieldModesTest`, `.schema`, `Illuminate\Database\Schema\Blueprint`, `CreateProductImportBatchGoogleSheetsAsyncTest`, `ModelReadMethodsTest`, `CategoryAttributeDeletionCascadeTest`, `Shop`, `ProductBatchJobsErrorAuditTest.php`, `ProductImportBatch`, `TestIsolationGuardTest`, `ProcessProductRestoreBatchJobTest`, `ProductShop`, `ProcessProductDeleteBatchJobDocumentTest`, `ProductExportItem`, `InteractsWithShopApiTest.php`, `ProcessCatalogProductRestoreItemJobTest`, `ProductBatchJobsErrorAuditTest`, `ProductDeleteBatchStatusServiceTest`, `ProductUpdateBatchStatusServiceTest`, `SdkClientGuardTest.php`, `ProcessProductUpdateItemJob`, `ProcessProductExportItemJob`, `ProcessCatalogProductRestoreBatchJobTest.php`, `StoppedProductImportTest`, `ProcessProductUpdateItemJobBackupFlowTest.php`, `ProductDeleteBatch`, `ProcessProductExportItemJobFailureTest.php`, `ProductExportRecoveryServiceTest.php`, `ProcessProductShopBindingJob`, `ProcessProductImportBatchJobGoogleSheetsAsyncExportTest`, `ProcessProductImportBatchJobExcelFullCycleDuplicatesTest`, `ProcessProductRestoreBatchJobTest.php`, `.test_it_builds_export_payload_only_from_target_shop_scoped_categories_and_attributes`, `StoppedProductImportTest.php`, `ProductUpdateCatalogEntityResolver`, `ProductRestoreBatchStatusServiceTest`, `ProcessProductDeleteItemJob`, `AdminPagesRenderTest.php`, `ProductUpdateQueueService`, `ProcessProductUpdateBatchJobDocumentTest`, `ProcessProductImportBatchSeoUrlsLanguagesTest.php`, `ProductBatchErrorAuditServiceTest.php`, `ProcessCatalogProductRestoreBatchJob`, `CatalogReferenceResourcesTest`, `CatalogProductActionsTest`, `AppServiceProvider.php`, `BatchErrorLogDownloadTest`, `ItemsFinishedWhileQueueingTest`?**
  _High betweenness centrality (0.079) - this node is a cross-community bridge._
- **Should `TestCase` be split into smaller, more focused modules?**
  _Cohesion score 0.06676342525399129 - nodes in this community are weakly interconnected._