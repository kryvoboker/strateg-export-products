# Graph Report - strateg-export-products  (2026-12-23)

## Corpus Check
- 386 files · ~147,329 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 35 file(s) not represented in the graph (top: (none) 19, .xml 9, .neon 5)

## Summary
- 4214 nodes · 10262 edges · 225 communities (105 shown, 120 thin omitted)
- Extraction: 98% EXTRACTED · 2% INFERRED · 0% AMBIGUOUS · INFERRED: 229 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `1a867fc8`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- ProductToAttribute
- TestCase
- ProductImportItem
- Manufacturer
- Illuminate\Support\Facades\Log
- ProductsTable.php
- ProductShopBindingService
- Illuminate\Database\Eloquent\Relations\BelongsTo
- Shop
- Filament\Schemas\Schema
- Attribute
- ProductBackups
- ProductImportItemProductLinkingTest.php
- ProcessCatalogProductRestoreBatchJobTest.php
- AttributeDescription
- ProductImportItemsRelationManager.php
- ProcessProductImportBatchJobExcelFullCycleDuplicatesTest.php
- ProductImportItemsRelationManager
- ProductUpdateBatchesStatusEnum
- ProductUpdateItem
- BrandResource
- ShopLanguage
- ProductDeleteItem
- Illuminate\Support\Facades\Schema
- Illuminate\Database\Schema\Blueprint
- ApiUpdateModeSchema
- ProcessProductRestoreBatchJobTest.php
- ProcessCatalogProductRestoreItemJob
- ProductsTableDeleteQueueTest.php
- CategoriesTable.php
- ProductImportBatch
- ProductUpdateQueueService.php
- Illuminate\Database\Eloquent\Model
- ProcessProductShopBindingJobLoggingTest.php
- ProductExportItemsStatusEnum
- ProcessProductUpdateBatchJob.php
- ProductShop
- ProcessProductDeleteItemJob
- ProductExportItem
- ShopLanguage.php
- Category
- ProcessAttributeNameTranslationJob
- CatalogUpdateFieldModesTest.php
- InteractsWithShopApi
- Brand
- ProductForm
- CreateProductUpdateBatch
- ProductBatchJobsErrorAuditTest
- ProcessProductImportBatchJob
- ProductUpdateBatch
- CategoryDescription
- ProcessProductImportBatchJob.php
- InteractsWithShopApiTest.php
- CommonTrait
- ProcessProductDeleteBatchJob
- Product
- ProcessProductDeleteBatchJob.php
- AiTranslationHashCacheServicesTest.php
- Illuminate\Database\Capsule\Manager
- ProductUpdateQueueService
- Filament\Tables\Table
- User
- SdkClientGuardTest.php
- ProductDeleteQueueServiceTest.php
- ProcessProductUpdateItemJob
- .makeOpenCartExportItem
- ProductBackupRestoreService
- EditProduct.php
- ProductShopBindingQueueService.php
- integer_value
- ProductResourceOptionsService.php
- Throwable
- .normalizeHeaderKey
- normalize_array_payload
- ProductResourceOptionsService
- string_value
- UserResource
- Filament\Resources\Pages\CreateRecord
- ProcessProductUpdateBatchJob
- PHPUnit\Framework\Attributes\DataProvider
- ProductDeleteBatch
- ProcessProductExportItemJobFailureTest.php
- Filament\Forms\Components\DateTimePicker
- Illuminate\Support\Str
- ProductExportRecoveryServiceTest
- Illuminate\Support\Collection
- Illuminate\Database\Eloquent\Collection
- ProductSearchTablesTest.php
- ProcessProductImportBatchJobExcelFullCycleDuplicatesTest
- PHPUnit\Framework\TestCase
- Illuminate\Http\Client\Response
- CreateProductDelete
- ProductUpdateItemsRelationManager
- BatchErrorLogDownloadTest
- ProductExportQueueService
- OpaChirikPanelProvider.php
- RuntimeException
- ProcessProductExportItemJob
- ApiTelegramMessageService
- Filament\Resources\Pages\ListRecords
- ListProductUpdateBatches
- CategoryAttributeDeletionCascadeTest
- ProcessProductImportBatchSeoUrlsLanguagesTest
- ProductBatchErrorAuditServiceTest.php
- ProductExportItem.php
- RecoverStaleProductExportsCommand.php
- UserFactory.php
- ProductDeleteResource
- UsersTable.php
- ProductDeleteItemsStatusEnum
- ProcessProductUpdateBatchJobTouchedRowsTest.php
- FakeAiTranslationService
- CommonTextFormTrait
- EditProduct
- .buildOptionsByIds
- ProductsTableLocalUpdateQueueTest
- ProductImportBatchesStatusEnum
- AttributeResource
- autoload-dev
- ModelReadMethodsTest.php
- ProductImportPayloadTranslationService
- ProductExportRecoveryService.php
- normalize_str
- helpers.php
- OpenAiTranslatorService
- 0001_01_01_000000_create_users_table.php
- .parent
- ProductUpdateInstructionsBuilder
- .test_it_exports_single_import_product_to_shop_one_via_real_api
- BrandDescriptionAiTranslatorService
- 2026_02_19_190100_create_manufacturers_tables.php
- 2026_02_19_190200_create_brands_tables.php
- ProcessProductExportItemJobShopScopePayloadTest
- CatalogUpdateFieldModesTest
- AttributeNameAiTranslatorService
- ProductAttributeTextAiTranslatorService
- .getShopLanguages
- NormalizesSeoSlug
- parse_telephone
- CategoryDescriptionAiTranslatorService
- compilerOptions
- .getManufacturerLabelsByIds
- ProductDescriptionAiTranslatorService
- package.json
- 2026_02_23_124552_add_jsonb_indexes_to_product_delete_items_table.php
- 2026_12_23_200000_add_part_api_url_backup_prods_to_shops_table.php
- ProductExportQueueService.php
- 2025_12_04_203439_create_user_group_to_shops_table.php
- .getShopLanguageOptions
- CategoryFormExternalCategoryIdTest
- .getAttributeOptionsByScope
- .getManufacturerOptionsByScope
- .getCategoryOptionsByScope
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
1. `Product` - 234 edges
2. `Shop` - 190 edges
3. `ProductImportItem` - 134 edges
4. `ProductShop` - 134 edges
5. `ProductImportBatch` - 126 edges
6. `Category` - 112 edges
7. `ShopLanguage` - 110 edges
8. `TestCase` - 102 edges
9. `ProcessProductImportBatchJob` - 101 edges
10. `ProductUpdateItem` - 99 edges

