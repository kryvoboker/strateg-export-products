# Graph Report - finish-stopped-restores  (2026-12-27)

## Corpus Check
- 406 files · ~158,166 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 35 file(s) not represented in the graph (top: (none) 19, .xml 9, .neon 5)

## Summary
- 4451 nodes · 11676 edges · 226 communities (105 shown, 121 thin omitted)
- Extraction: 96% EXTRACTED · 4% INFERRED · 0% AMBIGUOUS · INFERRED: 480 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `fe655daa`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- ProductPayloadBuilderService.php
- Illuminate\Support\Str
- Illuminate\Database\Eloquent\Model
- CategoryResource
- ProcessCatalogProductRestoreItemJob.php
- Illuminate\Database\Eloquent\Builder
- ProductShopBindingService
- Illuminate\Database\Eloquent\Relations\BelongsTo
- ProductDeleteBatchesStatusEnum
- ProductForm.php
- AttributeDescription
- ProductBackups
- ProductUpdateDeleteActionsTest
- ProductImportItemsRestoreFromBackupTest.php
- ProductEditStateBuilderService
- Illuminate\Database\Eloquent\Relations\BelongsToMany
- ProductImportItemsRelationManager.php
- ProductUpdateBatchesStatusEnum
- ProductImportItemsRelationManager
- ProductImportActionsTest.php
- ProductUpdateItem
- EditProduct.php
- TestCase
- ProductDeleteItem
- .schema
- Illuminate\Database\Schema\Blueprint
- Category
- CategoryDescription
- ProcessCatalogProductRestoreItemJob
- ProductsTableDeleteQueueTest.php
- ProcessProductUpdateBatchJobDocumentTest.php
- ProductImportBatch
- parse_telephone
- ProcessProductUpdateBatchJobLocalCreateOnMissingTest.php
- ProcessProductExportItemJob
- ProductImportItemProductLinkingTest.php
- ProductUpdateProductResolver
- ProductShop
- ProcessProductDeleteBatchJobDocumentTest
- ProductExportItem
- ShopLanguage.php
- ProductToAttribute
- InteractsWithShopApiTest.php
- ProductUpdateQueueServiceTest.php
- InteractsWithShopApi
- ProductUpdateItemsStatusEnum
- ProductExportQueueService.php
- ProductBatchJobsErrorAuditTest
- ProcessProductImportBatchJob
- Manufacturer
- Illuminate\Support\Collection
- ProcessProductImportBatchJob.php
- PHPUnit\Framework\TestCase
- ProcessProductDeleteBatchJob
- Illuminate\Database\Eloquent\Collection
- CatalogReferenceResourcesTest
- ProductDeleteResource
- ProductBackupRestoreService
- ProductUpdateQueueService
- Filament\Tables\Table
- User
- SdkClientGuardTest.php
- ProductEditPersistenceService
- ProcessProductUpdateItemJobTest
- ProductExportItemsStatusEnum
- Product
- ProcessProductUpdateItemJob
- ProcessCatalogProductRestoreBatchJobTest.php
- ProductShopBindingQueueService.php
- ProcessAttributeNameTranslationJob
- ProductResourceOptionsService.php
- ProductRestoreQueueService.php
- FakeAiTranslationService
- ProductForm
- string_value
- ModelReadMethodsTest
- ProductUpdateSheet
- .parent
- ProductUpdateLocalApplier
- Illuminate\Http\Client\Response
- ProductDeleteBatch
- ProcessProductExportItemJobFailureTest.php
- UserResource
- Throwable
- ProductExportRecoveryServiceTest.php
- ProductImportBatchesStatusEnum
- ProcessProductShopBindingJobLoggingTest.php
- AdminPagesRenderTest
- ProcessProductImportBatchJobExcelFullCycleDuplicatesTest
- Brand
- ProcessProductExportItemJobShopScopePayloadTest.php
- ProductImportBatchResource
- CreateProductUpdateBatch
- ProductRestoreBatchStatusServiceTest
- Shop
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
- ProductExportRecoveryService.php
- UserFactory.php
- integer_value
- UsersTable.php
- ProcessCatalogProductRestoreBatchJob
- ProcessProductDeleteItemJobTest
- RetryFailedExportsDialog
- Filament\Schemas\Schema
- EditProduct
- CatalogProductActionsTest
- ProductImportPayloadTranslationService
- ProductTranslationDispatchTest
- SdkClientGuardTest
- BatchErrorLogDownloadTest
- autoload-dev
- ProductExportQueueServiceTest.php
- ApiUpdateModeSchema
- 2026_02_19_190200_create_brands_tables.php
- helpers.php
- AiDbCachedTranslatorAbstract
- ProductImportActionsTest
- ProductUpdateDocumentReader
- ProductSeoKeywordService
- CreateProductDelete
- ProductEditStateBuilderServiceTest
- EditProductAttributeNullLanguagePersistenceTest.php
- ProductBackupsRetentionTest
- ProcessProductImportBatchJobAutoBindShopIdTest
- 0001_01_01_000000_create_users_table.php
- ProductShopBindingQueueServiceTest.php
- ProductUpdateProductResolver.php
- NormalizesSeoSlug
- CatalogUpdateFieldModesTest
- CategoryFormExternalCategoryIdTest.php
- compilerOptions
- ProductBackupRestoreServiceUnusedSelectionTest
- Attribute
- package.json
- HelpersTest
- ProductTranslationDispatchTest.php
- ProductImportBatchesSourceTypeEnum
- ProductFormSeoTabsFallbackTest.php
- {closure#9}
- ShopLanguage
- 0001_01_01_000001_create_cache_table.php
- 2026_02_23_124552_add_jsonb_indexes_to_product_delete_items_table.php
- 2026_12_24_110000_drop_unique_scope_from_product_backups_table.php
- ProductBackupsMigrationTest.php
- .fetchGoogleSheetsRows
- ProcessProductRestoreBatchJobTest
- .test_it_stops_update_flow_when_backup_request_fails
- normalize_array_payload
- CreateProductImportBatch
- OpaChirikPanelProvider.php
- Longman\TelegramBot\Entities\Update
- ManufacturerResource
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
- RuntimeException
- psr-4
- category-children-browser.blade.php
- category-children-browser-node.blade.php
- vite-env.d.ts
- Controller.php

## God Nodes (most connected - your core abstractions)
1. `Product` - 273 edges
2. `Shop` - 219 edges
3. `ProductShop` - 157 edges
4. `ProductImportBatch` - 147 edges
5. `ProductImportItem` - 147 edges
6. `ProductUpdateItem` - 137 edges
7. `ShopLanguage` - 125 edges
8. `TestCase` - 124 edges
9. `Category` - 117 edges
10. `ProductUpdateBatch` - 113 edges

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

## Communities (226 total, 121 thin omitted)

### Community 0 - "ProductPayloadBuilderService.php"
Cohesion: 0.05
Nodes (18): ProductDiscount, ProductSpecial, {closure#13}(), {closure#16}(), {closure#17}(), {closure#18}(), {closure#2}(), {closure#20}() (+10 more)

### Community 2 - "Illuminate\Database\Eloquent\Model"
Cohesion: 0.09
Nodes (5): CreateAttribute, CreateShopLanguage, EditShopLanguage, CommonTrait, UserGroupToShop

### Community 3 - "CategoryResource"
Cohesion: 0.12
Nodes (4): CategoryResource, {closure#5}(), {closure#6}(), ListCategories

### Community 4 - "ProcessCatalogProductRestoreItemJob.php"
Cohesion: 0.10
Nodes (7): {closure#1}(), ProcessProductRestoreBatchJob, ProcessProductShopBindingJob, ProcessProductTranslationJob, ProcessProductUpdateBatchJob, ProductRestoreBatchStatusService, ProcessProductShopBindingJobTest

### Community 5 - "Illuminate\Database\Eloquent\Builder"
Cohesion: 0.04
Nodes (53): {closure#1}(), {closure#14}(), {closure#15}(), {closure#17}(), {closure#18}(), {closure#20}(), {closure#21}(), {closure#23}() (+45 more)

### Community 7 - "Illuminate\Database\Eloquent\Relations\BelongsTo"
Cohesion: 0.05
Nodes (8): {closure#2}(), AttributeShop, BrandShop, CategoryShop, ManufacturerShop, ProductImage, {closure#13}(), {closure#7}()

### Community 8 - "ProductDeleteBatchesStatusEnum"
Cohesion: 0.10
Nodes (17): ProductDeleteBatchesStatusEnum, CANCELED, COMPLETED, FAILED, NEW, PARTIAL_FAILED, PROCESSING, ProductDeleteItemsStatusEnum (+9 more)

### Community 9 - "ProductForm.php"
Cohesion: 0.04
Nodes (9): {closure#2}(), {closure#2}(), {closure#3}(), {closure#7}(), {closure#2}(), {closure#1}(), {closure#14}(), {closure#15}() (+1 more)

### Community 10 - "AttributeDescription"
Cohesion: 0.09
Nodes (4): AttributeDescription, BrandDescription, ManufacturerDescription, ProductShopBindingServiceAttributeTranslationTest

### Community 15 - "Illuminate\Database\Eloquent\Relations\BelongsToMany"
Cohesion: 0.05
Nodes (11): {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}(), {closure#1}(), {closure#5}() (+3 more)

### Community 16 - "ProductImportItemsRelationManager.php"
Cohesion: 0.04
Nodes (30): {closure#10}(), {closure#11}(), {closure#12}(), {closure#14}(), {closure#21}(), {closure#22}(), {closure#24}(), {closure#31}() (+22 more)

### Community 17 - "ProductUpdateBatchesStatusEnum"
Cohesion: 0.21
Nodes (8): ProductUpdateBatchesStatusEnum, CANCELED, COMPLETED, FAILED, NEW, PARTIAL_FAILED, PROCESSING, ProcessCatalogProductRestoreBatchJobTest

### Community 18 - "ProductImportItemsRelationManager"
Cohesion: 0.06
Nodes (14): {closure#40}(), {closure#41}(), {closure#42}(), {closure#43}(), {closure#44}(), {closure#45}(), {closure#47}(), {closure#49}() (+6 more)

### Community 19 - "ProductImportActionsTest.php"
Cohesion: 0.08
Nodes (13): ProductImportItemsStatusEnum, FAILED, NEW, NORMALIZED, NOT_QUEUED, PROCESSING, SUCCESSED, CreateBrand (+5 more)

### Community 20 - "ProductUpdateItem"
Cohesion: 0.05
Nodes (35): {closure#1}(), {closure#10}(), {closure#11}(), {closure#14}(), {closure#16}(), {closure#17}(), {closure#18}(), {closure#19}() (+27 more)

### Community 21 - "EditProduct.php"
Cohesion: 0.08
Nodes (6): EditAttribute, EditBrand, EditCategory, EditManufacturer, EditProductDelete, EditPageTrait

### Community 22 - "TestCase"
Cohesion: 0.13
Nodes (5): ExampleTest, OpaChirikPanelLoginPageLoadsTest, TestCase, ProductImportItemsEditModalStayOpenTest, RelationManagerQueryContextTest

### Community 23 - "ProductDeleteItem"
Cohesion: 0.12
Nodes (16): {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#3}(), {closure#4}() (+8 more)

### Community 24 - ".schema"
Cohesion: 0.02
Nodes (107): {closure#1}(), {closure#2}(), {closure#3}(), down(), up(), {closure#1}(), {closure#2}(), down() (+99 more)

### Community 25 - "Illuminate\Database\Schema\Blueprint"
Cohesion: 0.03
Nodes (104): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}(), {closure#10}() (+96 more)

### Community 26 - "Category"
Cohesion: 0.05
Nodes (23): CategoriesTable, {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}() (+15 more)

### Community 27 - "CategoryDescription"
Cohesion: 0.06
Nodes (10): {closure#7}(), CategoryDescription, CategoryProduct, {closure#1}(), {closure#14}(), {closure#15}(), {closure#1}(), {closure#2}() (+2 more)

### Community 28 - "ProcessCatalogProductRestoreItemJob"
Cohesion: 0.08
Nodes (5): {closure#4}(), {closure#1}(), {closure#3}(), ProcessCatalogProductRestoreItemJob, ProcessCatalogProductRestoreItemJobTest

### Community 29 - "ProductsTableDeleteQueueTest.php"
Cohesion: 0.09
Nodes (3): channel(), ProductsTableDeleteQueueTest, setUser()

### Community 30 - "ProcessProductUpdateBatchJobDocumentTest.php"
Cohesion: 0.10
Nodes (6): ProductDeleteBatchesSourceTypeEnum, ADMIN_PANEL, EXCEL_FILE, GOOGLE_SHEET, LOCAL_PRODUCTS, TestIsolationGuardTest

### Community 31 - "ProductImportBatch"
Cohesion: 0.08
Nodes (17): {closure#2}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}() (+9 more)

### Community 32 - "parse_telephone"
Cohesion: 0.40
Nodes (4): {closure#1}(), {closure#2}(), clear_telephone(), parse_telephone()

### Community 33 - "ProcessProductUpdateBatchJobLocalCreateOnMissingTest.php"
Cohesion: 0.08
Nodes (21): ProductUpdateCatalogEntityResolver, {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}() (+13 more)

### Community 37 - "ProductShop"
Cohesion: 0.07
Nodes (10): {closure#43}(), {closure#65}(), {closure#72}(), {closure#13}(), {closure#20}(), {closure#52}(), ProductShop, ProductTableActionService (+2 more)

### Community 39 - "ProductExportItem"
Cohesion: 0.08
Nodes (7): {closure#1}(), ProductExportItem, {closure#1}(), {closure#2}(), ProductExportBatchStatusService, {closure#3}(), SingleProductExportToShopOneLiveTest

### Community 40 - "ShopLanguage.php"
Cohesion: 0.18
Nodes (8): {closure#1}(), {closure#10}(), {closure#2}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#8}(), {closure#9}()

### Community 41 - "ProductToAttribute"
Cohesion: 0.06
Nodes (16): ProductDescription, ProductToAttribute, {closure#1}(), {closure#11}(), {closure#12}(), {closure#15}(), {closure#19}(), {closure#2}() (+8 more)

### Community 42 - "InteractsWithShopApiTest.php"
Cohesion: 0.16
Nodes (8): {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), dateTime(), InteractsWithShopApiTest, isOpenCart(), send()

### Community 43 - "ProductUpdateQueueServiceTest.php"
Cohesion: 0.25
Nodes (7): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}()

### Community 44 - "InteractsWithShopApi"
Cohesion: 0.16
Nodes (3): {closure#1}(), InteractsWithShopApi, validate_url()

### Community 45 - "ProductUpdateItemsStatusEnum"
Cohesion: 0.22
Nodes (7): ProductUpdateItemsStatusEnum, FAILED, NEW, NORMALIZED, NOT_QUEUED, PROCESSING, SUCCESSED

### Community 47 - "ProductExportQueueService.php"
Cohesion: 0.17
Nodes (6): {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), ProductExportQueueService

### Community 50 - "Manufacturer"
Cohesion: 0.07
Nodes (16): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+8 more)

### Community 51 - "Illuminate\Support\Collection"
Cohesion: 0.13
Nodes (19): AttributeForm, {closure#20}(), {closure#59}(), {closure#62}(), {closure#64}(), {closure#66}(), {closure#20}(), {closure#22}() (+11 more)

### Community 54 - "PHPUnit\Framework\TestCase"
Cohesion: 0.09
Nodes (3): ProductFormImmutableFieldsTest, ExampleTest, ProductUpdateItemsNoInlineEditTest

### Community 56 - "Illuminate\Database\Eloquent\Collection"
Cohesion: 0.08
Nodes (5): {closure#50}(), {closure#52}(), {closure#54}(), {closure#56}(), ProductsTable

### Community 58 - "ProductDeleteResource"
Cohesion: 0.06
Nodes (12): DownloadBatchErrorLogAction, {closure#41}(), ViewProductDeleteBatch, ProductDeleteResource, {closure#6}(), {closure#7}(), ProductDeletesTable, ViewProductImportBatch (+4 more)

### Community 62 - "Filament\Tables\Table"
Cohesion: 0.07
Nodes (11): AdminNavigationGroupEnum, Catalog, ProductManagement, Shops, Users, AttributeResource, BrandResource, ProductResource (+3 more)

### Community 63 - "User"
Cohesion: 0.12
Nodes (4): {closure#1}(), User, DatabaseSeeder, ViewProductImportBatchItemsPageTest

### Community 64 - "SdkClientGuardTest.php"
Cohesion: 0.13
Nodes (4): OpenAiRateLimiterService, {closure#1}(), {closure#2}(), {closure#3}()

### Community 67 - "ProductExportItemsStatusEnum"
Cohesion: 0.14
Nodes (8): ProductExportItemsStatusEnum, EXPORTED, FAILED, NORMALIZED, PARTIAL_FAILED, PROCESSING, QUEUED, ProcessProductExportItemJobFailureTest

### Community 68 - "Product"
Cohesion: 0.05
Nodes (15): {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#4}(), {closure#42}(), {closure#44}(), {closure#45}() (+7 more)

### Community 70 - "ProcessCatalogProductRestoreBatchJobTest.php"
Cohesion: 0.10
Nodes (11): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#2}() (+3 more)

### Community 72 - "ProcessAttributeNameTranslationJob"
Cohesion: 0.10
Nodes (9): CreateCategory, CreateProduct, ProcessAttributeNameTranslationJob, ProcessCategoryNameTranslationJob, AiTranslationPromptBuilderService, {closure#4}(), {closure#5}(), {closure#1}() (+1 more)

### Community 73 - "ProductResourceOptionsService.php"
Cohesion: 0.05
Nodes (11): {closure#1}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#19}(), {closure#2}(), {closure#3}(), {closure#4}() (+3 more)

### Community 74 - "ProductRestoreQueueService.php"
Cohesion: 0.10
Nodes (9): ProductUpdateBatchesSourceTypeEnum, CSV_FILE, EDIT_PRODUCT_API, EXCEL_FILE, GOOGLE_SHEET, LOCAL_PRODUCTS, {closure#2}(), {closure#5}() (+1 more)

### Community 77 - "string_value"
Cohesion: 0.16
Nodes (6): {closure#1}(), {closure#3}(), {closure#5}(), {closure#7}(), {closure#8}(), string_value()

### Community 80 - ".parent"
Cohesion: 0.18
Nodes (3): ProcessProductImportBatchJobCategoryTreeTest, ProductExportItemBatchableCompatibilityTest, channel()

### Community 83 - "Illuminate\Http\Client\Response"
Cohesion: 0.26
Nodes (7): {closure#4}(), {closure#1}(), {closure#2}(), {closure#2}(), {closure#4}(), {closure#2}(), {closure#3}()

### Community 84 - "ProductDeleteBatch"
Cohesion: 0.08
Nodes (11): {closure#1}(), {closure#2}(), {closure#2}(), {closure#1}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#8}() (+3 more)

### Community 85 - "ProcessProductExportItemJobFailureTest.php"
Cohesion: 0.03
Nodes (66): {closure#1}(), {closure#2}(), {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#2}(), {closure#3}() (+58 more)

### Community 86 - "UserResource"
Cohesion: 0.14
Nodes (3): CreateUser, EditUser, UserResource

### Community 88 - "ProductExportRecoveryServiceTest.php"
Cohesion: 0.24
Nodes (4): {closure#1}(), {closure#2}(), {closure#3}(), ProductExportRecoveryServiceTest

### Community 89 - "ProductImportBatchesStatusEnum"
Cohesion: 0.16
Nodes (8): ProductImportBatchesStatusEnum, CANCELED, COMPLETED, FAILED, NEW, PARTIAL_FAILED, PROCESSING, ProcessProductUpdateBatchJobTouchedRowsTest

### Community 93 - "Brand"
Cohesion: 0.07
Nodes (15): BrandsTable, {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#3}(), {closure#4}(), {closure#5}() (+7 more)

### Community 94 - "ProcessProductExportItemJobShopScopePayloadTest.php"
Cohesion: 0.07
Nodes (25): {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#17}() (+17 more)

### Community 99 - "Shop"
Cohesion: 0.09
Nodes (12): {closure#16}(), {closure#47}(), {closure#49}(), {closure#51}(), {closure#53}(), {closure#55}(), {closure#12}(), {closure#24}() (+4 more)

### Community 103 - "Filament\Resources\Pages\ListRecords"
Cohesion: 0.05
Nodes (10): ListAttributes, ListBrands, ListManufacturers, ListProductDeletes, ListProductUpdateBatches, ListShopLanguages, ShopLanguageResource, ListShops (+2 more)

### Community 104 - "ProductUpdateBatch"
Cohesion: 0.08
Nodes (14): {closure#2}(), {closure#11}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}() (+6 more)

### Community 108 - "ProductBatchErrorAuditServiceTest.php"
Cohesion: 0.14
Nodes (4): {closure#1}(), {closure#2}(), {closure#3}(), ProductBatchErrorAuditServiceTest

### Community 109 - "AiTranslationHashCacheServicesTest.php"
Cohesion: 0.09
Nodes (3): {closure#1}(), AiTranslationCache, AiTranslationHashCacheServicesTest

### Community 110 - "ProductExportRecoveryService.php"
Cohesion: 0.13
Nodes (5): ProcessQueueOnceCommand, RecoverStaleProductExportsCommand, {closure#1}(), {closure#2}(), ProductExportRecoveryService

### Community 113 - "UsersTable.php"
Cohesion: 0.10
Nodes (10): ShopLanguagesTable, ShopsTable, BooleanFilterTrait, FieldOptionResolverTrait, BooleanTableTrait, CommonTextTableTrait, DateTableTrait, ImageTableTrait (+2 more)

### Community 114 - "ProcessCatalogProductRestoreBatchJob"
Cohesion: 0.12
Nodes (10): ProcessCatalogProductRestoreBatchJob, ProductRestoreQueueService, {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}() (+2 more)

### Community 116 - "RetryFailedExportsDialog"
Cohesion: 0.22
Nodes (4): RetryFailedExportsDialog, {closure#56}(), {closure#67}(), {closure#23}()

### Community 117 - "Filament\Schemas\Schema"
Cohesion: 0.06
Nodes (13): BrandForm, CategoryForm, ProductDeleteItemsRelationManager, ProductDeleteForm, ProductImportBatchForm, ProductUpdateBatchForm, ShopLanguageForm, ShopLanguagesRelationManager (+5 more)

### Community 118 - "EditProduct"
Cohesion: 0.15
Nodes (4): {closure#3}(), EditProduct, EditProductApiSaveSanitizationTest, EditProductImmutableFieldsTest

### Community 124 - "autoload-dev"
Cohesion: 0.67
Nodes (3): autoload-dev, psr-4, Tests\\

### Community 125 - "ProductExportQueueServiceTest.php"
Cohesion: 0.22
Nodes (7): {closure#2}(), {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#7}()

### Community 127 - "2026_02_19_190200_create_brands_tables.php"
Cohesion: 0.33
Nodes (5): {closure#1}(), {closure#2}(), {closure#3}(), down(), up()

### Community 129 - "helpers.php"
Cohesion: 0.07
Nodes (21): {closure#11}(), {closure#12}(), {closure#24}(), decode_html_entities(), escape_special_html(), from_json(), get_now_date(), json_decode_throw() (+13 more)

### Community 130 - "AiDbCachedTranslatorAbstract"
Cohesion: 0.05
Nodes (15): AiDbCachedTranslatorAbstract, OpenAiTranslatorService, AiTranslationService, AttributeDescriptionAiTranslatorService, AttributeNameAiTranslatorService, BrandDescriptionAiTranslatorService, BrandNameAiTranslatorService, CategoryDescriptionAiTranslatorService (+7 more)

### Community 137 - "EditProductAttributeNullLanguagePersistenceTest.php"
Cohesion: 0.25
Nodes (4): {closure#1}(), {closure#2}(), {closure#3}(), EditProductAttributeNullLanguagePersistenceTest

### Community 140 - "0001_01_01_000000_create_users_table.php"
Cohesion: 0.10
Nodes (14): {closure#1}(), {closure#2}(), {closure#3}(), down(), up(), {closure#1}(), {closure#2}(), down() (+6 more)

### Community 141 - "ProductShopBindingQueueServiceTest.php"
Cohesion: 0.25
Nodes (5): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), ProductShopBindingQueueServiceTest

### Community 143 - "NormalizesSeoSlug"
Cohesion: 0.13
Nodes (7): HasCyrillicTransliterationMaps, NormalizesSeoSlug, DefaultSeoSlugService, DeSeoSlugService, EnSeoSlugService, RuSeoSlugService, UaSeoSlugService

### Community 145 - "CategoryFormExternalCategoryIdTest.php"
Cohesion: 0.29
Nodes (4): CategoryFormExternalCategoryIdTest, {closure#1}(), {closure#2}(), {closure#3}()

### Community 146 - "compilerOptions"
Cohesion: 0.07
Nodes (29): compilerOptions, allowImportingTsExtensions, allowJs, allowSyntheticDefaultImports, baseUrl, declaration, downlevelIteration, esModuleInterop (+21 more)

### Community 148 - "Attribute"
Cohesion: 0.06
Nodes (20): AttributesTable, {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#3}(), {closure#4}(), {closure#5}() (+12 more)

### Community 149 - "package.json"
Cohesion: 0.07
Nodes (27): author, email, name, devDependencies, concurrently, laravel-vite-plugin, tailwindcss, @tailwindcss/vite (+19 more)

### Community 151 - "ProductTranslationDispatchTest.php"
Cohesion: 0.33
Nodes (4): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}()

### Community 152 - "ProductImportBatchesSourceTypeEnum"
Cohesion: 0.14
Nodes (7): ProductImportBatchesSourceTypeEnum, ADMIN_PANEL, CSV_FILE, EXCEL_FILE, GOOGLE_SHEET, CreateProductImportBatchGoogleSheetsAsyncTest, ProductFormAttributeTabsFallbackTest

### Community 153 - "ProductFormSeoTabsFallbackTest.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), ProductFormSeoTabsFallbackTest

### Community 155 - "ShopLanguage"
Cohesion: 0.04
Nodes (19): {closure#1}(), SeoUrl, ShopLanguage, {closure#1}(), {closure#16}(), {closure#4}(), {closure#5}(), {closure#6}() (+11 more)

### Community 156 - "0001_01_01_000001_create_cache_table.php"
Cohesion: 0.40
Nodes (4): {closure#1}(), {closure#2}(), down(), up()

### Community 157 - "2026_02_23_124552_add_jsonb_indexes_to_product_delete_items_table.php"
Cohesion: 0.40
Nodes (4): {closure#1}(), {closure#2}(), down(), up()

### Community 158 - "2026_12_24_110000_drop_unique_scope_from_product_backups_table.php"
Cohesion: 0.40
Nodes (4): {closure#1}(), {closure#2}(), down(), up()

### Community 160 - ".fetchGoogleSheetsRows"
Cohesion: 0.18
Nodes (3): {closure#21}(), {closure#22}(), {closure#4}()

### Community 199 - "OpaChirikPanelProvider.php"
Cohesion: 0.06
Nodes (8): LogFilamentErrors, SetDefaultLocalePrefix, OpaChirikPanelProvider, get_allowed_locales(), string_to_array(), {closure#1}(), {closure#2}(), {closure#3}()

### Community 200 - "Longman\TelegramBot\Entities\Update"
Cohesion: 0.44
Nodes (5): get_telegram_doc(), get_telegram_message(), get_telegram_photo(), is_telegram_has_doc(), is_telegram_has_photo()

### Community 204 - "ManufacturerResource"
Cohesion: 0.19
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

### Community 248 - "RuntimeException"
Cohesion: 0.10
Nodes (5): ProductImportAttributePairsException, AppServiceProvider, {closure#1}(), {closure#3}(), AppServiceProviderTest

### Community 249 - "psr-4"
Cohesion: 0.33
Nodes (6): autoload, files, psr-4, App\\, Database\\Factories\\, Database\\Seeders\\

## Knowledge Gaps
- **76 isolated node(s):** `EXCEL_FILE`, `GOOGLE_SHEET`, `ADMIN_PANEL`, `LOCAL_PRODUCTS`, `NEW` (+71 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 1156 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **121 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Product` connect `Product` to `ProductPayloadBuilderService.php`, `Illuminate\Support\Str`, `Illuminate\Database\Eloquent\Model`, `ProcessCatalogProductRestoreItemJob.php`, `Illuminate\Database\Eloquent\Builder`, `ProductShopBindingService`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `ProductForm.php`, `AttributeDescription`, `ProductUpdateDeleteActionsTest`, `ProductImportItemsRestoreFromBackupTest.php`, `ProductEditStateBuilderService`, `Illuminate\Database\Eloquent\Relations\BelongsToMany`, `ProductImportItemsRelationManager.php`, `ProductUpdateBatchesStatusEnum`, `ProductImportItemsRelationManager`, `ProductImportActionsTest.php`, `EditProduct.php`, `.schema`, `Illuminate\Database\Schema\Blueprint`, `Category`, `CategoryDescription`, `ProcessCatalogProductRestoreItemJob`, `ProductsTableDeleteQueueTest.php`, `ProcessProductUpdateBatchJobDocumentTest.php`, `ProcessProductUpdateBatchJobLocalCreateOnMissingTest.php`, `ProcessProductExportItemJob`, `ProductImportItemProductLinkingTest.php`, `ProductUpdateProductResolver`, `ProductShop`, `ProcessProductDeleteBatchJobDocumentTest`, `ProductExportItem`, `ProductToAttribute`, `ProductUpdateQueueServiceTest.php`, `ProductUpdateItemsStatusEnum`, `ProductBatchJobsErrorAuditTest`, `ProcessProductImportBatchJob.php`, `Illuminate\Database\Capsule\Manager`, `PHPUnit\Framework\TestCase`, `Illuminate\Database\Eloquent\Collection`, `ProductDeleteResource`, `ProductBackupRestoreService`, `ProductUpdateQueueService`, `Filament\Tables\Table`, `ProductEditPersistenceService`, `ProcessProductUpdateItemJobTest`, `ProductExportItemsStatusEnum`, `ProcessProductUpdateItemJob`, `ProcessCatalogProductRestoreBatchJobTest.php`, `ProcessAttributeNameTranslationJob`, `ProductRestoreQueueService.php`, `ProductForm`, `ProductUpdateLocalApplier`, `ProductShopBindingServiceAttributeTranslationTest.php`, `ProcessProductExportItemJobFailureTest.php`, `ProductImportBatchesStatusEnum`, `ProcessProductImportBatchJobExcelFullCycleDuplicatesTest`, `ProcessProductExportItemJobShopScopePayloadTest.php`, `Shop`, `ProductUpdateBatch`, `ProcessProductUpdateBatchJobDocumentTest`, `ProcessProductImportBatchSeoUrlsLanguagesTest`, `AiTranslationHashCacheServicesTest.php`, `ProcessCatalogProductRestoreBatchJob`, `ProcessProductDeleteItemJobTest`, `EditProduct`, `CatalogProductActionsTest`, `ProductTranslationDispatchTest`, `AiDbCachedTranslatorAbstract`, `ProductImportActionsTest`, `ProductBackupsRetentionTest`, `ProductUpdateProductResolver.php`, `CatalogUpdateFieldModesTest`, `ProductBackupRestoreServiceUnusedSelectionTest`, `Attribute`, `ProductTranslationDispatchTest.php`, `ProductImportBatchesSourceTypeEnum`, `{closure#9}`, `ShopLanguage`, `ProductBackupsMigrationTest.php`, `ProcessProductRestoreBatchJobTest`, `.test_it_stops_update_flow_when_backup_request_fails`, `normalize_array_payload`, `RuntimeException`?**
  _High betweenness centrality (0.139) - this node is a cross-community bridge._
- **What connects `EXCEL_FILE`, `GOOGLE_SHEET`, `ADMIN_PANEL` to the rest of the system?**
  _76 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `ProductPayloadBuilderService.php` be split into smaller, more focused modules?**
  _Cohesion score 0.05279034690799397 - nodes in this community are weakly interconnected._
- **Why does `Shop` connect `Shop` to `Illuminate\Support\Str`, `Illuminate\Database\Eloquent\Model`, `ProductImportActionsTest`, `ProcessCatalogProductRestoreItemJob.php`, `Illuminate\Database\Eloquent\Builder`, `ProductShopBindingService`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `ProductEditStateBuilderServiceTest`, `ProductForm.php`, `AttributeDescription`, `ProductUpdateDeleteActionsTest`, `Illuminate\Database\Eloquent\Relations\BelongsToMany`, `ProductImportItemsRelationManager.php`, `CatalogUpdateFieldModesTest`, `ProductImportItemsRelationManager`, `ProductImportActionsTest.php`, `Attribute`, `ProductUpdateItem`, `ProductUpdateBatchesStatusEnum`, `ProductDeleteItem`, `ProductImportBatchesSourceTypeEnum`, `Illuminate\Database\Schema\Blueprint`, `Category`, `{closure#9}`, `ProcessCatalogProductRestoreItemJob`, `ShopLanguage`, `ProcessProductUpdateBatchJobDocumentTest.php`, `ProductImportBatch`, `ProcessProductExportItemJob`, `.test_it_stops_update_flow_when_backup_request_fails`, `ProcessProductDeleteBatchJobDocumentTest`, `ProductExportItem`, `InteractsWithShopApiTest.php`, `InteractsWithShopApi`, `Manufacturer`, `ProcessProductImportBatchJob.php`, `CatalogReferenceResourcesTest`, `Filament\Tables\Table`, `ProcessProductUpdateItemJobTest`, `ProductExportItemsStatusEnum`, `Product`, `ProcessProductUpdateItemJob`, `ProcessCatalogProductRestoreBatchJobTest.php`, `ProductForm`, `string_value`, `ProductShopBindingServiceAttributeTranslationTest.php`, `ProcessProductExportItemJobFailureTest.php`, `ProductImportBatchesStatusEnum`, `AdminPagesRenderTest`, `Brand`, `ProcessProductExportItemJobShopScopePayloadTest.php`, `CatalogEntityShopScopedDuplicationTest.php`, `ProductUpdateBatch`, `ProcessProductUpdateBatchJobDocumentTest`, `ProcessProductDeleteItemJobTest`, `Filament\Schemas\Schema`, `CatalogProductActionsTest`?**
  _High betweenness centrality (0.101) - this node is a cross-community bridge._
- **Should `Illuminate\Support\Str` be split into smaller, more focused modules?**
  _Cohesion score 0.10153846153846154 - nodes in this community are weakly interconnected._
- **Why does `TestCase` connect `TestCase` to `ProductImportActionsTest`, `ProductEditStateBuilderServiceTest`, `EditProductAttributeNullLanguagePersistenceTest.php`, `ProductDeleteBatchesStatusEnum`, `ProductUpdateDeleteActionsTest`, `ProductShopBindingQueueServiceTest.php`, `CatalogUpdateFieldModesTest`, `CategoryFormExternalCategoryIdTest.php`, `ProductUpdateBatchesStatusEnum`, `ProductImportActionsTest.php`, `Attribute`, `HelpersTest`, `ProductTranslationDispatchTest.php`, `.schema`, `Illuminate\Database\Schema\Blueprint`, `ProductImportBatchesSourceTypeEnum`, `ProductFormSeoTabsFallbackTest.php`, `ProcessCatalogProductRestoreItemJob`, `ProcessProductUpdateBatchJobDocumentTest.php`, `ProductBackupsMigrationTest.php`, `ProductImportBatch`, `ProcessProductRestoreBatchJobTest`, `ProcessProductUpdateBatchJobLocalCreateOnMissingTest.php`, `.test_it_stops_update_flow_when_backup_request_fails`, `ProcessProductDeleteBatchJobDocumentTest`, `ProductExportItem`, `InteractsWithShopApiTest.php`, `ProductUpdateQueueServiceTest.php`, `ProductBatchJobsErrorAuditTest`, `CatalogReferenceResourcesTest`, `User`, `SdkClientGuardTest.php`, `ProcessProductUpdateItemJobTest`, `ProductExportItemsStatusEnum`, `ProcessCatalogProductRestoreBatchJobTest.php`, `ModelReadMethodsTest`, `ProductDeleteBatch`, `ProcessProductExportItemJobFailureTest.php`, `ProductExportRecoveryServiceTest.php`, `ProductImportBatchesStatusEnum`, `ProcessProductShopBindingJobLoggingTest.php`, `AdminPagesRenderTest`, `ProcessProductImportBatchJobExcelFullCycleDuplicatesTest`, `ProcessProductImportBatchJobGoogleSheetsAsyncExportTest`, `ProcessProductExportItemJobShopScopePayloadTest.php`, `ProductRestoreBatchStatusServiceTest`, `Shop`, `ProductExportQueueServiceTest`, `ProductUpdateBatch`, `ProcessProductUpdateBatchJobDocumentTest`, `ProcessProductImportBatchSeoUrlsLanguagesTest`, `ProductBatchErrorAuditServiceTest.php`, `ProcessCatalogProductRestoreBatchJob`, `ProcessProductDeleteItemJobTest`, `CatalogProductActionsTest`, `RuntimeException`, `ProductTranslationDispatchTest`, `SdkClientGuardTest`, `BatchErrorLogDownloadTest`, `ProductExportQueueServiceTest.php`?**
  _High betweenness centrality (0.051) - this node is a cross-community bridge._
- **Should `Illuminate\Database\Eloquent\Model` be split into smaller, more focused modules?**
  _Cohesion score 0.0873015873015873 - nodes in this community are weakly interconnected._