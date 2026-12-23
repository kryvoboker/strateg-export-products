# Graph Report - strateg-export-products  (2026-12-23)

## Corpus Check
- 375 files · ~141,928 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 35 file(s) not represented in the graph (top: (none) 19, .xml 9, .neon 5)

## Summary
- 4105 nodes · 9814 edges · 201 communities (91 shown, 110 thin omitted)
- Extraction: 98% EXTRACTED · 2% INFERRED · 0% AMBIGUOUS · INFERRED: 158 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `1305e45e`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- ProductToAttribute
- TestCase
- ProcessCatalogProductRestoreBatchJobTest.php
- ProductsTable.php
- Illuminate\Support\Facades\Log
- ProductBackupRestoreService
- ProductShopBindingService
- Illuminate\Database\Eloquent\Model
- Category
- Manufacturer
- ProductBackups
- ProcessProductExportItemJob
- ProductImportItemsRestoreFromBackupTest.php
- ProcessProductUpdateItemJob
- ShopLanguage
- ProductImportItemsRelationManager.php
- ProcessProductImportBatchJobExcelFullCycleDuplicatesTest.php
- ProductImportItemsRelationManager
- ProductUpdateBatchesStatusEnum
- ProductUpdateItem
- ProductBackupPayloadRestoreService
- ProductDeleteItem
- Illuminate\Support\Facades\Schema
- Illuminate\Database\Schema\Blueprint
- bootstrap/app.php
- AttributesTable.php
- Shop
- ProductsTableDeleteQueueTest.php
- CategoriesTable.php
- ProductImportBatch
- SingleProductExportToShopOneLiveTest.php
- ProductImportBatchResource
- ProcessProductShopBindingJob
- CommonTextFormTrait
- ProcessProductUpdateBatchJob.php
- ProductShop
- Illuminate\Http\Client\Response
- ProductExportItem
- ProductPayloadBuilderService.php
- CategoryDescription
- ProcessAttributeNameTranslationJob
- ProductResourceOptionsService
- InteractsWithShopApi
- .getCategoryLabelsByIds
- ProductForm
- CreateProductUpdateBatch
- ProductExportItemsStatusEnum
- ProcessProductImportBatchJob
- ProductUpdateBatch
- .getAttributeLabelsByIds
- ProcessProductImportBatchJob.php
- AttributeDescriptionAiTranslatorService
- ProcessProductDeleteBatchJob
- Product
- ProcessProductDeleteBatchJob.php
- AiTranslationHashCacheServicesTest.php
- PHPUnit\Framework\TestCase
- ProductUpdateQueueService
- Filament\Tables\Table
- User
- SdkClientGuardTest.php
- ShopLanguage.php
- ProductDeleteResource
- AttributeDescription
- ProductAttributeTextAiTranslatorService
- Filament\Resources\Pages\EditRecord
- Illuminate\Database\Eloquent\Collection
- ProductShopBindingQueueService.php
- CreateProductImportBatchGoogleSheetsAsyncTest
- ProductResourceOptionsService.php
- Throwable
- .buildProductsPayloadFromSheetsRowBased
- ProductDescriptionAiTranslatorService
- OpenAiTranslatorService
- string_value
- .buildOptionsByIds
- 2025_12_05_114046_create_product_to_attributes_table.php
- ProcessProductUpdateBatchJob
- FakeAiTranslationService
- 2025_12_05_114159_create_categories_table.php
- ProductDeleteBatch
- ProcessProductExportItemJobFailureTest.php
- 2026_02_13_191149_create_product_update_items_table.php
- 2026_02_19_190100_create_manufacturers_tables.php
- ProductExportRecoveryServiceTest
- Illuminate\Support\Collection
- AttributeResource
- ProcessProductImportBatchJobExcelFullCycleDuplicatesTest
- .seedDeleteItem
- ProductDeleteQueueServiceTest.php
- ProductImportBatchesSourceTypeEnum
- 0001_01_01_000002_create_jobs_table.php
- OpaChirikPanelProvider.php
- CreateProductDelete
- Illuminate\Support\Str
- ApiTelegramMessageService
- Filament\Resources\Pages\ListRecords
- .parent
- ProcessProductImportBatchSeoUrlsLanguagesTest
- ProductBatchErrorAuditServiceTest
- ProductUpdateQueueService.php
- ProductExportRecoveryService.php
- .normalizeHeaderKey
- Filament\Actions\Action
- UsersTable.php
- ProductBatchJobsErrorAuditTest
- ProductImportPayloadTranslationService
- EditProduct
- ManufacturerResource
- ProcessProductImportBatchJobAutoBindShopIdTest
- ProductImportBatchesStatusEnum
- BatchErrorLogDownloadTest
- autoload-dev
- UserFactory.php
- ProcessProductImportBatchJobCategoryTreeTest
- helpers.php
- CategoryDescriptionAiTranslatorService
- 2026_02_23_124552_add_jsonb_indexes_to_product_delete_items_table.php
- CategoriesTable
- RunsApplicationMigrations
- NormalizesSeoSlug
- ManufacturerDescriptionAiTranslatorService
- compilerOptions
- DatabaseSeeder.php
- package.json
- ListCategories.php
- CreateProductImportBatch
- AiTranslationService
- ProcessProductRestoreBatchJobTest.php
- Filament\Schemas\Schema
- Filament\Resources\Pages\CreateRecord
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
2. `Shop` - 180 edges
3. `ProductImportItem` - 127 edges
4. `ProductShop` - 125 edges
5. `ProductImportBatch` - 118 edges
6. `ShopLanguage` - 110 edges
7. `Category` - 108 edges
8. `ProcessProductImportBatchJob` - 101 edges
9. `TestCase` - 88 edges
10. `ProductUpdateItem` - 87 edges

