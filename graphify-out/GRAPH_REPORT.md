# Graph Report - strateg-export-products  (2026-12-14)

## Corpus Check
- 371 files · ~142,998 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 36 file(s) not represented in the graph (top: (none) 18, .xml 9, .neon 7)

## Summary
- 4008 nodes · 9443 edges · 221 communities (108 shown, 113 thin omitted)
- Extraction: 99% EXTRACTED · 1% INFERRED · 0% AMBIGUOUS · INFERRED: 111 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `6f9676c6`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- ProductShopBindingService.php
- TestCase
- ProductImportItemProductLinkingTest.php
- ProductsTable.php
- Illuminate\Support\Facades\Log
- AttributesTable.php
- ProductShopBindingService
- Illuminate\Database\Eloquent\Relations\BelongsTo
- Manufacturer
- AttributeDescription
- ProductImportItem
- ProductBackups
- ProcessProductExportItemJob
- ProcessProductUpdateItemJob
- ShopLanguage
- ProductImportItemsRelationManager.php
- Attribute
- ProductImportItemsRelationManager
- ProductUpdateBatchesStatusEnum
- ProductUpdateItem
- Illuminate\Database\Eloquent\Model
- ProductDeleteItem
- Illuminate\Support\Facades\Schema
- Illuminate\Database\Schema\Blueprint
- Product
- PHPUnit\Framework\TestCase
- ProcessCatalogProductRestoreItemJob
- Illuminate\Database\Capsule\Manager
- CategoriesTable.php
- ProductImportBatch
- ManufacturersTable.php
- CreateProduct.php
- ProcessProductShopBindingJob
- Filament\Schemas\Schema
- ProcessProductUpdateBatchJob.php
- ProductShop
- Shop
- ProductExportItem
- ProductPayloadBuilderService.php
- EditProduct.php
- ProductsTable
- ProductDeleteQueueService
- InteractsWithShopApi
- Illuminate\Database\Eloquent\Collection
- ProductForm
- ProcessProductExportItemJobShopScopePayloadTest.php
- ProcessProductUpdateItemJob.php
- ProcessProductImportBatchJob
- ProductUpdateBatch
- ProductUpdateBatchResource
- ProcessProductImportBatchJobCategoryTreeTest
- ProcessProductDeleteBatchJob
- ProductForm.php
- ProcessProductDeleteBatchJob.php
- AiTranslationHashCacheServicesTest.php
- ProductUpdateQueueService
- Filament\Tables\Table
- User
- ProductUpdateQueueService.php
- ShopLanguage.php
- ProductDeleteItemsStatusEnum
- ProductResourceOptionsService.php
- Illuminate\Http\Client\Response
- BrandForm
- BrandsTable.php
- Illuminate\Support\Collection
- CreateProductImportBatchGoogleSheetsAsyncTest
- ProductDeletesTable.php
- Throwable
- Category
- ProductShop.php
- ProductBackupRestoreService
- ProductDeleteBatchesStatusEnum
- ProcessProductUpdateBatchJob
- ProductImportBatchesStatusEnum
- EditProductExternalProductIdTest.php
- ProductDeleteBatch
- ProcessProductExportItemJobFailureTest.php
- Filament\Forms\Components\DateTimePicker
- ManufacturerForm
- ProductExportRecoveryServiceTest.php
- ProcessProductImportBatchJobAutoBindShopIdTest.php
- ProductImportBatchesTable
- ProductExportItemsStatusEnum
- ProcessProductImportBatchJobExcelFullCycleDuplicatesTest
- .saveEditedProduct
- .seedDeleteItem
- ProductImportItemsDeleteVisibilityTest
- Category.php
- ProductExportQueueServiceTest.php
- ProductUpdateItemsStatusEnum
- OpaChirikPanelProvider.php
- CreateProductDelete
- ViewProductDeleteBatch.php
- ProductUpdateQueueServiceTest.php
- Filament\Resources\Pages\ListRecords
- ProductNameAiTranslatorService
- ProcessProductExportItemJobShopScopePayloadTest
- ProcessProductImportBatchSeoUrlsLanguagesTest
- ProductBatchErrorAuditServiceTest.php
- ProcessProductUpdateItemJobBackupFlowTest.php
- ProductExportRecoveryService.php
- .getShopLanguageOptions
- CreateProductUpdateBatch
- UsersTable.php
- TestIsolationGuardTest
- ProductBackupRestoreServiceUnusedSelectionTest
- Filament\Resources\RelationManagers\RelationManager
- 2026_02_19_190100_create_manufacturers_tables.php
- EditProduct
- ManufacturerNameAiTranslatorService
- ProductDescriptionAiTranslatorService
- .test_it_queues_only_products_with_valid_external_backups_and_creates_failed_items_for_others
- ProcessProductImportBatchJobExcelFullCycleDuplicatesTest.php
- ProcessProductRestoreBatchJobTest
- autoload-dev
- .getAttributeOptionsByScope
- .getManufacturerOptionsByScope
- helpers.php
- NormalizesSeoSlug
- compilerOptions
- package.json
- ProcessProductImportBatchJob.php
- CategoryResource
- CreateProductImportBatch
- AiTranslationService
- ProcessProductRestoreBatchJobTest.php
- CategoryForm.php
- CategoryDescriptionAiTranslatorService
- ShopResource
- .handle
- ApiTelegramMessageService
- UserResource
- ProductEditPersistenceService
- require
- AttributeResource
- AiDbCachedTranslatorAbstract
- BrandNameAiTranslatorService
- TelegramChatMessageActionEnum
- composer.json
- NamingConventionSniff
- ProductTranslationDispatchTest
- ProductImportPayloadTranslationService
- require-dev
- Longman\TelegramBot\Entities\Update
- bootstrap/app.php
- scripts
- File
- config
- Strateg Export Products
- ProcessProductImportBatchJobGoogleSheetsAsyncExportTest
- AppServiceProvider.php
- psr-4
- OpenAiRelationsTrait.php
- OpenAiTranslatorService
- .parent
- Filament\Resources\Pages\CreateRecord
- 0001_01_01_000000_create_users_table.php
- clear_telephone
- category-children-browser.blade.php
- category-children-browser-node.blade.php
- vite-env.d.ts
- Controller.php
- 2026_02_19_190200_create_brands_tables.php
- 2025_12_04_124023_add_lastname_telephone_avatar_is_active_fields_to_users_table.php
- 2025_12_04_215352_add_jsonb_indexes_to_product_import_items_table.php
- EditProductAttributeNullLanguagePersistenceTest.php
- .normalizeHeaderKey
- ProductImportItemsStatusEnum

