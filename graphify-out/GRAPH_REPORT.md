# Graph Report - strateg-export-products  (2026-12-23)

## Corpus Check
- 375 files · ~141,540 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 35 file(s) not represented in the graph (top: (none) 19, .xml 9, .neon 5)

## Summary
- 4097 nodes · 9782 edges · 208 communities (96 shown, 112 thin omitted)
- Extraction: 98% EXTRACTED · 2% INFERRED · 0% AMBIGUOUS · INFERRED: 158 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `c5cc24ac`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- ProductShopBindingService.php
- TestCase
- ProductImportItemProductLinkingTest.php
- ProductsTable.php
- Illuminate\Support\Facades\Log
- Category
- ProductShopBindingService
- Illuminate\Database\Eloquent\Model
- Manufacturer
- CatalogEntityShopScopedDuplicationTest.php
- ProductImportItem
- ProductBackups
- ProcessProductExportItemJob
- ProcessProductUpdateItemJob
- ProcessProductImportBatchSeoUrlsLanguagesTest.php
- ProductImportItemsRelationManager.php
- ProcessProductImportBatchJobExcelFullCycleDuplicatesTest.php
- ProductImportItemsRelationManager
- ProductUpdateBatchesStatusEnum
- ProductUpdateItem
- ProductDeleteItem
- Illuminate\Support\Facades\Schema
- Illuminate\Database\Schema\Blueprint
- CategoryDescription
- AttributesTable.php
- Shop
- ProductsTableDeleteQueueTest.php
- CategoriesTable.php
- ProductImportBatch
- ManufacturersTable.php
- AttributeResource
- ProcessProductShopBindingJob
- CommonTextFormTrait
- ProcessProductUpdateBatchJob.php
- ProductShop
- Illuminate\Http\Client\Response
- ProductExportItem
- ProductPayloadBuilderService.php
- EditProduct.php
- ProductsTable
- ProductResourceOptionsService
- InteractsWithShopApi
- Illuminate\Database\Eloquent\Collection
- ProductForm
- ProductUpdateQueueService.php
- ProductExportItemsStatusEnum
- ProcessProductImportBatchJob
- ProductUpdateBatch
- ProcessProductExportItemJob.php
- ProcessProductImportBatchJob.php
- Filament\Forms\Components\DateTimePicker
- ProcessProductDeleteBatchJob
- Product
- Illuminate\Support\Str
- AiTranslationHashCacheServicesTest.php
- ProductsTableLocalUpdateQueueTest.php
- ProductUpdateQueueService
- Filament\Tables\Table
- User
- SdkClientGuardTest.php
- ShopLanguage.php
- ProductDeleteItemsStatusEnum
- ShopLanguage
- Filament\Resources\Pages\EditRecord
- BrandsTable.php
- Illuminate\Support\Collection
- CreateProductImportBatchGoogleSheetsAsyncTest
- ProductResourceOptionsService.php
- Throwable
- Illuminate\Database\Capsule\Manager
- PHPUnit\Framework\TestCase
- BrandDescriptionAiTranslatorService
- string_value
- .buildOptionsByIds
- AttributeDescription
- ProcessProductUpdateBatchJob
- ProductImportPayloadTranslationService
- ProductBackups.php
- ProductDeleteBatch
- ProcessProductExportItemJobFailureTest.php
- EditProductExternalProductIdTest.php
- 2026_02_19_190100_create_manufacturers_tables.php
- ProductExportRecoveryServiceTest
- ProductDeleteQueueService
- ManufacturerNameAiTranslatorService
- ProcessAttributeNameTranslationJob
- ProcessProductImportBatchJobExcelFullCycleDuplicatesTest
- .normalizeOrGenerateSeoUrls
- .seedDeleteItem
- ProductsTableLocalUpdateQueueTest
- ProductDeleteBatchesStatusEnum
- ProductExportQueueService.php
- ProductUpdateItemsStatusEnum
- OpaChirikPanelProvider.php
- CreateProductDelete
- UserFactory.php
- BatchErrorLogDownloadTest.php
- Filament\Resources\Pages\ListRecords
- BatchErrorLogDownloadTest
- CategoryFormExternalCategoryIdTest.php
- ProcessProductExportItemJobShopScopePayloadTest
- ProcessProductImportBatchSeoUrlsLanguagesTest
- ProductBatchErrorAuditServiceTest.php
- ListProductUpdateBatches
- ProductExportRecoveryService.php
- .normalizeHeaderKey
- ProductDeleteResource
- UsersTable.php
- TestIsolationGuardTest
- ProductBatchJobsErrorAuditTest
- .getManufacturerLabelsByIds
- BrandNameAiTranslatorService
- EditProduct
- DatabaseSeeder.php
- ProcessProductImportBatchJobAutoBindShopIdTest
- ProductImportItemsStatusEnum
- autoload-dev
- ProductExportQueueService
- bootstrap/app.php
- helpers.php
- OpenAiTranslatorService
- 0001_01_01_000000_create_users_table.php
- 2026_02_23_124552_add_jsonb_indexes_to_product_delete_items_table.php
- ManufacturerDescriptionAiTranslatorService
- .parent
- ProductNameAiTranslatorService
- NormalizesSeoSlug
- compilerOptions
- package.json
- ProductImportBatchesStatusEnum
- CategoryResource
- CreateProductImportBatch
- AiTranslationService
- ProcessProductRestoreBatchJobTest.php
- Filament\Schemas\Schema
- Filament\Resources\Pages\CreateRecord
- .handle
- ApiTelegramMessageService
- ProductEditPersistenceService
- require
- AiDbCachedTranslatorAbstract
- TelegramChatMessageActionEnum
- composer.json
- NamingConventionSniff
- ProductTranslationDispatchTest
- require-dev
- Longman\TelegramBot\Entities\Update
- scripts
- File
- config
- Strateg Export Products
- ProcessProductImportBatchJobGoogleSheetsAsyncExportTest
- AppServiceProvider.php
- psr-4
- BrandResource
- category-children-browser.blade.php
- category-children-browser-node.blade.php
- vite-env.d.ts
- Controller.php
- 2026_02_19_190200_create_brands_tables.php

