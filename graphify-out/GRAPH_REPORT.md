# Graph Report - strateg-export-products  (2026-12-25)

## Corpus Check
- 389 files · ~149,140 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 35 file(s) not represented in the graph (top: (none) 19, .xml 9, .neon 5)

## Summary
- 4240 nodes · 10395 edges · 215 communities (98 shown, 117 thin omitted)
- Extraction: 98% EXTRACTED · 2% INFERRED · 0% AMBIGUOUS · INFERRED: 253 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `0821b3b1`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- ProductImportItem
- TestCase
- CategoryShop
- ManufacturersTable.php
- Illuminate\Support\Facades\Log
- ProductsTable.php
- ProductShopBindingService
- Illuminate\Database\Eloquent\Model
- ModelReadMethodsTest
- ProductForm.php
- ProductToAttribute
- ProductBackups
- ProcessCatalogProductRestoreItemJobTest.php
- ProductImportItemsRestoreFromBackupTest.php
- ProcessCatalogProductRestoreBatchJob.php
- BrandsTable.php
- ProductImportItemsRelationManager.php
- ProductImportPayloadTranslationService
- ProductImportItemsRelationManager
- ProductRestoreQueueService.php
- ProductUpdateItem
- BrandResource
- ShopLanguage
- ProductDeleteItem
- Illuminate\Support\Facades\Schema
- Illuminate\Database\Schema\Blueprint
- Filament\Resources\Pages\EditRecord
- ProcessProductRestoreBatchJobTest.php
- ProcessCatalogProductRestoreItemJob
- ProductsTableDeleteQueueTest.php
- ProcessProductDeleteBatchJob.php
- ProductImportBatch
- ProcessProductUpdateBatchJobDocumentTest.php
- AttributeResource
- Illuminate\Database\Eloquent\Collection
- ProductExportItemsStatusEnum
- ProcessProductUpdateBatchJob.php
- ProductShop
- Shop
- ProductExportItem
- ProductEditPersistenceService.php
- CategoriesTable.php
- InteractsWithShopApiTest.php
- CatalogUpdateFieldModesTest.php
- string_value
- Manufacturer
- CreateProductUpdateBatch
- ProcessProductShopBindingJob
- ProductBatchJobsErrorAuditTest
- ProcessProductImportBatchJob
- ProductUpdateBatch
- Illuminate\Http\Client\Response
- ProcessProductImportBatchJob.php
- OpaChirikPanelProvider.php
- Filament\Resources\Pages\CreateRecord
- ProcessProductDeleteBatchJob
- Brand
- ProductDeleteBatchesStatusEnum
- ProductResourceOptionsService
- Illuminate\Database\Capsule\Manager
- ProductUpdateQueueService
- ProductShopBindingServiceExternalMappingsTest.php
- Filament\Tables\Table
- User
- SdkClientGuardTest.php
- ProductEditPersistenceService
- ProcessProductUpdateItemJobTest
- ProcessProductExportItemJob
- Product
- Category
- PHPUnit\Framework\TestCase
- ProductShopBindingQueueService.php
- ProductResourceOptionsService.php
- Throwable
- .normalizeHeaderKey
- UserResource
- .normalizeOrGenerateSeoUrls
- ProcessProductUpdateItemJob
- ProductExportQueueService
- .buildOptionsByIds
- ProcessProductUpdateBatchJob
- CreateProduct.php
- ProductDeleteBatch
- ProcessProductExportItemJobFailureTest.php
- ProductBackupPayloadRestoreService
- Illuminate\Support\Str
- ProductExportRecoveryServiceTest
- Illuminate\Support\Collection
- ProductForm
- ProcessProductImportBatchJobExcelFullCycleDuplicatesTest
- CreateProductDelete
- .parent
- Filament\Forms\Components\DateTimePicker
- AiTranslationPromptBuilderService
- BatchErrorLogDownloadTest
- Attribute
- ProcessProductDeleteItemJobTest
- AiTranslationCache
- EditProductAttributeNullLanguagePersistenceTest.php
- ApiTelegramMessageService
- Filament\Resources\Pages\ListRecords
- ProductBackups.php
- ProcessProductUpdateBatchJobDocumentTest
- CategoryNameAiTranslatorService
- ProcessProductImportBatchSeoUrlsLanguagesTest
- ProductBatchErrorAuditServiceTest.php
- AiTranslationHashCacheServicesTest.php
- ProductExportRecoveryService.php
- AiPromptHasherService
- ProductDeleteResource
- UsersTable.php
- .getShopLanguages
- HelpersTest
- FakeAiTranslationService
- CommonTextFormTrait
- EditProduct
- ProcessProductUpdateBatchJobTouchedRowsTest
- SdkClientGuardTest
- ProductImportBatchesStatusEnum
- .getManufacturerLabelsByIds
- autoload-dev
- ManufacturerDescriptionAiTranslatorService
- ApiUpdateModeSchema
- AiTranslationService.php
- ProductNameAiTranslatorService
- helpers.php
- AiTranslationService
- 0001_01_01_000001_create_cache_table.php
- .test_it_stops_update_flow_when_backup_request_fails
- .getShopLanguageOptions
- .getManufacturerOptionsByScope
- 0001_01_01_000002_create_jobs_table.php
- ProcessProductExportItemJobShopScopePayloadTest
- OpenAiTranslatorService
- {closure#9}
- NormalizesSeoSlug
- 2026_02_23_124552_add_jsonb_indexes_to_product_delete_items_table.php
- compilerOptions
- package.json
- AttributesTable.php
- CreateProductImportBatchGoogleSheetsAsyncTest
- 2026_02_19_160545_add_jsonb_indexes_to_product_export_items_table.php
- 2025_12_04_203439_create_user_group_to_shops_table.php
- .getAttributeOptionsByScope
- .getCategoryOptionsByScope
- CategoryResource
- CreateProductImportBatch
- CategoryDescriptionAiTranslatorService
- .handle
- Longman\TelegramBot\Entities\Update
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
- category-children-browser.blade.php
- category-children-browser-node.blade.php
- vite-env.d.ts
- Controller.php

## God Nodes (most connected - your core abstractions)
1. `Product` - 240 edges
2. `Shop` - 193 edges
3. `ProductShop` - 137 edges
4. `ProductImportItem` - 136 edges
5. `ProductImportBatch` - 128 edges
6. `Category` - 115 edges
7. `ShopLanguage` - 110 edges
8. `TestCase` - 106 edges
9. `ProductUpdateItem` - 105 edges
10. `ProcessProductImportBatchJob` - 101 edges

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

## Communities (215 total, 117 thin omitted)

### Community 0 - "ProductImportItem"
Cohesion: 0.06
Nodes (26): {closure#10}(), {closure#11}(), {closure#12}(), {closure#14}(), {closure#21}(), {closure#22}(), {closure#31}(), {closure#33}() (+18 more)

### Community 1 - "TestCase"
Cohesion: 0.04
Nodes (31): CategoryFormExternalCategoryIdTest, {closure#1}(), {closure#2}(), {closure#3}(), ExampleTest, OpaChirikPanelLoginPageLoadsTest, ProcessProductShopBindingUniqueDispatchTest, {closure#1}() (+23 more)

### Community 2 - "CategoryShop"
Cohesion: 0.08
Nodes (9): AttributeShop, CategoryShop, {closure#1}(), {closure#5}(), {closure#1}(), {closure#2}(), {closure#4}(), {closure#5}() (+1 more)

### Community 3 - "ManufacturersTable.php"
Cohesion: 0.07
Nodes (17): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+9 more)

### Community 4 - "Illuminate\Support\Facades\Log"
Cohesion: 0.14
Nodes (5): ProcessAttributeNameTranslationJob, ProcessCategoryNameTranslationJob, ProcessProductRestoreBatchJob, ProcessProductTranslationJob, ProductPayloadBuilderService

### Community 5 - "ProductsTable.php"
Cohesion: 0.05
Nodes (41): {closure#1}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#17}(), {closure#18}(), {closure#20}(), {closure#21}() (+33 more)

### Community 7 - "Illuminate\Database\Eloquent\Model"
Cohesion: 0.04
Nodes (6): BrandShop, ManufacturerShop, ProductImage, UserGroupToShop, {closure#13}(), {closure#7}()

### Community 9 - "ProductForm.php"
Cohesion: 0.04
Nodes (9): {closure#2}(), {closure#2}(), {closure#3}(), {closure#7}(), {closure#2}(), {closure#1}(), {closure#14}(), {closure#15}() (+1 more)

### Community 10 - "ProductToAttribute"
Cohesion: 0.04
Nodes (28): ProductDiscount, ProductSpecial, ProductToAttribute, {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#17}() (+20 more)

### Community 11 - "ProductBackups"
Cohesion: 0.05
Nodes (8): ProductBackups, ProductBackupRestoreService, ProcessCatalogProductRestoreBatchJobTest, ProcessProductRestoreBatchJobTest, channel(), ProductBackupsRetentionTest, channel(), ProductBackupRestoreServiceUnusedSelectionTest

### Community 12 - "ProcessCatalogProductRestoreItemJobTest.php"
Cohesion: 0.07
Nodes (28): {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#17}() (+20 more)

### Community 14 - "ProcessCatalogProductRestoreBatchJob.php"
Cohesion: 0.13
Nodes (7): ProductUpdateItemsStatusEnum, FAILED, NEW, NORMALIZED, NOT_QUEUED, PROCESSING, SUCCESSED

### Community 15 - "BrandsTable.php"
Cohesion: 0.11
Nodes (11): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+3 more)

### Community 16 - "ProductImportItemsRelationManager.php"
Cohesion: 0.03
Nodes (18): {closure#1}(), {closure#112}(), {closure#24}(), {closure#63}(), {closure#70}(), {closure#74}(), {closure#79}(), {closure#80}() (+10 more)

### Community 18 - "ProductImportItemsRelationManager"
Cohesion: 0.08
Nodes (7): {closure#23}(), {closure#41}(), {closure#44}(), {closure#92}(), ProductImportItemsRelationManager, ProductImportItemsDeleteVisibilityTest, ProductImportItemsEditSanitizationTest

### Community 19 - "ProductRestoreQueueService.php"
Cohesion: 0.10
Nodes (10): ProcessCatalogProductRestoreBatchJob, {closure#2}(), {closure#5}(), ProductRestoreQueueService, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}() (+2 more)

### Community 20 - "ProductUpdateItem"
Cohesion: 0.04
Nodes (36): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#16}(), {closure#17}(), {closure#18}(), {closure#19}() (+28 more)

### Community 21 - "BrandResource"
Cohesion: 0.11
Nodes (5): BrandResource, CreateBrand, EditBrand, BrandForm, BrandsTable

### Community 22 - "ShopLanguage"
Cohesion: 0.05
Nodes (21): {closure#12}(), ProductDescription, SeoUrl, ShopLanguage, {closure#1}(), {closure#1}(), {closure#12}(), {closure#16}() (+13 more)

### Community 23 - "ProductDeleteItem"
Cohesion: 0.12
Nodes (14): {closure#1}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#3}(), {closure#4}(), {closure#5}() (+6 more)

### Community 24 - "Illuminate\Support\Facades\Schema"
Cohesion: 0.02
Nodes (38): {closure#1}(), {closure#2}(), {closure#1}(), {closure#1}(), {closure#1}(), {closure#2}(), {closure#1}(), {closure#1}() (+30 more)

### Community 25 - "Illuminate\Database\Schema\Blueprint"
Cohesion: 0.03
Nodes (109): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}() (+101 more)

### Community 26 - "Filament\Resources\Pages\EditRecord"
Cohesion: 0.09
Nodes (6): EditManufacturer, EditProductDelete, CreateShop, EditShop, ShopResource, ShopsTable

### Community 27 - "ProcessProductRestoreBatchJobTest.php"
Cohesion: 0.11
Nodes (13): channel(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#2}(), {closure#3}(), {closure#4}() (+5 more)

### Community 29 - "ProductsTableDeleteQueueTest.php"
Cohesion: 0.09
Nodes (3): channel(), ProductsTableDeleteQueueTest, setUser()

### Community 31 - "ProductImportBatch"
Cohesion: 0.07
Nodes (18): {closure#2}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}() (+10 more)

### Community 32 - "ProcessProductUpdateBatchJobDocumentTest.php"
Cohesion: 0.08
Nodes (12): ProductDeleteBatchesSourceTypeEnum, ADMIN_PANEL, EXCEL_FILE, GOOGLE_SHEET, LOCAL_PRODUCTS, ProductUpdateBatchesSourceTypeEnum, CSV_FILE, EDIT_PRODUCT_API (+4 more)

### Community 33 - "AttributeResource"
Cohesion: 0.09
Nodes (5): AttributeResource, CreateAttribute, EditAttribute, AttributeForm, AttributesTable

### Community 34 - "Illuminate\Database\Eloquent\Collection"
Cohesion: 0.14
Nodes (5): {closure#20}(), {closure#54}(), {closure#56}(), {closure#58}(), {closure#60}()

### Community 35 - "ProductExportItemsStatusEnum"
Cohesion: 0.09
Nodes (17): ProductExportItemsStatusEnum, EXPORTED, FAILED, NORMALIZED, PARTIAL_FAILED, PROCESSING, QUEUED, {closure#1}() (+9 more)

### Community 36 - "ProcessProductUpdateBatchJob.php"
Cohesion: 0.10
Nodes (5): {closure#15}(), {closure#16}(), {closure#20}(), {closure#3}(), {closure#5}()

### Community 37 - "ProductShop"
Cohesion: 0.08
Nodes (9): {closure#45}(), {closure#69}(), {closure#76}(), {closure#13}(), {closure#20}(), {closure#36}(), {closure#52}(), ProductShop (+1 more)

### Community 38 - "Shop"
Cohesion: 0.11
Nodes (4): {closure#53}(), ProcessProductDeleteItemJob, Shop, ProductShopReadModelTest

### Community 39 - "ProductExportItem"
Cohesion: 0.09
Nodes (6): {closure#1}(), ProductExportItem, {closure#1}(), ProductExportBatchStatusService, SingleProductExportToShopOneLiveTest, ProductExportQueueServiceTest

### Community 40 - "ProductEditPersistenceService.php"
Cohesion: 0.10
Nodes (8): {closure#1}(), {closure#10}(), {closure#2}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#8}(), {closure#9}()

### Community 41 - "CategoriesTable.php"
Cohesion: 0.08
Nodes (16): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}() (+8 more)

### Community 42 - "InteractsWithShopApiTest.php"
Cohesion: 0.16
Nodes (8): {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), dateTime(), InteractsWithShopApiTest, isOpenCart(), send()

### Community 43 - "CatalogUpdateFieldModesTest.php"
Cohesion: 0.16
Nodes (3): RunsApplicationMigrations, CatalogUpdateFieldModesTest, ShopBackupUrlFieldTest

### Community 44 - "string_value"
Cohesion: 0.10
Nodes (9): {closure#1}(), InteractsWithShopApi, {closure#1}(), {closure#3}(), {closure#5}(), {closure#7}(), {closure#8}(), string_value() (+1 more)

### Community 45 - "Manufacturer"
Cohesion: 0.09
Nodes (6): {closure#1}(), {closure#2}(), Manufacturer, ProductToManufacturerBrand, CatalogEntityShopScopedDuplicationTest, ProductShopBindingServiceExternalMappingsTest

### Community 47 - "ProcessProductShopBindingJob"
Cohesion: 0.11
Nodes (5): ProcessProductShopBindingJob, channel(), ProcessProductShopBindingJobLoggingTest, ProcessProductShopBindingJobTest, ProductShopBindingQueueServiceTest

### Community 50 - "ProductUpdateBatch"
Cohesion: 0.06
Nodes (21): ProductUpdateBatchesStatusEnum, CANCELED, COMPLETED, FAILED, NEW, PARTIAL_FAILED, PROCESSING, {closure#2}() (+13 more)

### Community 51 - "Illuminate\Http\Client\Response"
Cohesion: 0.14
Nodes (6): {closure#1}(), {closure#1}(), {closure#2}(), {closure#2}(), {closure#2}(), {closure#3}()

### Community 54 - "Filament\Resources\Pages\CreateRecord"
Cohesion: 0.08
Nodes (8): CreateManufacturer, ManufacturerForm, {closure#1}(), CreateShopLanguage, EditShopLanguage, ListShopLanguages, CommonTrait, ShopLanguageResource

### Community 56 - "Brand"
Cohesion: 0.03
Nodes (12): {closure#1}(), {closure#2}(), Brand, {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}(), {closure#3}() (+4 more)

### Community 57 - "ProductDeleteBatchesStatusEnum"
Cohesion: 0.15
Nodes (8): ProductDeleteBatchesStatusEnum, CANCELED, COMPLETED, FAILED, NEW, PARTIAL_FAILED, PROCESSING, NormalizesProductServiceInput

### Community 58 - "ProductResourceOptionsService"
Cohesion: 0.16
Nodes (3): {closure#2}(), {closure#7}(), ProductResourceOptionsService

### Community 59 - "Illuminate\Database\Capsule\Manager"
Cohesion: 0.05
Nodes (5): ProductFormAttributeTabsFallbackTest, channel(), ProcessProductImportBatchJobAutoBindShopIdTest, {closure#4}(), ProductExportItemBatchableCompatibilityTest

### Community 60 - "ProductUpdateQueueService"
Cohesion: 0.15
Nodes (4): ProductUpdateInstructionsBuilder, ProductUpdateQueueService, normalize_array_payload(), normalize_positive_int_list()

### Community 62 - "Filament\Tables\Table"
Cohesion: 0.07
Nodes (14): AdminNavigationGroupEnum, Catalog, ProductManagement, Shops, Users, ManufacturerResource, ManufacturersTable, ProductResource (+6 more)

### Community 63 - "User"
Cohesion: 0.13
Nodes (3): {closure#1}(), User, DatabaseSeeder

### Community 64 - "SdkClientGuardTest.php"
Cohesion: 0.19
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 68 - "Product"
Cohesion: 0.04
Nodes (18): {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#4}(), {closure#44}(), {closure#48}(), {closure#49}() (+10 more)

### Community 69 - "Category"
Cohesion: 0.07
Nodes (8): CategoriesTable, BrandDescription, Category, CategoryDescription, CategoryProduct, ManufacturerDescription, {closure#8}(), ProductShopBindingServiceAttributeTranslationTest

### Community 70 - "PHPUnit\Framework\TestCase"
Cohesion: 0.08
Nodes (5): ListProductUpdateBatches, ProductFormImmutableFieldsTest, ExampleTest, ProductUpdateItemsNoInlineEditTest, UpdateInstructionsImmutableFieldsTest

### Community 73 - "ProductResourceOptionsService.php"
Cohesion: 0.06
Nodes (4): {closure#13}(), {closure#14}(), {closure#15}(), {closure#19}()

### Community 75 - ".normalizeHeaderKey"
Cohesion: 0.33
Nodes (3): {closure#21}(), {closure#22}(), {closure#4}()

### Community 76 - "UserResource"
Cohesion: 0.12
Nodes (4): CreateUser, EditUser, UsersTable, UserResource

### Community 80 - ".buildOptionsByIds"
Cohesion: 0.23
Nodes (4): {closure#1}(), {closure#11}(), {closure#4}(), {closure#5}()

### Community 81 - "ProcessProductUpdateBatchJob"
Cohesion: 0.06
Nodes (7): {closure#1}(), ProcessProductUpdateBatchJob, {closure#1}(), {closure#1}(), integer_value(), ProcessProductUpdateBatchJobLocalCreateOnMissingTest, ProductUpdateInstructionsLogicTest

### Community 84 - "ProductDeleteBatch"
Cohesion: 0.13
Nodes (5): {closure#1}(), {closure#2}(), {closure#2}(), ProductDeleteBatch, ProductDeleteQueueServiceTest

### Community 85 - "ProcessProductExportItemJobFailureTest.php"
Cohesion: 0.04
Nodes (55): {closure#1}(), {closure#2}(), {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#2}(), {closure#3}() (+47 more)

### Community 87 - "Illuminate\Support\Str"
Cohesion: 0.12
Nodes (5): ProductDeleteItemsStatusEnum, DELETED, FAILED, NEW, PROCESSING

### Community 89 - "Illuminate\Support\Collection"
Cohesion: 0.16
Nodes (9): {closure#15}(), {closure#16}(), {closure#20}(), {closure#24}(), {closure#27}(), {closure#10}(), {closure#13}(), {closure#1}() (+1 more)

### Community 101 - "EditProductAttributeNullLanguagePersistenceTest.php"
Cohesion: 0.25
Nodes (4): {closure#1}(), {closure#2}(), {closure#3}(), EditProductAttributeNullLanguagePersistenceTest

### Community 103 - "Filament\Resources\Pages\ListRecords"
Cohesion: 0.07
Nodes (8): ListAttributes, ListBrands, ListManufacturers, ListProducts, ListProductDeletes, ListProductImportBatches, ListShops, ListUsers

### Community 104 - "ProductBackups.php"
Cohesion: 0.29
Nodes (5): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}()

### Community 108 - "ProductBatchErrorAuditServiceTest.php"
Cohesion: 0.14
Nodes (4): {closure#1}(), {closure#2}(), {closure#3}(), ProductBatchErrorAuditServiceTest

### Community 110 - "ProductExportRecoveryService.php"
Cohesion: 0.13
Nodes (5): ProcessQueueOnceCommand, RecoverStaleProductExportsCommand, {closure#1}(), {closure#2}(), ProductExportRecoveryService

### Community 112 - "ProductDeleteResource"
Cohesion: 0.07
Nodes (11): DownloadBatchErrorLogAction, {closure#41}(), ViewProductDeleteBatch, ProductDeleteResource, ProductDeleteForm, {closure#6}(), {closure#7}(), ProductDeletesTable (+3 more)

### Community 113 - "UsersTable.php"
Cohesion: 0.11
Nodes (7): BooleanFilterTrait, FieldOptionResolverTrait, BooleanTableTrait, CommonTextTableTrait, DateTableTrait, ImageTableTrait, {closure#2}()

### Community 115 - "HelpersTest"
Cohesion: 0.13
Nodes (8): {closure#1}(), {closure#2}(), clear_telephone(), parse_telephone(), string_to_array(), trim_strs_in_arr(), HelpersTest, run()

### Community 117 - "CommonTextFormTrait"
Cohesion: 0.08
Nodes (9): ProductDeleteItemsRelationManager, ShopLanguageForm, ShopLanguagesTable, ShopLanguagesRelationManager, ShopForm, CommonTextFormTrait, ImageFormTrait, ToggleCheckboxFormTrait (+1 more)

### Community 118 - "EditProduct"
Cohesion: 0.08
Nodes (6): {closure#3}(), EditProduct, EditProductApiSaveSanitizationTest, channel(), EditProductExternalProductIdTest, EditProductImmutableFieldsTest

### Community 122 - "ProductImportBatchesStatusEnum"
Cohesion: 0.04
Nodes (40): ProductImportBatchesSourceTypeEnum, ADMIN_PANEL, CSV_FILE, EXCEL_FILE, GOOGLE_SHEET, ProductImportBatchesStatusEnum, CANCELED, COMPLETED (+32 more)

### Community 124 - "autoload-dev"
Cohesion: 0.67
Nodes (3): autoload-dev, psr-4, Tests\\

### Community 127 - "AiTranslationService.php"
Cohesion: 0.14
Nodes (3): AttributeNameAiTranslatorService, BrandDescriptionAiTranslatorService, BrandNameAiTranslatorService

### Community 129 - "helpers.php"
Cohesion: 0.08
Nodes (20): {closure#11}(), {closure#12}(), {closure#24}(), decode_html_entities(), escape_special_html(), from_json(), get_now_date(), json_decode_throw() (+12 more)

### Community 130 - "AiTranslationService"
Cohesion: 0.11
Nodes (3): AiTranslationService, ProductAttributeTextAiTranslatorService, AiTranslationServiceRoutingTest

### Community 135 - "0001_01_01_000002_create_jobs_table.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 140 - "OpenAiTranslatorService"
Cohesion: 0.15
Nodes (4): OpenAiTranslatorService, OpenAiRateLimiterService, AttributeDescriptionAiTranslatorService, ProductDescriptionAiTranslatorService

### Community 143 - "NormalizesSeoSlug"
Cohesion: 0.11
Nodes (9): HasCyrillicTransliterationMaps, NormalizesSeoSlug, DefaultSeoSlugService, DeSeoSlugService, EnSeoSlugService, ProductSeoKeywordService, RuSeoSlugService, UaSeoSlugService (+1 more)

### Community 146 - "compilerOptions"
Cohesion: 0.07
Nodes (29): compilerOptions, allowImportingTsExtensions, allowJs, allowSyntheticDefaultImports, baseUrl, declaration, downlevelIteration, esModuleInterop (+21 more)

### Community 149 - "package.json"
Cohesion: 0.07
Nodes (27): author, email, name, devDependencies, concurrently, laravel-vite-plugin, tailwindcss, @tailwindcss/vite (+19 more)

### Community 150 - "AttributesTable.php"
Cohesion: 0.12
Nodes (11): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+3 more)

### Community 159 - "2025_12_04_203439_create_user_group_to_shops_table.php"
Cohesion: 0.14
Nodes (3): {closure#1}(), {closure#1}(), {closure#1}()

### Community 168 - "CategoryResource"
Cohesion: 0.06
Nodes (9): CategoryResource, CreateCategory, {closure#2}(), EditCategory, {closure#5}(), {closure#6}(), ListCategories, CategoryForm (+1 more)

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

### Community 248 - "RuntimeException"
Cohesion: 0.10
Nodes (6): ProductImportAttributePairsException, AppServiceProvider, {closure#1}(), {closure#2}(), {closure#3}(), AppServiceProviderTest

### Community 249 - "psr-4"
Cohesion: 0.33
Nodes (6): autoload, files, psr-4, App\\, Database\\Factories\\, Database\\Seeders\\

## Knowledge Gaps
- **76 isolated node(s):** `EXCEL_FILE`, `GOOGLE_SHEET`, `ADMIN_PANEL`, `LOCAL_PRODUCTS`, `NEW` (+71 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 1295 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **117 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Product` connect `Product` to `ProductImportItem`, `ProductNameAiTranslatorService`, `CategoryShop`, `AiTranslationService`, `Illuminate\Support\Facades\Log`, `ProductsTable.php`, `ProductShopBindingService`, `Illuminate\Database\Eloquent\Model`, `.test_it_stops_update_flow_when_backup_request_fails`, `ProductForm.php`, `ProductToAttribute`, `ProductBackups`, `OpenAiTranslatorService`, `ProcessCatalogProductRestoreItemJobTest.php`, `ProcessCatalogProductRestoreBatchJob.php`, `{closure#9}`, `ProductImportItemsRelationManager.php`, `ProcessProductExportItemJobShopScopePayloadTest`, `ProductImportItemsRelationManager`, `ProductRestoreQueueService.php`, `ProductImportItemsRestoreFromBackupTest.php`, `ShopLanguage`, `Illuminate\Database\Schema\Blueprint`, `ProcessProductRestoreBatchJobTest.php`, `ProcessCatalogProductRestoreItemJob`, `ProductsTableDeleteQueueTest.php`, `ProcessProductDeleteBatchJob.php`, `TestCase`, `ProcessProductUpdateBatchJobDocumentTest.php`, `ProductExportItemsStatusEnum`, `ProcessProductUpdateBatchJob.php`, `ProductShop`, `Shop`, `ProductExportItem`, `ProductEditPersistenceService.php`, `CatalogUpdateFieldModesTest.php`, `Manufacturer`, `ProductBatchJobsErrorAuditTest`, `ProductUpdateBatch`, `ProcessProductImportBatchJob.php`, `ProcessProductDeleteBatchJob`, `Brand`, `Illuminate\Database\Capsule\Manager`, `ProductUpdateQueueService`, `Filament\Tables\Table`, `ProductEditPersistenceService`, `ProcessProductUpdateItemJobTest`, `ProcessProductExportItemJob`, `Category`, `EditProduct.php`, `ProcessProductUpdateItemJob`, `ProcessProductUpdateBatchJob`, `ProductShopBindingServiceAttributeTranslationTest.php`, `CreateProduct.php`, `ProcessProductExportItemJobFailureTest.php`, `ProductBackupPayloadRestoreService`, `Illuminate\Support\Str`, `ProductForm`, `ProductTranslationDispatchTest`, `ProcessProductImportBatchJobExcelFullCycleDuplicatesTest`, `ProcessProductUpdateBatchJobTouchedRowsTest`, `ProductSearchTablesTest.php`, `Attribute`, `ProcessProductDeleteItemJobTest`, `ProcessProductUpdateBatchJobDocumentTest`, `ProcessProductImportBatchSeoUrlsLanguagesTest`, `AiTranslationHashCacheServicesTest.php`, `ProductDeleteResource`, `EditProduct`, `RuntimeException`, `ProductImportBatchesStatusEnum`?**
  _High betweenness centrality (0.138) - this node is a cross-community bridge._
- **What connects `EXCEL_FILE`, `GOOGLE_SHEET`, `ADMIN_PANEL` to the rest of the system?**
  _76 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `ProductImportItem` be split into smaller, more focused modules?**
  _Cohesion score 0.0595959595959596 - nodes in this community are weakly interconnected._
- **Why does `Shop` connect `Shop` to `ProductImportItem`, `TestCase`, `CategoryShop`, `ManufacturersTable.php`, `Illuminate\Support\Facades\Log`, `ProductsTable.php`, `ProductShopBindingService`, `Illuminate\Database\Eloquent\Model`, `.test_it_stops_update_flow_when_backup_request_fails`, `ProductForm.php`, `ProcessProductExportItemJobShopScopePayloadTest`, `ProductBackups`, `ProcessCatalogProductRestoreItemJobTest.php`, `{closure#9}`, `BrandsTable.php`, `ProductImportItemsRelationManager.php`, `ProductImportItemsRelationManager`, `ProductUpdateItem`, `AttributesTable.php`, `ProductDeleteItem`, `ShopLanguage`, `Illuminate\Database\Schema\Blueprint`, `ProcessCatalogProductRestoreItemJob`, `ProductImportBatch`, `ProcessProductUpdateBatchJobDocumentTest.php`, `ProductExportItemsStatusEnum`, `ProductShop`, `ProductExportItem`, `CategoriesTable.php`, `InteractsWithShopApiTest.php`, `CatalogUpdateFieldModesTest.php`, `string_value`, `Manufacturer`, `ProductUpdateBatch`, `Illuminate\Http\Client\Response`, `ProcessProductImportBatchJob.php`, `Brand`, `Filament\Tables\Table`, `ProcessProductUpdateItemJobTest`, `ProcessProductExportItemJob`, `Category`, `PHPUnit\Framework\TestCase`, `ProcessProductUpdateItemJob`, `ProductShopBindingServiceAttributeTranslationTest.php`, `ProcessProductExportItemJobFailureTest.php`, `Illuminate\Support\Str`, `ProductForm`, `ProcessProductDeleteItemJobTest`, `ProcessProductUpdateBatchJobDocumentTest`, `CommonTextFormTrait`, `ProcessProductUpdateBatchJobTouchedRowsTest`, `ProductImportBatchesStatusEnum`?**
  _High betweenness centrality (0.073) - this node is a cross-community bridge._
- **Should `TestCase` be split into smaller, more focused modules?**
  _Cohesion score 0.03701923076923077 - nodes in this community are weakly interconnected._
- **Why does `TestCase` connect `TestCase` to `.test_it_stops_update_flow_when_backup_request_fails`, `ModelReadMethodsTest`, `ProcessProductExportItemJobShopScopePayloadTest`, `ProductBackups`, `ProcessCatalogProductRestoreItemJobTest.php`, `ProductRestoreQueueService.php`, `CreateProductImportBatchGoogleSheetsAsyncTest`, `Illuminate\Database\Schema\Blueprint`, `ProcessProductRestoreBatchJobTest.php`, `ProcessCatalogProductRestoreItemJob`, `ProcessProductDeleteBatchJob.php`, `ProductImportBatch`, `ProcessProductUpdateBatchJobDocumentTest.php`, `ProductExportItemsStatusEnum`, `Shop`, `ProductExportItem`, `InteractsWithShopApiTest.php`, `CatalogUpdateFieldModesTest.php`, `ProcessProductShopBindingJob`, `ProductBatchJobsErrorAuditTest`, `ProductUpdateBatch`, `Illuminate\Database\Capsule\Manager`, `SdkClientGuardTest.php`, `ProcessProductUpdateItemJobTest`, `ProcessProductExportItemJob`, `Category`, `ProcessProductUpdateBatchJob`, `ProductDeleteBatch`, `ProcessProductExportItemJobFailureTest.php`, `ProductExportRecoveryServiceTest`, `ProductTranslationDispatchTest`, `ProcessProductImportBatchJobExcelFullCycleDuplicatesTest`, `.parent`, `RuntimeException`, `BatchErrorLogDownloadTest`, `ProcessProductDeleteItemJobTest`, `EditProductAttributeNullLanguagePersistenceTest.php`, `ProcessProductUpdateBatchJobDocumentTest`, `ProcessProductImportBatchSeoUrlsLanguagesTest`, `ProductBatchErrorAuditServiceTest.php`, `HelpersTest`, `ProcessProductImportBatchJobGoogleSheetsAsyncExportTest`, `ProcessProductUpdateBatchJobTouchedRowsTest`, `SdkClientGuardTest`, `ProductImportBatchesStatusEnum`?**
  _High betweenness centrality (0.057) - this node is a cross-community bridge._
- **Should `CategoryShop` be split into smaller, more focused modules?**
  _Cohesion score 0.08172043010752689 - nodes in this community are weakly interconnected._