## Surprising Connections (you probably didn't know these)
- `{closure#1}()` --calls--> `integer_value()`  [INFERRED]
  app-code/app/app/Models/Categories/CategoryProduct.php → app-code/app/app/Supports/helpers.php
- `{closure#1}()` --calls--> `integer_value()`  [INFERRED]
  app-code/app/app/Models/Products/ProductShop.php → app-code/app/app/Supports/helpers.php
- `{closure#1}()` --calls--> `integer_value()`  [INFERRED]
  app-code/app/app/Models/Products/ProductToAttribute.php → app-code/app/app/Supports/helpers.php
- `{closure#1}()` --calls--> `string_value()`  [INFERRED]
  app-code/app/app/Models/Shops/Shop.php → app-code/app/app/Supports/helpers.php
- `{closure#5}()` --calls--> `string_value()`  [INFERRED]
  app-code/app/app/Models/Shops/Shop.php → app-code/app/app/Supports/helpers.php

## Import Cycles
- None detected.

## Communities (201 total, 110 thin omitted)

### Community 0 - "ProductToAttribute"
Cohesion: 0.03
Nodes (21): {closure#16}(), {closure#18}(), {closure#20}(), ProductDiscount, ProductImage, ProductSpecial, ProductToAttribute, {closure#1}() (+13 more)

### Community 1 - "TestCase"
Cohesion: 0.04
Nodes (22): CategoryFormExternalCategoryIdTest, {closure#1}(), {closure#2}(), {closure#3}(), ExampleTest, OpaChirikPanelLoginPageLoadsTest, TestCase, {closure#1}() (+14 more)

### Community 2 - "ProcessCatalogProductRestoreBatchJobTest.php"
Cohesion: 0.11
Nodes (11): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}() (+3 more)

### Community 3 - "ProductsTable.php"
Cohesion: 0.05
Nodes (40): {closure#1}(), {closure#14}(), {closure#15}(), {closure#17}(), {closure#18}(), {closure#20}(), {closure#21}(), {closure#23}() (+32 more)

### Community 4 - "Illuminate\Support\Facades\Log"
Cohesion: 0.13
Nodes (3): ProcessCategoryNameTranslationJob, ProcessProductRestoreBatchJob, ProcessProductTranslationJob

### Community 6 - "ProductShopBindingService"
Cohesion: 0.10
Nodes (3): {closure#11}(), {closure#4}(), ProductShopBindingService

### Community 7 - "Illuminate\Database\Eloquent\Model"
Cohesion: 0.04
Nodes (9): AttributeShop, BrandShop, {closure#1}(), CategoryShop, ManufacturerShop, {closure#1}(), {closure#1}(), {closure#5}() (+1 more)

### Community 8 - "Category"
Cohesion: 0.03
Nodes (16): Attribute, {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}(), Category, {closure#1}(), {closure#2}() (+8 more)

### Community 9 - "Manufacturer"
Cohesion: 0.05
Nodes (7): Brand, BrandDescription, Manufacturer, ManufacturerDescription, ProductToManufacturerBrand, CatalogEntityShopScopedDuplicationTest, ProductShopBindingServiceExternalMappingsTest

### Community 11 - "ProductBackups"
Cohesion: 0.07
Nodes (7): ProductBackups, ProcessProductRestoreBatchJobTest, ProductImportItemsRestoreFromBackupTest, channel(), ProductBackupsRetentionTest, channel(), ProductBackupRestoreServiceUnusedSelectionTest

### Community 14 - "ProcessProductUpdateItemJob"
Cohesion: 0.08
Nodes (9): ProcessProductUpdateItemJob, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}() (+1 more)

### Community 15 - "ShopLanguage"
Cohesion: 0.06
Nodes (17): SeoUrl, ShopLanguage, {closure#1}(), {closure#16}(), ProductEditStateBuilderService, {closure#10}(), {closure#14}(), {closure#19}() (+9 more)

### Community 16 - "ProductImportItemsRelationManager.php"
Cohesion: 0.02
Nodes (46): {closure#1}(), {closure#10}(), {closure#11}(), {closure#112}(), {closure#12}(), {closure#14}(), {closure#21}(), {closure#22}() (+38 more)

### Community 17 - "ProcessProductImportBatchJobExcelFullCycleDuplicatesTest.php"
Cohesion: 0.07
Nodes (21): {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#17}() (+13 more)

### Community 18 - "ProductImportItemsRelationManager"
Cohesion: 0.06
Nodes (12): {closure#108}(), {closure#23}(), {closure#40}(), {closure#41}(), {closure#42}(), {closure#43}(), {closure#44}(), {closure#45}() (+4 more)

### Community 19 - "ProductUpdateBatchesStatusEnum"
Cohesion: 0.07
Nodes (17): ProductUpdateBatchesStatusEnum, CANCELED, COMPLETED, FAILED, NEW, PARTIAL_FAILED, PROCESSING, ProcessCatalogProductRestoreBatchJob (+9 more)

### Community 20 - "ProductUpdateItem"
Cohesion: 0.04
Nodes (37): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#14}(), {closure#16}(), {closure#17}(), {closure#18}() (+29 more)

### Community 23 - "ProductDeleteItem"
Cohesion: 0.12
Nodes (13): {closure#1}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#3}(), {closure#4}(), {closure#5}() (+5 more)

### Community 24 - "Illuminate\Support\Facades\Schema"
Cohesion: 0.02
Nodes (35): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}(), {closure#1}() (+27 more)

### Community 25 - "Illuminate\Database\Schema\Blueprint"
Cohesion: 0.03
Nodes (107): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}(), {closure#10}() (+99 more)

### Community 26 - "bootstrap/app.php"
Cohesion: 0.38
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 27 - "AttributesTable.php"
Cohesion: 0.05
Nodes (21): {closure#1}(), {closure#10}(), {closure#11}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}() (+13 more)

### Community 28 - "Shop"
Cohesion: 0.08
Nodes (11): {closure#16}(), {closure#51}(), {closure#53}(), {closure#55}(), {closure#57}(), {closure#59}(), {closure#63}(), ProcessCatalogProductRestoreItemJob (+3 more)

### Community 30 - "CategoriesTable.php"
Cohesion: 0.08
Nodes (16): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}() (+8 more)

### Community 31 - "ProductImportBatch"
Cohesion: 0.07
Nodes (17): {closure#2}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}() (+9 more)

### Community 33 - "ProductImportBatchResource"
Cohesion: 0.07
Nodes (6): ListProductImportBatches, ProductImportBatchResource, ProductUpdateBatchResource, {closure#7}(), {closure#8}(), ProductUpdateBatchesTable

### Community 34 - "ProcessProductShopBindingJob"
Cohesion: 0.11
Nodes (5): ProcessProductShopBindingJob, channel(), ProcessProductShopBindingJobLoggingTest, ProcessProductShopBindingJobTest, ProductShopBindingQueueServiceTest

### Community 35 - "CommonTextFormTrait"
Cohesion: 0.09
Nodes (7): ShopLanguagesRelationManager, ShopForm, CommonTextFormTrait, DateFormTrait, ImageFormTrait, ToggleCheckboxFormTrait, UserForm

### Community 37 - "ProductShop"
Cohesion: 0.06
Nodes (13): {closure#41}(), {closure#45}(), {closure#69}(), {closure#76}(), {closure#13}(), {closure#20}(), {closure#52}(), ProductShop (+5 more)

### Community 38 - "Illuminate\Http\Client\Response"
Cohesion: 0.11
Nodes (7): {closure#1}(), {closure#1}(), {closure#2}(), ProcessProductDeleteItemJob, {closure#5}(), {closure#4}(), {closure#5}()

### Community 39 - "ProductExportItem"
Cohesion: 0.11
Nodes (5): {closure#4}(), ProductExportItem, ProductExportQueueService, ProductExportItemBatchableCompatibilityTest, ProductExportQueueServiceTest

### Community 40 - "ProductPayloadBuilderService.php"
Cohesion: 0.09
Nodes (10): {closure#10}(), {closure#11}(), {closure#15}(), {closure#18}(), {closure#19}(), {closure#2}(), {closure#20}(), {closure#23}() (+2 more)

### Community 44 - "InteractsWithShopApi"
Cohesion: 0.16
Nodes (3): {closure#1}(), InteractsWithShopApi, validate_url()

### Community 48 - "ProductExportItemsStatusEnum"
Cohesion: 0.09
Nodes (10): ProductExportItemsStatusEnum, EXPORTED, FAILED, NORMALIZED, PARTIAL_FAILED, PROCESSING, QUEUED, {closure#1}() (+2 more)

### Community 50 - "ProductUpdateBatch"
Cohesion: 0.09
Nodes (11): {closure#2}(), {closure#10}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#9}() (+3 more)

### Community 56 - "Product"
Cohesion: 0.03
Nodes (27): {closure#1}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#17}(), {closure#18}(), {closure#19}(), {closure#2}() (+19 more)

### Community 57 - "ProcessProductDeleteBatchJob.php"
Cohesion: 0.12
Nodes (3): {closure#1}(), {closure#1}(), {closure#10}()

### Community 59 - "PHPUnit\Framework\TestCase"
Cohesion: 0.04
Nodes (5): ProductFormImmutableFieldsTest, ExampleTest, ProductUpdateItemsNoInlineEditTest, {closure#4}(), ProductsTableDeleteQueueTest

### Community 62 - "Filament\Tables\Table"
Cohesion: 0.08
Nodes (11): AdminNavigationGroupEnum, Catalog, ProductManagement, Shops, Users, CategoryResource, ListCategories, ProductResource (+3 more)

### Community 64 - "SdkClientGuardTest.php"
Cohesion: 0.14
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 65 - "ShopLanguage.php"
Cohesion: 0.08
Nodes (9): {closure#5}(), {closure#1}(), {closure#10}(), {closure#2}(), {closure#4}(), {closure#5}(), {closure#8}(), {closure#9}() (+1 more)

### Community 66 - "ProductDeleteResource"
Cohesion: 0.17
Nodes (4): ProductDeleteResource, {closure#6}(), {closure#7}(), ProductDeletesTable

### Community 67 - "AttributeDescription"
Cohesion: 0.12
Nodes (5): AttributeDescription, CategoryProduct, ProductDescription, {closure#8}(), ProductShopBindingServiceAttributeTranslationTest

### Community 69 - "Filament\Resources\Pages\EditRecord"
Cohesion: 0.08
Nodes (7): {closure#2}(), EditCategory, EditProductDelete, CreateShopLanguage, EditShopLanguage, CommonTrait, EditPageTrait

### Community 70 - "Illuminate\Database\Eloquent\Collection"
Cohesion: 0.06
Nodes (18): {closure#12}(), {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#3}(), {closure#4}(), {closure#5}() (+10 more)

### Community 73 - "ProductResourceOptionsService.php"
Cohesion: 0.06
Nodes (4): {closure#13}(), {closure#14}(), {closure#15}(), {closure#19}()

### Community 77 - "OpenAiTranslatorService"
Cohesion: 0.15
Nodes (4): OpenAiTranslatorService, OpenAiRateLimiterService, AttributeNameAiTranslatorService, ManufacturerNameAiTranslatorService

### Community 78 - "string_value"
Cohesion: 0.11
Nodes (9): {closure#1}(), {closure#3}(), {closure#5}(), {closure#7}(), {closure#8}(), {closure#6}(), {closure#1}(), array_value() (+1 more)

### Community 79 - ".buildOptionsByIds"
Cohesion: 0.29
Nodes (4): {closure#11}(), {closure#3}(), {closure#4}(), {closure#9}()

### Community 81 - "ProcessProductUpdateBatchJob"
Cohesion: 0.09
Nodes (4): {closure#1}(), ProcessProductUpdateBatchJob, ProcessProductUpdateBatchJobLocalCreateOnMissingTest, ProductUpdateInstructionsLogicTest

### Community 84 - "ProductDeleteBatch"
Cohesion: 0.10
Nodes (6): {closure#1}(), {closure#2}(), {closure#2}(), ProductDeleteItemsRelationManager, ProductDeleteBatch, ProductDeleteQueueServiceTest

### Community 85 - "ProcessProductExportItemJobFailureTest.php"
Cohesion: 0.04
Nodes (53): {closure#1}(), {closure#1}(), {closure#10}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+45 more)

### Community 87 - "2026_02_19_190100_create_manufacturers_tables.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 89 - "Illuminate\Support\Collection"
Cohesion: 0.13
Nodes (12): {closure#15}(), {closure#16}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#8}(), {closure#9}(), {closure#20}() (+4 more)

### Community 91 - "AttributeResource"
Cohesion: 0.10
Nodes (5): AttributeResource, CreateAttribute, EditAttribute, AttributeForm, AttributesTable

### Community 96 - "ProductDeleteQueueServiceTest.php"
Cohesion: 0.06
Nodes (23): ProductDeleteBatchesSourceTypeEnum, ADMIN_PANEL, EXCEL_FILE, GOOGLE_SHEET, LOCAL_PRODUCTS, ProductDeleteBatchesStatusEnum, CANCELED, COMPLETED (+15 more)

### Community 97 - "ProductImportBatchesSourceTypeEnum"
Cohesion: 0.13
Nodes (9): ProductImportBatchesSourceTypeEnum, ADMIN_PANEL, CSV_FILE, EXCEL_FILE, GOOGLE_SHEET, {closure#1}(), {closure#1}(), {closure#1}() (+1 more)

### Community 98 - "0001_01_01_000002_create_jobs_table.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 101 - "Illuminate\Support\Str"
Cohesion: 0.09
Nodes (8): ProductUpdateItemsStatusEnum, FAILED, NEW, NORMALIZED, NOT_QUEUED, PROCESSING, SUCCESSED, AiPromptHasherService

### Community 103 - "Filament\Resources\Pages\ListRecords"
Cohesion: 0.08
Nodes (8): ListAttributes, ListBrands, ListManufacturers, ListProducts, ListProductDeletes, ListShopLanguages, ListShops, ListUsers

### Community 109 - "ProductUpdateQueueService.php"
Cohesion: 0.09
Nodes (9): ProductUpdateBatchesSourceTypeEnum, CSV_FILE, EDIT_PRODUCT_API, EXCEL_FILE, GOOGLE_SHEET, LOCAL_PRODUCTS, ListProductUpdateBatches, {closure#3}() (+1 more)

### Community 110 - "ProductExportRecoveryService.php"
Cohesion: 0.13
Nodes (5): ProcessQueueOnceCommand, RecoverStaleProductExportsCommand, {closure#1}(), {closure#2}(), ProductExportRecoveryService

### Community 111 - ".normalizeHeaderKey"
Cohesion: 0.33
Nodes (3): {closure#21}(), {closure#22}(), {closure#4}()

### Community 112 - "Filament\Actions\Action"
Cohesion: 0.15
Nodes (4): DownloadBatchErrorLogAction, ViewProductDeleteBatch, ViewProductImportBatch, ViewProductUpdateBatch

### Community 113 - "UsersTable.php"
Cohesion: 0.10
Nodes (10): ShopLanguagesTable, ShopsTable, BooleanFilterTrait, FieldOptionResolverTrait, BooleanTableTrait, CommonTextTableTrait, DateTableTrait, ImageTableTrait (+2 more)

### Community 118 - "EditProduct"
Cohesion: 0.10
Nodes (4): {closure#3}(), EditProduct, EditProductApiSaveSanitizationTest, EditProductImmutableFieldsTest

### Community 119 - "ManufacturerResource"
Cohesion: 0.11
Nodes (5): ManufacturerResource, CreateManufacturer, EditManufacturer, ManufacturerForm, ManufacturersTable

### Community 122 - "ProductImportBatchesStatusEnum"
Cohesion: 0.05
Nodes (29): ProductImportBatchesStatusEnum, CANCELED, COMPLETED, FAILED, NEW, PARTIAL_FAILED, PROCESSING, ProductImportItemsStatusEnum (+21 more)

### Community 124 - "autoload-dev"
Cohesion: 0.67
Nodes (3): autoload-dev, psr-4, Tests\\

### Community 129 - "helpers.php"
Cohesion: 0.06
Nodes (25): {closure#1}(), {closure#11}(), {closure#12}(), {closure#24}(), {closure#2}(), clear_telephone(), decode_html_entities(), escape_special_html() (+17 more)

### Community 132 - "2026_02_23_124552_add_jsonb_indexes_to_product_delete_items_table.php"
Cohesion: 0.19
Nodes (3): {closure#1}(), {closure#1}(), {closure#2}()

### Community 143 - "NormalizesSeoSlug"
Cohesion: 0.11
Nodes (9): HasCyrillicTransliterationMaps, NormalizesSeoSlug, DefaultSeoSlugService, DeSeoSlugService, EnSeoSlugService, ProductSeoKeywordService, RuSeoSlugService, UaSeoSlugService (+1 more)

### Community 146 - "compilerOptions"
Cohesion: 0.07
Nodes (29): compilerOptions, allowImportingTsExtensions, allowJs, allowSyntheticDefaultImports, baseUrl, declaration, downlevelIteration, esModuleInterop (+21 more)

### Community 149 - "package.json"
Cohesion: 0.07
Nodes (27): author, email, name, devDependencies, concurrently, laravel-vite-plugin, tailwindcss, @tailwindcss/vite (+19 more)

### Community 174 - "AiTranslationService"
Cohesion: 0.08
Nodes (6): AiTranslationService, BrandDescriptionAiTranslatorService, BrandNameAiTranslatorService, CategoryNameAiTranslatorService, ProductNameAiTranslatorService, AiTranslationServiceRoutingTest

### Community 178 - "ProcessProductRestoreBatchJobTest.php"
Cohesion: 0.11
Nodes (13): channel(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#2}(), {closure#3}(), {closure#4}() (+5 more)

### Community 190 - "Filament\Schemas\Schema"
Cohesion: 0.05
Nodes (9): {closure#2}(), {closure#2}(), {closure#3}(), {closure#7}(), {closure#2}(), ProductDeleteForm, ProductImportBatchForm, ProductUpdateBatchForm (+1 more)

### Community 193 - "Filament\Resources\Pages\CreateRecord"
Cohesion: 0.06
Nodes (8): CreateCategory, CategoryForm, CreateShop, EditShop, ShopResource, CreateUser, EditUser, UserResource

### Community 199 - ".handle"
Cohesion: 0.20
Nodes (4): LogFilamentErrors, SetDefaultLocalePrefix, get_allowed_locales(), string_to_array()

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
- **110 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Product` connect `Product` to `ProductToAttribute`, `ProcessCatalogProductRestoreBatchJobTest.php`, `ProductsTable.php`, `Illuminate\Support\Facades\Log`, `ProductBackupRestoreService`, `ProductShopBindingService`, `Illuminate\Database\Eloquent\Model`, `Category`, `Manufacturer`, `ProductBackups`, `ProcessProductExportItemJob`, `ProductImportItemsRestoreFromBackupTest.php`, `ProcessProductUpdateItemJob`, `ShopLanguage`, `ProductImportItemsRelationManager.php`, `ProcessProductImportBatchJobExcelFullCycleDuplicatesTest.php`, `ProductImportItemsRelationManager`, `ProductUpdateBatchesStatusEnum`, `ProductBackupPayloadRestoreService`, `ProductShopBindingServiceAttributeTranslationTest.php`, `Illuminate\Database\Schema\Blueprint`, `Shop`, `ProductsTableDeleteQueueTest.php`, `SingleProductExportToShopOneLiveTest.php`, `ProcessProductUpdateBatchJob.php`, `ProductShop`, `Illuminate\Http\Client\Response`, `ProductPayloadBuilderService.php`, `ProcessAttributeNameTranslationJob`, `ProductForm`, `AiTranslationService`, `ProductExportItemsStatusEnum`, `ProcessProductImportBatchJob`, `ProcessProductRestoreBatchJobTest.php`, `ProductUpdateBatch`, `ProcessProductImportBatchJob.php`, `ProductSearchTablesTest.php`, `ProcessProductDeleteBatchJob`, `ProcessProductDeleteBatchJob.php`, `AiTranslationHashCacheServicesTest.php`, `PHPUnit\Framework\TestCase`, `ProductUpdateQueueService`, `Filament\Tables\Table`, `AttributeDescription`, `ProductAttributeTextAiTranslatorService`, `ProductEditPersistenceService`, `ProductDescriptionAiTranslatorService`, `string_value`, `ProcessProductUpdateBatchJob`, `ProcessProductExportItemJobFailureTest.php`, `ProductTranslationDispatchTest`, `ProcessProductImportBatchJobExcelFullCycleDuplicatesTest`, `.seedDeleteItem`, `Illuminate\Support\Str`, `.parent`, `ProcessProductImportBatchSeoUrlsLanguagesTest`, `ProductUpdateQueueService.php`, `ProductBatchJobsErrorAuditTest`, `EditProduct`?**
  _High betweenness centrality (0.113) - this node is a cross-community bridge._
- **What connects `EXCEL_FILE`, `GOOGLE_SHEET`, `ADMIN_PANEL` to the rest of the system?**
  _76 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `ProductToAttribute` be split into smaller, more focused modules?**
  _Cohesion score 0.032301032301032304 - nodes in this community are weakly interconnected._
- **Why does `Shop` connect `Shop` to `TestCase`, `ProcessCatalogProductRestoreBatchJobTest.php`, `ProductsTable.php`, `Illuminate\Support\Facades\Log`, `ProductShopBindingService`, `Illuminate\Database\Eloquent\Model`, `Category`, `Manufacturer`, `ProcessProductExportItemJob`, `ProcessProductUpdateItemJob`, `ShopLanguage`, `ProductImportItemsRelationManager.php`, `ProductImportItemsRelationManager`, `ProductUpdateItem`, `ProductShopBindingServiceAttributeTranslationTest.php`, `ProductDeleteItem`, `Illuminate\Database\Schema\Blueprint`, `AttributesTable.php`, `CategoriesTable.php`, `ProductImportBatch`, `SingleProductExportToShopOneLiveTest.php`, `CommonTextFormTrait`, `ProductShop`, `Illuminate\Http\Client\Response`, `InteractsWithShopApi`, `ProductForm`, `ProcessProductImportBatchJob`, `ProductUpdateBatch`, `ProcessProductImportBatchJob.php`, `Product`, `Filament\Tables\Table`, `Filament\Schemas\Schema`, `AttributeDescription`, `Illuminate\Database\Eloquent\Collection`, `string_value`, `ProcessProductExportItemJobFailureTest.php`, `.seedDeleteItem`, `Illuminate\Support\Str`, `.parent`?**
  _High betweenness centrality (0.078) - this node is a cross-community bridge._
- **Should `TestCase` be split into smaller, more focused modules?**
  _Cohesion score 0.04149620105201637 - nodes in this community are weakly interconnected._
- **Why does `Category` connect `Category` to `ProductToAttribute`, `TestCase`, `CategoryDescriptionAiTranslatorService`, `ProductsTable.php`, `ProcessProductImportBatchJobCategoryTreeTest`, `CategoriesTable`, `ProductShopBindingService`, `Illuminate\Database\Eloquent\Model`, `Manufacturer`, `.applyLocalManufacturerBrandUpdates`, `ShopLanguage`, `ProductImportItemsRelationManager.php`, `ProcessProductImportBatchJobExcelFullCycleDuplicatesTest.php`, `ProductImportItemsRelationManager`, `ProductBackupPayloadRestoreService`, `ProductShopBindingServiceAttributeTranslationTest.php`, `Illuminate\Database\Schema\Blueprint`, `CategoriesTable.php`, `ProcessProductUpdateBatchJob.php`, `ListCategories.php`, `CategoryDescription`, `ProductPayloadBuilderService.php`, `.getCategoryLabelsByIds`, `AiTranslationService`, `ProcessProductImportBatchJob`, `ProcessProductImportBatchJob.php`, `ProductSearchTablesTest.php`, `AiTranslationHashCacheServicesTest.php`, `PHPUnit\Framework\TestCase`, `ProductShopBindingServiceExternalMappingsTest.php`, `Filament\Tables\Table`, `Filament\Schemas\Schema`, `Filament\Resources\Pages\CreateRecord`, `ShopLanguage.php`, `AttributeDescription`, `Filament\Resources\Pages\EditRecord`, `ProductResourceOptionsService.php`, `ProductEditPersistenceService`, `.parent`, `EditProduct`?**
  _High betweenness centrality (0.061) - this node is a cross-community bridge._
- **Should `ProcessCatalogProductRestoreBatchJobTest.php` be split into smaller, more focused modules?**
  _Cohesion score 0.1111111111111111 - nodes in this community are weakly interconnected._