# Graph Report - strateg-export-products  (2026-12-23)

## Corpus Check
- 386 files · ~147,761 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 35 file(s) not represented in the graph (top: (none) 19, .xml 9, .neon 5)

## Summary
- 4220 nodes · 10281 edges · 226 communities (107 shown, 119 thin omitted)
- Extraction: 98% EXTRACTED · 2% INFERRED · 0% AMBIGUOUS · INFERRED: 229 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `d0c34c4b`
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
- ProcessProductExportItemJobShopScopePayloadTest.php
- ProductForm.php
- Attribute
- ProductBackups
- ProcessProductUpdateBatchJobLocalCreateOnMissingTest.php
- ProcessCatalogProductRestoreBatchJobTest.php
- AttributesTable.php
- ProductImportItemsRelationManager.php
- ProductImportItemsRelationManager
- ProductUpdateBatchesStatusEnum
- ProductUpdateItem
- BrandResource
- ShopLanguage
- Illuminate\Support\Collection
- Illuminate\Support\Facades\Schema
- Illuminate\Database\Schema\Blueprint
- ApiUpdateModeSchema
- ProcessProductRestoreBatchJobTest.php
- Shop
- ProductsTableDeleteQueueTest.php
- CategoriesTable.php
- ProductImportBatch
- ProductUpdateQueueService.php
- Filament\Resources\Pages\EditRecord
- ProcessProductShopBindingJobLoggingTest.php
- ProductExportItemsStatusEnum
- ProcessProductUpdateBatchJob.php
- ProductShop
- Illuminate\Http\Client\Response
- ProductExportItem
- ShopLanguage.php
- Category
- ProcessAttributeNameTranslationJob
- CatalogUpdateFieldModesTest.php
- InteractsWithShopApi
- Manufacturer
- ProductForm
- ProcessProductShopBindingJob
- ProductBatchJobsErrorAuditTest
- ProcessProductImportBatchJob
- ProductUpdateBatch
- CategoryDescription
- ProcessProductImportBatchJob.php
- InteractsWithShopApiTest.php
- ShopLanguageResource
- ProcessProductDeleteBatchJob
- Product
- ProcessProductDeleteBatchJob.php
- PHPUnit\Framework\TestCase
- Illuminate\Database\Capsule\Manager
- ProductUpdateQueueService
- ProductShopBindingServiceExternalMappingsTest.php
- Filament\Tables\Table
- User
- SdkClientGuardTest.php
- ProductDeleteQueueServiceTest.php
- ProcessProductUpdateItemJob
- .makeOpenCartExportItem
- ProductBackupRestoreService
- ProcessProductUpdateBatchJobTouchedRowsTest.php
- ProductShopBindingQueueService.php
- CategoryProduct
- ProductResourceOptionsService.php
- Throwable
- .normalizeHeaderKey
- HelpersTest
- .buildProductsPayloadFromSheetsRowBased
- string_value
- Filament\Resources\Pages\CreateRecord
- ManufacturerResource
- ProcessProductUpdateBatchJob
- ProductDeleteBatch
- ProcessProductExportItemJobFailureTest.php
- Filament\Forms\Components\DateTimePicker
- Illuminate\Database\Eloquent\Model
- ProductExportRecoveryServiceTest
- ProductDeleteQueueService
- BrandsTable.php
- ProcessProductImportBatchJobExcelFullCycleDuplicatesTest
- ProductUpdateInstructionsLogicTest
- Illuminate\Database\Eloquent\Collection
- CreateProductDelete
- ProductUpdateItemsRelationManager
- BatchErrorLogDownloadTest
- ProductExportQueueService
- OpaChirikPanelProvider.php
- Category.php
- ProcessProductExportItemJob
- ApiTelegramMessageService
- Filament\Resources\Pages\ListRecords
- ListProductUpdateBatches
- ProductUpdateBatchResource
- ProcessProductDeleteItemJobTest
- ProcessProductImportBatchSeoUrlsLanguagesTest
- ProductBatchErrorAuditServiceTest.php
- Illuminate\Support\Facades\DB
- RecoverStaleProductExportsCommand.php
- UserFactory.php
- ProductDeleteResource
- UsersTable.php
- ProductDeleteBatchesStatusEnum
- normalize_array_payload
- FakeAiTranslationService
- Filament\Schemas\Schema
- EditProduct
- CreateProduct.php
- EditProductAttributeNullLanguagePersistenceTest.php
- ProcessProductUpdateBatchJobLocalCreateOnMissingTest
- ProductImportBatchesStatusEnum
- SdkClientGuardTest
- autoload-dev
- ProductTranslationDispatchTest.php
- ProductImportPayloadTranslationService
- ProductExportRecoveryService.php
- ProductBackups.php
- helpers.php
- OpenAiTranslatorService
- 0001_01_01_000000_create_users_table.php
- .parent
- ProductUpdateInstructionsBuilder
- SingleProductExportToShopOneLiveTest.php
- 0001_01_01_000002_create_jobs_table.php
- 2026_02_19_190100_create_manufacturers_tables.php
- .saveEditedProduct
- ProcessProductExportItemJobShopScopePayloadTest
- AttributeDescriptionAiTranslatorService
- AiTranslationService.php
- ProductAttributeTextAiTranslatorService
- .getShopLanguages
- NormalizesSeoSlug
- CategoryNameAiTranslatorService
- CategoryDescriptionAiTranslatorService
- compilerOptions
- ManufacturerDescriptionAiTranslatorService
- ProductNameAiTranslatorService
- package.json
- 2026_02_23_124552_add_jsonb_indexes_to_product_delete_items_table.php
- 2026_12_23_200000_add_part_api_url_backup_prods_to_shops_table.php
- ProductExportQueueService.php
- 2025_12_04_124023_add_lastname_telephone_avatar_is_active_fields_to_users_table.php
- .getShopLanguageOptions
- 2025_12_04_215352_add_jsonb_indexes_to_product_import_items_table.php
- 2026_02_13_192252_add_jsonb_indexes_to_product_update_items_table.php
- 2026_02_19_160545_add_jsonb_indexes_to_product_export_items_table.php
- .test_it_stops_update_flow_when_backup_request_fails
- .getBrandOptionsByScope
- CategoryResource
- CreateProductImportBatch
- AiTranslationService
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
- category-children-browser.blade.php
- category-children-browser-node.blade.php
- vite-env.d.ts
- Controller.php

