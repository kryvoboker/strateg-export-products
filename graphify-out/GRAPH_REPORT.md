# Graph Report - guard-export-retry  (2026-12-25)

## Corpus Check
- 406 files · ~156,988 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 35 file(s) not represented in the graph (top: (none) 19, .xml 9, .neon 5)

## Summary
- 4416 nodes · 11538 edges · 217 communities (107 shown, 110 thin omitted)
- Extraction: 96% EXTRACTED · 4% INFERRED · 0% AMBIGUOUS · INFERRED: 475 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `54f64da3`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- ProductImportItem
- Illuminate\Support\Str
- ShopLanguageResource
- CategoryResource
- Illuminate\Support\Facades\Log
- Illuminate\Database\Eloquent\Builder
- ProductShopBindingService
- Illuminate\Database\Eloquent\Relations\BelongsTo
- ProductDeleteBatchesStatusEnum
- Filament\Schemas\Schema
- SeoUrl
- ProductBackups
- ProductUpdateDeleteActionsTest
- ProductImportItemsRestoreFromBackupTest.php
- ProductEditStateBuilderService
- Category.php
- ProductImportItemsRelationManager.php
- ProductUpdateBatchesStatusEnum
- ProductImportItemsRelationManager
- ProductImportActionsTest.php
- ProductUpdateItem
- Illuminate\Database\Eloquent\Model
- TestCase
- ProductDeleteItem
- .schema
- Illuminate\Database\Schema\Blueprint
- CategoriesTable.php
- AttributesTable.php
- Shop
- ProductsTableDeleteQueueTest.php
- ProcessProductUpdateBatchJobDocumentTest.php
- ProductImportBatch
- parse_telephone
- OpenAiTranslatorService
- Attribute
- ProductImportItemProductLinkingTest.php
- integer_value
- ProductShop
- ProcessProductDeleteBatchJobDocumentTest
- ProductExportItem
- ProductEditPersistenceService.php
- ProductToAttribute
- InteractsWithShopApiTest.php
- ProductUpdateQueueServiceTest.php
- InteractsWithShopApi
- ProductUpdateItemsStatusEnum
- ProductExportQueueService.php
- ProductBatchJobsErrorAuditTest
- ProcessProductImportBatchJob
- Brand
- Illuminate\Support\Collection
- ProcessProductImportBatchJob.php
- PHPUnit\Framework\TestCase
- ProductSearchTablesTest.php
- ProcessProductDeleteBatchJob
- ProductsTable
- CatalogReferenceResourcesTest
- ProductDeleteResource
- ProductBackupRestoreService
- ProductUpdateQueueService
- ProductShopBindingServiceExternalMappingsTest.php
- Filament\Tables\Table
- User
- SdkClientGuardTest.php
- ProductEditPersistenceService
- ProcessProductUpdateItemJob
- ProcessProductExportItemJob
- Product
- ProcessProductRestoreBatchJobTest.php
- AttributeResource
- ProductShopBindingQueueService.php
- ProcessAttributeNameTranslationJob
- ProductResourceOptionsService.php
- ManufacturersTable.php
- ProductImportPayloadTranslationService
- ProductForm
- string_value
- Category
- ProductUpdateSheet
- ProductsTableLocalUpdateQueueTest
- ProductUpdateLocalApplier
- Illuminate\Http\Client\Response
- ProductDeleteBatch
- ProcessProductExportItemJobFailureTest.php
- UserResource
- Throwable
- ProductExportRecoveryServiceTest.php
- ProcessProductShopBindingJob
- AdminPagesRenderTest
- ProcessProductImportBatchJobExcelFullCycleDuplicatesTest
- BrandsTable.php
- ProcessProductExportItemJobShopScopePayloadTest
- AiTranslationService.php
- AiDbCachedTranslatorAbstract
- ProcessProductUpdateBatchJob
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
- ProductExportRecoveryService.php
- UserFactory.php
- ProductUpdateBatchResource
- UsersTable.php
- ProcessCatalogProductRestoreBatchJob
- ProcessProductDeleteItemJobTest
- RetryFailedExportsDialog
- CommonTextFormTrait
- EditProduct
- CatalogProductActionsTest
- OpaChirikPanelProvider.php
- CreateProduct
- SdkClientGuardTest
- ShopResource
- autoload-dev
- ProductBackups.php
- ApiUpdateModeSchema
- 2026_02_19_190200_create_brands_tables.php
- ProductDeleteItemsStatusEnum
- helpers.php
- AiTranslationService
- ProductImportActionsTest
- ProductUpdateDocumentReader
- ProductSeoKeywordService
- Illuminate\Database\Eloquent\Collection
- SingleProductExportToShopOneLiveTest.php
- BrandNameAiTranslatorService
- CategoryDescriptionAiTranslatorService
- .parent
- 2026_02_19_190100_create_manufacturers_tables.php
- ManufacturerDescriptionAiTranslatorService
- ProductUpdateProductResolver.php
- NormalizesSeoSlug
- CatalogUpdateFieldModesTest
- ProductAttributeTextAiTranslatorService
- compilerOptions
- ProductDescriptionAiTranslatorService
- EditProductPageTest
- package.json
- CreateProductImportBatchGoogleSheetsAsyncTest
- ShopLanguage
- .normalizeHeaderKey
- .getAttributeOptionsByScope
- CreateProductImportBatch
- .getManufacturerOptionsByScope
- Closure
- Longman\TelegramBot\Entities\Update
- Filament\Resources\Pages\CreateRecord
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
1. `Product` - 272 edges
2. `Shop` - 218 edges
3. `ProductShop` - 157 edges
4. `ProductImportBatch` - 147 edges
5. `ProductImportItem` - 147 edges
6. `ShopLanguage` - 125 edges
7. `ProductUpdateItem` - 124 edges
8. `TestCase` - 124 edges
9. `Category` - 117 edges
10. `ProductUpdateBatch` - 109 edges

