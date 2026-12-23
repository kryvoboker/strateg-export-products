# Graph Report - strateg-export-products  (2026-12-23)

## Corpus Check
- 379 files · ~144,090 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 35 file(s) not represented in the graph (top: (none) 19, .xml 9, .neon 5)

## Summary
- 4149 nodes · 10025 edges · 215 communities (97 shown, 118 thin omitted)
- Extraction: 98% EXTRACTED · 2% INFERRED · 0% AMBIGUOUS · INFERRED: 202 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `8df46190`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- ProductToAttribute
- TestCase
- ProductImportItem
- ManufacturersTable.php
- Illuminate\Support\Facades\Log
- ProductsTable.php
- ProductShopBindingService
- Illuminate\Database\Eloquent\Relations\BelongsTo
- Shop
- ProductImportBatchResource.php
- Illuminate\Database\Eloquent\Collection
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
- Filament\Tables\Table
- ProcessCatalogProductRestoreBatchJobTest.php
- ProductDeleteItem
- Illuminate\Support\Facades\Schema
- Illuminate\Database\Schema\Blueprint
- ProductsTable
- ProcessProductRestoreBatchJobTest.php
- ProcessCatalogProductRestoreItemJob
- ProductsTableDeleteQueueTest.php
- CategoriesTable.php
- ProductImportBatch
- ProductUpdateQueueService.php
- Illuminate\Database\Eloquent\Model
- ProcessProductShopBindingJob
- ProductExportItemsStatusEnum
- ProcessProductUpdateBatchJob.php
- ProductShop
- Illuminate\Http\Client\Response
- ProductExportItem
- ShopLanguage.php
- Category
- AiTranslationPromptBuilderService
- ProcessProductUpdateItemJobTest
- string_value
- BrandsTable.php
- ProductForm
- CreateProductUpdateBatch
- ProductBatchJobsErrorAuditTest
- ProcessProductImportBatchJob
- ProductUpdateBatch
- ProductResourceOptionsService
- ProcessProductImportBatchJob.php
- InteractsWithShopApiTest.php
- ProductSearchTablesTest.php
- ProcessProductDeleteBatchJob
- Product
- ProcessProductDeleteBatchJob.php
- AiTranslationHashCacheServicesTest.php
- PHPUnit\Framework\TestCase
- ProductUpdateQueueService
- TotalModelItemsResourceTrait
- User
- SdkClientGuardTest.php
- integer_value
- ProductImportPayloadTranslationService
- ProductUpdateInstructionsLogicTest
- ProductBackupRestoreService
- EditProduct.php
- Attribute
- ProductShopBindingQueueService.php
- CreateProductImportBatchGoogleSheetsAsyncTest
- ProductResourceOptionsService.php
- Throwable
- HelpersTest
- OpenAiTranslatorService
- AdminNavigationGroupEnum
- UserResource.php
- ProductImportItemProductLinkingTest.php
- ProcessProductUpdateBatchJob
- FakeAiTranslationService
- ProductBatchErrorAuditServiceTest.php
- ProductDeleteBatch
- ProcessProductExportItemJobFailureTest.php
- Filament\Forms\Components\DateTimePicker
- Category.php
- ProductExportRecoveryServiceTest
- ProductDeleteQueueService
- .buildOptionsByIds
- AttributeResource.php
- ProcessProductImportBatchJobExcelFullCycleDuplicatesTest
- ProductBackupPayloadRestoreService
- .seedDeleteItem
- CreateProductDelete
- ProcessProductUpdateBatchJobLocalCreateOnMissingTest
- Illuminate\Support\Collection
- OpaChirikPanelProvider.php
- ProductUpdateBatchesStatusEnum
- ApiTelegramMessageService
- Filament\Resources\Pages\ListRecords
- ListProductUpdateBatches
- .normalizeOrGenerateSeoUrls
- .parent
- ProcessProductImportBatchSeoUrlsLanguagesTest
- ProductBatchErrorAuditServiceTest
- SdkClientGuardTest
- ProductExportRecoveryService.php
- CategoryFormExternalCategoryIdTest.php
- ProductDeleteResource.php
- UsersTable.php
- ProductDeleteBatchesStatusEnum
- ProductDeleteItemsStatusEnum
- .normalizeHeaderKey
- Filament\Forms\Components\Select
- EditProduct
- 0001_01_01_000002_create_jobs_table.php
- ProductImportItemsDeleteVisibilityTest
- EditProductAttributeNullLanguagePersistenceTest.php
- ProductImportBatchesStatusEnum
- .getBrandLabelsByIds
- autoload-dev
- .getAttributeLabelsByIds
- .saveEditedProduct
- CategoryNameAiTranslatorService
- CatalogEntityShopScopedDuplicationTest.php
- helpers.php
- ProductDescriptionAiTranslatorService
- 0001_01_01_000000_create_users_table.php
- 2025_12_05_115712_create_category_product_table.php
- {closure#9}
- .test_it_exports_single_import_product_to_shop_one_via_real_api
- ManufacturerNameAiTranslatorService
- .test_it_stops_update_flow_when_backup_request_fails
- 0001_01_01_000001_create_cache_table.php
- ProcessProductExportItemJobShopScopePayloadTest
- ProcessProductRestoreBatchJobTest
- AiTranslationService.php
- .getShopLanguageOptions
- NormalizesSeoSlug
- CategoryDescriptionAiTranslatorService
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
- ProductTranslationDispatchTest
- require-dev
- scripts
- File
- config
- Strateg Export Products
- ProcessProductImportBatchJobGoogleSheetsAsyncExportTest
- RuntimeException
- psr-4
- ShopResource.php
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

## Communities (215 total, 118 thin omitted)

### Community 0 - "ProductToAttribute"
Cohesion: 0.03
Nodes (36): {closure#18}(), {closure#16}(), ProductDiscount, ProductImage, ProductSpecial, ProductToAttribute, SeoUrl, {closure#1}() (+28 more)

### Community 1 - "TestCase"
Cohesion: 0.04
Nodes (29): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), ExampleTest, OpaChirikPanelLoginPageLoadsTest, {closure#1}(), ProcessProductShopBindingUniqueDispatchTest (+21 more)

### Community 2 - "ProductImportItem"
Cohesion: 0.06
Nodes (24): {closure#10}(), {closure#11}(), {closure#12}(), {closure#14}(), {closure#21}(), {closure#22}(), {closure#31}(), {closure#33}() (+16 more)

### Community 3 - "ManufacturersTable.php"
Cohesion: 0.06
Nodes (23): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+15 more)

### Community 4 - "Illuminate\Support\Facades\Log"
Cohesion: 0.17
Nodes (5): ProcessAttributeNameTranslationJob, ProcessCatalogProductRestoreBatchJob, ProcessCategoryNameTranslationJob, ProcessProductTranslationJob, ProductPayloadBuilderService

### Community 5 - "ProductsTable.php"
Cohesion: 0.05
Nodes (41): {closure#1}(), {closure#14}(), {closure#15}(), {closure#17}(), {closure#18}(), {closure#20}(), {closure#21}(), {closure#23}() (+33 more)

### Community 6 - "ProductShopBindingService"
Cohesion: 0.08
Nodes (3): ProductToManufacturerBrand, {closure#4}(), ProductShopBindingService

### Community 7 - "Illuminate\Database\Eloquent\Relations\BelongsTo"
Cohesion: 0.03
Nodes (7): {closure#2}(), AttributeShop, BrandShop, CategoryProduct, CategoryShop, ManufacturerShop, UserGroupToShop

### Community 8 - "Shop"
Cohesion: 0.07
Nodes (15): {closure#16}(), {closure#51}(), {closure#53}(), {closure#55}(), {closure#57}(), {closure#59}(), {closure#24}(), {closure#63}() (+7 more)

### Community 9 - "ProductImportBatchResource.php"
Cohesion: 0.07
Nodes (4): {closure#2}(), {closure#2}(), {closure#2}(), {closure#7}()

### Community 10 - "Illuminate\Database\Eloquent\Collection"
Cohesion: 0.06
Nodes (17): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+9 more)

### Community 11 - "ProductBackups"
Cohesion: 0.06
Nodes (7): ProductBackups, ProcessCatalogProductRestoreBatchJobTest, ProductImportItemsRestoreFromBackupTest, channel(), ProductBackupsRetentionTest, channel(), ProductBackupRestoreServiceUnusedSelectionTest

### Community 12 - "ProcessProductExportItemJob"
Cohesion: 0.13
Nodes (3): ProcessProductExportItemJob, array_value(), ProcessProductExportItemJobFailureTest

### Community 15 - "ShopLanguage"
Cohesion: 0.06
Nodes (16): {closure#20}(), ProductDescription, ShopLanguage, {closure#1}(), {closure#12}(), {closure#11}(), {closure#14}(), {closure#19}() (+8 more)

### Community 16 - "ProductImportItemsRelationManager.php"
Cohesion: 0.03
Nodes (14): {closure#1}(), {closure#112}(), {closure#79}(), {closure#80}(), {closure#81}(), {closure#82}(), {closure#84}(), {closure#85}() (+6 more)

### Community 17 - "ProcessProductImportBatchJobExcelFullCycleDuplicatesTest.php"
Cohesion: 0.07
Nodes (21): {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#17}() (+13 more)

### Community 18 - "ProductImportItemsRelationManager"
Cohesion: 0.06
Nodes (11): {closure#108}(), {closure#23}(), {closure#40}(), {closure#41}(), {closure#42}(), {closure#43}(), {closure#44}(), {closure#45}() (+3 more)

### Community 19 - "ProductRestoreQueueService.php"
Cohesion: 0.09
Nodes (10): ProcessProductRestoreBatchJob, {closure#2}(), {closure#5}(), ProductRestoreQueueService, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}() (+2 more)

### Community 20 - "ProductUpdateItem"
Cohesion: 0.04
Nodes (34): {closure#1}(), {closure#10}(), {closure#11}(), {closure#14}(), {closure#16}(), {closure#17}(), {closure#18}(), {closure#19}() (+26 more)

### Community 21 - "Filament\Tables\Table"
Cohesion: 0.07
Nodes (8): BrandsTable, ManufacturersTable, ProductUpdateBatchesTable, EditShopLanguage, ListShopLanguages, CommonTrait, ShopLanguageResource, ShopLanguagesTable

### Community 22 - "ProcessCatalogProductRestoreBatchJobTest.php"
Cohesion: 0.07
Nodes (21): ProductUpdateItemsStatusEnum, FAILED, NEW, NORMALIZED, NOT_QUEUED, PROCESSING, SUCCESSED, {closure#1}() (+13 more)

### Community 23 - "ProductDeleteItem"
Cohesion: 0.12
Nodes (13): {closure#1}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#3}(), {closure#4}(), {closure#5}() (+5 more)

### Community 24 - "Illuminate\Support\Facades\Schema"
Cohesion: 0.02
Nodes (36): {closure#1}(), {closure#2}(), {closure#1}(), {closure#1}(), {closure#1}(), {closure#1}(), {closure#2}(), {closure#1}() (+28 more)

### Community 25 - "Illuminate\Database\Schema\Blueprint"
Cohesion: 0.03
Nodes (107): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}(), {closure#10}() (+99 more)

### Community 27 - "ProcessProductRestoreBatchJobTest.php"
Cohesion: 0.11
Nodes (13): channel(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#2}(), {closure#3}(), {closure#4}() (+5 more)

### Community 29 - "ProductsTableDeleteQueueTest.php"
Cohesion: 0.09
Nodes (3): channel(), ProductsTableDeleteQueueTest, setUser()

### Community 30 - "CategoriesTable.php"
Cohesion: 0.08
Nodes (16): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}() (+8 more)

### Community 31 - "ProductImportBatch"
Cohesion: 0.07
Nodes (17): {closure#2}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}() (+9 more)

### Community 32 - "ProductUpdateQueueService.php"
Cohesion: 0.14
Nodes (7): ProductUpdateBatchesSourceTypeEnum, CSV_FILE, EDIT_PRODUCT_API, EXCEL_FILE, GOOGLE_SHEET, LOCAL_PRODUCTS, {closure#3}()

### Community 33 - "Illuminate\Database\Eloquent\Model"
Cohesion: 0.05
Nodes (9): CreateBrand, EditBrand, BrandForm, CreateManufacturer, EditManufacturer, ManufacturerForm, EditProductDelete, CreateShopLanguage (+1 more)

### Community 34 - "ProcessProductShopBindingJob"
Cohesion: 0.13
Nodes (4): ProcessProductShopBindingJob, channel(), ProcessProductShopBindingJobLoggingTest, ProcessProductShopBindingJobTest

### Community 35 - "ProductExportItemsStatusEnum"
Cohesion: 0.08
Nodes (20): ProductExportItemsStatusEnum, EXPORTED, FAILED, NORMALIZED, PARTIAL_FAILED, PROCESSING, QUEUED, {closure#1}() (+12 more)

### Community 37 - "ProductShop"
Cohesion: 0.06
Nodes (11): CreateProduct, {closure#41}(), {closure#45}(), {closure#69}(), {closure#76}(), {closure#13}(), {closure#20}(), {closure#36}() (+3 more)

### Community 38 - "Illuminate\Http\Client\Response"
Cohesion: 0.11
Nodes (7): {closure#1}(), {closure#1}(), {closure#2}(), ProcessProductDeleteItemJob, {closure#2}(), {closure#1}(), {closure#2}()

### Community 39 - "ProductExportItem"
Cohesion: 0.10
Nodes (5): {closure#1}(), ProductExportItem, {closure#1}(), ProductExportBatchStatusService, ProductExportQueueServiceTest

### Community 40 - "ShopLanguage.php"
Cohesion: 0.20
Nodes (8): {closure#1}(), {closure#10}(), {closure#2}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#8}(), {closure#9}()

### Community 41 - "Category"
Cohesion: 0.05
Nodes (6): AttributeDescription, BrandDescription, Category, CategoryDescription, ManufacturerDescription, ModelReadMethodsTest

### Community 44 - "string_value"
Cohesion: 0.08
Nodes (12): {closure#1}(), InteractsWithShopApi, {closure#1}(), {closure#3}(), {closure#5}(), {closure#7}(), {closure#8}(), {closure#1}() (+4 more)

### Community 45 - "BrandsTable.php"
Cohesion: 0.12
Nodes (11): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+3 more)

### Community 50 - "ProductUpdateBatch"
Cohesion: 0.10
Nodes (5): {closure#2}(), ProductUpdateBatch, ProductUpdateQueueServiceTest, channel(), ProductsTableLocalUpdateQueueTest

### Community 53 - "InteractsWithShopApiTest.php"
Cohesion: 0.16
Nodes (8): {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), dateTime(), InteractsWithShopApiTest, isOpenCart(), send()

### Community 56 - "Product"
Cohesion: 0.04
Nodes (25): {closure#1}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#17}(), {closure#18}(), {closure#19}(), {closure#2}() (+17 more)

### Community 59 - "PHPUnit\Framework\TestCase"
Cohesion: 0.05
Nodes (6): ProductFormImmutableFieldsTest, ExampleTest, ProductUpdateItemsNoInlineEditTest, channel(), ProcessProductImportBatchJobAutoBindShopIdTest, ProductExportItemBatchableCompatibilityTest

### Community 62 - "TotalModelItemsResourceTrait"
Cohesion: 0.06
Nodes (11): BrandResource, ListBrands, ManufacturerResource, ListManufacturers, ListProducts, ProductResource, ProductImportBatchResource, ProductUpdateBatchResource (+3 more)

### Community 63 - "User"
Cohesion: 0.06
Nodes (7): {closure#1}(), User, AiPromptHasherService, UserFactory, DatabaseSeeder, BatchErrorLogDownloadTest, ViewProductImportBatchItemsPageTest

### Community 64 - "SdkClientGuardTest.php"
Cohesion: 0.18
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 65 - "integer_value"
Cohesion: 0.12
Nodes (4): {closure#1}(), {closure#1}(), {closure#18}(), integer_value()

### Community 70 - "Attribute"
Cohesion: 0.04
Nodes (14): Attribute, {closure#1}(), {closure#2}(), Brand, {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}() (+6 more)

### Community 73 - "ProductResourceOptionsService.php"
Cohesion: 0.06
Nodes (4): {closure#13}(), {closure#14}(), {closure#15}(), {closure#19}()

### Community 76 - "HelpersTest"
Cohesion: 0.11
Nodes (10): {closure#1}(), {closure#2}(), clear_telephone(), normalize_array_payload(), normalize_positive_int_list(), parse_telephone(), string_to_array(), trim_strs_in_arr() (+2 more)

### Community 77 - "OpenAiTranslatorService"
Cohesion: 0.18
Nodes (3): OpenAiTranslatorService, AttributeDescriptionAiTranslatorService, ProductNameAiTranslatorService

### Community 78 - "AdminNavigationGroupEnum"
Cohesion: 0.29
Nodes (5): AdminNavigationGroupEnum, Catalog, ProductManagement, Shops, Users

### Community 79 - "UserResource.php"
Cohesion: 0.11
Nodes (5): CreateUser, EditUser, ListUsers, UsersTable, UserResource

### Community 83 - "ProductBatchErrorAuditServiceTest.php"
Cohesion: 0.12
Nodes (4): {closure#1}(), {closure#2}(), {closure#3}(), TestIsolationGuardTest

### Community 84 - "ProductDeleteBatch"
Cohesion: 0.13
Nodes (5): {closure#1}(), {closure#2}(), {closure#2}(), ProductDeleteBatch, ProductDeleteQueueServiceTest

### Community 85 - "ProcessProductExportItemJobFailureTest.php"
Cohesion: 0.05
Nodes (51): {closure#1}(), {closure#1}(), {closure#10}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+43 more)

### Community 87 - "Category.php"
Cohesion: 0.16
Nodes (4): {closure#1}(), {closure#2}(), {closure#3}(), SeoUrlRelationTrait

### Community 90 - ".buildOptionsByIds"
Cohesion: 0.29
Nodes (4): {closure#1}(), {closure#3}(), {closure#5}(), {closure#9}()

### Community 91 - "AttributeResource.php"
Cohesion: 0.11
Nodes (5): AttributeResource, CreateAttribute, EditAttribute, AttributeForm, AttributesTable

### Community 98 - "Illuminate\Support\Collection"
Cohesion: 0.15
Nodes (8): {closure#15}(), {closure#16}(), {closure#20}(), {closure#24}(), {closure#27}(), {closure#13}(), {closure#2}(), ProductExportQueueService

### Community 101 - "ProductUpdateBatchesStatusEnum"
Cohesion: 0.14
Nodes (7): ProductUpdateBatchesStatusEnum, CANCELED, COMPLETED, FAILED, NEW, PARTIAL_FAILED, PROCESSING

### Community 103 - "Filament\Resources\Pages\ListRecords"
Cohesion: 0.15
Nodes (3): ListAttributes, ListProductDeletes, ListProductImportBatches

### Community 110 - "ProductExportRecoveryService.php"
Cohesion: 0.13
Nodes (5): ProcessQueueOnceCommand, RecoverStaleProductExportsCommand, {closure#1}(), {closure#2}(), ProductExportRecoveryService

### Community 111 - "CategoryFormExternalCategoryIdTest.php"
Cohesion: 0.29
Nodes (4): CategoryFormExternalCategoryIdTest, {closure#1}(), {closure#2}(), {closure#3}()

### Community 112 - "ProductDeleteResource.php"
Cohesion: 0.07
Nodes (9): DownloadBatchErrorLogAction, ViewProductDeleteBatch, ProductDeleteResource, ProductDeleteItemsRelationManager, {closure#6}(), {closure#7}(), ProductDeletesTable, ViewProductImportBatch (+1 more)

### Community 113 - "UsersTable.php"
Cohesion: 0.10
Nodes (7): BooleanFilterTrait, FieldOptionResolverTrait, BooleanTableTrait, CommonTextTableTrait, DateTableTrait, ImageTableTrait, {closure#2}()

### Community 114 - "ProductDeleteBatchesStatusEnum"
Cohesion: 0.11
Nodes (13): ProductDeleteBatchesSourceTypeEnum, ADMIN_PANEL, EXCEL_FILE, GOOGLE_SHEET, LOCAL_PRODUCTS, ProductDeleteBatchesStatusEnum, CANCELED, COMPLETED (+5 more)

### Community 115 - "ProductDeleteItemsStatusEnum"
Cohesion: 0.33
Nodes (5): ProductDeleteItemsStatusEnum, DELETED, FAILED, NEW, PROCESSING

### Community 116 - ".normalizeHeaderKey"
Cohesion: 0.33
Nodes (3): {closure#21}(), {closure#22}(), {closure#4}()

### Community 117 - "Filament\Forms\Components\Select"
Cohesion: 0.09
Nodes (7): ShopLanguageForm, ShopLanguagesRelationManager, ShopForm, CommonTextFormTrait, ImageFormTrait, ToggleCheckboxFormTrait, UserForm

### Community 118 - "EditProduct"
Cohesion: 0.08
Nodes (6): {closure#3}(), EditProduct, EditProductApiSaveSanitizationTest, channel(), EditProductExternalProductIdTest, EditProductImmutableFieldsTest

### Community 119 - "0001_01_01_000002_create_jobs_table.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 121 - "EditProductAttributeNullLanguagePersistenceTest.php"
Cohesion: 0.25
Nodes (4): {closure#1}(), {closure#2}(), {closure#3}(), EditProductAttributeNullLanguagePersistenceTest

### Community 122 - "ProductImportBatchesStatusEnum"
Cohesion: 0.05
Nodes (27): ProductImportBatchesSourceTypeEnum, ADMIN_PANEL, CSV_FILE, EXCEL_FILE, GOOGLE_SHEET, ProductImportBatchesStatusEnum, CANCELED, COMPLETED (+19 more)

### Community 124 - "autoload-dev"
Cohesion: 0.67
Nodes (3): autoload-dev, psr-4, Tests\\

### Community 129 - "helpers.php"
Cohesion: 0.08
Nodes (20): {closure#11}(), {closure#12}(), {closure#24}(), decode_html_entities(), escape_special_html(), from_json(), get_now_date(), json_decode_throw() (+12 more)

### Community 131 - "0001_01_01_000000_create_users_table.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 140 - "AiTranslationService.php"
Cohesion: 0.14
Nodes (3): AttributeNameAiTranslatorService, BrandNameAiTranslatorService, ManufacturerDescriptionAiTranslatorService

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
Cohesion: 0.06
Nodes (8): CategoryResource, CreateCategory, EditCategory, {closure#5}(), {closure#6}(), ListCategories, CategoryForm, CategoriesTable

### Community 174 - "AiTranslationService"
Cohesion: 0.11
Nodes (3): AiTranslationService, BrandDescriptionAiTranslatorService, AiTranslationServiceRoutingTest

### Community 190 - "Filament\Schemas\Schema"
Cohesion: 0.09
Nodes (5): {closure#3}(), {closure#7}(), ProductDeleteForm, ProductImportBatchForm, ProductUpdateBatchForm

### Community 199 - ".handle"
Cohesion: 0.15
Nodes (6): LogFilamentErrors, SetDefaultLocalePrefix, get_allowed_locales(), {closure#1}(), {closure#2}(), {closure#3}()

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

### Community 248 - "RuntimeException"
Cohesion: 0.11
Nodes (6): ProductImportAttributePairsException, AppServiceProvider, {closure#1}(), {closure#2}(), {closure#3}(), AppServiceProviderTest

### Community 249 - "psr-4"
Cohesion: 0.33
Nodes (6): autoload, files, psr-4, App\\, Database\\Factories\\, Database\\Seeders\\

### Community 258 - "ShopResource.php"
Cohesion: 0.11
Nodes (5): CreateShop, EditShop, ListShops, ShopResource, ShopsTable

### Community 337 - "2026_02_19_190200_create_brands_tables.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

## Knowledge Gaps
- **76 isolated node(s):** `EXCEL_FILE`, `GOOGLE_SHEET`, `ADMIN_PANEL`, `LOCAL_PRODUCTS`, `NEW` (+71 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 1293 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **118 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Product` connect `Product` to `ProductToAttribute`, `TestCase`, `ProductImportItem`, `ProductDescriptionAiTranslatorService`, `Illuminate\Support\Facades\Log`, `ProductsTable.php`, `{closure#9}`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `ProductShopBindingService`, `.test_it_stops_update_flow_when_backup_request_fails`, `ProcessProductExportItemJobShopScopePayloadTest`, `ProductBackups`, `ProcessProductExportItemJob`, `ProcessProductRestoreBatchJobTest`, `ProcessProductUpdateItemJob`, `ShopLanguage`, `ProductImportItemsRelationManager.php`, `ProcessProductImportBatchJobExcelFullCycleDuplicatesTest.php`, `ProductImportItemsRelationManager`, `ProductRestoreQueueService.php`, `ProductImportItemsRestoreFromBackupTest.php`, `ProcessCatalogProductRestoreBatchJobTest.php`, `Illuminate\Database\Schema\Blueprint`, `ProductsTable`, `ProcessProductRestoreBatchJobTest.php`, `ProcessCatalogProductRestoreItemJob`, `ProductsTableDeleteQueueTest.php`, `ProductUpdateQueueService.php`, `Illuminate\Database\Eloquent\Model`, `ProductExportItemsStatusEnum`, `ProcessProductUpdateBatchJob.php`, `ProductShop`, `Illuminate\Http\Client\Response`, `ProductExportItem`, `.test_it_exports_single_import_product_to_shop_one_via_real_api`, `Category`, `ProcessProductUpdateItemJobTest`, `string_value`, `ProductForm`, `ProductBatchJobsErrorAuditTest`, `ProductUpdateBatch`, `ProcessProductImportBatchJob.php`, `ProductSearchTablesTest.php`, `ProcessProductDeleteBatchJob`, `ProcessProductDeleteBatchJob.php`, `AiTranslationHashCacheServicesTest.php`, `PHPUnit\Framework\TestCase`, `ProductUpdateQueueService`, `TotalModelItemsResourceTrait`, `ProductBackupRestoreService`, `EditProduct.php`, `Attribute`, `ProductEditPersistenceService`, `OpenAiTranslatorService`, `ProductImportItemProductLinkingTest.php`, `ProcessProductUpdateBatchJob`, `ProcessProductExportItemJobFailureTest.php`, `Category.php`, `ProductTranslationDispatchTest`, `ProcessProductImportBatchJobExcelFullCycleDuplicatesTest`, `ProductBackupPayloadRestoreService`, `.seedDeleteItem`, `ProcessProductUpdateBatchJobLocalCreateOnMissingTest`, `ProductUpdateBatchesStatusEnum`, `.parent`, `ProcessProductImportBatchSeoUrlsLanguagesTest`, `EditProduct`, `ProductImportBatchesStatusEnum`, `.saveEditedProduct`?**
  _High betweenness centrality (0.088) - this node is a cross-community bridge._
- **What connects `EXCEL_FILE`, `GOOGLE_SHEET`, `ADMIN_PANEL` to the rest of the system?**
  _76 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `ProductToAttribute` be split into smaller, more focused modules?**
  _Cohesion score 0.028140013726835965 - nodes in this community are weakly interconnected._
- **Why does `Shop` connect `Shop` to `CatalogEntityShopScopedDuplicationTest.php`, `TestCase`, `ProductImportItem`, `ManufacturersTable.php`, `ShopResource.php`, `ProductsTable.php`, `Illuminate\Support\Facades\Log`, `{closure#9}`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `ProductImportBatchResource.php`, `Illuminate\Database\Eloquent\Collection`, `ProductShopBindingService`, `ProcessProductExportItemJob`, `ProductBackups`, `ProcessProductUpdateItemJob`, `ShopLanguage`, `ProductImportItemsRelationManager.php`, `ProcessProductExportItemJobShopScopePayloadTest`, `ProductImportItemsRelationManager`, `ProductUpdateItem`, `Filament\Tables\Table`, `ProcessCatalogProductRestoreBatchJobTest.php`, `ProductDeleteItem`, `Illuminate\Database\Schema\Blueprint`, `ProcessCatalogProductRestoreItemJob`, `CategoriesTable.php`, `ProductImportBatch`, `Illuminate\Database\Eloquent\Model`, `ProductExportItemsStatusEnum`, `.test_it_exports_single_import_product_to_shop_one_via_real_api`, `ProductShop`, `Illuminate\Http\Client\Response`, `Category`, `ProcessProductUpdateItemJobTest`, `string_value`, `BrandsTable.php`, `ProductForm`, `.test_it_stops_update_flow_when_backup_request_fails`, `ProcessProductImportBatchJob.php`, `InteractsWithShopApiTest.php`, `Product`, `Filament\Schemas\Schema`, `Attribute`, `ProcessProductExportItemJobFailureTest.php`, `Category.php`, `.seedDeleteItem`, `ProductImportBatchesStatusEnum`?**
  _High betweenness centrality (0.079) - this node is a cross-community bridge._
- **Should `TestCase` be split into smaller, more focused modules?**
  _Cohesion score 0.03968253968253968 - nodes in this community are weakly interconnected._
- **Why does `Category` connect `Category` to `ProductToAttribute`, `CatalogEntityShopScopedDuplicationTest.php`, `ProductsTable.php`, `ProductShopBindingService`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `ShopLanguage`, `ProductImportItemsRelationManager.php`, `CategoryDescriptionAiTranslatorService`, `ProductImportItemsRelationManager`, `ProcessProductImportBatchJobExcelFullCycleDuplicatesTest.php`, `Illuminate\Database\Schema\Blueprint`, `CategoriesTable.php`, `Illuminate\Database\Eloquent\Model`, `ProcessProductUpdateBatchJob.php`, `CategoryResource`, `ProcessProductImportBatchJob`, `ProcessProductImportBatchJob.php`, `ProductSearchTablesTest.php`, `AiTranslationHashCacheServicesTest.php`, `ProductShopBindingServiceExternalMappingsTest.php`, `Filament\Schemas\Schema`, `integer_value`, `EditProduct.php`, `Attribute`, `ProductResourceOptionsService.php`, `ProductEditPersistenceService`, `ProductImportItemProductLinkingTest.php`, `ProcessProductUpdateBatchJob`, `Category.php`, `.buildOptionsByIds`, `ProductBackupPayloadRestoreService`, `.parent`, `CategoryFormExternalCategoryIdTest.php`, `EditProduct`, `CategoryNameAiTranslatorService`?**
  _High betweenness centrality (0.061) - this node is a cross-community bridge._
- **Should `ProductImportItem` be split into smaller, more focused modules?**
  _Cohesion score 0.0627177700348432 - nodes in this community are weakly interconnected._