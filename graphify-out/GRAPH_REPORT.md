# Graph Report - phpstan-import  (2026-12-29)

## Corpus Check
- 419 files · ~167,706 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 35 file(s) not represented in the graph (top: (none) 19, .xml 9, .neon 5)

## Summary
- 4728 nodes · 12768 edges · 216 communities (110 shown, 106 thin omitted)
- Extraction: 96% EXTRACTED · 4% INFERRED · 0% AMBIGUOUS · INFERRED: 544 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `3c1429f9`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- Category
- ProductImportActionsTest.php
- EditProduct.php
- ProductForm.php
- Illuminate\Support\Facades\DB
- Illuminate\Database\Eloquent\Builder
- ProductShopBindingService
- Illuminate\Database\Eloquent\Model
- ProcessProductUpdateBatchJobDocumentTest
- CategoryForm.php
- array_value
- User
- ProductImportBatchesStatusEnum
- ProductImportItemsRestoreFromBackupTest.php
- ProductEditStateBuilderService
- AdminPagesRenderTest
- ProductUpdateQueueServiceTest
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
- ProductResourceOptionsService
- ProcessCatalogProductRestoreItemJob
- ProductsTableDeleteQueueTest.php
- StoppedProductImportTest.php
- ProductImportBatch
- HelpersTest
- CategoryDescription
- ProcessProductDeleteItemJobTest
- AttributeDescription
- integer_value
- ProductShop
- ProcessProductDeleteBatchJobDocumentTest
- ProductExportItem
- ShopLanguage.php
- ProductsTableLocalUpdateQueueTest.php
- InteractsWithShopApiTest.php
- OpaChirikPanelProvider.php
- InteractsWithShopApi
- ProcessProductDeleteBatchJob
- Product
- ProductExportQueueService
- ProductBatchJobsErrorAuditTest
- ProcessProductImportBatchJob
- ProcessCatalogProductRestoreBatchJob
- Illuminate\Support\Collection
- ProcessProductImportBatchJob.php
- PHPUnit\Framework\TestCase
- ProductEditPersistenceService
- Shop
- ProductForm
- ProductDeleteBatchStatusServiceTest
- ProductDeletesTable.php
- ProductRestoreQueueService.php
- Illuminate\Http\Client\Response
- CategoryAttributeDeletionCascadeTest.php
- Filament\Tables\Table
- ProductUpdateBatchStatusServiceTest
- SdkClientGuardTest.php
- .buildOptionsByIds
- ProcessProductUpdateItemJob
- ProductExportItemsStatusEnum
- ProductUpdateQueueServiceTest.php
- Illuminate\Database\Eloquent\Collection
- ProcessCatalogProductRestoreBatchJobTest.php
- ModelReadMethodsTest
- ProcessProductUpdateBatchJob
- ProductResourceOptionsService.php
- StoppedProductImportTest
- FakeAiTranslationService
- .parent
- ProductUpdateDeleteActionsTest
- ProductExportRecoveryService.php
- ProcessProductImportBatchJobAutoBindShopIdTest
- ProductImportSheet
- ProcessProductRestoreBatchJobTest.php
- AdminPagesRenderTest.php
- CategoryFormExternalCategoryIdTest.php
- ProcessProductExportItemJobFailureTest.php
- ProductUpdateQueueService
- Throwable
- ProductExportRecoveryServiceTest
- ProductUpdateBatch
- ProcessProductShopBindingJob
- TestIsolationGuardTest
- ProcessProductImportBatchJobExcelFullCycleDuplicatesTest
- BrandResource
- .test_it_builds_export_payload_only_from_target_shop_scoped_categories_and_attributes
- ProductShopBindingQueueService.php
- ProductDeleteItemsRelationManager
- string_value
- ProductRestoreBatchStatusServiceTest
- ProcessProductDeleteItemJob
- ProductRestoreQueueServiceTest.php
- Filament\Resources\Pages\CreateRecord
- ApiTelegramMessageService
- Filament\Resources\Pages\ListRecords
- ItemsFinishedWhileQueueingTest
- ProductBackups
- .getManufacturerLabelsByIds
- .test_it_creates_seo_urls_for_all_active_shop_languages_after_import_and_binding
- ProductBatchErrorAuditServiceTest
- AiTranslationHashCacheServicesTest.php
- RecoverStaleProductExportsCommand.php
- 2026_02_23_124552_add_jsonb_indexes_to_product_delete_items_table.php
- CategoryForm
- UsersTable.php
- TestCase
- CategoryResource
- ShopResource
- CommonTextFormTrait
- EditProduct
- 2026_12_24_110000_drop_unique_scope_from_product_backups_table.php
- ProductDeleteBatch
- BatchErrorLogDownloadTest
- autoload-dev
- Attribute
- ApiUpdateModeSchema
- helpers.php
- AiDbCachedTranslatorAbstract
- ProductImportActionsTest
- ProductUpdateDocumentReader
- RunsApplicationMigrations
- ProductDeleteQueueServiceTest.php
- ShopLanguage
- ProductDeleteBatchesStatusEnum
- CreateProduct
- NormalizesSeoSlug
- ProductUpdateBatchesTable.php
- compilerOptions
- EditProductPageTest
- package.json
- AppServiceProvider.php
- CatalogUpdateFieldModesTest
- 0001_01_01_000000_create_users_table.php
- ProductImportPayloadTranslationService
- ProductToAttribute
- ModelReadMethodsTest.php
- ProductUpdateInstructionsBuilder
- ProductTranslationDispatchTest.php
- .setUp
- SdkClientGuardTest
- ProcessProductExportItemJob
- ProductFormSeoTabsFallbackTest.php
- 0001_01_01_000001_create_cache_table.php
- CreateProductImportBatch
- DatabaseSeeder
- ProductImportItem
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
- .sheets
- ProductShop.php
- psr-4
- category-children-browser.blade.php
- category-children-browser-node.blade.php
- vite-env.d.ts
- Controller.php

