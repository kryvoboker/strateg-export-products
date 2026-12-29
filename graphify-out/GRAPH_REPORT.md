# Graph Report - import-number-values  (2026-12-29)

## Corpus Check
- 423 files · ~169,289 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 35 file(s) not represented in the graph (top: (none) 19, .xml 9, .neon 5)

## Summary
- 4761 nodes · 12870 edges · 218 communities (106 shown, 112 thin omitted)
- Extraction: 96% EXTRACTED · 4% INFERRED · 0% AMBIGUOUS · INFERRED: 541 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `5f914002`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- Category
- RunsApplicationMigrations
- Filament\Resources\Pages\EditRecord
- ProductImportItem
- RuntimeException
- Illuminate\Database\Eloquent\Builder
- ProductShopBindingService
- Illuminate\Database\Eloquent\Model
- ProcessProductUpdateBatchJobDocumentTest
- ProductForm.php
- CategoriesTable.php
- User
- ProductImportBatchesStatusEnum
- PHPUnit\Framework\TestCase
- ProductEditStateBuilderService
- AdminPagesRenderTest
- ProcessProductUpdateItemJobBackupFlowTest.php
- ProductUpdateBatchesStatusEnum
- ProductImportItemsRelationManager
- ProductUpdateItem
- ProcessAttributeNameTranslationJob
- Illuminate\Support\Str
- UserFactory
- ProductDeleteItem
- .schema
- Illuminate\Database\Schema\Blueprint
- CatalogReferenceResourcesTest
- ProductUpdateSheet
- Shop
- ProductsTableDeleteQueueTest.php
- ProductImportActionsTest.php
- ProductImportBatch
- normalize_array_payload
- CategoryDescription
- OpaChirikPanelProvider.php
- ProcessProductImportBatchJobValuesTest
- integer_value
- ProductShop
- ProcessProductDeleteBatchJobDocumentTest
- ProductExportItem
- ShopLanguage.php
- ProductsTableLocalUpdateQueueTest.php
- InteractsWithShopApiTest.php
- .handle
- Illuminate\Http\Client\Response
- ProcessCatalogProductRestoreItemJobTest
- Product
- ProductExportQueueService.php
- ProductBatchJobsErrorAuditTest
- ProcessProductImportBatchJob
- CatalogProductActionsTest
- Illuminate\Support\Collection
- ProcessProductImportBatchJob.php
- Illuminate\Database\Capsule\Manager
- UserResource
- Brand
- ProductDeleteBatchStatusServiceTest
- ProductImportBatchResource
- ProcessCatalogProductRestoreBatchJob
- ProcessProductImportBatchJobNumbersTest
- ProductUpdateProductResolver
- Filament\Tables\Table
- ProductUpdateBatchStatusServiceTest
- SdkClientGuardTest.php
- ProductBackupRestoreServiceUnusedSelectionTest.php
- ProcessProductUpdateItemJob
- ProcessProductExportItemJob
- ProductUpdateQueueServiceTest.php
- Illuminate\Database\Eloquent\Collection
- ProcessCatalogProductRestoreBatchJobTest.php
- ModelReadMethodsTest
- ProductExportQueueServiceTest
- ProductResourceOptionsService.php
- StoppedProductImportTest
- FakeAiTranslationService
- .parent
- ProductUpdateDeleteActionsTest
- ProductDeleteResource
- ProcessProductImportBatchJobAutoBindShopIdTest
- ProductImportSheet
- ProcessProductRestoreBatchJobTest.php
- ListProductUpdateBatches
- ProcessProductImportBatchJobGoogleSheetsAsyncExportTest
- ProcessProductExportItemJobFailureTest.php
- ProductUpdateQueueService
- ProductImportWorksheetReader.php
- ProductExportRecoveryServiceTest.php
- ProductUpdateBatch
- ProcessProductShopBindingJob
- ProductBackupRestoreService
- ProcessProductImportBatchJobExcelFullCycleDuplicatesTest
- ProductNumberText
- ProcessProductExportItemJobShopScopePayloadTest.php
- ProcessProductShopBindingJobLoggingTest.php
- RetryFailedExportsDialog
- ProductUpdateLocalApplier
- ProductRestoreBatchStatusServiceTest
- ProcessProductDeleteItemJob
- ProcessProductImportBatchJobCategoryTreeTest
- ProcessProductUpdateBatchJob
- ApiTelegramMessageService
- AdminPagesRenderTest.php
- ItemsFinishedWhileQueueingTest
- ProductBackups
- ProductImportItemProductLinkingTest
- .test_it_creates_seo_urls_for_all_active_shop_languages_after_import_and_binding
- ProductBatchErrorAuditServiceTest
- AiTranslationHashCacheServicesTest.php
- ProductExportRecoveryService.php
- 2026_02_23_124552_add_jsonb_indexes_to_product_delete_items_table.php
- Filament\Forms\Components\DateTimePicker
- AttributesTable.php
- TestCase
- CategoryResource
- ShopResource
- Filament\Schemas\Schema
- EditProduct
- 2026_12_24_110000_drop_unique_scope_from_product_backups_table.php
- ProductDeleteBatch
- CreateProductImportBatchGoogleSheetsAsyncTest.php
- BatchErrorLogDownloadTest
- EditProductAttributeNullLanguagePersistenceTest.php
- autoload-dev
- AttributeResource
- ProductExportQueueServiceTest.php
- ApiUpdateModeSchema
- ProductShopBindingQueueServiceTest.php
- helpers.php
- AiDbCachedTranslatorAbstract
- ProductImportActionsTest
- ProductUpdateDocumentReader
- {closure#1}
- 2026_02_19_190200_create_brands_tables.php
- ProductEditStateBuilderServiceTest
- .test_it_stops_update_flow_when_backup_request_fails
- ProductUpdateProductResolver.php
- ShopLanguage
- ProductDeleteBatchesStatusEnum
- .getCategoryOptionsByScope
- ProductTranslationDispatchTest
- NormalizesSeoSlug
- compilerOptions
- EditProductPageTest
- package.json
- AppServiceProvider.php
- CatalogUpdateFieldModesTest
- ProductImportPayloadTranslationService
- ProductToAttribute
- ProductBatchErrorAuditServiceTest.php
- ProductUpdateInstructionsBuilder
- .setUp
- SdkClientGuardTest
- SingleProductExportToShopOneLiveTest.php
- 0001_01_01_000002_create_jobs_table.php
- CreateProductImportBatch
- ProductImportItemsRelationManager.php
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
- ProductImportBatchesSourceTypeEnum
- string_value
- psr-4
- category-children-browser.blade.php
- category-children-browser-node.blade.php
- vite-env.d.ts
- Controller.php

## God Nodes (most connected - your core abstractions)
1. `Product` - 297 edges
2. `Shop` - 230 edges
3. `ProductUpdateItem` - 174 edges
4. `ProductImportItem` - 171 edges
5. `ProductImportBatch` - 165 edges
6. `ProductShop` - 160 edges
7. `ProductUpdateBatch` - 150 edges
8. `TestCase` - 144 edges
9. `ShopLanguage` - 127 edges
10. `Category` - 119 edges

## Surprising Connections (you probably didn't know these)
- `{closure#2}()` --calls--> `string_value()`  [INFERRED]
  app-code/app/app/Jobs/ProcessProductImportBatchJob.php → app-code/app/app/Supports/helpers.php
- `{closure#6}()` --calls--> `string_value()`  [INFERRED]
  app-code/app/app/Jobs/ProcessProductImportBatchJob.php → app-code/app/app/Supports/helpers.php
- `{closure#5}()` --calls--> `integer_value()`  [INFERRED]
  app-code/app/app/Models/Products/ProductBackups.php → app-code/app/app/Supports/helpers.php
- `{closure#1}()` --calls--> `integer_value()`  [INFERRED]
  app-code/app/app/Models/Products/ProductShop.php → app-code/app/app/Supports/helpers.php
- `{closure#1}()` --calls--> `string_value()`  [INFERRED]
  app-code/app/app/Models/Shops/Shop.php → app-code/app/app/Supports/helpers.php

## Import Cycles
- None detected.

## Communities (218 total, 112 thin omitted)

### Community 0 - "Category"
Cohesion: 0.03
Nodes (17): CategoriesTable, Attribute, {closure#1}(), {closure#2}(), Category, {closure#1}(), {closure#2}(), {closure#3}() (+9 more)

### Community 1 - "RunsApplicationMigrations"
Cohesion: 0.09
Nodes (16): ProductImportItemsStatusEnum, FAILED, NEW, NORMALIZED, NOT_QUEUED, PROCESSING, SUCCESSED, RunsApplicationMigrations (+8 more)

### Community 2 - "Filament\Resources\Pages\EditRecord"
Cohesion: 0.09
Nodes (7): EditAttribute, {closure#2}(), EditManufacturer, EditProductDelete, CreateShopLanguage, CommonTrait, EditPageTrait

### Community 3 - "ProductImportItem"
Cohesion: 0.07
Nodes (21): {closure#10}(), {closure#11}(), {closure#12}(), {closure#14}(), {closure#21}(), {closure#22}(), {closure#31}(), {closure#33}() (+13 more)

### Community 4 - "RuntimeException"
Cohesion: 0.14
Nodes (4): {closure#1}(), ProcessProductRestoreBatchJob, ProcessProductTranslationJob, ProductPayloadBuilderService

### Community 5 - "Illuminate\Database\Eloquent\Builder"
Cohesion: 0.05
Nodes (51): {closure#1}(), {closure#14}(), {closure#15}(), {closure#17}(), {closure#18}(), {closure#20}(), {closure#21}(), {closure#23}() (+43 more)

### Community 6 - "ProductShopBindingService"
Cohesion: 0.06
Nodes (7): CategoryProduct, ProductToManufacturerBrand, {closure#11}(), {closure#4}(), {closure#8}(), ProductShopBindingService, ProductShopBindingServiceExternalMappingsTest

### Community 7 - "Illuminate\Database\Eloquent\Model"
Cohesion: 0.04
Nodes (7): AttributeShop, BrandShop, CategoryShop, ManufacturerShop, {closure#1}(), {closure#5}(), UserGroupToShop

### Community 9 - "ProductForm.php"
Cohesion: 0.04
Nodes (9): {closure#2}(), {closure#2}(), {closure#3}(), {closure#7}(), {closure#2}(), {closure#1}(), {closure#14}(), {closure#15}() (+1 more)

### Community 10 - "CategoriesTable.php"
Cohesion: 0.08
Nodes (16): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}() (+8 more)

### Community 12 - "ProductImportBatchesStatusEnum"
Cohesion: 0.15
Nodes (9): ProductImportBatchesStatusEnum, CANCELED, COMPLETED, FAILED, NEW, PARTIAL_FAILED, PROCESSING, {closure#1}() (+1 more)

### Community 13 - "PHPUnit\Framework\TestCase"
Cohesion: 0.09
Nodes (3): ProductFormImmutableFieldsTest, ExampleTest, ProductUpdateItemsNoInlineEditTest

### Community 16 - "ProcessProductUpdateItemJobBackupFlowTest.php"
Cohesion: 0.09
Nodes (19): ProductUpdateItemsStatusEnum, FAILED, NEW, NORMALIZED, NOT_QUEUED, PROCESSING, SUCCESSED, {closure#1}() (+11 more)

### Community 17 - "ProductUpdateBatchesStatusEnum"
Cohesion: 0.20
Nodes (8): ProductUpdateBatchesStatusEnum, CANCELED, COMPLETED, FAILED, NEW, PARTIAL_FAILED, PROCESSING, ProcessCatalogProductRestoreBatchJobTest

### Community 18 - "ProductImportItemsRelationManager"
Cohesion: 0.07
Nodes (13): {closure#36}(), {closure#40}(), {closure#41}(), {closure#42}(), {closure#44}(), {closure#45}(), {closure#47}(), {closure#49}() (+5 more)

### Community 19 - "ProductUpdateItem"
Cohesion: 0.07
Nodes (26): {closure#1}(), {closure#10}(), {closure#11}(), {closure#14}(), {closure#16}(), {closure#17}(), {closure#18}(), {closure#19}() (+18 more)

### Community 20 - "ProcessAttributeNameTranslationJob"
Cohesion: 0.11
Nodes (6): CreateBrand, CreateManufacturer, CreateProduct, ProcessAttributeNameTranslationJob, ProcessCategoryNameTranslationJob, AiTranslationPromptBuilderService

### Community 21 - "Illuminate\Support\Str"
Cohesion: 0.08
Nodes (3): ProductBatchErrorAuditService, ProductDeleteBatchStatusService, AiPromptHasherService

### Community 22 - "UserFactory"
Cohesion: 0.12
Nodes (3): UserFactory, DatabaseSeeder, UserFactoryTest

### Community 23 - "ProductDeleteItem"
Cohesion: 0.10
Nodes (21): {closure#1}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#3}() (+13 more)

### Community 24 - ".schema"
Cohesion: 0.02
Nodes (105): {closure#1}(), {closure#2}(), {closure#3}(), down(), up(), {closure#1}(), {closure#2}(), down() (+97 more)

### Community 25 - "Illuminate\Database\Schema\Blueprint"
Cohesion: 0.03
Nodes (119): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}(), {closure#1}() (+111 more)

### Community 27 - "ProductUpdateSheet"
Cohesion: 0.12
Nodes (5): {closure#23}(), {closure#5}(), {closure#1}(), ProductUpdateSheet, ProductUpdateInstructionsLogicTest

### Community 28 - "Shop"
Cohesion: 0.07
Nodes (14): {closure#16}(), {closure#47}(), {closure#49}(), {closure#51}(), {closure#53}(), {closure#55}(), {closure#12}(), {closure#24}() (+6 more)

### Community 29 - "ProductsTableDeleteQueueTest.php"
Cohesion: 0.09
Nodes (3): channel(), ProductsTableDeleteQueueTest, setUser()

### Community 30 - "ProductImportActionsTest.php"
Cohesion: 0.07
Nodes (15): ProductDeleteBatchesSourceTypeEnum, ADMIN_PANEL, EXCEL_FILE, GOOGLE_SHEET, LOCAL_PRODUCTS, ProductUpdateBatchesSourceTypeEnum, CSV_FILE, EDIT_PRODUCT_API (+7 more)

### Community 31 - "ProductImportBatch"
Cohesion: 0.08
Nodes (18): {closure#2}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}() (+10 more)

### Community 32 - "normalize_array_payload"
Cohesion: 0.12
Nodes (9): {closure#1}(), {closure#2}(), clear_telephone(), normalize_array_payload(), parse_telephone(), string_to_array(), trim_strs_in_arr(), HelpersTest (+1 more)

### Community 33 - "CategoryDescription"
Cohesion: 0.04
Nodes (21): CategoryDescription, SeoUrl, {closure#1}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#17}() (+13 more)

### Community 36 - "integer_value"
Cohesion: 0.10
Nodes (5): {closure#3}(), {closure#4}(), {closure#1}(), {closure#1}(), integer_value()

### Community 37 - "ProductShop"
Cohesion: 0.06
Nodes (9): ProductForm, {closure#43}(), {closure#65}(), {closure#72}(), {closure#13}(), {closure#20}(), {closure#52}(), ProductShop (+1 more)

### Community 39 - "ProductExportItem"
Cohesion: 0.07
Nodes (7): {closure#1}(), ProductExportItem, {closure#1}(), {closure#2}(), ProductExportBatchStatusService, {closure#3}(), {closure#11}()

### Community 40 - "ShopLanguage.php"
Cohesion: 0.13
Nodes (9): {closure#1}(), {closure#10}(), {closure#2}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#8}(), {closure#9}() (+1 more)

### Community 42 - "InteractsWithShopApiTest.php"
Cohesion: 0.16
Nodes (8): {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), dateTime(), InteractsWithShopApiTest, isOpenCart(), send()

### Community 43 - ".handle"
Cohesion: 0.15
Nodes (6): LogFilamentErrors, SetDefaultLocalePrefix, get_allowed_locales(), {closure#1}(), {closure#2}(), {closure#3}()

### Community 44 - "Illuminate\Http\Client\Response"
Cohesion: 0.09
Nodes (11): {closure#4}(), {closure#1}(), {closure#2}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+3 more)

### Community 46 - "Product"
Cohesion: 0.06
Nodes (16): {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#4}(), {closure#42}(), {closure#44}(), {closure#45}() (+8 more)

### Community 47 - "ProductExportQueueService.php"
Cohesion: 0.17
Nodes (6): {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), ProductExportQueueService

### Community 49 - "ProcessProductImportBatchJob"
Cohesion: 0.07
Nodes (6): {closure#1}(), {closure#10}(), {closure#11}(), {closure#7}(), ProcessProductImportBatchJob, list_value()

### Community 51 - "Illuminate\Support\Collection"
Cohesion: 0.07
Nodes (24): AttributeForm, {closure#12}(), {closure#12}(), {closure#20}(), {closure#12}(), {closure#59}(), {closure#62}(), {closure#64}() (+16 more)

### Community 52 - "ProcessProductImportBatchJob.php"
Cohesion: 0.10
Nodes (4): ProductImportAttributePairsException, {closure#2}(), {closure#6}(), {closure#9}()

### Community 53 - "Illuminate\Database\Capsule\Manager"
Cohesion: 0.06
Nodes (3): ProductFormAttributeTabsFallbackTest, {closure#4}(), ProductExportItemBatchableCompatibilityTest

### Community 54 - "UserResource"
Cohesion: 0.12
Nodes (4): CreateUser, EditUser, UsersTable, UserResource

### Community 55 - "Brand"
Cohesion: 0.03
Nodes (11): AttributeDescription, Brand, {closure#1}(), {closure#2}(), BrandDescription, {closure#1}(), {closure#2}(), Manufacturer (+3 more)

### Community 58 - "ProductImportBatchResource"
Cohesion: 0.07
Nodes (10): DownloadBatchErrorLogAction, {closure#41}(), ViewProductDeleteBatch, ViewProductImportBatch, ProductImportBatchResource, ViewProductUpdateBatch, ProductUpdateBatchResource, {closure#7}() (+2 more)

### Community 59 - "ProcessCatalogProductRestoreBatchJob"
Cohesion: 0.09
Nodes (10): ProcessCatalogProductRestoreBatchJob, {closure#2}(), {closure#5}(), ProductRestoreQueueService, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}() (+2 more)

### Community 62 - "Filament\Tables\Table"
Cohesion: 0.06
Nodes (14): AdminNavigationGroupEnum, Catalog, ProductManagement, Shops, Users, BrandResource, BrandsTable, ManufacturerResource (+6 more)

### Community 64 - "SdkClientGuardTest.php"
Cohesion: 0.18
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 66 - "ProcessProductUpdateItemJob"
Cohesion: 0.07
Nodes (3): {closure#2}(), ProcessProductUpdateItemJob, ProcessProductUpdateItemJobTest

### Community 67 - "ProcessProductExportItemJob"
Cohesion: 0.12
Nodes (9): ProductExportItemsStatusEnum, EXPORTED, FAILED, NORMALIZED, PARTIAL_FAILED, PROCESSING, QUEUED, ProcessProductExportItemJob (+1 more)

### Community 68 - "ProductUpdateQueueServiceTest.php"
Cohesion: 0.10
Nodes (16): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#1}(), {closure#10}(), {closure#11}() (+8 more)

### Community 69 - "Illuminate\Database\Eloquent\Collection"
Cohesion: 0.15
Nodes (4): {closure#50}(), {closure#52}(), {closure#54}(), {closure#56}()

### Community 70 - "ProcessCatalogProductRestoreBatchJobTest.php"
Cohesion: 0.11
Nodes (11): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#2}() (+3 more)

### Community 73 - "ProductResourceOptionsService.php"
Cohesion: 0.05
Nodes (12): {closure#1}(), {closure#11}(), {closure#13}(), {closure#14}(), {closure#19}(), {closure#2}(), {closure#3}(), {closure#4}() (+4 more)

### Community 76 - ".parent"
Cohesion: 0.09
Nodes (5): CategoryAttributeDeletionCascadeTest, CategoryFormExternalCategoryIdTest, channel(), EditProductExternalProductIdTest, ProductFormSeoTabsFallbackTest

### Community 78 - "ProductDeleteResource"
Cohesion: 0.17
Nodes (4): ProductDeleteResource, {closure#6}(), {closure#7}(), ProductDeletesTable

### Community 81 - "ProcessProductRestoreBatchJobTest.php"
Cohesion: 0.11
Nodes (13): channel(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#2}(), {closure#3}(), {closure#4}() (+5 more)

### Community 85 - "ProcessProductExportItemJobFailureTest.php"
Cohesion: 0.04
Nodes (58): {closure#1}(), {closure#2}(), {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#2}() (+50 more)

### Community 86 - "ProductUpdateQueueService"
Cohesion: 0.07
Nodes (15): ProductUpdateBatchStatusService, ProductUpdateQueueService, {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#2}(), {closure#3}() (+7 more)

### Community 88 - "ProductExportRecoveryServiceTest.php"
Cohesion: 0.24
Nodes (4): {closure#1}(), {closure#2}(), {closure#3}(), ProductExportRecoveryServiceTest

### Community 89 - "ProductUpdateBatch"
Cohesion: 0.08
Nodes (17): CreateProductUpdateBatch, {closure#2}(), {closure#11}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+9 more)

### Community 90 - "ProcessProductShopBindingJob"
Cohesion: 0.18
Nodes (5): ProcessProductShopBindingJob, {closure#1}(), {closure#1}(), ProcessProductShopBindingUniqueDispatchTest, ProcessProductShopBindingJobTest

### Community 94 - "ProcessProductExportItemJobShopScopePayloadTest.php"
Cohesion: 0.07
Nodes (25): {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#17}() (+17 more)

### Community 96 - "RetryFailedExportsDialog"
Cohesion: 0.22
Nodes (4): RetryFailedExportsDialog, {closure#56}(), {closure#67}(), {closure#23}()

### Community 103 - "AdminPagesRenderTest.php"
Cohesion: 0.05
Nodes (12): CreateAttribute, ListAttributes, EditBrand, ListBrands, ListManufacturers, ListProducts, ListProductDeletes, ListProductImportBatches (+4 more)

### Community 105 - "ProductBackups"
Cohesion: 0.07
Nodes (6): ProductBackups, ProcessProductRestoreBatchJobTest, channel(), ProductImportItemsRestoreFromBackupTest, channel(), ProductBackupsRetentionTest

### Community 109 - "AiTranslationHashCacheServicesTest.php"
Cohesion: 0.09
Nodes (3): {closure#1}(), AiTranslationCache, AiTranslationHashCacheServicesTest

### Community 110 - "ProductExportRecoveryService.php"
Cohesion: 0.13
Nodes (5): ProcessQueueOnceCommand, RecoverStaleProductExportsCommand, {closure#1}(), {closure#2}(), ProductExportRecoveryService

### Community 111 - "2026_02_23_124552_add_jsonb_indexes_to_product_delete_items_table.php"
Cohesion: 0.40
Nodes (4): {closure#1}(), {closure#2}(), down(), up()

### Community 113 - "AttributesTable.php"
Cohesion: 0.04
Nodes (43): {closure#1}(), {closure#10}(), {closure#11}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}() (+35 more)

### Community 114 - "TestCase"
Cohesion: 0.10
Nodes (6): ExampleTest, OpaChirikPanelLoginPageLoadsTest, TestCase, ProductImportItemsEditModalStayOpenTest, RelationManagerQueryContextTest, TestIsolationGuardTest

### Community 115 - "CategoryResource"
Cohesion: 0.07
Nodes (7): CategoryResource, CreateCategory, EditCategory, {closure#5}(), {closure#6}(), ListCategories, CategoryForm

### Community 116 - "ShopResource"
Cohesion: 0.12
Nodes (4): CreateShop, EditShop, ShopResource, ShopsTable

### Community 117 - "Filament\Schemas\Schema"
Cohesion: 0.06
Nodes (13): BrandForm, ManufacturerForm, ProductDeleteItemsRelationManager, ProductDeleteForm, ProductImportBatchForm, ProductUpdateBatchForm, ShopLanguageForm, ShopLanguagesRelationManager (+5 more)

### Community 118 - "EditProduct"
Cohesion: 0.15
Nodes (4): {closure#3}(), EditProduct, EditProductApiSaveSanitizationTest, EditProductImmutableFieldsTest

### Community 119 - "2026_12_24_110000_drop_unique_scope_from_product_backups_table.php"
Cohesion: 0.40
Nodes (4): {closure#1}(), {closure#2}(), down(), up()

### Community 120 - "ProductDeleteBatch"
Cohesion: 0.09
Nodes (7): {closure#1}(), {closure#2}(), CreateProductDelete, ProcessProductDeleteBatchJob, ProductDeleteBatch, {closure#1}(), StoppedDocumentPreparationTest

### Community 121 - "CreateProductImportBatchGoogleSheetsAsyncTest.php"
Cohesion: 0.32
Nodes (3): {closure#1}(), {closure#2}(), CreateProductImportBatchGoogleSheetsAsyncTest

### Community 123 - "EditProductAttributeNullLanguagePersistenceTest.php"
Cohesion: 0.25
Nodes (4): {closure#1}(), {closure#2}(), {closure#3}(), EditProductAttributeNullLanguagePersistenceTest

### Community 124 - "autoload-dev"
Cohesion: 0.67
Nodes (3): autoload-dev, psr-4, Tests\\

### Community 126 - "ProductExportQueueServiceTest.php"
Cohesion: 0.25
Nodes (6): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#7}()

### Community 128 - "ProductShopBindingQueueServiceTest.php"
Cohesion: 0.25
Nodes (5): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), ProductShopBindingQueueServiceTest

### Community 129 - "helpers.php"
Cohesion: 0.08
Nodes (20): {closure#13}(), {closure#14}(), {closure#25}(), decode_html_entities(), escape_special_html(), from_json(), get_now_date(), json_decode_throw() (+12 more)

### Community 130 - "AiDbCachedTranslatorAbstract"
Cohesion: 0.05
Nodes (15): AiDbCachedTranslatorAbstract, OpenAiTranslatorService, AiTranslationService, AttributeDescriptionAiTranslatorService, AttributeNameAiTranslatorService, BrandDescriptionAiTranslatorService, BrandNameAiTranslatorService, CategoryDescriptionAiTranslatorService (+7 more)

### Community 134 - "2026_02_19_190200_create_brands_tables.php"
Cohesion: 0.33
Nodes (5): {closure#1}(), {closure#2}(), {closure#3}(), down(), up()

### Community 139 - "ShopLanguage"
Cohesion: 0.07
Nodes (13): ProductDescription, ShopLanguage, {closure#12}(), {closure#15}(), {closure#14}(), {closure#19}(), {closure#23}(), {closure#24}() (+5 more)

### Community 140 - "ProductDeleteBatchesStatusEnum"
Cohesion: 0.13
Nodes (13): ProductDeleteBatchesStatusEnum, CANCELED, COMPLETED, FAILED, NEW, PARTIAL_FAILED, PROCESSING, ProductDeleteItemsStatusEnum (+5 more)

### Community 143 - "NormalizesSeoSlug"
Cohesion: 0.11
Nodes (9): HasCyrillicTransliterationMaps, NormalizesSeoSlug, DefaultSeoSlugService, DeSeoSlugService, EnSeoSlugService, ProductSeoKeywordService, RuSeoSlugService, UaSeoSlugService (+1 more)

### Community 146 - "compilerOptions"
Cohesion: 0.07
Nodes (29): compilerOptions, allowImportingTsExtensions, allowJs, allowSyntheticDefaultImports, baseUrl, declaration, downlevelIteration, esModuleInterop (+21 more)

### Community 149 - "package.json"
Cohesion: 0.07
Nodes (27): author, email, name, devDependencies, concurrently, laravel-vite-plugin, tailwindcss, @tailwindcss/vite (+19 more)

### Community 150 - "AppServiceProvider.php"
Cohesion: 0.13
Nodes (7): AppServiceProvider, {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#3}(), AppServiceProviderTest

### Community 155 - "ProductToAttribute"
Cohesion: 0.03
Nodes (27): ProductDiscount, ProductImage, ProductSpecial, ProductToAttribute, {closure#1}(), {closure#2}(), {closure#3}(), ProductEditPersistenceService (+19 more)

### Community 156 - "ProductBatchErrorAuditServiceTest.php"
Cohesion: 0.10
Nodes (12): {closure#1}(), {closure#2}(), {closure#3}(), down(), up(), {closure#1}(), {closure#2}(), {closure#3}() (+4 more)

### Community 168 - "0001_01_01_000002_create_jobs_table.php"
Cohesion: 0.11
Nodes (13): {closure#1}(), {closure#2}(), down(), up(), {closure#1}(), {closure#2}(), {closure#3}(), down() (+5 more)

### Community 174 - "ProductImportItemsRelationManager.php"
Cohesion: 0.04
Nodes (22): {closure#1}(), {closure#23}(), {closure#24}(), {closure#37}(), {closure#38}(), {closure#60}(), {closure#61}(), {closure#63}() (+14 more)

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

### Community 247 - "ProductImportBatchesSourceTypeEnum"
Cohesion: 0.22
Nodes (6): ProductImportBatchesSourceTypeEnum, ADMIN_PANEL, CSV_FILE, EXCEL_FILE, GOOGLE_SHEET, ProcessProductImportBatchJobHeaderSpellingTest

### Community 248 - "string_value"
Cohesion: 0.12
Nodes (7): {closure#1}(), {closure#3}(), {closure#5}(), {closure#7}(), {closure#8}(), {closure#1}(), string_value()

### Community 249 - "psr-4"
Cohesion: 0.33
Nodes (6): autoload, files, psr-4, App\\, Database\\Factories\\, Database\\Seeders\\

## Knowledge Gaps
- **76 isolated node(s):** `EXCEL_FILE`, `GOOGLE_SHEET`, `ADMIN_PANEL`, `LOCAL_PRODUCTS`, `NEW` (+71 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 1181 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **112 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Product` connect `Product` to `Category`, `RunsApplicationMigrations`, `ProductImportItem`, `RuntimeException`, `Illuminate\Database\Eloquent\Builder`, `ProductShopBindingService`, `Illuminate\Database\Eloquent\Model`, `ProcessProductUpdateBatchJobDocumentTest`, `ProductForm.php`, `PHPUnit\Framework\TestCase`, `ProductEditStateBuilderService`, `ProcessProductUpdateItemJobBackupFlowTest.php`, `ProductUpdateBatchesStatusEnum`, `ProductImportItemsRelationManager`, `ProcessAttributeNameTranslationJob`, `Illuminate\Support\Str`, `.schema`, `Illuminate\Database\Schema\Blueprint`, `Shop`, `ProductsTableDeleteQueueTest.php`, `ProductImportActionsTest.php`, `CategoryDescription`, `ProcessProductImportBatchJobValuesTest`, `ProductShop`, `ProcessProductDeleteBatchJobDocumentTest`, `ProductExportItem`, `ProductsTableLocalUpdateQueueTest.php`, `ProcessCatalogProductRestoreItemJobTest`, `ProductBatchJobsErrorAuditTest`, `ProcessProductImportBatchJob`, `CatalogProductActionsTest`, `ProcessProductImportBatchJob.php`, `Illuminate\Database\Capsule\Manager`, `Brand`, `ProductSearchTablesTest.php`, `ProductImportBatchResource`, `ProcessCatalogProductRestoreBatchJob`, `ProcessProductImportBatchJobNumbersTest`, `ProductUpdateProductResolver`, `Filament\Tables\Table`, `ProductBackupRestoreServiceUnusedSelectionTest.php`, `ProcessProductUpdateItemJob`, `ProcessProductExportItemJob`, `ProductUpdateQueueServiceTest.php`, `ProcessCatalogProductRestoreBatchJobTest.php`, `StoppedProductImportTest`, `ProductUpdateDeleteActionsTest`, `ProcessProductRestoreBatchJobTest.php`, `ProductShopBindingServiceAttributeTranslationTest.php`, `ProcessProductExportItemJobFailureTest.php`, `ProductUpdateQueueService`, `ProductUpdateBatch`, `ProductBackupRestoreService`, `ProcessProductImportBatchJobExcelFullCycleDuplicatesTest`, `ProcessProductExportItemJobShopScopePayloadTest.php`, `ProductUpdateLocalApplier`, `ProcessProductDeleteItemJob`, `ItemsFinishedWhileQueueingTest`, `ProductBackups`, `ProductImportItemProductLinkingTest`, `.test_it_creates_seo_urls_for_all_active_shop_languages_after_import_and_binding`, `AiTranslationHashCacheServicesTest.php`, `EditProduct`, `AiDbCachedTranslatorAbstract`, `ProductImportActionsTest`, `.test_it_stops_update_flow_when_backup_request_fails`, `ProductUpdateProductResolver.php`, `ShopLanguage`, `ProductTranslationDispatchTest`, `EditProductPageTest`, `CatalogUpdateFieldModesTest`, `ProductToAttribute`, `ProductBatchErrorAuditServiceTest.php`, `ProductUpdateInstructionsBuilder`, `.setUp`, `SingleProductExportToShopOneLiveTest.php`, `ProductImportItemsRelationManager.php`, `ProductImportBatchesSourceTypeEnum`?**
  _High betweenness centrality (0.135) - this node is a cross-community bridge._
- **What connects `EXCEL_FILE`, `GOOGLE_SHEET`, `ADMIN_PANEL` to the rest of the system?**
  _76 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `Category` be split into smaller, more focused modules?**
  _Cohesion score 0.03475006682705159 - nodes in this community are weakly interconnected._
- **Why does `Shop` connect `Shop` to `Category`, `RunsApplicationMigrations`, `ProductImportActionsTest`, `RuntimeException`, `Illuminate\Database\Eloquent\Builder`, `ProductShopBindingService`, `Illuminate\Database\Eloquent\Model`, `ProcessProductUpdateBatchJobDocumentTest`, `ProductForm.php`, `CategoriesTable.php`, `ShopLanguage`, `.test_it_stops_update_flow_when_backup_request_fails`, `ProductEditStateBuilderServiceTest`, `AdminPagesRenderTest`, `ProcessProductUpdateItemJobBackupFlowTest.php`, `ProductUpdateBatchesStatusEnum`, `ProductImportItemsRelationManager`, `ProductUpdateItem`, `EditProductPageTest`, `ProductDeleteItem`, `CatalogUpdateFieldModesTest`, `Illuminate\Database\Schema\Blueprint`, `CatalogReferenceResourcesTest`, `ProductImportActionsTest.php`, `ProductImportBatch`, `.setUp`, `ProductShop`, `ProcessProductDeleteBatchJobDocumentTest`, `ProductExportItem`, `SingleProductExportToShopOneLiveTest.php`, `InteractsWithShopApiTest.php`, `Illuminate\Http\Client\Response`, `ProcessCatalogProductRestoreItemJobTest`, `ProductImportItemsRelationManager.php`, `ProcessProductImportBatchJob`, `CatalogProductActionsTest`, `ProcessProductImportBatchJob.php`, `Brand`, `ProcessProductImportBatchJobNumbersTest`, `Filament\Tables\Table`, `ProcessProductUpdateItemJob`, `ProcessProductExportItemJob`, `ProcessCatalogProductRestoreBatchJobTest.php`, `StoppedProductImportTest`, `ProductUpdateDeleteActionsTest`, `ProductShopBindingServiceAttributeTranslationTest.php`, `ProcessProductExportItemJobFailureTest.php`, `ProductUpdateQueueService`, `ProductUpdateBatch`, `ProcessProductExportItemJobShopScopePayloadTest.php`, `ProcessProductDeleteItemJob`, `AdminPagesRenderTest.php`, `ItemsFinishedWhileQueueingTest`, `AttributesTable.php`, `Filament\Schemas\Schema`, `ProductImportBatchesSourceTypeEnum`, `string_value`?**
  _High betweenness centrality (0.096) - this node is a cross-community bridge._
- **Should `RunsApplicationMigrations` be split into smaller, more focused modules?**
  _Cohesion score 0.09309309309309309 - nodes in this community are weakly interconnected._
- **Why does `TestCase` connect `TestCase` to `ProductShopBindingQueueServiceTest.php`, `RunsApplicationMigrations`, `ProductImportActionsTest`, `ProductEditStateBuilderServiceTest`, `ProcessProductUpdateBatchJobDocumentTest`, `.test_it_stops_update_flow_when_backup_request_fails`, `Illuminate\Database\Eloquent\Model`, `ProductImportBatchesStatusEnum`, `ProductDeleteBatchesStatusEnum`, `ProductTranslationDispatchTest`, `AdminPagesRenderTest`, `ProcessProductUpdateItemJobBackupFlowTest.php`, `ProductUpdateBatchesStatusEnum`, `EditProductPageTest`, `UserFactory`, `CatalogUpdateFieldModesTest`, `.schema`, `Illuminate\Database\Schema\Blueprint`, `CatalogReferenceResourcesTest`, `AppServiceProvider.php`, `ProductBatchErrorAuditServiceTest.php`, `Shop`, `ProductImportActionsTest.php`, `ProductImportBatch`, `normalize_array_payload`, `ProcessProductImportBatchJobValuesTest`, `.setUp`, `SingleProductExportToShopOneLiveTest.php`, `ProcessProductDeleteBatchJobDocumentTest`, `SdkClientGuardTest`, `InteractsWithShopApiTest.php`, `ProcessCatalogProductRestoreItemJobTest`, `ProductBatchJobsErrorAuditTest`, `CatalogProductActionsTest`, `Illuminate\Database\Capsule\Manager`, `Brand`, `ProductDeleteBatchStatusServiceTest`, `ProcessCatalogProductRestoreBatchJob`, `ProcessProductImportBatchJobNumbersTest`, `ProductUpdateBatchStatusServiceTest`, `SdkClientGuardTest.php`, `ProcessProductUpdateItemJob`, `ProcessProductExportItemJob`, `ProductUpdateQueueServiceTest.php`, `ProcessCatalogProductRestoreBatchJobTest.php`, `ModelReadMethodsTest`, `ProductExportQueueServiceTest`, `StoppedProductImportTest`, `.parent`, `ProductUpdateDeleteActionsTest`, `ProductImportSheet`, `ProcessProductRestoreBatchJobTest.php`, `ProcessProductImportBatchJobGoogleSheetsAsyncExportTest`, `ProcessProductExportItemJobFailureTest.php`, `ProductUpdateQueueService`, `ProductExportRecoveryServiceTest.php`, `ProcessProductShopBindingJob`, `ProcessProductImportBatchJobExcelFullCycleDuplicatesTest`, `ProcessProductExportItemJobShopScopePayloadTest.php`, `ProcessProductShopBindingJobLoggingTest.php`, `ProductRestoreBatchStatusServiceTest`, `ProcessProductDeleteItemJob`, `AdminPagesRenderTest.php`, `ItemsFinishedWhileQueueingTest`, `ProductBackups`, `.test_it_creates_seo_urls_for_all_active_shop_languages_after_import_and_binding`, `ProductBatchErrorAuditServiceTest`, `ProductImportBatchesSourceTypeEnum`, `ProductDeleteBatch`, `CreateProductImportBatchGoogleSheetsAsyncTest.php`, `BatchErrorLogDownloadTest`, `EditProductAttributeNullLanguagePersistenceTest.php`, `ProductExportQueueServiceTest.php`?**
  _High betweenness centrality (0.075) - this node is a cross-community bridge._
- **Should `Filament\Resources\Pages\EditRecord` be split into smaller, more focused modules?**
  _Cohesion score 0.08571428571428572 - nodes in this community are weakly interconnected._