## God Nodes (most connected - your core abstractions)
1. `Product` - 235 edges
2. `Shop` - 191 edges
3. `ProductShop` - 135 edges
4. `ProductImportItem` - 134 edges
5. `ProductImportBatch` - 126 edges
6. `Category` - 112 edges
7. `ShopLanguage` - 110 edges
8. `TestCase` - 102 edges
9. `ProcessProductImportBatchJob` - 101 edges
10. `ProductUpdateItem` - 100 edges

## Surprising Connections (you probably didn't know these)
- `{closure#5}()` --calls--> `integer_value()`  [INFERRED]
  app-code/app/app/Models/Products/ProductBackups.php → app-code/app/app/Supports/helpers.php
- `{closure#1}()` --calls--> `string_value()`  [INFERRED]
  app-code/app/app/Models/Shops/Shop.php → app-code/app/app/Supports/helpers.php
- `{closure#5}()` --calls--> `string_value()`  [INFERRED]
  app-code/app/app/Models/Shops/Shop.php → app-code/app/app/Supports/helpers.php
- `{closure#6}()` --calls--> `string_value()`  [INFERRED]
  app-code/app/app/Models/Shops/ShopLanguage.php → app-code/app/app/Supports/helpers.php
- `{closure#10}()` --calls--> `integer_value()`  [INFERRED]
  app-code/app/app/Models/Shops/ShopLanguage.php → app-code/app/app/Supports/helpers.php

## Import Cycles
- None detected.

## Communities (226 total, 119 thin omitted)

