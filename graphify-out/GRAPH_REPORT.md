# Graph Report - user-factory  (2026-12-29)

## Corpus Check
- 418 files · ~166,950 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 35 file(s) not represented in the graph (top: (none) 19, .xml 9, .neon 5)

## Summary
- 4717 nodes · 12677 edges · 210 communities (104 shown, 106 thin omitted)
- Extraction: 96% EXTRACTED · 4% INFERRED · 0% AMBIGUOUS · INFERRED: 514 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `f48c9e9b`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- CategoriesTable.php
- ProductImportActionsTest.php
- ModelReadMethodsTest.php
- UserResource.php
- Illuminate\Support\Facades\DB
- Illuminate\Database\Eloquent\Builder
- ProductShopBindingService
- Illuminate\Database\Eloquent\Relations\BelongsTo
- ProcessProductUpdateBatchJobDocumentTest
- ProductForm.php
- Illuminate\Database\Eloquent\Collection
- User
- ProductImportBatchesStatusEnum
- PHPUnit\Framework\TestCase
- ProductEditStateBuilderService
- AdminPagesRenderTest
- ProductImportItem
- ProductUpdateBatchesStatusEnum
- ProductImportItemsRelationManager
- ProductUpdateItemsRelationManager.php
- ProductUpdateItem
- EditProduct.php
- UserFactory
- ProductDeleteItem
- .schema
- Illuminate\Database\Schema\Blueprint
- CatalogReferenceResourcesTest
- Attribute
- Shop
- ProductsTableDeleteQueueTest.php
- StoppedProductImportTest.php
- ProductImportBatch
- HelpersTest
- CategoryDescription
- ManufacturerResource.php
- ShopLanguage
- integer_value
- ProductShop
- ProcessProductDeleteBatchJobDocumentTest
- ProductExportItem
- ShopLanguage.php
- InteractsWithShopApiTest.php
- .handle
- InteractsWithShopApi
- ProcessCatalogProductRestoreItemJobTest
- Product
- ProductExportQueueService.php
- ProductBatchJobsErrorAuditTest
- ProcessProductImportBatchJob
- ProcessCatalogProductRestoreBatchJob
- Illuminate\Support\Collection
- ProcessProductImportBatchJob.php
- Illuminate\Database\Capsule\Manager
- Manufacturer
- Category.php
- ProductDeleteBatchStatusServiceTest
- Filament\Actions\Action
- ProductRestoreQueueService.php
- OpaChirikPanelProvider.php
- ProductUpdateItemsRelationManager
- TotalModelItemsResourceTrait
- ProductUpdateBatchStatusServiceTest
- SdkClientGuardTest.php
- ProductEditPersistenceService
- ProcessProductUpdateItemJob
- ProcessProductExportItemJob
- ProductUpdateQueueServiceTest.php
- AdminNavigationGroupEnum
- ProcessCatalogProductRestoreBatchJobTest.php
- ProcessProductImportBatchJobAutoBindShopIdTest
- ProcessProductUpdateBatchJob
- ProductResourceOptionsService.php
- StoppedProductImportTest
- FakeAiTranslationService
- .parent
- ProductUpdateDeleteActionsTest
- ProductsTableLocalUpdateQueueTest.php
- ProductUpdateSheet
- ProductImportSheet
- ProductUpdateCatalogEntityResolver
- 2026_02_19_190200_create_brands_tables.php
- OpenAiRateLimiterService
- ProcessProductExportItemJobFailureTest.php
- ProductUpdateQueueServiceTest
- Throwable
- ProductExportRecoveryServiceTest
- ProductUpdateBatch
- ProcessProductShopBindingJob
- Brand
- ProcessProductImportBatchJobExcelFullCycleDuplicatesTest
- Filament\Schemas\Schema
- .test_it_builds_export_payload_only_from_target_shop_scoped_categories_and_attributes
- ProductShopBindingQueueService.php
- Illuminate\Http\Client\Response
- ProductRestoreBatchStatusServiceTest
- ProcessProductDeleteItemJob
- ProductImportBatchResource
- Illuminate\Database\Eloquent\Model
- ApiTelegramMessageService
- Filament\Resources\Pages\ListRecords
- ProductUpdateQueueService
- ProductBackups
- StoppedDocumentPreparationTest
- .test_it_creates_seo_urls_for_all_active_shop_languages_after_import_and_binding
- ProductBatchErrorAuditServiceTest.php
- AiTranslationHashCacheServicesTest.php
- RecoverStaleProductExportsCommand.php
- UsersTable.php
- TestCase
- Category
- CommonTextFormTrait
- EditProduct
- CatalogProductActionsTest
- ProductDeleteBatch
- BatchErrorLogDownloadTest
- autoload-dev
- AttributesTable.php
- ProductForm
- Filament\Tables\Table
- helpers.php
- AiDbCachedTranslatorAbstract
- ProductImportActionsTest
- ProductUpdateDocumentReader
- ProductEditStateBuilderServiceTest
- Illuminate\Support\Str
- ProductUpdateProductResolver.php
- CatalogReferenceResourcesTest.php
- ProductDeleteBatchesStatusEnum
- ProductTranslationDispatchTest
- NormalizesSeoSlug
- ProductUpdateBatchResource
- compilerOptions
- SeoUrl
- package.json
- CatalogUpdateFieldModesTest
- CreateProductImportBatchGoogleSheetsAsyncTest
- 0001_01_01_000000_create_users_table.php
- ProductImportPayloadTranslationService
- ProductToAttribute
- CategoryAttributeDeletionCascadeTest.php
- ProductExportRecoveryService.php
- RetryFailedExportsDialog
- Filament\Forms\Components\DateTimePicker
- SdkClientGuardTest
- CreateProductImportBatch
- .getShopLanguageOptions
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
- .sheets
- string_value
- psr-4
- category-children-browser.blade.php
- category-children-browser-node.blade.php
- vite-env.d.ts
- Controller.php