## Surprising Connections (you probably didn't know these)
- `{closure#1}()` --calls--> `integer_value()`  [INFERRED]
  app-code/app/app/Models/Categories/CategoryProduct.php → app-code/app/app/Supports/helpers.php
- `{closure#5}()` --calls--> `integer_value()`  [INFERRED]
  app-code/app/app/Models/Products/ProductBackups.php → app-code/app/app/Supports/helpers.php
- `{closure#1}()` --calls--> `integer_value()`  [INFERRED]
  app-code/app/app/Models/Products/ProductShop.php → app-code/app/app/Supports/helpers.php
- `{closure#6}()` --calls--> `string_value()`  [INFERRED]
  app-code/app/app/Models/Shops/ShopLanguage.php → app-code/app/app/Supports/helpers.php
- `{closure#10}()` --calls--> `integer_value()`  [INFERRED]
  app-code/app/app/Models/Shops/ShopLanguage.php → app-code/app/app/Supports/helpers.php

## Import Cycles
- None detected.

## Communities (225 total, 120 thin omitted)

### Community 0 - "ProductToAttribute"
Cohesion: 0.04
Nodes (25): ProductDiscount, ProductImage, ProductSpecial, ProductToAttribute, {closure#13}(), {closure#16}(), {closure#17}(), {closure#2}() (+17 more)

### Community 1 - "TestCase"
Cohesion: 0.10
Nodes (7): ExampleTest, OpaChirikPanelLoginPageLoadsTest, TestCase, ProductFormAttributeTabsFallbackTest, ProductFormSeoTabsFallbackTest, ProductImportItemsEditModalStayOpenTest, RelationManagerQueryContextTest

### Community 2 - "ProductImportItem"
Cohesion: 0.06
Nodes (25): {closure#10}(), {closure#11}(), {closure#12}(), {closure#14}(), {closure#21}(), {closure#22}(), {closure#31}(), {closure#33}() (+17 more)

### Community 3 - "Manufacturer"
Cohesion: 0.07
Nodes (15): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+7 more)

### Community 4 - "Illuminate\Support\Facades\Log"
Cohesion: 0.09
Nodes (8): ProcessCatalogProductRestoreBatchJob, ProcessCategoryNameTranslationJob, ProcessProductRestoreBatchJob, ProcessProductShopBindingJob, ProcessProductTranslationJob, ProductPayloadBuilderService, ProductExportBatchStatusService, ProcessProductShopBindingJobTest

### Community 5 - "ProductsTable.php"
Cohesion: 0.05
Nodes (41): {closure#1}(), {closure#14}(), {closure#15}(), {closure#17}(), {closure#18}(), {closure#20}(), {closure#21}(), {closure#23}() (+33 more)

### Community 7 - "Illuminate\Database\Eloquent\Relations\BelongsTo"
Cohesion: 0.04
Nodes (10): {closure#2}(), AttributeShop, BrandShop, CategoryShop, ManufacturerShop, {closure#1}(), {closure#2}(), {closure#4}() (+2 more)

### Community 8 - "Shop"
Cohesion: 0.09
Nodes (8): {closure#16}(), {closure#51}(), {closure#53}(), {closure#55}(), {closure#57}(), {closure#59}(), Shop, ProductShopReadModelTest

### Community 9 - "Filament\Schemas\Schema"
Cohesion: 0.04
Nodes (12): {closure#2}(), {closure#2}(), {closure#3}(), {closure#7}(), {closure#2}(), {closure#1}(), {closure#14}(), {closure#15}() (+4 more)

### Community 10 - "Attribute"
Cohesion: 0.06
Nodes (16): AttributesTable, {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#3}(), {closure#4}(), {closure#5}() (+8 more)

### Community 11 - "ProductBackups"
Cohesion: 0.06
Nodes (7): ProductBackups, ProcessCatalogProductRestoreBatchJobTest, ProcessProductRestoreBatchJobTest, ProcessProductUpdateItemJobBackupFlowTest, ProductImportItemsRestoreFromBackupTest, ProductBackupsRetentionTest, ProductBackupRestoreServiceUnusedSelectionTest

### Community 14 - "ProcessCatalogProductRestoreBatchJobTest.php"
Cohesion: 0.07
Nodes (21): ProductUpdateItemsStatusEnum, FAILED, NEW, NORMALIZED, NOT_QUEUED, PROCESSING, SUCCESSED, {closure#1}() (+13 more)

### Community 15 - "AttributeDescription"
Cohesion: 0.08
Nodes (9): AttributeDescription, BrandDescription, ManufacturerDescription, ProductDescription, {closure#1}(), {closure#12}(), {closure#26}(), {closure#6}() (+1 more)

### Community 16 - "ProductImportItemsRelationManager.php"
Cohesion: 0.03
Nodes (17): {closure#1}(), {closure#24}(), {closure#63}(), {closure#70}(), {closure#74}(), {closure#79}(), {closure#80}(), {closure#81}() (+9 more)

### Community 17 - "ProcessProductImportBatchJobExcelFullCycleDuplicatesTest.php"
Cohesion: 0.07
Nodes (21): {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#17}() (+13 more)

### Community 18 - "ProductImportItemsRelationManager"
Cohesion: 0.07
Nodes (8): {closure#23}(), {closure#41}(), {closure#44}(), {closure#49}(), {closure#92}(), ProductImportItemsRelationManager, ProductImportItemsDeleteVisibilityTest, ProductImportItemsEditSanitizationTest

### Community 19 - "ProductUpdateBatchesStatusEnum"
Cohesion: 0.07
Nodes (16): ProductUpdateBatchesStatusEnum, CANCELED, COMPLETED, FAILED, NEW, PARTIAL_FAILED, PROCESSING, {closure#2}() (+8 more)

### Community 20 - "ProductUpdateItem"
Cohesion: 0.05
Nodes (33): {closure#1}(), {closure#10}(), {closure#12}(), {closure#16}(), {closure#17}(), {closure#18}(), {closure#19}(), {closure#20}() (+25 more)

### Community 21 - "BrandResource"
Cohesion: 0.15
Nodes (4): BrandResource, CreateBrand, ListBrands, BrandForm

### Community 22 - "ShopLanguage"
Cohesion: 0.05
Nodes (18): {closure#112}(), {closure#15}(), SeoUrl, ShopLanguage, {closure#1}(), {closure#16}(), ProductEditStateBuilderService, {closure#10}() (+10 more)

### Community 23 - "ProductDeleteItem"
Cohesion: 0.13
Nodes (14): {closure#1}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#3}(), {closure#4}(), {closure#5}() (+6 more)

### Community 24 - "Illuminate\Support\Facades\Schema"
Cohesion: 0.02
Nodes (33): {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#2}(), {closure#1}() (+25 more)

### Community 25 - "Illuminate\Database\Schema\Blueprint"
Cohesion: 0.03
Nodes (104): {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#17}() (+96 more)

### Community 27 - "ProcessProductRestoreBatchJobTest.php"
Cohesion: 0.11
Nodes (13): channel(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#2}(), {closure#3}(), {closure#4}() (+5 more)

### Community 29 - "ProductsTableDeleteQueueTest.php"
Cohesion: 0.09
Nodes (3): channel(), ProductsTableDeleteQueueTest, setUser()

### Community 30 - "CategoriesTable.php"
Cohesion: 0.08
Nodes (15): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}() (+7 more)

### Community 31 - "ProductImportBatch"
Cohesion: 0.06
Nodes (19): {closure#2}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}() (+11 more)

### Community 32 - "ProductUpdateQueueService.php"
Cohesion: 0.14
Nodes (7): ProductUpdateBatchesSourceTypeEnum, CSV_FILE, EDIT_PRODUCT_API, EXCEL_FILE, GOOGLE_SHEET, LOCAL_PRODUCTS, {closure#3}()

### Community 33 - "Illuminate\Database\Eloquent\Model"
Cohesion: 0.07
Nodes (7): EditAttribute, EditBrand, EditCategory, EditManufacturer, EditProductDelete, EditPageTrait, UserGroupToShop

### Community 35 - "ProductExportItemsStatusEnum"
Cohesion: 0.12
Nodes (11): ProductExportItemsStatusEnum, EXPORTED, FAILED, NORMALIZED, PARTIAL_FAILED, PROCESSING, QUEUED, {closure#1}() (+3 more)

### Community 37 - "ProductShop"
Cohesion: 0.08
Nodes (9): {closure#45}(), {closure#69}(), {closure#76}(), {closure#13}(), {closure#20}(), {closure#36}(), {closure#52}(), ProductShop (+1 more)

### Community 39 - "ProductExportItem"
Cohesion: 0.15
Nodes (3): {closure#1}(), ProductExportItem, ProductExportQueueServiceTest

### Community 40 - "ShopLanguage.php"
Cohesion: 0.17
Nodes (8): {closure#1}(), {closure#10}(), {closure#2}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#8}(), {closure#9}()

### Community 41 - "Category"
Cohesion: 0.05
Nodes (7): CategoriesTable, Category, {closure#19}(), {closure#2}(), {closure#4}(), {closure#6}(), ModelReadMethodsTest

### Community 44 - "InteractsWithShopApi"
Cohesion: 0.17
Nodes (3): {closure#1}(), InteractsWithShopApi, validate_url()

### Community 45 - "Brand"
Cohesion: 0.09
Nodes (6): BrandsTable, Brand, {closure#1}(), {closure#2}(), ProductToManufacturerBrand, ProductShopBindingServiceExternalMappingsTest

### Community 49 - "ProcessProductImportBatchJob"
Cohesion: 0.09
Nodes (3): {closure#6}(), {closure#9}(), ProcessProductImportBatchJob

### Community 50 - "ProductUpdateBatch"
Cohesion: 0.10
Nodes (11): {closure#2}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}(), {closure#8}() (+3 more)

### Community 51 - "CategoryDescription"
Cohesion: 0.12
Nodes (5): {closure#7}(), CategoryDescription, {closure#14}(), {closure#15}(), ProcessProductImportBatchJobCategoryTreeTest

### Community 53 - "InteractsWithShopApiTest.php"
Cohesion: 0.16
Nodes (8): {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), dateTime(), InteractsWithShopApiTest, isOpenCart(), send()

### Community 54 - "CommonTrait"
Cohesion: 0.17
Nodes (4): CreateShopLanguage, EditShopLanguage, ListShopLanguages, CommonTrait

### Community 56 - "Product"
Cohesion: 0.04
Nodes (16): {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#4}(), {closure#44}(), {closure#48}(), {closure#49}() (+8 more)

### Community 57 - "ProcessProductDeleteBatchJob.php"
Cohesion: 0.13
Nodes (3): {closure#1}(), {closure#10}(), {closure#1}()

### Community 62 - "Filament\Tables\Table"
Cohesion: 0.08
Nodes (10): AdminNavigationGroupEnum, Catalog, ProductManagement, Shops, Users, ProductResource, ProductImportBatchResource, ShopLanguageResource (+2 more)

### Community 63 - "User"
Cohesion: 0.11
Nodes (4): {closure#1}(), User, DatabaseSeeder, ViewProductImportBatchItemsPageTest

### Community 64 - "SdkClientGuardTest.php"
Cohesion: 0.12
Nodes (4): {closure#1}(), {closure#2}(), {closure#3}(), SdkClientGuardTest

### Community 65 - "ProductDeleteQueueServiceTest.php"
Cohesion: 0.11
Nodes (13): ProductDeleteBatchesStatusEnum, CANCELED, COMPLETED, FAILED, NEW, PARTIAL_FAILED, PROCESSING, {closure#1}() (+5 more)

### Community 66 - "ProcessProductUpdateItemJob"
Cohesion: 0.10
Nodes (3): ProcessProductUpdateItemJob, array_value(), ProcessProductUpdateItemJobTest

### Community 69 - "EditProduct.php"
Cohesion: 0.06
Nodes (3): CategoryProduct, {closure#1}(), {closure#8}()

### Community 72 - "integer_value"
Cohesion: 0.12
Nodes (3): {closure#1}(), {closure#18}(), integer_value()

### Community 73 - "ProductResourceOptionsService.php"
Cohesion: 0.06
Nodes (4): {closure#13}(), {closure#14}(), {closure#15}(), {closure#19}()

### Community 75 - ".normalizeHeaderKey"
Cohesion: 0.33
Nodes (3): {closure#21}(), {closure#22}(), {closure#4}()

### Community 76 - "normalize_array_payload"
Cohesion: 0.22
Nodes (3): normalize_array_payload(), HelpersTest, run()

### Community 77 - "ProductResourceOptionsService"
Cohesion: 0.16
Nodes (3): {closure#2}(), {closure#7}(), ProductResourceOptionsService

### Community 78 - "string_value"
Cohesion: 0.10
Nodes (8): {closure#1}(), {closure#3}(), {closure#5}(), {closure#7}(), {closure#8}(), {closure#1}(), {closure#5}(), string_value()

### Community 79 - "UserResource"
Cohesion: 0.13
Nodes (3): CreateUser, EditUser, UserResource

### Community 80 - "Filament\Resources\Pages\CreateRecord"
Cohesion: 0.08
Nodes (6): ManufacturerResource, CreateManufacturer, ManufacturerForm, CreateProduct, CreateShop, EditShop

### Community 81 - "ProcessProductUpdateBatchJob"
Cohesion: 0.08
Nodes (3): ProcessProductUpdateBatchJob, ProcessProductUpdateBatchJobLocalCreateOnMissingTest, ProductUpdateInstructionsLogicTest

### Community 84 - "ProductDeleteBatch"
Cohesion: 0.10
Nodes (9): {closure#1}(), {closure#2}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#8}(), {closure#9}() (+1 more)

### Community 85 - "ProcessProductExportItemJobFailureTest.php"
Cohesion: 0.04
Nodes (63): {closure#1}(), {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#2}(), {closure#3}(), {closure#4}() (+55 more)

### Community 89 - "Illuminate\Support\Collection"
Cohesion: 0.20
Nodes (8): {closure#15}(), {closure#16}(), {closure#20}(), {closure#24}(), {closure#27}(), {closure#10}(), {closure#13}(), ProductDeleteQueueService

### Community 90 - "Illuminate\Database\Eloquent\Collection"
Cohesion: 0.06
Nodes (17): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+9 more)

### Community 93 - "PHPUnit\Framework\TestCase"
Cohesion: 0.16
Nodes (4): EditProductImmutableFieldsTest, ProductFormImmutableFieldsTest, ExampleTest, ProductUpdateItemsNoInlineEditTest

### Community 94 - "Illuminate\Http\Client\Response"
Cohesion: 0.20
Nodes (6): {closure#1}(), {closure#1}(), {closure#2}(), {closure#2}(), {closure#2}(), {closure#3}()

### Community 96 - "ProductUpdateItemsRelationManager"
Cohesion: 0.21
Nodes (3): {closure#11}(), ProductUpdateItemsRelationManager, ProductUpdateItemsDeleteVisibilityTest

### Community 100 - "RuntimeException"
Cohesion: 0.12
Nodes (8): ProductImportAttributePairsException, {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), AiTranslationCacheRelationTrait, {closure#1}(), DescriptionsTrait

### Community 103 - "Filament\Resources\Pages\ListRecords"
Cohesion: 0.08
Nodes (6): ListManufacturers, ListProducts, ListProductDeletes, ListProductImportBatches, ListShops, ListUsers

### Community 108 - "ProductBatchErrorAuditServiceTest.php"
Cohesion: 0.14
Nodes (4): {closure#1}(), {closure#2}(), {closure#3}(), ProductBatchErrorAuditServiceTest

### Community 112 - "ProductDeleteResource"
Cohesion: 0.06
Nodes (11): DownloadBatchErrorLogAction, {closure#41}(), ViewProductDeleteBatch, ProductDeleteResource, {closure#6}(), {closure#7}(), ProductDeletesTable, ViewProductImportBatch (+3 more)

### Community 113 - "UsersTable.php"
Cohesion: 0.10
Nodes (10): ShopLanguagesTable, ShopsTable, BooleanFilterTrait, FieldOptionResolverTrait, BooleanTableTrait, CommonTextTableTrait, DateTableTrait, ImageTableTrait (+2 more)

### Community 114 - "ProductDeleteItemsStatusEnum"
Cohesion: 0.12
Nodes (11): ProductDeleteBatchesSourceTypeEnum, ADMIN_PANEL, EXCEL_FILE, GOOGLE_SHEET, LOCAL_PRODUCTS, ProductDeleteItemsStatusEnum, DELETED, FAILED (+3 more)

### Community 115 - "ProcessProductUpdateBatchJobTouchedRowsTest.php"
Cohesion: 0.19
Nodes (3): ProcessProductShopBindingUniqueDispatchTest, {closure#1}(), ProcessProductUpdateBatchJobTouchedRowsTest

### Community 117 - "CommonTextFormTrait"
Cohesion: 0.09
Nodes (8): ProductDeleteItemsRelationManager, ShopLanguageForm, ShopLanguagesRelationManager, ShopForm, CommonTextFormTrait, ImageFormTrait, ToggleCheckboxFormTrait, UserForm

### Community 118 - "EditProduct"
Cohesion: 0.08
Nodes (6): {closure#3}(), EditProduct, EditProductApiSaveSanitizationTest, EditProductAttributeNullLanguagePersistenceTest, channel(), EditProductExternalProductIdTest

### Community 120 - ".buildOptionsByIds"
Cohesion: 0.23
Nodes (4): {closure#1}(), {closure#11}(), {closure#4}(), {closure#5}()

### Community 122 - "ProductImportBatchesStatusEnum"
Cohesion: 0.05
Nodes (32): ProductImportBatchesSourceTypeEnum, ADMIN_PANEL, CSV_FILE, EXCEL_FILE, GOOGLE_SHEET, ProductImportBatchesStatusEnum, CANCELED, COMPLETED (+24 more)

### Community 123 - "AttributeResource"
Cohesion: 0.13
Nodes (4): AttributeResource, CreateAttribute, ListAttributes, AttributeForm

### Community 124 - "autoload-dev"
Cohesion: 0.67
Nodes (3): autoload-dev, psr-4, Tests\\

### Community 125 - "ModelReadMethodsTest.php"
Cohesion: 0.08
Nodes (18): {closure#1}(), {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}() (+10 more)

### Community 127 - "ProductExportRecoveryService.php"
Cohesion: 0.31
Nodes (3): {closure#1}(), {closure#2}(), ProductExportRecoveryService

### Community 128 - "normalize_str"
Cohesion: 0.22
Nodes (9): {closure#11}(), {closure#12}(), {closure#24}(), decode_html_entities(), escape_special_html(), normalize_nullable_trimmed_str(), normalize_str(), normalize_trimmed_str() (+1 more)

### Community 129 - "helpers.php"
Cohesion: 0.08
Nodes (13): from_json(), get_now_date(), json_decode_throw(), json_encode_throw(), log_stack_trace(), normalize_positive_int_list(), nullable_string(), resolve_public_url() (+5 more)

### Community 130 - "OpenAiTranslatorService"
Cohesion: 0.21
Nodes (3): OpenAiTranslatorService, OpenAiRateLimiterService, ProductNameAiTranslatorService

### Community 131 - "0001_01_01_000000_create_users_table.php"
Cohesion: 0.11
Nodes (7): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}()

### Community 132 - ".parent"
Cohesion: 0.14
Nodes (4): channel(), channel(), channel(), channel()

### Community 136 - "2026_02_19_190100_create_manufacturers_tables.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 137 - "2026_02_19_190200_create_brands_tables.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 143 - "NormalizesSeoSlug"
Cohesion: 0.11
Nodes (9): HasCyrillicTransliterationMaps, NormalizesSeoSlug, DefaultSeoSlugService, DeSeoSlugService, EnSeoSlugService, ProductSeoKeywordService, RuSeoSlugService, UaSeoSlugService (+1 more)

### Community 144 - "parse_telephone"
Cohesion: 0.40
Nodes (4): {closure#1}(), {closure#2}(), clear_telephone(), parse_telephone()

### Community 146 - "compilerOptions"
Cohesion: 0.07
Nodes (29): compilerOptions, allowImportingTsExtensions, allowJs, allowSyntheticDefaultImports, baseUrl, declaration, downlevelIteration, esModuleInterop (+21 more)

### Community 149 - "package.json"
Cohesion: 0.07
Nodes (27): author, email, name, devDependencies, concurrently, laravel-vite-plugin, tailwindcss, @tailwindcss/vite (+19 more)

### Community 168 - "CategoryResource"
Cohesion: 0.08
Nodes (6): CategoryResource, CreateCategory, {closure#5}(), {closure#6}(), ListCategories, CategoryForm

### Community 169 - "CreateProductImportBatch"
Cohesion: 0.15
Nodes (3): {closure#1}(), CreateProductImportBatch, CreateProductImportBatchGoogleSheetsAsyncTest

### Community 174 - "AiTranslationService"
Cohesion: 0.07
Nodes (7): AiTranslationService, AttributeDescriptionAiTranslatorService, BrandNameAiTranslatorService, CategoryNameAiTranslatorService, ManufacturerDescriptionAiTranslatorService, ManufacturerNameAiTranslatorService, AiTranslationServiceRoutingTest

### Community 199 - ".handle"
Cohesion: 0.14
Nodes (7): LogFilamentErrors, SetDefaultLocalePrefix, get_allowed_locales(), string_to_array(), {closure#1}(), {closure#2}(), {closure#3}()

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
- **120 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Product` connect `Product` to `ProductToAttribute`, `ProductImportItem`, `OpenAiTranslatorService`, `Illuminate\Support\Facades\Log`, `ProductsTable.php`, `ProductUpdateInstructionsBuilder`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `Shop`, `Filament\Schemas\Schema`, `ProductShopBindingService`, `CatalogUpdateFieldModesTest`, `ProductBackups`, `ProductAttributeTextAiTranslatorService`, `ProcessCatalogProductRestoreBatchJobTest.php`, `ProcessProductExportItemJobShopScopePayloadTest`, `ProductImportItemsRelationManager.php`, `ProcessProductImportBatchJobExcelFullCycleDuplicatesTest.php`, `ProductImportItemsRelationManager`, `ProductUpdateBatchesStatusEnum`, `ProductDescriptionAiTranslatorService`, `AttributeDescription`, `ShopLanguage`, `Illuminate\Database\Schema\Blueprint`, `ProcessProductRestoreBatchJobTest.php`, `ProcessCatalogProductRestoreItemJob`, `ProductsTableDeleteQueueTest.php`, `ProductUpdateQueueService.php`, `Illuminate\Database\Eloquent\Model`, `.test_it_exports_single_import_product_to_shop_one_via_real_api`, `ProcessProductUpdateBatchJob.php`, `ProductShop`, `ProcessProductDeleteItemJob`, `Category`, `CatalogUpdateFieldModesTest.php`, `ProductForm`, `ProductBatchJobsErrorAuditTest`, `ProcessProductImportBatchJob`, `ProductUpdateBatch`, `ProcessProductImportBatchJob.php`, `ProcessProductDeleteBatchJob`, `ProcessProductDeleteBatchJob.php`, `AiTranslationHashCacheServicesTest.php`, `Illuminate\Database\Capsule\Manager`, `ProductUpdateQueueService`, `ProductImportItemProductLinkingTest.php`, `Filament\Tables\Table`, `ProcessProductUpdateItemJob`, `.makeOpenCartExportItem`, `ProductBackupRestoreService`, `EditProduct.php`, `ProductImportItemsRestoreFromBackupTest.php`, `ProductEditPersistenceService`, `string_value`, `Filament\Resources\Pages\CreateRecord`, `ProcessProductUpdateBatchJob`, `ProductShopBindingServiceAttributeTranslationTest.php`, `ProcessProductExportItemJobFailureTest.php`, `Illuminate\Support\Str`, `ProductTranslationDispatchTest`, `ProductSearchTablesTest.php`, `ProcessProductImportBatchJobExcelFullCycleDuplicatesTest`, `PHPUnit\Framework\TestCase`, `RuntimeException`, `ProcessProductExportItemJob`, `ProcessProductImportBatchSeoUrlsLanguagesTest`, `ProductExportItem.php`, `ProductDeleteResource`, `ProcessProductUpdateBatchJobTouchedRowsTest.php`, `EditProduct`, `ProductsTableLocalUpdateQueueTest`, `ProductImportBatchesStatusEnum`, `ModelReadMethodsTest.php`?**
  _High betweenness centrality (0.125) - this node is a cross-community bridge._
- **What connects `EXCEL_FILE`, `GOOGLE_SHEET`, `ADMIN_PANEL` to the rest of the system?**
  _76 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `ProductToAttribute` be split into smaller, more focused modules?**
  _Cohesion score 0.040643863179074445 - nodes in this community are weakly interconnected._
- **Why does `Shop` connect `Shop` to `ProductImportItem`, `Manufacturer`, `Illuminate\Support\Facades\Log`, `ProductsTable.php`, `ProductShopBindingService`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `.test_it_exports_single_import_product_to_shop_one_via_real_api`, `Filament\Schemas\Schema`, `Attribute`, `CatalogUpdateFieldModesTest`, `ProductBackups`, `ProcessProductExportItemJobShopScopePayloadTest`, `ProcessCatalogProductRestoreBatchJobTest.php`, `AttributeDescription`, `ProductImportItemsRelationManager.php`, `ProductImportItemsRelationManager`, `ProductUpdateItem`, `ShopLanguage`, `ProductDeleteItem`, `Illuminate\Database\Schema\Blueprint`, `ProcessCatalogProductRestoreItemJob`, `CategoriesTable.php`, `ProductImportBatch`, `Illuminate\Database\Eloquent\Model`, `ProductShop`, `ProcessProductDeleteItemJob`, `CatalogUpdateFieldModesTest.php`, `InteractsWithShopApi`, `ProductForm`, `ProcessProductImportBatchJob`, `ProductUpdateBatch`, `ProcessProductImportBatchJob.php`, `InteractsWithShopApiTest.php`, `Product`, `Filament\Tables\Table`, `ProcessProductUpdateItemJob`, `.makeOpenCartExportItem`, `CatalogEntityShopScopedDuplicationTest.php`, `string_value`, `ProductShopBindingServiceAttributeTranslationTest.php`, `ProcessProductExportItemJobFailureTest.php`, `Illuminate\Database\Eloquent\Collection`, `Illuminate\Http\Client\Response`, `RuntimeException`, `ProcessProductExportItemJob`, `ProcessProductUpdateBatchJobTouchedRowsTest.php`, `CommonTextFormTrait`, `ProductImportBatchesStatusEnum`?**
  _High betweenness centrality (0.068) - this node is a cross-community bridge._
- **Should `TestCase` be split into smaller, more focused modules?**
  _Cohesion score 0.09971509971509972 - nodes in this community are weakly interconnected._
- **Why does `Category` connect `Category` to `ProductToAttribute`, `.parent`, `ProductsTable.php`, `ProductShopBindingService`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `Filament\Schemas\Schema`, `Attribute`, `ProductImportItemProductLinkingTest.php`, `AttributeDescription`, `ProductImportItemsRelationManager.php`, `CategoryDescriptionAiTranslatorService`, `ProductImportItemsRelationManager`, `ProcessProductImportBatchJobExcelFullCycleDuplicatesTest.php`, `ShopLanguage`, `CategoryFormExternalCategoryIdTest`, `CategoriesTable.php`, `Illuminate\Database\Eloquent\Model`, `ProcessProductUpdateBatchJob.php`, `CategoryResource`, `Brand`, `AiTranslationService`, `ProcessProductImportBatchJob`, `CategoryDescription`, `ProcessProductImportBatchJob.php`, `Product`, `AiTranslationHashCacheServicesTest.php`, `ProductShopBindingServiceExternalMappingsTest.php`, `Filament\Tables\Table`, `EditProduct.php`, `CatalogEntityShopScopedDuplicationTest.php`, `integer_value`, `ProductResourceOptionsService.php`, `ProductEditPersistenceService`, `string_value`, `ProcessProductUpdateBatchJob`, `ProductShopBindingServiceAttributeTranslationTest.php`, `Illuminate\Support\Str`, `ProductSearchTablesTest.php`, `RuntimeException`, `CategoryAttributeDeletionCascadeTest`, `EditProduct`, `.buildOptionsByIds`, `ModelReadMethodsTest.php`?**
  _High betweenness centrality (0.056) - this node is a cross-community bridge._
- **Should `ProductImportItem` be split into smaller, more focused modules?**
  _Cohesion score 0.06387921022067364 - nodes in this community are weakly interconnected._