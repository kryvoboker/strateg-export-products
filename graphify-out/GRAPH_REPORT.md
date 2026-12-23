# Graph Report - strateg-export-products  (2026-12-23)

## Corpus Check
- 381 files · ~145,002 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 35 file(s) not represented in the graph (top: (none) 19, .xml 9, .neon 5)

## Summary
- 4173 nodes · 10082 edges · 218 communities (98 shown, 120 thin omitted)
- Extraction: 98% EXTRACTED · 2% INFERRED · 0% AMBIGUOUS · INFERRED: 203 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `ef5a2ccd`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- ProductShopBindingService.php
- TestCase
- ProductImportItem
- ManufacturersTable.php
- Illuminate\Support\Facades\Log
- ProductsTable.php
- ProductShopBindingService
- Illuminate\Database\Eloquent\Relations\BelongsTo
- Shop
- Filament\Schemas\Schema
- Attribute
- ProductBackups
- ProductImportItemProductLinkingTest.php
- ProcessProductUpdateItemJob
- ShopLanguage
- ProductImportItemsRelationManager.php
- ProcessProductImportBatchJobExcelFullCycleDuplicatesTest.php
- ProductImportItemsRelationManager
- ProductUpdateBatchesStatusEnum
- ProductUpdateItem
- Filament\Tables\Table
- CategoryForm.php
- ProductDeleteItem
- Illuminate\Support\Facades\Schema
- Illuminate\Database\Schema\Blueprint
- ProductsTable
- ProcessProductRestoreBatchJobTest.php
- ProcessCatalogProductRestoreItemJob
- ProductsTableDeleteQueueTest.php
- Category
- ProductImportBatch
- ProductUpdateQueueService.php
- Filament\Resources\Pages\EditRecord
- ProcessProductShopBindingJob
- ProductExportItemsStatusEnum
- ProcessProductUpdateBatchJob.php
- ProductShop
- Illuminate\Http\Client\Response
- ProductExportItem
- ShopLanguage.php
- ModelReadMethodsTest
- AttributeDescription
- BatchErrorLogDownloadTest.php
- string_value
- Brand
- ProductForm
- CreateProductUpdateBatch
- ProductBatchJobsErrorAuditTest
- ProcessProductImportBatchJob
- ProductUpdateBatch
- CategoryDescription
- ProcessProductImportBatchJob.php
- InteractsWithShopApiTest.php
- EditShopLanguage.php
- ProcessProductDeleteBatchJob
- Product
- ProcessProductDeleteBatchJob.php
- AiTranslationHashCacheServicesTest.php
- Illuminate\Database\Capsule\Manager
- ProductUpdateQueueService
- TotalModelItemsResourceTrait
- User
- SdkClientGuardTest.php
- ProductDeleteQueueServiceTest.php
- ProcessProductUpdateItemJobTest
- ProcessProductExportItemJob
- ProductBackupRestoreService
- EditProduct.php
- Manufacturer
- Illuminate\Support\Collection
- CreateProductImportBatchGoogleSheetsAsyncTest
- ProductResourceOptionsService.php
- Throwable
- .buildProductsPayloadFromSheetsRowBased
- HelpersTest
- AttributeDescriptionAiTranslatorService
- Shop.php
- UserResource
- Filament\Resources\Pages\CreateRecord
- ProcessProductUpdateBatchJob
- ModelReadMethodsTest.php
- ProductDeleteBatch
- ProcessProductExportItemJobFailureTest.php
- Filament\Forms\Components\DateTimePicker
- Illuminate\Database\Eloquent\Model
- ProductExportRecoveryServiceTest
- ProductDeleteQueueService
- Illuminate\Database\Eloquent\Collection
- ProcessProductImportBatchJobExcelFullCycleDuplicatesTest
- PHPUnit\Framework\TestCase
- ProcessProductDeleteItemJobTest
- CreateProductDelete
- ProductUpdateItemsRelationManager
- BatchErrorLogDownloadTest
- ProductExportQueueService
- OpaChirikPanelProvider.php
- Category.php
- ShopResource
- ApiTelegramMessageService
- Filament\Resources\Pages\ListRecords
- ListProductUpdateBatches
- .normalizeOrGenerateSeoUrls
- .parent
- ProcessProductImportBatchSeoUrlsLanguagesTest
- ProductBatchErrorAuditServiceTest
- SdkClientGuardTest
- ProductExportRecoveryService.php
- UserFactory.php
- ProductDeleteResource
- UsersTable.php
- ProductDeletesTable.php
- ProductDeleteItemsStatusEnum
- EditProductExternalProductIdTest.php
- AttributeForm.php
- EditProduct
- 0001_01_01_000002_create_jobs_table.php
- EditProductAttributeNullLanguagePersistenceTest.php
- ProductsTableLocalUpdateQueueTest
- ProductImportBatchesStatusEnum
- AttributeResource
- autoload-dev
- CategoryFormExternalCategoryIdTest.php
- .seedSearchData
- DatabaseSeeder.php
- ProcessProductImportBatchJobCategoryTreeTest
- helpers.php
- OpenAiTranslatorService
- 0001_01_01_000000_create_users_table.php
- ProcessProductImportBatchJobAutoBindShopIdTest.php
- {closure#9}
- .test_it_exports_single_import_product_to_shop_one_via_real_api
- BrandDescriptionAiTranslatorService
- CategoryNameAiTranslatorService
- .test_it_queues_only_products_with_valid_external_backups_and_creates_failed_items_for_others
- ProcessProductExportItemJobShopScopePayloadTest
- ManufacturerDescriptionAiTranslatorService
- AiTranslationService.php
- ProductAttributeTextAiTranslatorService
- ProductRestoreQueueServiceTest
- NormalizesSeoSlug
- ProductNameAiTranslatorService
- CategoryDescriptionAiTranslatorService
- compilerOptions
- 0001_01_01_000001_create_cache_table.php
- 2025_12_04_215352_add_jsonb_indexes_to_product_import_items_table.php
- package.json
- 2026_02_13_192252_add_jsonb_indexes_to_product_update_items_table.php
- 2025_12_05_114159_create_categories_table.php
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
- ProductImportPayloadTranslationService
- psr-4
- category-children-browser.blade.php
- category-children-browser-node.blade.php
- vite-env.d.ts
- Controller.php

## God Nodes (most connected - your core abstractions)
1. `Product` - 235 edges
2. `Shop` - 184 edges
3. `ProductImportItem` - 130 edges
4. `ProductShop` - 130 edges
5. `ProductImportBatch` - 121 edges
6. `ShopLanguage` - 110 edges
7. `Category` - 108 edges
8. `ProcessProductImportBatchJob` - 101 edges
9. `TestCase` - 98 edges
10. `ProductUpdateItem` - 91 edges

## Surprising Connections (you probably didn't know these)
- `{closure#5}()` --calls--> `integer_value()`  [INFERRED]
  app-code/app/app/Models/Products/ProductBackups.php → app-code/app/app/Supports/helpers.php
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

## Communities (218 total, 120 thin omitted)

### Community 0 - "ProductShopBindingService.php"
Cohesion: 0.03
Nodes (32): {closure#16}(), ProductDiscount, ProductImage, ProductSpecial, ProductToAttribute, SeoUrl, {closure#1}(), {closure#11}() (+24 more)

### Community 1 - "TestCase"
Cohesion: 0.04
Nodes (34): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), ExampleTest, OpaChirikPanelLoginPageLoadsTest, {closure#1}(), {closure#2}() (+26 more)

### Community 2 - "ProductImportItem"
Cohesion: 0.06
Nodes (26): {closure#10}(), {closure#11}(), {closure#12}(), {closure#14}(), {closure#21}(), {closure#22}(), {closure#31}(), {closure#33}() (+18 more)

### Community 3 - "ManufacturersTable.php"
Cohesion: 0.11
Nodes (11): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+3 more)

### Community 4 - "Illuminate\Support\Facades\Log"
Cohesion: 0.13
Nodes (6): ProcessAttributeNameTranslationJob, ProcessCatalogProductRestoreBatchJob, ProcessCategoryNameTranslationJob, ProcessProductRestoreBatchJob, ProcessProductTranslationJob, ProductPayloadBuilderService

### Community 5 - "ProductsTable.php"
Cohesion: 0.06
Nodes (33): {closure#1}(), {closure#14}(), {closure#15}(), {closure#17}(), {closure#18}(), {closure#20}(), {closure#21}(), {closure#23}() (+25 more)

### Community 6 - "ProductShopBindingService"
Cohesion: 0.06
Nodes (6): CategoryProduct, ProductToManufacturerBrand, {closure#11}(), {closure#8}(), ProductShopBindingService, ProductShopBindingServiceExternalMappingsTest

### Community 7 - "Illuminate\Database\Eloquent\Relations\BelongsTo"
Cohesion: 0.05
Nodes (6): {closure#2}(), AttributeShop, BrandShop, CategoryShop, ManufacturerShop, UserGroupToShop

### Community 8 - "Shop"
Cohesion: 0.07
Nodes (9): {closure#16}(), {closure#51}(), {closure#53}(), {closure#55}(), {closure#57}(), {closure#59}(), Shop, ProcessProductUpdateItemJobBackupFlowTest (+1 more)

### Community 9 - "Filament\Schemas\Schema"
Cohesion: 0.06
Nodes (7): BrandForm, {closure#2}(), {closure#2}(), ManufacturerForm, ProductDeleteForm, ProductImportBatchForm, ProductUpdateBatchForm

### Community 10 - "Attribute"
Cohesion: 0.07
Nodes (16): AttributesTable, {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#3}(), {closure#4}(), {closure#5}() (+8 more)

### Community 11 - "ProductBackups"
Cohesion: 0.07
Nodes (6): ProductBackups, ProcessProductRestoreBatchJobTest, channel(), ProductImportItemsRestoreFromBackupTest, channel(), ProductBackupsRetentionTest

### Community 14 - "ProcessProductUpdateItemJob"
Cohesion: 0.11
Nodes (9): ProcessProductUpdateItemJob, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}() (+1 more)

### Community 15 - "ShopLanguage"
Cohesion: 0.07
Nodes (11): {closure#20}(), {closure#112}(), ProductDescription, ShopLanguage, {closure#1}(), {closure#12}(), ProductEditStateBuilderService, {closure#14}() (+3 more)

### Community 16 - "ProductImportItemsRelationManager.php"
Cohesion: 0.03
Nodes (19): {closure#1}(), {closure#24}(), {closure#37}(), {closure#38}(), {closure#63}(), {closure#70}(), {closure#74}(), {closure#79}() (+11 more)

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
Cohesion: 0.05
Nodes (31): {closure#1}(), {closure#10}(), {closure#12}(), {closure#17}(), {closure#19}(), {closure#20}(), {closure#21}(), {closure#22}() (+23 more)

### Community 21 - "Filament\Tables\Table"
Cohesion: 0.07
Nodes (8): ManufacturersTable, ProductDeleteItemsRelationManager, ProductDeletesTable, ProductUpdateBatchesTable, ShopLanguagesTable, ShopLanguagesRelationManager, ShopsTable, UsersTable

### Community 22 - "CategoryForm.php"
Cohesion: 0.10
Nodes (3): CategoryForm, {closure#3}(), {closure#7}()

### Community 23 - "ProductDeleteItem"
Cohesion: 0.13
Nodes (14): {closure#1}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#3}(), {closure#4}(), {closure#5}() (+6 more)

### Community 24 - "Illuminate\Support\Facades\Schema"
Cohesion: 0.02
Nodes (37): {closure#1}(), {closure#2}(), {closure#1}(), {closure#1}(), {closure#1}(), {closure#1}(), {closure#1}(), {closure#1}() (+29 more)

### Community 25 - "Illuminate\Database\Schema\Blueprint"
Cohesion: 0.03
Nodes (108): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}(), {closure#10}() (+100 more)

### Community 27 - "ProcessProductRestoreBatchJobTest.php"
Cohesion: 0.11
Nodes (13): channel(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#2}(), {closure#3}(), {closure#4}() (+5 more)

### Community 29 - "ProductsTableDeleteQueueTest.php"
Cohesion: 0.09
Nodes (3): channel(), ProductsTableDeleteQueueTest, setUser()

### Community 30 - "Category"
Cohesion: 0.06
Nodes (17): CategoriesTable, {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}() (+9 more)

### Community 31 - "ProductImportBatch"
Cohesion: 0.07
Nodes (18): {closure#2}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}() (+10 more)

### Community 32 - "ProductUpdateQueueService.php"
Cohesion: 0.14
Nodes (7): ProductUpdateBatchesSourceTypeEnum, CSV_FILE, EDIT_PRODUCT_API, EXCEL_FILE, GOOGLE_SHEET, LOCAL_PRODUCTS, {closure#3}()

### Community 33 - "Filament\Resources\Pages\EditRecord"
Cohesion: 0.07
Nodes (8): CreateAttribute, EditAttribute, AttributeForm, EditBrand, EditCategory, EditManufacturer, EditProductDelete, EditPageTrait

### Community 34 - "ProcessProductShopBindingJob"
Cohesion: 0.13
Nodes (4): ProcessProductShopBindingJob, channel(), ProcessProductShopBindingJobLoggingTest, ProcessProductShopBindingJobTest

### Community 35 - "ProductExportItemsStatusEnum"
Cohesion: 0.09
Nodes (17): ProductExportItemsStatusEnum, EXPORTED, FAILED, NORMALIZED, PARTIAL_FAILED, PROCESSING, QUEUED, {closure#1}() (+9 more)

### Community 36 - "ProcessProductUpdateBatchJob.php"
Cohesion: 0.06
Nodes (8): ProductUpdateItemsStatusEnum, FAILED, NEW, NORMALIZED, NOT_QUEUED, PROCESSING, SUCCESSED, {closure#24}()

### Community 37 - "ProductShop"
Cohesion: 0.05
Nodes (14): {closure#41}(), {closure#45}(), {closure#69}(), {closure#76}(), {closure#13}(), {closure#20}(), {closure#36}(), {closure#52}() (+6 more)

### Community 38 - "Illuminate\Http\Client\Response"
Cohesion: 0.12
Nodes (7): {closure#1}(), {closure#1}(), {closure#2}(), ProcessProductDeleteItemJob, {closure#2}(), {closure#1}(), {closure#2}()

### Community 39 - "ProductExportItem"
Cohesion: 0.08
Nodes (5): {closure#1}(), ProductExportItem, {closure#1}(), ProductExportBatchStatusService, ProductExportQueueServiceTest

### Community 40 - "ShopLanguage.php"
Cohesion: 0.17
Nodes (8): {closure#1}(), {closure#10}(), {closure#2}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#8}(), {closure#9}()

### Community 44 - "string_value"
Cohesion: 0.09
Nodes (9): {closure#1}(), InteractsWithShopApi, {closure#1}(), {closure#3}(), {closure#5}(), {closure#7}(), {closure#8}(), string_value() (+1 more)

### Community 45 - "Brand"
Cohesion: 0.07
Nodes (15): BrandsTable, {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#3}(), {closure#4}(), {closure#5}() (+7 more)

### Community 50 - "ProductUpdateBatch"
Cohesion: 0.12
Nodes (10): {closure#2}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}(), {closure#8}() (+2 more)

### Community 51 - "CategoryDescription"
Cohesion: 0.07
Nodes (12): {closure#7}(), CategoryDescription, {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#17}(), {closure#2}() (+4 more)

### Community 52 - "ProcessProductImportBatchJob.php"
Cohesion: 0.07
Nodes (3): ProductImportAttributePairsException, {closure#8}(), AiPromptHasherService

### Community 53 - "InteractsWithShopApiTest.php"
Cohesion: 0.16
Nodes (8): {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), dateTime(), InteractsWithShopApiTest, isOpenCart(), send()

### Community 54 - "EditShopLanguage.php"
Cohesion: 0.16
Nodes (3): CreateShopLanguage, EditShopLanguage, CommonTrait

### Community 56 - "Product"
Cohesion: 0.03
Nodes (26): {closure#1}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#17}(), {closure#18}(), {closure#19}(), {closure#2}() (+18 more)

### Community 62 - "TotalModelItemsResourceTrait"
Cohesion: 0.08
Nodes (11): AdminNavigationGroupEnum, Catalog, ProductManagement, Shops, Users, BrandResource, ManufacturerResource, ProductResource (+3 more)

### Community 64 - "SdkClientGuardTest.php"
Cohesion: 0.19
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 65 - "ProductDeleteQueueServiceTest.php"
Cohesion: 0.11
Nodes (13): ProductDeleteBatchesStatusEnum, CANCELED, COMPLETED, FAILED, NEW, PARTIAL_FAILED, PROCESSING, {closure#1}() (+5 more)

### Community 67 - "ProcessProductExportItemJob"
Cohesion: 0.10
Nodes (3): ProcessProductExportItemJob, array_value(), ProcessProductExportItemJobFailureTest

### Community 70 - "Manufacturer"
Cohesion: 0.05
Nodes (6): BrandDescription, {closure#1}(), {closure#2}(), Manufacturer, ManufacturerDescription, CatalogEntityShopScopedDuplicationTest

### Community 71 - "Illuminate\Support\Collection"
Cohesion: 0.10
Nodes (9): {closure#15}(), {closure#16}(), {closure#20}(), {closure#24}(), {closure#27}(), {closure#10}(), {closure#13}(), {closure#2}() (+1 more)

### Community 73 - "ProductResourceOptionsService.php"
Cohesion: 0.05
Nodes (12): {closure#1}(), {closure#11}(), {closure#13}(), {closure#15}(), {closure#19}(), {closure#2}(), {closure#3}(), {closure#4}() (+4 more)

### Community 75 - ".buildProductsPayloadFromSheetsRowBased"
Cohesion: 0.17
Nodes (3): {closure#21}(), {closure#22}(), {closure#4}()

### Community 76 - "HelpersTest"
Cohesion: 0.11
Nodes (10): {closure#1}(), {closure#2}(), clear_telephone(), normalize_array_payload(), normalize_positive_int_list(), parse_telephone(), string_to_array(), trim_strs_in_arr() (+2 more)

### Community 79 - "UserResource"
Cohesion: 0.15
Nodes (3): CreateUser, EditUser, UserResource

### Community 80 - "Filament\Resources\Pages\CreateRecord"
Cohesion: 0.15
Nodes (4): CreateBrand, CreateCategory, CreateManufacturer, CreateProduct

### Community 81 - "ProcessProductUpdateBatchJob"
Cohesion: 0.08
Nodes (4): {closure#1}(), ProcessProductUpdateBatchJob, ProcessProductUpdateBatchJobLocalCreateOnMissingTest, ProductUpdateInstructionsLogicTest

### Community 83 - "ModelReadMethodsTest.php"
Cohesion: 0.11
Nodes (5): {closure#1}(), {closure#1}(), {closure#2}(), {closure#3}(), TestIsolationGuardTest

### Community 84 - "ProductDeleteBatch"
Cohesion: 0.13
Nodes (5): {closure#1}(), {closure#2}(), {closure#2}(), ProductDeleteBatch, ProductDeleteQueueServiceTest

### Community 85 - "ProcessProductExportItemJobFailureTest.php"
Cohesion: 0.04
Nodes (53): {closure#1}(), {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#2}(), {closure#3}(), {closure#4}() (+45 more)

### Community 87 - "Illuminate\Database\Eloquent\Model"
Cohesion: 0.08
Nodes (5): {closure#1}(), AiTranslationCacheRelationTrait, {closure#1}(), DescriptionsTrait, SeoUrlRelationTrait

### Community 90 - "Illuminate\Database\Eloquent\Collection"
Cohesion: 0.09
Nodes (11): {closure#20}(), {closure#52}(), {closure#54}(), {closure#56}(), {closure#58}(), {closure#60}(), {closure#1}(), {closure#2}() (+3 more)

### Community 93 - "PHPUnit\Framework\TestCase"
Cohesion: 0.20
Nodes (4): EditProductImmutableFieldsTest, ProductFormImmutableFieldsTest, ExampleTest, ProductUpdateItemsNoInlineEditTest

### Community 96 - "ProductUpdateItemsRelationManager"
Cohesion: 0.15
Nodes (5): {closure#11}(), {closure#16}(), {closure#18}(), ProductUpdateItemsRelationManager, ProductUpdateItemsDeleteVisibilityTest

### Community 100 - "Category.php"
Cohesion: 0.24
Nodes (6): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}()

### Community 101 - "ShopResource"
Cohesion: 0.15
Nodes (3): CreateShop, EditShop, ShopResource

### Community 103 - "Filament\Resources\Pages\ListRecords"
Cohesion: 0.07
Nodes (9): ListAttributes, ListBrands, ListManufacturers, ListProducts, ListProductDeletes, ListProductImportBatches, ListShopLanguages, ListShops (+1 more)

### Community 110 - "ProductExportRecoveryService.php"
Cohesion: 0.13
Nodes (5): ProcessQueueOnceCommand, RecoverStaleProductExportsCommand, {closure#1}(), {closure#2}(), ProductExportRecoveryService

### Community 112 - "ProductDeleteResource"
Cohesion: 0.08
Nodes (8): DownloadBatchErrorLogAction, ViewProductDeleteBatch, ProductDeleteResource, {closure#6}(), {closure#7}(), ViewProductImportBatch, ViewProductUpdateBatch, ProductUpdateBatchResource

### Community 113 - "UsersTable.php"
Cohesion: 0.11
Nodes (7): BooleanFilterTrait, FieldOptionResolverTrait, BooleanTableTrait, CommonTextTableTrait, DateTableTrait, ImageTableTrait, {closure#2}()

### Community 114 - "ProductDeletesTable.php"
Cohesion: 0.12
Nodes (10): ProductDeleteBatchesSourceTypeEnum, ADMIN_PANEL, EXCEL_FILE, GOOGLE_SHEET, LOCAL_PRODUCTS, {closure#3}(), {closure#4}(), {closure#5}() (+2 more)

### Community 115 - "ProductDeleteItemsStatusEnum"
Cohesion: 0.33
Nodes (5): ProductDeleteItemsStatusEnum, DELETED, FAILED, NEW, PROCESSING

### Community 117 - "AttributeForm.php"
Cohesion: 0.08
Nodes (7): {closure#2}(), ShopLanguageForm, ShopForm, CommonTextFormTrait, ImageFormTrait, ToggleCheckboxFormTrait, UserForm

### Community 118 - "EditProduct"
Cohesion: 0.11
Nodes (3): {closure#3}(), EditProduct, EditProductApiSaveSanitizationTest

### Community 119 - "0001_01_01_000002_create_jobs_table.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 120 - "EditProductAttributeNullLanguagePersistenceTest.php"
Cohesion: 0.25
Nodes (4): {closure#1}(), {closure#2}(), {closure#3}(), EditProductAttributeNullLanguagePersistenceTest

### Community 122 - "ProductImportBatchesStatusEnum"
Cohesion: 0.05
Nodes (29): ProductImportBatchesSourceTypeEnum, ADMIN_PANEL, CSV_FILE, EXCEL_FILE, GOOGLE_SHEET, ProductImportBatchesStatusEnum, CANCELED, COMPLETED (+21 more)

### Community 124 - "autoload-dev"
Cohesion: 0.67
Nodes (3): autoload-dev, psr-4, Tests\\

### Community 125 - "CategoryFormExternalCategoryIdTest.php"
Cohesion: 0.29
Nodes (4): CategoryFormExternalCategoryIdTest, {closure#1}(), {closure#2}(), {closure#3}()

### Community 129 - "helpers.php"
Cohesion: 0.08
Nodes (20): {closure#11}(), {closure#12}(), {closure#24}(), decode_html_entities(), escape_special_html(), from_json(), get_now_date(), json_decode_throw() (+12 more)

### Community 130 - "OpenAiTranslatorService"
Cohesion: 0.21
Nodes (3): OpenAiTranslatorService, OpenAiRateLimiterService, ManufacturerNameAiTranslatorService

### Community 131 - "0001_01_01_000000_create_users_table.php"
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
Cohesion: 0.12
Nodes (4): CategoryResource, {closure#5}(), {closure#6}(), ListCategories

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

### Community 248 - "ProductImportPayloadTranslationService"
Cohesion: 0.07
Nodes (8): AppServiceProvider, {closure#1}(), {closure#2}(), {closure#3}(), AiTranslationPromptBuilderService, ProductImportPayloadTranslationService, AppServiceProviderTest, FakeAiTranslationService

### Community 249 - "psr-4"
Cohesion: 0.33
Nodes (6): autoload, files, psr-4, App\\, Database\\Factories\\, Database\\Seeders\\

## Knowledge Gaps
- **76 isolated node(s):** `EXCEL_FILE`, `GOOGLE_SHEET`, `ADMIN_PANEL`, `LOCAL_PRODUCTS`, `NEW` (+71 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 1299 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **120 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Product` connect `Product` to `ProductShopBindingService.php`, `TestCase`, `ProductImportItem`, `Illuminate\Support\Facades\Log`, `ProductsTable.php`, `{closure#9}`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `Shop`, `ProductShopBindingService`, `.test_it_queues_only_products_with_valid_external_backups_and_creates_failed_items_for_others`, `ProcessProductExportItemJobShopScopePayloadTest`, `AiTranslationService.php`, `ProductAttributeTextAiTranslatorService`, `ProcessProductUpdateItemJob`, `ShopLanguage`, `ProductImportItemsRelationManager.php`, `ProductNameAiTranslatorService`, `ProductImportItemsRelationManager`, `ProductUpdateBatchesStatusEnum`, `ProcessProductImportBatchJobExcelFullCycleDuplicatesTest.php`, `ProductImportItemsRestoreFromBackupTest.php`, `ProductRestoreQueueServiceTest`, `Illuminate\Database\Schema\Blueprint`, `ProductsTable`, `ProcessProductRestoreBatchJobTest.php`, `ProcessCatalogProductRestoreItemJob`, `ProductsTableDeleteQueueTest.php`, `ProductUpdateQueueService.php`, `ProductExportItemsStatusEnum`, `ProcessProductUpdateBatchJob.php`, `ProductShop`, `Illuminate\Http\Client\Response`, `ProductExportItem`, `.test_it_exports_single_import_product_to_shop_one_via_real_api`, `string_value`, `ProductForm`, `ProductBatchJobsErrorAuditTest`, `ProductUpdateBatch`, `CategoryDescription`, `ProcessProductImportBatchJob.php`, `ProcessProductDeleteBatchJob`, `ProductBackups`, `ProcessProductDeleteBatchJob.php`, `AiTranslationHashCacheServicesTest.php`, `Illuminate\Database\Capsule\Manager`, `ProductUpdateQueueService`, `ProductImportItemProductLinkingTest.php`, `TotalModelItemsResourceTrait`, `ProcessProductUpdateItemJobTest`, `ProcessProductExportItemJob`, `ProductBackupRestoreService`, `EditProduct.php`, `Manufacturer`, `ProductEditPersistenceService`, `Shop.php`, `Filament\Resources\Pages\CreateRecord`, `ProcessProductUpdateBatchJob`, `ProductShopBindingServiceAttributeTranslationTest.php`, `ProcessProductExportItemJobFailureTest.php`, `Illuminate\Database\Eloquent\Model`, `ProductTranslationDispatchTest`, `ProductSearchTablesTest.php`, `ProcessProductImportBatchJobExcelFullCycleDuplicatesTest`, `PHPUnit\Framework\TestCase`, `ProcessProductDeleteItemJobTest`, `Category.php`, `ProcessProductImportBatchSeoUrlsLanguagesTest`, `EditProduct`, `ProductsTableLocalUpdateQueueTest`, `ProductImportBatchesStatusEnum`, `.seedSearchData`?**
  _High betweenness centrality (0.111) - this node is a cross-community bridge._
- **What connects `EXCEL_FILE`, `GOOGLE_SHEET`, `ADMIN_PANEL` to the rest of the system?**
  _76 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `ProductShopBindingService.php` be split into smaller, more focused modules?**
  _Cohesion score 0.031089294062646097 - nodes in this community are weakly interconnected._
- **Why does `Shop` connect `Shop` to `ProductShopBindingService.php`, `TestCase`, `ProductImportItem`, `ManufacturersTable.php`, `Illuminate\Support\Facades\Log`, `ProductsTable.php`, `{closure#9}`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `.test_it_exports_single_import_product_to_shop_one_via_real_api`, `Filament\Schemas\Schema`, `Attribute`, `.test_it_queues_only_products_with_valid_external_backups_and_creates_failed_items_for_others`, `ProcessProductExportItemJobShopScopePayloadTest`, `ProcessProductUpdateItemJob`, `ProductImportItemsRelationManager.php`, `ProductImportItemsRelationManager`, `ProductUpdateItem`, `Filament\Tables\Table`, `CategoryForm.php`, `ProductDeleteItem`, `Illuminate\Database\Schema\Blueprint`, `ProcessCatalogProductRestoreItemJob`, `Category`, `ProductImportBatch`, `ProductExportItemsStatusEnum`, `ProductShop`, `Illuminate\Http\Client\Response`, `BatchErrorLogDownloadTest.php`, `string_value`, `Brand`, `ProductForm`, `ProductUpdateBatch`, `ProcessProductImportBatchJob.php`, `InteractsWithShopApiTest.php`, `Product`, `TotalModelItemsResourceTrait`, `ProcessProductUpdateItemJobTest`, `ProcessProductExportItemJob`, `Manufacturer`, `Shop.php`, `ProductShopBindingServiceAttributeTranslationTest.php`, `ProcessProductExportItemJobFailureTest.php`, `Illuminate\Database\Eloquent\Model`, `ProcessProductDeleteItemJobTest`, `Category.php`, `AttributeForm.php`, `ProductImportBatchesStatusEnum`?**
  _High betweenness centrality (0.075) - this node is a cross-community bridge._
- **Should `TestCase` be split into smaller, more focused modules?**
  _Cohesion score 0.03602484472049689 - nodes in this community are weakly interconnected._
- **Why does `Category` connect `Category` to `ProductShopBindingService.php`, `ProcessProductImportBatchJobCategoryTreeTest`, `ProductsTable.php`, `ProductShopBindingService`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `CategoryNameAiTranslatorService`, `ProductImportItemProductLinkingTest.php`, `ShopLanguage`, `ProductImportItemsRelationManager.php`, `CategoryDescriptionAiTranslatorService`, `ProductImportItemsRelationManager`, `ProcessProductImportBatchJobExcelFullCycleDuplicatesTest.php`, `CategoryForm.php`, `Illuminate\Database\Schema\Blueprint`, `ProcessProductUpdateBatchJob.php`, `ProductShop`, `CategoryResource`, `ModelReadMethodsTest`, `ProcessProductImportBatchJob`, `CategoryDescription`, `ProcessProductImportBatchJob.php`, `Product`, `AiTranslationHashCacheServicesTest.php`, `ProductShopBindingServiceExternalMappingsTest.php`, `TotalModelItemsResourceTrait`, `EditProduct.php`, `Manufacturer`, `ProductResourceOptionsService.php`, `ProductEditPersistenceService`, `Shop.php`, `Filament\Resources\Pages\CreateRecord`, `ProcessProductUpdateBatchJob`, `ProductShopBindingServiceAttributeTranslationTest.php`, `ModelReadMethodsTest.php`, `Illuminate\Database\Eloquent\Model`, `ProductSearchTablesTest.php`, `Category.php`, `.parent`, `EditProduct`, `CategoryFormExternalCategoryIdTest.php`, `.seedSearchData`?**
  _High betweenness centrality (0.053) - this node is a cross-community bridge._
- **Should `ProductImportItem` be split into smaller, more focused modules?**
  _Cohesion score 0.05587808417997097 - nodes in this community are weakly interconnected._