## Surprising Connections (you probably didn't know these)
- `{closure#1}()` --calls--> `integer_value()`  [INFERRED]
  app-code/app/app/Models/Categories/CategoryProduct.php → app-code/app/app/Supports/helpers.php
- `{closure#5}()` --calls--> `integer_value()`  [INFERRED]
  app-code/app/app/Models/Products/ProductBackups.php → app-code/app/app/Supports/helpers.php
- `{closure#1}()` --calls--> `integer_value()`  [INFERRED]
  app-code/app/app/Models/Products/ProductShop.php → app-code/app/app/Supports/helpers.php
- `{closure#1}()` --calls--> `string_value()`  [INFERRED]
  app-code/app/app/Models/Shops/Shop.php → app-code/app/app/Supports/helpers.php
- `{closure#5}()` --calls--> `string_value()`  [INFERRED]
  app-code/app/app/Models/Shops/Shop.php → app-code/app/app/Supports/helpers.php

## Import Cycles
- None detected.

## Communities (217 total, 110 thin omitted)

### Community 0 - "ProductImportItem"
Cohesion: 0.07
Nodes (21): {closure#10}(), {closure#11}(), {closure#12}(), {closure#14}(), {closure#22}(), {closure#31}(), {closure#33}(), {closure#34}() (+13 more)

### Community 1 - "Illuminate\Support\Str"
Cohesion: 0.09
Nodes (3): {closure#1}(), SeoUrlRelationTrait, AiPromptHasherService

### Community 2 - "ShopLanguageResource"
Cohesion: 0.13
Nodes (5): CreateShopLanguage, EditShopLanguage, ListShopLanguages, CommonTrait, ShopLanguageResource

### Community 3 - "CategoryResource"
Cohesion: 0.08
Nodes (6): CategoryResource, CreateCategory, {closure#5}(), {closure#6}(), ListCategories, CategoryForm

### Community 4 - "Illuminate\Support\Facades\Log"
Cohesion: 0.14
Nodes (4): ProcessCategoryNameTranslationJob, ProcessProductRestoreBatchJob, ProcessProductTranslationJob, ProductPayloadBuilderService

### Community 5 - "Illuminate\Database\Eloquent\Builder"
Cohesion: 0.06
Nodes (42): {closure#1}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#17}(), {closure#18}(), {closure#20}(), {closure#21}() (+34 more)

### Community 6 - "ProductShopBindingService"
Cohesion: 0.08
Nodes (3): {closure#11}(), {closure#4}(), ProductShopBindingService

### Community 7 - "Illuminate\Database\Eloquent\Relations\BelongsTo"
Cohesion: 0.03
Nodes (25): {closure#2}(), AttributeShop, BrandShop, {closure#1}(), CategoryShop, ManufacturerShop, ProductDiscount, ProductSpecial (+17 more)

### Community 8 - "ProductDeleteBatchesStatusEnum"
Cohesion: 0.25
Nodes (7): ProductDeleteBatchesStatusEnum, CANCELED, COMPLETED, FAILED, NEW, PARTIAL_FAILED, PROCESSING

### Community 9 - "Filament\Schemas\Schema"
Cohesion: 0.04
Nodes (12): {closure#2}(), {closure#2}(), {closure#3}(), {closure#7}(), {closure#2}(), {closure#1}(), {closure#14}(), {closure#15}() (+4 more)

### Community 10 - "SeoUrl"
Cohesion: 0.11
Nodes (7): SeoUrl, {closure#4}(), {closure#5}(), {closure#6}(), {closure#20}(), {closure#21}(), {closure#22}()

### Community 11 - "ProductBackups"
Cohesion: 0.07
Nodes (6): ProductBackups, ProcessProductRestoreBatchJobTest, ProcessProductUpdateItemJobBackupFlowTest, ProductImportItemsRestoreFromBackupTest, channel(), ProductBackupsRetentionTest

### Community 15 - "Category.php"
Cohesion: 0.09
Nodes (12): {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}() (+4 more)

### Community 16 - "ProductImportItemsRelationManager.php"
Cohesion: 0.04
Nodes (22): {closure#1}(), {closure#23}(), {closure#24}(), {closure#37}(), {closure#38}(), {closure#60}(), {closure#61}(), {closure#63}() (+14 more)

### Community 17 - "ProductUpdateBatchesStatusEnum"
Cohesion: 0.22
Nodes (8): ProductUpdateBatchesStatusEnum, CANCELED, COMPLETED, FAILED, NEW, PARTIAL_FAILED, PROCESSING, ProcessCatalogProductRestoreBatchJobTest

### Community 18 - "ProductImportItemsRelationManager"
Cohesion: 0.08
Nodes (11): {closure#41}(), {closure#42}(), {closure#43}(), {closure#44}(), {closure#45}(), {closure#47}(), {closure#49}(), {closure#81}() (+3 more)

### Community 19 - "ProductImportActionsTest.php"
Cohesion: 0.04
Nodes (38): ProductImportBatchesSourceTypeEnum, ADMIN_PANEL, CSV_FILE, EXCEL_FILE, GOOGLE_SHEET, ProductImportBatchesStatusEnum, CANCELED, COMPLETED (+30 more)

### Community 20 - "ProductUpdateItem"
Cohesion: 0.05
Nodes (37): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#14}(), {closure#16}(), {closure#17}(), {closure#18}() (+29 more)

### Community 21 - "Illuminate\Database\Eloquent\Model"
Cohesion: 0.06
Nodes (6): EditBrand, EditCategory, EditManufacturer, EditProductDelete, EditPageTrait, UserGroupToShop

### Community 22 - "TestCase"
Cohesion: 0.05
Nodes (20): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), ExampleTest, OpaChirikPanelLoginPageLoadsTest, {closure#1}(), {closure#2}() (+12 more)

### Community 23 - "ProductDeleteItem"
Cohesion: 0.11
Nodes (16): {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#3}(), {closure#4}() (+8 more)

### Community 24 - ".schema"
Cohesion: 0.02
Nodes (127): {closure#1}(), {closure#2}(), {closure#3}(), down(), up(), {closure#1}(), {closure#2}(), down() (+119 more)

### Community 25 - "Illuminate\Database\Schema\Blueprint"
Cohesion: 0.02
Nodes (142): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}(), {closure#1}() (+134 more)

### Community 26 - "CategoriesTable.php"
Cohesion: 0.08
Nodes (16): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}() (+8 more)

### Community 27 - "AttributesTable.php"
Cohesion: 0.12
Nodes (10): {closure#1}(), {closure#10}(), {closure#11}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}() (+2 more)

### Community 28 - "Shop"
Cohesion: 0.10
Nodes (4): ProcessCatalogProductRestoreItemJob, Shop, ProcessCatalogProductRestoreItemJobTest, ProductShopReadModelTest

### Community 29 - "ProductsTableDeleteQueueTest.php"
Cohesion: 0.09
Nodes (3): channel(), ProductsTableDeleteQueueTest, setUser()

### Community 30 - "ProcessProductUpdateBatchJobDocumentTest.php"
Cohesion: 0.07
Nodes (10): ProductDeleteBatchesSourceTypeEnum, ADMIN_PANEL, EXCEL_FILE, GOOGLE_SHEET, LOCAL_PRODUCTS, {closure#1}(), {closure#2}(), HelpersTest (+2 more)

### Community 31 - "ProductImportBatch"
Cohesion: 0.08
Nodes (17): {closure#2}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}() (+9 more)

### Community 32 - "parse_telephone"
Cohesion: 0.40
Nodes (4): {closure#1}(), {closure#2}(), clear_telephone(), parse_telephone()

### Community 33 - "OpenAiTranslatorService"
Cohesion: 0.15
Nodes (4): OpenAiTranslatorService, OpenAiRateLimiterService, AttributeNameAiTranslatorService, ProductNameAiTranslatorService

### Community 34 - "Attribute"
Cohesion: 0.14
Nodes (6): Attribute, {closure#1}(), {closure#2}(), {closure#4}(), {closure#5}(), ProductUpdateScopeService

### Community 36 - "integer_value"
Cohesion: 0.09
Nodes (5): {closure#1}(), {closure#1}(), ProductUpdateProductResolver, integer_value(), {closure#3}()

### Community 37 - "ProductShop"
Cohesion: 0.07
Nodes (11): {closure#43}(), {closure#65}(), {closure#72}(), {closure#13}(), {closure#20}(), {closure#36}(), {closure#52}(), ProductShop (+3 more)

### Community 39 - "ProductExportItem"
Cohesion: 0.07
Nodes (5): {closure#1}(), ProductExportItem, {closure#1}(), {closure#2}(), ProductExportBatchStatusService

### Community 40 - "ProductEditPersistenceService.php"
Cohesion: 0.09
Nodes (11): {closure#1}(), {closure#10}(), {closure#2}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#8}(), {closure#9}() (+3 more)

### Community 41 - "ProductToAttribute"
Cohesion: 0.05
Nodes (17): ProductImage, ProductToAttribute, {closure#1}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#15}(), {closure#16}() (+9 more)

### Community 42 - "InteractsWithShopApiTest.php"
Cohesion: 0.16
Nodes (8): {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), dateTime(), InteractsWithShopApiTest, isOpenCart(), send()

### Community 43 - "ProductUpdateQueueServiceTest.php"
Cohesion: 0.12
Nodes (8): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}(), ProductUpdateQueueServiceTest

### Community 44 - "InteractsWithShopApi"
Cohesion: 0.16
Nodes (3): {closure#1}(), InteractsWithShopApi, validate_url()

### Community 45 - "ProductUpdateItemsStatusEnum"
Cohesion: 0.12
Nodes (8): ProductUpdateItemsStatusEnum, FAILED, NEW, NORMALIZED, NOT_QUEUED, PROCESSING, SUCCESSED, ProductRestoreBatchStatusService

### Community 47 - "ProductExportQueueService.php"
Cohesion: 0.17
Nodes (6): {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), ProductExportQueueService

### Community 49 - "ProcessProductImportBatchJob"
Cohesion: 0.08
Nodes (3): {closure#9}(), ProcessProductImportBatchJob, {closure#1}()

### Community 50 - "Brand"
Cohesion: 0.05
Nodes (8): Brand, BrandDescription, Manufacturer, ManufacturerDescription, ProductToManufacturerBrand, ProductUpdateCatalogEntityResolver, CatalogEntityShopScopedDuplicationTest, ProductShopBindingServiceExternalMappingsTest

### Community 51 - "Illuminate\Support\Collection"
Cohesion: 0.14
Nodes (21): AttributeForm, {closure#12}(), {closure#12}(), {closure#20}(), {closure#12}(), {closure#59}(), {closure#62}(), {closure#64}() (+13 more)

### Community 52 - "ProcessProductImportBatchJob.php"
Cohesion: 0.09
Nodes (3): ProductImportAttributePairsException, {closure#6}(), {closure#8}()

### Community 53 - "PHPUnit\Framework\TestCase"
Cohesion: 0.06
Nodes (6): ProductFormImmutableFieldsTest, ExampleTest, ProductUpdateItemsNoInlineEditTest, channel(), ProcessProductImportBatchJobAutoBindShopIdTest, ProductExportItemBatchableCompatibilityTest

### Community 58 - "ProductDeleteResource"
Cohesion: 0.06
Nodes (11): DownloadBatchErrorLogAction, {closure#41}(), ViewProductDeleteBatch, ProductDeleteResource, {closure#6}(), {closure#7}(), ProductDeletesTable, ViewProductImportBatch (+3 more)

### Community 59 - "ProductBackupRestoreService"
Cohesion: 0.13
Nodes (3): ProductBackupRestoreService, channel(), ProductBackupRestoreServiceUnusedSelectionTest

### Community 62 - "Filament\Tables\Table"
Cohesion: 0.08
Nodes (11): AdminNavigationGroupEnum, Catalog, ProductManagement, Shops, Users, BrandResource, BrandsTable, ProductResource (+3 more)

### Community 63 - "User"
Cohesion: 0.10
Nodes (6): {closure#1}(), User, DatabaseSeeder, BatchErrorLogDownloadTest, {closure#1}(), ViewProductImportBatchItemsPageTest

### Community 64 - "SdkClientGuardTest.php"
Cohesion: 0.19
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 67 - "ProcessProductExportItemJob"
Cohesion: 0.12
Nodes (9): ProductExportItemsStatusEnum, EXPORTED, FAILED, NORMALIZED, PARTIAL_FAILED, PROCESSING, QUEUED, ProcessProductExportItemJob (+1 more)

### Community 68 - "Product"
Cohesion: 0.05
Nodes (14): {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#4}(), {closure#42}(), {closure#44}(), {closure#45}() (+6 more)

### Community 69 - "ProcessProductRestoreBatchJobTest.php"
Cohesion: 0.11
Nodes (13): channel(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#2}(), {closure#3}(), {closure#4}() (+5 more)

### Community 70 - "AttributeResource"
Cohesion: 0.12
Nodes (3): AttributeResource, EditAttribute, AttributesTable

### Community 73 - "ProductResourceOptionsService.php"
Cohesion: 0.05
Nodes (9): {closure#1}(), {closure#11}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#7}(), {closure#9}() (+1 more)

### Community 74 - "ManufacturersTable.php"
Cohesion: 0.14
Nodes (10): {closure#1}(), {closure#10}(), {closure#11}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}() (+2 more)

### Community 75 - "ProductImportPayloadTranslationService"
Cohesion: 0.12
Nodes (3): AiTranslationPromptBuilderService, ProductImportPayloadTranslationService, FakeAiTranslationService

### Community 77 - "string_value"
Cohesion: 0.13
Nodes (7): {closure#21}(), {closure#1}(), {closure#3}(), {closure#5}(), {closure#7}(), {closure#8}(), string_value()

### Community 78 - "Category"
Cohesion: 0.04
Nodes (8): CategoriesTable, Category, CategoryDescription, {closure#14}(), {closure#15}(), {closure#2}(), {closure#4}(), ModelReadMethodsTest

### Community 83 - "Illuminate\Http\Client\Response"
Cohesion: 0.19
Nodes (8): {closure#1}(), {closure#1}(), {closure#2}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#2}(), {closure#3}()

### Community 84 - "ProductDeleteBatch"
Cohesion: 0.13
Nodes (4): CreateProductDelete, {closure#2}(), {closure#1}(), ProductDeleteBatch

### Community 85 - "ProcessProductExportItemJobFailureTest.php"
Cohesion: 0.03
Nodes (66): {closure#1}(), {closure#2}(), {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#2}(), {closure#3}() (+58 more)

### Community 86 - "UserResource"
Cohesion: 0.14
Nodes (3): CreateUser, EditUser, UserResource

### Community 88 - "ProductExportRecoveryServiceTest.php"
Cohesion: 0.24
Nodes (4): {closure#1}(), {closure#2}(), {closure#3}(), ProductExportRecoveryServiceTest

### Community 90 - "ProcessProductShopBindingJob"
Cohesion: 0.12
Nodes (4): ProcessProductShopBindingJob, channel(), ProcessProductShopBindingJobLoggingTest, ProcessProductShopBindingJobTest

### Community 93 - "BrandsTable.php"
Cohesion: 0.08
Nodes (16): {closure#1}(), {closure#10}(), {closure#11}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}() (+8 more)

### Community 95 - "AiTranslationService.php"
Cohesion: 0.15
Nodes (3): BrandDescriptionAiTranslatorService, CategoryNameAiTranslatorService, ManufacturerNameAiTranslatorService

### Community 99 - "ProcessProductDeleteItemJob"
Cohesion: 0.11
Nodes (7): ProcessProductDeleteItemJob, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), ProductDeleteQueueServiceTest

### Community 103 - "Filament\Resources\Pages\ListRecords"
Cohesion: 0.06
Nodes (8): ListAttributes, ListBrands, ListProductDeletes, ListProductImportBatches, ListProductUpdateBatches, ListShops, ListUsers, UpdateInstructionsImmutableFieldsTest

### Community 104 - "ProductUpdateBatch"
Cohesion: 0.08
Nodes (19): ProductUpdateBatchesSourceTypeEnum, CSV_FILE, EDIT_PRODUCT_API, EXCEL_FILE, GOOGLE_SHEET, LOCAL_PRODUCTS, {closure#1}(), {closure#2}() (+11 more)

### Community 105 - "ProcessProductUpdateBatchJobDocumentTest"
Cohesion: 0.10
Nodes (3): normalize_array_payload(), ProcessProductUpdateBatchJobDocumentTest, ProcessProductUpdateBatchJobTouchedRowsTest

### Community 108 - "ProductBatchErrorAuditServiceTest.php"
Cohesion: 0.14
Nodes (4): {closure#1}(), {closure#2}(), {closure#3}(), ProductBatchErrorAuditServiceTest

### Community 110 - "ProductExportRecoveryService.php"
Cohesion: 0.13
Nodes (5): ProcessQueueOnceCommand, RecoverStaleProductExportsCommand, {closure#1}(), {closure#2}(), ProductExportRecoveryService

### Community 112 - "ProductUpdateBatchResource"
Cohesion: 0.17
Nodes (4): ProductUpdateBatchResource, {closure#7}(), {closure#8}(), ProductUpdateBatchesTable

### Community 113 - "UsersTable.php"
Cohesion: 0.11
Nodes (7): BooleanFilterTrait, FieldOptionResolverTrait, BooleanTableTrait, CommonTextTableTrait, DateTableTrait, ImageTableTrait, {closure#2}()

### Community 114 - "ProcessCatalogProductRestoreBatchJob"
Cohesion: 0.08
Nodes (12): ProcessCatalogProductRestoreBatchJob, {closure#2}(), {closure#5}(), ProductRestoreQueueService, {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}() (+4 more)

### Community 116 - "RetryFailedExportsDialog"
Cohesion: 0.22
Nodes (4): RetryFailedExportsDialog, {closure#56}(), {closure#67}(), {closure#23}()

### Community 117 - "CommonTextFormTrait"
Cohesion: 0.08
Nodes (9): ProductDeleteItemsRelationManager, ShopLanguageForm, ShopLanguagesTable, ShopLanguagesRelationManager, ShopForm, CommonTextFormTrait, ImageFormTrait, ToggleCheckboxFormTrait (+1 more)

### Community 118 - "EditProduct"
Cohesion: 0.15
Nodes (4): {closure#3}(), EditProduct, EditProductApiSaveSanitizationTest, EditProductImmutableFieldsTest

### Community 124 - "autoload-dev"
Cohesion: 0.67
Nodes (3): autoload-dev, psr-4, Tests\\

### Community 125 - "ProductBackups.php"
Cohesion: 0.29
Nodes (5): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}()

### Community 127 - "2026_02_19_190200_create_brands_tables.php"
Cohesion: 0.33
Nodes (5): {closure#1}(), {closure#2}(), {closure#3}(), down(), up()

### Community 128 - "ProductDeleteItemsStatusEnum"
Cohesion: 0.33
Nodes (5): ProductDeleteItemsStatusEnum, DELETED, FAILED, NEW, PROCESSING

### Community 129 - "helpers.php"
Cohesion: 0.08
Nodes (21): {closure#11}(), {closure#12}(), {closure#24}(), decode_html_entities(), escape_special_html(), from_json(), get_now_date(), json_decode_throw() (+13 more)

### Community 130 - "AiTranslationService"
Cohesion: 0.11
Nodes (3): AiTranslationService, AttributeDescriptionAiTranslatorService, AiTranslationServiceRoutingTest

### Community 135 - "Illuminate\Database\Eloquent\Collection"
Cohesion: 0.15
Nodes (4): {closure#50}(), {closure#52}(), {closure#54}(), {closure#56}()

### Community 139 - ".parent"
Cohesion: 0.12
Nodes (3): CategoryAttributeDeletionCascadeTest, CategoryFormExternalCategoryIdTest, ProductFormSeoTabsFallbackTest

### Community 140 - "2026_02_19_190100_create_manufacturers_tables.php"
Cohesion: 0.16
Nodes (7): {closure#1}(), {closure#2}(), {closure#3}(), down(), up(), {closure#1}(), ProductBackupsMigrationTest

### Community 143 - "NormalizesSeoSlug"
Cohesion: 0.13
Nodes (7): HasCyrillicTransliterationMaps, NormalizesSeoSlug, DefaultSeoSlugService, DeSeoSlugService, EnSeoSlugService, RuSeoSlugService, UaSeoSlugService

### Community 146 - "compilerOptions"
Cohesion: 0.07
Nodes (29): compilerOptions, allowImportingTsExtensions, allowJs, allowSyntheticDefaultImports, baseUrl, declaration, downlevelIteration, esModuleInterop (+21 more)

### Community 149 - "package.json"
Cohesion: 0.07
Nodes (27): author, email, name, devDependencies, concurrently, laravel-vite-plugin, tailwindcss, @tailwindcss/vite (+19 more)

### Community 155 - "ShopLanguage"
Cohesion: 0.06
Nodes (18): AttributeDescription, CategoryProduct, ProductDescription, ShopLanguage, {closure#13}(), {closure#14}(), {closure#15}(), {closure#19}() (+10 more)

### Community 160 - ".normalizeHeaderKey"
Cohesion: 0.33
Nodes (3): {closure#21}(), {closure#22}(), {closure#4}()

### Community 199 - "Closure"
Cohesion: 0.13
Nodes (7): LogFilamentErrors, SetDefaultLocalePrefix, get_allowed_locales(), string_to_array(), {closure#1}(), {closure#2}(), {closure#3}()

### Community 200 - "Longman\TelegramBot\Entities\Update"
Cohesion: 0.33
Nodes (5): get_telegram_doc(), get_telegram_message(), get_telegram_photo(), is_telegram_has_doc(), is_telegram_has_photo()

### Community 204 - "Filament\Resources\Pages\CreateRecord"
Cohesion: 0.09
Nodes (7): CreateBrand, BrandForm, ManufacturerResource, CreateManufacturer, ListManufacturers, ManufacturerForm, ManufacturersTable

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
Cohesion: 0.14
Nodes (6): AppServiceProvider, {closure#1}(), {closure#2}(), {closure#3}(), AppServiceProviderTest, {closure#7}()

### Community 249 - "psr-4"
Cohesion: 0.33
Nodes (6): autoload, files, psr-4, App\\, Database\\Factories\\, Database\\Seeders\\

## Knowledge Gaps
- **76 isolated node(s):** `EXCEL_FILE`, `GOOGLE_SHEET`, `ADMIN_PANEL`, `LOCAL_PRODUCTS`, `NEW` (+71 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 1154 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **110 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Product` connect `Product` to `ProductImportItem`, `Illuminate\Support\Str`, `Illuminate\Support\Facades\Log`, `Illuminate\Database\Eloquent\Builder`, `ProductShopBindingService`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `Filament\Schemas\Schema`, `SeoUrl`, `ProductBackups`, `ProductUpdateDeleteActionsTest`, `ProductImportItemsRestoreFromBackupTest.php`, `ProductEditStateBuilderService`, `Category.php`, `ProductImportItemsRelationManager.php`, `ProductUpdateBatchesStatusEnum`, `ProductImportItemsRelationManager`, `ProductImportActionsTest.php`, `Illuminate\Database\Eloquent\Model`, `TestCase`, `.schema`, `Illuminate\Database\Schema\Blueprint`, `Shop`, `ProductsTableDeleteQueueTest.php`, `ProcessProductUpdateBatchJobDocumentTest.php`, `OpenAiTranslatorService`, `ProductImportItemProductLinkingTest.php`, `integer_value`, `ProductShop`, `ProcessProductDeleteBatchJobDocumentTest`, `ProductExportItem`, `ProductEditPersistenceService.php`, `ProductToAttribute`, `ProductUpdateQueueServiceTest.php`, `ProductUpdateItemsStatusEnum`, `ProductBatchJobsErrorAuditTest`, `ProcessProductImportBatchJob`, `Brand`, `ProcessProductImportBatchJob.php`, `PHPUnit\Framework\TestCase`, `ProductSearchTablesTest.php`, `ProductsTable`, `ProductDeleteResource`, `ProductBackupRestoreService`, `ProductUpdateQueueService`, `Filament\Tables\Table`, `ProductEditPersistenceService`, `ProcessProductUpdateItemJob`, `ProcessProductExportItemJob`, `ProcessProductRestoreBatchJobTest.php`, `ProcessAttributeNameTranslationJob`, `ProductForm`, `string_value`, `Category`, `ProductUpdateSheet`, `ProductsTableLocalUpdateQueueTest`, `ProductUpdateLocalApplier`, `ProductShopBindingServiceAttributeTranslationTest.php`, `ProcessProductExportItemJobFailureTest.php`, `Throwable`, `Illuminate\Database\Eloquent\Relations\BelongsToMany`, `ProcessProductShopBindingJob`, `ProcessProductImportBatchJobExcelFullCycleDuplicatesTest`, `ProcessProductExportItemJobShopScopePayloadTest`, `ProcessProductDeleteItemJob`, `ProductUpdateBatch`, `ProcessProductUpdateBatchJobDocumentTest`, `ProcessProductImportBatchSeoUrlsLanguagesTest`, `AiTranslationHashCacheServicesTest.php`, `ProcessCatalogProductRestoreBatchJob`, `ProcessProductDeleteItemJobTest`, `EditProduct`, `CatalogProductActionsTest`, `CreateProduct`, `ProductImportActionsTest`, `SingleProductExportToShopOneLiveTest.php`, `2026_02_19_190100_create_manufacturers_tables.php`, `ProductUpdateProductResolver.php`, `CatalogUpdateFieldModesTest`, `ProductAttributeTextAiTranslatorService`, `ProductDescriptionAiTranslatorService`, `EditProductPageTest`, `ShopLanguage`?**
  _High betweenness centrality (0.109) - this node is a cross-community bridge._
- **What connects `EXCEL_FILE`, `GOOGLE_SHEET`, `ADMIN_PANEL` to the rest of the system?**
  _76 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `ProductImportItem` be split into smaller, more focused modules?**
  _Cohesion score 0.06866002214839424 - nodes in this community are weakly interconnected._
- **Why does `Shop` connect `Shop` to `Illuminate\Support\Str`, `ProductImportActionsTest`, `Illuminate\Support\Facades\Log`, `Illuminate\Database\Eloquent\Builder`, `ProductShopBindingService`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `SingleProductExportToShopOneLiveTest.php`, `Filament\Schemas\Schema`, `ProductBackups`, `ProductUpdateDeleteActionsTest`, `Category.php`, `ProductImportItemsRelationManager.php`, `CatalogUpdateFieldModesTest`, `ProductImportItemsRelationManager`, `ProductImportActionsTest.php`, `ProductUpdateItem`, `Illuminate\Database\Eloquent\Model`, `EditProductPageTest`, `ProductDeleteItem`, `ProductUpdateBatchesStatusEnum`, `Illuminate\Database\Schema\Blueprint`, `CategoriesTable.php`, `AttributesTable.php`, `ShopLanguage`, `TestCase`, `ProcessProductUpdateBatchJobDocumentTest.php`, `ProductImportBatch`, `ProductShop`, `ProcessProductDeleteBatchJobDocumentTest`, `ProductExportItem`, `InteractsWithShopApiTest.php`, `InteractsWithShopApi`, `ProcessProductImportBatchJob`, `Brand`, `ProcessProductImportBatchJob.php`, `CatalogReferenceResourcesTest`, `Filament\Tables\Table`, `ProcessProductUpdateItemJob`, `ProcessProductExportItemJob`, `Product`, `ManufacturersTable.php`, `ProductForm`, `string_value`, `ProductShopBindingServiceAttributeTranslationTest.php`, `ProcessProductExportItemJobFailureTest.php`, `Illuminate\Database\Eloquent\Relations\BelongsToMany`, `AdminPagesRenderTest`, `BrandsTable.php`, `ProcessProductExportItemJobShopScopePayloadTest`, `ProcessProductDeleteItemJob`, `ProductUpdateBatch`, `ProcessProductUpdateBatchJobDocumentTest`, `ProcessProductDeleteItemJobTest`, `CommonTextFormTrait`, `CatalogProductActionsTest`?**
  _High betweenness centrality (0.104) - this node is a cross-community bridge._
- **Should `Illuminate\Support\Str` be split into smaller, more focused modules?**
  _Cohesion score 0.08712121212121213 - nodes in this community are weakly interconnected._
- **Why does `TestCase` connect `TestCase` to `ProductImportActionsTest`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `SingleProductExportToShopOneLiveTest.php`, `.parent`, `ProductUpdateDeleteActionsTest`, `ProductBackups`, `2026_02_19_190100_create_manufacturers_tables.php`, `CatalogUpdateFieldModesTest`, `ProductUpdateBatchesStatusEnum`, `ProductImportActionsTest.php`, `EditProductPageTest`, `.schema`, `Illuminate\Database\Schema\Blueprint`, `CreateProductImportBatchGoogleSheetsAsyncTest`, `Shop`, `ProcessProductUpdateBatchJobDocumentTest.php`, `ProductImportBatch`, `ProcessProductDeleteBatchJobDocumentTest`, `InteractsWithShopApiTest.php`, `ProductUpdateQueueServiceTest.php`, `ProductBatchJobsErrorAuditTest`, `CatalogReferenceResourcesTest`, `User`, `SdkClientGuardTest.php`, `ProcessProductUpdateItemJob`, `ProcessProductExportItemJob`, `ProcessProductRestoreBatchJobTest.php`, `Category`, `ProcessProductExportItemJobFailureTest.php`, `ProductExportRecoveryServiceTest.php`, `ProcessProductShopBindingJob`, `AdminPagesRenderTest`, `ProcessProductImportBatchJobExcelFullCycleDuplicatesTest`, `ProcessProductImportBatchJobGoogleSheetsAsyncExportTest`, `ProcessProductExportItemJobShopScopePayloadTest`, `ProductRestoreBatchStatusServiceTest`, `ProcessProductDeleteItemJob`, `ProductExportQueueServiceTest`, `ProcessProductUpdateBatchJobDocumentTest`, `ProcessProductImportBatchSeoUrlsLanguagesTest`, `ProductBatchErrorAuditServiceTest.php`, `ProcessCatalogProductRestoreBatchJob`, `ProcessProductDeleteItemJobTest`, `CatalogProductActionsTest`, `AppServiceProvider.php`, `CreateProduct`, `SdkClientGuardTest`?**
  _High betweenness centrality (0.061) - this node is a cross-community bridge._
- **Should `ShopLanguageResource` be split into smaller, more focused modules?**
  _Cohesion score 0.13157894736842105 - nodes in this community are weakly interconnected._