## God Nodes (most connected - your core abstractions)
1. `Product` - 230 edges
2. `Shop` - 180 edges
3. `ProductShop` - 123 edges
4. `ProductImportItem` - 122 edges
5. `ProductImportBatch` - 109 edges
6. `ShopLanguage` - 106 edges
7. `Category` - 103 edges
8. `ProcessProductImportBatchJob` - 97 edges
9. `ProductUpdateItem` - 85 edges
10. `ProductShopBindingService` - 81 edges

## Surprising Connections (you probably didn't know these)
- `{closure#2}()` --calls--> `Shop`  [EXTRACTED]
  app-code/app/app/Filament/Resources/Catalog/Attributes/Schemas/AttributeForm.php → app-code/app/app/Models/Shops/Shop.php
- `{closure#3}()` --references--> `Attribute`  [EXTRACTED]
  app-code/app/app/Filament/Resources/Catalog/Attributes/Tables/AttributesTable.php → app-code/app/app/Models/Attributes/Attribute.php
- `{closure#6}()` --references--> `Attribute`  [EXTRACTED]
  app-code/app/app/Filament/Resources/Catalog/Attributes/Tables/AttributesTable.php → app-code/app/app/Models/Attributes/Attribute.php
- `{closure#7}()` --references--> `Attribute`  [EXTRACTED]
  app-code/app/app/Filament/Resources/Catalog/Attributes/Tables/AttributesTable.php → app-code/app/app/Models/Attributes/Attribute.php
- `{closure#8}()` --calls--> `Shop`  [EXTRACTED]
  app-code/app/app/Filament/Resources/Catalog/Attributes/Tables/AttributesTable.php → app-code/app/app/Models/Shops/Shop.php

## Import Cycles
- None detected.

## Communities (221 total, 113 thin omitted)