## God Nodes (most connected - your core abstractions)
1. `Product` - 232 edges
2. `Shop` - 180 edges
3. `ProductImportItem` - 127 edges
4. `ProductShop` - 125 edges
5. `ProductImportBatch` - 118 edges
6. `ShopLanguage` - 108 edges
7. `Category` - 107 edges
8. `ProcessProductImportBatchJob` - 101 edges
9. `TestCase` - 88 edges
10. `ProductUpdateItem` - 87 edges

## Surprising Connections (you probably didn't know these)
- `{closure#5}()` --calls--> `integer_value()`  [INFERRED]
  app-code/app/app/Models/Products/ProductBackups.php → app-code/app/app/Supports/helpers.php
- `{closure#1}()` --calls--> `integer_value()`  [INFERRED]
  app-code/app/app/Models/Products/ProductShop.php → app-code/app/app/Supports/helpers.php
- `{closure#1}()` --calls--> `string_value()`  [INFERRED]
  app-code/app/app/Models/Shops/Shop.php → app-code/app/app/Supports/helpers.php
- `{closure#5}()` --calls--> `string_value()`  [INFERRED]
  app-code/app/app/Models/Shops/Shop.php → app-code/app/app/Supports/helpers.php
- `{closure#10}()` --calls--> `integer_value()`  [INFERRED]
  app-code/app/app/Models/Shops/ShopLanguage.php → app-code/app/app/Supports/helpers.php

## Import Cycles
- None detected.

## Communities (208 total, 112 thin omitted)

### Community 0 - "ProductShopBindingService.php"
Cohesion: 0.03
Nodes (34): {closure#18}(), {closure#16}(), ProductDiscount, ProductImage, ProductSpecial, ProductToAttribute, SeoUrl, {closure#1}() (+26 more)

### Community 1 - "TestCase"
Cohesion: 0.04
Nodes (34): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), ExampleTest, OpaChirikPanelLoginPageLoadsTest, ProcessProductShopBindingUniqueDispatchTest, TestCase (+26 more)

