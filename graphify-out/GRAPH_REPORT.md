# Graph Report - keep-batch-on-empty-delete-retry  (2026-12-28)

## Corpus Check
- 414 files · ~165,236 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 35 file(s) not represented in the graph (top: (none) 19, .xml 9, .neon 5)

## Summary
- 4663 nodes · 12486 edges · 222 communities (104 shown, 118 thin omitted)
- Extraction: 96% EXTRACTED · 4% INFERRED · 0% AMBIGUOUS · INFERRED: 500 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `8090dfb1`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- CategoriesTable.php
- Illuminate\Support\Str
- AiTranslationPromptBuilderService
- CategoryResource
- Illuminate\Support\Facades\Log
- Illuminate\Database\Eloquent\Builder
- ProductShopBindingService
- Illuminate\Database\Eloquent\Relations\BelongsTo
- ProductDeleteQueueServiceTest.php
- ProductForm.php
- ManufacturersTable.php
- ProductBackups
- ProductUpdateDeleteActionsTest
- ProductImportItemsRestoreFromBackupTest.php
- ProductEditStateBuilderService
- User
- ProductImportItem
- ProductUpdateBatchesStatusEnum
- ProductImportItemsRelationManager
- TestCase
- ProductUpdateItem
- Illuminate\Database\Eloquent\Model
- EditProductAttributeNullLanguagePersistenceTest.php
- ProductDeleteItem
- .schema
- Illuminate\Database\Schema\Blueprint
- Category
- Product
- ProcessCatalogProductRestoreItemJob
- ProductsTableDeleteQueueTest.php
- StoppedProductImportTest.php
- ProductImportBatch
- parse_telephone
- Filament\Schemas\Schema
- ManufacturerResource
- ShopLanguage
- ProductUpdateProductResolver
- ProductShop
- ProcessProductDeleteBatchJobDocumentTest
- ProductExportItem
- ShopLanguage.php
- Brand
- InteractsWithShopApiTest.php
- Closure
- InteractsWithShopApi
- ProcessCatalogProductRestoreItemJobTest
- ProductImportItemProductLinkingTest
- ProductExportQueueService.php
- ProductBatchJobsErrorAuditTest
- ProcessProductImportBatchJob
- ProductImportItemsRelationManager.php
- Illuminate\Support\Collection
- ProcessProductImportBatchJob.php
- PHPUnit\Framework\TestCase
- ProcessProductDeleteBatchJob
- Illuminate\Database\Eloquent\Collection
- ProductDeleteBatchStatusServiceTest
- ProductUpdateBatchResource
- ProductImportItemProductLinkingTest.php
- CategoryProduct
- ProductShopBindingServiceExternalMappingsTest.php
- Filament\Tables\Table
- ProductUpdateBatchStatusServiceTest
- SdkClientGuardTest.php
- ProductEditPersistenceService
- ProcessProductUpdateItemJob
- ProcessProductExportItemJob
- Shop
- ProcessAttributeNameTranslationJob
- ProcessCatalogProductRestoreBatchJobTest.php
- ProcessProductImportBatchJobAutoBindShopIdTest
- Attribute
- ProductResourceOptionsService.php
- StoppedProductImportTest
- ProductImportPayloadTranslationService
- AttributesTable.php
- string_value
- ProductUpdateSheet
- ProductBackupRestoreService
- ProductUpdateLocalApplier
- Illuminate\Http\Client\Response
- ProductDeleteBatch
- ProcessProductExportItemJobFailureTest.php
- UserResource
- Throwable
- ProductExportRecoveryServiceTest.php
- ProductUpdateBatch
- ProcessProductShopBindingJobLoggingTest.php
- ProductExportQueueServiceTest
- ProcessProductImportBatchJobExcelFullCycleDuplicatesTest
- BrandsTable.php
- .test_it_builds_export_payload_only_from_target_shop_scoped_categories_and_attributes
- ProductShopBindingQueueService.php
- ProductDeleteResource
- ProcessProductUpdateBatchJob
- ProductRestoreBatchStatusServiceTest
- ProcessProductDeleteItemJob
- ShopResource
- Filament\Forms\Components\DateTimePicker
- ApiTelegramMessageService
- Filament\Resources\Pages\ListRecords
- ProductUpdateQueueService
- ProcessProductUpdateBatchJobDocumentTest
- ProductResourceOptionsService
- ProcessProductImportBatchSeoUrlsLanguagesTest
- ProductBatchErrorAuditServiceTest.php
- AiTranslationHashCacheServicesTest.php
- RecoverStaleProductExportsCommand.php
- AiPromptHasherService
- integer_value
- UsersTable.php
- ProcessCatalogProductRestoreBatchJob
- CatalogReferenceResourcesTest
- RetryFailedExportsDialog
- CommonTextFormTrait
- EditProduct
- CatalogProductActionsTest
- ProductExportRecoveryService.php
- AttributeResource
- StoppedDocumentPreparationTest
- BrandResource
- autoload-dev
- ProductSeoKeywordService
- ApiUpdateModeSchema
- .buildOptionsByIds
- helpers.php
- AiDbCachedTranslatorAbstract
- ProductImportActionsTest
- ProductUpdateDocumentReader
- ProductUpdateInstructionsBuilder
- ProductEditStateBuilderServiceTest
- ProductDeleteItemsRelationManager
- ProductBackups.php
- CreateProductDelete
- .getShopLanguageOptions
- .parent
- ProductDeleteBatchesStatusEnum
- bootstrap/app.php
- ProductTranslationDispatchTest
- NormalizesSeoSlug
- .normalizeHeaderKey
- 0001_01_01_000002_create_jobs_table.php
- compilerOptions
- SdkClientGuardTest
- EditProductPageTest
- package.json
- 2026_02_19_190100_create_manufacturers_tables.php
- .setUp
- CreateProductImportBatchGoogleSheetsAsyncTest
- ProductImportItemsDeleteVisibilityTest
- {closure#11}
- ProductShopBindingService.php
- CategoryAttributeDeletionCascadeTest
- ProductBackupsMigrationTest.php
- .getCategoryLabelsByIds
- .getBrandLabelsByIds
- CreateProductImportBatch
- .test_it_stops_update_flow_when_backup_request_fails
- OpaChirikPanelProvider.php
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
1. `Product` - 283 edges
2. `Shop` - 225 edges
3. `ProductUpdateItem` - 170 edges
4. `ProductImportItem` - 166 edges
5. `ProductShop` - 159 edges
6. `ProductImportBatch` - 157 edges
7. `ProductUpdateBatch` - 148 edges
8. `TestCase` - 134 edges
9. `ShopLanguage` - 125 edges
10. `Category` - 117 edges

## Surprising Connections (you probably didn't know these)
- `{closure#5}()` --calls--> `integer_value()`  [INFERRED]
  app-code/app/app/Models/Products/ProductBackups.php → app-code/app/app/Supports/helpers.php
- `{closure#1}()` --calls--> `integer_value()`  [INFERRED]
  app-code/app/app/Models/Products/ProductShop.php → app-code/app/app/Supports/helpers.php
- `{closure#6}()` --calls--> `string_value()`  [INFERRED]
  app-code/app/app/Models/Shops/ShopLanguage.php → app-code/app/app/Supports/helpers.php
- `{closure#10}()` --calls--> `integer_value()`  [INFERRED]
  app-code/app/app/Models/Shops/ShopLanguage.php → app-code/app/app/Supports/helpers.php
- `{closure#1}()` --calls--> `string_value()`  [INFERRED]
  app-code/app/app/Providers/AppServiceProvider.php → app-code/app/app/Supports/helpers.php

## Import Cycles
- None detected.

## Communities (222 total, 118 thin omitted)

### Community 0 - "CategoriesTable.php"
Cohesion: 0.08
Nodes (16): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}() (+8 more)

