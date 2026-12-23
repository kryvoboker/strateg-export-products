# Graph Report - strateg-export-products  (2026-12-23)

## Corpus Check
- 381 files · ~144,847 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 35 file(s) not represented in the graph (top: (none) 19, .xml 9, .neon 5)

## Summary
- 4171 nodes · 10075 edges · 218 communities (102 shown, 116 thin omitted)
- Extraction: 98% EXTRACTED · 2% INFERRED · 0% AMBIGUOUS · INFERRED: 203 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `c61e62e1`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- ProductShopBindingService.php
- TestCase
- ProductImportItem
- ManufacturersTable.php
- Illuminate\Bus\Queueable
- ProductsTable.php
- ShopLanguage
- Illuminate\Database\Eloquent\Relations\BelongsTo
- Shop
- CategoryForm.php
- Attribute
- ProductBackups
- .makeOpenCartExportItem
- ProductImportItemsRestoreFromBackupTest.php
- ProcessProductUpdateItemJob
- ProductDescription
- ProductImportItemsRelationManager.php
- ProcessProductImportBatchJobExcelFullCycleDuplicatesTest.php
- ProductImportItemsRelationManager
- ProductRestoreQueueService.php
- ProductUpdateItem
- Filament\Tables\Table
- ProductUpdateBatchesStatusEnum
- ProductDeleteItem
- Illuminate\Support\Facades\Schema
- Illuminate\Database\Schema\Blueprint
- ProductSearchTablesTest.php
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
- Illuminate\Support\Arr
- ProductImportBatchResource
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
- Filament\Resources\Pages\CreateRecord
- ProcessProductDeleteBatchJob
- Product
- ProcessProductDeleteBatchJob.php
- AiTranslationHashCacheServicesTest.php
- Illuminate\Database\Capsule\Manager
- ProductUpdateQueueService
- TotalModelItemsResourceTrait
- User
- SdkClientGuardTest.php
- CategoryProduct
- ProductImportPayloadTranslationService
- ProcessProductExportItemJob
- ProductBackupRestoreService
- EditProduct.php
- Manufacturer
- ProductShopBindingQueueService.php
- CreateProductImportBatchGoogleSheetsAsyncTest
- ProductResourceOptionsService.php
- Throwable
- .buildProductsPayloadFromSheetsRowBased
- HelpersTest
- AttributeDescriptionAiTranslatorService
- string_value
- UserResource.php
- ManufacturerResource.php
- ProcessProductUpdateBatchJob
- ProductShopBindingServiceAttributeTranslationTest.php
- ModelReadMethodsTest.php
- ProductDeleteBatch
- ProcessProductExportItemJobFailureTest.php
- Filament\Forms\Components\DateTimePicker
- Illuminate\Database\Eloquent\Model
- ProductExportRecoveryServiceTest
- Illuminate\Support\Collection
- Illuminate\Database\Eloquent\Collection
- ProcessProductImportBatchJobExcelFullCycleDuplicatesTest
- PHPUnit\Framework\TestCase
- ProcessProductDeleteItemJobTest
- CreateProductDelete
- ProductUpdateItemsRelationManager
- BatchErrorLogDownloadTest
- ProductExportQueueService.php
- OpaChirikPanelProvider.php
- Category.php
- ProductExportRecoveryService.php
- ApiTelegramMessageService
- Filament\Resources\Pages\ListRecords
- ListProductUpdateBatches
- .normalizeOrGenerateSeoUrls
- .parent
- ProcessProductImportBatchSeoUrlsLanguagesTest
- ProductBatchErrorAuditServiceTest
- SdkClientGuardTest
- RecoverStaleProductExportsCommand.php
- UserFactory.php
- Filament\Actions\Action
- UsersTable.php
- ProductDeleteBatchesSourceTypeEnum
- ProductDeleteItemsStatusEnum
- ProductBackups.php
- CommonTextFormTrait
- EditProduct
- 0001_01_01_000002_create_jobs_table.php
- 2026_02_19_190100_create_manufacturers_tables.php
- .getShopLanguages
- ProductImportBatchesStatusEnum
- parse_telephone
- autoload-dev
- BrandNameAiTranslatorService
- .saveEditedProduct
- DatabaseSeeder.php
- CatalogEntityShopScopedDuplicationTest.php
- helpers.php
- OpenAiTranslatorService
- 0001_01_01_000000_create_users_table.php
- ProcessProductImportBatchJobAutoBindShopIdTest
- {closure#9}
- .test_it_exports_single_import_product_to_shop_one_via_real_api
- ManufacturerNameAiTranslatorService
- .test_it_stops_update_flow_when_backup_request_fails
- .test_it_queues_only_products_with_valid_external_backups_and_creates_failed_items_for_others
- ProcessProductExportItemJobShopScopePayloadTest
- ProcessProductRestoreBatchJobTest
- AiTranslationService.php
- .getShopLanguageOptions
- ProductRestoreQueueServiceTest
- NormalizesSeoSlug
- ViewProductImportBatchItemsPageTest
- CategoryDescriptionAiTranslatorService
- compilerOptions
- .getAttributeOptionsByScope
- .getCategoryOptionsByScope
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
- Illuminate\Support\Facades\DB
- psr-4
- category-children-browser.blade.php
- category-children-browser-node.blade.php
- vite-env.d.ts
- Controller.php
- 2026_02_19_190200_create_brands_tables.php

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
- `{closure#6}()` --calls--> `string_value()`  [INFERRED]
  app-code/app/app/Models/Shops/ShopLanguage.php → app-code/app/app/Supports/helpers.php
- `{closure#10}()` --calls--> `integer_value()`  [INFERRED]
  app-code/app/app/Models/Shops/ShopLanguage.php → app-code/app/app/Supports/helpers.php
- `{closure#1}()` --calls--> `string_value()`  [INFERRED]
  app-code/app/app/Models/Trait/DescriptionsTrait.php → app-code/app/app/Supports/helpers.php

## Import Cycles
- None detected.

## Communities (218 total, 116 thin omitted)

### Community 0 - "ProductShopBindingService.php"
Cohesion: 0.03
Nodes (32): {closure#16}(), ProductDiscount, ProductImage, ProductSpecial, ProductToAttribute, SeoUrl, {closure#1}(), {closure#11}() (+24 more)

### Community 1 - "TestCase"
Cohesion: 0.04
Nodes (30): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), ExampleTest, OpaChirikPanelLoginPageLoadsTest, {closure#1}(), ProcessProductShopBindingUniqueDispatchTest (+22 more)

### Community 2 - "ProductImportItem"
Cohesion: 0.06
Nodes (25): {closure#10}(), {closure#11}(), {closure#12}(), {closure#14}(), {closure#21}(), {closure#22}(), {closure#31}(), {closure#33}() (+17 more)

### Community 3 - "ManufacturersTable.php"
Cohesion: 0.11
Nodes (11): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+3 more)

### Community 4 - "Illuminate\Bus\Queueable"
Cohesion: 0.13
Nodes (5): ProcessAttributeNameTranslationJob, ProcessCatalogProductRestoreBatchJob, ProcessCategoryNameTranslationJob, ProcessProductRestoreBatchJob, ProcessProductTranslationJob

### Community 5 - "ProductsTable.php"
Cohesion: 0.06
Nodes (33): {closure#1}(), {closure#14}(), {closure#15}(), {closure#17}(), {closure#18}(), {closure#20}(), {closure#21}(), {closure#23}() (+25 more)

### Community 6 - "ShopLanguage"
Cohesion: 0.05
Nodes (7): {closure#112}(), BrandDescription, ManufacturerDescription, ShopLanguage, {closure#11}(), ProductShopBindingService, ProductShopBindingServiceAttributeTranslationTest

### Community 7 - "Illuminate\Database\Eloquent\Relations\BelongsTo"
Cohesion: 0.04
Nodes (9): {closure#2}(), AttributeShop, BrandShop, {closure#1}(), CategoryShop, ManufacturerShop, {closure#1}(), {closure#18}() (+1 more)

### Community 8 - "Shop"
Cohesion: 0.08
Nodes (9): {closure#16}(), {closure#51}(), {closure#53}(), {closure#55}(), {closure#57}(), {closure#59}(), Shop, ShopBackupUrlFieldTest (+1 more)

### Community 9 - "CategoryForm.php"
Cohesion: 0.06
Nodes (5): {closure#2}(), {closure#2}(), {closure#3}(), {closure#7}(), {closure#2}()

### Community 10 - "Attribute"
Cohesion: 0.07
Nodes (15): AttributesTable, {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#3}(), {closure#4}(), {closure#5}() (+7 more)

### Community 11 - "ProductBackups"
Cohesion: 0.06
Nodes (6): ProductBackups, ProductImportItemsRestoreFromBackupTest, channel(), ProductBackupsRetentionTest, channel(), ProductBackupRestoreServiceUnusedSelectionTest

### Community 15 - "ProductDescription"
Cohesion: 0.14
Nodes (7): {closure#20}(), ProductDescription, {closure#1}(), {closure#12}(), {closure#26}(), {closure#6}(), ProductSearchTablesTest

### Community 16 - "ProductImportItemsRelationManager.php"
Cohesion: 0.03
Nodes (17): {closure#1}(), {closure#24}(), {closure#63}(), {closure#70}(), {closure#74}(), {closure#79}(), {closure#80}(), {closure#81}() (+9 more)

### Community 17 - "ProcessProductImportBatchJobExcelFullCycleDuplicatesTest.php"
Cohesion: 0.07
Nodes (21): {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#17}() (+13 more)

### Community 18 - "ProductImportItemsRelationManager"
Cohesion: 0.07
Nodes (8): {closure#23}(), {closure#40}(), {closure#41}(), {closure#44}(), {closure#92}(), ProductImportItemsRelationManager, ProductImportItemsDeleteVisibilityTest, ProductImportItemsEditSanitizationTest

### Community 19 - "ProductRestoreQueueService.php"
Cohesion: 0.17
Nodes (3): {closure#2}(), {closure#5}(), ProductRestoreQueueService

### Community 20 - "ProductUpdateItem"
Cohesion: 0.05
Nodes (33): {closure#1}(), {closure#10}(), {closure#12}(), {closure#16}(), {closure#17}(), {closure#18}(), {closure#19}(), {closure#20}() (+25 more)

### Community 21 - "Filament\Tables\Table"
Cohesion: 0.09
Nodes (7): ProductDeletesTable, ProductUpdateBatchesTable, ListShopLanguages, ShopLanguageForm, ShopLanguageResource, ShopLanguagesTable, ShopsTable

### Community 22 - "ProductUpdateBatchesStatusEnum"
Cohesion: 0.05
Nodes (34): ProductUpdateBatchesStatusEnum, CANCELED, COMPLETED, FAILED, NEW, PARTIAL_FAILED, PROCESSING, ProductUpdateItemsStatusEnum (+26 more)

### Community 23 - "ProductDeleteItem"
Cohesion: 0.10
Nodes (16): {closure#1}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#3}(), {closure#4}(), {closure#5}() (+8 more)

### Community 24 - "Illuminate\Support\Facades\Schema"
Cohesion: 0.02
Nodes (37): {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}(), {closure#1}(), {closure#1}(), {closure#1}(), {closure#1}() (+29 more)

### Community 25 - "Illuminate\Database\Schema\Blueprint"
Cohesion: 0.03
Nodes (109): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}(), {closure#1}() (+101 more)

### Community 27 - "ProcessProductRestoreBatchJobTest.php"
Cohesion: 0.11
Nodes (13): channel(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#2}(), {closure#3}(), {closure#4}() (+5 more)

### Community 29 - "ProductsTableDeleteQueueTest.php"
Cohesion: 0.09
Nodes (3): channel(), ProductsTableDeleteQueueTest, setUser()

### Community 30 - "Category"
Cohesion: 0.06
Nodes (18): CategoriesTable, {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}() (+10 more)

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

### Community 37 - "ProductShop"
Cohesion: 0.07
Nodes (11): CreateProduct, {closure#41}(), {closure#45}(), {closure#69}(), {closure#76}(), {closure#13}(), {closure#20}(), {closure#36}() (+3 more)

### Community 38 - "Illuminate\Http\Client\Response"
Cohesion: 0.12
Nodes (7): {closure#1}(), {closure#1}(), {closure#2}(), ProcessProductDeleteItemJob, {closure#2}(), {closure#1}(), {closure#2}()

### Community 39 - "ProductExportItem"
Cohesion: 0.12
Nodes (5): {closure#1}(), ProductExportItem, {closure#1}(), ProductExportBatchStatusService, ProductExportQueueServiceTest

### Community 40 - "ShopLanguage.php"
Cohesion: 0.17
Nodes (8): {closure#1}(), {closure#10}(), {closure#2}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#8}(), {closure#9}()

### Community 43 - "ProductImportBatchResource"
Cohesion: 0.11
Nodes (3): ListProductImportBatches, ProductImportBatchResource, RunsApplicationMigrations

### Community 44 - "InteractsWithShopApi"
Cohesion: 0.18
Nodes (3): {closure#1}(), InteractsWithShopApi, validate_url()

### Community 45 - "Brand"
Cohesion: 0.07
Nodes (15): BrandsTable, {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#3}(), {closure#4}(), {closure#5}() (+7 more)

### Community 50 - "ProductUpdateBatch"
Cohesion: 0.09
Nodes (12): {closure#2}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}(), {closure#8}() (+4 more)

### Community 51 - "CategoryDescription"
Cohesion: 0.06
Nodes (12): {closure#7}(), CategoryDescription, {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#17}(), {closure#2}() (+4 more)

### Community 53 - "InteractsWithShopApiTest.php"
Cohesion: 0.16
Nodes (8): {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), dateTime(), InteractsWithShopApiTest, isOpenCart(), send()

### Community 54 - "Filament\Resources\Pages\CreateRecord"
Cohesion: 0.09
Nodes (5): CreateBrand, CreateManufacturer, CreateShopLanguage, EditShopLanguage, CommonTrait

### Community 56 - "Product"
Cohesion: 0.04
Nodes (25): {closure#1}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#17}(), {closure#18}(), {closure#19}(), {closure#2}() (+17 more)

### Community 57 - "ProcessProductDeleteBatchJob.php"
Cohesion: 0.11
Nodes (7): ProductDeleteBatchesStatusEnum, CANCELED, COMPLETED, FAILED, NEW, PARTIAL_FAILED, PROCESSING

### Community 59 - "Illuminate\Database\Capsule\Manager"
Cohesion: 0.05
Nodes (4): ProductFormAttributeTabsFallbackTest, channel(), {closure#4}(), ProductExportItemBatchableCompatibilityTest

### Community 62 - "TotalModelItemsResourceTrait"
Cohesion: 0.05
Nodes (14): AdminNavigationGroupEnum, Catalog, ProductManagement, Shops, Users, AttributeResource, ListAttributes, ListProducts (+6 more)

### Community 64 - "SdkClientGuardTest.php"
Cohesion: 0.19
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 65 - "CategoryProduct"
Cohesion: 0.11
Nodes (5): CategoryProduct, ProductToManufacturerBrand, {closure#4}(), {closure#8}(), ProductShopBindingServiceExternalMappingsTest

### Community 69 - "EditProduct.php"
Cohesion: 0.07
Nodes (3): {closure#16}(), {closure#18}(), ProductEditStateBuilderService

### Community 70 - "Manufacturer"
Cohesion: 0.07
Nodes (3): AttributeDescription, Manufacturer, CatalogEntityShopScopedDuplicationTest

### Community 73 - "ProductResourceOptionsService.php"
Cohesion: 0.05
Nodes (13): {closure#1}(), {closure#11}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#19}(), {closure#2}(), {closure#3}() (+5 more)

### Community 75 - ".buildProductsPayloadFromSheetsRowBased"
Cohesion: 0.17
Nodes (3): {closure#21}(), {closure#22}(), {closure#4}()

### Community 76 - "HelpersTest"
Cohesion: 0.14
Nodes (6): normalize_array_payload(), normalize_positive_int_list(), string_to_array(), trim_strs_in_arr(), HelpersTest, run()

### Community 78 - "string_value"
Cohesion: 0.10
Nodes (8): {closure#1}(), {closure#3}(), {closure#5}(), {closure#7}(), {closure#8}(), {closure#1}(), {closure#5}(), string_value()

### Community 79 - "UserResource.php"
Cohesion: 0.11
Nodes (5): CreateUser, EditUser, ListUsers, UsersTable, UserResource

### Community 80 - "ManufacturerResource.php"
Cohesion: 0.11
Nodes (4): ManufacturerResource, ListManufacturers, ManufacturerForm, ManufacturersTable

### Community 81 - "ProcessProductUpdateBatchJob"
Cohesion: 0.08
Nodes (4): {closure#1}(), ProcessProductUpdateBatchJob, ProcessProductUpdateBatchJobLocalCreateOnMissingTest, ProductUpdateInstructionsLogicTest

### Community 83 - "ModelReadMethodsTest.php"
Cohesion: 0.12
Nodes (5): {closure#1}(), {closure#1}(), {closure#2}(), {closure#3}(), TestIsolationGuardTest

### Community 84 - "ProductDeleteBatch"
Cohesion: 0.10
Nodes (11): {closure#1}(), {closure#2}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}() (+3 more)

### Community 85 - "ProcessProductExportItemJobFailureTest.php"
Cohesion: 0.04
Nodes (53): {closure#1}(), {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#2}(), {closure#3}(), {closure#4}() (+45 more)

### Community 87 - "Illuminate\Database\Eloquent\Model"
Cohesion: 0.06
Nodes (9): {closure#1}(), {closure#2}(), {closure#1}(), UserGroupToShop, AiTranslationCacheRelationTrait, {closure#1}(), DescriptionsTrait, SeoUrlRelationTrait (+1 more)

### Community 89 - "Illuminate\Support\Collection"
Cohesion: 0.13
Nodes (9): {closure#15}(), {closure#16}(), {closure#20}(), {closure#24}(), {closure#27}(), {closure#10}(), {closure#13}(), ProductDeleteQueueService (+1 more)

### Community 90 - "Illuminate\Database\Eloquent\Collection"
Cohesion: 0.13
Nodes (6): {closure#20}(), {closure#52}(), {closure#54}(), {closure#56}(), {closure#58}(), {closure#60}()

### Community 93 - "PHPUnit\Framework\TestCase"
Cohesion: 0.20
Nodes (4): EditProductImmutableFieldsTest, ProductFormImmutableFieldsTest, ExampleTest, ProductUpdateItemsNoInlineEditTest

### Community 96 - "ProductUpdateItemsRelationManager"
Cohesion: 0.21
Nodes (3): {closure#11}(), ProductUpdateItemsRelationManager, ProductUpdateItemsDeleteVisibilityTest

### Community 100 - "Category.php"
Cohesion: 0.24
Nodes (6): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}()

### Community 101 - "ProductExportRecoveryService.php"
Cohesion: 0.31
Nodes (3): {closure#1}(), {closure#2}(), ProductExportRecoveryService

### Community 103 - "Filament\Resources\Pages\ListRecords"
Cohesion: 0.09
Nodes (5): BrandResource, ListBrands, BrandForm, ListProductDeletes, ListShops

### Community 112 - "Filament\Actions\Action"
Cohesion: 0.15
Nodes (4): DownloadBatchErrorLogAction, ViewProductDeleteBatch, ViewProductImportBatch, ViewProductUpdateBatch

### Community 113 - "UsersTable.php"
Cohesion: 0.11
Nodes (7): BooleanFilterTrait, FieldOptionResolverTrait, BooleanTableTrait, CommonTextTableTrait, DateTableTrait, ImageTableTrait, {closure#2}()

### Community 114 - "ProductDeleteBatchesSourceTypeEnum"
Cohesion: 0.33
Nodes (5): ProductDeleteBatchesSourceTypeEnum, ADMIN_PANEL, EXCEL_FILE, GOOGLE_SHEET, LOCAL_PRODUCTS

### Community 115 - "ProductDeleteItemsStatusEnum"
Cohesion: 0.33
Nodes (5): ProductDeleteItemsStatusEnum, DELETED, FAILED, NEW, PROCESSING

### Community 116 - "ProductBackups.php"
Cohesion: 0.29
Nodes (5): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}()

### Community 117 - "CommonTextFormTrait"
Cohesion: 0.09
Nodes (7): ProductDeleteItemsRelationManager, ShopLanguagesRelationManager, ShopForm, CommonTextFormTrait, ImageFormTrait, ToggleCheckboxFormTrait, UserForm

### Community 118 - "EditProduct"
Cohesion: 0.09
Nodes (5): {closure#3}(), EditProduct, EditProductApiSaveSanitizationTest, channel(), EditProductExternalProductIdTest

### Community 119 - "0001_01_01_000002_create_jobs_table.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 120 - "2026_02_19_190100_create_manufacturers_tables.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 122 - "ProductImportBatchesStatusEnum"
Cohesion: 0.05
Nodes (31): ProductImportBatchesSourceTypeEnum, ADMIN_PANEL, CSV_FILE, EXCEL_FILE, GOOGLE_SHEET, ProductImportBatchesStatusEnum, CANCELED, COMPLETED (+23 more)

### Community 123 - "parse_telephone"
Cohesion: 0.40
Nodes (4): {closure#1}(), {closure#2}(), clear_telephone(), parse_telephone()

### Community 124 - "autoload-dev"
Cohesion: 0.67
Nodes (3): autoload-dev, psr-4, Tests\\

### Community 129 - "helpers.php"
Cohesion: 0.08
Nodes (20): {closure#11}(), {closure#12}(), {closure#24}(), decode_html_entities(), escape_special_html(), from_json(), get_now_date(), json_decode_throw() (+12 more)

### Community 130 - "OpenAiTranslatorService"
Cohesion: 0.15
Nodes (4): OpenAiTranslatorService, OpenAiRateLimiterService, ManufacturerDescriptionAiTranslatorService, ProductDescriptionAiTranslatorService

### Community 131 - "0001_01_01_000000_create_users_table.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 140 - "AiTranslationService.php"
Cohesion: 0.14
Nodes (3): AttributeNameAiTranslatorService, CategoryNameAiTranslatorService, ProductNameAiTranslatorService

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
Cohesion: 0.09
Nodes (4): AiTranslationService, BrandDescriptionAiTranslatorService, ProductAttributeTextAiTranslatorService, AiTranslationServiceRoutingTest

### Community 190 - "Filament\Schemas\Schema"
Cohesion: 0.14
Nodes (4): ProductDeleteResource, ProductDeleteForm, ProductImportBatchForm, ProductUpdateBatchForm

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

### Community 248 - "Illuminate\Support\Facades\DB"
Cohesion: 0.13
Nodes (5): AppServiceProvider, {closure#1}(), {closure#2}(), {closure#3}(), AppServiceProviderTest

### Community 249 - "psr-4"
Cohesion: 0.33
Nodes (6): autoload, files, psr-4, App\\, Database\\Factories\\, Database\\Seeders\\

### Community 337 - "2026_02_19_190200_create_brands_tables.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

## Knowledge Gaps
- **76 isolated node(s):** `EXCEL_FILE`, `GOOGLE_SHEET`, `ADMIN_PANEL`, `LOCAL_PRODUCTS`, `NEW` (+71 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 1299 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **116 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Product` connect `Product` to `ProductShopBindingService.php`, `TestCase`, `ProductImportItem`, `OpenAiTranslatorService`, `Illuminate\Bus\Queueable`, `ProductsTable.php`, `{closure#9}`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `Shop`, `ShopLanguage`, `.test_it_queues_only_products_with_valid_external_backups_and_creates_failed_items_for_others`, `ProcessProductExportItemJobShopScopePayloadTest`, `AiTranslationService.php`, `.makeOpenCartExportItem`, `ProcessProductUpdateItemJob`, `ProcessProductRestoreBatchJobTest`, `ProductImportItemsRelationManager.php`, `ProcessProductImportBatchJobExcelFullCycleDuplicatesTest.php`, `ProductImportItemsRelationManager`, `ProductRestoreQueueService.php`, `ProductImportItemsRestoreFromBackupTest.php`, `ProductRestoreQueueServiceTest`, `ProductUpdateBatchesStatusEnum`, `ProductDescription`, `Illuminate\Database\Schema\Blueprint`, `ProductSearchTablesTest.php`, `ProcessProductRestoreBatchJobTest.php`, `ProcessCatalogProductRestoreItemJob`, `ProductsTableDeleteQueueTest.php`, `ProductUpdateQueueService.php`, `ProductExportItemsStatusEnum`, `ProcessProductUpdateBatchJob.php`, `ProductShop`, `Illuminate\Http\Client\Response`, `.test_it_exports_single_import_product_to_shop_one_via_real_api`, `Illuminate\Support\Arr`, `.test_it_stops_update_flow_when_backup_request_fails`, `ProductForm`, `AiTranslationService`, `ProductBatchJobsErrorAuditTest`, `ProductUpdateBatch`, `CategoryDescription`, `ProcessProductImportBatchJob.php`, `Filament\Resources\Pages\CreateRecord`, `ProcessProductDeleteBatchJob`, `ProductBackups`, `ProcessProductDeleteBatchJob.php`, `AiTranslationHashCacheServicesTest.php`, `Illuminate\Database\Capsule\Manager`, `ProductUpdateQueueService`, `TotalModelItemsResourceTrait`, `CategoryProduct`, `ProcessProductExportItemJob`, `ProductBackupRestoreService`, `EditProduct.php`, `Manufacturer`, `ProductEditPersistenceService`, `string_value`, `ProcessProductUpdateBatchJob`, `ProductShopBindingServiceAttributeTranslationTest.php`, `ProcessProductExportItemJobFailureTest.php`, `Illuminate\Database\Eloquent\Model`, `Illuminate\Support\Collection`, `ProductTranslationDispatchTest`, `Illuminate\Database\Eloquent\Relations\BelongsToMany`, `ProcessProductImportBatchJobExcelFullCycleDuplicatesTest`, `PHPUnit\Framework\TestCase`, `ProcessProductDeleteItemJobTest`, `Category.php`, `ProcessProductImportBatchSeoUrlsLanguagesTest`, `EditProduct`, `ProductImportBatchesStatusEnum`, `.saveEditedProduct`?**
  _High betweenness centrality (0.104) - this node is a cross-community bridge._
- **What connects `EXCEL_FILE`, `GOOGLE_SHEET`, `ADMIN_PANEL` to the rest of the system?**
  _76 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `ProductShopBindingService.php` be split into smaller, more focused modules?**
  _Cohesion score 0.031089294062646097 - nodes in this community are weakly interconnected._
- **Why does `Shop` connect `Shop` to `ProductShopBindingService.php`, `CatalogEntityShopScopedDuplicationTest.php`, `ProductImportItem`, `ManufacturersTable.php`, `TestCase`, `ProductsTable.php`, `{closure#9}`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `.test_it_stops_update_flow_when_backup_request_fails`, `CategoryForm.php`, `Attribute`, `.test_it_queues_only_products_with_valid_external_backups_and_creates_failed_items_for_others`, `.makeOpenCartExportItem`, `ProcessProductExportItemJobShopScopePayloadTest`, `ProcessProductUpdateItemJob`, `.test_it_exports_single_import_product_to_shop_one_via_real_api`, `ProductImportItemsRelationManager.php`, `ProductImportItemsRelationManager`, `ProductUpdateItem`, `ProductUpdateBatchesStatusEnum`, `ProductDeleteItem`, `Illuminate\Database\Schema\Blueprint`, `ProcessCatalogProductRestoreItemJob`, `Category`, `ProductImportBatch`, `ShopLanguage`, `ProductExportItemsStatusEnum`, `ProductShop`, `Illuminate\Http\Client\Response`, `Illuminate\Support\Arr`, `ProductImportBatchResource`, `InteractsWithShopApi`, `Brand`, `ProductForm`, `ProductUpdateBatch`, `ProcessProductImportBatchJob.php`, `InteractsWithShopApiTest.php`, `Product`, `TotalModelItemsResourceTrait`, `CategoryProduct`, `ProcessProductExportItemJob`, `Manufacturer`, `string_value`, `ProductShopBindingServiceAttributeTranslationTest.php`, `ProcessProductExportItemJobFailureTest.php`, `Illuminate\Database\Eloquent\Model`, `Illuminate\Database\Eloquent\Relations\BelongsToMany`, `ProcessProductDeleteItemJobTest`, `Category.php`, `CommonTextFormTrait`, `ProductImportBatchesStatusEnum`?**
  _High betweenness centrality (0.073) - this node is a cross-community bridge._
- **Should `TestCase` be split into smaller, more focused modules?**
  _Cohesion score 0.038461538461538464 - nodes in this community are weakly interconnected._
- **Why does `Category` connect `Category` to `ProductShopBindingService.php`, `CatalogEntityShopScopedDuplicationTest.php`, `ProductsTable.php`, `ShopLanguage`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `CategoryForm.php`, `AiTranslationService.php`, `ProductDescription`, `ProductImportItemsRelationManager.php`, `CategoryDescriptionAiTranslatorService`, `ProductImportItemsRelationManager`, `ProcessProductImportBatchJobExcelFullCycleDuplicatesTest.php`, `Illuminate\Database\Schema\Blueprint`, `ProductSearchTablesTest.php`, `Filament\Resources\Pages\EditRecord`, `ProcessProductUpdateBatchJob.php`, `CategoryResource`, `ModelReadMethodsTest`, `ProcessProductImportBatchJob`, `CategoryDescription`, `ProcessProductImportBatchJob.php`, `AiTranslationHashCacheServicesTest.php`, `Illuminate\Database\Capsule\Manager`, `ProductShopBindingServiceExternalMappingsTest.php`, `CategoryProduct`, `EditProduct.php`, `Manufacturer`, `ProductResourceOptionsService.php`, `ProductEditPersistenceService`, `string_value`, `ProcessProductUpdateBatchJob`, `ProductShopBindingServiceAttributeTranslationTest.php`, `ModelReadMethodsTest.php`, `Illuminate\Database\Eloquent\Model`, `Illuminate\Database\Eloquent\Relations\BelongsToMany`, `Category.php`, `.parent`, `EditProduct`?**
  _High betweenness centrality (0.059) - this node is a cross-community bridge._
- **Should `ProductImportItem` be split into smaller, more focused modules?**
  _Cohesion score 0.0627177700348432 - nodes in this community are weakly interconnected._