## God Nodes (most connected - your core abstractions)
1. `Product` - 287 edges
2. `Shop` - 228 edges
3. `ProductUpdateItem` - 174 edges
4. `ProductImportItem` - 166 edges
5. `ProductImportBatch` - 160 edges
6. `ProductShop` - 160 edges
7. `ProductUpdateBatch` - 150 edges
8. `TestCase` - 140 edges
9. `ShopLanguage` - 127 edges
10. `Category` - 117 edges

## Surprising Connections (you probably didn't know these)
- `{closure#1}()` --calls--> `integer_value()`  [INFERRED]
  app-code/app/app/Models/Categories/CategoryProduct.php → app-code/app/app/Supports/helpers.php
- `{closure#5}()` --calls--> `integer_value()`  [INFERRED]
  app-code/app/app/Models/Products/ProductBackups.php → app-code/app/app/Supports/helpers.php
- `{closure#1}()` --calls--> `integer_value()`  [INFERRED]
  app-code/app/app/Models/Products/ProductShop.php → app-code/app/app/Supports/helpers.php
- `{closure#1}()` --calls--> `integer_value()`  [INFERRED]
  app-code/app/app/Models/Products/ProductToAttribute.php → app-code/app/app/Supports/helpers.php
- `{closure#1}()` --calls--> `string_value()`  [INFERRED]
  app-code/app/app/Models/Shops/Shop.php → app-code/app/app/Supports/helpers.php

## Import Cycles
- None detected.

## Communities (210 total, 106 thin omitted)

### Community 0 - "CategoriesTable.php"
Cohesion: 0.09
Nodes (15): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}() (+7 more)

### Community 1 - "ProductImportActionsTest.php"
Cohesion: 0.08
Nodes (21): ProductImportBatchesSourceTypeEnum, ADMIN_PANEL, CSV_FILE, EXCEL_FILE, GOOGLE_SHEET, ProductImportItemsStatusEnum, FAILED, NEW (+13 more)