### Community 1 - "Illuminate\Support\Str"
Cohesion: 0.09
Nodes (8): ProductUpdateItemsStatusEnum, FAILED, NEW, NORMALIZED, NOT_QUEUED, PROCESSING, SUCCESSED, ProductPayloadBuilderService

### Community 3 - "CategoryResource"
Cohesion: 0.07
Nodes (7): CategoryResource, CreateCategory, EditCategory, {closure#5}(), {closure#6}(), ListCategories, CategoryForm

### Community 4 - "Illuminate\Support\Facades\Log"
Cohesion: 0.11
Nodes (6): {closure#1}(), ProcessCategoryNameTranslationJob, ProcessProductRestoreBatchJob, ProcessProductShopBindingJob, ProcessProductTranslationJob, ProcessProductShopBindingJobTest

### Community 5 - "Illuminate\Database\Eloquent\Builder"
Cohesion: 0.05
Nodes (45): {closure#1}(), {closure#12}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#17}(), {closure#18}(), {closure#20}() (+37 more)

### Community 6 - "ProductShopBindingService"
Cohesion: 0.09
Nodes (3): {closure#11}(), {closure#4}(), ProductShopBindingService

### Community 7 - "Illuminate\Database\Eloquent\Relations\BelongsTo"
Cohesion: 0.05
Nodes (7): {closure#2}(), AttributeShop, BrandShop, CategoryShop, ManufacturerShop, {closure#2}(), {closure#3}()

### Community 8 - "ProductDeleteQueueServiceTest.php"
Cohesion: 0.16
Nodes (7): {closure#2}(), {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), whereRaw()

### Community 9 - "ProductForm.php"
Cohesion: 0.04
Nodes (9): {closure#2}(), {closure#2}(), {closure#3}(), {closure#7}(), {closure#2}(), {closure#1}(), {closure#14}(), {closure#15}() (+1 more)

### Community 10 - "ManufacturersTable.php"
Cohesion: 0.14
Nodes (10): {closure#1}(), {closure#10}(), {closure#11}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}() (+2 more)

### Community 11 - "ProductBackups"
Cohesion: 0.08
Nodes (4): ProductBackups, ProductImportItemsRestoreFromBackupTest, ProductBackupsRetentionTest, ProductBackupRestoreServiceUnusedSelectionTest

### Community 15 - "User"
Cohesion: 0.06
Nodes (8): {closure#1}(), User, DatabaseSeeder, AdminPagesRenderTest, BatchErrorLogDownloadTest, CatalogUpdateFieldModesTest, {closure#1}(), ViewProductImportBatchItemsPageTest

### Community 16 - "ProductImportItem"
Cohesion: 0.07
Nodes (21): {closure#10}(), {closure#11}(), {closure#12}(), {closure#14}(), {closure#22}(), {closure#31}(), {closure#33}(), {closure#34}() (+13 more)

### Community 17 - "ProductUpdateBatchesStatusEnum"
Cohesion: 0.20
Nodes (8): ProductUpdateBatchesStatusEnum, CANCELED, COMPLETED, FAILED, NEW, PARTIAL_FAILED, PROCESSING, ProcessCatalogProductRestoreBatchJobTest

### Community 18 - "ProductImportItemsRelationManager"
Cohesion: 0.07
Nodes (13): {closure#36}(), {closure#40}(), {closure#41}(), {closure#42}(), {closure#43}(), {closure#44}(), {closure#45}(), {closure#47}() (+5 more)

### Community 19 - "TestCase"
Cohesion: 0.03
Nodes (46): ProductImportBatchesSourceTypeEnum, ADMIN_PANEL, CSV_FILE, EXCEL_FILE, GOOGLE_SHEET, ProductImportBatchesStatusEnum, CANCELED, COMPLETED (+38 more)

### Community 20 - "ProductUpdateItem"
Cohesion: 0.05
Nodes (40): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#14}(), {closure#16}(), {closure#17}(), {closure#18}() (+32 more)

### Community 21 - "Illuminate\Database\Eloquent\Model"
Cohesion: 0.05
Nodes (4): EditAttribute, EditProductDelete, EditPageTrait, UserGroupToShop

### Community 22 - "EditProductAttributeNullLanguagePersistenceTest.php"
Cohesion: 0.25
Nodes (4): {closure#1}(), {closure#2}(), {closure#3}(), EditProductAttributeNullLanguagePersistenceTest

### Community 23 - "ProductDeleteItem"
Cohesion: 0.10
Nodes (20): {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#3}(), {closure#4}() (+12 more)

### Community 24 - ".schema"
Cohesion: 0.02
Nodes (127): {closure#1}(), {closure#2}(), {closure#3}(), down(), up(), {closure#1}(), {closure#2}(), down() (+119 more)

### Community 25 - "Illuminate\Database\Schema\Blueprint"
Cohesion: 0.02
Nodes (147): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}(), {closure#1}() (+139 more)

### Community 26 - "Category"
Cohesion: 0.03
Nodes (16): CategoriesTable, Category, CategoryDescription, {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#17}() (+8 more)

### Community 27 - "Product"
Cohesion: 0.03
Nodes (24): {closure#10}(), {closure#11}(), {closure#13}(), {closure#4}(), {closure#42}(), {closure#44}(), {closure#45}(), {closure#7}() (+16 more)

### Community 28 - "ProcessCatalogProductRestoreItemJob"
Cohesion: 0.16
Nodes (3): {closure#1}(), {closure#3}(), ProcessCatalogProductRestoreItemJob

### Community 29 - "ProductsTableDeleteQueueTest.php"
Cohesion: 0.09
Nodes (3): channel(), ProductsTableDeleteQueueTest, setUser()

### Community 30 - "StoppedProductImportTest.php"
Cohesion: 0.04
Nodes (29): ProductDeleteBatchesSourceTypeEnum, ADMIN_PANEL, EXCEL_FILE, GOOGLE_SHEET, LOCAL_PRODUCTS, ProductUpdateBatchesSourceTypeEnum, CSV_FILE, EDIT_PRODUCT_API (+21 more)

### Community 31 - "ProductImportBatch"
Cohesion: 0.08
Nodes (17): {closure#2}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}() (+9 more)

### Community 32 - "parse_telephone"
Cohesion: 0.40
Nodes (4): {closure#1}(), {closure#2}(), clear_telephone(), parse_telephone()

### Community 33 - "Filament\Schemas\Schema"
Cohesion: 0.09
Nodes (7): EditBrand, BrandForm, ProductDeleteForm, ProductImportBatchResource, ProductImportBatchForm, ProductUpdateBatchForm, ShopLanguageForm

### Community 34 - "ManufacturerResource"
Cohesion: 0.10
Nodes (6): ManufacturerResource, CreateManufacturer, EditManufacturer, ListManufacturers, ManufacturerForm, ManufacturersTable

### Community 35 - "ShopLanguage"
Cohesion: 0.10
Nodes (10): ProductDescription, ShopLanguage, {closure#1}(), {closure#12}(), {closure#19}(), {closure#23}(), {closure#24}(), {closure#26}() (+2 more)

### Community 37 - "ProductShop"
Cohesion: 0.06
Nodes (9): ProductForm, {closure#43}(), {closure#65}(), {closure#72}(), {closure#13}(), {closure#20}(), {closure#52}(), ProductShop (+1 more)

### Community 39 - "ProductExportItem"
Cohesion: 0.07
Nodes (7): {closure#1}(), ProductExportItem, {closure#1}(), {closure#2}(), ProductExportBatchStatusService, {closure#3}(), SingleProductExportToShopOneLiveTest

### Community 40 - "ShopLanguage.php"
Cohesion: 0.20
Nodes (8): {closure#1}(), {closure#10}(), {closure#2}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#8}(), {closure#9}()

### Community 41 - "Brand"
Cohesion: 0.06
Nodes (9): AttributeDescription, Brand, BrandDescription, Manufacturer, ManufacturerDescription, ProductToManufacturerBrand, ProductUpdateCatalogEntityResolver, CatalogEntityShopScopedDuplicationTest (+1 more)

### Community 42 - "InteractsWithShopApiTest.php"
Cohesion: 0.16
Nodes (8): {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), dateTime(), InteractsWithShopApiTest, isOpenCart(), send()

### Community 43 - "Closure"
Cohesion: 0.19
Nodes (4): LogFilamentErrors, SetDefaultLocalePrefix, get_allowed_locales(), string_to_array()

### Community 44 - "InteractsWithShopApi"
Cohesion: 0.16
Nodes (3): {closure#1}(), InteractsWithShopApi, validate_url()

### Community 47 - "ProductExportQueueService.php"
Cohesion: 0.17
Nodes (6): {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), ProductExportQueueService

### Community 50 - "ProductImportItemsRelationManager.php"
Cohesion: 0.04
Nodes (20): {closure#1}(), {closure#23}(), {closure#24}(), {closure#60}(), {closure#61}(), {closure#63}(), {closure#65}(), {closure#68}() (+12 more)

### Community 51 - "Illuminate\Support\Collection"
Cohesion: 0.09
Nodes (24): AttributeForm, {closure#12}(), {closure#12}(), {closure#20}(), {closure#12}(), {closure#59}(), {closure#62}(), {closure#64}() (+16 more)

### Community 52 - "ProcessProductImportBatchJob.php"
Cohesion: 0.09
Nodes (3): ProductImportAttributePairsException, {closure#7}(), {closure#9}()

### Community 54 - "PHPUnit\Framework\TestCase"
Cohesion: 0.07
Nodes (5): ListProductUpdateBatches, ProductFormImmutableFieldsTest, ExampleTest, ProductUpdateItemsNoInlineEditTest, UpdateInstructionsImmutableFieldsTest

### Community 56 - "Illuminate\Database\Eloquent\Collection"
Cohesion: 0.08
Nodes (5): {closure#50}(), {closure#52}(), {closure#54}(), {closure#56}(), ProductsTable

### Community 58 - "ProductUpdateBatchResource"
Cohesion: 0.08
Nodes (10): DownloadBatchErrorLogAction, {closure#41}(), ViewProductDeleteBatch, ViewProductImportBatch, {closure#7}(), ViewProductUpdateBatch, ProductUpdateBatchResource, {closure#7}() (+2 more)

### Community 59 - "ProductImportItemProductLinkingTest.php"
Cohesion: 0.10
Nodes (4): get_now_date(), resolve_upload_path_placeholders(), {closure#4}(), get_now_date()

### Community 60 - "CategoryProduct"
Cohesion: 0.16
Nodes (3): CategoryProduct, {closure#8}(), ProductSearchTablesTest

### Community 62 - "Filament\Tables\Table"
Cohesion: 0.10
Nodes (9): AdminNavigationGroupEnum, Catalog, ProductManagement, Shops, Users, ProductResource, ShopLanguageResource, TotalModelItemsResourceTrait (+1 more)

### Community 64 - "SdkClientGuardTest.php"
Cohesion: 0.19
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 66 - "ProcessProductUpdateItemJob"
Cohesion: 0.09
Nodes (5): {closure#2}(), {closure#4}(), ProcessProductUpdateItemJob, normalize_array_payload(), ProcessProductUpdateItemJobTest

### Community 67 - "ProcessProductExportItemJob"
Cohesion: 0.09
Nodes (9): ProductExportItemsStatusEnum, EXPORTED, FAILED, NORMALIZED, PARTIAL_FAILED, PROCESSING, QUEUED, ProcessProductExportItemJob (+1 more)

### Community 69 - "ProcessAttributeNameTranslationJob"
Cohesion: 0.11
Nodes (6): CreateProduct, CreateShopLanguage, ProcessAttributeNameTranslationJob, {closure#4}(), {closure#1}(), {closure#2}()

### Community 70 - "ProcessCatalogProductRestoreBatchJobTest.php"
Cohesion: 0.11
Nodes (11): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#2}() (+3 more)

### Community 72 - "Attribute"
Cohesion: 0.12
Nodes (6): Attribute, {closure#1}(), {closure#2}(), {closure#4}(), {closure#5}(), ProductUpdateScopeService

### Community 73 - "ProductResourceOptionsService.php"
Cohesion: 0.06
Nodes (4): {closure#13}(), {closure#14}(), {closure#15}(), {closure#19}()

### Community 76 - "AttributesTable.php"
Cohesion: 0.14
Nodes (10): {closure#1}(), {closure#10}(), {closure#11}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}() (+2 more)

### Community 77 - "string_value"
Cohesion: 0.09
Nodes (11): {closure#21}(), {closure#1}(), {closure#3}(), {closure#5}(), {closure#7}(), {closure#8}(), {closure#1}(), {closure#5}() (+3 more)

### Community 83 - "Illuminate\Http\Client\Response"
Cohesion: 0.18
Nodes (8): {closure#4}(), {closure#1}(), {closure#2}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}()

### Community 84 - "ProductDeleteBatch"
Cohesion: 0.14
Nodes (5): {closure#1}(), {closure#2}(), {closure#2}(), ProductDeleteBatch, {closure#1}()

### Community 85 - "ProcessProductExportItemJobFailureTest.php"
Cohesion: 0.03
Nodes (69): RunsAbandonedJobs, {closure#1}(), {closure#2}(), {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}() (+61 more)

### Community 86 - "UserResource"
Cohesion: 0.15
Nodes (3): CreateUser, EditUser, UserResource

### Community 87 - "Throwable"
Cohesion: 0.14
Nodes (4): ProductBatchErrorAuditService, ProductDeleteBatchStatusService, ProductRestoreBatchStatusService, ProductUpdateBatchStatusService

### Community 88 - "ProductExportRecoveryServiceTest.php"
Cohesion: 0.24
Nodes (4): {closure#1}(), {closure#2}(), {closure#3}(), ProductExportRecoveryServiceTest

### Community 89 - "ProductUpdateBatch"
Cohesion: 0.06
Nodes (18): {closure#2}(), {closure#11}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#9}() (+10 more)

### Community 93 - "BrandsTable.php"
Cohesion: 0.08
Nodes (16): {closure#1}(), {closure#10}(), {closure#11}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}() (+8 more)

### Community 96 - "ProductDeleteResource"
Cohesion: 0.11
Nodes (5): ListProductDeletes, ProductDeleteResource, {closure#6}(), {closure#7}(), ProductDeletesTable

### Community 103 - "Filament\Resources\Pages\ListRecords"
Cohesion: 0.07
Nodes (8): ListAttributes, ListBrands, ListProductImportBatches, EditShopLanguage, ListShopLanguages, CommonTrait, ListShops, ListUsers

### Community 104 - "ProductUpdateQueueService"
Cohesion: 0.07
Nodes (22): ProductUpdateQueueService, {closure#1}(), {closure#11}(), {closure#12}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}() (+14 more)

### Community 108 - "ProductBatchErrorAuditServiceTest.php"
Cohesion: 0.14
Nodes (4): {closure#1}(), {closure#2}(), {closure#3}(), ProductBatchErrorAuditServiceTest

### Community 109 - "AiTranslationHashCacheServicesTest.php"
Cohesion: 0.07
Nodes (3): {closure#1}(), AiTranslationCache, AiTranslationHashCacheServicesTest

### Community 112 - "integer_value"
Cohesion: 0.11
Nodes (4): {closure#1}(), {closure#1}(), integer_value(), {closure#3}()

### Community 113 - "UsersTable.php"
Cohesion: 0.10
Nodes (8): ShopsTable, BooleanFilterTrait, FieldOptionResolverTrait, BooleanTableTrait, CommonTextTableTrait, DateTableTrait, ImageTableTrait, {closure#2}()

### Community 114 - "ProcessCatalogProductRestoreBatchJob"
Cohesion: 0.08
Nodes (12): ProcessCatalogProductRestoreBatchJob, {closure#2}(), {closure#5}(), ProductRestoreQueueService, {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}() (+4 more)

### Community 116 - "RetryFailedExportsDialog"
Cohesion: 0.22
Nodes (4): RetryFailedExportsDialog, {closure#56}(), {closure#67}(), {closure#23}()

### Community 117 - "CommonTextFormTrait"
Cohesion: 0.09
Nodes (7): ShopLanguagesTable, ShopLanguagesRelationManager, ShopForm, CommonTextFormTrait, ImageFormTrait, ToggleCheckboxFormTrait, UserForm

### Community 118 - "EditProduct"
Cohesion: 0.15
Nodes (4): {closure#3}(), EditProduct, EditProductApiSaveSanitizationTest, EditProductImmutableFieldsTest

### Community 120 - "ProductExportRecoveryService.php"
Cohesion: 0.31
Nodes (3): {closure#1}(), {closure#2}(), ProductExportRecoveryService

### Community 124 - "autoload-dev"
Cohesion: 0.67
Nodes (3): autoload-dev, psr-4, Tests\\

### Community 127 - ".buildOptionsByIds"
Cohesion: 0.33
Nodes (4): {closure#2}(), {closure#3}(), {closure#7}(), {closure#9}()

### Community 129 - "helpers.php"
Cohesion: 0.08
Nodes (18): {closure#13}(), {closure#14}(), {closure#26}(), decode_html_entities(), escape_special_html(), from_json(), json_decode_throw(), json_encode_throw() (+10 more)

### Community 130 - "AiDbCachedTranslatorAbstract"
Cohesion: 0.05
Nodes (15): AiDbCachedTranslatorAbstract, OpenAiTranslatorService, AiTranslationService, AttributeDescriptionAiTranslatorService, AttributeNameAiTranslatorService, BrandDescriptionAiTranslatorService, BrandNameAiTranslatorService, CategoryDescriptionAiTranslatorService (+7 more)

### Community 136 - "ProductBackups.php"
Cohesion: 0.29
Nodes (5): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}()

### Community 139 - ".parent"
Cohesion: 0.06
Nodes (9): CategoryFormExternalCategoryIdTest, ProcessProductRestoreBatchJobTest, channel(), EditProductExternalProductIdTest, ProductFormSeoTabsFallbackTest, channel(), ProductExportItemBatchableCompatibilityTest, channel() (+1 more)

### Community 140 - "ProductDeleteBatchesStatusEnum"
Cohesion: 0.13
Nodes (13): ProductDeleteBatchesStatusEnum, CANCELED, COMPLETED, FAILED, NEW, PARTIAL_FAILED, PROCESSING, ProductDeleteItemsStatusEnum (+5 more)

### Community 141 - "bootstrap/app.php"
Cohesion: 0.38
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 143 - "NormalizesSeoSlug"
Cohesion: 0.13
Nodes (7): HasCyrillicTransliterationMaps, NormalizesSeoSlug, DefaultSeoSlugService, DeSeoSlugService, EnSeoSlugService, RuSeoSlugService, UaSeoSlugService

### Community 144 - ".normalizeHeaderKey"
Cohesion: 0.33
Nodes (3): {closure#23}(), {closure#24}(), {closure#5}()

### Community 145 - "0001_01_01_000002_create_jobs_table.php"
Cohesion: 0.33
Nodes (5): {closure#1}(), {closure#2}(), {closure#3}(), down(), up()

### Community 146 - "compilerOptions"
Cohesion: 0.07
Nodes (29): compilerOptions, allowImportingTsExtensions, allowJs, allowSyntheticDefaultImports, baseUrl, declaration, downlevelIteration, esModuleInterop (+21 more)

### Community 149 - "package.json"
Cohesion: 0.07
Nodes (27): author, email, name, devDependencies, concurrently, laravel-vite-plugin, tailwindcss, @tailwindcss/vite (+19 more)

### Community 150 - "2026_02_19_190100_create_manufacturers_tables.php"
Cohesion: 0.33
Nodes (5): {closure#1}(), {closure#2}(), {closure#3}(), down(), up()

### Community 154 - "{closure#11}"
Cohesion: 0.20
Nodes (3): {closure#1}(), {closure#10}(), {closure#11}()

### Community 155 - "ProductShopBindingService.php"
Cohesion: 0.03
Nodes (34): ProductDiscount, ProductImage, ProductSpecial, ProductToAttribute, SeoUrl, {closure#1}(), {closure#1}(), {closure#2}() (+26 more)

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
Cohesion: 0.12
Nodes (5): AppServiceProvider, {closure#1}(), {closure#3}(), OpenAiRateLimiterService, AppServiceProviderTest

### Community 249 - "psr-4"
Cohesion: 0.33
Nodes (6): autoload, files, psr-4, App\\, Database\\Factories\\, Database\\Seeders\\

## Knowledge Gaps
- **76 isolated node(s):** `EXCEL_FILE`, `GOOGLE_SHEET`, `ADMIN_PANEL`, `LOCAL_PRODUCTS`, `NEW` (+71 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 1170 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **118 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Product` connect `Product` to `.buildProductsPayloadFromSheetsRowBased`, `Illuminate\Support\Str`, `AiDbCachedTranslatorAbstract`, `ProductImportActionsTest`, `Illuminate\Support\Facades\Log`, `Illuminate\Database\Eloquent\Builder`, `ProductUpdateInstructionsBuilder`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `ProductDeleteQueueServiceTest.php`, `ProductForm.php`, `ProductShopBindingService`, `.parent`, `ProductUpdateDeleteActionsTest`, `ProductImportItemsRestoreFromBackupTest.php`, `ProductEditStateBuilderService`, `ProductTranslationDispatchTest`, `ProductImportItem`, `User`, `ProductImportItemsRelationManager`, `TestCase`, `EditProductPageTest`, `Illuminate\Database\Eloquent\Model`, `ProductUpdateBatchesStatusEnum`, `.setUp`, `.schema`, `Illuminate\Database\Schema\Blueprint`, `Category`, `ProductShopBindingService.php`, `ProcessCatalogProductRestoreItemJob`, `ProductBackupsMigrationTest.php`, `StoppedProductImportTest.php`, `ProductsTableDeleteQueueTest.php`, `ShopLanguage`, `ProductUpdateProductResolver`, `ProductShop`, `ProcessProductDeleteBatchJobDocumentTest`, `ProductExportItem`, `Brand`, `.test_it_stops_update_flow_when_backup_request_fails`, `ProcessCatalogProductRestoreItemJobTest`, `ProductImportItemProductLinkingTest`, `ProductBatchJobsErrorAuditTest`, `ProductImportItemsRelationManager.php`, `ProcessProductImportBatchJob.php`, `Illuminate\Database\Capsule\Manager`, `PHPUnit\Framework\TestCase`, `Illuminate\Database\Eloquent\Collection`, `ProductBackups`, `ProductUpdateBatchResource`, `ProductImportItemProductLinkingTest.php`, `CategoryProduct`, `Filament\Tables\Table`, `ProductEditPersistenceService`, `ProcessProductUpdateItemJob`, `ProcessProductExportItemJob`, `Shop`, `ProcessAttributeNameTranslationJob`, `ProcessCatalogProductRestoreBatchJobTest.php`, `StoppedProductImportTest`, `string_value`, `ProductUpdateSheet`, `ProductBackupRestoreService`, `ProductUpdateLocalApplier`, `ProductShopBindingServiceAttributeTranslationTest.php`, `ProcessProductExportItemJobFailureTest.php`, `ProductUpdateBatch`, `ProcessProductImportBatchJobExcelFullCycleDuplicatesTest`, `.test_it_builds_export_payload_only_from_target_shop_scoped_categories_and_attributes`, `ProcessProductDeleteItemJob`, `ProductUpdateQueueService`, `ProcessProductUpdateBatchJobDocumentTest`, `ProcessProductImportBatchSeoUrlsLanguagesTest`, `AiTranslationHashCacheServicesTest.php`, `ProcessCatalogProductRestoreBatchJob`, `EditProduct`, `CatalogProductActionsTest`?**
  _High betweenness centrality (0.114) - this node is a cross-community bridge._
- **What connects `EXCEL_FILE`, `GOOGLE_SHEET`, `ADMIN_PANEL` to the rest of the system?**
  _76 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `CategoriesTable.php` be split into smaller, more focused modules?**
  _Cohesion score 0.08333333333333333 - nodes in this community are weakly interconnected._
- **Why does `Shop` connect `Shop` to `CategoriesTable.php`, `Illuminate\Support\Str`, `ProductImportActionsTest`, `Illuminate\Database\Eloquent\Builder`, `ProductShopBindingService`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `ProductEditStateBuilderServiceTest`, `ProductForm.php`, `ManufacturersTable.php`, `ProductUpdateDeleteActionsTest`, `User`, `ProductUpdateBatchesStatusEnum`, `ProductImportItemsRelationManager`, `TestCase`, `ProductUpdateItem`, `Illuminate\Database\Eloquent\Model`, `EditProductPageTest`, `ProductDeleteItem`, `.setUp`, `Illuminate\Database\Schema\Blueprint`, `{closure#11}`, `Product`, `ProcessCatalogProductRestoreItemJob`, `ProductShopBindingService.php`, `StoppedProductImportTest.php`, `ProductImportBatch`, `ProductShop`, `ProcessProductDeleteBatchJobDocumentTest`, `ProductExportItem`, `Brand`, `InteractsWithShopApiTest.php`, `.test_it_stops_update_flow_when_backup_request_fails`, `InteractsWithShopApi`, `ProcessCatalogProductRestoreItemJobTest`, `ProductImportItemsRelationManager.php`, `ProcessProductImportBatchJob.php`, `Filament\Tables\Table`, `ProcessProductUpdateItemJob`, `ProcessProductExportItemJob`, `ProcessCatalogProductRestoreBatchJobTest.php`, `StoppedProductImportTest`, `AttributesTable.php`, `string_value`, `CatalogEntityShopScopedDuplicationTest.php`, `ProductShopBindingServiceAttributeTranslationTest.php`, `ProcessProductExportItemJobFailureTest.php`, `ProductUpdateBatch`, `BrandsTable.php`, `.test_it_builds_export_payload_only_from_target_shop_scoped_categories_and_attributes`, `ProcessProductDeleteItemJob`, `ProductUpdateQueueService`, `ProcessProductUpdateBatchJobDocumentTest`, `CatalogReferenceResourcesTest`, `CommonTextFormTrait`, `CatalogProductActionsTest`?**
  _High betweenness centrality (0.099) - this node is a cross-community bridge._
- **Should `Illuminate\Support\Str` be split into smaller, more focused modules?**
  _Cohesion score 0.09268292682926829 - nodes in this community are weakly interconnected._
- **Why does `TestCase` connect `TestCase` to `ProductImportActionsTest`, `ProductEditStateBuilderServiceTest`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `ProductDeleteQueueServiceTest.php`, `.parent`, `ProductUpdateDeleteActionsTest`, `ProductDeleteBatchesStatusEnum`, `ProductTranslationDispatchTest`, `User`, `ProductUpdateBatchesStatusEnum`, `SdkClientGuardTest`, `EditProductPageTest`, `EditProductAttributeNullLanguagePersistenceTest.php`, `.setUp`, `.schema`, `Illuminate\Database\Schema\Blueprint`, `CreateProductImportBatchGoogleSheetsAsyncTest`, `Category`, `CategoryAttributeDeletionCascadeTest`, `ProductBackupsMigrationTest.php`, `StoppedProductImportTest.php`, `ProductImportBatch`, `ProcessProductDeleteBatchJobDocumentTest`, `ProductExportItem`, `InteractsWithShopApiTest.php`, `.test_it_stops_update_flow_when_backup_request_fails`, `ProcessCatalogProductRestoreItemJobTest`, `ProductBatchJobsErrorAuditTest`, `ProductDeleteBatchStatusServiceTest`, `ProductUpdateBatchStatusServiceTest`, `SdkClientGuardTest.php`, `ProcessProductUpdateItemJob`, `ProcessProductExportItemJob`, `Shop`, `ProcessCatalogProductRestoreBatchJobTest.php`, `StoppedProductImportTest`, `ProcessProductExportItemJobFailureTest.php`, `ProductExportRecoveryServiceTest.php`, `ProductUpdateBatch`, `ProcessProductShopBindingJobLoggingTest.php`, `ProcessProductImportBatchJobGoogleSheetsAsyncExportTest`, `ProcessProductImportBatchJobExcelFullCycleDuplicatesTest`, `ProductExportQueueServiceTest`, `.test_it_builds_export_payload_only_from_target_shop_scoped_categories_and_attributes`, `ProductRestoreBatchStatusServiceTest`, `ProcessProductDeleteItemJob`, `ProductUpdateQueueService`, `ProcessProductUpdateBatchJobDocumentTest`, `ProcessProductImportBatchSeoUrlsLanguagesTest`, `ProductBatchErrorAuditServiceTest.php`, `ProcessCatalogProductRestoreBatchJob`, `CatalogReferenceResourcesTest`, `CatalogProductActionsTest`, `AppServiceProvider.php`, `StoppedDocumentPreparationTest`?**
  _High betweenness centrality (0.086) - this node is a cross-community bridge._
- **Should `CategoryResource` be split into smaller, more focused modules?**
  _Cohesion score 0.07394957983193277 - nodes in this community are weakly interconnected._