### Community 3 - "ProductsTable.php"
Cohesion: 0.05
Nodes (40): {closure#1}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#17}(), {closure#18}(), {closure#20}() (+32 more)

### Community 4 - "Illuminate\Support\Facades\Log"
Cohesion: 0.13
Nodes (4): ProcessCatalogProductRestoreBatchJob, ProcessCategoryNameTranslationJob, ProcessProductRestoreBatchJob, ProcessProductTranslationJob

### Community 5 - "Category"
Cohesion: 0.06
Nodes (11): Attribute, {closure#1}(), {closure#2}(), Category, {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}() (+3 more)

### Community 6 - "ProductShopBindingService"
Cohesion: 0.08
Nodes (3): {closure#11}(), {closure#4}(), ProductShopBindingService

### Community 7 - "Illuminate\Database\Eloquent\Model"
Cohesion: 0.04
Nodes (10): CreateShopLanguage, AttributeShop, BrandShop, CategoryProduct, CategoryShop, ManufacturerShop, {closure#1}(), {closure#5}() (+2 more)

### Community 8 - "Manufacturer"
Cohesion: 0.06
Nodes (11): Brand, {closure#1}(), {closure#2}(), BrandDescription, {closure#1}(), {closure#2}(), Manufacturer, ManufacturerDescription (+3 more)

### Community 10 - "ProductImportItem"
Cohesion: 0.07
Nodes (23): {closure#10}(), {closure#11}(), {closure#12}(), {closure#14}(), {closure#21}(), {closure#22}(), {closure#31}(), {closure#33}() (+15 more)

### Community 11 - "ProductBackups"
Cohesion: 0.05
Nodes (8): ProductBackups, normalize_array_payload(), ProductBackupRestoreService, ProcessCatalogProductRestoreBatchJobTest, ProcessProductRestoreBatchJobTest, ProductImportItemsRestoreFromBackupTest, channel(), ProductBackupsRetentionTest

### Community 14 - "ProcessProductUpdateItemJob"
Cohesion: 0.10
Nodes (8): ProcessProductUpdateItemJob, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}()

### Community 15 - "ProcessProductImportBatchSeoUrlsLanguagesTest.php"
Cohesion: 0.07
Nodes (27): {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#17}() (+19 more)

### Community 16 - "ProductImportItemsRelationManager.php"
Cohesion: 0.03
Nodes (16): {closure#1}(), {closure#112}(), {closure#37}(), {closure#38}(), {closure#79}(), {closure#80}(), {closure#81}(), {closure#82}() (+8 more)

### Community 17 - "ProcessProductImportBatchJobExcelFullCycleDuplicatesTest.php"
Cohesion: 0.07
Nodes (21): {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#17}() (+13 more)

### Community 18 - "ProductImportItemsRelationManager"
Cohesion: 0.06
Nodes (13): {closure#108}(), {closure#23}(), {closure#40}(), {closure#41}(), {closure#42}(), {closure#43}(), {closure#44}(), {closure#45}() (+5 more)

### Community 19 - "ProductUpdateBatchesStatusEnum"
Cohesion: 0.10
Nodes (10): ProductUpdateBatchesStatusEnum, CANCELED, COMPLETED, FAILED, NEW, PARTIAL_FAILED, PROCESSING, {closure#2}() (+2 more)

### Community 20 - "ProductUpdateItem"
Cohesion: 0.04
Nodes (32): {closure#1}(), {closure#11}(), {closure#16}(), {closure#17}(), {closure#18}(), {closure#19}(), {closure#20}(), {closure#21}() (+24 more)

### Community 23 - "ProductDeleteItem"
Cohesion: 0.11
Nodes (15): {closure#1}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#16}(), {closure#3}(), {closure#4}() (+7 more)

### Community 24 - "Illuminate\Support\Facades\Schema"
Cohesion: 0.02
Nodes (29): {closure#1}(), {closure#1}(), {closure#1}(), {closure#1}(), {closure#1}(), {closure#1}(), {closure#1}(), {closure#1}() (+21 more)

### Community 25 - "Illuminate\Database\Schema\Blueprint"
Cohesion: 0.04
Nodes (89): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}() (+81 more)

### Community 27 - "AttributesTable.php"
Cohesion: 0.07
Nodes (14): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+6 more)

### Community 28 - "Shop"
Cohesion: 0.06
Nodes (20): {closure#16}(), {closure#51}(), {closure#53}(), {closure#55}(), {closure#57}(), {closure#59}(), {closure#24}(), {closure#63}() (+12 more)

### Community 29 - "ProductsTableDeleteQueueTest.php"
Cohesion: 0.09
Nodes (3): channel(), ProductsTableDeleteQueueTest, setUser()

### Community 30 - "CategoriesTable.php"
Cohesion: 0.08
Nodes (16): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}() (+8 more)

### Community 31 - "ProductImportBatch"
Cohesion: 0.08
Nodes (15): {closure#2}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}() (+7 more)

### Community 32 - "ManufacturersTable.php"
Cohesion: 0.11
Nodes (11): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+3 more)

### Community 33 - "AttributeResource"
Cohesion: 0.09
Nodes (5): AttributeResource, CreateAttribute, EditAttribute, AttributeForm, AttributesTable

### Community 34 - "ProcessProductShopBindingJob"
Cohesion: 0.12
Nodes (4): ProcessProductShopBindingJob, channel(), ProcessProductShopBindingJobLoggingTest, ProcessProductShopBindingJobTest

### Community 35 - "CommonTextFormTrait"
Cohesion: 0.09
Nodes (7): ProductDeleteItemsRelationManager, ShopLanguagesRelationManager, ShopForm, CommonTextFormTrait, ImageFormTrait, ToggleCheckboxFormTrait, UserForm

### Community 37 - "ProductShop"
Cohesion: 0.04
Nodes (15): CreateProduct, {closure#41}(), {closure#45}(), {closure#69}(), {closure#76}(), {closure#13}(), {closure#20}(), {closure#36}() (+7 more)

### Community 38 - "Illuminate\Http\Client\Response"
Cohesion: 0.09
Nodes (7): {closure#1}(), {closure#1}(), {closure#2}(), ProcessProductDeleteItemJob, {closure#5}(), {closure#4}(), {closure#5}()

### Community 39 - "ProductExportItem"
Cohesion: 0.10
Nodes (6): {closure#4}(), ProductExportItem, {closure#1}(), ProductExportBatchStatusService, ProcessProductUpdateItemJobBackupFlowTest, ProductExportQueueServiceTest

### Community 40 - "ProductPayloadBuilderService.php"
Cohesion: 0.09
Nodes (9): {closure#10}(), {closure#11}(), {closure#15}(), {closure#19}(), {closure#2}(), {closure#20}(), {closure#23}(), {closure#3}() (+1 more)

### Community 43 - "ProductResourceOptionsService"
Cohesion: 0.16
Nodes (3): {closure#2}(), {closure#7}(), ProductResourceOptionsService

### Community 45 - "Illuminate\Database\Eloquent\Collection"
Cohesion: 0.13
Nodes (6): {closure#20}(), {closure#52}(), {closure#54}(), {closure#56}(), {closure#58}(), {closure#60}()

### Community 47 - "ProductUpdateQueueService.php"
Cohesion: 0.11
Nodes (8): ProductUpdateBatchesSourceTypeEnum, CSV_FILE, EDIT_PRODUCT_API, EXCEL_FILE, GOOGLE_SHEET, LOCAL_PRODUCTS, CreateProductUpdateBatch, {closure#3}()

### Community 48 - "ProductExportItemsStatusEnum"
Cohesion: 0.12
Nodes (11): ProductExportItemsStatusEnum, EXPORTED, FAILED, NORMALIZED, PARTIAL_FAILED, PROCESSING, QUEUED, {closure#1}() (+3 more)

### Community 50 - "ProductUpdateBatch"
Cohesion: 0.07
Nodes (15): {closure#2}(), ProductUpdateBatchResource, {closure#10}(), {closure#13}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}() (+7 more)

### Community 56 - "Product"
Cohesion: 0.05
Nodes (23): {closure#1}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#17}(), {closure#18}(), {closure#19}(), {closure#2}() (+15 more)

### Community 62 - "Filament\Tables\Table"
Cohesion: 0.07
Nodes (14): AdminNavigationGroupEnum, Catalog, ProductManagement, Shops, Users, ManufacturerResource, ManufacturersTable, ProductResource (+6 more)

### Community 64 - "SdkClientGuardTest.php"
Cohesion: 0.14
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 65 - "ShopLanguage.php"
Cohesion: 0.18
Nodes (7): {closure#1}(), {closure#10}(), {closure#2}(), {closure#4}(), {closure#5}(), {closure#8}(), {closure#9}()

### Community 66 - "ProductDeleteItemsStatusEnum"
Cohesion: 0.15
Nodes (6): ProductDeleteItemsStatusEnum, DELETED, FAILED, NEW, PROCESSING, NormalizesProductServiceInput

### Community 67 - "ShopLanguage"
Cohesion: 0.06
Nodes (8): {closure#20}(), ProductDescription, ShopLanguage, {closure#1}(), {closure#12}(), {closure#26}(), {closure#6}(), ProductShopBindingServiceAttributeTranslationTest

### Community 69 - "Filament\Resources\Pages\EditRecord"
Cohesion: 0.09
Nodes (7): {closure#2}(), EditCategory, EditManufacturer, EditProductDelete, EditShop, EditPageTrait, EditUser

### Community 70 - "BrandsTable.php"
Cohesion: 0.12
Nodes (11): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+3 more)

### Community 71 - "Illuminate\Support\Collection"
Cohesion: 0.12
Nodes (7): {closure#15}(), {closure#8}(), {closure#9}(), {closure#20}(), {closure#24}(), {closure#27}(), ProductShopBindingQueueService

### Community 73 - "ProductResourceOptionsService.php"
Cohesion: 0.06
Nodes (4): {closure#13}(), {closure#14}(), {closure#15}(), {closure#19}()

### Community 75 - "Illuminate\Database\Capsule\Manager"
Cohesion: 0.14
Nodes (3): ProductExportItemBatchableCompatibilityTest, channel(), ProductBackupRestoreServiceUnusedSelectionTest

### Community 76 - "PHPUnit\Framework\TestCase"
Cohesion: 0.20
Nodes (4): EditProductImmutableFieldsTest, ProductFormImmutableFieldsTest, ExampleTest, ProductUpdateItemsNoInlineEditTest

### Community 78 - "string_value"
Cohesion: 0.10
Nodes (9): {closure#1}(), {closure#3}(), {closure#5}(), {closure#7}(), {closure#8}(), {closure#6}(), {closure#1}(), array_value() (+1 more)

### Community 79 - ".buildOptionsByIds"
Cohesion: 0.23
Nodes (4): {closure#1}(), {closure#11}(), {closure#4}(), {closure#5}()

### Community 81 - "ProcessProductUpdateBatchJob"
Cohesion: 0.08
Nodes (3): ProcessProductUpdateBatchJob, ProcessProductUpdateBatchJobLocalCreateOnMissingTest, ProductUpdateInstructionsLogicTest

### Community 83 - "ProductBackups.php"
Cohesion: 0.29
Nodes (5): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}()

### Community 84 - "ProductDeleteBatch"
Cohesion: 0.13
Nodes (5): {closure#1}(), {closure#2}(), {closure#2}(), ProductDeleteBatch, ProductDeleteQueueServiceTest

### Community 85 - "ProcessProductExportItemJobFailureTest.php"
Cohesion: 0.04
Nodes (53): {closure#1}(), {closure#1}(), {closure#10}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+45 more)

### Community 87 - "2026_02_19_190100_create_manufacturers_tables.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 96 - "ProductDeleteBatchesStatusEnum"
Cohesion: 0.13
Nodes (12): ProductDeleteBatchesSourceTypeEnum, ADMIN_PANEL, EXCEL_FILE, GOOGLE_SHEET, LOCAL_PRODUCTS, ProductDeleteBatchesStatusEnum, CANCELED, COMPLETED (+4 more)

### Community 98 - "ProductUpdateItemsStatusEnum"
Cohesion: 0.22
Nodes (7): ProductUpdateItemsStatusEnum, FAILED, NEW, NORMALIZED, NOT_QUEUED, PROCESSING, SUCCESSED

### Community 103 - "Filament\Resources\Pages\ListRecords"
Cohesion: 0.06
Nodes (11): ListAttributes, ListBrands, ListManufacturers, ListProducts, ListProductDeletes, ListProductImportBatches, EditShopLanguage, ListShopLanguages (+3 more)

### Community 105 - "CategoryFormExternalCategoryIdTest.php"
Cohesion: 0.29
Nodes (4): CategoryFormExternalCategoryIdTest, {closure#1}(), {closure#2}(), {closure#3}()

### Community 108 - "ProductBatchErrorAuditServiceTest.php"
Cohesion: 0.14
Nodes (4): {closure#1}(), {closure#2}(), {closure#3}(), ProductBatchErrorAuditServiceTest

### Community 110 - "ProductExportRecoveryService.php"
Cohesion: 0.13
Nodes (5): ProcessQueueOnceCommand, RecoverStaleProductExportsCommand, {closure#1}(), {closure#2}(), ProductExportRecoveryService

### Community 111 - ".normalizeHeaderKey"
Cohesion: 0.33
Nodes (3): {closure#21}(), {closure#22}(), {closure#4}()

### Community 112 - "ProductDeleteResource"
Cohesion: 0.06
Nodes (10): DownloadBatchErrorLogAction, ViewProductDeleteBatch, ProductDeleteResource, {closure#6}(), {closure#7}(), ProductDeletesTable, ViewProductImportBatch, ProductImportBatchResource (+2 more)

### Community 113 - "UsersTable.php"
Cohesion: 0.11
Nodes (7): BooleanFilterTrait, FieldOptionResolverTrait, BooleanTableTrait, CommonTextTableTrait, DateTableTrait, ImageTableTrait, {closure#2}()

### Community 118 - "EditProduct"
Cohesion: 0.11
Nodes (3): {closure#3}(), EditProduct, EditProductApiSaveSanitizationTest

### Community 122 - "ProductImportItemsStatusEnum"
Cohesion: 0.11
Nodes (13): ProductImportItemsStatusEnum, FAILED, NEW, NORMALIZED, NOT_QUEUED, PROCESSING, SUCCESSED, {closure#1}() (+5 more)

### Community 124 - "autoload-dev"
Cohesion: 0.67
Nodes (3): autoload-dev, psr-4, Tests\\

### Community 126 - "bootstrap/app.php"
Cohesion: 0.38
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 129 - "helpers.php"
Cohesion: 0.06
Nodes (25): {closure#1}(), {closure#11}(), {closure#12}(), {closure#24}(), {closure#2}(), clear_telephone(), decode_html_entities(), escape_special_html() (+17 more)

### Community 130 - "OpenAiTranslatorService"
Cohesion: 0.15
Nodes (4): OpenAiTranslatorService, OpenAiRateLimiterService, CategoryDescriptionAiTranslatorService, ProductAttributeTextAiTranslatorService

### Community 131 - "0001_01_01_000000_create_users_table.php"
Cohesion: 0.08
Nodes (9): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}(), {closure#1}() (+1 more)

### Community 143 - "NormalizesSeoSlug"
Cohesion: 0.11
Nodes (9): HasCyrillicTransliterationMaps, NormalizesSeoSlug, DefaultSeoSlugService, DeSeoSlugService, EnSeoSlugService, ProductSeoKeywordService, RuSeoSlugService, UaSeoSlugService (+1 more)

### Community 146 - "compilerOptions"
Cohesion: 0.07
Nodes (29): compilerOptions, allowImportingTsExtensions, allowJs, allowSyntheticDefaultImports, baseUrl, declaration, downlevelIteration, esModuleInterop (+21 more)

### Community 149 - "package.json"
Cohesion: 0.07
Nodes (27): author, email, name, devDependencies, concurrently, laravel-vite-plugin, tailwindcss, @tailwindcss/vite (+19 more)

### Community 160 - "ProductImportBatchesStatusEnum"
Cohesion: 0.07
Nodes (18): ProductImportBatchesSourceTypeEnum, ADMIN_PANEL, CSV_FILE, EXCEL_FILE, GOOGLE_SHEET, ProductImportBatchesStatusEnum, CANCELED, COMPLETED (+10 more)

### Community 168 - "CategoryResource"
Cohesion: 0.07
Nodes (7): CategoryResource, CreateCategory, {closure#5}(), {closure#6}(), ListCategories, CategoryForm, CategoriesTable

### Community 169 - "CreateProductImportBatch"
Cohesion: 0.18
Nodes (3): {closure#1}(), CreateProductImportBatch, validate_url()

### Community 174 - "AiTranslationService"
Cohesion: 0.08
Nodes (6): AiTranslationService, AttributeDescriptionAiTranslatorService, AttributeNameAiTranslatorService, CategoryNameAiTranslatorService, ProductDescriptionAiTranslatorService, AiTranslationServiceRoutingTest

### Community 178 - "ProcessProductRestoreBatchJobTest.php"
Cohesion: 0.11
Nodes (13): channel(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#2}(), {closure#3}(), {closure#4}() (+5 more)

### Community 190 - "Filament\Schemas\Schema"
Cohesion: 0.05
Nodes (9): {closure#2}(), {closure#2}(), {closure#3}(), {closure#7}(), {closure#2}(), ProductDeleteForm, ProductImportBatchForm, ProductUpdateBatchForm (+1 more)

### Community 193 - "Filament\Resources\Pages\CreateRecord"
Cohesion: 0.09
Nodes (6): CreateManufacturer, ManufacturerForm, CreateShop, ShopResource, CreateUser, UserResource

### Community 199 - ".handle"
Cohesion: 0.20
Nodes (4): LogFilamentErrors, SetDefaultLocalePrefix, get_allowed_locales(), string_to_array()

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

### Community 232 - "Longman\TelegramBot\Entities\Update"
Cohesion: 0.44
Nodes (5): get_telegram_doc(), get_telegram_message(), get_telegram_photo(), is_telegram_has_doc(), is_telegram_has_photo()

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
Nodes (3): AppServiceProvider, {closure#2}(), AiTranslationPromptBuilderService

### Community 249 - "psr-4"
Cohesion: 0.33
Nodes (6): autoload, files, psr-4, App\\, Database\\Factories\\, Database\\Seeders\\

### Community 258 - "BrandResource"
Cohesion: 0.11
Nodes (5): BrandResource, CreateBrand, EditBrand, BrandForm, BrandsTable

### Community 337 - "2026_02_19_190200_create_brands_tables.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

## Knowledge Gaps
- **76 isolated node(s):** `EXCEL_FILE`, `GOOGLE_SHEET`, `ADMIN_PANEL`, `LOCAL_PRODUCTS`, `NEW` (+71 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 1309 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **112 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Product` connect `Product` to `ProductShopBindingService.php`, `TestCase`, `OpenAiTranslatorService`, `ProductsTable.php`, `Illuminate\Support\Facades\Log`, `Category`, `ProductShopBindingService`, `Illuminate\Database\Eloquent\Model`, `Manufacturer`, `ProductImportItemProductLinkingTest.php`, `ProductImportItem`, `ProductBackups`, `ProcessProductExportItemJob`, `ProductNameAiTranslatorService`, `ProcessProductUpdateItemJob`, `ProcessProductImportBatchSeoUrlsLanguagesTest.php`, `ProductImportItemsRelationManager.php`, `ProcessProductImportBatchJobExcelFullCycleDuplicatesTest.php`, `ProductImportItemsRelationManager`, `ProductUpdateBatchesStatusEnum`, `ProductImportItemsRestoreFromBackupTest.php`, `ProductShopBindingServiceAttributeTranslationTest.php`, `Illuminate\Database\Schema\Blueprint`, `Shop`, `ProductsTableDeleteQueueTest.php`, `ProductImportBatchesStatusEnum`, `ProcessProductShopBindingJob`, `ProcessProductUpdateBatchJob.php`, `ProductShop`, `Illuminate\Http\Client\Response`, `ProductExportItem`, `ProductPayloadBuilderService.php`, `EditProduct.php`, `ProductsTable`, `ProductForm`, `ProductUpdateQueueService.php`, `AiTranslationService`, `ProcessProductImportBatchJob`, `ProcessProductRestoreBatchJobTest.php`, `ProcessProductExportItemJob.php`, `ProcessProductImportBatchJob.php`, `ProductUpdateBatch`, `ProductSearchTablesTest.php`, `ProcessProductDeleteBatchJob`, `Illuminate\Support\Str`, `AiTranslationHashCacheServicesTest.php`, `ProductsTableLocalUpdateQueueTest.php`, `ProductUpdateQueueService`, `Filament\Tables\Table`, `ShopLanguage`, `Illuminate\Support\Collection`, `Illuminate\Database\Capsule\Manager`, `ProductEditPersistenceService`, `PHPUnit\Framework\TestCase`, `string_value`, `AttributeDescription`, `ProcessProductUpdateBatchJob`, `ProcessProductExportItemJobFailureTest.php`, `ProductTranslationDispatchTest`, `ProcessAttributeNameTranslationJob`, `ProcessProductImportBatchJobExcelFullCycleDuplicatesTest`, `.seedDeleteItem`, `ProductsTableLocalUpdateQueueTest`, `ProductUpdateItemsStatusEnum`, `ProcessProductExportItemJobShopScopePayloadTest`, `ProcessProductImportBatchSeoUrlsLanguagesTest`, `ProductBatchJobsErrorAuditTest`, `EditProduct`?**
  _High betweenness centrality (0.121) - this node is a cross-community bridge._
- **What connects `EXCEL_FILE`, `GOOGLE_SHEET`, `ADMIN_PANEL` to the rest of the system?**
  _76 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `ProductShopBindingService.php` be split into smaller, more focused modules?**
  _Cohesion score 0.029034294130023144 - nodes in this community are weakly interconnected._
- **Why does `Shop` connect `Shop` to `ProductShopBindingService.php`, `TestCase`, `ProductsTable.php`, `Illuminate\Support\Facades\Log`, `Category`, `ProductShopBindingService`, `Illuminate\Database\Eloquent\Model`, `Manufacturer`, `CatalogEntityShopScopedDuplicationTest.php`, `ProductImportItem`, `ProductBackups`, `ProcessProductExportItemJob`, `ProcessProductUpdateItemJob`, `ProductImportItemsRelationManager.php`, `ProductImportItemsRelationManager`, `ProductUpdateItem`, `ProductShopBindingServiceAttributeTranslationTest.php`, `ProductDeleteItem`, `Illuminate\Database\Schema\Blueprint`, `AttributesTable.php`, `CategoriesTable.php`, `ProductImportBatch`, `ManufacturersTable.php`, `ProductImportBatchesStatusEnum`, `CommonTextFormTrait`, `ProductShop`, `Illuminate\Http\Client\Response`, `ProductExportItem`, `InteractsWithShopApi`, `ProductForm`, `ProcessProductImportBatchJob`, `ProductUpdateBatch`, `ProcessProductExportItemJob.php`, `ProcessProductImportBatchJob.php`, `Product`, `Filament\Tables\Table`, `Filament\Schemas\Schema`, `ShopLanguage`, `BrandsTable.php`, `string_value`, `ProcessProductExportItemJobFailureTest.php`, `.seedDeleteItem`, `ProcessProductExportItemJobShopScopePayloadTest`?**
  _High betweenness centrality (0.077) - this node is a cross-community bridge._
- **Should `TestCase` be split into smaller, more focused modules?**
  _Cohesion score 0.03580562659846547 - nodes in this community are weakly interconnected._
- **Why does `Category` connect `Category` to `ProductShopBindingService.php`, `OpenAiTranslatorService`, `ProductsTable.php`, `ProductImportItemProductLinkingTest.php`, `ProductShopBindingService`, `Illuminate\Database\Eloquent\Model`, `.parent`, `Manufacturer`, `CatalogEntityShopScopedDuplicationTest.php`, `ProductImportItemsRelationManager.php`, `ProcessProductImportBatchJobExcelFullCycleDuplicatesTest.php`, `ProductImportItemsRelationManager`, `ProductShopBindingServiceAttributeTranslationTest.php`, `Illuminate\Database\Schema\Blueprint`, `CategoryDescription`, `CategoriesTable.php`, `ProcessProductUpdateBatchJob.php`, `ProductShop`, `CategoryResource`, `EditProduct.php`, `ProductPayloadBuilderService.php`, `AiTranslationService`, `ProcessProductImportBatchJob`, `ProcessProductImportBatchJob.php`, `ProductSearchTablesTest.php`, `AiTranslationHashCacheServicesTest.php`, `ProductShopBindingServiceExternalMappingsTest.php`, `Filament\Tables\Table`, `Filament\Schemas\Schema`, `ShopLanguage`, `Filament\Resources\Pages\EditRecord`, `ProductResourceOptionsService.php`, `ProductEditPersistenceService`, `.buildOptionsByIds`, `AttributeDescription`, `ProcessProductUpdateBatchJob`, `CategoryFormExternalCategoryIdTest.php`, `EditProduct`?**
  _High betweenness centrality (0.062) - this node is a cross-community bridge._
- **Should `ProductImportItemProductLinkingTest.php` be split into smaller, more focused modules?**
  _Cohesion score 0.1111111111111111 - nodes in this community are weakly interconnected._