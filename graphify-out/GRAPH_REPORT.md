# Graph Report - strateg-export-products  (2026-12-23)

## Corpus Check
- 375 files · ~141,625 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 35 file(s) not represented in the graph (top: (none) 19, .xml 9, .neon 5)

## Summary
- 4099 nodes · 9787 edges · 199 communities (97 shown, 102 thin omitted)
- Extraction: 98% EXTRACTED · 2% INFERRED · 0% AMBIGUOUS · INFERRED: 158 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `30b0c31e`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- ProductToAttribute
- TestCase
- ProductImportItemProductLinkingTest.php
- ProductsTable.php
- ProcessProductUpdateItemJob.php
- Category.php
- ProductShopBindingService
- Illuminate\Database\Eloquent\Relations\BelongsTo
- Manufacturer
- CatalogEntityShopScopedDuplicationTest.php
- ProductImportItem
- ProductBackups
- ProcessProductExportItemJob
- ProcessProductUpdateItemJob
- ShopLanguage
- ProductImportItemsRelationManager.php
- ProcessProductImportBatchJobExcelFullCycleDuplicatesTest.php
- ProductImportItemsRelationManager
- ProductUpdateBatchesStatusEnum
- ProductUpdateItem
- ProcessCatalogProductRestoreBatchJobTest.php
- ProductDeleteItem
- Illuminate\Support\Facades\Schema
- Illuminate\Database\Schema\Blueprint
- CategoryProduct
- AttributesTable.php
- ProcessCatalogProductRestoreItemJob
- ProductsTableDeleteQueueTest.php
- CategoriesTable.php
- ProductImportBatch
- ManufacturersTable.php
- AttributeResource
- ProcessProductShopBindingJob
- Filament\Forms\Components\Select
- ProcessProductUpdateBatchJob.php
- ProductShop
- Shop
- ProductExportItem
- ProductPayloadBuilderService.php
- Category
- ProductsTable
- ProductResourceOptionsService
- Illuminate\Http\Client\Response
- Illuminate\Database\Eloquent\Collection
- ProductForm
- CreateProductUpdateBatch
- ProductExportItemsStatusEnum
- ProcessProductImportBatchJob
- ProductUpdateBatch
- ShopResource
- ProcessProductImportBatchJob.php
- Filament\Forms\Components\DateTimePicker
- ProductSearchTablesTest.php
- ProcessProductDeleteBatchJob
- Product
- Illuminate\Support\Str
- AiTranslationHashCacheServicesTest.php
- Illuminate\Database\Capsule\Manager
- ProductUpdateQueueService
- Filament\Tables\Table
- User
- SdkClientGuardTest.php
- ShopLanguage.php
- ProductDeleteResource
- Attribute
- Filament\Resources\Pages\EditRecord
- BrandsTable.php
- Illuminate\Support\Collection
- CreateProductImportBatchGoogleSheetsAsyncTest
- ProductResourceOptionsService.php
- Throwable
- PHPUnit\Framework\TestCase
- OpenAiTranslatorService
- string_value
- .getBrandLabelsByIds
- Illuminate\Database\Eloquent\Model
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
- .test_it_queues_only_products_with_valid_external_backups_and_creates_failed_items_for_others
- ProductDeleteBatchesStatusEnum
- EditProductAttributeNullLanguagePersistenceTest.php
- 0001_01_01_000002_create_jobs_table.php
- OpaChirikPanelProvider.php
- CreateProductDelete
- ProductAttributeTextAiTranslatorService
- 2025_12_04_215352_add_jsonb_indexes_to_product_import_items_table.php
- Filament\Resources\Pages\ListRecords
- ProcessProductExportItemJobShopScopePayloadTest
- ProcessProductImportBatchSeoUrlsLanguagesTest
- ProductBatchErrorAuditServiceTest
- ListProductUpdateBatches
- ProductExportRecoveryService.php
- .normalizeHeaderKey
- ProductImportBatchResource
- UsersTable.php
- ProductBatchJobsErrorAuditTest
- BrandNameAiTranslatorService
- EditProduct
- ProcessProductImportBatchJobAutoBindShopIdTest.php
- ProductImportBatchesStatusEnum
- autoload-dev
- helpers.php
- CategoryDescriptionAiTranslatorService
- 0001_01_01_000000_create_users_table.php
- 2026_02_23_124552_add_jsonb_indexes_to_product_delete_items_table.php
- .parent
- ProductNameAiTranslatorService
- NormalizesSeoSlug
- compilerOptions
- package.json
- SingleProductExportToShopOneLiveTest.php
- CategoryResource
- CreateProductImportBatch
- AiTranslationService
- ProcessProductRestoreBatchJobTest.php
- Filament\Schemas\Schema
- UserResource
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
6. `Category` - 108 edges
7. `ShopLanguage` - 108 edges
8. `ProcessProductImportBatchJob` - 101 edges
9. `TestCase` - 88 edges
10. `ProductUpdateItem` - 87 edges