### Community 2 - "ModelReadMethodsTest.php"
Cohesion: 0.07
Nodes (14): {closure#1}(), {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}() (+6 more)

### Community 3 - "UserResource.php"
Cohesion: 0.14
Nodes (4): CreateUser, ListUsers, UsersTable, UserResource

### Community 4 - "Illuminate\Support\Facades\DB"
Cohesion: 0.14
Nodes (4): {closure#1}(), ProcessProductRestoreBatchJob, ProcessProductTranslationJob, ProductPayloadBuilderService

### Community 5 - "Illuminate\Database\Eloquent\Builder"
Cohesion: 0.05
Nodes (50): {closure#1}(), {closure#14}(), {closure#15}(), {closure#17}(), {closure#18}(), {closure#20}(), {closure#21}(), {closure#23}() (+42 more)

### Community 6 - "ProductShopBindingService"
Cohesion: 0.06
Nodes (6): CategoryProduct, ProductToManufacturerBrand, {closure#4}(), {closure#8}(), ProductShopBindingService, ProductShopBindingServiceExternalMappingsTest

### Community 7 - "Illuminate\Database\Eloquent\Relations\BelongsTo"
Cohesion: 0.03
Nodes (16): {closure#2}(), AttributeShop, BrandDescription, BrandShop, {closure#1}(), CategoryShop, ManufacturerDescription, ManufacturerShop (+8 more)

### Community 9 - "ProductForm.php"
Cohesion: 0.04
Nodes (9): {closure#2}(), {closure#2}(), {closure#3}(), {closure#7}(), {closure#2}(), {closure#1}(), {closure#14}(), {closure#15}() (+1 more)

### Community 10 - "Illuminate\Database\Eloquent\Collection"
Cohesion: 0.08
Nodes (18): {closure#12}(), CategoryForm, {closure#20}(), {closure#41}(), {closure#43}(), {closure#50}(), {closure#52}(), {closure#54}() (+10 more)

### Community 11 - "User"
Cohesion: 0.12
Nodes (3): {closure#1}(), User, ShopBackupUrlFieldTest

### Community 12 - "ProductImportBatchesStatusEnum"
Cohesion: 0.08
Nodes (17): ProductImportBatchesStatusEnum, CANCELED, COMPLETED, FAILED, NEW, PARTIAL_FAILED, PROCESSING, {closure#1}() (+9 more)

### Community 13 - "PHPUnit\Framework\TestCase"
Cohesion: 0.09
Nodes (3): ProductFormImmutableFieldsTest, ExampleTest, ProductUpdateItemsNoInlineEditTest

### Community 16 - "ProductImportItem"
Cohesion: 0.04
Nodes (28): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#20}(), {closure#21}() (+20 more)

### Community 17 - "ProductUpdateBatchesStatusEnum"
Cohesion: 0.18
Nodes (8): ProductUpdateBatchesStatusEnum, CANCELED, COMPLETED, FAILED, NEW, PARTIAL_FAILED, PROCESSING, ProcessCatalogProductRestoreBatchJobTest

### Community 18 - "ProductImportItemsRelationManager"
Cohesion: 0.06
Nodes (13): {closure#40}(), {closure#41}(), {closure#42}(), {closure#43}(), {closure#44}(), {closure#45}(), {closure#49}(), {closure#81}() (+5 more)

### Community 19 - "ProductUpdateItemsRelationManager.php"
Cohesion: 0.06
Nodes (27): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#17}(), {closure#19}(), {closure#20}(), {closure#26}() (+19 more)

### Community 20 - "ProductUpdateItem"
Cohesion: 0.10
Nodes (11): {closure#16}(), {closure#18}(), {closure#21}(), {closure#22}(), {closure#2}(), {closure#2}(), {closure#1}(), ProductUpdateItem (+3 more)

### Community 21 - "EditProduct.php"
Cohesion: 0.07
Nodes (8): EditAttribute, EditBrand, EditCategory, EditManufacturer, EditProductDelete, EditShop, EditPageTrait, EditUser

### Community 22 - "UserFactory"
Cohesion: 0.12
Nodes (3): UserFactory, DatabaseSeeder, UserFactoryTest

### Community 23 - "ProductDeleteItem"
Cohesion: 0.08
Nodes (19): {closure#1}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#3}(), {closure#4}(), {closure#5}() (+11 more)

### Community 24 - ".schema"
Cohesion: 0.02
Nodes (121): {closure#1}(), {closure#2}(), down(), up(), {closure#1}(), {closure#2}(), {closure#3}(), down() (+113 more)

### Community 25 - "Illuminate\Database\Schema\Blueprint"
Cohesion: 0.02
Nodes (136): {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#17}() (+128 more)

### Community 27 - "Attribute"
Cohesion: 0.03
Nodes (7): AttributesTable, Attribute, {closure#1}(), {closure#2}(), {closure#1}(), {closure#7}(), ProductSearchTablesTest

### Community 28 - "Shop"
Cohesion: 0.07
Nodes (17): {closure#16}(), {closure#47}(), {closure#49}(), {closure#51}(), {closure#53}(), {closure#55}(), {closure#24}(), {closure#61}() (+9 more)

### Community 29 - "ProductsTableDeleteQueueTest.php"
Cohesion: 0.09
Nodes (3): channel(), ProductsTableDeleteQueueTest, setUser()

### Community 30 - "StoppedProductImportTest.php"
Cohesion: 0.06
Nodes (20): ProductDeleteBatchesSourceTypeEnum, ADMIN_PANEL, EXCEL_FILE, GOOGLE_SHEET, LOCAL_PRODUCTS, ProductUpdateBatchesSourceTypeEnum, CSV_FILE, EDIT_PRODUCT_API (+12 more)

### Community 31 - "ProductImportBatch"
Cohesion: 0.07
Nodes (20): {closure#1}(), {closure#2}(), {closure#2}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}() (+12 more)

### Community 32 - "HelpersTest"
Cohesion: 0.13
Nodes (8): {closure#1}(), {closure#2}(), clear_telephone(), parse_telephone(), string_to_array(), trim_strs_in_arr(), HelpersTest, run()

### Community 33 - "CategoryDescription"
Cohesion: 0.06
Nodes (13): {closure#7}(), CategoryDescription, {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#17}(), {closure#18}() (+5 more)

### Community 34 - "ManufacturerResource.php"
Cohesion: 0.15
Nodes (3): ManufacturerResource, ListManufacturers, ManufacturerForm

### Community 35 - "ShopLanguage"
Cohesion: 0.05
Nodes (16): {closure#91}(), AttributeDescription, ProductDescription, ShopLanguage, {closure#1}(), {closure#12}(), {closure#11}(), {closure#14}() (+8 more)

### Community 36 - "integer_value"
Cohesion: 0.12
Nodes (3): {closure#1}(), ProductUpdateProductResolver, integer_value()

### Community 37 - "ProductShop"
Cohesion: 0.07
Nodes (7): {closure#65}(), {closure#72}(), ProductShop, ProductTableActionService, channel(), EditProductExternalProductIdTest, ProductExportQueueServiceTest

### Community 39 - "ProductExportItem"
Cohesion: 0.07
Nodes (8): {closure#1}(), ProductExportItem, {closure#1}(), {closure#2}(), ProductExportBatchStatusService, {closure#3}(), {closure#11}(), SingleProductExportToShopOneLiveTest

### Community 40 - "ShopLanguage.php"
Cohesion: 0.15
Nodes (8): {closure#1}(), {closure#10}(), {closure#2}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#8}(), {closure#9}()

### Community 42 - "InteractsWithShopApiTest.php"
Cohesion: 0.16
Nodes (8): {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), dateTime(), InteractsWithShopApiTest, isOpenCart(), send()

### Community 43 - ".handle"
Cohesion: 0.15
Nodes (6): LogFilamentErrors, SetDefaultLocalePrefix, get_allowed_locales(), {closure#1}(), {closure#2}(), {closure#3}()

### Community 44 - "InteractsWithShopApi"
Cohesion: 0.18
Nodes (3): {closure#1}(), InteractsWithShopApi, validate_url()

### Community 46 - "Product"
Cohesion: 0.06
Nodes (18): {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#4}(), {closure#42}(), {closure#44}(), {closure#45}() (+10 more)

### Community 47 - "ProductExportQueueService.php"
Cohesion: 0.17
Nodes (6): {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), ProductExportQueueService

### Community 49 - "ProcessProductImportBatchJob"
Cohesion: 0.06
Nodes (5): {closure#1}(), {closure#10}(), {closure#11}(), ProcessProductImportBatchJob, {closure#1}()

### Community 51 - "Illuminate\Support\Collection"
Cohesion: 0.11
Nodes (13): {closure#15}(), {closure#16}(), {closure#60}(), ProductDeleteBatchStatusService, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}() (+5 more)

### Community 55 - "Manufacturer"
Cohesion: 0.07
Nodes (16): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+8 more)

### Community 56 - "Category.php"
Cohesion: 0.24
Nodes (6): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}()

### Community 58 - "Filament\Actions\Action"
Cohesion: 0.15
Nodes (4): DownloadBatchErrorLogAction, ViewProductDeleteBatch, ViewProductImportBatch, ViewProductUpdateBatch

### Community 62 - "TotalModelItemsResourceTrait"
Cohesion: 0.07
Nodes (9): AttributeResource, ListAttributes, BrandResource, ListBrands, ListProducts, ProductResource, CreateShop, ShopResource (+1 more)

### Community 64 - "SdkClientGuardTest.php"
Cohesion: 0.19
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 66 - "ProcessProductUpdateItemJob"
Cohesion: 0.08
Nodes (5): {closure#2}(), {closure#4}(), ProcessProductUpdateItemJob, normalize_array_payload(), ProcessProductUpdateItemJobTest

### Community 67 - "ProcessProductExportItemJob"
Cohesion: 0.09
Nodes (9): ProductExportItemsStatusEnum, EXPORTED, FAILED, NORMALIZED, PARTIAL_FAILED, PROCESSING, QUEUED, ProcessProductExportItemJob (+1 more)

### Community 68 - "ProductUpdateQueueServiceTest.php"
Cohesion: 0.06
Nodes (29): ProductUpdateItemsStatusEnum, FAILED, NEW, NORMALIZED, NOT_QUEUED, PROCESSING, SUCCESSED, {closure#1}() (+21 more)

### Community 69 - "AdminNavigationGroupEnum"
Cohesion: 0.29
Nodes (5): AdminNavigationGroupEnum, Catalog, ProductManagement, Shops, Users

### Community 70 - "ProcessCatalogProductRestoreBatchJobTest.php"
Cohesion: 0.07
Nodes (16): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#2}() (+8 more)

### Community 73 - "ProductResourceOptionsService.php"
Cohesion: 0.05
Nodes (9): {closure#1}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#19}(), {closure#2}(), {closure#3}(), {closure#4}() (+1 more)

### Community 78 - "ProductsTableLocalUpdateQueueTest.php"
Cohesion: 0.12
Nodes (3): ProductUpdateBatchStatusService, channel(), ProductsTableLocalUpdateQueueTest

### Community 79 - "ProductUpdateSheet"
Cohesion: 0.09
Nodes (6): {closure#23}(), {closure#5}(), {closure#1}(), ProductUpdateLocalApplier, ProductUpdateSheet, ProductUpdateInstructionsLogicTest

### Community 83 - "2026_02_19_190200_create_brands_tables.php"
Cohesion: 0.33
Nodes (5): {closure#1}(), {closure#2}(), {closure#3}(), down(), up()

### Community 85 - "ProcessProductExportItemJobFailureTest.php"
Cohesion: 0.04
Nodes (58): {closure#1}(), {closure#2}(), {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#2}() (+50 more)

### Community 89 - "ProductUpdateBatch"
Cohesion: 0.08
Nodes (16): {closure#10}(), {closure#11}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#9}() (+8 more)

### Community 90 - "ProcessProductShopBindingJob"
Cohesion: 0.12
Nodes (4): ProcessProductShopBindingJob, channel(), ProcessProductShopBindingJobLoggingTest, ProcessProductShopBindingJobTest

### Community 91 - "Brand"
Cohesion: 0.07
Nodes (17): BrandsTable, {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#3}(), {closure#4}(), {closure#5}() (+9 more)

### Community 93 - "Filament\Schemas\Schema"
Cohesion: 0.13
Nodes (5): BrandForm, ProductDeleteResource, ProductDeleteForm, {closure#6}(), {closure#7}()

### Community 96 - "Illuminate\Http\Client\Response"
Cohesion: 0.12
Nodes (8): {closure#4}(), {closure#1}(), {closure#2}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}()

### Community 100 - "ProductImportBatchResource"
Cohesion: 0.12
Nodes (3): ListProductImportBatches, ProductImportBatchResource, ProductImportBatchForm

### Community 101 - "Illuminate\Database\Eloquent\Model"
Cohesion: 0.09
Nodes (7): CreateBrand, CreateCategory, CreateManufacturer, CreateShopLanguage, EditShopLanguage, ListShopLanguages, CommonTrait

### Community 103 - "Filament\Resources\Pages\ListRecords"
Cohesion: 0.09
Nodes (4): ListProductDeletes, ListProductUpdateBatches, ListShops, UpdateInstructionsImmutableFieldsTest

### Community 104 - "ProductUpdateQueueService"
Cohesion: 0.10
Nodes (10): ProductUpdateQueueService, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}() (+2 more)

### Community 105 - "ProductBackups"
Cohesion: 0.07
Nodes (6): ProductBackups, ProductBackupRestoreService, channel(), ProductBackupsRetentionTest, channel(), ProductBackupRestoreServiceUnusedSelectionTest

### Community 108 - "ProductBatchErrorAuditServiceTest.php"
Cohesion: 0.14
Nodes (4): {closure#1}(), {closure#2}(), {closure#3}(), ProductBatchErrorAuditServiceTest

### Community 109 - "AiTranslationHashCacheServicesTest.php"
Cohesion: 0.09
Nodes (3): {closure#1}(), AiTranslationCache, AiTranslationHashCacheServicesTest

### Community 113 - "UsersTable.php"
Cohesion: 0.10
Nodes (7): BooleanFilterTrait, FieldOptionResolverTrait, BooleanTableTrait, CommonTextTableTrait, DateTableTrait, ImageTableTrait, {closure#2}()

### Community 114 - "TestCase"
Cohesion: 0.03
Nodes (36): CategoryFormExternalCategoryIdTest, {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}() (+28 more)

### Community 115 - "Category"
Cohesion: 0.03
Nodes (14): CategoryResource, {closure#5}(), {closure#6}(), ListCategories, CategoriesTable, Category, {closure#19}(), {closure#5}() (+6 more)

### Community 117 - "CommonTextFormTrait"
Cohesion: 0.12
Nodes (6): ShopLanguagesRelationManager, ShopForm, CommonTextFormTrait, ImageFormTrait, ToggleCheckboxFormTrait, UserForm

### Community 118 - "EditProduct"
Cohesion: 0.15
Nodes (4): {closure#3}(), EditProduct, EditProductApiSaveSanitizationTest, EditProductImmutableFieldsTest

### Community 120 - "ProductDeleteBatch"
Cohesion: 0.11
Nodes (6): CreateProductDelete, {closure#2}(), ProcessProductDeleteBatchJob, ProductDeleteBatch, {closure#11}(), {closure#8}()

### Community 124 - "autoload-dev"
Cohesion: 0.67
Nodes (3): autoload-dev, psr-4, Tests\\

### Community 125 - "AttributesTable.php"
Cohesion: 0.08
Nodes (16): {closure#1}(), {closure#10}(), {closure#11}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}() (+8 more)

### Community 127 - "Filament\Tables\Table"
Cohesion: 0.09
Nodes (6): ApiUpdateModeSchema, ProductDeletesTable, ShopLanguageForm, ShopLanguageResource, ShopLanguagesTable, ShopsTable

### Community 129 - "helpers.php"
Cohesion: 0.08
Nodes (20): {closure#13}(), {closure#14}(), {closure#25}(), decode_html_entities(), escape_special_html(), from_json(), get_now_date(), json_decode_throw() (+12 more)

### Community 130 - "AiDbCachedTranslatorAbstract"
Cohesion: 0.05
Nodes (15): AiDbCachedTranslatorAbstract, OpenAiTranslatorService, AiTranslationService, AttributeDescriptionAiTranslatorService, AttributeNameAiTranslatorService, BrandDescriptionAiTranslatorService, BrandNameAiTranslatorService, CategoryDescriptionAiTranslatorService (+7 more)

### Community 136 - "Illuminate\Support\Str"
Cohesion: 0.06
Nodes (7): ProductImportAttributePairsException, {closure#1}(), AiTranslationCacheRelationTrait, {closure#1}(), DescriptionsTrait, SeoUrlRelationTrait, AiPromptHasherService

### Community 139 - "CatalogReferenceResourcesTest.php"
Cohesion: 0.10
Nodes (8): CreateAttribute, AttributeForm, CreateProduct, ProcessAttributeNameTranslationJob, ProcessCategoryNameTranslationJob, AiTranslationPromptBuilderService, {closure#1}(), {closure#2}()

### Community 140 - "ProductDeleteBatchesStatusEnum"
Cohesion: 0.13
Nodes (13): ProductDeleteBatchesStatusEnum, CANCELED, COMPLETED, FAILED, NEW, PARTIAL_FAILED, PROCESSING, ProductDeleteItemsStatusEnum (+5 more)

### Community 143 - "NormalizesSeoSlug"
Cohesion: 0.11
Nodes (9): HasCyrillicTransliterationMaps, NormalizesSeoSlug, DefaultSeoSlugService, DeSeoSlugService, EnSeoSlugService, ProductSeoKeywordService, RuSeoSlugService, UaSeoSlugService (+1 more)

### Community 144 - "ProductUpdateBatchResource"
Cohesion: 0.12
Nodes (6): {closure#2}(), ProductUpdateBatchResource, ProductUpdateBatchForm, {closure#7}(), {closure#8}(), ProductUpdateBatchesTable

### Community 146 - "compilerOptions"
Cohesion: 0.07
Nodes (29): compilerOptions, allowImportingTsExtensions, allowJs, allowSyntheticDefaultImports, baseUrl, declaration, downlevelIteration, esModuleInterop (+21 more)

### Community 148 - "SeoUrl"
Cohesion: 0.15
Nodes (7): SeoUrl, {closure#1}(), {closure#16}(), {closure#20}(), {closure#21}(), {closure#22}(), EditProductPageTest

### Community 149 - "package.json"
Cohesion: 0.07
Nodes (27): author, email, name, devDependencies, concurrently, laravel-vite-plugin, tailwindcss, @tailwindcss/vite (+19 more)

### Community 153 - "0001_01_01_000000_create_users_table.php"
Cohesion: 0.33
Nodes (5): {closure#1}(), {closure#2}(), {closure#3}(), down(), up()

### Community 155 - "ProductToAttribute"
Cohesion: 0.04
Nodes (22): ProductDiscount, ProductImage, ProductSpecial, ProductToAttribute, {closure#1}(), {closure#2}(), {closure#3}(), {closure#11}() (+14 more)

### Community 156 - "CategoryAttributeDeletionCascadeTest.php"
Cohesion: 0.17
Nodes (8): CategoryAttributeDeletionCascadeTest, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}()

### Community 157 - "ProductExportRecoveryService.php"
Cohesion: 0.31
Nodes (3): {closure#1}(), {closure#2}(), ProductExportRecoveryService

### Community 159 - "RetryFailedExportsDialog"
Cohesion: 0.22
Nodes (4): RetryFailedExportsDialog, {closure#56}(), {closure#67}(), {closure#23}()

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

### Community 248 - "string_value"
Cohesion: 0.09
Nodes (9): {closure#1}(), {closure#3}(), {closure#5}(), {closure#7}(), {closure#8}(), AppServiceProvider, ProductUpdateInstructionsBuilder, string_value() (+1 more)

### Community 249 - "psr-4"
Cohesion: 0.33
Nodes (6): autoload, files, psr-4, App\\, Database\\Factories\\, Database\\Seeders\\

## Knowledge Gaps
- **76 isolated node(s):** `EXCEL_FILE`, `GOOGLE_SHEET`, `ADMIN_PANEL`, `LOCAL_PRODUCTS`, `NEW` (+71 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 1180 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **106 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Product` connect `Product` to `ProductImportActionsTest.php`, `AiDbCachedTranslatorAbstract`, `ProductImportActionsTest`, `Illuminate\Support\Facades\DB`, `Illuminate\Database\Eloquent\Builder`, `ProductShopBindingService`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `Illuminate\Support\Str`, `ProductForm.php`, `Illuminate\Database\Eloquent\Collection`, `CatalogReferenceResourcesTest.php`, `ProductUpdateProductResolver.php`, `ProcessProductUpdateBatchJobDocumentTest`, `ProductEditStateBuilderService`, `ProductTranslationDispatchTest`, `ProductImportItem`, `ProductUpdateBatchesStatusEnum`, `ProductImportItemsRelationManager`, `PHPUnit\Framework\TestCase`, `SeoUrl`, `EditProduct.php`, `ProductUpdateItem`, `CatalogUpdateFieldModesTest`, `.schema`, `Illuminate\Database\Schema\Blueprint`, `Attribute`, `Shop`, `ProductToAttribute`, `StoppedProductImportTest.php`, `ProductsTableDeleteQueueTest.php`, `CategoryDescription`, `ShopLanguage`, `integer_value`, `ProductShop`, `ProcessProductDeleteBatchJobDocumentTest`, `ProductExportItem`, `ProcessCatalogProductRestoreItemJobTest`, `ProductBatchJobsErrorAuditTest`, `ProcessProductImportBatchJob`, `ProcessCatalogProductRestoreBatchJob`, `ProcessProductImportBatchJob.php`, `Illuminate\Database\Capsule\Manager`, `ProductSearchTablesTest.php`, `Category.php`, `ProductRestoreQueueService.php`, `TotalModelItemsResourceTrait`, `ProductEditPersistenceService`, `ProcessProductUpdateItemJob`, `ProcessProductExportItemJob`, `ProductUpdateQueueServiceTest.php`, `ProcessCatalogProductRestoreBatchJobTest.php`, `StoppedProductImportTest`, `ProductUpdateDeleteActionsTest`, `ProductsTableLocalUpdateQueueTest.php`, `ProductUpdateSheet`, `ProductShopBindingServiceAttributeTranslationTest.php`, `ProcessProductExportItemJobFailureTest.php`, `ProductUpdateQueueServiceTest`, `ProductUpdateBatch`, `ProcessProductShopBindingJob`, `.sheets`, `ProcessProductImportBatchJobExcelFullCycleDuplicatesTest`, `.test_it_builds_export_payload_only_from_target_shop_scoped_categories_and_attributes`, `Illuminate\Http\Client\Response`, `ProcessProductDeleteItemJob`, `Illuminate\Database\Eloquent\Model`, `ProductUpdateQueueService`, `ProductBackups`, `.test_it_creates_seo_urls_for_all_active_shop_languages_after_import_and_binding`, `AiTranslationHashCacheServicesTest.php`, `TestCase`, `Category`, `EditProduct`, `CatalogProductActionsTest`, `string_value`, `ProductForm`?**
  _High betweenness centrality (0.118) - this node is a cross-community bridge._
- **What connects `EXCEL_FILE`, `GOOGLE_SHEET`, `ADMIN_PANEL` to the rest of the system?**
  _76 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `CategoriesTable.php` be split into smaller, more focused modules?**
  _Cohesion score 0.08695652173913043 - nodes in this community are weakly interconnected._
- **Why does `Shop` connect `Shop` to `CategoriesTable.php`, `ProductImportActionsTest.php`, `ProductImportActionsTest`, `Illuminate\Support\Facades\DB`, `Illuminate\Database\Eloquent\Builder`, `ProductShopBindingService`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `Illuminate\Support\Str`, `ProductForm.php`, `ProcessProductUpdateBatchJobDocumentTest`, `CatalogReferenceResourcesTest.php`, `User`, `ProductEditStateBuilderServiceTest`, `AdminPagesRenderTest`, `ProductImportItem`, `ProductUpdateBatchesStatusEnum`, `ProductImportItemsRelationManager`, `ProductUpdateItemsRelationManager.php`, `SeoUrl`, `ProductUpdateItem`, `ProductDeleteItem`, `CatalogUpdateFieldModesTest`, `Illuminate\Database\Schema\Blueprint`, `CatalogReferenceResourcesTest`, `Attribute`, `StoppedProductImportTest.php`, `ProductImportBatch`, `ShopLanguage`, `ProcessProductDeleteBatchJobDocumentTest`, `ProductExportItem`, `CatalogEntityShopScopedDuplicationTest.php`, `InteractsWithShopApiTest.php`, `InteractsWithShopApi`, `ProcessCatalogProductRestoreItemJobTest`, `ProcessProductImportBatchJob`, `ProcessProductImportBatchJob.php`, `Manufacturer`, `Category.php`, `TotalModelItemsResourceTrait`, `ProcessProductUpdateItemJob`, `ProcessProductExportItemJob`, `ProductUpdateQueueServiceTest.php`, `ProcessCatalogProductRestoreBatchJobTest.php`, `StoppedProductImportTest`, `ProductUpdateDeleteActionsTest`, `ProductShopBindingServiceAttributeTranslationTest.php`, `ProcessProductExportItemJobFailureTest.php`, `ProductUpdateBatch`, `Brand`, `.sheets`, `.test_it_builds_export_payload_only_from_target_shop_scoped_categories_and_attributes`, `Illuminate\Http\Client\Response`, `ProcessProductDeleteItemJob`, `Illuminate\Database\Eloquent\Model`, `ProductUpdateQueueService`, `CommonTextFormTrait`, `CatalogProductActionsTest`, `string_value`, `AttributesTable.php`, `ProductForm`?**
  _High betweenness centrality (0.099) - this node is a cross-community bridge._
- **Should `ProductImportActionsTest.php` be split into smaller, more focused modules?**
  _Cohesion score 0.08076923076923077 - nodes in this community are weakly interconnected._
- **Why does `TestCase` connect `TestCase` to `ProductImportActionsTest.php`, `ModelReadMethodsTest.php`, `ProductImportActionsTest`, `ProductEditStateBuilderServiceTest`, `ProcessProductUpdateBatchJobDocumentTest`, `CatalogReferenceResourcesTest.php`, `User`, `ProductImportBatchesStatusEnum`, `ProductTranslationDispatchTest`, `AdminPagesRenderTest`, `ProductDeleteBatchesStatusEnum`, `ProductUpdateBatchesStatusEnum`, `SeoUrl`, `ProductUpdateItem`, `UserFactory`, `CatalogUpdateFieldModesTest`, `.schema`, `Illuminate\Database\Schema\Blueprint`, `CatalogReferenceResourcesTest`, `CreateProductImportBatchGoogleSheetsAsyncTest`, `CategoryAttributeDeletionCascadeTest.php`, `Shop`, `StoppedProductImportTest.php`, `ProductImportBatch`, `HelpersTest`, `SdkClientGuardTest`, `ProductShop`, `ProcessProductDeleteBatchJobDocumentTest`, `ProductExportItem`, `InteractsWithShopApiTest.php`, `ProcessCatalogProductRestoreItemJobTest`, `ProductBatchJobsErrorAuditTest`, `ProductDeleteBatchStatusServiceTest`, `ProductUpdateBatchStatusServiceTest`, `SdkClientGuardTest.php`, `ProcessProductUpdateItemJob`, `ProcessProductExportItemJob`, `ProductUpdateQueueServiceTest.php`, `ProcessCatalogProductRestoreBatchJobTest.php`, `StoppedProductImportTest`, `ProductUpdateDeleteActionsTest`, `ProductImportSheet`, `ProcessProductExportItemJobFailureTest.php`, `ProductUpdateQueueServiceTest`, `ProductExportRecoveryServiceTest`, `ProcessProductShopBindingJob`, `.sheets`, `ProcessProductImportBatchJobExcelFullCycleDuplicatesTest`, `.test_it_builds_export_payload_only_from_target_shop_scoped_categories_and_attributes`, `ProductRestoreBatchStatusServiceTest`, `ProcessProductDeleteItemJob`, `Illuminate\Database\Eloquent\Model`, `ProductUpdateQueueService`, `StoppedDocumentPreparationTest`, `.test_it_creates_seo_urls_for_all_active_shop_languages_after_import_and_binding`, `ProductBatchErrorAuditServiceTest.php`, `Category`, `CatalogProductActionsTest`, `string_value`, `BatchErrorLogDownloadTest`?**
  _High betweenness centrality (0.076) - this node is a cross-community bridge._
- **Should `ModelReadMethodsTest.php` be split into smaller, more focused modules?**
  _Cohesion score 0.07407407407407407 - nodes in this community are weakly interconnected._