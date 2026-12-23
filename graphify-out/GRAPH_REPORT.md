# Graph Report - strateg-export-products  (2026-12-23)

## Corpus Check
- 379 files · ~143,906 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 35 file(s) not represented in the graph (top: (none) 19, .xml 9, .neon 5)

## Summary
- 4145 nodes · 10018 edges · 214 communities (97 shown, 117 thin omitted)
- Extraction: 98% EXTRACTED · 2% INFERRED · 0% AMBIGUOUS · INFERRED: 202 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `0d843564`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- ProductToAttribute
- TestCase
- ProductImportItem
- ManufacturerDescription
- Illuminate\Support\Facades\Log
- ProductsTable.php
- ProductShopBindingService
- Illuminate\Database\Eloquent\Model
- Shop
- ProductDeleteResource
- AttributesTable.php
- ProductBackups
- ProcessProductExportItemJob
- ProcessProductUpdateItemJob
- ShopLanguage
- ProductImportItemsRelationManager.php
- ProcessProductImportBatchJobExcelFullCycleDuplicatesTest.php
- ProductImportItemsRelationManager
- ProductRestoreQueueService.php
- ProductUpdateItem
- ShopLanguageResource
- ProductDeleteItem
- Illuminate\Support\Facades\Schema
- Illuminate\Database\Schema\Blueprint
- ProcessProductExportItemJobShopScopePayloadTest.php
- string_value
- ProcessCatalogProductRestoreItemJob
- ProductsTableDeleteQueueTest.php
- CategoriesTable.php
- ProductImportBatch
- ProductShopBindingQueueServiceTest
- Illuminate\Support\Str
- ProcessProductShopBindingJob
- ProductExportItemsStatusEnum
- ProcessProductUpdateBatchJob.php
- ProductShop
- ProcessProductDeleteItemJob
- ProductExportItem
- CategoryDescription
- Category
- ProcessAttributeNameTranslationJob
- ProcessProductUpdateItemJobTest
- Illuminate\Http\Client\Response
- BrandsTable.php
- ProductForm
- CreateProductUpdateBatch
- PHPUnit\Framework\TestCase
- ProcessProductImportBatchJob
- ProductUpdateBatch
- ProductResourceOptionsService
- ProcessProductImportBatchJob.php
- InteractsWithShopApiTest.php
- ProcessProductDeleteBatchJob
- Product
- ProcessProductDeleteBatchJob.php
- AiTranslationHashCacheServicesTest.php
- Illuminate\Database\Capsule\Manager
- ProductUpdateQueueService
- ProductShopBindingServiceExternalMappingsTest.php
- Filament\Tables\Table
- User
- SdkClientGuardTest.php
- integer_value
- ProductImportPayloadTranslationService
- Illuminate\Database\Eloquent\Collection
- ProductBackupRestoreService
- EditProduct.php
- Attribute
- ProductShopBindingQueueService.php
- CreateProductImportBatchGoogleSheetsAsyncTest
- ProductResourceOptionsService.php
- Throwable
- .buildProductsPayloadFromSheetsRowBased
- HelpersTest
- OpenAiTranslatorService
- ProductExportRecoveryService.php
- UserResource
- ProductImportItemProductLinkingTest.php
- ProcessProductUpdateBatchJob
- FakeAiTranslationService
- ProductBatchErrorAuditServiceTest.php
- ProductDeleteBatch
- ProcessProductExportItemJobFailureTest.php
- EditProductExternalProductIdTest.php
- Category.php
- ProductExportRecoveryServiceTest
- Illuminate\Support\Collection
- .buildOptionsByIds
- AttributeResource
- ProcessProductImportBatchJobExcelFullCycleDuplicatesTest
- ProductBackupPayloadRestoreService
- .seedDeleteItem
- CreateProductDelete
- ProcessProductImportBatchJobCategoryTreeTest
- ProductImportBatchesSourceTypeEnum
- ProductExportQueueService
- OpaChirikPanelProvider.php
- ProductUpdateBatchesStatusEnum
- ApiTelegramMessageService
- Filament\Resources\Pages\ListRecords
- ProductUpdateQueueService.php
- .normalizeOrGenerateSeoUrls
- CategoryAttributeDeletionCascadeTest
- ProcessProductImportBatchSeoUrlsLanguagesTest
- ProductBatchErrorAuditServiceTest
- SdkClientGuardTest
- RecoverStaleProductExportsCommand.php
- bootstrap/app.php
- Filament\Actions\Action
- ManufacturersTable.php
- ProductDeleteBatchesStatusEnum
- ProductDeleteItemsStatusEnum
- 2026_02_19_190100_create_manufacturers_tables.php
- CommonTextFormTrait
- EditProduct
- ManufacturerResource
- ProcessProductImportBatchJobAutoBindShopIdTest.php
- EditProductAttributeNullLanguagePersistenceTest.php
- ProductImportBatchesStatusEnum
- .getBrandLabelsByIds
- autoload-dev
- .getAttributeLabelsByIds
- AttributeDescriptionAiTranslatorService
- CategoryNameAiTranslatorService
- helpers.php
- 2026_02_23_124552_add_jsonb_indexes_to_product_delete_items_table.php
- 0001_01_01_000000_create_users_table.php
- ProductExportQueueService.php
- {closure#9}
- BrandNameAiTranslatorService
- ManufacturerNameAiTranslatorService
- .test_it_stops_update_flow_when_backup_request_fails
- 0001_01_01_000001_create_cache_table.php
- ProcessProductExportItemJobShopScopePayloadTest
- ProcessProductRestoreBatchJobTest
- .parent
- NormalizesSeoSlug
- AiTranslationService.php
- compilerOptions
- package.json
- CategoryResource
- CreateProductImportBatch
- AiTranslationService
- Filament\Schemas\Schema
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
- Illuminate\Support\Facades\DB
- psr-4
- Filament\Resources\Pages\CreateRecord
- category-children-browser.blade.php
- category-children-browser-node.blade.php
- vite-env.d.ts
- Controller.php
- 2026_02_19_190200_create_brands_tables.php

## God Nodes (most connected - your core abstractions)
1. `Product` - 235 edges
2. `Shop` - 181 edges
3. `ProductImportItem` - 130 edges
4. `ProductShop` - 130 edges
5. `ProductImportBatch` - 121 edges
6. `ShopLanguage` - 110 edges
7. `Category` - 108 edges
8. `ProcessProductImportBatchJob` - 101 edges
9. `TestCase` - 96 edges
10. `ProductUpdateItem` - 91 edges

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

## Communities (214 total, 117 thin omitted)

### Community 0 - "ProductToAttribute"
Cohesion: 0.04
Nodes (20): {closure#18}(), ProductDiscount, ProductImage, ProductSpecial, ProductToAttribute, {closure#1}(), {closure#11}(), {closure#13}() (+12 more)

### Community 1 - "TestCase"
Cohesion: 0.04
Nodes (37): CategoryFormExternalCategoryIdTest, {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}() (+29 more)

### Community 2 - "ProductImportItem"
Cohesion: 0.05
Nodes (25): {closure#10}(), {closure#11}(), {closure#12}(), {closure#14}(), {closure#21}(), {closure#22}(), {closure#31}(), {closure#33}() (+17 more)

### Community 5 - "ProductsTable.php"
Cohesion: 0.05
Nodes (38): {closure#1}(), {closure#14}(), {closure#15}(), {closure#17}(), {closure#18}(), {closure#20}(), {closure#21}(), {closure#23}() (+30 more)

### Community 6 - "ProductShopBindingService"
Cohesion: 0.06
Nodes (8): {closure#20}(), AttributeDescription, ProductDescription, {closure#12}(), {closure#26}(), {closure#4}(), ProductShopBindingService, ProductShopBindingServiceAttributeTranslationTest

### Community 7 - "Illuminate\Database\Eloquent\Model"
Cohesion: 0.03
Nodes (12): {closure#2}(), CreateShopLanguage, AttributeShop, BrandShop, CategoryProduct, {closure#1}(), CategoryShop, ManufacturerShop (+4 more)

### Community 8 - "Shop"
Cohesion: 0.07
Nodes (8): {closure#16}(), {closure#51}(), {closure#53}(), {closure#55}(), {closure#57}(), {closure#59}(), Shop, ProductShopReadModelTest

### Community 9 - "ProductDeleteResource"
Cohesion: 0.17
Nodes (4): ProductDeleteResource, {closure#6}(), {closure#7}(), ProductDeletesTable

### Community 10 - "AttributesTable.php"
Cohesion: 0.12
Nodes (11): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+3 more)

### Community 11 - "ProductBackups"
Cohesion: 0.07
Nodes (6): ProductBackups, ProductImportItemsRestoreFromBackupTest, channel(), ProductBackupsRetentionTest, channel(), ProductBackupRestoreServiceUnusedSelectionTest

### Community 12 - "ProcessProductExportItemJob"
Cohesion: 0.14
Nodes (3): ProcessProductExportItemJob, array_value(), ProcessProductExportItemJobFailureTest

### Community 15 - "ShopLanguage"
Cohesion: 0.06
Nodes (17): {closure#16}(), SeoUrl, ShopLanguage, {closure#1}(), {closure#16}(), ProductEditStateBuilderService, {closure#11}(), {closure#14}() (+9 more)

### Community 16 - "ProductImportItemsRelationManager.php"
Cohesion: 0.03
Nodes (20): {closure#1}(), {closure#112}(), {closure#24}(), {closure#37}(), {closure#38}(), {closure#63}(), {closure#70}(), {closure#74}() (+12 more)

### Community 17 - "ProcessProductImportBatchJobExcelFullCycleDuplicatesTest.php"
Cohesion: 0.07
Nodes (21): {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#17}() (+13 more)

### Community 18 - "ProductImportItemsRelationManager"
Cohesion: 0.05
Nodes (14): {closure#108}(), {closure#23}(), {closure#40}(), {closure#41}(), {closure#42}(), {closure#43}(), {closure#44}(), {closure#45}() (+6 more)

### Community 19 - "ProductRestoreQueueService.php"
Cohesion: 0.09
Nodes (11): ProcessCatalogProductRestoreBatchJob, ProcessProductRestoreBatchJob, {closure#2}(), {closure#5}(), ProductRestoreQueueService, {closure#1}(), {closure#2}(), {closure#3}() (+3 more)

### Community 20 - "ProductUpdateItem"
Cohesion: 0.04
Nodes (36): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#16}(), {closure#17}(), {closure#18}(), {closure#19}() (+28 more)

### Community 21 - "ShopLanguageResource"
Cohesion: 0.14
Nodes (4): EditShopLanguage, ListShopLanguages, CommonTrait, ShopLanguageResource

### Community 23 - "ProductDeleteItem"
Cohesion: 0.12
Nodes (14): {closure#1}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#3}(), {closure#4}(), {closure#5}() (+6 more)

### Community 24 - "Illuminate\Support\Facades\Schema"
Cohesion: 0.02
Nodes (33): {closure#1}(), {closure#2}(), {closure#1}(), {closure#1}(), {closure#1}(), {closure#1}(), {closure#2}(), {closure#1}() (+25 more)

### Community 25 - "Illuminate\Database\Schema\Blueprint"
Cohesion: 0.03
Nodes (99): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}() (+91 more)

### Community 26 - "ProcessProductExportItemJobShopScopePayloadTest.php"
Cohesion: 0.07
Nodes (24): {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#17}() (+16 more)

### Community 27 - "string_value"
Cohesion: 0.10
Nodes (6): {closure#1}(), {closure#3}(), {closure#5}(), {closure#7}(), {closure#8}(), string_value()

### Community 29 - "ProductsTableDeleteQueueTest.php"
Cohesion: 0.09
Nodes (3): channel(), ProductsTableDeleteQueueTest, setUser()

### Community 30 - "CategoriesTable.php"
Cohesion: 0.08
Nodes (16): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}() (+8 more)

### Community 31 - "ProductImportBatch"
Cohesion: 0.07
Nodes (17): {closure#2}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}() (+9 more)

### Community 34 - "ProcessProductShopBindingJob"
Cohesion: 0.13
Nodes (4): ProcessProductShopBindingJob, channel(), ProcessProductShopBindingJobLoggingTest, ProcessProductShopBindingJobTest

### Community 35 - "ProductExportItemsStatusEnum"
Cohesion: 0.09
Nodes (17): ProductExportItemsStatusEnum, EXPORTED, FAILED, NORMALIZED, PARTIAL_FAILED, PROCESSING, QUEUED, {closure#1}() (+9 more)

### Community 37 - "ProductShop"
Cohesion: 0.06
Nodes (12): {closure#41}(), {closure#45}(), {closure#69}(), {closure#76}(), {closure#13}(), {closure#20}(), {closure#36}(), {closure#52}() (+4 more)

### Community 39 - "ProductExportItem"
Cohesion: 0.11
Nodes (5): {closure#1}(), ProductExportItem, {closure#1}(), ProductExportBatchStatusService, ProductExportQueueServiceTest

### Community 40 - "CategoryDescription"
Cohesion: 0.07
Nodes (12): CategoryDescription, {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#17}(), {closure#2}(), {closure#20}() (+4 more)

### Community 41 - "Category"
Cohesion: 0.07
Nodes (4): {closure#16}(), Category, SeoUrlRelationTrait, ModelReadMethodsTest

### Community 44 - "Illuminate\Http\Client\Response"
Cohesion: 0.12
Nodes (9): {closure#1}(), {closure#1}(), {closure#2}(), {closure#2}(), {closure#1}(), {closure#2}(), {closure#1}(), InteractsWithShopApi (+1 more)

### Community 45 - "BrandsTable.php"
Cohesion: 0.07
Nodes (16): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+8 more)

### Community 48 - "PHPUnit\Framework\TestCase"
Cohesion: 0.20
Nodes (4): EditProductImmutableFieldsTest, ProductFormImmutableFieldsTest, ExampleTest, ProductUpdateItemsNoInlineEditTest

### Community 50 - "ProductUpdateBatch"
Cohesion: 0.08
Nodes (13): {closure#2}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}(), {closure#8}() (+5 more)

### Community 53 - "InteractsWithShopApiTest.php"
Cohesion: 0.16
Nodes (8): {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), dateTime(), InteractsWithShopApiTest, isOpenCart(), send()

### Community 56 - "Product"
Cohesion: 0.03
Nodes (25): {closure#1}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#17}(), {closure#18}(), {closure#19}(), {closure#2}() (+17 more)

### Community 62 - "Filament\Tables\Table"
Cohesion: 0.08
Nodes (13): AdminNavigationGroupEnum, Catalog, ProductManagement, Shops, Users, ProductResource, {closure#7}(), ProductUpdateBatchResource (+5 more)

### Community 63 - "User"
Cohesion: 0.07
Nodes (6): {closure#1}(), User, UserFactory, DatabaseSeeder, BatchErrorLogDownloadTest, ViewProductImportBatchItemsPageTest

### Community 64 - "SdkClientGuardTest.php"
Cohesion: 0.15
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 65 - "integer_value"
Cohesion: 0.07
Nodes (11): {closure#1}(), {closure#1}(), {closure#10}(), {closure#2}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#8}() (+3 more)

### Community 67 - "Illuminate\Database\Eloquent\Collection"
Cohesion: 0.12
Nodes (6): {closure#20}(), {closure#52}(), {closure#54}(), {closure#56}(), {closure#58}(), {closure#60}()

### Community 70 - "Attribute"
Cohesion: 0.04
Nodes (15): Attribute, {closure#1}(), {closure#2}(), Brand, {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}() (+7 more)

### Community 73 - "ProductResourceOptionsService.php"
Cohesion: 0.06
Nodes (4): {closure#13}(), {closure#14}(), {closure#15}(), {closure#19}()

### Community 75 - ".buildProductsPayloadFromSheetsRowBased"
Cohesion: 0.17
Nodes (3): {closure#21}(), {closure#22}(), {closure#4}()

### Community 76 - "HelpersTest"
Cohesion: 0.11
Nodes (10): {closure#1}(), {closure#2}(), clear_telephone(), normalize_array_payload(), normalize_positive_int_list(), parse_telephone(), string_to_array(), trim_strs_in_arr() (+2 more)

### Community 77 - "OpenAiTranslatorService"
Cohesion: 0.15
Nodes (4): OpenAiTranslatorService, OpenAiRateLimiterService, ProductDescriptionAiTranslatorService, ProductNameAiTranslatorService

### Community 78 - "ProductExportRecoveryService.php"
Cohesion: 0.31
Nodes (3): {closure#1}(), {closure#2}(), ProductExportRecoveryService

### Community 79 - "UserResource"
Cohesion: 0.15
Nodes (3): CreateUser, EditUser, UserResource

### Community 81 - "ProcessProductUpdateBatchJob"
Cohesion: 0.09
Nodes (4): {closure#1}(), ProcessProductUpdateBatchJob, ProcessProductUpdateBatchJobLocalCreateOnMissingTest, ProductUpdateInstructionsLogicTest

### Community 83 - "ProductBatchErrorAuditServiceTest.php"
Cohesion: 0.12
Nodes (4): {closure#1}(), {closure#2}(), {closure#3}(), TestIsolationGuardTest

### Community 84 - "ProductDeleteBatch"
Cohesion: 0.11
Nodes (5): {closure#1}(), {closure#2}(), {closure#2}(), ProductDeleteBatch, ProductBatchJobsErrorAuditTest

### Community 85 - "ProcessProductExportItemJobFailureTest.php"
Cohesion: 0.05
Nodes (50): {closure#1}(), {closure#1}(), {closure#10}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+42 more)

### Community 87 - "Category.php"
Cohesion: 0.24
Nodes (6): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}()

### Community 89 - "Illuminate\Support\Collection"
Cohesion: 0.13
Nodes (10): {closure#15}(), {closure#16}(), {closure#20}(), {closure#24}(), {closure#27}(), {closure#10}(), {closure#13}(), {closure#1}() (+2 more)

### Community 90 - ".buildOptionsByIds"
Cohesion: 0.29
Nodes (4): {closure#1}(), {closure#3}(), {closure#5}(), {closure#9}()

### Community 91 - "AttributeResource"
Cohesion: 0.07
Nodes (7): AttributeResource, CreateAttribute, EditAttribute, ListAttributes, AttributeForm, AttributesTable, EditPageTrait

### Community 97 - "ProductImportBatchesSourceTypeEnum"
Cohesion: 0.13
Nodes (9): ProductImportBatchesSourceTypeEnum, ADMIN_PANEL, CSV_FILE, EXCEL_FILE, GOOGLE_SHEET, {closure#1}(), {closure#1}(), {closure#1}() (+1 more)

### Community 101 - "ProductUpdateBatchesStatusEnum"
Cohesion: 0.09
Nodes (14): ProductUpdateBatchesStatusEnum, CANCELED, COMPLETED, FAILED, NEW, PARTIAL_FAILED, PROCESSING, ProductUpdateItemsStatusEnum (+6 more)

### Community 103 - "Filament\Resources\Pages\ListRecords"
Cohesion: 0.06
Nodes (7): ListBrands, ListProducts, ListProductDeletes, ListProductImportBatches, ProductImportBatchResource, ListShops, ListUsers

### Community 104 - "ProductUpdateQueueService.php"
Cohesion: 0.13
Nodes (3): ListProductUpdateBatches, {closure#3}(), UpdateInstructionsImmutableFieldsTest

### Community 111 - "bootstrap/app.php"
Cohesion: 0.38
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 112 - "Filament\Actions\Action"
Cohesion: 0.20
Nodes (3): DownloadBatchErrorLogAction, ViewProductDeleteBatch, ViewProductImportBatch

### Community 113 - "ManufacturersTable.php"
Cohesion: 0.06
Nodes (18): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+10 more)

### Community 114 - "ProductDeleteBatchesStatusEnum"
Cohesion: 0.08
Nodes (18): ProductDeleteBatchesSourceTypeEnum, ADMIN_PANEL, EXCEL_FILE, GOOGLE_SHEET, LOCAL_PRODUCTS, ProductDeleteBatchesStatusEnum, CANCELED, COMPLETED (+10 more)

### Community 115 - "ProductDeleteItemsStatusEnum"
Cohesion: 0.33
Nodes (5): ProductDeleteItemsStatusEnum, DELETED, FAILED, NEW, PROCESSING

### Community 116 - "2026_02_19_190100_create_manufacturers_tables.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 117 - "CommonTextFormTrait"
Cohesion: 0.07
Nodes (9): ProductDeleteItemsRelationManager, ShopLanguagesTable, ShopLanguagesRelationManager, ShopForm, CommonTextFormTrait, DateFormTrait, ImageFormTrait, ToggleCheckboxFormTrait (+1 more)

### Community 118 - "EditProduct"
Cohesion: 0.11
Nodes (3): {closure#3}(), EditProduct, EditProductApiSaveSanitizationTest

### Community 119 - "ManufacturerResource"
Cohesion: 0.10
Nodes (6): ManufacturerResource, CreateManufacturer, EditManufacturer, ListManufacturers, ManufacturerForm, ManufacturersTable

### Community 121 - "EditProductAttributeNullLanguagePersistenceTest.php"
Cohesion: 0.25
Nodes (4): {closure#1}(), {closure#2}(), {closure#3}(), EditProductAttributeNullLanguagePersistenceTest

### Community 122 - "ProductImportBatchesStatusEnum"
Cohesion: 0.05
Nodes (28): ProductImportBatchesStatusEnum, CANCELED, COMPLETED, FAILED, NEW, PARTIAL_FAILED, PROCESSING, ProductImportItemsStatusEnum (+20 more)

### Community 124 - "autoload-dev"
Cohesion: 0.67
Nodes (3): autoload-dev, psr-4, Tests\\

### Community 129 - "helpers.php"
Cohesion: 0.08
Nodes (20): {closure#11}(), {closure#12}(), {closure#24}(), decode_html_entities(), escape_special_html(), from_json(), get_now_date(), json_decode_throw() (+12 more)

### Community 131 - "0001_01_01_000000_create_users_table.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 140 - ".parent"
Cohesion: 0.11
Nodes (3): ManufacturerDescriptionAiTranslatorService, channel(), ProductSearchTablesTest

### Community 143 - "NormalizesSeoSlug"
Cohesion: 0.11
Nodes (9): HasCyrillicTransliterationMaps, NormalizesSeoSlug, DefaultSeoSlugService, DeSeoSlugService, EnSeoSlugService, ProductSeoKeywordService, RuSeoSlugService, UaSeoSlugService (+1 more)

### Community 145 - "AiTranslationService.php"
Cohesion: 0.15
Nodes (3): AttributeNameAiTranslatorService, CategoryDescriptionAiTranslatorService, ProductAttributeTextAiTranslatorService

### Community 146 - "compilerOptions"
Cohesion: 0.07
Nodes (29): compilerOptions, allowImportingTsExtensions, allowJs, allowSyntheticDefaultImports, baseUrl, declaration, downlevelIteration, esModuleInterop (+21 more)

### Community 149 - "package.json"
Cohesion: 0.07
Nodes (27): author, email, name, devDependencies, concurrently, laravel-vite-plugin, tailwindcss, @tailwindcss/vite (+19 more)

### Community 168 - "CategoryResource"
Cohesion: 0.06
Nodes (8): CategoryResource, CreateCategory, EditCategory, {closure#5}(), {closure#6}(), ListCategories, CategoryForm, CategoriesTable

### Community 174 - "AiTranslationService"
Cohesion: 0.11
Nodes (3): AiTranslationService, BrandDescriptionAiTranslatorService, AiTranslationServiceRoutingTest

### Community 190 - "Filament\Schemas\Schema"
Cohesion: 0.05
Nodes (9): {closure#2}(), {closure#2}(), {closure#3}(), {closure#7}(), {closure#2}(), ProductDeleteForm, ProductImportBatchForm, ProductUpdateBatchForm (+1 more)

### Community 199 - ".handle"
Cohesion: 0.22
Nodes (3): LogFilamentErrors, SetDefaultLocalePrefix, get_allowed_locales()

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

### Community 248 - "Illuminate\Support\Facades\DB"
Cohesion: 0.15
Nodes (5): AppServiceProvider, {closure#1}(), {closure#2}(), {closure#3}(), AppServiceProviderTest

### Community 249 - "psr-4"
Cohesion: 0.33
Nodes (6): autoload, files, psr-4, App\\, Database\\Factories\\, Database\\Seeders\\

### Community 258 - "Filament\Resources\Pages\CreateRecord"
Cohesion: 0.07
Nodes (7): BrandResource, CreateBrand, EditBrand, BrandForm, BrandsTable, CreateShop, EditShop

### Community 337 - "2026_02_19_190200_create_brands_tables.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

## Knowledge Gaps
- **76 isolated node(s):** `EXCEL_FILE`, `GOOGLE_SHEET`, `ADMIN_PANEL`, `LOCAL_PRODUCTS`, `NEW` (+71 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 1291 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **117 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Product` connect `Product` to `ProductToAttribute`, `TestCase`, `ProductImportItem`, `ManufacturerDescription`, `Illuminate\Support\Facades\Log`, `ProductsTable.php`, `{closure#9}`, `Illuminate\Database\Eloquent\Model`, `ProductShopBindingService`, `.test_it_stops_update_flow_when_backup_request_fails`, `ProcessProductExportItemJobShopScopePayloadTest`, `ProcessProductRestoreBatchJobTest`, `ProcessProductExportItemJob`, `ProductImportItemsRestoreFromBackupTest.php`, `ProcessProductUpdateItemJob`, `ShopLanguage`, `ProductImportItemsRelationManager.php`, `AiTranslationService.php`, `ProductImportItemsRelationManager`, `ProductRestoreQueueService.php`, `ProcessProductImportBatchJobExcelFullCycleDuplicatesTest.php`, `.parent`, `ProductShopBindingServiceAttributeTranslationTest.php`, `Illuminate\Database\Schema\Blueprint`, `ProcessProductExportItemJobShopScopePayloadTest.php`, `ProcessCatalogProductRestoreItemJob`, `ProductsTableDeleteQueueTest.php`, `Illuminate\Support\Str`, `ProductExportItemsStatusEnum`, `ProcessProductUpdateBatchJob.php`, `ProductShop`, `ProcessProductDeleteItemJob`, `CategoryDescription`, `Category`, `ProcessAttributeNameTranslationJob`, `ProcessProductUpdateItemJobTest`, `ProductForm`, `PHPUnit\Framework\TestCase`, `ProductUpdateBatch`, `ProcessProductImportBatchJob.php`, `ProductSearchTablesTest.php`, `ProcessProductDeleteBatchJob`, `ProductBackups`, `ProcessProductDeleteBatchJob.php`, `AiTranslationHashCacheServicesTest.php`, `Illuminate\Database\Capsule\Manager`, `ProductUpdateQueueService`, `Filament\Tables\Table`, `ProductBackupRestoreService`, `EditProduct.php`, `Attribute`, `ProductEditPersistenceService`, `OpenAiTranslatorService`, `ProductImportItemProductLinkingTest.php`, `ProcessProductUpdateBatchJob`, `ProductDeleteBatch`, `ProcessProductExportItemJobFailureTest.php`, `Category.php`, `CreateProduct`, `ProcessProductImportBatchJobExcelFullCycleDuplicatesTest`, `ProductBackupPayloadRestoreService`, `.seedDeleteItem`, `ProductExportItem.php`, `ProductUpdateBatchesStatusEnum`, `ProductUpdateQueueService.php`, `ProcessProductImportBatchSeoUrlsLanguagesTest`, `EditProduct`, `ProductImportBatchesStatusEnum`?**
  _High betweenness centrality (0.089) - this node is a cross-community bridge._
- **What connects `EXCEL_FILE`, `GOOGLE_SHEET`, `ADMIN_PANEL` to the rest of the system?**
  _76 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `ProductToAttribute` be split into smaller, more focused modules?**
  _Cohesion score 0.043557168784029036 - nodes in this community are weakly interconnected._
- **Why does `Shop` connect `Shop` to `CatalogEntityShopScopedDuplicationTest.php`, `TestCase`, `ProductImportItem`, `ManufacturerDescription`, `Illuminate\Support\Facades\Log`, `ProductsTable.php`, `{closure#9}`, `Illuminate\Database\Eloquent\Model`, `ProductShopBindingService`, `.test_it_stops_update_flow_when_backup_request_fails`, `AttributesTable.php`, `ProcessProductExportItemJobShopScopePayloadTest`, `ProcessProductExportItemJob`, `ProcessProductUpdateItemJob`, `ShopLanguage`, `ProductImportItemsRelationManager.php`, `ProductImportItemsRelationManager`, `ProductUpdateItem`, `ProductShopBindingServiceAttributeTranslationTest.php`, `ProductDeleteItem`, `Illuminate\Database\Schema\Blueprint`, `ProcessProductExportItemJobShopScopePayloadTest.php`, `string_value`, `ProcessCatalogProductRestoreItemJob`, `CategoriesTable.php`, `ProductImportBatch`, `Illuminate\Support\Str`, `ProductExportItemsStatusEnum`, `ProductShop`, `ProcessProductDeleteItemJob`, `ProcessProductUpdateItemJobTest`, `Illuminate\Http\Client\Response`, `BrandsTable.php`, `ProductForm`, `ProductUpdateBatch`, `ProcessProductImportBatchJob.php`, `InteractsWithShopApiTest.php`, `Product`, `Filament\Tables\Table`, `Filament\Schemas\Schema`, `Attribute`, `ProcessProductExportItemJobFailureTest.php`, `Category.php`, `.seedDeleteItem`, `ManufacturersTable.php`, `CommonTextFormTrait`, `ProductImportBatchesStatusEnum`?**
  _High betweenness centrality (0.079) - this node is a cross-community bridge._
- **Should `TestCase` be split into smaller, more focused modules?**
  _Cohesion score 0.03682983682983683 - nodes in this community are weakly interconnected._
- **Why does `Category` connect `Category` to `ProductToAttribute`, `TestCase`, `CatalogEntityShopScopedDuplicationTest.php`, `ManufacturerDescription`, `ProductsTable.php`, `ProductShopBindingService`, `Illuminate\Database\Eloquent\Model`, `Shop`, `.parent`, `ShopLanguage`, `ProductImportItemsRelationManager.php`, `AiTranslationService.php`, `ProductImportItemsRelationManager`, `ProcessProductImportBatchJobExcelFullCycleDuplicatesTest.php`, `ProductShopBindingServiceAttributeTranslationTest.php`, `Illuminate\Database\Schema\Blueprint`, `CategoriesTable.php`, `ProcessProductUpdateBatchJob.php`, `CategoryResource`, `CategoryDescription`, `ProcessProductImportBatchJob`, `ProcessProductImportBatchJob.php`, `ProductSearchTablesTest.php`, `AiTranslationHashCacheServicesTest.php`, `ProductShopBindingServiceExternalMappingsTest.php`, `Filament\Tables\Table`, `Filament\Schemas\Schema`, `integer_value`, `EditProduct.php`, `Attribute`, `ProductResourceOptionsService.php`, `ProductEditPersistenceService`, `ProductImportItemProductLinkingTest.php`, `Category.php`, `.buildOptionsByIds`, `ProductBackupPayloadRestoreService`, `ProcessProductImportBatchJobCategoryTreeTest`, `CategoryAttributeDeletionCascadeTest`, `EditProduct`, `CategoryNameAiTranslatorService`?**
  _High betweenness centrality (0.059) - this node is a cross-community bridge._
- **Should `ProductImportItem` be split into smaller, more focused modules?**
  _Cohesion score 0.05429864253393665 - nodes in this community are weakly interconnected._