## God Nodes (most connected - your core abstractions)
1. `Product` - 289 edges
2. `Shop` - 228 edges
3. `ProductUpdateItem` - 174 edges
4. `ProductImportItem` - 168 edges
5. `ProductImportBatch` - 162 edges
6. `ProductShop` - 160 edges
7. `ProductUpdateBatch` - 150 edges
8. `TestCase` - 142 edges
9. `ShopLanguage` - 127 edges
10. `Category` - 119 edges

## Surprising Connections (you probably didn't know these)
- `{closure#2}()` --calls--> `string_value()`  [INFERRED]
  app-code/app/app/Jobs/ProcessProductImportBatchJob.php → app-code/app/app/Supports/helpers.php
- `{closure#6}()` --calls--> `string_value()`  [INFERRED]
  app-code/app/app/Jobs/ProcessProductImportBatchJob.php → app-code/app/app/Supports/helpers.php
- `{closure#1}()` --calls--> `integer_value()`  [INFERRED]
  app-code/app/app/Models/Categories/CategoryProduct.php → app-code/app/app/Supports/helpers.php
- `{closure#5}()` --calls--> `integer_value()`  [INFERRED]
  app-code/app/app/Models/Products/ProductBackups.php → app-code/app/app/Supports/helpers.php
- `{closure#1}()` --calls--> `integer_value()`  [INFERRED]
  app-code/app/app/Models/Products/ProductShop.php → app-code/app/app/Supports/helpers.php

## Import Cycles
- None detected.

## Communities (216 total, 106 thin omitted)

