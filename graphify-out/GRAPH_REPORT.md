# Graph Report - file-header-variants  (2026-12-28)

## Corpus Check
- 414 files · ~165,945 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 35 file(s) not represented in the graph (top: (none) 19, .xml 9, .neon 5)

## Summary
- 4681 nodes · 12551 edges · 213 communities (102 shown, 111 thin omitted)
- Extraction: 96% EXTRACTED · 4% INFERRED · 0% AMBIGUOUS · INFERRED: 501 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `0da7fa0b`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- CategoriesTable.php
- Illuminate\Support\Str
- TestCase
- CategoryResource
- Illuminate\Support\Facades\DB
- Illuminate\Database\Eloquent\Builder
- ProductShopBindingService
- CategoryShop
- Filament\Resources\Pages\CreateRecord
- ProductForm.php
- Illuminate\Support\Collection
- ProductBackups
- ProductUpdateDeleteActionsTest
- ProductImportItemsRestoreFromBackupTest.php
- ProductEditStateBuilderService
- AdminPagesRenderTest
- ProductImportItem
- ProductUpdateBatchesStatusEnum
- ProductImportItemsRelationManager
- User
- ProductUpdateItem
- EditProduct.php
- ShopLanguage
- ProductDeleteItem
- .schema
- Illuminate\Database\Schema\Blueprint
- ModelReadMethodsTest
- Category
- ProcessCatalogProductRestoreItemJob
- ProductsTableDeleteQueueTest.php
- Illuminate\Support\Facades\Storage
- ProductImportBatch
- HelpersTest
- CategoryDescription
- ManufacturerResource
- ProductToAttribute
- integer_value
- ProductShop
- ProcessProductDeleteBatchJobDocumentTest
- ProductExportItem
- ProductEditPersistenceService.php
- Brand
- InteractsWithShopApiTest.php
- Closure
- InteractsWithShopApi
- ProcessCatalogProductRestoreItemJobTest
- Product
- ProductExportQueueService
- ProductBatchJobsErrorAuditTest
- ProcessProductImportBatchJob
- ProductImportItemsRelationManager.php
- ProductDeleteQueueService
- ProcessProductImportBatchJob.php
- PHPUnit\Framework\TestCase
- ManufacturersTable.php
- ProductsTable
- ProductDeleteBatchStatusServiceTest
- ProductImportBatchResource
- ProductImportItemProductLinkingTest.php
- OpaChirikPanelProvider.php
- Filament\Tables\Table
- ProductUpdateBatchStatusServiceTest
- SdkClientGuardTest.php
- ProductEditPersistenceService
- ProcessProductUpdateItemJob
- ProcessProductExportItemJob
- ProductUpdateQueueServiceTest.php
- ProcessAttributeNameTranslationJob
- ProcessCatalogProductRestoreBatchJobTest.php
- ProcessProductImportBatchJobAutoBindShopIdTest
- ProcessProductUpdateBatchJob
- ProductResourceOptionsService.php
- StoppedProductImportTest
- ProductImportPayloadTranslationService
- AttributesTable.php
- string_value
- CatalogEntityShopScopedDuplicationTest.php
- ProductUpdateSheet
- ProductUpdateLocalApplier
- Illuminate\Http\Client\Response
- ProductDeleteBatch
- ProcessProductExportItemJobFailureTest.php
- UserResource
- Throwable
- ProductExportRecoveryServiceTest
- ProductUpdateBatch
- ProcessProductShopBindingJob
- BrandsTable.php
- ProcessProductImportBatchJobExcelFullCycleDuplicatesTest
- ProductDeleteResource
- .test_it_builds_export_payload_only_from_target_shop_scoped_categories_and_attributes
- ProductShopBindingQueueService.php
- Shop
- ProductUpdateCatalogEntityResolver
- ProductRestoreBatchStatusServiceTest
- ProcessProductDeleteItemJob
- ShopResource
- Filament\Forms\Components\DateTimePicker
- ApiTelegramMessageService
- Filament\Resources\Pages\ListRecords
- ProductUpdateQueueService
- ProcessProductUpdateBatchJobDocumentTest
- StoppedDocumentPreparationTest
- .test_it_creates_seo_urls_for_all_active_shop_languages_after_import_and_binding
- ProductBatchErrorAuditServiceTest
- AiTranslationHashCacheServicesTest.php
- ProductExportRecoveryService.php
- AiPromptHasherService
- ProductBackupPayloadRestoreService
- UsersTable.php
- ProcessCatalogProductRestoreBatchJob
- CatalogReferenceResourcesTest
- RetryFailedExportsDialog
- Filament\Schemas\Schema
- EditProduct
- CatalogProductActionsTest
- ProductUpdateQueueService.php
- ListProductUpdateBatches
- BatchErrorLogDownloadTest
- BrandResource
- autoload-dev
- SdkClientGuardTest
- ProductForm
- ApiUpdateModeSchema
- helpers.php
- AiDbCachedTranslatorAbstract
- ProductImportActionsTest
- ProductUpdateDocumentReader
- ProductUpdateInstructionsBuilder
- .parent
- ProductDeleteItemsRelationManager
- Illuminate\Database\Eloquent\Collection
- .normalizeHeaderKey
- ProductUpdateProductResolver.php
- SingleProductExportToShopOneLiveTest.php
- ProductDeleteBatchesStatusEnum
- .test_it_stops_update_flow_when_backup_request_fails
- ProductTranslationDispatchTest
- NormalizesSeoSlug
- compilerOptions
- EditProductPageTest
- package.json
- 2026_02_19_190200_create_brands_tables.php
- CatalogUpdateFieldModesTest
- CreateProductImportBatchGoogleSheetsAsyncTest
- Illuminate\Database\Eloquent\Model
- CategoryAttributeDeletionCascadeTest
- ProcessProductRestoreBatchJobTest
- CreateProductImportBatch
- Longman\TelegramBot\Entities\Update
- require
- TelegramChatMessageActionEnum
- composer.json
- NamingConventionSniff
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
1. `Product` - 284 edges
2. `Shop` - 225 edges
3. `ProductUpdateItem` - 174 edges
4. `ProductImportItem` - 166 edges
5. `ProductShop` - 160 edges
6. `ProductImportBatch` - 157 edges
7. `ProductUpdateBatch` - 150 edges
8. `TestCase` - 134 edges
9. `ShopLanguage` - 125 edges
10. `Category` - 117 edges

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