### Community 0 - "ProductShopBindingService.php"
Cohesion: 0.03
Nodes (33): {closure#18}(), ProductDiscount, ProductImage, ProductSpecial, ProductToAttribute, SeoUrl, {closure#1}(), {closure#18}() (+25 more)

### Community 1 - "TestCase"
Cohesion: 0.03
Nodes (36): CategoryAttributeDeletionCascadeTest, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), ExampleTest, OpaChirikPanelLoginPageLoadsTest, {closure#1}() (+28 more)

### Community 3 - "ProductsTable.php"
Cohesion: 0.04
Nodes (55): {closure#1}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#17}(), {closure#18}(), {closure#20}(), {closure#21}() (+47 more)

### Community 4 - "Illuminate\Support\Facades\Log"
Cohesion: 0.15
Nodes (4): ProcessAttributeNameTranslationJob, ProcessCategoryNameTranslationJob, ProcessProductRestoreBatchJob, ProcessProductTranslationJob

### Community 5 - "AttributesTable.php"
Cohesion: 0.12
Nodes (10): {closure#1}(), {closure#10}(), {closure#11}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}() (+2 more)

### Community 6 - "ProductShopBindingService"
Cohesion: 0.08
Nodes (3): {closure#11}(), {closure#4}(), ProductShopBindingService

### Community 7 - "Illuminate\Database\Eloquent\Relations\BelongsTo"
Cohesion: 0.05
Nodes (5): AttributeShop, BrandShop, CategoryShop, ManufacturerShop, UserGroupToShop

### Community 8 - "Manufacturer"
Cohesion: 0.04
Nodes (16): BrandsTable, {closure#3}(), {closure#6}(), {closure#7}(), ManufacturersTable, Brand, {closure#1}(), {closure#2}() (+8 more)

### Community 9 - "AttributeDescription"
Cohesion: 0.05
Nodes (7): {closure#7}(), AttributeDescription, BrandDescription, CategoryDescription, ManufacturerDescription, CatalogEntityShopScopedDuplicationTest, ProductShopBindingServiceAttributeTranslationTest

### Community 10 - "ProductImportItem"
Cohesion: 0.06
Nodes (24): {closure#10}(), {closure#11}(), {closure#12}(), {closure#14}(), {closure#21}(), {closure#22}(), {closure#31}(), {closure#33}() (+16 more)

### Community 11 - "ProductBackups"
Cohesion: 0.08
Nodes (4): ProductBackups, ProductImportItemsRestoreFromBackupTest, channel(), ProductBackupsRetentionTest

### Community 15 - "ShopLanguage"
Cohesion: 0.06
Nodes (5): {closure#112}(), ShopLanguage, ProductEditStateBuilderService, {closure#15}(), {closure#9}()

### Community 16 - "ProductImportItemsRelationManager.php"
Cohesion: 0.03
Nodes (17): {closure#1}(), {closure#24}(), {closure#63}(), {closure#70}(), {closure#74}(), {closure#79}(), {closure#80}(), {closure#81}() (+9 more)

### Community 17 - "Attribute"
Cohesion: 0.09
Nodes (6): AttributesTable, Attribute, {closure#1}(), {closure#2}(), AiTranslationCacheRelationTrait, SeoUrlRelationTrait

### Community 18 - "ProductImportItemsRelationManager"
Cohesion: 0.08
Nodes (9): {closure#23}(), {closure#41}(), {closure#42}(), {closure#43}(), {closure#44}(), {closure#45}(), {closure#92}(), ProductImportItemsRelationManager (+1 more)

### Community 19 - "ProductUpdateBatchesStatusEnum"
Cohesion: 0.07
Nodes (17): ProductUpdateBatchesStatusEnum, CANCELED, COMPLETED, FAILED, NEW, PARTIAL_FAILED, PROCESSING, ProcessCatalogProductRestoreBatchJob (+9 more)

### Community 20 - "ProductUpdateItem"
Cohesion: 0.05
Nodes (22): {closure#10}(), {closure#11}(), {closure#14}(), {closure#16}(), {closure#17}(), {closure#18}(), {closure#19}(), {closure#20}() (+14 more)

### Community 21 - "Illuminate\Database\Eloquent\Model"
Cohesion: 0.07
Nodes (5): EditAttribute, {closure#2}(), EditProductDelete, EditPageTrait, {closure#1}()

### Community 23 - "ProductDeleteItem"
Cohesion: 0.12
Nodes (13): {closure#1}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#3}(), {closure#4}(), {closure#5}() (+5 more)

### Community 24 - "Illuminate\Support\Facades\Schema"
Cohesion: 0.02
Nodes (33): {closure#1}(), {closure#2}(), {closure#1}(), {closure#1}(), {closure#1}(), {closure#1}(), {closure#1}(), {closure#1}() (+25 more)

### Community 25 - "Illuminate\Database\Schema\Blueprint"
Cohesion: 0.04
Nodes (88): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}() (+80 more)

### Community 26 - "Product"
Cohesion: 0.10
Nodes (15): {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#4}(), {closure#44}(), {closure#48}(), {closure#49}() (+7 more)

### Community 27 - "PHPUnit\Framework\TestCase"
Cohesion: 0.17
Nodes (4): EditProductImmutableFieldsTest, ProductFormImmutableFieldsTest, ExampleTest, ProductUpdateItemsNoInlineEditTest

### Community 29 - "Illuminate\Database\Capsule\Manager"
Cohesion: 0.09
Nodes (3): channel(), ProductsTableDeleteQueueTest, setUser()

### Community 30 - "CategoriesTable.php"
Cohesion: 0.08
Nodes (15): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}() (+7 more)

### Community 31 - "ProductImportBatch"
Cohesion: 0.08
Nodes (18): {closure#2}(), {closure#3}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}() (+10 more)

### Community 32 - "ManufacturersTable.php"
Cohesion: 0.12
Nodes (10): {closure#1}(), {closure#10}(), {closure#11}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}() (+2 more)

### Community 34 - "ProcessProductShopBindingJob"
Cohesion: 0.12
Nodes (4): ProcessProductShopBindingJob, channel(), ProcessProductShopBindingJobLoggingTest, ProcessProductShopBindingJobTest

### Community 35 - "Filament\Schemas\Schema"
Cohesion: 0.10
Nodes (9): ProductDeleteForm, ProductImportBatchForm, ShopLanguageForm, ShopLanguagesRelationManager, ShopForm, CommonTextFormTrait, ImageFormTrait, ToggleCheckboxFormTrait (+1 more)

### Community 36 - "ProcessProductUpdateBatchJob.php"
Cohesion: 0.08
Nodes (3): {closure#1}(), {closure#16}(), {closure#24}()

### Community 37 - "ProductShop"
Cohesion: 0.07
Nodes (10): {closure#41}(), {closure#45}(), {closure#69}(), {closure#76}(), {closure#13}(), {closure#20}(), {closure#36}(), {closure#52}() (+2 more)

### Community 38 - "Shop"
Cohesion: 0.10
Nodes (6): {closure#12}(), {closure#26}(), {closure#31}(), ProcessProductDeleteItemJob, Shop, ProductShopReadModelTest

### Community 39 - "ProductExportItem"
Cohesion: 0.14
Nodes (4): {closure#4}(), ProductExportItem, ProductExportQueueService, ProductExportItemBatchableCompatibilityTest

### Community 40 - "ProductPayloadBuilderService.php"
Cohesion: 0.09
Nodes (7): {closure#10}(), {closure#11}(), {closure#15}(), {closure#2}(), {closure#20}(), {closure#23}(), {closure#3}()

### Community 41 - "EditProduct.php"
Cohesion: 0.06
Nodes (7): {closure#20}(), ProductDescription, {closure#1}(), {closure#12}(), {closure#26}(), {closure#6}(), ProductSearchTablesTest

### Community 44 - "InteractsWithShopApi"
Cohesion: 0.16
Nodes (3): {closure#1}(), InteractsWithShopApi, validate_url()

### Community 45 - "Illuminate\Database\Eloquent\Collection"
Cohesion: 0.15
Nodes (8): {closure#12}(), {closure#20}(), {closure#12}(), {closure#52}(), {closure#54}(), {closure#56}(), {closure#58}(), {closure#60}()

### Community 47 - "ProcessProductExportItemJobShopScopePayloadTest.php"
Cohesion: 0.07
Nodes (24): {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#17}() (+16 more)

### Community 50 - "ProductUpdateBatch"
Cohesion: 0.08
Nodes (13): {closure#2}(), {closure#3}(), {closure#13}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+5 more)

### Community 51 - "ProductUpdateBatchResource"
Cohesion: 0.13
Nodes (5): ProductUpdateBatchResource, ProductUpdateBatchForm, {closure#7}(), {closure#8}(), ProductUpdateBatchesTable

### Community 56 - "ProductForm.php"
Cohesion: 0.07
Nodes (10): {closure#1}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#17}(), {closure#18}(), {closure#19}(), {closure#2}() (+2 more)

### Community 62 - "Filament\Tables\Table"
Cohesion: 0.08
Nodes (10): AdminNavigationGroupEnum, Catalog, ProductManagement, Shops, Users, BrandResource, ManufacturerResource, ProductImportBatchResource (+2 more)

### Community 63 - "User"
Cohesion: 0.07
Nodes (6): {closure#1}(), User, AiPromptHasherService, UserFactory, DatabaseSeeder, ViewProductImportBatchItemsPageTest

### Community 64 - "ProductUpdateQueueService.php"
Cohesion: 0.09
Nodes (9): ProductUpdateBatchesSourceTypeEnum, CSV_FILE, EDIT_PRODUCT_API, EXCEL_FILE, GOOGLE_SHEET, LOCAL_PRODUCTS, ListProductUpdateBatches, {closure#3}() (+1 more)

### Community 65 - "ShopLanguage.php"
Cohesion: 0.17
Nodes (6): {closure#1}(), {closure#2}(), {closure#4}(), {closure#5}(), {closure#8}(), {closure#9}()

### Community 66 - "ProductDeleteItemsStatusEnum"
Cohesion: 0.11
Nodes (11): ProductDeleteBatchesSourceTypeEnum, ADMIN_PANEL, EXCEL_FILE, GOOGLE_SHEET, LOCAL_PRODUCTS, ProductDeleteItemsStatusEnum, DELETED, FAILED (+3 more)

### Community 67 - "ProductResourceOptionsService.php"
Cohesion: 0.05
Nodes (12): {closure#1}(), {closure#11}(), {closure#13}(), {closure#14}(), {closure#19}(), {closure#2}(), {closure#3}(), {closure#4}() (+4 more)

### Community 68 - "Illuminate\Http\Client\Response"
Cohesion: 0.23
Nodes (6): {closure#1}(), {closure#1}(), {closure#2}(), {closure#5}(), {closure#4}(), {closure#5}()

### Community 69 - "BrandForm"
Cohesion: 0.22
Nodes (3): CreateBrand, EditBrand, BrandForm

### Community 70 - "BrandsTable.php"
Cohesion: 0.12
Nodes (8): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#4}(), {closure#5}(), {closure#8}(), {closure#9}()

### Community 71 - "Illuminate\Support\Collection"
Cohesion: 0.12
Nodes (9): {closure#15}(), {closure#16}(), {closure#8}(), {closure#9}(), {closure#22}(), {closure#26}(), {closure#29}(), {closure#10}() (+1 more)

### Community 73 - "ProductDeletesTable.php"
Cohesion: 0.15
Nodes (4): ProductDeleteResource, {closure#6}(), {closure#7}(), ProductDeletesTable

### Community 77 - "Category"
Cohesion: 0.08
Nodes (6): {closure#5}(), {closure#6}(), CategoriesTable, {closure#16}(), Category, CategoryFormExternalCategoryIdTest

### Community 80 - "ProductDeleteBatchesStatusEnum"
Cohesion: 0.25
Nodes (7): ProductDeleteBatchesStatusEnum, CANCELED, COMPLETED, FAILED, NEW, PARTIAL_FAILED, PROCESSING

### Community 81 - "ProcessProductUpdateBatchJob"
Cohesion: 0.08
Nodes (3): ProcessProductUpdateBatchJob, ProcessProductUpdateBatchJobLocalCreateOnMissingTest, ProductUpdateInstructionsLogicTest

### Community 82 - "ProductImportBatchesStatusEnum"
Cohesion: 0.17
Nodes (9): ProductImportBatchesStatusEnum, CANCELED, COMPLETED, FAILED, NEW, PARTIAL_FAILED, PROCESSING, {closure#1}() (+1 more)

### Community 84 - "ProductDeleteBatch"
Cohesion: 0.12
Nodes (7): {closure#2}(), {closure#3}(), {closure#3}(), {closure#4}(), {closure#5}(), ProductDeleteBatch, ProductDeleteQueueServiceTest

### Community 85 - "ProcessProductExportItemJobFailureTest.php"
Cohesion: 0.05
Nodes (44): {closure#1}(), {closure#1}(), {closure#10}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+36 more)

### Community 87 - "ManufacturerForm"
Cohesion: 0.22
Nodes (3): CreateManufacturer, EditManufacturer, ManufacturerForm

### Community 88 - "ProductExportRecoveryServiceTest.php"
Cohesion: 0.24
Nodes (4): {closure#1}(), {closure#2}(), {closure#3}(), ProductExportRecoveryServiceTest

### Community 90 - "ProductImportBatchesTable"
Cohesion: 0.27
Nodes (3): {closure#7}(), ProductImportBatchesTable, ProductImportBatchStatusTableTest

### Community 91 - "ProductExportItemsStatusEnum"
Cohesion: 0.11
Nodes (8): ProductExportItemsStatusEnum, EXPORTED, FAILED, NORMALIZED, PARTIAL_FAILED, PROCESSING, QUEUED, {closure#3}()

### Community 96 - "Category.php"
Cohesion: 0.24
Nodes (6): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}()

### Community 97 - "ProductExportQueueServiceTest.php"
Cohesion: 0.20
Nodes (6): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), ProductExportQueueServiceTest

### Community 98 - "ProductUpdateItemsStatusEnum"
Cohesion: 0.25
Nodes (7): ProductUpdateItemsStatusEnum, FAILED, NEW, NORMALIZED, NOT_QUEUED, PROCESSING, SUCCESSED

### Community 101 - "ViewProductDeleteBatch.php"
Cohesion: 0.36
Nodes (3): {closure#1}(), {closure#2}(), ViewProductDeleteBatch

### Community 102 - "ProductUpdateQueueServiceTest.php"
Cohesion: 0.25
Nodes (7): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}()

### Community 103 - "Filament\Resources\Pages\ListRecords"
Cohesion: 0.06
Nodes (9): ListAttributes, ListBrands, ListManufacturers, ListProducts, ProductResource, ListProductDeletes, ListProductImportBatches, ListShops (+1 more)

### Community 108 - "ProductBatchErrorAuditServiceTest.php"
Cohesion: 0.22
Nodes (4): {closure#1}(), {closure#2}(), {closure#3}(), ProductBatchErrorAuditServiceTest

### Community 109 - "ProcessProductUpdateItemJobBackupFlowTest.php"
Cohesion: 0.17
Nodes (10): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}(), {closure#8}() (+2 more)

### Community 110 - "ProductExportRecoveryService.php"
Cohesion: 0.13
Nodes (5): ProcessQueueOnceCommand, RecoverStaleProductExportsCommand, {closure#1}(), {closure#2}(), ProductExportRecoveryService

### Community 112 - "CreateProductUpdateBatch"
Cohesion: 0.13
Nodes (7): {closure#1}(), {closure#2}(), ViewProductImportBatch, CreateProductUpdateBatch, {closure#1}(), {closure#2}(), ViewProductUpdateBatch

### Community 113 - "UsersTable.php"
Cohesion: 0.10
Nodes (10): ShopLanguagesTable, ShopsTable, BooleanFilterTrait, FieldOptionResolverTrait, BooleanTableTrait, CommonTextTableTrait, DateTableTrait, ImageTableTrait (+2 more)

### Community 117 - "2026_02_19_190100_create_manufacturers_tables.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 118 - "EditProduct"
Cohesion: 0.11
Nodes (3): {closure#3}(), EditProduct, EditProductApiSaveSanitizationTest

### Community 122 - "ProcessProductImportBatchJobExcelFullCycleDuplicatesTest.php"
Cohesion: 0.06
Nodes (27): ProductImportBatchesSourceTypeEnum, ADMIN_PANEL, CSV_FILE, EXCEL_FILE, GOOGLE_SHEET, {closure#1}(), {closure#10}(), {closure#11}() (+19 more)

### Community 124 - "autoload-dev"
Cohesion: 0.67
Nodes (3): autoload-dev, psr-4, Tests\\

### Community 129 - "helpers.php"
Cohesion: 0.07
Nodes (21): {closure#11}(), {closure#12}(), {closure#24}(), decode_html_entities(), escape_special_html(), from_json(), get_now_date(), json_decode_throw() (+13 more)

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
Cohesion: 0.10
Nodes (5): CategoryResource, CreateCategory, EditCategory, ListCategories, CategoryForm

### Community 174 - "AiTranslationService"
Cohesion: 0.08
Nodes (6): AiTranslationService, AttributeDescriptionAiTranslatorService, BrandDescriptionAiTranslatorService, CategoryNameAiTranslatorService, ManufacturerDescriptionAiTranslatorService, AiTranslationServiceRoutingTest

### Community 178 - "ProcessProductRestoreBatchJobTest.php"
Cohesion: 0.11
Nodes (13): channel(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#2}(), {closure#3}(), {closure#4}() (+5 more)

### Community 190 - "CategoryForm.php"
Cohesion: 0.06
Nodes (5): {closure#2}(), {closure#2}(), {closure#3}(), {closure#7}(), {closure#2}()

### Community 193 - "ShopResource"
Cohesion: 0.14
Nodes (3): CreateShop, EditShop, ShopResource

### Community 199 - ".handle"
Cohesion: 0.19
Nodes (5): LogFilamentErrors, SetDefaultLocalePrefix, get_allowed_locales(), string_to_array(), string_value()

### Community 203 - "UserResource"
Cohesion: 0.15
Nodes (3): CreateUser, EditUser, UserResource

### Community 205 - "require"
Cohesion: 0.13
Nodes (15): require, ext-pdo, ext-xhprof, filament/filament, laravel/framework, laravel-lang/lang, laravel/tinker, livewire/livewire (+7 more)

### Community 210 - "AttributeResource"
Cohesion: 0.15
Nodes (3): AttributeResource, CreateAttribute, AttributeForm

### Community 214 - "TelegramChatMessageActionEnum"
Cohesion: 0.15
Nodes (12): TelegramChatMessageActionEnum, CHOOSE_STICKER, FIND_LOCATION, RECORD_VIDEO, RECORD_VIDEO_NOTE, RECORD_VOICE, TYPING, UPLOAD_DOCUMENT (+4 more)

### Community 215 - "composer.json"
Cohesion: 0.15
Nodes (12): authors, description, extra, laravel, keywords, dont-discover, license, minimum-stability (+4 more)

### Community 219 - "ProductImportPayloadTranslationService"
Cohesion: 0.10
Nodes (3): AiTranslationPromptBuilderService, ProductImportPayloadTranslationService, FakeAiTranslationService

### Community 227 - "require-dev"
Cohesion: 0.18
Nodes (11): require-dev, barryvdh/laravel-debugbar, fakerphp/faker, filament/upgrade, larastan/larastan, laravel/pail, laravel/pint, laravel/sail (+3 more)

### Community 232 - "Longman\TelegramBot\Entities\Update"
Cohesion: 0.38
Nodes (5): get_telegram_doc(), get_telegram_message(), get_telegram_photo(), is_telegram_has_doc(), is_telegram_has_photo()

### Community 236 - "bootstrap/app.php"
Cohesion: 0.38
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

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

### Community 256 - "OpenAiTranslatorService"
Cohesion: 0.14
Nodes (4): OpenAiTranslatorService, OpenAiRateLimiterService, AttributeNameAiTranslatorService, ProductAttributeTextAiTranslatorService

### Community 258 - "Filament\Resources\Pages\CreateRecord"
Cohesion: 0.12
Nodes (4): CreateShopLanguage, EditShopLanguage, ListShopLanguages, CommonTrait

### Community 261 - "0001_01_01_000000_create_users_table.php"
Cohesion: 0.12
Nodes (5): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#1}()

### Community 262 - "clear_telephone"
Cohesion: 0.50
Nodes (4): {closure#1}(), {closure#2}(), clear_telephone(), parse_telephone()

### Community 337 - "2026_02_19_190200_create_brands_tables.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 345 - "EditProductAttributeNullLanguagePersistenceTest.php"
Cohesion: 0.25
Nodes (4): {closure#1}(), {closure#2}(), {closure#3}(), EditProductAttributeNullLanguagePersistenceTest

### Community 346 - ".normalizeHeaderKey"
Cohesion: 0.33
Nodes (3): {closure#21}(), {closure#22}(), {closure#4}()

### Community 350 - "ProductImportItemsStatusEnum"
Cohesion: 0.15
Nodes (8): ProductImportItemsStatusEnum, FAILED, NEW, NORMALIZED, NOT_QUEUED, PROCESSING, SUCCESSED, SingleProductExportToShopOneLiveTest

## Knowledge Gaps
- **76 isolated node(s):** `EXCEL_FILE`, `GOOGLE_SHEET`, `ADMIN_PANEL`, `LOCAL_PRODUCTS`, `NEW` (+71 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 1323 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **113 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Product` connect `Product` to `ProductShopBindingService.php`, `OpenAiTranslatorService`, `TestCase`, `ProductsTable.php`, `Illuminate\Support\Facades\Log`, `ProductImportItemProductLinkingTest.php`, `ProductShopBindingService`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `Manufacturer`, `AttributeDescription`, `ProductImportItem`, `ProductBackups`, `ProcessProductExportItemJob`, `ProductImportItemsRestoreFromBackupTest.php`, `ProcessProductUpdateItemJob`, `ShopLanguage`, `ProductImportItemsRelationManager.php`, `Attribute`, `ProductImportItemsRelationManager`, `ProductUpdateBatchesStatusEnum`, `Illuminate\Database\Eloquent\Model`, `ProductShopBindingServiceAttributeTranslationTest.php`, `Illuminate\Database\Schema\Blueprint`, `PHPUnit\Framework\TestCase`, `ProcessCatalogProductRestoreItemJob`, `Illuminate\Database\Capsule\Manager`, `ProcessProductImportBatchJob.php`, `CreateProduct.php`, `ProcessProductShopBindingJob`, `ProcessProductUpdateBatchJob.php`, `ProductShop`, `Shop`, `ProductPayloadBuilderService.php`, `EditProduct.php`, `ProductsTable`, `ProductForm`, `ProcessProductExportItemJobShopScopePayloadTest.php`, `ProcessProductUpdateItemJob.php`, `ProcessProductImportBatchJob`, `ProcessProductRestoreBatchJobTest.php`, `ProductUpdateBatch`, `Illuminate\Database\Eloquent\Relations\HasMany`, `ProductSearchTablesTest.php`, `ProcessProductDeleteBatchJob`, `ProductForm.php`, `ProcessProductDeleteBatchJob.php`, `AiTranslationHashCacheServicesTest.php`, `Illuminate\Config\Repository`, `ProductUpdateQueueService`, `Filament\Tables\Table`, `ProductUpdateQueueService.php`, `Illuminate\Database\Eloquent\Relations\BelongsToMany`, `ProductEditPersistenceService`, `ProductBackupRestoreService`, `ProcessProductUpdateBatchJob`, `ProcessProductExportItemJobFailureTest.php`, `ProductTranslationDispatchTest`, `ProductExportItemsStatusEnum`, `ProcessProductImportBatchJobExcelFullCycleDuplicatesTest`, `.saveEditedProduct`, `.seedDeleteItem`, `ProductImportItemsStatusEnum`, `Category.php`, `ProductUpdateQueueServiceTest.php`, `ProductNameAiTranslatorService`, `ProductsTableLocalUpdateQueueTest.php`, `ProcessProductExportItemJobShopScopePayloadTest`, `ProcessProductImportBatchSeoUrlsLanguagesTest`, `ProcessProductUpdateItemJobBackupFlowTest.php`, `ProductBackupRestoreServiceUnusedSelectionTest`, `EditProduct`, `ProductDescriptionAiTranslatorService`, `.test_it_queues_only_products_with_valid_external_backups_and_creates_failed_items_for_others`, `ProcessProductImportBatchJobExcelFullCycleDuplicatesTest.php`, `ProcessProductRestoreBatchJobTest`?**
  _High betweenness centrality (0.099) - this node is a cross-community bridge._
- **What connects `EXCEL_FILE`, `GOOGLE_SHEET`, `ADMIN_PANEL` to the rest of the system?**
  _76 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `ProductShopBindingService.php` be split into smaller, more focused modules?**
  _Cohesion score 0.03199023199023199 - nodes in this community are weakly interconnected._
- **Why does `Shop` connect `Shop` to `ProductShopBindingService.php`, `TestCase`, `ProductsTable.php`, `AttributesTable.php`, `ProductShopBindingService`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `Manufacturer`, `AttributeDescription`, `ProductImportItem`, `ProcessProductExportItemJob`, `ProcessProductUpdateItemJob`, `ProductImportItemsRelationManager.php`, `Attribute`, `ProductImportItemsRelationManager`, `ProductUpdateItem`, `Illuminate\Database\Eloquent\Model`, `ProductShopBindingServiceAttributeTranslationTest.php`, `ProductDeleteItem`, `Illuminate\Database\Schema\Blueprint`, `ProcessCatalogProductRestoreItemJob`, `CategoriesTable.php`, `ProductImportBatch`, `ManufacturersTable.php`, `ProcessProductImportBatchJob.php`, `Filament\Schemas\Schema`, `ProductShop`, `InteractsWithShopApi`, `ProductForm`, `ProcessProductExportItemJobShopScopePayloadTest.php`, `ProcessProductUpdateItemJob.php`, `ProcessProductImportBatchJob`, `ProductUpdateBatch`, `Illuminate\Database\Eloquent\Relations\HasMany`, `ProductForm.php`, `Filament\Tables\Table`, `CategoryForm.php`, `BrandsTable.php`, `Illuminate\Database\Eloquent\Relations\BelongsToMany`, `ProductShop.php`, `ProcessProductExportItemJobFailureTest.php`, `.seedDeleteItem`, `ProductImportItemsStatusEnum`, `Category.php`, `ProcessProductExportItemJobShopScopePayloadTest`, `ProcessProductUpdateItemJobBackupFlowTest.php`, `.test_it_queues_only_products_with_valid_external_backups_and_creates_failed_items_for_others`?**
  _High betweenness centrality (0.075) - this node is a cross-community bridge._
- **Should `TestCase` be split into smaller, more focused modules?**
  _Cohesion score 0.03351351351351351 - nodes in this community are weakly interconnected._
- **Why does `ProductShop` connect `ProductShop` to `ProductShopBindingService.php`, `TestCase`, `ProductsTable.php`, `Illuminate\Support\Facades\Log`, `ProductShopBindingService`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `Manufacturer`, `AttributeDescription`, `ProductImportItem`, `ProcessProductExportItemJob`, `ProcessProductUpdateItemJob`, `ShopLanguage`, `ProductImportItemsRelationManager.php`, `ProductImportItemsRelationManager`, `ProductUpdateBatchesStatusEnum`, `ProductUpdateItem`, `Illuminate\Database\Eloquent\Model`, `ProductShopBindingServiceAttributeTranslationTest.php`, `Illuminate\Database\Schema\Blueprint`, `ProcessCatalogProductRestoreItemJob`, `CreateProduct.php`, `ProcessProductShopBindingJob`, `ProcessProductUpdateBatchJob.php`, `Shop`, `ProductExportItem`, `ProductPayloadBuilderService.php`, `EditProduct.php`, `ProductsTable`, `ProductDeleteQueueService`, `ProductForm`, `ProcessProductUpdateItemJob.php`, `ProductSearchTablesTest.php`, `ProcessProductDeleteBatchJob`, `ProductForm.php`, `ProcessProductDeleteBatchJob.php`, `ProductUpdateQueueService`, `ProductUpdateQueueService.php`, `ProductDeleteItemsStatusEnum`, `Illuminate\Support\Collection`, `ProductEditPersistenceService`, `ProductShop.php`, `ProcessProductUpdateBatchJob`, `EditProductExternalProductIdTest.php`, `ProcessProductExportItemJobFailureTest.php`, `ProductExportItemsStatusEnum`, `.seedDeleteItem`, `ProductImportItemsStatusEnum`, `ProcessProductUpdateItemJobBackupFlowTest.php`, `EditProduct`, `.test_it_queues_only_products_with_valid_external_backups_and_creates_failed_items_for_others`?**
  _High betweenness centrality (0.045) - this node is a cross-community bridge._
- **Should `ProductImportItemProductLinkingTest.php` be split into smaller, more focused modules?**
  _Cohesion score 0.1111111111111111 - nodes in this community are weakly interconnected._