### Community 0 - "Category"
Cohesion: 0.05
Nodes (20): CategoriesTable, {closure#1}(), {closure#10}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#3}() (+12 more)

### Community 1 - "ProductImportActionsTest.php"
Cohesion: 0.08
Nodes (17): ProductImportBatchesSourceTypeEnum, ADMIN_PANEL, CSV_FILE, EXCEL_FILE, GOOGLE_SHEET, ProductImportItemsStatusEnum, FAILED, NEW (+9 more)

### Community 2 - "EditProduct.php"
Cohesion: 0.11
Nodes (3): EditCategory, EditProductDelete, EditPageTrait

### Community 3 - "ProductForm.php"
Cohesion: 0.09
Nodes (4): {closure#1}(), {closure#14}(), {closure#15}(), {closure#2}()

### Community 4 - "Illuminate\Support\Facades\DB"
Cohesion: 0.14
Nodes (4): {closure#1}(), ProcessProductRestoreBatchJob, ProcessProductTranslationJob, ProductPayloadBuilderService

### Community 5 - "Illuminate\Database\Eloquent\Builder"
Cohesion: 0.04
Nodes (60): {closure#1}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#17}(), {closure#18}(), {closure#20}(), {closure#21}() (+52 more)

### Community 6 - "ProductShopBindingService"
Cohesion: 0.06
Nodes (5): CategoryProduct, ProductToManufacturerBrand, {closure#8}(), ProductShopBindingService, ProductShopBindingServiceExternalMappingsTest

### Community 7 - "Illuminate\Database\Eloquent\Model"
Cohesion: 0.04
Nodes (12): {closure#2}(), AttributeShop, BrandDescription, BrandShop, {closure#1}(), CategoryShop, ManufacturerDescription, ManufacturerShop (+4 more)

### Community 9 - "CategoryForm.php"
Cohesion: 0.07
Nodes (5): {closure#2}(), {closure#2}(), {closure#3}(), {closure#7}(), {closure#2}()

### Community 10 - "array_value"
Cohesion: 0.15
Nodes (11): EditAttribute, AttributeForm, {closure#20}(), {closure#43}(), {closure#64}(), {closure#66}(), {closure#20}(), {closure#22}() (+3 more)

### Community 11 - "User"
Cohesion: 0.10
Nodes (4): {closure#1}(), User, ViewProductImportBatchItemsPageTest, UserFactoryTest

### Community 12 - "ProductImportBatchesStatusEnum"
Cohesion: 0.06
Nodes (24): ProductImportBatchesStatusEnum, CANCELED, COMPLETED, FAILED, NEW, PARTIAL_FAILED, PROCESSING, {closure#1}() (+16 more)

### Community 17 - "ProductUpdateBatchesStatusEnum"
Cohesion: 0.18
Nodes (8): ProductUpdateBatchesStatusEnum, CANCELED, COMPLETED, FAILED, NEW, PARTIAL_FAILED, PROCESSING, ProcessCatalogProductRestoreBatchJobTest

### Community 18 - "ProductImportItemsRelationManager"
Cohesion: 0.07
Nodes (12): {closure#40}(), {closure#41}(), {closure#42}(), {closure#43}(), {closure#44}(), {closure#45}(), {closure#49}(), {closure#81}() (+4 more)

### Community 19 - "ProductUpdateItem"
Cohesion: 0.05
Nodes (39): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#14}(), {closure#16}(), {closure#17}(), {closure#18}() (+31 more)

### Community 20 - "ProcessAttributeNameTranslationJob"
Cohesion: 0.15
Nodes (3): ProcessAttributeNameTranslationJob, ProcessCategoryNameTranslationJob, AiTranslationPromptBuilderService

### Community 21 - "Illuminate\Support\Str"
Cohesion: 0.08
Nodes (8): ProductUpdateItemsStatusEnum, FAILED, NEW, NORMALIZED, NOT_QUEUED, PROCESSING, SUCCESSED, AiPromptHasherService

### Community 23 - "ProductDeleteItem"
Cohesion: 0.10
Nodes (18): {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+10 more)

### Community 24 - ".schema"
Cohesion: 0.02
Nodes (110): {closure#1}(), {closure#2}(), {closure#3}(), down(), up(), {closure#1}(), down(), up() (+102 more)

### Community 25 - "Illuminate\Database\Schema\Blueprint"
Cohesion: 0.03
Nodes (123): {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#17}() (+115 more)

### Community 27 - "ProductResourceOptionsService"
Cohesion: 0.16
Nodes (3): {closure#2}(), {closure#7}(), ProductResourceOptionsService

### Community 28 - "ProcessCatalogProductRestoreItemJob"
Cohesion: 0.09
Nodes (4): {closure#4}(), {closure#1}(), ProcessCatalogProductRestoreItemJob, ProcessCatalogProductRestoreItemJobTest

### Community 29 - "ProductsTableDeleteQueueTest.php"
Cohesion: 0.09
Nodes (3): channel(), ProductsTableDeleteQueueTest, setUser()

### Community 30 - "StoppedProductImportTest.php"
Cohesion: 0.07
Nodes (17): ProductDeleteBatchesSourceTypeEnum, ADMIN_PANEL, EXCEL_FILE, GOOGLE_SHEET, LOCAL_PRODUCTS, ProductUpdateBatchesSourceTypeEnum, CSV_FILE, EDIT_PRODUCT_API (+9 more)

### Community 31 - "ProductImportBatch"
Cohesion: 0.07
Nodes (19): {closure#1}(), {closure#2}(), {closure#2}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}() (+11 more)

### Community 32 - "HelpersTest"
Cohesion: 0.11
Nodes (9): {closure#1}(), {closure#2}(), clear_telephone(), parse_telephone(), string_to_array(), trim_strs_in_arr(), NormalizesProductServiceInput, HelpersTest (+1 more)

### Community 33 - "CategoryDescription"
Cohesion: 0.07
Nodes (8): {closure#7}(), CategoryDescription, {closure#14}(), {closure#15}(), {closure#4}(), {closure#5}(), {closure#6}(), ProductSearchTablesTest

### Community 35 - "AttributeDescription"
Cohesion: 0.08
Nodes (3): AttributeDescription, ProductUpdateCatalogEntityResolver, ProcessProductImportBatchJobValuesTest

### Community 36 - "integer_value"
Cohesion: 0.07
Nodes (6): {closure#3}(), {closure#1}(), ProductUpdateProductResolver, integer_value(), {closure#3}(), ProductUpdateInstructionsLogicTest

### Community 37 - "ProductShop"
Cohesion: 0.07
Nodes (10): {closure#65}(), {closure#72}(), {closure#13}(), {closure#20}(), {closure#52}(), ProductShop, {closure#4}(), ProcessProductUpdateItemJobBackupFlowTest (+2 more)

### Community 39 - "ProductExportItem"
Cohesion: 0.08
Nodes (11): {closure#1}(), ProductExportItem, {closure#1}(), {closure#2}(), ProductExportBatchStatusService, {closure#2}(), {closure#3}(), {closure#4}() (+3 more)

### Community 40 - "ShopLanguage.php"
Cohesion: 0.13
Nodes (9): {closure#1}(), {closure#10}(), {closure#2}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#8}(), {closure#9}() (+1 more)

### Community 42 - "InteractsWithShopApiTest.php"
Cohesion: 0.16
Nodes (8): {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), dateTime(), InteractsWithShopApiTest, isOpenCart(), send()

### Community 43 - "OpaChirikPanelProvider.php"
Cohesion: 0.07
Nodes (7): LogFilamentErrors, SetDefaultLocalePrefix, OpaChirikPanelProvider, get_allowed_locales(), {closure#1}(), {closure#2}(), {closure#3}()

### Community 44 - "InteractsWithShopApi"
Cohesion: 0.16
Nodes (3): {closure#1}(), InteractsWithShopApi, validate_url()

### Community 46 - "Product"
Cohesion: 0.04
Nodes (18): {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#4}(), {closure#42}(), {closure#44}(), {closure#45}() (+10 more)

### Community 49 - "ProcessProductImportBatchJob"
Cohesion: 0.06
Nodes (6): {closure#1}(), {closure#10}(), {closure#11}(), ProcessProductImportBatchJob, list_value(), {closure#1}()

### Community 50 - "ProcessCatalogProductRestoreBatchJob"
Cohesion: 0.13
Nodes (5): ProcessCatalogProductRestoreBatchJob, CatalogProductActionsTest, {closure#1}(), {closure#2}(), ProductRestoreQueueServiceTest

### Community 51 - "Illuminate\Support\Collection"
Cohesion: 0.13
Nodes (14): {closure#15}(), {closure#16}(), {closure#60}(), {closure#26}(), {closure#1}(), ProductDeleteQueueService, {closure#1}(), {closure#4}() (+6 more)

### Community 52 - "ProcessProductImportBatchJob.php"
Cohesion: 0.08
Nodes (5): ProductImportAttributePairsException, {closure#2}(), {closure#6}(), {closure#7}(), {closure#9}()

### Community 53 - "PHPUnit\Framework\TestCase"
Cohesion: 0.04
Nodes (5): ProductFormImmutableFieldsTest, ExampleTest, ProductUpdateItemsNoInlineEditTest, {closure#4}(), ProductExportItemBatchableCompatibilityTest

### Community 55 - "Shop"
Cohesion: 0.02
Nodes (43): {closure#11}(), {closure#8}(), {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#3}(), {closure#4}() (+35 more)

### Community 58 - "ProductDeletesTable.php"
Cohesion: 0.06
Nodes (15): DownloadBatchErrorLogAction, {closure#41}(), ViewProductDeleteBatch, ProductDeleteResource, {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+7 more)

### Community 59 - "ProductRestoreQueueService.php"
Cohesion: 0.17
Nodes (3): {closure#2}(), {closure#5}(), ProductRestoreQueueService

### Community 60 - "Illuminate\Http\Client\Response"
Cohesion: 0.11
Nodes (8): {closure#4}(), {closure#1}(), {closure#2}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}()

### Community 61 - "CategoryAttributeDeletionCascadeTest.php"
Cohesion: 0.17
Nodes (8): CategoryAttributeDeletionCascadeTest, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}()

### Community 62 - "Filament\Tables\Table"
Cohesion: 0.07
Nodes (13): AdminNavigationGroupEnum, Catalog, ProductManagement, Shops, Users, AttributeResource, ProductResource, ProductDeleteForm (+5 more)

### Community 64 - "SdkClientGuardTest.php"
Cohesion: 0.18
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 65 - ".buildOptionsByIds"
Cohesion: 0.23
Nodes (4): {closure#1}(), {closure#11}(), {closure#4}(), {closure#5}()

### Community 66 - "ProcessProductUpdateItemJob"
Cohesion: 0.08
Nodes (4): {closure#2}(), {closure#4}(), ProcessProductUpdateItemJob, ProcessProductUpdateItemJobTest

### Community 67 - "ProductExportItemsStatusEnum"
Cohesion: 0.14
Nodes (8): ProductExportItemsStatusEnum, EXPORTED, FAILED, NORMALIZED, PARTIAL_FAILED, PROCESSING, QUEUED, ProcessProductExportItemJobFailureTest

### Community 68 - "ProductUpdateQueueServiceTest.php"
Cohesion: 0.18
Nodes (11): {closure#1}(), {closure#10}(), {closure#11}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+3 more)

### Community 69 - "Illuminate\Database\Eloquent\Collection"
Cohesion: 0.12
Nodes (5): {closure#50}(), {closure#52}(), {closure#54}(), {closure#56}(), ProductTableActionService

### Community 70 - "ProcessCatalogProductRestoreBatchJobTest.php"
Cohesion: 0.11
Nodes (11): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#2}() (+3 more)

### Community 73 - "ProductResourceOptionsService.php"
Cohesion: 0.06
Nodes (4): {closure#13}(), {closure#14}(), {closure#15}(), {closure#19}()

### Community 76 - ".parent"
Cohesion: 0.11
Nodes (5): ProcessProductRestoreBatchJobTest, channel(), EditProductExternalProductIdTest, ProcessProductImportBatchJobCategoryTreeTest, channel()

### Community 78 - "ProductExportRecoveryService.php"
Cohesion: 0.31
Nodes (3): {closure#1}(), {closure#2}(), ProductExportRecoveryService

### Community 81 - "ProcessProductRestoreBatchJobTest.php"
Cohesion: 0.11
Nodes (13): channel(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#2}(), {closure#3}(), {closure#4}() (+5 more)

### Community 83 - "AdminPagesRenderTest.php"
Cohesion: 0.29
Nodes (3): CreateAttribute, {closure#1}(), {closure#2}()

### Community 84 - "CategoryFormExternalCategoryIdTest.php"
Cohesion: 0.29
Nodes (4): CategoryFormExternalCategoryIdTest, {closure#1}(), {closure#2}(), {closure#3}()

### Community 85 - "ProcessProductExportItemJobFailureTest.php"
Cohesion: 0.03
Nodes (68): {closure#1}(), {closure#2}(), {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#2}() (+60 more)

### Community 86 - "ProductUpdateQueueService"
Cohesion: 0.16
Nodes (8): ProductUpdateQueueService, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}()

### Community 87 - "Throwable"
Cohesion: 0.14
Nodes (3): ProductBatchErrorAuditService, ProductDeleteBatchStatusService, ProductRestoreBatchStatusService

### Community 89 - "ProductUpdateBatch"
Cohesion: 0.08
Nodes (11): CreateProductUpdateBatch, {closure#2}(), ProductUpdateBatch, {closure#1}(), {closure#1}(), {closure#2}(), {closure#4}(), {closure#5}() (+3 more)

### Community 90 - "ProcessProductShopBindingJob"
Cohesion: 0.12
Nodes (4): ProcessProductShopBindingJob, channel(), ProcessProductShopBindingJobLoggingTest, ProcessProductShopBindingJobTest

### Community 93 - "BrandResource"
Cohesion: 0.10
Nodes (5): BrandResource, CreateBrand, EditBrand, BrandForm, BrandsTable

### Community 97 - "string_value"
Cohesion: 0.12
Nodes (7): {closure#23}(), {closure#5}(), {closure#1}(), ProductUpdateLocalApplier, ProductUpdateSheet, string_value(), {closure#4}()

### Community 100 - "ProductRestoreQueueServiceTest.php"
Cohesion: 0.33
Nodes (5): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}()

### Community 101 - "Filament\Resources\Pages\CreateRecord"
Cohesion: 0.05
Nodes (11): ManufacturerResource, CreateManufacturer, EditManufacturer, ManufacturerForm, CreateShopLanguage, EditShopLanguage, ListShopLanguages, CommonTrait (+3 more)

### Community 103 - "Filament\Resources\Pages\ListRecords"
Cohesion: 0.06
Nodes (9): ListAttributes, ListBrands, ListManufacturers, ListProductDeletes, ListProductImportBatches, ListProductUpdateBatches, ListShops, ListUsers (+1 more)

### Community 105 - "ProductBackups"
Cohesion: 0.07
Nodes (5): ProductBackups, ProductBackupRestoreService, channel(), ProductBackupsRetentionTest, ProductBackupRestoreServiceUnusedSelectionTest

### Community 109 - "AiTranslationHashCacheServicesTest.php"
Cohesion: 0.08
Nodes (3): {closure#1}(), AiTranslationCache, AiTranslationHashCacheServicesTest

### Community 111 - "2026_02_23_124552_add_jsonb_indexes_to_product_delete_items_table.php"
Cohesion: 0.40
Nodes (4): {closure#1}(), {closure#2}(), down(), up()

### Community 113 - "UsersTable.php"
Cohesion: 0.10
Nodes (10): ShopLanguagesTable, ShopsTable, BooleanFilterTrait, FieldOptionResolverTrait, BooleanTableTrait, CommonTextTableTrait, DateTableTrait, ImageTableTrait (+2 more)

### Community 114 - "TestCase"
Cohesion: 0.10
Nodes (7): ExampleTest, OpaChirikPanelLoginPageLoadsTest, ProcessProductShopBindingUniqueDispatchTest, TestCase, ProductFormAttributeTabsFallbackTest, ProductImportItemsEditModalStayOpenTest, RelationManagerQueryContextTest

### Community 115 - "CategoryResource"
Cohesion: 0.11
Nodes (4): CategoryResource, {closure#5}(), {closure#6}(), ListCategories

### Community 117 - "CommonTextFormTrait"
Cohesion: 0.09
Nodes (8): ShopLanguageForm, ShopLanguagesRelationManager, ShopForm, CommonTextFormTrait, DateFormTrait, ImageFormTrait, ToggleCheckboxFormTrait, UserForm

### Community 118 - "EditProduct"
Cohesion: 0.15
Nodes (4): {closure#3}(), EditProduct, EditProductApiSaveSanitizationTest, EditProductImmutableFieldsTest

### Community 119 - "2026_12_24_110000_drop_unique_scope_from_product_backups_table.php"
Cohesion: 0.40
Nodes (4): {closure#1}(), {closure#2}(), down(), up()

### Community 120 - "ProductDeleteBatch"
Cohesion: 0.14
Nodes (4): CreateProductDelete, {closure#2}(), ProductDeleteBatch, {closure#1}()

### Community 124 - "autoload-dev"
Cohesion: 0.67
Nodes (3): autoload-dev, psr-4, Tests\\

### Community 125 - "Attribute"
Cohesion: 0.07
Nodes (18): AttributesTable, {closure#1}(), {closure#10}(), {closure#12}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+10 more)

### Community 129 - "helpers.php"
Cohesion: 0.09
Nodes (20): {closure#13}(), {closure#14}(), {closure#25}(), decode_html_entities(), escape_special_html(), from_json(), get_now_date(), json_decode_throw() (+12 more)

### Community 130 - "AiDbCachedTranslatorAbstract"
Cohesion: 0.05
Nodes (15): AiDbCachedTranslatorAbstract, OpenAiTranslatorService, AiTranslationService, AttributeDescriptionAiTranslatorService, AttributeNameAiTranslatorService, BrandDescriptionAiTranslatorService, BrandNameAiTranslatorService, CategoryDescriptionAiTranslatorService (+7 more)

### Community 135 - "RunsApplicationMigrations"
Cohesion: 0.13
Nodes (4): EditShop, RunsApplicationMigrations, ShopBackupUrlFieldTest, ProductEditStateBuilderServiceTest

### Community 138 - "ProductDeleteQueueServiceTest.php"
Cohesion: 0.16
Nodes (7): {closure#2}(), {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), whereRaw()

### Community 139 - "ShopLanguage"
Cohesion: 0.05
Nodes (22): {closure#91}(), ProductDescription, SeoUrl, ShopLanguage, {closure#1}(), {closure#1}(), {closure#12}(), {closure#16}() (+14 more)

### Community 140 - "ProductDeleteBatchesStatusEnum"
Cohesion: 0.14
Nodes (13): ProductDeleteBatchesStatusEnum, CANCELED, COMPLETED, FAILED, NEW, PARTIAL_FAILED, PROCESSING, ProductDeleteItemsStatusEnum (+5 more)

### Community 143 - "NormalizesSeoSlug"
Cohesion: 0.10
Nodes (9): HasCyrillicTransliterationMaps, NormalizesSeoSlug, DefaultSeoSlugService, DeSeoSlugService, EnSeoSlugService, ProductSeoKeywordService, RuSeoSlugService, UaSeoSlugService (+1 more)

### Community 144 - "ProductUpdateBatchesTable.php"
Cohesion: 0.10
Nodes (12): ProductUpdateBatchResource, {closure#10}(), {closure#11}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+4 more)

### Community 146 - "compilerOptions"
Cohesion: 0.07
Nodes (29): compilerOptions, allowImportingTsExtensions, allowJs, allowSyntheticDefaultImports, baseUrl, declaration, downlevelIteration, esModuleInterop (+21 more)

### Community 149 - "package.json"
Cohesion: 0.07
Nodes (27): author, email, name, devDependencies, concurrently, laravel-vite-plugin, tailwindcss, @tailwindcss/vite (+19 more)

### Community 150 - "AppServiceProvider.php"
Cohesion: 0.18
Nodes (4): AppServiceProvider, {closure#1}(), {closure#3}(), AppServiceProviderTest

### Community 153 - "0001_01_01_000000_create_users_table.php"
Cohesion: 0.33
Nodes (5): {closure#1}(), {closure#2}(), {closure#3}(), down(), up()

### Community 155 - "ProductToAttribute"
Cohesion: 0.03
Nodes (31): ProductDiscount, ProductImage, ProductSpecial, ProductToAttribute, {closure#13}(), {closure#16}(), {closure#17}(), {closure#18}() (+23 more)

### Community 156 - "ModelReadMethodsTest.php"
Cohesion: 0.06
Nodes (19): {closure#1}(), {closure#2}(), {closure#3}(), down(), up(), {closure#1}(), {closure#2}(), {closure#3}() (+11 more)

### Community 162 - "ProductTranslationDispatchTest.php"
Cohesion: 0.33
Nodes (4): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}()

### Community 166 - "ProductFormSeoTabsFallbackTest.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), ProductFormSeoTabsFallbackTest

### Community 168 - "0001_01_01_000001_create_cache_table.php"
Cohesion: 0.18
Nodes (8): {closure#1}(), {closure#2}(), down(), up(), {closure#1}(), {closure#2}(), down(), up()

### Community 174 - "ProductImportItem"
Cohesion: 0.03
Nodes (35): RetryFailedExportsDialog, {closure#10}(), {closure#11}(), {closure#12}(), {closure#14}(), {closure#21}(), {closure#22}(), {closure#31}() (+27 more)

### Community 200 - "Longman\TelegramBot\Entities\Update"
Cohesion: 0.33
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

### Community 248 - "ProductShop.php"
Cohesion: 0.22
Nodes (5): {closure#1}(), {closure#3}(), {closure#5}(), {closure#7}(), {closure#8}()

### Community 249 - "psr-4"
Cohesion: 0.33
Nodes (6): autoload, files, psr-4, App\\, Database\\Factories\\, Database\\Seeders\\

## Knowledge Gaps
- **76 isolated node(s):** `EXCEL_FILE`, `GOOGLE_SHEET`, `ADMIN_PANEL`, `LOCAL_PRODUCTS`, `NEW` (+71 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 1177 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **106 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Product` connect `Product` to `Category`, `ProductImportActionsTest.php`, `EditProduct.php`, `ProductForm.php`, `Illuminate\Support\Facades\DB`, `Illuminate\Database\Eloquent\Builder`, `ProductShopBindingService`, `Illuminate\Database\Eloquent\Model`, `ProcessProductUpdateBatchJobDocumentTest`, `array_value`, `ProductImportItemsRestoreFromBackupTest.php`, `ProductEditStateBuilderService`, `ProductUpdateQueueServiceTest`, `ProductUpdateBatchesStatusEnum`, `ProductImportItemsRelationManager`, `ProcessAttributeNameTranslationJob`, `Illuminate\Support\Str`, `.schema`, `Illuminate\Database\Schema\Blueprint`, `ProcessCatalogProductRestoreItemJob`, `ProductsTableDeleteQueueTest.php`, `StoppedProductImportTest.php`, `CategoryDescription`, `ProcessProductDeleteItemJobTest`, `AttributeDescription`, `integer_value`, `ProductShop`, `ProcessProductDeleteBatchJobDocumentTest`, `ProductsTableLocalUpdateQueueTest.php`, `ProductBatchJobsErrorAuditTest`, `ProcessProductImportBatchJob`, `ProcessCatalogProductRestoreBatchJob`, `ProcessProductImportBatchJob.php`, `PHPUnit\Framework\TestCase`, `ProductEditPersistenceService`, `Shop`, `ProductForm`, `ProductDeletesTable.php`, `ProductRestoreQueueService.php`, `Illuminate\Http\Client\Response`, `Filament\Tables\Table`, `ProcessProductUpdateItemJob`, `ProductExportItemsStatusEnum`, `ProductUpdateQueueServiceTest.php`, `Illuminate\Database\Eloquent\Collection`, `ProcessCatalogProductRestoreBatchJobTest.php`, `StoppedProductImportTest`, `.parent`, `ProductUpdateDeleteActionsTest`, `ProcessProductRestoreBatchJobTest.php`, `ProductShopBindingServiceAttributeTranslationTest.php`, `ProcessProductExportItemJobFailureTest.php`, `ProductUpdateQueueService`, `ProductUpdateBatch`, `ProcessProductShopBindingJob`, `ProcessProductImportBatchJobExcelFullCycleDuplicatesTest`, `.test_it_builds_export_payload_only_from_target_shop_scoped_categories_and_attributes`, `string_value`, `ProcessProductDeleteItemJob`, `ProductRestoreQueueServiceTest.php`, `ItemsFinishedWhileQueueingTest`, `ProductBackups`, `.test_it_creates_seo_urls_for_all_active_shop_languages_after_import_and_binding`, `AiTranslationHashCacheServicesTest.php`, `EditProduct`, `ProductExportItem.php`, `Attribute`, `AiDbCachedTranslatorAbstract`, `ProductImportActionsTest`, `ProductDeleteQueueServiceTest.php`, `ShopLanguage`, `CreateProduct`, `EditProductPageTest`, `CatalogUpdateFieldModesTest`, `ProductToAttribute`, `ProductUpdateInstructionsBuilder`, `ProductTranslationDispatchTest.php`, `.setUp`, `ProcessProductExportItemJob`, `ProductImportItem`, `.sheets`?**
  _High betweenness centrality (0.125) - this node is a cross-community bridge._
- **What connects `EXCEL_FILE`, `GOOGLE_SHEET`, `ADMIN_PANEL` to the rest of the system?**
  _76 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `Category` be split into smaller, more focused modules?**
  _Cohesion score 0.04949874686716792 - nodes in this community are weakly interconnected._
- **Why does `Shop` connect `Shop` to `Category`, `ProductImportActionsTest.php`, `ProductForm.php`, `Illuminate\Support\Facades\DB`, `Illuminate\Database\Eloquent\Builder`, `ProductImportActionsTest`, `Illuminate\Database\Eloquent\Model`, `RunsApplicationMigrations`, `CategoryForm.php`, `ProcessProductUpdateBatchJobDocumentTest`, `ShopLanguage`, `AdminPagesRenderTest`, `ProductUpdateBatchesTable.php`, `ProductUpdateBatchesStatusEnum`, `ProductImportItemsRelationManager`, `ProductUpdateItem`, `EditProductPageTest`, `ProductDeleteItem`, `CatalogUpdateFieldModesTest`, `Illuminate\Database\Schema\Blueprint`, `CatalogReferenceResourcesTest`, `ProcessCatalogProductRestoreItemJob`, `StoppedProductImportTest.php`, `ProductImportBatch`, `ProcessProductDeleteItemJobTest`, `.setUp`, `ProcessProductExportItemJob`, `ProductShop`, `ProcessProductDeleteBatchJobDocumentTest`, `InteractsWithShopApiTest.php`, `InteractsWithShopApi`, `ProductImportItem`, `ProcessProductImportBatchJob`, `ProcessCatalogProductRestoreBatchJob`, `ProcessProductImportBatchJob.php`, `ProductForm`, `Illuminate\Http\Client\Response`, `Filament\Tables\Table`, `ProcessProductUpdateItemJob`, `ProductExportItemsStatusEnum`, `ProcessCatalogProductRestoreBatchJobTest.php`, `StoppedProductImportTest`, `ProductUpdateDeleteActionsTest`, `ProductShopBindingServiceAttributeTranslationTest.php`, `AdminPagesRenderTest.php`, `ProcessProductExportItemJobFailureTest.php`, `ProductUpdateQueueService`, `.test_it_builds_export_payload_only_from_target_shop_scoped_categories_and_attributes`, `string_value`, `ProcessProductDeleteItemJob`, `ItemsFinishedWhileQueueingTest`, `ProductBackups`, `CommonTextFormTrait`, `.sheets`, `ProductShop.php`, `Attribute`?**
  _High betweenness centrality (0.086) - this node is a cross-community bridge._
- **Should `ProductImportActionsTest.php` be split into smaller, more focused modules?**
  _Cohesion score 0.07928118393234672 - nodes in this community are weakly interconnected._
- **Why does `TestCase` connect `TestCase` to `ProductImportActionsTest.php`, `ProductImportActionsTest`, `RunsApplicationMigrations`, `ProcessProductUpdateBatchJobDocumentTest`, `ProductDeleteQueueServiceTest.php`, `User`, `ProductImportBatchesStatusEnum`, `ProductDeleteBatchesStatusEnum`, `CreateProduct`, `AdminPagesRenderTest`, `ProductUpdateQueueServiceTest`, `ProductUpdateBatchesStatusEnum`, `EditProductPageTest`, `AppServiceProvider.php`, `CatalogUpdateFieldModesTest`, `.schema`, `Illuminate\Database\Schema\Blueprint`, `CatalogReferenceResourcesTest`, `ProcessCatalogProductRestoreItemJob`, `ModelReadMethodsTest.php`, `StoppedProductImportTest.php`, `ProductImportBatch`, `HelpersTest`, `ProductTranslationDispatchTest.php`, `ProcessProductDeleteItemJobTest`, `AttributeDescription`, `.setUp`, `ProcessProductDeleteBatchJobDocumentTest`, `ProductShop`, `ProcessProductExportItemJob`, `CreateProductImportBatch`, `ProductFormSeoTabsFallbackTest.php`, `InteractsWithShopApiTest.php`, `SdkClientGuardTest`, `ProductExportItem`, `ProductBatchJobsErrorAuditTest`, `ProcessCatalogProductRestoreBatchJob`, `ProductDeleteBatchStatusServiceTest`, `CategoryAttributeDeletionCascadeTest.php`, `ProductUpdateBatchStatusServiceTest`, `SdkClientGuardTest.php`, `ProcessProductUpdateItemJob`, `ProductExportItemsStatusEnum`, `ProductUpdateQueueServiceTest.php`, `ProcessCatalogProductRestoreBatchJobTest.php`, `ModelReadMethodsTest`, `StoppedProductImportTest`, `.parent`, `ProductUpdateDeleteActionsTest`, `ProductImportSheet`, `ProcessProductRestoreBatchJobTest.php`, `AdminPagesRenderTest.php`, `CategoryFormExternalCategoryIdTest.php`, `ProcessProductExportItemJobFailureTest.php`, `ProductUpdateQueueService`, `ProductExportRecoveryServiceTest`, `ProductUpdateBatch`, `ProcessProductShopBindingJob`, `TestIsolationGuardTest`, `ProcessProductImportBatchJobExcelFullCycleDuplicatesTest`, `.test_it_builds_export_payload_only_from_target_shop_scoped_categories_and_attributes`, `ProductRestoreBatchStatusServiceTest`, `ProductRestoreQueueServiceTest.php`, `ItemsFinishedWhileQueueingTest`, `.test_it_creates_seo_urls_for_all_active_shop_languages_after_import_and_binding`, `ProductBatchErrorAuditServiceTest`, `.sheets`, `BatchErrorLogDownloadTest`?**
  _High betweenness centrality (0.073) - this node is a cross-community bridge._
- **Should `EditProduct.php` be split into smaller, more focused modules?**
  _Cohesion score 0.11396011396011396 - nodes in this community are weakly interconnected._