## Surprising Connections (you probably didn't know these)
- `{closure#1}()` --calls--> `integer_value()`  [INFERRED]
  app-code/app/app/Models/Categories/CategoryProduct.php → app-code/app/app/Supports/helpers.php
- `{closure#5}()` --calls--> `integer_value()`  [INFERRED]
  app-code/app/app/Models/Products/ProductBackups.php → app-code/app/app/Supports/helpers.php
- `{closure#1}()` --calls--> `string_value()`  [INFERRED]
  app-code/app/app/Models/Shops/Shop.php → app-code/app/app/Supports/helpers.php
- `{closure#5}()` --calls--> `string_value()`  [INFERRED]
  app-code/app/app/Models/Shops/Shop.php → app-code/app/app/Supports/helpers.php
- `{closure#6}()` --calls--> `string_value()`  [INFERRED]
  app-code/app/app/Models/Shops/ShopLanguage.php → app-code/app/app/Supports/helpers.php

## Import Cycles
- None detected.

## Communities (199 total, 102 thin omitted)

### Community 0 - "ProductToAttribute"
Cohesion: 0.05
Nodes (20): {closure#18}(), ProductDiscount, ProductImage, ProductToAttribute, {closure#18}(), {closure#1}(), {closure#11}(), {closure#12}() (+12 more)

### Community 1 - "TestCase"
Cohesion: 0.04
Nodes (21): CategoryFormExternalCategoryIdTest, {closure#1}(), {closure#2}(), {closure#3}(), ExampleTest, OpaChirikPanelLoginPageLoadsTest, {closure#1}(), ViewProductImportBatchItemsPageTest (+13 more)

### Community 3 - "ProductsTable.php"
Cohesion: 0.06
Nodes (33): {closure#1}(), {closure#14}(), {closure#15}(), {closure#17}(), {closure#18}(), {closure#20}(), {closure#21}(), {closure#23}() (+25 more)

### Community 4 - "ProcessProductUpdateItemJob.php"
Cohesion: 0.10
Nodes (4): ProcessCatalogProductRestoreBatchJob, ProcessCategoryNameTranslationJob, ProcessProductRestoreBatchJob, ProcessProductTranslationJob

### Community 5 - "Category.php"
Cohesion: 0.24
Nodes (6): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}()

### Community 7 - "Illuminate\Database\Eloquent\Relations\BelongsTo"
Cohesion: 0.04
Nodes (7): {closure#2}(), AttributeShop, BrandShop, CategoryShop, ManufacturerShop, {closure#1}(), {closure#5}()

### Community 8 - "Manufacturer"
Cohesion: 0.03
Nodes (12): {closure#1}(), {closure#2}(), Brand, {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}(), Manufacturer (+4 more)

### Community 10 - "ProductImportItem"
Cohesion: 0.07
Nodes (23): {closure#10}(), {closure#11}(), {closure#12}(), {closure#14}(), {closure#21}(), {closure#22}(), {closure#31}(), {closure#33}() (+15 more)

### Community 11 - "ProductBackups"
Cohesion: 0.06
Nodes (7): ProductBackups, normalize_array_payload(), ProductBackupRestoreService, ProcessProductUpdateItemJobBackupFlowTest, ProductImportItemsRestoreFromBackupTest, ProductBackupsRetentionTest, ProductBackupRestoreServiceUnusedSelectionTest

### Community 14 - "ProcessProductUpdateItemJob"
Cohesion: 0.08
Nodes (9): ProcessProductUpdateItemJob, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}() (+1 more)

### Community 15 - "ShopLanguage"
Cohesion: 0.06
Nodes (18): {closure#16}(), SeoUrl, ShopLanguage, {closure#1}(), {closure#16}(), ProductEditStateBuilderService, {closure#11}(), {closure#14}() (+10 more)

### Community 16 - "ProductImportItemsRelationManager.php"
Cohesion: 0.03
Nodes (20): {closure#1}(), {closure#112}(), {closure#24}(), {closure#37}(), {closure#38}(), {closure#63}(), {closure#70}(), {closure#74}() (+12 more)

### Community 17 - "ProcessProductImportBatchJobExcelFullCycleDuplicatesTest.php"
Cohesion: 0.05
Nodes (29): ProductImportBatchesSourceTypeEnum, ADMIN_PANEL, CSV_FILE, EXCEL_FILE, GOOGLE_SHEET, {closure#10}(), {closure#11}(), {closure#12}() (+21 more)

### Community 18 - "ProductImportItemsRelationManager"
Cohesion: 0.05
Nodes (14): {closure#108}(), {closure#23}(), {closure#40}(), {closure#41}(), {closure#42}(), {closure#43}(), {closure#44}(), {closure#45}() (+6 more)

### Community 19 - "ProductUpdateBatchesStatusEnum"
Cohesion: 0.10
Nodes (10): ProductUpdateBatchesStatusEnum, CANCELED, COMPLETED, FAILED, NEW, PARTIAL_FAILED, PROCESSING, {closure#2}() (+2 more)

### Community 20 - "ProductUpdateItem"
Cohesion: 0.04
Nodes (36): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#16}(), {closure#17}(), {closure#18}(), {closure#19}() (+28 more)

### Community 21 - "ProcessCatalogProductRestoreBatchJobTest.php"
Cohesion: 0.07
Nodes (21): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}() (+13 more)

### Community 23 - "ProductDeleteItem"
Cohesion: 0.11
Nodes (15): {closure#1}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#3}(), {closure#4}(), {closure#5}() (+7 more)

### Community 24 - "Illuminate\Support\Facades\Schema"
Cohesion: 0.02
Nodes (33): {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}(), {closure#1}(), {closure#1}(), {closure#1}(), {closure#1}() (+25 more)

### Community 25 - "Illuminate\Database\Schema\Blueprint"
Cohesion: 0.03
Nodes (107): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}(), {closure#10}() (+99 more)

### Community 26 - "CategoryProduct"
Cohesion: 0.09
Nodes (5): CategoryProduct, {closure#1}(), ProductToManufacturerBrand, {closure#8}(), ProductShopBindingServiceExternalMappingsTest

### Community 27 - "AttributesTable.php"
Cohesion: 0.08
Nodes (14): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+6 more)

### Community 29 - "ProductsTableDeleteQueueTest.php"
Cohesion: 0.09
Nodes (3): channel(), ProductsTableDeleteQueueTest, setUser()

### Community 30 - "CategoriesTable.php"
Cohesion: 0.08
Nodes (16): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}() (+8 more)

### Community 31 - "ProductImportBatch"
Cohesion: 0.07
Nodes (17): {closure#2}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}() (+9 more)

### Community 32 - "ManufacturersTable.php"
Cohesion: 0.12
Nodes (11): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+3 more)

### Community 34 - "ProcessProductShopBindingJob"
Cohesion: 0.12
Nodes (4): ProcessProductShopBindingJob, channel(), ProcessProductShopBindingJobLoggingTest, ProcessProductShopBindingJobTest

### Community 35 - "Filament\Forms\Components\Select"
Cohesion: 0.07
Nodes (9): ProductDeleteItemsRelationManager, ShopLanguageForm, ShopLanguagesTable, ShopLanguagesRelationManager, ShopForm, CommonTextFormTrait, ImageFormTrait, ToggleCheckboxFormTrait (+1 more)

### Community 36 - "ProcessProductUpdateBatchJob.php"
Cohesion: 0.06
Nodes (9): ProductUpdateItemsStatusEnum, FAILED, NEW, NORMALIZED, NOT_QUEUED, PROCESSING, SUCCESSED, {closure#1}() (+1 more)

### Community 37 - "ProductShop"
Cohesion: 0.05
Nodes (13): {closure#41}(), {closure#45}(), {closure#69}(), {closure#76}(), {closure#13}(), {closure#20}(), {closure#36}(), {closure#52}() (+5 more)

### Community 38 - "Shop"
Cohesion: 0.11
Nodes (9): {closure#16}(), {closure#51}(), {closure#53}(), {closure#55}(), {closure#57}(), {closure#59}(), ProcessProductDeleteItemJob, Shop (+1 more)

### Community 39 - "ProductExportItem"
Cohesion: 0.11
Nodes (5): {closure#4}(), ProductExportItem, ProductExportQueueService, ProductExportItemBatchableCompatibilityTest, ProductExportQueueServiceTest

### Community 40 - "ProductPayloadBuilderService.php"
Cohesion: 0.08
Nodes (12): ProductSpecial, {closure#10}(), {closure#11}(), {closure#15}(), {closure#19}(), {closure#2}(), {closure#20}(), {closure#23}() (+4 more)

### Community 41 - "Category"
Cohesion: 0.04
Nodes (4): {closure#16}(), {closure#20}(), Category, ModelReadMethodsTest

### Community 43 - "ProductResourceOptionsService"
Cohesion: 0.13
Nodes (7): {closure#1}(), {closure#2}(), {closure#3}(), {closure#5}(), {closure#7}(), {closure#9}(), ProductResourceOptionsService

### Community 44 - "Illuminate\Http\Client\Response"
Cohesion: 0.10
Nodes (9): {closure#1}(), {closure#1}(), {closure#2}(), {closure#5}(), {closure#4}(), {closure#5}(), {closure#1}(), InteractsWithShopApi (+1 more)

### Community 45 - "Illuminate\Database\Eloquent\Collection"
Cohesion: 0.09
Nodes (6): {closure#20}(), {closure#52}(), {closure#54}(), {closure#56}(), {closure#58}(), {closure#60}()

### Community 48 - "ProductExportItemsStatusEnum"
Cohesion: 0.09
Nodes (10): ProductExportItemsStatusEnum, EXPORTED, FAILED, NORMALIZED, PARTIAL_FAILED, PROCESSING, QUEUED, {closure#1}() (+2 more)

### Community 50 - "ProductUpdateBatch"
Cohesion: 0.05
Nodes (20): ProductUpdateBatchesSourceTypeEnum, CSV_FILE, EDIT_PRODUCT_API, EXCEL_FILE, GOOGLE_SHEET, LOCAL_PRODUCTS, {closure#2}(), {closure#10}() (+12 more)

### Community 51 - "ShopResource"
Cohesion: 0.15
Nodes (3): CreateShop, EditShop, ShopResource

### Community 52 - "ProcessProductImportBatchJob.php"
Cohesion: 0.06
Nodes (3): ProductImportAttributePairsException, {closure#8}(), AiPromptHasherService

### Community 56 - "Product"
Cohesion: 0.04
Nodes (26): {closure#1}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#17}(), {closure#18}(), {closure#19}(), {closure#2}() (+18 more)

### Community 57 - "Illuminate\Support\Str"
Cohesion: 0.11
Nodes (5): ProductDeleteItemsStatusEnum, DELETED, FAILED, NEW, PROCESSING

### Community 62 - "Filament\Tables\Table"
Cohesion: 0.08
Nodes (11): AdminNavigationGroupEnum, Catalog, ProductManagement, Shops, Users, ManufacturerResource, ListManufacturers, ManufacturersTable (+3 more)

### Community 63 - "User"
Cohesion: 0.06
Nodes (6): {closure#1}(), User, UserFactory, DatabaseSeeder, RunsApplicationMigrations, BatchErrorLogDownloadTest

### Community 64 - "SdkClientGuardTest.php"
Cohesion: 0.13
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 65 - "ShopLanguage.php"
Cohesion: 0.14
Nodes (9): {closure#1}(), {closure#10}(), {closure#2}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#8}(), {closure#9}() (+1 more)

### Community 66 - "ProductDeleteResource"
Cohesion: 0.17
Nodes (4): ProductDeleteResource, {closure#6}(), {closure#7}(), ProductDeletesTable

### Community 67 - "Attribute"
Cohesion: 0.08
Nodes (7): Attribute, AttributeDescription, BrandDescription, CategoryDescription, ManufacturerDescription, ProductDescription, ProductShopBindingServiceAttributeTranslationTest

### Community 69 - "Filament\Resources\Pages\EditRecord"
Cohesion: 0.09
Nodes (6): EditAttribute, EditBrand, EditCategory, EditManufacturer, EditProductDelete, EditPageTrait

### Community 70 - "BrandsTable.php"
Cohesion: 0.11
Nodes (11): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+3 more)

### Community 71 - "Illuminate\Support\Collection"
Cohesion: 0.12
Nodes (8): {closure#15}(), {closure#16}(), {closure#8}(), {closure#9}(), {closure#20}(), {closure#24}(), {closure#27}(), ProductShopBindingQueueService

### Community 73 - "ProductResourceOptionsService.php"
Cohesion: 0.06
Nodes (4): {closure#13}(), {closure#14}(), {closure#15}(), {closure#19}()

### Community 76 - "PHPUnit\Framework\TestCase"
Cohesion: 0.17
Nodes (4): EditProductImmutableFieldsTest, ProductFormImmutableFieldsTest, ExampleTest, ProductUpdateItemsNoInlineEditTest

### Community 77 - "OpenAiTranslatorService"
Cohesion: 0.09
Nodes (6): OpenAiTranslatorService, AttributeDescriptionAiTranslatorService, AttributeNameAiTranslatorService, BrandDescriptionAiTranslatorService, ManufacturerDescriptionAiTranslatorService, ProductDescriptionAiTranslatorService

### Community 78 - "string_value"
Cohesion: 0.10
Nodes (7): {closure#3}(), {closure#5}(), {closure#7}(), {closure#8}(), {closure#1}(), array_value(), string_value()

### Community 80 - "Illuminate\Database\Eloquent\Model"
Cohesion: 0.08
Nodes (7): CreateBrand, CreateCategory, CreateManufacturer, CreateShopLanguage, EditShopLanguage, CommonTrait, UserGroupToShop

### Community 81 - "ProcessProductUpdateBatchJob"
Cohesion: 0.08
Nodes (3): ProcessProductUpdateBatchJob, ProcessProductUpdateBatchJobLocalCreateOnMissingTest, ProductUpdateInstructionsLogicTest

### Community 82 - "ProductImportPayloadTranslationService"
Cohesion: 0.12
Nodes (3): AiTranslationPromptBuilderService, ProductImportPayloadTranslationService, FakeAiTranslationService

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

### Community 91 - "ProcessAttributeNameTranslationJob"
Cohesion: 0.12
Nodes (4): CreateAttribute, AttributeForm, CreateProduct, ProcessAttributeNameTranslationJob

### Community 96 - "ProductDeleteBatchesStatusEnum"
Cohesion: 0.10
Nodes (13): ProductDeleteBatchesSourceTypeEnum, ADMIN_PANEL, EXCEL_FILE, GOOGLE_SHEET, LOCAL_PRODUCTS, ProductDeleteBatchesStatusEnum, CANCELED, COMPLETED (+5 more)

### Community 97 - "EditProductAttributeNullLanguagePersistenceTest.php"
Cohesion: 0.25
Nodes (4): {closure#1}(), {closure#2}(), {closure#3}(), EditProductAttributeNullLanguagePersistenceTest

### Community 98 - "0001_01_01_000002_create_jobs_table.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 103 - "Filament\Resources\Pages\ListRecords"
Cohesion: 0.06
Nodes (9): ListAttributes, ListBrands, ListProducts, ListProductDeletes, ListProductImportBatches, ListShopLanguages, ShopLanguageResource, ListShops (+1 more)

### Community 110 - "ProductExportRecoveryService.php"
Cohesion: 0.13
Nodes (5): ProcessQueueOnceCommand, RecoverStaleProductExportsCommand, {closure#1}(), {closure#2}(), ProductExportRecoveryService

### Community 111 - ".normalizeHeaderKey"
Cohesion: 0.33
Nodes (3): {closure#21}(), {closure#22}(), {closure#4}()

### Community 112 - "ProductImportBatchResource"
Cohesion: 0.06
Nodes (10): DownloadBatchErrorLogAction, ViewProductDeleteBatch, ViewProductImportBatch, ProductImportBatchResource, {closure#7}(), ViewProductUpdateBatch, ProductUpdateBatchResource, {closure#7}() (+2 more)

### Community 113 - "UsersTable.php"
Cohesion: 0.11
Nodes (7): BooleanFilterTrait, FieldOptionResolverTrait, BooleanTableTrait, CommonTextTableTrait, DateTableTrait, ImageTableTrait, {closure#2}()

### Community 118 - "EditProduct"
Cohesion: 0.11
Nodes (3): {closure#3}(), EditProduct, EditProductApiSaveSanitizationTest

### Community 122 - "ProductImportBatchesStatusEnum"
Cohesion: 0.05
Nodes (29): ProductImportBatchesStatusEnum, CANCELED, COMPLETED, FAILED, NEW, PARTIAL_FAILED, PROCESSING, ProductImportItemsStatusEnum (+21 more)

### Community 124 - "autoload-dev"
Cohesion: 0.67
Nodes (3): autoload-dev, psr-4, Tests\\

### Community 129 - "helpers.php"
Cohesion: 0.06
Nodes (25): {closure#1}(), {closure#11}(), {closure#12}(), {closure#24}(), {closure#2}(), clear_telephone(), decode_html_entities(), escape_special_html() (+17 more)

### Community 131 - "0001_01_01_000000_create_users_table.php"
Cohesion: 0.18
Nodes (4): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}()

### Community 136 - ".parent"
Cohesion: 0.12
Nodes (4): CategoryAttributeDeletionCascadeTest, channel(), channel(), channel()

### Community 143 - "NormalizesSeoSlug"
Cohesion: 0.11
Nodes (9): HasCyrillicTransliterationMaps, NormalizesSeoSlug, DefaultSeoSlugService, DeSeoSlugService, EnSeoSlugService, ProductSeoKeywordService, RuSeoSlugService, UaSeoSlugService (+1 more)

### Community 146 - "compilerOptions"
Cohesion: 0.07
Nodes (29): compilerOptions, allowImportingTsExtensions, allowJs, allowSyntheticDefaultImports, baseUrl, declaration, downlevelIteration, esModuleInterop (+21 more)

### Community 149 - "package.json"
Cohesion: 0.07
Nodes (27): author, email, name, devDependencies, concurrently, laravel-vite-plugin, tailwindcss, @tailwindcss/vite (+19 more)

### Community 168 - "CategoryResource"
Cohesion: 0.08
Nodes (5): CategoryResource, {closure#5}(), {closure#6}(), ListCategories, CategoriesTable

### Community 174 - "AiTranslationService"
Cohesion: 0.11
Nodes (3): AiTranslationService, CategoryNameAiTranslatorService, AiTranslationServiceRoutingTest

### Community 178 - "ProcessProductRestoreBatchJobTest.php"
Cohesion: 0.11
Nodes (13): channel(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#2}(), {closure#3}(), {closure#4}() (+5 more)

### Community 190 - "Filament\Schemas\Schema"
Cohesion: 0.04
Nodes (11): {closure#2}(), BrandForm, {closure#2}(), CategoryForm, {closure#3}(), {closure#7}(), {closure#2}(), ManufacturerForm (+3 more)

### Community 193 - "UserResource"
Cohesion: 0.12
Nodes (4): CreateUser, EditUser, UsersTable, UserResource

### Community 199 - ".handle"
Cohesion: 0.15
Nodes (7): LogFilamentErrors, SetDefaultLocalePrefix, get_allowed_locales(), string_to_array(), {closure#1}(), {closure#2}(), {closure#3}()

### Community 200 - "ApiTelegramMessageService"
Cohesion: 0.14
Nodes (7): ApiTelegramMessageService, get_telegram_doc(), get_telegram_message(), get_telegram_photo(), is_telegram_has_doc(), is_telegram_has_photo(), SdkClientGuardTest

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

### Community 337 - "2026_02_19_190200_create_brands_tables.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

## Knowledge Gaps
- **76 isolated node(s):** `EXCEL_FILE`, `GOOGLE_SHEET`, `ADMIN_PANEL`, `LOCAL_PRODUCTS`, `NEW` (+71 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 1309 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **102 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Product` connect `Product` to `ProductToAttribute`, `ProductImportItemProductLinkingTest.php`, `ProductsTable.php`, `ProcessProductUpdateItemJob.php`, `Category.php`, `ProductShopBindingService`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `Manufacturer`, `ProductImportItem`, `ProductBackups`, `ProcessProductExportItemJob`, `ProductNameAiTranslatorService`, `ProcessProductUpdateItemJob`, `ShopLanguage`, `ProductImportItemsRelationManager.php`, `ProcessProductImportBatchJobExcelFullCycleDuplicatesTest.php`, `ProductImportItemsRelationManager`, `ProductUpdateBatchesStatusEnum`, `ProductImportItemsRestoreFromBackupTest.php`, `ProcessCatalogProductRestoreBatchJobTest.php`, `ProductShopBindingServiceAttributeTranslationTest.php`, `Illuminate\Database\Schema\Blueprint`, `CategoryProduct`, `ProcessCatalogProductRestoreItemJob`, `ProductsTableDeleteQueueTest.php`, `SingleProductExportToShopOneLiveTest.php`, `ProcessProductShopBindingJob`, `ProcessProductUpdateBatchJob.php`, `ProductShop`, `Shop`, `ProductPayloadBuilderService.php`, `Category`, `ProductsTable`, `ProductForm`, `ProductExportItemsStatusEnum`, `ProcessProductImportBatchJob`, `ProductUpdateBatch`, `ProcessProductRestoreBatchJobTest.php`, `ProcessProductImportBatchJob.php`, `ProductSearchTablesTest.php`, `ProcessProductDeleteBatchJob`, `Illuminate\Support\Str`, `AiTranslationHashCacheServicesTest.php`, `Illuminate\Database\Capsule\Manager`, `ProductUpdateQueueService`, `Filament\Tables\Table`, `Attribute`, `Throwable`, `ProductEditPersistenceService`, `OpenAiTranslatorService`, `string_value`, `PHPUnit\Framework\TestCase`, `Illuminate\Database\Eloquent\Model`, `ProcessProductUpdateBatchJob`, `ProcessProductExportItemJobFailureTest.php`, `ProductTranslationDispatchTest`, `ProcessAttributeNameTranslationJob`, `ProcessProductImportBatchJobExcelFullCycleDuplicatesTest`, `.seedDeleteItem`, `.test_it_queues_only_products_with_valid_external_backups_and_creates_failed_items_for_others`, `ProductAttributeTextAiTranslatorService`, `ProcessProductExportItemJobShopScopePayloadTest`, `ProcessProductImportBatchSeoUrlsLanguagesTest`, `ProductBatchJobsErrorAuditTest`, `EditProduct`?**
  _High betweenness centrality (0.121) - this node is a cross-community bridge._
- **What connects `EXCEL_FILE`, `GOOGLE_SHEET`, `ADMIN_PANEL` to the rest of the system?**
  _76 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `ProductToAttribute` be split into smaller, more focused modules?**
  _Cohesion score 0.04983164983164983 - nodes in this community are weakly interconnected._
- **Why does `Shop` connect `Shop` to `TestCase`, `ProductsTable.php`, `ProcessProductUpdateItemJob.php`, `Category.php`, `ProductShopBindingService`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `Manufacturer`, `CatalogEntityShopScopedDuplicationTest.php`, `ProductImportItem`, `ProductBackups`, `ProcessProductExportItemJob`, `ProcessProductUpdateItemJob`, `ShopLanguage`, `ProductImportItemsRelationManager.php`, `ProductImportItemsRelationManager`, `ProductUpdateItem`, `ProcessCatalogProductRestoreBatchJobTest.php`, `ProductShopBindingServiceAttributeTranslationTest.php`, `ProductDeleteItem`, `Illuminate\Database\Schema\Blueprint`, `AttributesTable.php`, `ProcessCatalogProductRestoreItemJob`, `CategoriesTable.php`, `ProductImportBatch`, `ManufacturersTable.php`, `SingleProductExportToShopOneLiveTest.php`, `Filament\Forms\Components\Select`, `ProductShop`, `Illuminate\Http\Client\Response`, `ProductForm`, `ProcessProductImportBatchJob`, `ProductUpdateBatch`, `ProcessProductImportBatchJob.php`, `Product`, `Filament\Tables\Table`, `Filament\Schemas\Schema`, `Attribute`, `BrandsTable.php`, `string_value`, `Illuminate\Database\Eloquent\Model`, `ProcessProductExportItemJobFailureTest.php`, `.seedDeleteItem`, `.test_it_queues_only_products_with_valid_external_backups_and_creates_failed_items_for_others`, `ProcessProductExportItemJobShopScopePayloadTest`?**
  _High betweenness centrality (0.076) - this node is a cross-community bridge._
- **Should `TestCase` be split into smaller, more focused modules?**
  _Cohesion score 0.04208065458796026 - nodes in this community are weakly interconnected._
- **Why does `Category` connect `Category` to `ProductToAttribute`, `TestCase`, `CategoryDescriptionAiTranslatorService`, `ProductsTable.php`, `ProductImportItemProductLinkingTest.php`, `Category.php`, `ProductShopBindingService`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `.parent`, `Manufacturer`, `CatalogEntityShopScopedDuplicationTest.php`, `ShopLanguage`, `ProductImportItemsRelationManager.php`, `ProcessProductImportBatchJobExcelFullCycleDuplicatesTest.php`, `ProductImportItemsRelationManager`, `ProductShopBindingServiceAttributeTranslationTest.php`, `Illuminate\Database\Schema\Blueprint`, `CategoryProduct`, `CategoriesTable.php`, `ProcessProductUpdateBatchJob.php`, `ProductShop`, `CategoryResource`, `ProductPayloadBuilderService.php`, `ProductResourceOptionsService`, `AiTranslationService`, `ProcessProductImportBatchJob`, `ProcessProductImportBatchJob.php`, `ProductSearchTablesTest.php`, `AiTranslationHashCacheServicesTest.php`, `ProductShopBindingServiceExternalMappingsTest.php`, `Filament\Tables\Table`, `Filament\Schemas\Schema`, `Attribute`, `Filament\Resources\Pages\EditRecord`, `ProductResourceOptionsService.php`, `ProductEditPersistenceService`, `Illuminate\Database\Eloquent\Model`, `ProcessProductUpdateBatchJob`, `EditProduct`?**
  _High betweenness centrality (0.062) - this node is a cross-community bridge._
- **Should `ProductImportItemProductLinkingTest.php` be split into smaller, more focused modules?**
  _Cohesion score 0.1111111111111111 - nodes in this community are weakly interconnected._