## Communities (213 total, 111 thin omitted)

### Community 0 - "CategoriesTable.php"
Cohesion: 0.08
Nodes (16): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}() (+8 more)

### Community 1 - "Illuminate\Support\Str"
Cohesion: 0.10
Nodes (7): ProductUpdateItemsStatusEnum, FAILED, NEW, NORMALIZED, NOT_QUEUED, PROCESSING, SUCCESSED

### Community 2 - "TestCase"
Cohesion: 0.04
Nodes (27): CategoryFormExternalCategoryIdTest, {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}() (+19 more)

### Community 3 - "CategoryResource"
Cohesion: 0.08
Nodes (5): CategoryResource, {closure#5}(), {closure#6}(), ListCategories, CategoriesTable

### Community 4 - "Illuminate\Support\Facades\DB"
Cohesion: 0.12
Nodes (4): {closure#1}(), ProcessProductRestoreBatchJob, ProcessProductTranslationJob, ProductPayloadBuilderService

### Community 5 - "Illuminate\Database\Eloquent\Builder"
Cohesion: 0.05
Nodes (47): {closure#1}(), {closure#14}(), {closure#15}(), {closure#17}(), {closure#18}(), {closure#20}(), {closure#21}(), {closure#23}() (+39 more)

### Community 6 - "ProductShopBindingService"
Cohesion: 0.08
Nodes (3): {closure#11}(), {closure#4}(), ProductShopBindingService

### Community 7 - "CategoryShop"
Cohesion: 0.09
Nodes (7): AttributeShop, CategoryShop, {closure#1}(), {closure#2}(), {closure#4}(), {closure#5}(), ProductUpdateScopeService

### Community 8 - "Filament\Resources\Pages\CreateRecord"
Cohesion: 0.11
Nodes (4): CreateShopLanguage, EditShopLanguage, ListShopLanguages, CommonTrait

### Community 9 - "ProductForm.php"
Cohesion: 0.04
Nodes (9): {closure#2}(), {closure#2}(), {closure#3}(), {closure#7}(), {closure#2}(), {closure#1}(), {closure#14}(), {closure#15}() (+1 more)

### Community 10 - "Illuminate\Support\Collection"
Cohesion: 0.10
Nodes (21): {closure#20}(), {closure#43}(), {closure#15}(), {closure#16}(), {closure#59}(), {closure#60}(), {closure#62}(), {closure#64}() (+13 more)

### Community 11 - "ProductBackups"
Cohesion: 0.09
Nodes (4): ProductBackups, ProductBackupRestoreService, ProductBackupsRetentionTest, ProductBackupRestoreServiceUnusedSelectionTest

### Community 16 - "ProductImportItem"
Cohesion: 0.06
Nodes (24): {closure#10}(), {closure#11}(), {closure#12}(), {closure#14}(), {closure#21}(), {closure#22}(), {closure#31}(), {closure#33}() (+16 more)

### Community 17 - "ProductUpdateBatchesStatusEnum"
Cohesion: 0.20
Nodes (8): ProductUpdateBatchesStatusEnum, CANCELED, COMPLETED, FAILED, NEW, PARTIAL_FAILED, PROCESSING, ProcessCatalogProductRestoreBatchJobTest

### Community 18 - "ProductImportItemsRelationManager"
Cohesion: 0.06
Nodes (14): {closure#36}(), {closure#40}(), {closure#41}(), {closure#42}(), {closure#43}(), {closure#44}(), {closure#45}(), {closure#47}() (+6 more)

### Community 19 - "User"
Cohesion: 0.03
Nodes (42): ProductImportBatchesSourceTypeEnum, ADMIN_PANEL, CSV_FILE, EXCEL_FILE, GOOGLE_SHEET, ProductImportBatchesStatusEnum, CANCELED, COMPLETED (+34 more)

### Community 20 - "ProductUpdateItem"
Cohesion: 0.06
Nodes (27): {closure#1}(), {closure#10}(), {closure#11}(), {closure#14}(), {closure#16}(), {closure#17}(), {closure#18}(), {closure#19}() (+19 more)

### Community 21 - "EditProduct.php"
Cohesion: 0.09
Nodes (5): EditAttribute, {closure#2}(), EditCategory, EditProductDelete, EditPageTrait

### Community 22 - "ShopLanguage"
Cohesion: 0.08
Nodes (11): ShopLanguage, {closure#19}(), {closure#10}(), {closure#14}(), {closure#19}(), {closure#23}(), {closure#24}(), {closure#25}() (+3 more)

### Community 23 - "ProductDeleteItem"
Cohesion: 0.10
Nodes (16): {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+8 more)

### Community 24 - ".schema"
Cohesion: 0.02
Nodes (129): {closure#1}(), {closure#2}(), {closure#3}(), down(), up(), {closure#1}(), {closure#2}(), down() (+121 more)

### Community 25 - "Illuminate\Database\Schema\Blueprint"
Cohesion: 0.02
Nodes (144): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}(), {closure#10}() (+136 more)

### Community 27 - "Category"
Cohesion: 0.04
Nodes (14): Attribute, {closure#1}(), {closure#2}(), Category, {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}() (+6 more)

### Community 28 - "ProcessCatalogProductRestoreItemJob"
Cohesion: 0.10
Nodes (4): {closure#4}(), {closure#1}(), {closure#3}(), ProcessCatalogProductRestoreItemJob

### Community 29 - "ProductsTableDeleteQueueTest.php"
Cohesion: 0.09
Nodes (3): channel(), ProductsTableDeleteQueueTest, setUser()

### Community 30 - "Illuminate\Support\Facades\Storage"
Cohesion: 0.05
Nodes (30): ProductDeleteBatchesSourceTypeEnum, ADMIN_PANEL, EXCEL_FILE, GOOGLE_SHEET, LOCAL_PRODUCTS, ProductUpdateBatchesSourceTypeEnum, CSV_FILE, EDIT_PRODUCT_API (+22 more)

### Community 31 - "ProductImportBatch"
Cohesion: 0.08
Nodes (18): {closure#2}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}() (+10 more)

### Community 32 - "HelpersTest"
Cohesion: 0.14
Nodes (8): {closure#1}(), {closure#2}(), clear_telephone(), parse_telephone(), string_to_array(), trim_strs_in_arr(), HelpersTest, run()

### Community 33 - "CategoryDescription"
Cohesion: 0.05
Nodes (21): CategoryDescription, SeoUrl, {closure#1}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#17}() (+13 more)

### Community 34 - "ManufacturerResource"
Cohesion: 0.11
Nodes (5): ManufacturerResource, CreateManufacturer, EditManufacturer, ManufacturerForm, ManufacturersTable

### Community 35 - "ProductToAttribute"
Cohesion: 0.07
Nodes (15): AttributeDescription, CategoryProduct, ProductDescription, ProductToAttribute, {closure#1}(), {closure#11}(), {closure#12}(), {closure#15}() (+7 more)

### Community 36 - "integer_value"
Cohesion: 0.10
Nodes (5): {closure#4}(), {closure#1}(), {closure#1}(), integer_value(), {closure#3}()

### Community 37 - "ProductShop"
Cohesion: 0.07
Nodes (10): {closure#65}(), {closure#72}(), {closure#13}(), {closure#20}(), {closure#52}(), ProductShop, ProductTableActionService, channel() (+2 more)

### Community 39 - "ProductExportItem"
Cohesion: 0.07
Nodes (11): {closure#1}(), ProductExportItem, {closure#1}(), {closure#2}(), ProductExportBatchStatusService, {closure#2}(), {closure#3}(), {closure#4}() (+3 more)

### Community 40 - "ProductEditPersistenceService.php"
Cohesion: 0.09
Nodes (11): {closure#1}(), {closure#10}(), {closure#2}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#8}(), {closure#9}() (+3 more)

### Community 41 - "Brand"
Cohesion: 0.05
Nodes (11): Brand, {closure#1}(), {closure#2}(), BrandDescription, {closure#1}(), {closure#2}(), Manufacturer, ManufacturerDescription (+3 more)

### Community 42 - "InteractsWithShopApiTest.php"
Cohesion: 0.16
Nodes (8): {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), dateTime(), InteractsWithShopApiTest, isOpenCart(), send()

### Community 43 - "Closure"
Cohesion: 0.15
Nodes (6): LogFilamentErrors, SetDefaultLocalePrefix, get_allowed_locales(), {closure#1}(), {closure#2}(), {closure#3}()

### Community 44 - "InteractsWithShopApi"
Cohesion: 0.16
Nodes (3): {closure#1}(), InteractsWithShopApi, validate_url()

### Community 46 - "Product"
Cohesion: 0.10
Nodes (15): {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#4}(), {closure#42}(), {closure#44}(), {closure#45}() (+7 more)

### Community 49 - "ProcessProductImportBatchJob"
Cohesion: 0.10
Nodes (5): {closure#1}(), {closure#10}(), {closure#11}(), ProcessProductImportBatchJob, {closure#1}()

### Community 50 - "ProductImportItemsRelationManager.php"
Cohesion: 0.04
Nodes (21): {closure#1}(), {closure#23}(), {closure#24}(), {closure#37}(), {closure#38}(), {closure#61}(), {closure#63}(), {closure#65}() (+13 more)

### Community 51 - "ProductDeleteQueueService"
Cohesion: 0.10
Nodes (12): ProductDeleteBatchStatusService, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), ProductDeleteQueueService, NormalizesProductServiceInput, {closure#10}() (+4 more)

### Community 52 - "ProcessProductImportBatchJob.php"
Cohesion: 0.09
Nodes (3): ProductImportAttributePairsException, {closure#7}(), {closure#9}()

### Community 54 - "PHPUnit\Framework\TestCase"
Cohesion: 0.08
Nodes (4): ProductFormImmutableFieldsTest, ExampleTest, ProductUpdateItemsNoInlineEditTest, ProductSearchTablesTest

### Community 55 - "ManufacturersTable.php"
Cohesion: 0.08
Nodes (17): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+9 more)

### Community 58 - "ProductImportBatchResource"
Cohesion: 0.07
Nodes (8): DownloadBatchErrorLogAction, {closure#41}(), ViewProductDeleteBatch, ViewProductImportBatch, ProductImportBatchResource, ViewProductUpdateBatch, ProductUpdateBatchResource, ProductUpdateBatchesTable

### Community 62 - "Filament\Tables\Table"
Cohesion: 0.08
Nodes (12): AdminNavigationGroupEnum, Catalog, ProductManagement, Shops, Users, AttributeResource, AttributesTable, ProductResource (+4 more)

### Community 64 - "SdkClientGuardTest.php"
Cohesion: 0.19
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 66 - "ProcessProductUpdateItemJob"
Cohesion: 0.08
Nodes (4): {closure#2}(), ProcessProductUpdateItemJob, normalize_array_payload(), ProcessProductUpdateItemJobTest

### Community 67 - "ProcessProductExportItemJob"
Cohesion: 0.09
Nodes (10): ProductExportItemsStatusEnum, EXPORTED, FAILED, NORMALIZED, PARTIAL_FAILED, PROCESSING, QUEUED, {closure#3}() (+2 more)

### Community 68 - "ProductUpdateQueueServiceTest.php"
Cohesion: 0.10
Nodes (16): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#1}(), {closure#10}(), {closure#11}() (+8 more)

### Community 69 - "ProcessAttributeNameTranslationJob"
Cohesion: 0.12
Nodes (5): CreateCategory, CreateProduct, ProcessAttributeNameTranslationJob, ProcessCategoryNameTranslationJob, AiTranslationPromptBuilderService

### Community 70 - "ProcessCatalogProductRestoreBatchJobTest.php"
Cohesion: 0.11
Nodes (11): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#2}() (+3 more)

### Community 72 - "ProcessProductUpdateBatchJob"
Cohesion: 0.19
Nodes (3): CreateProductUpdateBatch, {closure#1}(), ProcessProductUpdateBatchJob

### Community 73 - "ProductResourceOptionsService.php"
Cohesion: 0.05
Nodes (12): {closure#1}(), {closure#11}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#2}(), {closure#3}(), {closure#4}() (+4 more)

### Community 76 - "AttributesTable.php"
Cohesion: 0.13
Nodes (11): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+3 more)

### Community 77 - "string_value"
Cohesion: 0.14
Nodes (8): {closure#1}(), {closure#3}(), {closure#5}(), {closure#7}(), {closure#8}(), {closure#1}(), {closure#5}(), string_value()

### Community 79 - "ProductUpdateSheet"
Cohesion: 0.12
Nodes (3): ProductUpdateProductResolver, ProductUpdateSheet, ProductUpdateInstructionsLogicTest

### Community 83 - "Illuminate\Http\Client\Response"
Cohesion: 0.23
Nodes (7): {closure#4}(), {closure#1}(), {closure#2}(), {closure#2}(), {closure#4}(), {closure#5}(), {closure#6}()

### Community 84 - "ProductDeleteBatch"
Cohesion: 0.11
Nodes (6): {closure#1}(), {closure#2}(), CreateProductDelete, {closure#2}(), ProcessProductDeleteBatchJob, ProductDeleteBatch

### Community 85 - "ProcessProductExportItemJobFailureTest.php"
Cohesion: 0.03
Nodes (67): {closure#1}(), {closure#2}(), {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#2}() (+59 more)

### Community 86 - "UserResource"
Cohesion: 0.15
Nodes (3): CreateUser, EditUser, UserResource

### Community 89 - "ProductUpdateBatch"
Cohesion: 0.08
Nodes (14): {closure#2}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}(), {closure#8}() (+6 more)

### Community 90 - "ProcessProductShopBindingJob"
Cohesion: 0.11
Nodes (5): ProcessProductShopBindingJob, channel(), ProcessProductShopBindingJobLoggingTest, ProcessProductShopBindingUniqueDispatchTest, ProcessProductShopBindingJobTest

### Community 91 - "BrandsTable.php"
Cohesion: 0.13
Nodes (11): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+3 more)

### Community 93 - "ProductDeleteResource"
Cohesion: 0.17
Nodes (4): ProductDeleteResource, {closure#6}(), {closure#7}(), ProductDeletesTable

### Community 96 - "Shop"
Cohesion: 0.06
Nodes (11): {closure#16}(), {closure#47}(), {closure#49}(), {closure#51}(), {closure#53}(), {closure#55}(), {closure#12}(), {closure#24}() (+3 more)

### Community 100 - "ShopResource"
Cohesion: 0.15
Nodes (3): CreateShop, EditShop, ShopResource

### Community 103 - "Filament\Resources\Pages\ListRecords"
Cohesion: 0.07
Nodes (8): ListAttributes, ListBrands, ListManufacturers, ListProducts, ListProductDeletes, ListProductImportBatches, ListShops, ListUsers

### Community 104 - "ProductUpdateQueueService"
Cohesion: 0.11
Nodes (9): ProductUpdateBatchStatusService, ProductUpdateQueueService, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+1 more)

### Community 109 - "AiTranslationHashCacheServicesTest.php"
Cohesion: 0.11
Nodes (3): {closure#1}(), AiTranslationCache, AiTranslationHashCacheServicesTest

### Community 110 - "ProductExportRecoveryService.php"
Cohesion: 0.13
Nodes (5): ProcessQueueOnceCommand, RecoverStaleProductExportsCommand, {closure#1}(), {closure#2}(), ProductExportRecoveryService

### Community 113 - "UsersTable.php"
Cohesion: 0.10
Nodes (8): ShopsTable, BooleanFilterTrait, FieldOptionResolverTrait, BooleanTableTrait, CommonTextTableTrait, DateTableTrait, ImageTableTrait, {closure#2}()

### Community 114 - "ProcessCatalogProductRestoreBatchJob"
Cohesion: 0.08
Nodes (12): ProcessCatalogProductRestoreBatchJob, {closure#2}(), {closure#5}(), ProductRestoreQueueService, {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}() (+4 more)

### Community 116 - "RetryFailedExportsDialog"
Cohesion: 0.22
Nodes (4): RetryFailedExportsDialog, {closure#56}(), {closure#67}(), {closure#23}()

### Community 117 - "Filament\Schemas\Schema"
Cohesion: 0.07
Nodes (12): AttributeForm, CategoryForm, ProductDeleteForm, ProductImportBatchForm, ProductUpdateBatchForm, ShopLanguageForm, ShopLanguagesRelationManager, ShopForm (+4 more)

### Community 118 - "EditProduct"
Cohesion: 0.15
Nodes (4): {closure#3}(), EditProduct, EditProductApiSaveSanitizationTest, EditProductImmutableFieldsTest

### Community 120 - "ProductUpdateQueueService.php"
Cohesion: 0.25
Nodes (5): {closure#2}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}()

### Community 123 - "BrandResource"
Cohesion: 0.10
Nodes (5): BrandResource, CreateBrand, EditBrand, BrandForm, BrandsTable

### Community 124 - "autoload-dev"
Cohesion: 0.67
Nodes (3): autoload-dev, psr-4, Tests\\

### Community 129 - "helpers.php"
Cohesion: 0.08
Nodes (20): {closure#13}(), {closure#14}(), {closure#26}(), decode_html_entities(), escape_special_html(), from_json(), get_now_date(), json_decode_throw() (+12 more)

### Community 130 - "AiDbCachedTranslatorAbstract"
Cohesion: 0.05
Nodes (16): AiDbCachedTranslatorAbstract, OpenAiTranslatorService, AiTranslationService, OpenAiRateLimiterService, AttributeDescriptionAiTranslatorService, AttributeNameAiTranslatorService, BrandDescriptionAiTranslatorService, BrandNameAiTranslatorService (+8 more)

### Community 134 - ".parent"
Cohesion: 0.10
Nodes (5): ProductEditStateBuilderServiceTest, channel(), ProductExportItemBatchableCompatibilityTest, channel(), channel()

### Community 136 - "Illuminate\Database\Eloquent\Collection"
Cohesion: 0.11
Nodes (9): {closure#50}(), {closure#52}(), {closure#54}(), {closure#56}(), {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}() (+1 more)

### Community 137 - ".normalizeHeaderKey"
Cohesion: 0.33
Nodes (3): {closure#23}(), {closure#24}(), {closure#5}()

### Community 140 - "ProductDeleteBatchesStatusEnum"
Cohesion: 0.14
Nodes (13): ProductDeleteBatchesStatusEnum, CANCELED, COMPLETED, FAILED, NEW, PARTIAL_FAILED, PROCESSING, ProductDeleteItemsStatusEnum (+5 more)

### Community 143 - "NormalizesSeoSlug"
Cohesion: 0.11
Nodes (9): HasCyrillicTransliterationMaps, NormalizesSeoSlug, DefaultSeoSlugService, DeSeoSlugService, EnSeoSlugService, ProductSeoKeywordService, RuSeoSlugService, UaSeoSlugService (+1 more)

### Community 146 - "compilerOptions"
Cohesion: 0.07
Nodes (29): compilerOptions, allowImportingTsExtensions, allowJs, allowSyntheticDefaultImports, baseUrl, declaration, downlevelIteration, esModuleInterop (+21 more)

### Community 149 - "package.json"
Cohesion: 0.07
Nodes (27): author, email, name, devDependencies, concurrently, laravel-vite-plugin, tailwindcss, @tailwindcss/vite (+19 more)

### Community 150 - "2026_02_19_190200_create_brands_tables.php"
Cohesion: 0.33
Nodes (5): {closure#1}(), {closure#2}(), {closure#3}(), down(), up()

### Community 155 - "Illuminate\Database\Eloquent\Model"
Cohesion: 0.03
Nodes (13): BrandShop, ManufacturerShop, ProductDiscount, ProductImage, ProductSpecial, UserGroupToShop, {closure#13}(), {closure#17}() (+5 more)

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

### Community 248 - "AppServiceProvider.php"
Cohesion: 0.16
Nodes (4): AppServiceProvider, {closure#1}(), {closure#3}(), AppServiceProviderTest

### Community 249 - "psr-4"
Cohesion: 0.33
Nodes (6): autoload, files, psr-4, App\\, Database\\Factories\\, Database\\Seeders\\

## Knowledge Gaps
- **76 isolated node(s):** `EXCEL_FILE`, `GOOGLE_SHEET`, `ADMIN_PANEL`, `LOCAL_PRODUCTS`, `NEW` (+71 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 1174 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **111 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Product` connect `Product` to `Illuminate\Support\Str`, `TestCase`, `Illuminate\Support\Facades\DB`, `Illuminate\Database\Eloquent\Builder`, `ProductShopBindingService`, `CategoryShop`, `ProductForm.php`, `Illuminate\Support\Collection`, `ProductBackups`, `ProductUpdateDeleteActionsTest`, `ProductImportItemsRestoreFromBackupTest.php`, `ProductEditStateBuilderService`, `ProductImportItem`, `ProductUpdateBatchesStatusEnum`, `ProductImportItemsRelationManager`, `User`, `EditProduct.php`, `ShopLanguage`, `.schema`, `Illuminate\Database\Schema\Blueprint`, `Category`, `ProcessCatalogProductRestoreItemJob`, `ProductsTableDeleteQueueTest.php`, `Illuminate\Support\Facades\Storage`, `CategoryDescription`, `ProductToAttribute`, `ProductShop`, `ProcessProductDeleteBatchJobDocumentTest`, `ProductExportItem`, `ProductEditPersistenceService.php`, `Brand`, `ProcessCatalogProductRestoreItemJobTest`, `ProductBatchJobsErrorAuditTest`, `ProductImportItemsRelationManager.php`, `ProcessProductImportBatchJob.php`, `Illuminate\Database\Capsule\Manager`, `PHPUnit\Framework\TestCase`, `ProductsTable`, `ProductImportBatchResource`, `ProductImportItemProductLinkingTest.php`, `Filament\Tables\Table`, `ProductEditPersistenceService`, `ProcessProductUpdateItemJob`, `ProcessProductExportItemJob`, `ProductUpdateQueueServiceTest.php`, `ProcessAttributeNameTranslationJob`, `ProcessCatalogProductRestoreBatchJobTest.php`, `StoppedProductImportTest`, `ProductUpdateSheet`, `ProductUpdateLocalApplier`, `ProductShopBindingServiceAttributeTranslationTest.php`, `ProcessProductExportItemJobFailureTest.php`, `ProductUpdateBatch`, `ProcessProductShopBindingJob`, `ProcessProductImportBatchJobExcelFullCycleDuplicatesTest`, `.test_it_builds_export_payload_only_from_target_shop_scoped_categories_and_attributes`, `Shop`, `ProductUpdateCatalogEntityResolver`, `ProcessProductDeleteItemJob`, `ProductUpdateQueueService`, `ProcessProductUpdateBatchJobDocumentTest`, `.test_it_creates_seo_urls_for_all_active_shop_languages_after_import_and_binding`, `AiTranslationHashCacheServicesTest.php`, `ProductBackupPayloadRestoreService`, `ProcessCatalogProductRestoreBatchJob`, `EditProduct`, `CatalogProductActionsTest`, `ProductUpdateQueueService.php`, `ProductForm`, `.buildProductsPayloadFromSheetsRowBased`, `AiDbCachedTranslatorAbstract`, `ProductImportActionsTest`, `ProductUpdateInstructionsBuilder`, `ProductUpdateProductResolver.php`, `SingleProductExportToShopOneLiveTest.php`, `.test_it_stops_update_flow_when_backup_request_fails`, `ProductTranslationDispatchTest`, `EditProductPageTest`, `CatalogUpdateFieldModesTest`, `Illuminate\Database\Eloquent\Model`, `ProcessProductRestoreBatchJobTest`?**
  _High betweenness centrality (0.119) - this node is a cross-community bridge._
- **What connects `EXCEL_FILE`, `GOOGLE_SHEET`, `ADMIN_PANEL` to the rest of the system?**
  _76 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `CategoriesTable.php` be split into smaller, more focused modules?**
  _Cohesion score 0.08333333333333333 - nodes in this community are weakly interconnected._
- **Why does `Shop` connect `Shop` to `CategoriesTable.php`, `TestCase`, `ProductImportActionsTest`, `Illuminate\Support\Facades\DB`, `Illuminate\Database\Eloquent\Builder`, `ProductShopBindingService`, `CategoryShop`, `.parent`, `ProductForm.php`, `SingleProductExportToShopOneLiveTest.php`, `ProductUpdateDeleteActionsTest`, `.test_it_stops_update_flow_when_backup_request_fails`, `AdminPagesRenderTest`, `ProductUpdateBatchesStatusEnum`, `ProductImportItemsRelationManager`, `User`, `ProductUpdateItem`, `EditProductPageTest`, `ShopLanguage`, `ProductDeleteItem`, `CatalogUpdateFieldModesTest`, `Illuminate\Database\Schema\Blueprint`, `Category`, `ProcessCatalogProductRestoreItemJob`, `Illuminate\Database\Eloquent\Model`, `Illuminate\Support\Facades\Storage`, `ProductImportBatch`, `ProductToAttribute`, `ProcessProductDeleteBatchJobDocumentTest`, `Brand`, `InteractsWithShopApiTest.php`, `InteractsWithShopApi`, `ProcessCatalogProductRestoreItemJobTest`, `ProcessProductImportBatchJob`, `ProductImportItemsRelationManager.php`, `ProcessProductImportBatchJob.php`, `ManufacturersTable.php`, `Filament\Tables\Table`, `ProcessProductUpdateItemJob`, `ProcessProductExportItemJob`, `ProcessCatalogProductRestoreBatchJobTest.php`, `StoppedProductImportTest`, `AttributesTable.php`, `string_value`, `CatalogEntityShopScopedDuplicationTest.php`, `ProductShopBindingServiceAttributeTranslationTest.php`, `ProcessProductExportItemJobFailureTest.php`, `ProductUpdateBatch`, `BrandsTable.php`, `.test_it_builds_export_payload_only_from_target_shop_scoped_categories_and_attributes`, `ProcessProductDeleteItemJob`, `ProductUpdateQueueService`, `ProcessProductUpdateBatchJobDocumentTest`, `CatalogReferenceResourcesTest`, `Filament\Schemas\Schema`, `CatalogProductActionsTest`, `ProductForm`?**
  _High betweenness centrality (0.085) - this node is a cross-community bridge._
- **Should `Illuminate\Support\Str` be split into smaller, more focused modules?**
  _Cohesion score 0.09686609686609686 - nodes in this community are weakly interconnected._
- **Why does `TestCase` connect `TestCase` to `ProductImportActionsTest`, `.parent`, `SingleProductExportToShopOneLiveTest.php`, `ProductUpdateDeleteActionsTest`, `.test_it_stops_update_flow_when_backup_request_fails`, `ProductTranslationDispatchTest`, `AdminPagesRenderTest`, `ProductDeleteBatchesStatusEnum`, `ProductUpdateBatchesStatusEnum`, `User`, `EditProductPageTest`, `CatalogUpdateFieldModesTest`, `CreateProductImportBatchGoogleSheetsAsyncTest`, `Illuminate\Database\Schema\Blueprint`, `ModelReadMethodsTest`, `Illuminate\Database\Eloquent\Model`, `CategoryAttributeDeletionCascadeTest`, `.schema`, `Illuminate\Support\Facades\Storage`, `ProductImportBatch`, `HelpersTest`, `ProcessProductRestoreBatchJobTest`, `ProductShop`, `ProcessProductDeleteBatchJobDocumentTest`, `InteractsWithShopApiTest.php`, `ProcessCatalogProductRestoreItemJobTest`, `ProductBatchJobsErrorAuditTest`, `ProductDeleteBatchStatusServiceTest`, `ProductUpdateBatchStatusServiceTest`, `SdkClientGuardTest.php`, `ProcessProductUpdateItemJob`, `ProcessProductExportItemJob`, `ProductUpdateQueueServiceTest.php`, `ProcessCatalogProductRestoreBatchJobTest.php`, `StoppedProductImportTest`, `ProcessProductExportItemJobFailureTest.php`, `ProductExportRecoveryServiceTest`, `ProductUpdateBatch`, `ProcessProductShopBindingJob`, `ProcessProductImportBatchJobGoogleSheetsAsyncExportTest`, `ProcessProductImportBatchJobExcelFullCycleDuplicatesTest`, `.test_it_builds_export_payload_only_from_target_shop_scoped_categories_and_attributes`, `Shop`, `ProductUpdateCatalogEntityResolver`, `ProductRestoreBatchStatusServiceTest`, `ProcessProductDeleteItemJob`, `ProductUpdateQueueService`, `ProcessProductUpdateBatchJobDocumentTest`, `StoppedDocumentPreparationTest`, `.test_it_creates_seo_urls_for_all_active_shop_languages_after_import_and_binding`, `ProductBatchErrorAuditServiceTest`, `ProcessCatalogProductRestoreBatchJob`, `CatalogReferenceResourcesTest`, `CatalogProductActionsTest`, `AppServiceProvider.php`, `BatchErrorLogDownloadTest`, `SdkClientGuardTest`?**
  _High betweenness centrality (0.059) - this node is a cross-community bridge._
- **Should `TestCase` be split into smaller, more focused modules?**
  _Cohesion score 0.03508771929824561 - nodes in this community are weakly interconnected._