### Community 0 - "ProductToAttribute"
Cohesion: 0.04
Nodes (17): ProductDiscount, ProductImage, ProductSpecial, ProductToAttribute, {closure#11}(), {closure#13}(), {closure#15}(), {closure#17}() (+9 more)

### Community 1 - "TestCase"
Cohesion: 0.13
Nodes (5): ExampleTest, OpaChirikPanelLoginPageLoadsTest, TestCase, ProductImportItemsEditModalStayOpenTest, RelationManagerQueryContextTest

### Community 2 - "ProductImportItem"
Cohesion: 0.07
Nodes (24): {closure#10}(), {closure#11}(), {closure#12}(), {closure#14}(), {closure#21}(), {closure#22}(), {closure#31}(), {closure#33}() (+16 more)

### Community 3 - "ManufacturersTable.php"
Cohesion: 0.12
Nodes (11): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+3 more)

### Community 4 - "Illuminate\Support\Facades\Log"
Cohesion: 0.12
Nodes (5): ProcessCatalogProductRestoreBatchJob, ProcessCategoryNameTranslationJob, ProcessProductRestoreBatchJob, ProcessProductTranslationJob, ProductPayloadBuilderService

### Community 5 - "ProductsTable.php"
Cohesion: 0.05
Nodes (42): {closure#1}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#17}(), {closure#18}(), {closure#20}(), {closure#21}() (+34 more)

### Community 6 - "ProductShopBindingService"
Cohesion: 0.08
Nodes (3): {closure#11}(), {closure#4}(), ProductShopBindingService

### Community 7 - "Illuminate\Database\Eloquent\Relations\BelongsTo"
Cohesion: 0.03
Nodes (14): {closure#2}(), AttributeShop, BrandDescription, BrandShop, CategoryShop, ManufacturerDescription, ManufacturerShop, {closure#1}() (+6 more)

### Community 8 - "ProcessProductExportItemJobShopScopePayloadTest.php"
Cohesion: 0.07
Nodes (24): {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#17}() (+16 more)

### Community 9 - "ProductForm.php"
Cohesion: 0.04
Nodes (9): {closure#2}(), {closure#2}(), {closure#3}(), {closure#7}(), {closure#2}(), {closure#1}(), {closure#14}(), {closure#15}() (+1 more)

### Community 10 - "Attribute"
Cohesion: 0.09
Nodes (3): Attribute, AttributeDescription, CatalogEntityShopScopedDuplicationTest

### Community 11 - "ProductBackups"
Cohesion: 0.07
Nodes (6): ProductBackups, ProcessCatalogProductRestoreBatchJobTest, ProcessProductRestoreBatchJobTest, ProductImportItemsRestoreFromBackupTest, channel(), ProductBackupsRetentionTest

### Community 12 - "ProcessProductUpdateBatchJobLocalCreateOnMissingTest.php"
Cohesion: 0.10
Nodes (20): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}() (+12 more)

### Community 14 - "ProcessCatalogProductRestoreBatchJobTest.php"
Cohesion: 0.07
Nodes (21): ProductUpdateItemsStatusEnum, FAILED, NEW, NORMALIZED, NOT_QUEUED, PROCESSING, SUCCESSED, {closure#1}() (+13 more)

### Community 15 - "AttributesTable.php"
Cohesion: 0.11
Nodes (11): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+3 more)

### Community 16 - "ProductImportItemsRelationManager.php"
Cohesion: 0.03
Nodes (18): {closure#1}(), {closure#112}(), {closure#24}(), {closure#63}(), {closure#70}(), {closure#74}(), {closure#79}(), {closure#80}() (+10 more)

### Community 18 - "ProductImportItemsRelationManager"
Cohesion: 0.07
Nodes (9): {closure#108}(), {closure#23}(), {closure#40}(), {closure#43}(), {closure#44}(), {closure#92}(), ProductImportItemsRelationManager, ProductImportItemsDeleteVisibilityTest (+1 more)

### Community 19 - "ProductUpdateBatchesStatusEnum"
Cohesion: 0.07
Nodes (16): ProductUpdateBatchesStatusEnum, CANCELED, COMPLETED, FAILED, NEW, PARTIAL_FAILED, PROCESSING, {closure#2}() (+8 more)

### Community 20 - "ProductUpdateItem"
Cohesion: 0.05
Nodes (35): {closure#1}(), {closure#10}(), {closure#12}(), {closure#14}(), {closure#16}(), {closure#17}(), {closure#18}(), {closure#19}() (+27 more)

### Community 21 - "BrandResource"
Cohesion: 0.11
Nodes (5): BrandResource, CreateBrand, ListBrands, BrandForm, BrandsTable

### Community 22 - "ShopLanguage"
Cohesion: 0.05
Nodes (25): {closure#15}(), ProductDescription, SeoUrl, ShopLanguage, {closure#1}(), {closure#1}(), {closure#12}(), {closure#16}() (+17 more)

### Community 23 - "Illuminate\Support\Collection"
Cohesion: 0.09
Nodes (20): {closure#1}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#3}() (+12 more)

### Community 24 - "Illuminate\Support\Facades\Schema"
Cohesion: 0.02
Nodes (29): {closure#1}(), {closure#2}(), {closure#1}(), {closure#1}(), {closure#1}(), {closure#1}(), {closure#1}(), {closure#1}() (+21 more)

### Community 25 - "Illuminate\Database\Schema\Blueprint"
Cohesion: 0.04
Nodes (91): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}(), {closure#1}() (+83 more)

### Community 27 - "ProcessProductRestoreBatchJobTest.php"
Cohesion: 0.11
Nodes (13): channel(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#2}(), {closure#3}(), {closure#4}() (+5 more)

### Community 28 - "Shop"
Cohesion: 0.10
Nodes (4): ProcessCatalogProductRestoreItemJob, Shop, ProcessCatalogProductRestoreItemJobTest, ProductShopReadModelTest

### Community 29 - "ProductsTableDeleteQueueTest.php"
Cohesion: 0.09
Nodes (3): channel(), ProductsTableDeleteQueueTest, setUser()

### Community 30 - "CategoriesTable.php"
Cohesion: 0.08
Nodes (16): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}() (+8 more)

### Community 31 - "ProductImportBatch"
Cohesion: 0.07
Nodes (19): {closure#2}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}() (+11 more)

### Community 32 - "ProductUpdateQueueService.php"
Cohesion: 0.14
Nodes (7): ProductUpdateBatchesSourceTypeEnum, CSV_FILE, EDIT_PRODUCT_API, EXCEL_FILE, GOOGLE_SHEET, LOCAL_PRODUCTS, {closure#3}()

### Community 33 - "Filament\Resources\Pages\EditRecord"
Cohesion: 0.08
Nodes (7): EditAttribute, EditBrand, EditCategory, EditProductDelete, EditShopLanguage, CommonTrait, EditPageTrait

### Community 35 - "ProductExportItemsStatusEnum"
Cohesion: 0.09
Nodes (17): ProductExportItemsStatusEnum, EXPORTED, FAILED, NORMALIZED, PARTIAL_FAILED, PROCESSING, QUEUED, {closure#1}() (+9 more)

### Community 37 - "ProductShop"
Cohesion: 0.08
Nodes (9): {closure#45}(), {closure#69}(), {closure#76}(), {closure#13}(), {closure#20}(), {closure#36}(), {closure#52}(), ProductShop (+1 more)

### Community 38 - "Illuminate\Http\Client\Response"
Cohesion: 0.11
Nodes (7): {closure#1}(), {closure#1}(), {closure#2}(), ProcessProductDeleteItemJob, {closure#2}(), {closure#2}(), {closure#3}()

### Community 39 - "ProductExportItem"
Cohesion: 0.15
Nodes (3): {closure#1}(), ProductExportItem, ProductExportQueueServiceTest

### Community 40 - "ShopLanguage.php"
Cohesion: 0.17
Nodes (8): {closure#1}(), {closure#10}(), {closure#2}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#8}(), {closure#9}()

### Community 41 - "Category"
Cohesion: 0.05
Nodes (7): CategoriesTable, Category, {closure#19}(), {closure#2}(), {closure#4}(), {closure#6}(), ModelReadMethodsTest

### Community 43 - "CatalogUpdateFieldModesTest.php"
Cohesion: 0.12
Nodes (3): RunsApplicationMigrations, ShopBackupUrlFieldTest, TestIsolationGuardTest

### Community 44 - "InteractsWithShopApi"
Cohesion: 0.18
Nodes (3): {closure#1}(), InteractsWithShopApi, validate_url()

### Community 45 - "Manufacturer"
Cohesion: 0.11
Nodes (4): Brand, Manufacturer, ProductToManufacturerBrand, ProductShopBindingServiceExternalMappingsTest

### Community 47 - "ProcessProductShopBindingJob"
Cohesion: 0.16
Nodes (4): ProcessProductShopBindingJob, ProcessProductShopBindingUniqueDispatchTest, ProcessProductShopBindingJobTest, ProductShopBindingQueueServiceTest

### Community 50 - "ProductUpdateBatch"
Cohesion: 0.08
Nodes (13): {closure#2}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}(), {closure#8}() (+5 more)

### Community 51 - "CategoryDescription"
Cohesion: 0.06
Nodes (11): CategoryDescription, {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#17}(), {closure#2}(), {closure#20}() (+3 more)

### Community 53 - "InteractsWithShopApiTest.php"
Cohesion: 0.16
Nodes (8): {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), dateTime(), InteractsWithShopApiTest, isOpenCart(), send()

### Community 54 - "ShopLanguageResource"
Cohesion: 0.15
Nodes (3): ListShopLanguages, ShopLanguageResource, ShopLanguagesTable

### Community 56 - "Product"
Cohesion: 0.03
Nodes (17): {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#4}(), {closure#44}(), {closure#48}(), {closure#49}() (+9 more)

### Community 58 - "PHPUnit\Framework\TestCase"
Cohesion: 0.11
Nodes (4): ProductFormImmutableFieldsTest, ExampleTest, ProductUpdateItemsNoInlineEditTest, AiTranslationHashCacheServicesTest

### Community 59 - "Illuminate\Database\Capsule\Manager"
Cohesion: 0.05
Nodes (5): ProductFormAttributeTabsFallbackTest, channel(), ProcessProductImportBatchJobAutoBindShopIdTest, {closure#4}(), ProductExportItemBatchableCompatibilityTest

### Community 62 - "Filament\Tables\Table"
Cohesion: 0.08
Nodes (12): AdminNavigationGroupEnum, Catalog, ProductManagement, Shops, Users, AttributeResource, AttributesTable, ProductResource (+4 more)

### Community 63 - "User"
Cohesion: 0.11
Nodes (4): {closure#1}(), User, DatabaseSeeder, ViewProductImportBatchItemsPageTest

### Community 64 - "SdkClientGuardTest.php"
Cohesion: 0.19
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 65 - "ProductDeleteQueueServiceTest.php"
Cohesion: 0.17
Nodes (10): ProductDeleteItemsStatusEnum, DELETED, FAILED, NEW, PROCESSING, {closure#1}(), {closure#2}(), {closure#3}() (+2 more)

### Community 66 - "ProcessProductUpdateItemJob"
Cohesion: 0.10
Nodes (3): ProcessProductUpdateItemJob, array_value(), ProcessProductUpdateItemJobTest

### Community 68 - "ProductBackupRestoreService"
Cohesion: 0.11
Nodes (3): ProductBackupRestoreService, channel(), ProductBackupRestoreServiceUnusedSelectionTest

### Community 69 - "ProcessProductUpdateBatchJobTouchedRowsTest.php"
Cohesion: 0.15
Nodes (8): ProductImportBatchesSourceTypeEnum, ADMIN_PANEL, CSV_FILE, EXCEL_FILE, GOOGLE_SHEET, {closure#1}(), {closure#2}(), CreateProductImportBatchGoogleSheetsAsyncTest

### Community 72 - "CategoryProduct"
Cohesion: 0.06
Nodes (7): CategoryProduct, {closure#1}(), {closure#1}(), {closure#1}(), {closure#18}(), integer_value(), {closure#8}()

### Community 73 - "ProductResourceOptionsService.php"
Cohesion: 0.05
Nodes (10): {closure#1}(), {closure#11}(), {closure#15}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#7}() (+2 more)

### Community 75 - ".normalizeHeaderKey"
Cohesion: 0.33
Nodes (3): {closure#21}(), {closure#22}(), {closure#4}()

### Community 76 - "HelpersTest"
Cohesion: 0.11
Nodes (9): {closure#1}(), {closure#2}(), clear_telephone(), normalize_positive_int_list(), parse_telephone(), string_to_array(), trim_strs_in_arr(), HelpersTest (+1 more)

### Community 78 - "string_value"
Cohesion: 0.09
Nodes (6): {closure#3}(), {closure#5}(), {closure#7}(), {closure#8}(), string_value(), {closure#1}()

### Community 79 - "Filament\Resources\Pages\CreateRecord"
Cohesion: 0.07
Nodes (7): CreateAttribute, AttributeForm, CreateShop, EditShop, ShopResource, CreateUser, EditUser

### Community 80 - "ManufacturerResource"
Cohesion: 0.11
Nodes (5): ManufacturerResource, CreateManufacturer, EditManufacturer, ManufacturerForm, ManufacturersTable

### Community 84 - "ProductDeleteBatch"
Cohesion: 0.13
Nodes (5): {closure#1}(), {closure#2}(), {closure#2}(), ProductDeleteBatch, ProductDeleteQueueServiceTest

### Community 85 - "ProcessProductExportItemJobFailureTest.php"
Cohesion: 0.04
Nodes (55): {closure#1}(), {closure#2}(), {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#2}(), {closure#3}() (+47 more)

### Community 90 - "BrandsTable.php"
Cohesion: 0.07
Nodes (17): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+9 more)

### Community 94 - "Illuminate\Database\Eloquent\Collection"
Cohesion: 0.14
Nodes (5): {closure#20}(), {closure#54}(), {closure#56}(), {closure#58}(), {closure#60}()

### Community 96 - "ProductUpdateItemsRelationManager"
Cohesion: 0.21
Nodes (3): {closure#11}(), ProductUpdateItemsRelationManager, ProductUpdateItemsDeleteVisibilityTest

### Community 100 - "Category.php"
Cohesion: 0.07
Nodes (14): {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}() (+6 more)

### Community 103 - "Filament\Resources\Pages\ListRecords"
Cohesion: 0.07
Nodes (8): ListAttributes, ListManufacturers, ListProducts, ListProductDeletes, ListProductImportBatches, ProductImportBatchResource, ListShops, ListUsers

### Community 104 - "ListProductUpdateBatches"
Cohesion: 0.16
Nodes (3): CreateProductUpdateBatch, ListProductUpdateBatches, UpdateInstructionsImmutableFieldsTest

### Community 105 - "ProductUpdateBatchResource"
Cohesion: 0.15
Nodes (3): ProductUpdateBatchResource, ProductUpdateBatchForm, ProductUpdateBatchesTable

### Community 108 - "ProductBatchErrorAuditServiceTest.php"
Cohesion: 0.14
Nodes (4): {closure#1}(), {closure#2}(), {closure#3}(), ProductBatchErrorAuditServiceTest

### Community 112 - "ProductDeleteResource"
Cohesion: 0.08
Nodes (10): DownloadBatchErrorLogAction, {closure#41}(), ViewProductDeleteBatch, ProductDeleteResource, {closure#6}(), {closure#7}(), ProductDeletesTable, ViewProductImportBatch (+2 more)

### Community 113 - "UsersTable.php"
Cohesion: 0.11
Nodes (7): BooleanFilterTrait, FieldOptionResolverTrait, BooleanTableTrait, CommonTextTableTrait, DateTableTrait, ImageTableTrait, {closure#2}()

### Community 114 - "ProductDeleteBatchesStatusEnum"
Cohesion: 0.11
Nodes (13): ProductDeleteBatchesSourceTypeEnum, ADMIN_PANEL, EXCEL_FILE, GOOGLE_SHEET, LOCAL_PRODUCTS, ProductDeleteBatchesStatusEnum, CANCELED, COMPLETED (+5 more)

### Community 115 - "normalize_array_payload"
Cohesion: 0.21
Nodes (3): normalize_array_payload(), CatalogUpdateFieldModesTest, ProcessProductUpdateBatchJobTouchedRowsTest

### Community 117 - "Filament\Schemas\Schema"
Cohesion: 0.08
Nodes (10): ProductDeleteItemsRelationManager, ProductDeleteForm, ProductImportBatchForm, ShopLanguageForm, ShopLanguagesRelationManager, ShopForm, CommonTextFormTrait, ImageFormTrait (+2 more)

### Community 118 - "EditProduct"
Cohesion: 0.07
Nodes (7): {closure#3}(), EditProduct, EditProductApiSaveSanitizationTest, EditProductAttributeNullLanguagePersistenceTest, channel(), EditProductExternalProductIdTest, EditProductImmutableFieldsTest

### Community 120 - "EditProductAttributeNullLanguagePersistenceTest.php"
Cohesion: 0.19
Nodes (4): {closure#1}(), {closure#1}(), {closure#2}(), {closure#3}()

### Community 122 - "ProductImportBatchesStatusEnum"
Cohesion: 0.05
Nodes (28): ProductImportBatchesStatusEnum, CANCELED, COMPLETED, FAILED, NEW, PARTIAL_FAILED, PROCESSING, ProductImportItemsStatusEnum (+20 more)

### Community 124 - "autoload-dev"
Cohesion: 0.67
Nodes (3): autoload-dev, psr-4, Tests\\

### Community 125 - "ProductTranslationDispatchTest.php"
Cohesion: 0.33
Nodes (4): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}()

### Community 127 - "ProductExportRecoveryService.php"
Cohesion: 0.31
Nodes (3): {closure#1}(), {closure#2}(), ProductExportRecoveryService

### Community 128 - "ProductBackups.php"
Cohesion: 0.29
Nodes (5): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}()

### Community 129 - "helpers.php"
Cohesion: 0.08
Nodes (20): {closure#11}(), {closure#12}(), {closure#24}(), decode_html_entities(), escape_special_html(), from_json(), get_now_date(), json_decode_throw() (+12 more)

### Community 130 - "OpenAiTranslatorService"
Cohesion: 0.21
Nodes (3): OpenAiTranslatorService, OpenAiRateLimiterService, BrandDescriptionAiTranslatorService

### Community 131 - "0001_01_01_000000_create_users_table.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 132 - ".parent"
Cohesion: 0.10
Nodes (4): CategoryAttributeDeletionCascadeTest, CategoryFormExternalCategoryIdTest, ProductFormSeoTabsFallbackTest, channel()

### Community 135 - "0001_01_01_000002_create_jobs_table.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 136 - "2026_02_19_190100_create_manufacturers_tables.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 140 - "AiTranslationService.php"
Cohesion: 0.15
Nodes (3): AttributeNameAiTranslatorService, BrandNameAiTranslatorService, ProductDescriptionAiTranslatorService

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
Nodes (6): CategoryResource, CreateCategory, {closure#5}(), {closure#6}(), ListCategories, CategoryForm

### Community 174 - "AiTranslationService"
Cohesion: 0.11
Nodes (3): AiTranslationService, ManufacturerNameAiTranslatorService, AiTranslationServiceRoutingTest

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

### Community 248 - "AppServiceProvider.php"
Cohesion: 0.15
Nodes (5): AppServiceProvider, {closure#1}(), {closure#2}(), {closure#3}(), AppServiceProviderTest

### Community 249 - "psr-4"
Cohesion: 0.33
Nodes (6): autoload, files, psr-4, App\\, Database\\Factories\\, Database\\Seeders\\

## Knowledge Gaps
- **76 isolated node(s):** `EXCEL_FILE`, `GOOGLE_SHEET`, `ADMIN_PANEL`, `LOCAL_PRODUCTS`, `NEW` (+71 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 1305 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **119 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Product` connect `Product` to `ProductToAttribute`, `ProductImportItem`, `Illuminate\Support\Facades\Log`, `ProductsTable.php`, `ProductShopBindingService`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `ProcessProductExportItemJobShopScopePayloadTest.php`, `ProductForm.php`, `Attribute`, `ProductBackups`, `ProcessProductUpdateBatchJobLocalCreateOnMissingTest.php`, `ProductImportItemsRestoreFromBackupTest.php`, `ProcessCatalogProductRestoreBatchJobTest.php`, `ProductImportItemsRelationManager.php`, `ProductBatchJobsErrorAuditTest.php`, `ProductImportItemsRelationManager`, `ProductUpdateBatchesStatusEnum`, `ShopLanguage`, `Illuminate\Database\Schema\Blueprint`, `ProcessProductRestoreBatchJobTest.php`, `Shop`, `ProductsTableDeleteQueueTest.php`, `ProductUpdateQueueService.php`, `ProductExportItemsStatusEnum`, `ProcessProductUpdateBatchJob.php`, `ProductShop`, `Illuminate\Http\Client\Response`, `Category`, `CatalogUpdateFieldModesTest.php`, `Manufacturer`, `ProductForm`, `ProductBatchJobsErrorAuditTest`, `ProcessProductImportBatchJob`, `ProductUpdateBatch`, `CategoryDescription`, `ProcessProductImportBatchJob.php`, `ProcessProductDeleteBatchJob`, `ProcessProductDeleteBatchJob.php`, `PHPUnit\Framework\TestCase`, `Illuminate\Database\Capsule\Manager`, `ProductUpdateQueueService`, `Filament\Tables\Table`, `ProcessProductUpdateItemJob`, `.makeOpenCartExportItem`, `ProductBackupRestoreService`, `ProcessProductUpdateBatchJobTouchedRowsTest.php`, `CategoryProduct`, `Throwable`, `string_value`, `ProcessProductUpdateBatchJob`, `ProductShopBindingServiceAttributeTranslationTest.php`, `Illuminate\Database\Eloquent\Relations\BelongsToMany`, `ProcessProductExportItemJobFailureTest.php`, `Illuminate\Database\Eloquent\Model`, `ProductSearchTablesTest.php`, `ProcessProductImportBatchJobExcelFullCycleDuplicatesTest`, `Category.php`, `ProcessProductExportItemJob`, `ProcessProductDeleteItemJobTest`, `ProcessProductImportBatchSeoUrlsLanguagesTest`, `Illuminate\Support\Facades\DB`, `ProductDeleteResource`, `normalize_array_payload`, `EditProduct`, `CreateProduct.php`, `ProcessProductUpdateBatchJobLocalCreateOnMissingTest`, `ProductTranslationDispatchTest.php`, `ProductUpdateInstructionsBuilder`, `SingleProductExportToShopOneLiveTest.php`, `.saveEditedProduct`, `ProcessProductExportItemJobShopScopePayloadTest`, `AiTranslationService.php`, `ProductAttributeTextAiTranslatorService`, `ProductNameAiTranslatorService`, `.test_it_stops_update_flow_when_backup_request_fails`, `ProductEditPersistenceService`, `ProductTranslationDispatchTest`?**
  _High betweenness centrality (0.098) - this node is a cross-community bridge._
- **What connects `EXCEL_FILE`, `GOOGLE_SHEET`, `ADMIN_PANEL` to the rest of the system?**
  _76 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `ProductToAttribute` be split into smaller, more focused modules?**
  _Cohesion score 0.037477477477477476 - nodes in this community are weakly interconnected._
- **Why does `Shop` connect `Shop` to `ProductImportItem`, `ManufacturersTable.php`, `Illuminate\Support\Facades\Log`, `ProductsTable.php`, `ProductShopBindingService`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `ProcessProductExportItemJobShopScopePayloadTest.php`, `ProductForm.php`, `ProcessProductExportItemJobShopScopePayloadTest`, `ProductBackups`, `SingleProductExportToShopOneLiveTest.php`, `Attribute`, `ProcessCatalogProductRestoreBatchJobTest.php`, `AttributesTable.php`, `ProductImportItemsRelationManager.php`, `ProductImportItemsRelationManager`, `ProductUpdateItem`, `ShopLanguage`, `Illuminate\Support\Collection`, `Illuminate\Database\Schema\Blueprint`, `CategoriesTable.php`, `ProductImportBatch`, `.test_it_stops_update_flow_when_backup_request_fails`, `ProductExportItemsStatusEnum`, `ProductShop`, `Illuminate\Http\Client\Response`, `CatalogUpdateFieldModesTest.php`, `InteractsWithShopApi`, `ProductForm`, `ProcessProductImportBatchJob`, `ProductUpdateBatch`, `ProcessProductImportBatchJob.php`, `InteractsWithShopApiTest.php`, `Product`, `Filament\Tables\Table`, `ProcessProductUpdateItemJob`, `.makeOpenCartExportItem`, `ProcessProductUpdateBatchJobTouchedRowsTest.php`, `CatalogEntityShopScopedDuplicationTest.php`, `string_value`, `ProductShopBindingServiceAttributeTranslationTest.php`, `Illuminate\Database\Eloquent\Relations\BelongsToMany`, `ProcessProductExportItemJobFailureTest.php`, `Illuminate\Database\Eloquent\Model`, `BrandsTable.php`, `Category.php`, `ProcessProductExportItemJob`, `ProcessProductDeleteItemJobTest`, `normalize_array_payload`, `Filament\Schemas\Schema`?**
  _High betweenness centrality (0.078) - this node is a cross-community bridge._
- **Should `TestCase` be split into smaller, more focused modules?**
  _Cohesion score 0.13333333333333333 - nodes in this community are weakly interconnected._
- **Why does `ProductImportBatch` connect `ProductImportBatch` to `ProductImportItem`, `Illuminate\Support\Facades\Log`, `ProductsTable.php`, `SingleProductExportToShopOneLiveTest.php`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `ProductImportItemsRelationManager.php`, `ProductBatchJobsErrorAuditTest.php`, `ProductImportItemsRelationManager`, `ProductExportQueueService.php`, `Illuminate\Database\Schema\Blueprint`, `Illuminate\Support\Facades\Schema`, `ProductShop`, `ProductExportItem`, `CreateProductImportBatch`, `CatalogUpdateFieldModesTest.php`, `ProcessProductShopBindingJob`, `ProductBatchJobsErrorAuditTest`, `ProcessProductImportBatchJob`, `ProcessProductImportBatchJob.php`, `Product`, `ProcessProductDeleteBatchJob.php`, `Illuminate\Database\Capsule\Manager`, `Filament\Tables\Table`, `User`, `ProcessProductUpdateItemJob`, `.makeOpenCartExportItem`, `ProcessProductUpdateBatchJobTouchedRowsTest.php`, `ProductShopBindingQueueService.php`, `Throwable`, `.buildProductsPayloadFromSheetsRowBased`, `string_value`, `ProductDeleteBatch`, `ProcessProductExportItemJobFailureTest.php`, `Illuminate\Database\Eloquent\Model`, `ProductExportRecoveryServiceTest`, `ProcessProductImportBatchJobExcelFullCycleDuplicatesTest`, `BatchErrorLogDownloadTest`, `ProductExportQueueService`, `Category.php`, `ProcessProductImportBatchSeoUrlsLanguagesTest`, `ProductBatchErrorAuditServiceTest.php`, `Illuminate\Support\Facades\DB`, `ProductDeleteResource`, `normalize_array_payload`, `ProcessProductImportBatchJobGoogleSheetsAsyncExportTest`, `ProductImportBatchesStatusEnum`, `ProductExportRecoveryService.php`?**
  _High betweenness centrality (0.059) - this node is a cross-community bridge._
- **Should `ProductImportItem` be split into smaller, more focused modules?**
  _Cohesion score 0.06882591093117409 - nodes in this community are weakly interconnected._