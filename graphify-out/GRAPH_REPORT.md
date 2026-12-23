# Graph Report - strateg-export-products  (2026-12-23)

## Corpus Check
- 378 files · ~143,025 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 35 file(s) not represented in the graph (top: (none) 19, .xml 9, .neon 5)

## Summary
- 4135 nodes · 9938 edges · 217 communities (105 shown, 112 thin omitted)
- Extraction: 98% EXTRACTED · 2% INFERRED · 0% AMBIGUOUS · INFERRED: 188 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `db1567af`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- ProductToAttribute
- TestCase
- ProductImportItem
- Illuminate\Database\Eloquent\Builder
- ProcessProductUpdateItemJob.php
- ProductsTable.php
- ProductShopBindingService
- Illuminate\Database\Eloquent\Relations\BelongsTo
- ProductDeleteResource
- AttributesTable.php
- ProductBackups
- ProcessProductExportItemJob
- ProductImportItemsRestoreFromBackupTest.php
- ProcessProductUpdateItemJob
- ShopLanguage
- ProductImportItemsRelationManager.php
- ProcessProductImportBatchJobExcelFullCycleDuplicatesTest.php
- ProductImportItemsRelationManager
- ProductRestoreQueueService.php
- ProductUpdateItem
- Filament\Resources\Pages\CreateRecord
- ProductDeleteItem
- Illuminate\Support\Facades\Schema
- Illuminate\Database\Schema\Blueprint
- ProductsTable
- ManufacturersTable.php
- ProcessCatalogProductRestoreItemJob
- ProductsTableDeleteQueueTest.php
- CategoriesTable.php
- ProductImportBatch
- ProductImportItemsStatusEnum
- Illuminate\Support\Str
- ProcessProductShopBindingJob
- ProductDeleteItemsRelationManager
- ProcessProductUpdateBatchJob.php
- ProductShop
- Shop
- ProductExportItem
- ProductPayloadBuilderService.php
- Category
- ProcessAttributeNameTranslationJob
- ProductDeletesTable.php
- string_value
- BrandsTable.php
- ProductForm
- CreateProductUpdateBatch
- PHPUnit\Framework\TestCase
- ProcessProductImportBatchJob
- ProductUpdateBatch
- ProcessProductImportBatchJob.php
- InteractsWithShopApiTest
- ProcessProductDeleteBatchJob
- ProductForm.php
- ProcessProductDeleteBatchJob.php
- AiTranslationHashCacheServicesTest.php
- ProductUpdateQueueService
- Filament\Tables\Table
- User
- SdkClientGuardTest.php
- integer_value
- Illuminate\Database\Eloquent\Collection
- ShopLanguage.php
- Illuminate\Database\Eloquent\Model
- Attribute
- ProductShopBindingQueueService.php
- CreateProductImportBatchGoogleSheetsAsyncTest
- ProductResourceOptionsService.php
- Throwable
- HelpersTest
- OpenAiTranslatorService
- Product.php
- UserResource
- ProductImportItemProductLinkingTest.php
- ProcessProductUpdateBatchJob
- ProductImportPayloadTranslationService
- ProductBatchErrorAuditServiceTest.php
- ProductDeleteBatch
- ProcessProductExportItemJobFailureTest.php
- EditProductExternalProductIdTest.php
- Category.php
- ProductExportRecoveryServiceTest
- Illuminate\Support\Collection
- ProductUpdateInstructionsLogicTest
- AttributeResource
- ProcessProductImportBatchJobExcelFullCycleDuplicatesTest
- Illuminate\Http\Client\Response
- .seedDeleteItem
- Illuminate\Database\Capsule\Manager
- ProcessProductImportBatchJobCategoryTreeTest
- ProductImportBatchesSourceTypeEnum
- ProductExportQueueService.php
- OpaChirikPanelProvider.php
- 2025_12_05_111825_create_attribute_descriptions_table.php
- ProductUpdateBatchesStatusEnum
- ApiTelegramMessageService
- Filament\Resources\Pages\ListRecords
- ListProductUpdateBatches
- .normalizeOrGenerateSeoUrls
- .parent
- ProcessProductImportBatchSeoUrlsLanguagesTest
- ProductBatchErrorAuditServiceTest
- ProcessProductUpdateBatchJobLocalCreateOnMissingTest
- ProductExportRecoveryService.php
- Product
- Filament\Actions\Action
- UsersTable.php
- CreateProductImportBatch.php
- ProductBatchJobsErrorAuditTest
- CategoryFormExternalCategoryIdTest.php
- Filament\Forms\Components\DateTimePicker
- EditProduct
- ManufacturerResource
- ProcessProductImportBatchJobAutoBindShopIdTest.php
- EditProductAttributeNullLanguagePersistenceTest.php
- ProductExportItemsStatusEnum
- .normalizeHeaderKey
- autoload-dev
- 0001_01_01_000002_create_jobs_table.php
- ProductDeleteBatchesSourceTypeEnum
- ProductImportItemsDeleteVisibilityTest
- helpers.php
- CategoryDescriptionAiTranslatorService
- 0001_01_01_000000_create_users_table.php
- .getShopLanguages
- {closure#9}
- BrandNameAiTranslatorService
- ManufacturerNameAiTranslatorService
- ProductNameAiTranslatorService
- 0001_01_01_000001_create_cache_table.php
- ProcessProductExportItemJobShopScopePayloadTest
- ProcessProductRestoreBatchJobTest
- ProductSearchTablesTest
- NormalizesSeoSlug
- AiTranslationService.php
- compilerOptions
- .getManufacturerOptionsByScope
- package.json
- CategoryForm.php
- CreateProductImportBatch
- AiTranslationService
- ProcessProductRestoreBatchJobTest.php
- Filament\Schemas\Schema
- ShopResource
- .handle
- Longman\TelegramBot\Entities\Update
- ProductEditPersistenceService
- require
- AiDbCachedTranslatorAbstract
- TelegramChatMessageActionEnum
- composer.json
- NamingConventionSniff
- CreateProduct
- require-dev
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
1. `Product` - 233 edges
2. `Shop` - 182 edges
3. `ProductImportItem` - 128 edges
4. `ProductShop` - 128 edges
5. `ProductImportBatch` - 119 edges
6. `ShopLanguage` - 110 edges
7. `Category` - 108 edges
8. `ProcessProductImportBatchJob` - 101 edges
9. `TestCase` - 94 edges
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
- `{closure#6}()` --calls--> `string_value()`  [INFERRED]
  app-code/app/app/Models/Shops/ShopLanguage.php → app-code/app/app/Supports/helpers.php

## Import Cycles
- None detected.

## Communities (217 total, 112 thin omitted)

### Community 0 - "ProductToAttribute"
Cohesion: 0.03
Nodes (21): {closure#16}(), {closure#18}(), ProductDiscount, ProductImage, ProductSpecial, ProductToAttribute, {closure#11}(), {closure#13}() (+13 more)

### Community 1 - "TestCase"
Cohesion: 0.04
Nodes (32): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), ExampleTest, OpaChirikPanelLoginPageLoadsTest, {closure#1}(), {closure#2}() (+24 more)

### Community 2 - "ProductImportItem"
Cohesion: 0.06
Nodes (25): {closure#10}(), {closure#11}(), {closure#12}(), {closure#14}(), {closure#21}(), {closure#22}(), {closure#31}(), {closure#33}() (+17 more)

### Community 3 - "Illuminate\Database\Eloquent\Builder"
Cohesion: 0.04
Nodes (46): {closure#17}(), {closure#20}(), {closure#21}(), {closure#23}(), {closure#34}(), {closure#35}(), {closure#38}(), {closure#39}() (+38 more)

### Community 4 - "ProcessProductUpdateItemJob.php"
Cohesion: 0.10
Nodes (6): ProcessCatalogProductRestoreBatchJob, ProcessCategoryNameTranslationJob, ProcessProductRestoreBatchJob, ProcessProductTranslationJob, ProductPayloadBuilderService, ProductExportBatchStatusService

### Community 5 - "ProductsTable.php"
Cohesion: 0.04
Nodes (36): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}() (+28 more)

### Community 6 - "ProductShopBindingService"
Cohesion: 0.08
Nodes (4): AttributeDescription, {closure#11}(), {closure#4}(), ProductShopBindingService

### Community 7 - "Illuminate\Database\Eloquent\Relations\BelongsTo"
Cohesion: 0.06
Nodes (7): {closure#2}(), AttributeShop, BrandShop, CategoryShop, ManufacturerShop, {closure#1}(), {closure#5}()

### Community 9 - "ProductDeleteResource"
Cohesion: 0.08
Nodes (4): ProductDeleteResource, ProductDeletesTable, ListProductImportBatches, ProductImportBatchResource

### Community 10 - "AttributesTable.php"
Cohesion: 0.11
Nodes (11): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+3 more)

### Community 11 - "ProductBackups"
Cohesion: 0.08
Nodes (4): ProductBackups, ProductBackupRestoreService, ProductImportItemsRestoreFromBackupTest, ProductBackupRestoreServiceUnusedSelectionTest

### Community 12 - "ProcessProductExportItemJob"
Cohesion: 0.10
Nodes (3): ProcessProductExportItemJob, array_value(), ProcessProductExportItemJobFailureTest

### Community 14 - "ProcessProductUpdateItemJob"
Cohesion: 0.08
Nodes (9): ProcessProductUpdateItemJob, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}() (+1 more)

### Community 15 - "ShopLanguage"
Cohesion: 0.04
Nodes (26): {closure#20}(), {closure#16}(), ProductDescription, SeoUrl, ShopLanguage, {closure#1}(), {closure#1}(), {closure#12}() (+18 more)

### Community 16 - "ProductImportItemsRelationManager.php"
Cohesion: 0.03
Nodes (7): {closure#112}(), {closure#24}(), {closure#37}(), {closure#38}(), {closure#63}(), {closure#70}(), {closure#74}()

### Community 17 - "ProcessProductImportBatchJobExcelFullCycleDuplicatesTest.php"
Cohesion: 0.07
Nodes (21): {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#17}() (+13 more)

### Community 18 - "ProductImportItemsRelationManager"
Cohesion: 0.07
Nodes (10): {closure#108}(), {closure#23}(), {closure#41}(), {closure#43}(), {closure#44}(), {closure#47}(), {closure#49}(), {closure#92}() (+2 more)

### Community 19 - "ProductRestoreQueueService.php"
Cohesion: 0.11
Nodes (9): ProductUpdateBatchesSourceTypeEnum, CSV_FILE, EDIT_PRODUCT_API, EXCEL_FILE, GOOGLE_SHEET, LOCAL_PRODUCTS, {closure#2}(), {closure#5}() (+1 more)

### Community 20 - "ProductUpdateItem"
Cohesion: 0.06
Nodes (22): {closure#10}(), {closure#11}(), {closure#14}(), {closure#16}(), {closure#17}(), {closure#18}(), {closure#19}(), {closure#20}() (+14 more)

### Community 21 - "Filament\Resources\Pages\CreateRecord"
Cohesion: 0.13
Nodes (5): CreateShopLanguage, EditShopLanguage, ListShopLanguages, CommonTrait, ShopLanguageResource

### Community 23 - "ProductDeleteItem"
Cohesion: 0.10
Nodes (14): {closure#1}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#3}(), {closure#4}(), {closure#5}() (+6 more)

### Community 24 - "Illuminate\Support\Facades\Schema"
Cohesion: 0.02
Nodes (36): {closure#1}(), {closure#2}(), {closure#1}(), {closure#1}(), {closure#1}(), {closure#1}(), {closure#2}(), {closure#1}() (+28 more)

### Community 25 - "Illuminate\Database\Schema\Blueprint"
Cohesion: 0.03
Nodes (107): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}(), {closure#10}() (+99 more)

### Community 27 - "ManufacturersTable.php"
Cohesion: 0.12
Nodes (11): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+3 more)

### Community 29 - "ProductsTableDeleteQueueTest.php"
Cohesion: 0.09
Nodes (3): channel(), ProductsTableDeleteQueueTest, setUser()

### Community 30 - "CategoriesTable.php"
Cohesion: 0.08
Nodes (16): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}() (+8 more)

### Community 31 - "ProductImportBatch"
Cohesion: 0.07
Nodes (18): {closure#2}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}() (+10 more)

### Community 32 - "ProductImportItemsStatusEnum"
Cohesion: 0.10
Nodes (13): ProductImportItemsStatusEnum, FAILED, NEW, NORMALIZED, NOT_QUEUED, PROCESSING, SUCCESSED, {closure#1}() (+5 more)

### Community 34 - "ProcessProductShopBindingJob"
Cohesion: 0.12
Nodes (4): ProcessProductShopBindingJob, channel(), ProcessProductShopBindingJobLoggingTest, ProcessProductShopBindingJobTest

### Community 37 - "ProductShop"
Cohesion: 0.06
Nodes (11): {closure#41}(), {closure#45}(), {closure#69}(), {closure#76}(), {closure#13}(), {closure#20}(), {closure#52}(), ProductShop (+3 more)

### Community 38 - "Shop"
Cohesion: 0.14
Nodes (5): {closure#12}(), {closure#26}(), {closure#31}(), ProcessProductDeleteItemJob, Shop

### Community 39 - "ProductExportItem"
Cohesion: 0.10
Nodes (5): {closure#1}(), ProductExportItem, ProcessProductUpdateItemJobBackupFlowTest, SingleProductExportToShopOneLiveTest, ProductExportQueueServiceTest

### Community 40 - "ProductPayloadBuilderService.php"
Cohesion: 0.11
Nodes (9): {closure#13}(), {closure#15}(), {closure#16}(), {closure#17}(), {closure#2}(), {closure#20}(), {closure#3}(), {closure#8}() (+1 more)

### Community 41 - "Category"
Cohesion: 0.05
Nodes (7): CategoriesTable, Category, CategoryDescription, CategoryProduct, {closure#14}(), {closure#8}(), ModelReadMethodsTest

### Community 43 - "ProductDeletesTable.php"
Cohesion: 0.12
Nodes (8): {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}(), {closure#8}(), {closure#9}(), FieldOptionResolverTrait

### Community 44 - "string_value"
Cohesion: 0.08
Nodes (9): {closure#1}(), InteractsWithShopApi, {closure#1}(), {closure#3}(), {closure#5}(), {closure#7}(), {closure#8}(), string_value() (+1 more)

### Community 45 - "BrandsTable.php"
Cohesion: 0.12
Nodes (11): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+3 more)

### Community 48 - "PHPUnit\Framework\TestCase"
Cohesion: 0.17
Nodes (4): EditProductImmutableFieldsTest, ProductFormImmutableFieldsTest, ExampleTest, ProductUpdateItemsNoInlineEditTest

### Community 50 - "ProductUpdateBatch"
Cohesion: 0.08
Nodes (13): {closure#2}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}(), {closure#8}() (+5 more)

### Community 53 - "InteractsWithShopApiTest"
Cohesion: 0.24
Nodes (4): dateTime(), InteractsWithShopApiTest, isOpenCart(), send()

### Community 56 - "ProductForm.php"
Cohesion: 0.07
Nodes (9): {closure#1}(), {closure#15}(), {closure#16}(), {closure#17}(), {closure#18}(), {closure#19}(), {closure#2}(), {closure#20}() (+1 more)

### Community 57 - "ProcessProductDeleteBatchJob.php"
Cohesion: 0.11
Nodes (6): ProductDeleteItemsStatusEnum, DELETED, FAILED, NEW, PROCESSING, {closure#10}()

### Community 62 - "Filament\Tables\Table"
Cohesion: 0.08
Nodes (11): AdminNavigationGroupEnum, Catalog, ProductManagement, Shops, Users, CategoryResource, ListCategories, ProductResource (+3 more)

### Community 63 - "User"
Cohesion: 0.06
Nodes (7): {closure#1}(), User, UserFactory, DatabaseSeeder, RunsApplicationMigrations, BatchErrorLogDownloadTest, ViewProductImportBatchItemsPageTest

### Community 64 - "SdkClientGuardTest.php"
Cohesion: 0.14
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 65 - "integer_value"
Cohesion: 0.10
Nodes (5): {closure#1}(), {closure#1}(), {closure#10}(), {closure#18}(), integer_value()

### Community 67 - "Illuminate\Database\Eloquent\Collection"
Cohesion: 0.13
Nodes (6): {closure#20}(), {closure#52}(), {closure#54}(), {closure#56}(), {closure#58}(), {closure#60}()

### Community 68 - "ShopLanguage.php"
Cohesion: 0.18
Nodes (7): {closure#1}(), {closure#2}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#8}(), {closure#9}()

### Community 69 - "Illuminate\Database\Eloquent\Model"
Cohesion: 0.07
Nodes (7): EditAttribute, EditBrand, EditCategory, EditManufacturer, EditProductDelete, EditPageTrait, UserGroupToShop

### Community 70 - "Attribute"
Cohesion: 0.06
Nodes (8): Attribute, Brand, BrandDescription, Manufacturer, ManufacturerDescription, ProductToManufacturerBrand, CatalogEntityShopScopedDuplicationTest, ProductShopBindingServiceExternalMappingsTest

### Community 73 - "ProductResourceOptionsService.php"
Cohesion: 0.05
Nodes (9): {closure#1}(), {closure#11}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#7}(), {closure#9}() (+1 more)

### Community 76 - "HelpersTest"
Cohesion: 0.11
Nodes (10): {closure#1}(), {closure#2}(), clear_telephone(), normalize_array_payload(), normalize_positive_int_list(), parse_telephone(), string_to_array(), trim_strs_in_arr() (+2 more)

### Community 77 - "OpenAiTranslatorService"
Cohesion: 0.15
Nodes (4): OpenAiTranslatorService, OpenAiRateLimiterService, ProductAttributeTextAiTranslatorService, ProductDescriptionAiTranslatorService

### Community 78 - "Product.php"
Cohesion: 0.08
Nodes (11): {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}(), {closure#1}(), AiTranslationCacheRelationTrait (+3 more)

### Community 79 - "UserResource"
Cohesion: 0.15
Nodes (3): CreateUser, EditUser, UserResource

### Community 82 - "ProductImportPayloadTranslationService"
Cohesion: 0.12
Nodes (3): AiTranslationPromptBuilderService, ProductImportPayloadTranslationService, FakeAiTranslationService

### Community 83 - "ProductBatchErrorAuditServiceTest.php"
Cohesion: 0.12
Nodes (4): {closure#1}(), {closure#2}(), {closure#3}(), TestIsolationGuardTest

### Community 84 - "ProductDeleteBatch"
Cohesion: 0.13
Nodes (5): {closure#1}(), {closure#2}(), CreateProductDelete, {closure#2}(), ProductDeleteBatch

### Community 85 - "ProcessProductExportItemJobFailureTest.php"
Cohesion: 0.04
Nodes (59): {closure#1}(), {closure#1}(), {closure#10}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+51 more)

### Community 87 - "Category.php"
Cohesion: 0.24
Nodes (6): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}()

### Community 89 - "Illuminate\Support\Collection"
Cohesion: 0.12
Nodes (9): {closure#15}(), {closure#16}(), {closure#20}(), {closure#24}(), {closure#27}(), {closure#10}(), {closure#13}(), ProductDeleteQueueService (+1 more)

### Community 91 - "AttributeResource"
Cohesion: 0.12
Nodes (4): AttributeResource, CreateAttribute, AttributeForm, AttributesTable

### Community 93 - "Illuminate\Http\Client\Response"
Cohesion: 0.26
Nodes (6): {closure#1}(), {closure#1}(), {closure#2}(), {closure#2}(), {closure#4}(), {closure#5}()

### Community 97 - "ProductImportBatchesSourceTypeEnum"
Cohesion: 0.13
Nodes (9): ProductImportBatchesSourceTypeEnum, ADMIN_PANEL, CSV_FILE, EXCEL_FILE, GOOGLE_SHEET, {closure#1}(), {closure#1}(), {closure#1}() (+1 more)

### Community 101 - "ProductUpdateBatchesStatusEnum"
Cohesion: 0.08
Nodes (15): ProductUpdateBatchesStatusEnum, CANCELED, COMPLETED, FAILED, NEW, PARTIAL_FAILED, PROCESSING, ProductUpdateItemsStatusEnum (+7 more)

### Community 103 - "Filament\Resources\Pages\ListRecords"
Cohesion: 0.07
Nodes (8): ListAttributes, {closure#5}(), {closure#6}(), ListManufacturers, ListProducts, ListProductDeletes, ListShops, ListUsers

### Community 106 - ".parent"
Cohesion: 0.12
Nodes (3): CategoryAttributeDeletionCascadeTest, channel(), channel()

### Community 110 - "ProductExportRecoveryService.php"
Cohesion: 0.13
Nodes (5): ProcessQueueOnceCommand, RecoverStaleProductExportsCommand, {closure#1}(), {closure#2}(), ProductExportRecoveryService

### Community 111 - "Product"
Cohesion: 0.16
Nodes (4): {closure#14}(), Product, ProductBackupsRetentionTest, ProductImportItemProductLinkingTest

### Community 112 - "Filament\Actions\Action"
Cohesion: 0.15
Nodes (4): DownloadBatchErrorLogAction, ViewProductDeleteBatch, ViewProductImportBatch, ViewProductUpdateBatch

### Community 113 - "UsersTable.php"
Cohesion: 0.11
Nodes (9): ShopLanguagesTable, ShopsTable, BooleanFilterTrait, BooleanTableTrait, CommonTextTableTrait, DateTableTrait, ImageTableTrait, {closure#2}() (+1 more)

### Community 114 - "CreateProductImportBatch.php"
Cohesion: 0.13
Nodes (7): ProductDeleteBatchesStatusEnum, CANCELED, COMPLETED, FAILED, NEW, PARTIAL_FAILED, PROCESSING

### Community 116 - "CategoryFormExternalCategoryIdTest.php"
Cohesion: 0.29
Nodes (4): CategoryFormExternalCategoryIdTest, {closure#1}(), {closure#2}(), {closure#3}()

### Community 118 - "EditProduct"
Cohesion: 0.11
Nodes (3): {closure#3}(), EditProduct, EditProductApiSaveSanitizationTest

### Community 119 - "ManufacturerResource"
Cohesion: 0.13
Nodes (4): ManufacturerResource, CreateManufacturer, ManufacturerForm, ManufacturersTable

### Community 121 - "EditProductAttributeNullLanguagePersistenceTest.php"
Cohesion: 0.25
Nodes (4): {closure#1}(), {closure#2}(), {closure#3}(), EditProductAttributeNullLanguagePersistenceTest

### Community 122 - "ProductExportItemsStatusEnum"
Cohesion: 0.06
Nodes (25): ProductExportItemsStatusEnum, EXPORTED, FAILED, NORMALIZED, PARTIAL_FAILED, PROCESSING, QUEUED, ProductImportBatchesStatusEnum (+17 more)

### Community 123 - ".normalizeHeaderKey"
Cohesion: 0.33
Nodes (3): {closure#21}(), {closure#22}(), {closure#4}()

### Community 124 - "autoload-dev"
Cohesion: 0.67
Nodes (3): autoload-dev, psr-4, Tests\\

### Community 125 - "0001_01_01_000002_create_jobs_table.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 126 - "ProductDeleteBatchesSourceTypeEnum"
Cohesion: 0.33
Nodes (5): ProductDeleteBatchesSourceTypeEnum, ADMIN_PANEL, EXCEL_FILE, GOOGLE_SHEET, LOCAL_PRODUCTS

### Community 129 - "helpers.php"
Cohesion: 0.08
Nodes (20): {closure#11}(), {closure#12}(), {closure#24}(), decode_html_entities(), escape_special_html(), from_json(), get_now_date(), json_decode_throw() (+12 more)

### Community 131 - "0001_01_01_000000_create_users_table.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 143 - "NormalizesSeoSlug"
Cohesion: 0.11
Nodes (9): HasCyrillicTransliterationMaps, NormalizesSeoSlug, DefaultSeoSlugService, DeSeoSlugService, EnSeoSlugService, ProductSeoKeywordService, RuSeoSlugService, UaSeoSlugService (+1 more)

### Community 145 - "AiTranslationService.php"
Cohesion: 0.12
Nodes (4): AttributeDescriptionAiTranslatorService, AttributeNameAiTranslatorService, BrandDescriptionAiTranslatorService, ManufacturerDescriptionAiTranslatorService

### Community 146 - "compilerOptions"
Cohesion: 0.07
Nodes (29): compilerOptions, allowImportingTsExtensions, allowJs, allowSyntheticDefaultImports, baseUrl, declaration, downlevelIteration, esModuleInterop (+21 more)

### Community 149 - "package.json"
Cohesion: 0.07
Nodes (27): author, email, name, devDependencies, concurrently, laravel-vite-plugin, tailwindcss, @tailwindcss/vite (+19 more)

### Community 168 - "CategoryForm.php"
Cohesion: 0.10
Nodes (4): CreateCategory, CategoryForm, {closure#3}(), {closure#7}()

### Community 174 - "AiTranslationService"
Cohesion: 0.11
Nodes (3): AiTranslationService, CategoryNameAiTranslatorService, AiTranslationServiceRoutingTest

### Community 178 - "ProcessProductRestoreBatchJobTest.php"
Cohesion: 0.11
Nodes (13): channel(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#2}(), {closure#3}(), {closure#4}() (+5 more)

### Community 190 - "Filament\Schemas\Schema"
Cohesion: 0.05
Nodes (13): {closure#2}(), {closure#2}(), {closure#2}(), ProductDeleteForm, ProductImportBatchForm, ProductUpdateBatchForm, ShopLanguageForm, ShopLanguagesRelationManager (+5 more)

### Community 193 - "ShopResource"
Cohesion: 0.15
Nodes (3): CreateShop, EditShop, ShopResource

### Community 199 - ".handle"
Cohesion: 0.15
Nodes (6): LogFilamentErrors, SetDefaultLocalePrefix, get_allowed_locales(), {closure#1}(), {closure#2}(), {closure#3}()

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

### Community 248 - "AppServiceProvider.php"
Cohesion: 0.15
Nodes (5): AppServiceProvider, {closure#1}(), {closure#2}(), {closure#3}(), AppServiceProviderTest

### Community 249 - "psr-4"
Cohesion: 0.33
Nodes (6): autoload, files, psr-4, App\\, Database\\Factories\\, Database\\Seeders\\

### Community 258 - "BrandResource"
Cohesion: 0.11
Nodes (5): BrandResource, CreateBrand, ListBrands, BrandForm, BrandsTable

### Community 337 - "2026_02_19_190200_create_brands_tables.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

## Knowledge Gaps
- **76 isolated node(s):** `EXCEL_FILE`, `GOOGLE_SHEET`, `ADMIN_PANEL`, `LOCAL_PRODUCTS`, `NEW` (+71 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 1292 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **112 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Product` connect `Product` to `ProductToAttribute`, `TestCase`, `ProductImportItem`, `ProcessProductUpdateItemJob.php`, `ProductsTable.php`, `{closure#9}`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `Illuminate\Database\Eloquent\Relations\HasMany`, `ProductShopBindingService`, `ProductNameAiTranslatorService`, `ProductBackups`, `ProcessProductExportItemJob`, `ProcessProductExportItemJobShopScopePayloadTest`, `ProcessProductUpdateItemJob`, `ShopLanguage`, `ProductImportItemsRelationManager.php`, `ProcessProductImportBatchJobExcelFullCycleDuplicatesTest.php`, `ProductImportItemsRelationManager`, `ProductRestoreQueueService.php`, `ProcessProductRestoreBatchJobTest`, `ProductImportItemsRestoreFromBackupTest.php`, `ProductShopBindingServiceAttributeTranslationTest.php`, `Illuminate\Database\Schema\Blueprint`, `ProductsTable`, `ProcessCatalogProductRestoreItemJob`, `ProductsTableDeleteQueueTest.php`, `Illuminate\Support\Str`, `ProcessProductShopBindingJob`, `ProcessProductUpdateBatchJob.php`, `ProductShop`, `Shop`, `ProductExportItem`, `ProductPayloadBuilderService.php`, `Category`, `ProcessAttributeNameTranslationJob`, `string_value`, `ProductForm`, `PHPUnit\Framework\TestCase`, `ProductUpdateBatch`, `Illuminate\Database\Eloquent\Relations\BelongsToMany`, `ProcessProductImportBatchJob.php`, `ProcessProductRestoreBatchJobTest.php`, `ProductSearchTablesTest.php`, `ProcessProductDeleteBatchJob`, `ProductForm.php`, `ProcessProductDeleteBatchJob.php`, `AiTranslationHashCacheServicesTest.php`, `ProductsTableLocalUpdateQueueTest.php`, `ProductUpdateQueueService`, `Filament\Tables\Table`, `integer_value`, `ProductSearchTablesTest`, `Illuminate\Database\Eloquent\Model`, `Attribute`, `ProductEditPersistenceService`, `OpenAiTranslatorService`, `Product.php`, `ProductImportItemProductLinkingTest.php`, `ProcessProductUpdateBatchJob`, `ProcessProductExportItemJobFailureTest.php`, `Category.php`, `Illuminate\Support\Collection`, `CreateProduct`, `ProcessProductImportBatchJobExcelFullCycleDuplicatesTest`, `.seedDeleteItem`, `ProductUpdateBatchesStatusEnum`, `ProcessProductImportBatchSeoUrlsLanguagesTest`, `ProcessProductUpdateBatchJobLocalCreateOnMissingTest`, `ProductBatchJobsErrorAuditTest`, `EditProduct`?**
  _High betweenness centrality (0.098) - this node is a cross-community bridge._
- **What connects `EXCEL_FILE`, `GOOGLE_SHEET`, `ADMIN_PANEL` to the rest of the system?**
  _76 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `ProductToAttribute` be split into smaller, more focused modules?**
  _Cohesion score 0.03038815117466803 - nodes in this community are weakly interconnected._
- **Why does `Shop` connect `Shop` to `CatalogEntityShopScopedDuplicationTest.php`, `TestCase`, `ProductImportItem`, `ProcessProductUpdateItemJob.php`, `ProductsTable.php`, `{closure#9}`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `Illuminate\Database\Eloquent\Relations\HasMany`, `ProductShopBindingService`, `AttributesTable.php`, `ProcessProductExportItemJobShopScopePayloadTest`, `ProcessProductExportItemJob`, `ProcessProductUpdateItemJob`, `ShopLanguage`, `ProductImportItemsRelationManager.php`, `ProductImportItemsRelationManager`, `ProductUpdateItem`, `ProductShopBindingServiceAttributeTranslationTest.php`, `ProductDeleteItem`, `Illuminate\Database\Schema\Blueprint`, `ManufacturersTable.php`, `ProcessCatalogProductRestoreItemJob`, `CategoriesTable.php`, `ProductImportBatch`, `ProductShop`, `ProductExportItem`, `CategoryForm.php`, `string_value`, `BrandsTable.php`, `ProductForm`, `ProductUpdateBatch`, `Illuminate\Database\Eloquent\Relations\BelongsToMany`, `ProcessProductImportBatchJob.php`, `InteractsWithShopApiTest`, `ProductForm.php`, `Filament\Tables\Table`, `Filament\Schemas\Schema`, `Illuminate\Database\Eloquent\Model`, `Attribute`, `Product.php`, `ProcessProductExportItemJobFailureTest.php`, `Category.php`, `.seedDeleteItem`?**
  _High betweenness centrality (0.076) - this node is a cross-community bridge._
- **Should `TestCase` be split into smaller, more focused modules?**
  _Cohesion score 0.03942652329749104 - nodes in this community are weakly interconnected._
- **Why does `Category` connect `Category` to `ProductToAttribute`, `CatalogEntityShopScopedDuplicationTest.php`, `CategoryDescriptionAiTranslatorService`, `ProductsTable.php`, `ProductShopBindingService`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `Illuminate\Database\Eloquent\Relations\HasMany`, `ShopLanguage`, `ProductImportItemsRelationManager.php`, `ProcessProductImportBatchJobExcelFullCycleDuplicatesTest.php`, `ProductImportItemsRelationManager`, `ProductShopBindingServiceAttributeTranslationTest.php`, `Illuminate\Database\Schema\Blueprint`, `CategoriesTable.php`, `ProcessProductUpdateBatchJob.php`, `CategoryForm.php`, `ProductPayloadBuilderService.php`, `AiTranslationService`, `ProcessProductImportBatchJob`, `Illuminate\Database\Eloquent\Relations\BelongsToMany`, `ProcessProductImportBatchJob.php`, `ProductSearchTablesTest.php`, `AiTranslationHashCacheServicesTest.php`, `ProductShopBindingServiceExternalMappingsTest.php`, `Filament\Tables\Table`, `integer_value`, `Illuminate\Database\Eloquent\Model`, `Attribute`, `ProductResourceOptionsService.php`, `ProductEditPersistenceService`, `Product.php`, `ProductImportItemProductLinkingTest.php`, `ProcessProductUpdateBatchJob`, `Category.php`, `ProcessProductImportBatchJobCategoryTreeTest`, `Filament\Resources\Pages\ListRecords`, `.parent`, `CategoryFormExternalCategoryIdTest.php`, `EditProduct`?**
  _High betweenness centrality (0.054) - this node is a cross-community bridge._
- **Should `ProductImportItem` be split into smaller, more focused modules?**
  _Cohesion score 0.06463414634146342 - nodes in this community are weakly interconnected._