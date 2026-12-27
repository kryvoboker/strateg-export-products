# Graph Report - isolate-failed-import-rows  (2026-12-27)

## Corpus Check
- 409 files · ~161,447 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 35 file(s) not represented in the graph (top: (none) 19, .xml 9, .neon 5)

## Summary
- 4545 nodes · 12044 edges · 225 communities (109 shown, 116 thin omitted)
- Extraction: 96% EXTRACTED · 4% INFERRED · 0% AMBIGUOUS · INFERRED: 496 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `35ef8361`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- CategoryDescription
- Illuminate\Support\Str
- CatalogProductActionsTest.php
- CategoryResource
- ProcessProductUpdateItemJob.php
- Illuminate\Database\Eloquent\Builder
- ProductShopBindingService
- Illuminate\Database\Eloquent\Relations\BelongsTo
- ProductDeleteQueueServiceTest.php
- ProductForm.php
- Manufacturer
- ProductBackups
- ProductUpdateDeleteActionsTest
- PHPUnit\Framework\TestCase
- ProductEditStateBuilderService
- User
- ProductImportItem
- ProductUpdateBatchesStatusEnum
- ProductImportItemsRelationManager
- ProductImportActionsTest.php
- ProductUpdateItem
- Illuminate\Database\Eloquent\Model
- TestCase
- ProductDeleteItem
- .schema
- Illuminate\Database\Schema\Blueprint
- Category
- ProductImportBatchesStatusEnum
- ProcessCatalogProductRestoreItemJob
- .parent
- StoppedProductImportTest.php
- ProductImportBatch
- HelpersTest
- ProductUpdateCatalogEntityResolver
- ProcessProductExportItemJob
- AdminPagesRenderTest.php
- ProductUpdateProductResolver
- ProductShop
- ProcessProductDeleteBatchJobDocumentTest
- ProductExportItem
- ShopLanguage.php
- ShopLanguage
- InteractsWithShopApiTest.php
- ProcessProductRestoreBatchJobTest.php
- InteractsWithShopApi
- ProcessProductUpdateItemJobBackupFlowTest.php
- Product
- ProductExportQueueService
- ProductBatchJobsErrorAuditTest
- ProcessProductImportBatchJob
- ShopLanguageResource.php
- Illuminate\Support\Collection
- ProcessProductImportBatchJob.php
- Illuminate\Database\Capsule\Manager
- ProductDeleteBatch
- Illuminate\Database\Eloquent\Collection
- CatalogReferenceResourcesTest
- Filament\Actions\Action
- TotalModelItemsResourceTrait
- EditProductPageTest
- SdkClientGuardTest.php
- ProductEditPersistenceService
- ProcessProductUpdateItemJob
- ProductExportItemsStatusEnum
- Shop
- ProductUpdateItemsRelationManager
- ProcessCatalogProductRestoreBatchJobTest.php
- ProductShopBindingQueueService.php
- ProductUpdateScopeService.php
- ProductResourceOptionsService.php
- StoppedProductImportTest
- FakeAiTranslationService
- ProductExportRecoveryService.php
- string_value
- ModelReadMethodsTest
- ProductUpdateSheet
- CatalogEntityShopScopedDuplicationTest.php
- ProductUpdateLocalApplier
- Illuminate\Http\Client\Response
- ProductDeletesTable.php
- ProcessProductExportItemJobFailureTest.php
- UserResource.php
- Throwable
- ProductExportRecoveryServiceTest.php
- ProcessCatalogProductRestoreItemJobTest
- ProcessProductShopBindingJob
- AdminPagesRenderTest
- ProcessProductImportBatchJobExcelFullCycleDuplicatesTest
- Brand
- ProcessProductExportItemJobShopScopePayloadTest.php
- BrandResource
- Filament\Schemas\Schema
- CreateProductUpdateBatch
- ProductRestoreBatchStatusServiceTest
- ProcessProductDeleteItemJob
- ProductExportQueueServiceTest
- Filament\Forms\Components\DateTimePicker
- ApiTelegramMessageService
- Filament\Resources\Pages\ListRecords
- ProductUpdateBatch
- ProcessProductUpdateBatchJobDocumentTest
- ProductDeleteQueueService
- ProcessProductImportBatchSeoUrlsLanguagesTest
- ProductBatchErrorAuditServiceTest.php
- AiTranslationHashCacheServicesTest.php
- RecoverStaleProductExportsCommand.php
- UserFactory.php
- integer_value
- UsersTable.php
- ProductRestoreQueueService.php
- ProductDeleteItemsStatusEnum
- RetryFailedExportsDialog
- CommonTextFormTrait
- EditProduct
- CatalogProductActionsTest
- ProductImportPayloadTranslationService
- ProductTranslationDispatchTest
- StoppedDocumentPreparationTest
- BatchErrorLogDownloadTest
- autoload-dev
- ProductExportQueueServiceTest.php
- Filament\Tables\Table
- ProductsTableLocalUpdateQueueTest.php
- helpers.php
- AiDbCachedTranslatorAbstract
- ProductImportActionsTest
- ProductUpdateDocumentReader
- AttributeDescription
- ListProductUpdateBatches
- 0001_01_01_000001_create_cache_table.php
- Category.php
- ProcessProductShopBindingJobLoggingTest.php
- ProcessProductImportBatchJobAutoBindShopIdTest
- ProductDeleteQueueServiceTest
- ProductUpdateInstructionsBuilder
- SingleProductExportToShopOneLiveTest.php
- NormalizesSeoSlug
- ProductEditStateBuilderServiceTest
- EditProductAttributeNullLanguagePersistenceTest.php
- compilerOptions
- SdkClientGuardTest
- Attribute
- package.json
- CategoryAttributeDeletionCascadeTest
- .normalizeHeaderKey
- CreateProductImportBatchGoogleSheetsAsyncTest
- 0001_01_01_000000_create_users_table.php
- {closure#11}
- ProductShopBindingService.php
- 0001_01_01_000002_create_jobs_table.php
- 2026_02_19_190100_create_manufacturers_tables.php
- CatalogUpdateFieldModesTest
- .setUp
- ProductFormSeoTabsFallbackTest.php
- Illuminate\Support\Facades\Cache
- CreateProductImportBatch
- OpaChirikPanelProvider.php
- Longman\TelegramBot\Entities\Update
- ManufacturerResource.php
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
- AppServiceProvider
- psr-4
- category-children-browser.blade.php
- category-children-browser-node.blade.php
- vite-env.d.ts
- Controller.php

## God Nodes (most connected - your core abstractions)
1. `Product` - 280 edges
2. `Shop` - 222 edges
3. `ProductImportItem` - 163 edges
4. `ProductShop` - 157 edges
5. `ProductImportBatch` - 155 edges
6. `ProductUpdateItem` - 147 edges
7. `TestCase` - 128 edges
8. `ProductUpdateBatch` - 126 edges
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

## Communities (225 total, 116 thin omitted)

### Community 0 - "CategoryDescription"
Cohesion: 0.06
Nodes (11): {closure#7}(), CategoryDescription, CategoryProduct, {closure#1}(), {closure#14}(), {closure#15}(), {closure#4}(), {closure#5}() (+3 more)

### Community 1 - "Illuminate\Support\Str"
Cohesion: 0.06
Nodes (6): ProductImportAttributePairsException, {closure#1}(), AiTranslationCacheRelationTrait, {closure#1}(), DescriptionsTrait, AiPromptHasherService

### Community 2 - "CatalogProductActionsTest.php"
Cohesion: 0.08
Nodes (10): CreateCategory, CreateProduct, ProcessAttributeNameTranslationJob, ProcessCatalogProductRestoreBatchJob, ProcessCategoryNameTranslationJob, AiTranslationPromptBuilderService, {closure#1}(), {closure#2}() (+2 more)

### Community 3 - "CategoryResource"
Cohesion: 0.11
Nodes (4): CategoryResource, {closure#5}(), {closure#6}(), ListCategories

### Community 4 - "ProcessProductUpdateItemJob.php"
Cohesion: 0.13
Nodes (4): {closure#1}(), ProcessProductRestoreBatchJob, ProcessProductTranslationJob, ProductRestoreBatchStatusService

### Community 5 - "Illuminate\Database\Eloquent\Builder"
Cohesion: 0.03
Nodes (68): {closure#1}(), {closure#10}(), {closure#11}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}() (+60 more)

### Community 6 - "ProductShopBindingService"
Cohesion: 0.08
Nodes (3): {closure#11}(), {closure#4}(), ProductShopBindingService

### Community 7 - "Illuminate\Database\Eloquent\Relations\BelongsTo"
Cohesion: 0.03
Nodes (18): {closure#2}(), AttributeShop, BrandShop, CategoryShop, ManufacturerShop, {closure#1}(), {closure#5}(), UserGroupToShop (+10 more)

### Community 8 - "ProductDeleteQueueServiceTest.php"
Cohesion: 0.18
Nodes (7): {closure#2}(), {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), whereRaw()

### Community 9 - "ProductForm.php"
Cohesion: 0.04
Nodes (9): {closure#2}(), {closure#2}(), {closure#3}(), {closure#7}(), {closure#2}(), {closure#1}(), {closure#14}(), {closure#15}() (+1 more)

### Community 10 - "Manufacturer"
Cohesion: 0.08
Nodes (15): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+7 more)

### Community 11 - "ProductBackups"
Cohesion: 0.06
Nodes (8): ProductBackups, ProductBackupRestoreService, ProcessProductRestoreBatchJobTest, ProcessProductUpdateItemJobBackupFlowTest, channel(), ProductBackupsRetentionTest, channel(), ProductBackupRestoreServiceUnusedSelectionTest

### Community 13 - "PHPUnit\Framework\TestCase"
Cohesion: 0.09
Nodes (3): ProductFormImmutableFieldsTest, ExampleTest, ProductUpdateItemsNoInlineEditTest

### Community 15 - "User"
Cohesion: 0.13
Nodes (3): {closure#1}(), User, DatabaseSeeder

### Community 16 - "ProductImportItem"
Cohesion: 0.04
Nodes (32): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#14}(), {closure#22}(), {closure#23}(), {closure#24}() (+24 more)

### Community 17 - "ProductUpdateBatchesStatusEnum"
Cohesion: 0.21
Nodes (8): ProductUpdateBatchesStatusEnum, CANCELED, COMPLETED, FAILED, NEW, PARTIAL_FAILED, PROCESSING, ProcessCatalogProductRestoreBatchJobTest

### Community 18 - "ProductImportItemsRelationManager"
Cohesion: 0.06
Nodes (13): {closure#40}(), {closure#41}(), {closure#42}(), {closure#43}(), {closure#44}(), {closure#45}(), {closure#81}(), {closure#87}() (+5 more)

### Community 19 - "ProductImportActionsTest.php"
Cohesion: 0.08
Nodes (18): ProductImportBatchesSourceTypeEnum, ADMIN_PANEL, CSV_FILE, EXCEL_FILE, GOOGLE_SHEET, ProductImportItemsStatusEnum, FAILED, NEW (+10 more)

### Community 20 - "ProductUpdateItem"
Cohesion: 0.08
Nodes (28): {closure#10}(), {closure#14}(), {closure#16}(), {closure#17}(), {closure#18}(), {closure#19}(), {closure#20}(), {closure#21}() (+20 more)

### Community 21 - "Illuminate\Database\Eloquent\Model"
Cohesion: 0.06
Nodes (8): EditBrand, EditCategory, EditManufacturer, EditProductDelete, CreateShopLanguage, EditShopLanguage, CommonTrait, EditPageTrait

### Community 22 - "TestCase"
Cohesion: 0.08
Nodes (7): ExampleTest, OpaChirikPanelLoginPageLoadsTest, ProcessProductShopBindingUniqueDispatchTest, TestCase, ProductImportItemsEditModalStayOpenTest, RelationManagerQueryContextTest, TestIsolationGuardTest

### Community 23 - "ProductDeleteItem"
Cohesion: 0.13
Nodes (14): {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+6 more)

### Community 24 - ".schema"
Cohesion: 0.02
Nodes (114): ProductUpdateQueueService, {closure#1}(), {closure#2}(), down(), up(), {closure#1}(), down(), up() (+106 more)

### Community 25 - "Illuminate\Database\Schema\Blueprint"
Cohesion: 0.03
Nodes (122): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}(), {closure#1}() (+114 more)

### Community 26 - "Category"
Cohesion: 0.06
Nodes (17): CategoriesTable, {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}() (+9 more)

### Community 27 - "ProductImportBatchesStatusEnum"
Cohesion: 0.10
Nodes (14): ProductImportBatchesStatusEnum, CANCELED, COMPLETED, FAILED, NEW, PARTIAL_FAILED, PROCESSING, {closure#1}() (+6 more)

### Community 28 - "ProcessCatalogProductRestoreItemJob"
Cohesion: 0.11
Nodes (4): {closure#4}(), {closure#1}(), {closure#3}(), ProcessCatalogProductRestoreItemJob

### Community 29 - ".parent"
Cohesion: 0.06
Nodes (6): {closure#1}(), channel(), EditProductExternalProductIdTest, channel(), ProductsTableDeleteQueueTest, setUser()

### Community 30 - "StoppedProductImportTest.php"
Cohesion: 0.06
Nodes (21): ProductDeleteBatchesSourceTypeEnum, ADMIN_PANEL, EXCEL_FILE, GOOGLE_SHEET, LOCAL_PRODUCTS, ProductUpdateBatchesSourceTypeEnum, CSV_FILE, EDIT_PRODUCT_API (+13 more)

### Community 31 - "ProductImportBatch"
Cohesion: 0.08
Nodes (18): {closure#2}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}() (+10 more)

### Community 32 - "HelpersTest"
Cohesion: 0.13
Nodes (8): {closure#1}(), {closure#2}(), clear_telephone(), parse_telephone(), string_to_array(), trim_strs_in_arr(), HelpersTest, run()

### Community 35 - "AdminPagesRenderTest.php"
Cohesion: 0.11
Nodes (6): CreateAttribute, EditAttribute, CreateShop, EditShop, {closure#1}(), {closure#2}()

### Community 37 - "ProductShop"
Cohesion: 0.06
Nodes (9): ProductForm, {closure#43}(), {closure#65}(), {closure#72}(), {closure#13}(), {closure#20}(), {closure#52}(), ProductShop (+1 more)

### Community 39 - "ProductExportItem"
Cohesion: 0.09
Nodes (6): {closure#1}(), ProductExportItem, {closure#1}(), {closure#2}(), ProductExportBatchStatusService, {closure#3}()

### Community 40 - "ShopLanguage.php"
Cohesion: 0.18
Nodes (8): {closure#1}(), {closure#10}(), {closure#2}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#8}(), {closure#9}()

### Community 41 - "ShopLanguage"
Cohesion: 0.05
Nodes (11): {closure#91}(), BrandDescription, ManufacturerDescription, ProductDescription, ShopLanguage, {closure#1}(), {closure#12}(), {closure#13}() (+3 more)

### Community 42 - "InteractsWithShopApiTest.php"
Cohesion: 0.16
Nodes (8): {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), dateTime(), InteractsWithShopApiTest, isOpenCart(), send()

### Community 43 - "ProcessProductRestoreBatchJobTest.php"
Cohesion: 0.11
Nodes (13): channel(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#2}(), {closure#3}(), {closure#4}() (+5 more)

### Community 44 - "InteractsWithShopApi"
Cohesion: 0.16
Nodes (3): {closure#1}(), InteractsWithShopApi, validate_url()

### Community 45 - "ProcessProductUpdateItemJobBackupFlowTest.php"
Cohesion: 0.09
Nodes (19): ProductUpdateItemsStatusEnum, FAILED, NEW, NORMALIZED, NOT_QUEUED, PROCESSING, SUCCESSED, {closure#1}() (+11 more)

### Community 46 - "Product"
Cohesion: 0.05
Nodes (16): {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#4}(), {closure#42}(), {closure#44}(), {closure#45}() (+8 more)

### Community 50 - "ShopLanguageResource.php"
Cohesion: 0.16
Nodes (3): ListShopLanguages, ShopLanguageForm, ShopLanguageResource

### Community 51 - "Illuminate\Support\Collection"
Cohesion: 0.13
Nodes (19): AttributeForm, {closure#12}(), {closure#20}(), {closure#15}(), {closure#16}(), {closure#59}(), {closure#62}(), {closure#64}() (+11 more)

### Community 55 - "ProductDeleteBatch"
Cohesion: 0.11
Nodes (4): CreateProductDelete, {closure#1}(), ProcessProductDeleteBatchJob, ProductDeleteBatch

### Community 56 - "Illuminate\Database\Eloquent\Collection"
Cohesion: 0.07
Nodes (5): {closure#50}(), {closure#52}(), {closure#54}(), {closure#56}(), ProductsTable

### Community 57 - "CatalogReferenceResourcesTest"
Cohesion: 0.12
Nodes (3): CategoryForm, CategoryFormExternalCategoryIdTest, CatalogReferenceResourcesTest

### Community 58 - "Filament\Actions\Action"
Cohesion: 0.17
Nodes (4): DownloadBatchErrorLogAction, {closure#41}(), ViewProductDeleteBatch, ViewProductImportBatch

### Community 62 - "TotalModelItemsResourceTrait"
Cohesion: 0.06
Nodes (14): AdminNavigationGroupEnum, Catalog, ProductManagement, Shops, Users, AttributeResource, ListAttributes, {closure#2}() (+6 more)

### Community 64 - "SdkClientGuardTest.php"
Cohesion: 0.19
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 66 - "ProcessProductUpdateItemJob"
Cohesion: 0.07
Nodes (7): {closure#2}(), ProcessProductUpdateItemJob, {closure#2}(), {closure#4}(), {closure#5}(), {closure#6}(), ProcessProductUpdateItemJobTest

### Community 67 - "ProductExportItemsStatusEnum"
Cohesion: 0.14
Nodes (8): ProductExportItemsStatusEnum, EXPORTED, FAILED, NORMALIZED, PARTIAL_FAILED, PROCESSING, QUEUED, ProcessProductExportItemJobFailureTest

### Community 68 - "Shop"
Cohesion: 0.08
Nodes (11): {closure#16}(), {closure#47}(), {closure#49}(), {closure#51}(), {closure#53}(), {closure#55}(), {closure#12}(), {closure#24}() (+3 more)

### Community 69 - "ProductUpdateItemsRelationManager"
Cohesion: 0.21
Nodes (4): {closure#1}(), {closure#11}(), ProductUpdateItemsRelationManager, ProductUpdateItemsDeleteVisibilityTest

### Community 70 - "ProcessCatalogProductRestoreBatchJobTest.php"
Cohesion: 0.07
Nodes (20): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#2}() (+12 more)

### Community 72 - "ProductUpdateScopeService.php"
Cohesion: 0.22
Nodes (5): {closure#1}(), {closure#2}(), {closure#4}(), {closure#5}(), ProductUpdateScopeService

### Community 73 - "ProductResourceOptionsService.php"
Cohesion: 0.05
Nodes (12): {closure#1}(), {closure#11}(), {closure#14}(), {closure#15}(), {closure#19}(), {closure#2}(), {closure#3}(), {closure#4}() (+4 more)

### Community 76 - "ProductExportRecoveryService.php"
Cohesion: 0.31
Nodes (3): {closure#1}(), {closure#2}(), ProductExportRecoveryService

### Community 77 - "string_value"
Cohesion: 0.14
Nodes (7): {closure#21}(), {closure#1}(), {closure#3}(), {closure#5}(), {closure#7}(), {closure#8}(), string_value()

### Community 83 - "Illuminate\Http\Client\Response"
Cohesion: 0.12
Nodes (8): {closure#4}(), {closure#1}(), {closure#2}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}()

### Community 84 - "ProductDeletesTable.php"
Cohesion: 0.12
Nodes (12): ProductDeleteBatchesStatusEnum, CANCELED, COMPLETED, FAILED, NEW, PARTIAL_FAILED, PROCESSING, {closure#3}() (+4 more)

### Community 85 - "ProcessProductExportItemJobFailureTest.php"
Cohesion: 0.04
Nodes (59): {closure#1}(), {closure#2}(), {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#2}() (+51 more)

### Community 86 - "UserResource.php"
Cohesion: 0.12
Nodes (4): CreateUser, EditUser, ListUsers, UserResource

### Community 88 - "ProductExportRecoveryServiceTest.php"
Cohesion: 0.24
Nodes (4): {closure#1}(), {closure#2}(), {closure#3}(), ProductExportRecoveryServiceTest

### Community 93 - "Brand"
Cohesion: 0.06
Nodes (17): BrandsTable, {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#3}(), {closure#4}(), {closure#5}() (+9 more)

### Community 94 - "ProcessProductExportItemJobShopScopePayloadTest.php"
Cohesion: 0.07
Nodes (25): {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#17}() (+17 more)

### Community 95 - "BrandResource"
Cohesion: 0.17
Nodes (4): BrandResource, CreateBrand, ListBrands, BrandForm

### Community 96 - "Filament\Schemas\Schema"
Cohesion: 0.14
Nodes (6): ProductDeleteResource, ProductDeleteForm, {closure#6}(), {closure#7}(), ProductImportBatchForm, ProductUpdateBatchForm

### Community 103 - "Filament\Resources\Pages\ListRecords"
Cohesion: 0.08
Nodes (6): ListManufacturers, ListProducts, ProductResource, ListProductDeletes, ListProductImportBatches, ListShops

### Community 104 - "ProductUpdateBatch"
Cohesion: 0.11
Nodes (12): {closure#1}(), {closure#2}(), {closure#2}(), {closure#11}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}() (+4 more)

### Community 108 - "ProductBatchErrorAuditServiceTest.php"
Cohesion: 0.14
Nodes (4): {closure#1}(), {closure#2}(), {closure#3}(), ProductBatchErrorAuditServiceTest

### Community 109 - "AiTranslationHashCacheServicesTest.php"
Cohesion: 0.09
Nodes (3): {closure#1}(), AiTranslationCache, AiTranslationHashCacheServicesTest

### Community 112 - "integer_value"
Cohesion: 0.13
Nodes (3): {closure#4}(), integer_value(), {closure#3}()

### Community 113 - "UsersTable.php"
Cohesion: 0.10
Nodes (10): ShopLanguagesTable, ShopsTable, BooleanFilterTrait, FieldOptionResolverTrait, BooleanTableTrait, CommonTextTableTrait, DateTableTrait, ImageTableTrait (+2 more)

### Community 114 - "ProductRestoreQueueService.php"
Cohesion: 0.17
Nodes (3): {closure#2}(), {closure#5}(), ProductRestoreQueueService

### Community 115 - "ProductDeleteItemsStatusEnum"
Cohesion: 0.15
Nodes (8): ProductDeleteItemsStatusEnum, DELETED, FAILED, NEW, PROCESSING, {closure#1}(), {closure#2}(), NormalizesProductServiceInput

### Community 116 - "RetryFailedExportsDialog"
Cohesion: 0.22
Nodes (4): RetryFailedExportsDialog, {closure#56}(), {closure#67}(), {closure#23}()

### Community 117 - "CommonTextFormTrait"
Cohesion: 0.09
Nodes (7): ProductDeleteItemsRelationManager, ShopLanguagesRelationManager, ShopForm, CommonTextFormTrait, ImageFormTrait, ToggleCheckboxFormTrait, UserForm

### Community 118 - "EditProduct"
Cohesion: 0.12
Nodes (5): {closure#3}(), EditProduct, EditProductApiSaveSanitizationTest, EditProductImmutableFieldsTest, ProductFormAttributeTabsFallbackTest

### Community 124 - "autoload-dev"
Cohesion: 0.67
Nodes (3): autoload-dev, psr-4, Tests\\

### Community 125 - "ProductExportQueueServiceTest.php"
Cohesion: 0.29
Nodes (5): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}()

### Community 126 - "Filament\Tables\Table"
Cohesion: 0.11
Nodes (4): AttributesTable, ApiUpdateModeSchema, ProductDeletesTable, ProductUpdateBatchesTable

### Community 129 - "helpers.php"
Cohesion: 0.08
Nodes (20): {closure#13}(), {closure#14}(), {closure#26}(), decode_html_entities(), escape_special_html(), from_json(), get_now_date(), json_decode_throw() (+12 more)

### Community 130 - "AiDbCachedTranslatorAbstract"
Cohesion: 0.05
Nodes (15): AiDbCachedTranslatorAbstract, OpenAiTranslatorService, AiTranslationService, AttributeDescriptionAiTranslatorService, AttributeNameAiTranslatorService, BrandDescriptionAiTranslatorService, BrandNameAiTranslatorService, CategoryDescriptionAiTranslatorService (+7 more)

### Community 133 - "AttributeDescription"
Cohesion: 0.09
Nodes (3): AttributeDescription, {closure#2}(), {closure#4}()

### Community 135 - "0001_01_01_000001_create_cache_table.php"
Cohesion: 0.18
Nodes (8): {closure#1}(), {closure#2}(), down(), up(), {closure#1}(), {closure#2}(), down(), up()

### Community 136 - "Category.php"
Cohesion: 0.18
Nodes (7): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), SeoUrlRelationTrait

### Community 143 - "NormalizesSeoSlug"
Cohesion: 0.11
Nodes (9): HasCyrillicTransliterationMaps, NormalizesSeoSlug, DefaultSeoSlugService, DeSeoSlugService, EnSeoSlugService, ProductSeoKeywordService, RuSeoSlugService, UaSeoSlugService (+1 more)

### Community 145 - "EditProductAttributeNullLanguagePersistenceTest.php"
Cohesion: 0.25
Nodes (4): {closure#1}(), {closure#2}(), {closure#3}(), EditProductAttributeNullLanguagePersistenceTest

### Community 146 - "compilerOptions"
Cohesion: 0.07
Nodes (29): compilerOptions, allowImportingTsExtensions, allowJs, allowSyntheticDefaultImports, baseUrl, declaration, downlevelIteration, esModuleInterop (+21 more)

### Community 148 - "Attribute"
Cohesion: 0.12
Nodes (5): Attribute, {closure#1}(), {closure#2}(), {closure#1}(), CatalogEntityShopScopedDuplicationTest

### Community 149 - "package.json"
Cohesion: 0.07
Nodes (27): author, email, name, devDependencies, concurrently, laravel-vite-plugin, tailwindcss, @tailwindcss/vite (+19 more)

### Community 151 - ".normalizeHeaderKey"
Cohesion: 0.33
Nodes (3): {closure#23}(), {closure#24}(), {closure#5}()

### Community 153 - "0001_01_01_000000_create_users_table.php"
Cohesion: 0.33
Nodes (5): {closure#1}(), {closure#2}(), {closure#3}(), down(), up()

### Community 154 - "{closure#11}"
Cohesion: 0.20
Nodes (3): {closure#1}(), {closure#10}(), {closure#11}()

### Community 155 - "ProductShopBindingService.php"
Cohesion: 0.03
Nodes (35): ProductDiscount, ProductImage, ProductSpecial, ProductToAttribute, SeoUrl, {closure#1}(), {closure#1}(), {closure#2}() (+27 more)

### Community 156 - "0001_01_01_000002_create_jobs_table.php"
Cohesion: 0.33
Nodes (5): {closure#1}(), {closure#2}(), {closure#3}(), down(), up()

### Community 157 - "2026_02_19_190100_create_manufacturers_tables.php"
Cohesion: 0.33
Nodes (5): {closure#1}(), {closure#2}(), {closure#3}(), down(), up()

### Community 160 - "ProductFormSeoTabsFallbackTest.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), ProductFormSeoTabsFallbackTest

### Community 199 - "OpaChirikPanelProvider.php"
Cohesion: 0.06
Nodes (7): LogFilamentErrors, SetDefaultLocalePrefix, OpaChirikPanelProvider, get_allowed_locales(), {closure#1}(), {closure#2}(), {closure#3}()

### Community 200 - "Longman\TelegramBot\Entities\Update"
Cohesion: 0.33
Nodes (5): get_telegram_doc(), get_telegram_message(), get_telegram_photo(), is_telegram_has_doc(), is_telegram_has_photo()

### Community 204 - "ManufacturerResource.php"
Cohesion: 0.20
Nodes (3): ManufacturerResource, CreateManufacturer, ManufacturerForm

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

### Community 249 - "psr-4"
Cohesion: 0.33
Nodes (6): autoload, files, psr-4, App\\, Database\\Factories\\, Database\\Seeders\\

## Knowledge Gaps
- **76 isolated node(s):** `EXCEL_FILE`, `GOOGLE_SHEET`, `ADMIN_PANEL`, `LOCAL_PRODUCTS`, `NEW` (+71 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 1162 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **116 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Product` connect `Product` to `.buildProductsPayloadFromSheetsRowBased`, `Illuminate\Support\Str`, `CatalogProductActionsTest.php`, `CategoryDescription`, `ProcessProductUpdateItemJob.php`, `Illuminate\Database\Eloquent\Builder`, `AttributeDescription`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `Category.php`, `ProductForm.php`, `ProductDeleteQueueServiceTest.php`, `ProductBackups`, `ProductShopBindingService`, `ProductUpdateInstructionsBuilder`, `ProductEditStateBuilderService`, `AiDbCachedTranslatorAbstract`, `ProductImportItem`, `ProductUpdateDeleteActionsTest`, `ProductImportItemsRelationManager`, `ProductImportActionsTest.php`, `ProductImportActionsTest`, `Illuminate\Database\Eloquent\Model`, `ProductUpdateBatchesStatusEnum`, `SingleProductExportToShopOneLiveTest.php`, `.schema`, `Illuminate\Database\Schema\Blueprint`, `ProductShopBindingService.php`, `ProcessCatalogProductRestoreItemJob`, `.parent`, `CatalogUpdateFieldModesTest`, `StoppedProductImportTest.php`, `.setUp`, `ProductUpdateCatalogEntityResolver`, `ProcessProductExportItemJob`, `ProductUpdateProductResolver`, `ProductShop`, `ProcessProductDeleteBatchJobDocumentTest`, `ProductExportItem`, `ShopLanguage`, `ProcessProductRestoreBatchJobTest.php`, `ProcessProductUpdateItemJobBackupFlowTest.php`, `ProductBatchJobsErrorAuditTest`, `ProcessProductImportBatchJob.php`, `Illuminate\Database\Capsule\Manager`, `ProductSearchTablesTest.php`, `Illuminate\Database\Eloquent\Collection`, `Filament\Actions\Action`, `.queueUpdateForBatchProductShop`, `EditProductPageTest`, `ProductEditPersistenceService`, `ProcessProductUpdateItemJob`, `ProductExportItemsStatusEnum`, `Shop`, `PHPUnit\Framework\TestCase`, `ProcessCatalogProductRestoreBatchJobTest.php`, `StoppedProductImportTest`, `string_value`, `ProductUpdateLocalApplier`, `ProductShopBindingServiceAttributeTranslationTest.php`, `Illuminate\Http\Client\Response`, `ProcessProductExportItemJobFailureTest.php`, `ProcessCatalogProductRestoreItemJobTest`, `ProcessProductShopBindingJob`, `ProcessProductImportBatchJobExcelFullCycleDuplicatesTest`, `ProcessProductExportItemJobShopScopePayloadTest.php`, `ProcessProductDeleteItemJob`, `Filament\Resources\Pages\ListRecords`, `ProcessProductUpdateBatchJobDocumentTest`, `ProcessProductImportBatchSeoUrlsLanguagesTest`, `AiTranslationHashCacheServicesTest.php`, `ProductRestoreQueueService.php`, `EditProduct`, `CatalogProductActionsTest`, `ProductTranslationDispatchTest`, `ProductsTableLocalUpdateQueueTest.php`?**
  _High betweenness centrality (0.119) - this node is a cross-community bridge._
- **What connects `EXCEL_FILE`, `GOOGLE_SHEET`, `ADMIN_PANEL` to the rest of the system?**
  _76 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `CategoryDescription` be split into smaller, more focused modules?**
  _Cohesion score 0.06025641025641026 - nodes in this community are weakly interconnected._
- **Why does `Shop` connect `Shop` to `Illuminate\Support\Str`, `CatalogProductActionsTest.php`, `ProductImportActionsTest`, `ProcessProductUpdateItemJob.php`, `Illuminate\Database\Eloquent\Builder`, `ProductShopBindingService`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `Category.php`, `ProductForm.php`, `Manufacturer`, `ProductBackups`, `ProductUpdateDeleteActionsTest`, `SingleProductExportToShopOneLiveTest.php`, `ProductImportItem`, `ProductUpdateBatchesStatusEnum`, `ProductImportItemsRelationManager`, `ProductImportActionsTest.php`, `ProductUpdateItem`, `Illuminate\Database\Eloquent\Model`, `ProductEditStateBuilderServiceTest`, `ProductDeleteItem`, `Attribute`, `Illuminate\Database\Schema\Blueprint`, `Category`, `{closure#11}`, `ProcessCatalogProductRestoreItemJob`, `ProductShopBindingService.php`, `CatalogUpdateFieldModesTest`, `ProductImportBatch`, `StoppedProductImportTest.php`, `.setUp`, `ProcessProductExportItemJob`, `AdminPagesRenderTest.php`, `ProductShop`, `ProcessProductDeleteBatchJobDocumentTest`, `ShopLanguage`, `InteractsWithShopApiTest.php`, `InteractsWithShopApi`, `ProcessProductUpdateItemJobBackupFlowTest.php`, `Product`, `ProcessProductImportBatchJob.php`, `CatalogReferenceResourcesTest`, `TotalModelItemsResourceTrait`, `EditProductPageTest`, `ProcessProductUpdateItemJob`, `ProductExportItemsStatusEnum`, `ProcessCatalogProductRestoreBatchJobTest.php`, `StoppedProductImportTest`, `string_value`, `CatalogEntityShopScopedDuplicationTest.php`, `ProductShopBindingServiceAttributeTranslationTest.php`, `Illuminate\Http\Client\Response`, `ProcessProductExportItemJobFailureTest.php`, `ProcessCatalogProductRestoreItemJobTest`, `AdminPagesRenderTest`, `Brand`, `ProcessProductExportItemJobShopScopePayloadTest.php`, `ProcessProductDeleteItemJob`, `ProductUpdateBatch`, `ProcessProductUpdateBatchJobDocumentTest`, `CommonTextFormTrait`, `CatalogProductActionsTest`?**
  _High betweenness centrality (0.085) - this node is a cross-community bridge._
- **Should `Illuminate\Support\Str` be split into smaller, more focused modules?**
  _Cohesion score 0.06285714285714286 - nodes in this community are weakly interconnected._
- **Why does `TestCase` connect `TestCase` to `Illuminate\Support\Str`, `CatalogProductActionsTest.php`, `ProductImportActionsTest`, `ProductDeleteQueueServiceTest.php`, `ProcessProductShopBindingJobLoggingTest.php`, `ProductBackups`, `ProductUpdateDeleteActionsTest`, `ProductDeleteQueueServiceTest`, `SingleProductExportToShopOneLiveTest.php`, `ProductEditStateBuilderServiceTest`, `ProductUpdateBatchesStatusEnum`, `EditProductAttributeNullLanguagePersistenceTest.php`, `ProductImportActionsTest.php`, `SdkClientGuardTest`, `CategoryAttributeDeletionCascadeTest`, `.schema`, `Illuminate\Database\Schema\Blueprint`, `CreateProductImportBatchGoogleSheetsAsyncTest`, `ProductImportBatchesStatusEnum`, `StoppedProductImportTest.php`, `CatalogUpdateFieldModesTest`, `.setUp`, `ProductUpdateCatalogEntityResolver`, `ProductImportBatch`, `AdminPagesRenderTest.php`, `ProductFormSeoTabsFallbackTest.php`, `HelpersTest`, `ProcessProductDeleteBatchJobDocumentTest`, `InteractsWithShopApiTest.php`, `ProcessProductRestoreBatchJobTest.php`, `ProcessProductUpdateItemJobBackupFlowTest.php`, `Product`, `ProductBatchJobsErrorAuditTest`, `ProcessProductImportBatchJob.php`, `CatalogReferenceResourcesTest`, `EditProductPageTest`, `SdkClientGuardTest.php`, `ProcessProductUpdateItemJob`, `ProductExportItemsStatusEnum`, `Shop`, `ProcessCatalogProductRestoreBatchJobTest.php`, `StoppedProductImportTest`, `ModelReadMethodsTest`, `ProcessProductExportItemJobFailureTest.php`, `ProductExportRecoveryServiceTest.php`, `ProcessCatalogProductRestoreItemJobTest`, `AdminPagesRenderTest`, `ProcessProductImportBatchJobExcelFullCycleDuplicatesTest`, `ProcessProductImportBatchJobGoogleSheetsAsyncExportTest`, `ProcessProductExportItemJobShopScopePayloadTest.php`, `ProductRestoreBatchStatusServiceTest`, `ProcessProductDeleteItemJob`, `ProductExportQueueServiceTest`, `ProcessProductUpdateBatchJobDocumentTest`, `ProcessProductImportBatchSeoUrlsLanguagesTest`, `ProductBatchErrorAuditServiceTest.php`, `EditProduct`, `CatalogProductActionsTest`, `AppServiceProvider`, `ProductTranslationDispatchTest`, `StoppedDocumentPreparationTest`, `BatchErrorLogDownloadTest`, `ProductExportQueueServiceTest.php`?**
  _High betweenness centrality (0.066) - this node is a cross-community bridge._
- **Should `CatalogProductActionsTest.php` be split into smaller, more focused modules?**
  _Cohesion score 0.07926829268292683 - nodes in this community are weakly interconnected._