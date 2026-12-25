# Graph Report - strateg-export-products  (2026-12-25)

## Corpus Check
- 402 files · ~152,697 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 35 file(s) not represented in the graph (top: (none) 19, .xml 9, .neon 5)

## Summary
- 4313 nodes · 10994 edges · 220 communities (103 shown, 117 thin omitted)
- Extraction: 97% EXTRACTED · 3% INFERRED · 0% AMBIGUOUS · INFERRED: 335 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `9c837b2d`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- ProductImportItem
- TestCase
- ProductUpdateQueueService.php
- CategoryResource
- Illuminate\Support\Facades\Log
- Illuminate\Database\Eloquent\Builder
- ProductShopBindingService
- Illuminate\Database\Eloquent\Relations\BelongsTo
- ProcessProductImportBatchJobExcelFullCycleDuplicatesTest.php
- ProductForm.php
- ProductShopBindingService.php
- ProductBackups
- ProductUpdateDeleteActionsTest
- ProductImportItemsRestoreFromBackupTest.php
- ProductEditStateBuilderService
- ProcessCategoryNameTranslationJob
- ProductImportItemsRelationManager.php
- ProductUpdateBatchesStatusEnum
- ProductImportItemsRelationManager
- ProductUpdateDeleteActionsTest.php
- ProductUpdateItem
- ManufacturerResource
- AttributeDescription
- ProductDeleteItem
- Illuminate\Support\Facades\Schema
- Illuminate\Database\Schema\Blueprint
- UserResource
- AttributeResource
- ProcessCatalogProductRestoreItemJob
- ProductsTableDeleteQueueTest.php
- ProductDeleteBatchesStatusEnum
- ProductImportBatch
- parse_telephone
- AiTranslationService.php
- ProductExportItemsStatusEnum
- integer_value
- ProductShop
- FakeAiTranslationService
- ProductExportItem
- ShopLanguage.php
- Category
- InteractsWithShopApiTest.php
- Shop
- InteractsWithShopApi
- ProductImportItemProductLinkingTest.php
- .normalizeOrGenerateSeoUrls
- Attribute
- ProductBatchJobsErrorAuditTest
- ProcessProductImportBatchJob
- BrandsTable.php
- array_value
- ProcessProductImportBatchJob.php
- Illuminate\Database\Capsule\Manager
- ProductDeleteItemsStatusEnum
- ProcessProductDeleteBatchJob
- ProcessProductDeleteItemJobTest
- CatalogReferenceResourcesTest
- ProductDeleteResource
- ProductBackupRestoreService
- ProductUpdateQueueService
- Filament\Tables\Table
- User
- SdkClientGuardTest.php
- ProductEditPersistenceService
- ProcessProductUpdateItemJob
- ProcessProductExportItemJob
- Product
- ProductPayloadBuilderService.php
- ProcessAttributeNameTranslationJob
- ProductShopBindingQueueService.php
- ShopLanguage
- ManufacturersTable.php
- ProductExportQueueService
- ProductForm
- string_value
- CategoriesTable.php
- ProductUpdateSheet
- ProductsTableLocalUpdateQueueTest.php
- ProductUpdateLocalApplier
- SdkClientGuardTest
- ProductDeleteBatch
- ProcessProductExportItemJobFailureTest.php
- BrandResource
- Throwable
- ProductExportRecoveryServiceTest
- AdminPagesRenderTest
- ProcessProductShopBindingJob
- ProcessProductImportBatchJobExcelFullCycleDuplicatesTest
- CreateProductDelete
- ProcessProductExportItemJobShopScopePayloadTest
- ProductUpdateCatalogEntityResolver
- Category.php
- ProcessProductDeleteItemJob
- ProductUpdateItemsStatusEnum
- Filament\Forms\Components\DateTimePicker
- ApiTelegramMessageService
- Filament\Resources\Pages\ListRecords
- ProductUpdateBatch
- ProcessProductUpdateBatchJobDocumentTest
- Illuminate\Support\Collection
- ProcessProductImportBatchSeoUrlsLanguagesTest
- ProductBatchErrorAuditServiceTest.php
- AiTranslationHashCacheServicesTest.php
- ProductExportRecoveryService.php
- UserFactory.php
- ProductImportBatchResource
- UsersTable.php
- ProductRestoreQueueService.php
- AppServiceProvider
- ProductImportPayloadTranslationService
- Filament\Schemas\Schema
- EditProduct
- CatalogProductActionsTest
- OpaChirikPanelProvider.php
- Illuminate\Database\Eloquent\Model
- .saveEditedProduct
- ShopResource
- autoload-dev
- BrandDescriptionAiTranslatorService
- ApiUpdateModeSchema
- ManufacturerDescriptionAiTranslatorService
- ProductAttributeTextAiTranslatorService
- helpers.php
- AiTranslationService
- ProductImportActionsTest
- ProductUpdateDocumentReader
- ProductDescriptionAiTranslatorService
- PHPUnit\Framework\TestCase
- Illuminate\Database\Eloquent\Collection
- Illuminate\Http\Client\Response
- ProductNameAiTranslatorService
- 0001_01_01_000001_create_cache_table.php
- .parent
- .getCategoryOptionsByScope
- ProductUpdateProductResolver.php
- NormalizesSeoSlug
- .getAttributeOptionsByScope
- compilerOptions
- OpenAiTranslatorService
- EditProductPageTest
- package.json
- AttributesTable.php
- CreateProductImportBatchGoogleSheetsAsyncTest
- ProductBackups.php
- 0001_01_01_000002_create_jobs_table.php
- .normalizeHeaderKey
- CreateProductImportBatch
- .handle
- Longman\TelegramBot\Entities\Update
- EditProduct.php
- require
- AiDbCachedTranslatorAbstract
- TelegramChatMessageActionEnum
- composer.json
- NamingConventionSniff
- CreateProduct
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

## God Nodes (most connected - your core abstractions)
1. `Product` - 268 edges
2. `Shop` - 212 edges
3. `ProductShop` - 145 edges
4. `ProductImportItem` - 143 edges
5. `ProductImportBatch` - 139 edges
6. `ShopLanguage` - 125 edges
7. `TestCase` - 120 edges
8. `Category` - 117 edges
9. `ProductUpdateItem` - 110 edges
10. `ProductUpdateBatch` - 102 edges

## Surprising Connections (you probably didn't know these)
- `{closure#1}()` --calls--> `integer_value()`  [INFERRED]
  app-code/app/app/Models/Categories/CategoryProduct.php → app-code/app/app/Supports/helpers.php
- `{closure#5}()` --calls--> `integer_value()`  [INFERRED]
  app-code/app/app/Models/Products/ProductBackups.php → app-code/app/app/Supports/helpers.php
- `{closure#1}()` --calls--> `integer_value()`  [INFERRED]
  app-code/app/app/Models/Products/ProductShop.php → app-code/app/app/Supports/helpers.php
- `{closure#1}()` --calls--> `string_value()`  [INFERRED]
  app-code/app/app/Models/Shops/Shop.php → app-code/app/app/Supports/helpers.php
- `{closure#5}()` --calls--> `string_value()`  [INFERRED]
  app-code/app/app/Models/Shops/Shop.php → app-code/app/app/Supports/helpers.php

## Import Cycles
- None detected.

## Communities (220 total, 117 thin omitted)

### Community 0 - "ProductImportItem"
Cohesion: 0.07
Nodes (22): {closure#10}(), {closure#11}(), {closure#12}(), {closure#14}(), {closure#21}(), {closure#22}(), {closure#31}(), {closure#33}() (+14 more)

### Community 1 - "TestCase"
Cohesion: 0.05
Nodes (19): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), ExampleTest, OpaChirikPanelLoginPageLoadsTest, {closure#1}(), {closure#2}() (+11 more)

### Community 2 - "ProductUpdateQueueService.php"
Cohesion: 0.18
Nodes (7): ProductUpdateBatchesSourceTypeEnum, CSV_FILE, EDIT_PRODUCT_API, EXCEL_FILE, GOOGLE_SHEET, LOCAL_PRODUCTS, {closure#2}()

### Community 3 - "CategoryResource"
Cohesion: 0.08
Nodes (5): CategoryResource, {closure#5}(), {closure#6}(), ListCategories, CategoriesTable

### Community 4 - "Illuminate\Support\Facades\Log"
Cohesion: 0.12
Nodes (5): ProcessCatalogProductRestoreBatchJob, ProcessProductRestoreBatchJob, ProcessProductTranslationJob, ProcessProductUpdateBatchJob, ProductPayloadBuilderService

### Community 5 - "Illuminate\Database\Eloquent\Builder"
Cohesion: 0.07
Nodes (34): {closure#1}(), {closure#14}(), {closure#15}(), {closure#17}(), {closure#18}(), {closure#20}(), {closure#21}(), {closure#23}() (+26 more)

### Community 6 - "ProductShopBindingService"
Cohesion: 0.08
Nodes (3): {closure#11}(), {closure#4}(), ProductShopBindingService

### Community 7 - "Illuminate\Database\Eloquent\Relations\BelongsTo"
Cohesion: 0.04
Nodes (14): {closure#2}(), AttributeShop, BrandDescription, BrandShop, CategoryShop, ManufacturerDescription, ManufacturerShop, {closure#1}() (+6 more)

### Community 8 - "ProcessProductImportBatchJobExcelFullCycleDuplicatesTest.php"
Cohesion: 0.06
Nodes (22): {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#17}() (+14 more)

### Community 9 - "ProductForm.php"
Cohesion: 0.04
Nodes (9): {closure#2}(), {closure#2}(), {closure#3}(), {closure#7}(), {closure#2}(), {closure#1}(), {closure#14}(), {closure#15}() (+1 more)

### Community 10 - "ProductShopBindingService.php"
Cohesion: 0.03
Nodes (35): ProductDiscount, ProductImage, ProductSpecial, ProductToAttribute, SeoUrl, {closure#1}(), {closure#1}(), {closure#2}() (+27 more)

### Community 11 - "ProductBackups"
Cohesion: 0.06
Nodes (7): ProductBackups, ProcessCatalogProductRestoreBatchJobTest, ProcessProductRestoreBatchJobTest, ProductBackupsMigrationTest, ProductImportItemsRestoreFromBackupTest, channel(), ProductBackupsRetentionTest

### Community 15 - "ProcessCategoryNameTranslationJob"
Cohesion: 0.17
Nodes (3): CreateCategory, EditCategory, ProcessCategoryNameTranslationJob

### Community 16 - "ProductImportItemsRelationManager.php"
Cohesion: 0.04
Nodes (21): {closure#1}(), {closure#23}(), {closure#24}(), {closure#37}(), {closure#38}(), {closure#61}(), {closure#63}(), {closure#65}() (+13 more)

### Community 17 - "ProductUpdateBatchesStatusEnum"
Cohesion: 0.10
Nodes (15): ProductUpdateBatchesStatusEnum, CANCELED, COMPLETED, FAILED, NEW, PARTIAL_FAILED, PROCESSING, {closure#1}() (+7 more)

### Community 18 - "ProductImportItemsRelationManager"
Cohesion: 0.08
Nodes (9): {closure#40}(), {closure#41}(), {closure#42}(), {closure#44}(), {closure#45}(), {closure#81}(), ProductImportItemsRelationManager, ProductImportItemsDeleteVisibilityTest (+1 more)

### Community 19 - "ProductUpdateDeleteActionsTest.php"
Cohesion: 0.04
Nodes (39): ProductImportBatchesSourceTypeEnum, ADMIN_PANEL, CSV_FILE, EXCEL_FILE, GOOGLE_SHEET, ProductImportBatchesStatusEnum, CANCELED, COMPLETED (+31 more)

### Community 20 - "ProductUpdateItem"
Cohesion: 0.05
Nodes (39): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#14}(), {closure#16}(), {closure#17}(), {closure#18}() (+31 more)

### Community 21 - "ManufacturerResource"
Cohesion: 0.11
Nodes (5): ManufacturerResource, CreateManufacturer, ListManufacturers, ManufacturerForm, ManufacturersTable

### Community 22 - "AttributeDescription"
Cohesion: 0.08
Nodes (10): AttributeDescription, CategoryProduct, {closure#1}(), ProductDescription, {closure#1}(), {closure#12}(), {closure#26}(), {closure#6}() (+2 more)

### Community 23 - "ProductDeleteItem"
Cohesion: 0.12
Nodes (13): {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+5 more)

### Community 24 - "Illuminate\Support\Facades\Schema"
Cohesion: 0.02
Nodes (41): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#2}(), {closure#1}(), {closure#1}(), {closure#1}() (+33 more)

### Community 25 - "Illuminate\Database\Schema\Blueprint"
Cohesion: 0.02
Nodes (137): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#2}() (+129 more)

### Community 26 - "UserResource"
Cohesion: 0.12
Nodes (4): CreateUser, EditUser, ListUsers, UserResource

### Community 29 - "ProductsTableDeleteQueueTest.php"
Cohesion: 0.09
Nodes (3): channel(), ProductsTableDeleteQueueTest, setUser()

### Community 30 - "ProductDeleteBatchesStatusEnum"
Cohesion: 0.11
Nodes (13): ProductDeleteBatchesSourceTypeEnum, ADMIN_PANEL, EXCEL_FILE, GOOGLE_SHEET, LOCAL_PRODUCTS, ProductDeleteBatchesStatusEnum, CANCELED, COMPLETED (+5 more)

### Community 31 - "ProductImportBatch"
Cohesion: 0.07
Nodes (18): {closure#2}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}() (+10 more)

### Community 32 - "parse_telephone"
Cohesion: 0.40
Nodes (4): {closure#1}(), {closure#2}(), clear_telephone(), parse_telephone()

### Community 34 - "AiTranslationService.php"
Cohesion: 0.15
Nodes (3): AttributeDescriptionAiTranslatorService, AttributeNameAiTranslatorService, CategoryNameAiTranslatorService

### Community 35 - "ProductExportItemsStatusEnum"
Cohesion: 0.08
Nodes (20): ProductExportItemsStatusEnum, EXPORTED, FAILED, NORMALIZED, PARTIAL_FAILED, PROCESSING, QUEUED, {closure#1}() (+12 more)

### Community 36 - "integer_value"
Cohesion: 0.12
Nodes (3): {closure#1}(), integer_value(), {closure#3}()

### Community 37 - "ProductShop"
Cohesion: 0.07
Nodes (10): {closure#65}(), {closure#72}(), {closure#13}(), {closure#20}(), {closure#36}(), {closure#52}(), ProductShop, ProductTableActionService (+2 more)

### Community 39 - "ProductExportItem"
Cohesion: 0.09
Nodes (6): {closure#1}(), ProductExportItem, {closure#1}(), ProductExportBatchStatusService, ProcessProductUpdateItemJobBackupFlowTest, ProductExportQueueServiceTest

### Community 40 - "ShopLanguage.php"
Cohesion: 0.18
Nodes (8): {closure#1}(), {closure#10}(), {closure#2}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#8}(), {closure#9}()

### Community 41 - "Category"
Cohesion: 0.04
Nodes (10): Category, CategoryDescription, {closure#14}(), {closure#15}(), {closure#2}(), {closure#4}(), {closure#4}(), {closure#5}() (+2 more)

### Community 42 - "InteractsWithShopApiTest.php"
Cohesion: 0.16
Nodes (8): {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), dateTime(), InteractsWithShopApiTest, isOpenCart(), send()

### Community 43 - "Shop"
Cohesion: 0.12
Nodes (8): {closure#16}(), {closure#47}(), {closure#49}(), {closure#51}(), {closure#53}(), {closure#55}(), Shop, ProductShopReadModelTest

### Community 44 - "InteractsWithShopApi"
Cohesion: 0.16
Nodes (3): {closure#1}(), InteractsWithShopApi, validate_url()

### Community 47 - "Attribute"
Cohesion: 0.04
Nodes (16): Attribute, {closure#1}(), {closure#2}(), Brand, {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}() (+8 more)

### Community 49 - "ProcessProductImportBatchJob"
Cohesion: 0.14
Nodes (3): {closure#9}(), ProcessProductImportBatchJob, {closure#1}()

### Community 50 - "BrandsTable.php"
Cohesion: 0.08
Nodes (16): {closure#1}(), {closure#10}(), {closure#11}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}() (+8 more)

### Community 51 - "array_value"
Cohesion: 0.20
Nodes (12): {closure#20}(), {closure#41}(), {closure#43}(), {closure#59}(), {closure#62}(), {closure#64}(), {closure#66}(), {closure#20}() (+4 more)

### Community 53 - "Illuminate\Database\Capsule\Manager"
Cohesion: 0.08
Nodes (3): channel(), ProcessProductImportBatchJobAutoBindShopIdTest, ProductExportItemBatchableCompatibilityTest

### Community 54 - "ProductDeleteItemsStatusEnum"
Cohesion: 0.33
Nodes (5): ProductDeleteItemsStatusEnum, DELETED, FAILED, NEW, PROCESSING

### Community 58 - "ProductDeleteResource"
Cohesion: 0.17
Nodes (4): ProductDeleteResource, {closure#6}(), {closure#7}(), ProductDeletesTable

### Community 59 - "ProductBackupRestoreService"
Cohesion: 0.13
Nodes (3): ProductBackupRestoreService, channel(), ProductBackupRestoreServiceUnusedSelectionTest

### Community 62 - "Filament\Tables\Table"
Cohesion: 0.10
Nodes (11): AdminNavigationGroupEnum, Catalog, ProductManagement, Shops, Users, ProductDeleteItemsRelationManager, ShopLanguageResource, ShopLanguagesTable (+3 more)

### Community 63 - "User"
Cohesion: 0.09
Nodes (6): {closure#1}(), User, DatabaseSeeder, BatchErrorLogDownloadTest, {closure#1}(), ViewProductImportBatchItemsPageTest

### Community 64 - "SdkClientGuardTest.php"
Cohesion: 0.19
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 68 - "Product"
Cohesion: 0.06
Nodes (16): {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#42}(), {closure#44}(), {closure#45}(), {closure#46}() (+8 more)

### Community 69 - "ProductPayloadBuilderService.php"
Cohesion: 0.10
Nodes (9): {closure#13}(), {closure#16}(), {closure#17}(), {closure#18}(), {closure#2}(), {closure#20}(), {closure#3}(), {closure#8}() (+1 more)

### Community 70 - "ProcessAttributeNameTranslationJob"
Cohesion: 0.18
Nodes (4): CreateAttribute, EditAttribute, AttributeForm, ProcessAttributeNameTranslationJob

### Community 73 - "ShopLanguage"
Cohesion: 0.04
Nodes (14): ShopLanguage, {closure#1}(), {closure#11}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#19}(), {closure#2}() (+6 more)

### Community 74 - "ManufacturersTable.php"
Cohesion: 0.13
Nodes (11): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+3 more)

### Community 77 - "string_value"
Cohesion: 0.15
Nodes (6): {closure#1}(), {closure#3}(), {closure#5}(), {closure#7}(), {closure#8}(), string_value()

### Community 78 - "CategoriesTable.php"
Cohesion: 0.08
Nodes (16): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}() (+8 more)

### Community 79 - "ProductUpdateSheet"
Cohesion: 0.12
Nodes (3): ProductUpdateProductResolver, ProductUpdateSheet, ProductUpdateInstructionsLogicTest

### Community 84 - "ProductDeleteBatch"
Cohesion: 0.14
Nodes (5): {closure#1}(), {closure#2}(), {closure#2}(), {closure#1}(), ProductDeleteBatch

### Community 85 - "ProcessProductExportItemJobFailureTest.php"
Cohesion: 0.04
Nodes (55): {closure#1}(), {closure#2}(), {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#2}(), {closure#3}() (+47 more)

### Community 90 - "ProcessProductShopBindingJob"
Cohesion: 0.12
Nodes (4): ProcessProductShopBindingJob, channel(), ProcessProductShopBindingJobLoggingTest, ProcessProductShopBindingJobTest

### Community 97 - "Category.php"
Cohesion: 0.24
Nodes (6): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}()

### Community 99 - "ProcessProductDeleteItemJob"
Cohesion: 0.11
Nodes (7): ProcessProductDeleteItemJob, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), ProductDeleteQueueServiceTest

### Community 100 - "ProductUpdateItemsStatusEnum"
Cohesion: 0.22
Nodes (7): ProductUpdateItemsStatusEnum, FAILED, NEW, NORMALIZED, NOT_QUEUED, PROCESSING, SUCCESSED

### Community 103 - "Filament\Resources\Pages\ListRecords"
Cohesion: 0.08
Nodes (6): ListAttributes, ListBrands, ListProducts, ProductResource, ListProductDeletes, ListProductImportBatches

### Community 104 - "ProductUpdateBatch"
Cohesion: 0.10
Nodes (11): CreateProductUpdateBatch, {closure#2}(), {closure#10}(), {closure#11}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}() (+3 more)

### Community 105 - "ProcessProductUpdateBatchJobDocumentTest"
Cohesion: 0.09
Nodes (6): normalize_array_payload(), CatalogUpdateFieldModesTest, ProcessProductUpdateBatchJobDocumentTest, ProcessProductUpdateBatchJobTouchedRowsTest, HelpersTest, run()

### Community 106 - "Illuminate\Support\Collection"
Cohesion: 0.11
Nodes (12): {closure#15}(), {closure#16}(), {closure#60}(), {closure#67}(), {closure#23}(), {closure#26}(), {closure#1}(), ProductDeleteQueueService (+4 more)

### Community 108 - "ProductBatchErrorAuditServiceTest.php"
Cohesion: 0.14
Nodes (4): {closure#1}(), {closure#2}(), {closure#3}(), ProductBatchErrorAuditServiceTest

### Community 110 - "ProductExportRecoveryService.php"
Cohesion: 0.13
Nodes (5): ProcessQueueOnceCommand, RecoverStaleProductExportsCommand, {closure#1}(), {closure#2}(), ProductExportRecoveryService

### Community 112 - "ProductImportBatchResource"
Cohesion: 0.06
Nodes (10): DownloadBatchErrorLogAction, ViewProductDeleteBatch, ViewProductImportBatch, ProductImportBatchResource, {closure#7}(), ViewProductUpdateBatch, ProductUpdateBatchResource, {closure#7}() (+2 more)

### Community 113 - "UsersTable.php"
Cohesion: 0.10
Nodes (7): BooleanFilterTrait, FieldOptionResolverTrait, BooleanTableTrait, CommonTextTableTrait, DateTableTrait, ImageTableTrait, {closure#2}()

### Community 114 - "ProductRestoreQueueService.php"
Cohesion: 0.09
Nodes (9): {closure#2}(), {closure#5}(), ProductRestoreQueueService, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}() (+1 more)

### Community 117 - "Filament\Schemas\Schema"
Cohesion: 0.07
Nodes (11): CategoryForm, ProductDeleteForm, ProductImportBatchForm, ProductUpdateBatchForm, ShopLanguageForm, ShopLanguagesRelationManager, ShopForm, CommonTextFormTrait (+3 more)

### Community 118 - "EditProduct"
Cohesion: 0.15
Nodes (4): {closure#3}(), EditProduct, EditProductApiSaveSanitizationTest, EditProductImmutableFieldsTest

### Community 121 - "Illuminate\Database\Eloquent\Model"
Cohesion: 0.08
Nodes (5): CreateShopLanguage, EditShopLanguage, ListShopLanguages, CommonTrait, UserGroupToShop

### Community 123 - "ShopResource"
Cohesion: 0.12
Nodes (4): CreateShop, EditShop, ListShops, ShopResource

### Community 124 - "autoload-dev"
Cohesion: 0.67
Nodes (3): autoload-dev, psr-4, Tests\\

### Community 129 - "helpers.php"
Cohesion: 0.08
Nodes (21): {closure#11}(), {closure#12}(), {closure#24}(), decode_html_entities(), escape_special_html(), from_json(), get_now_date(), json_decode_throw() (+13 more)

### Community 130 - "AiTranslationService"
Cohesion: 0.11
Nodes (3): AiTranslationService, CategoryDescriptionAiTranslatorService, AiTranslationServiceRoutingTest

### Community 134 - "PHPUnit\Framework\TestCase"
Cohesion: 0.13
Nodes (5): ListProductUpdateBatches, ProductFormImmutableFieldsTest, ExampleTest, ProductUpdateItemsNoInlineEditTest, UpdateInstructionsImmutableFieldsTest

### Community 135 - "Illuminate\Database\Eloquent\Collection"
Cohesion: 0.15
Nodes (5): {closure#12}(), {closure#50}(), {closure#52}(), {closure#54}(), {closure#56}()

### Community 136 - "Illuminate\Http\Client\Response"
Cohesion: 0.23
Nodes (6): {closure#1}(), {closure#1}(), {closure#2}(), {closure#2}(), {closure#2}(), {closure#3}()

### Community 139 - ".parent"
Cohesion: 0.11
Nodes (4): CategoryAttributeDeletionCascadeTest, CategoryFormExternalCategoryIdTest, EditProductAttributeNullLanguagePersistenceTest, ProductFormSeoTabsFallbackTest

### Community 143 - "NormalizesSeoSlug"
Cohesion: 0.11
Nodes (9): HasCyrillicTransliterationMaps, NormalizesSeoSlug, DefaultSeoSlugService, DeSeoSlugService, EnSeoSlugService, ProductSeoKeywordService, RuSeoSlugService, UaSeoSlugService (+1 more)

### Community 146 - "compilerOptions"
Cohesion: 0.07
Nodes (29): compilerOptions, allowImportingTsExtensions, allowJs, allowSyntheticDefaultImports, baseUrl, declaration, downlevelIteration, esModuleInterop (+21 more)

### Community 147 - "OpenAiTranslatorService"
Cohesion: 0.13
Nodes (4): OpenAiTranslatorService, OpenAiRateLimiterService, BrandNameAiTranslatorService, ManufacturerNameAiTranslatorService

### Community 149 - "package.json"
Cohesion: 0.07
Nodes (27): author, email, name, devDependencies, concurrently, laravel-vite-plugin, tailwindcss, @tailwindcss/vite (+19 more)

### Community 150 - "AttributesTable.php"
Cohesion: 0.13
Nodes (11): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+3 more)

### Community 158 - "ProductBackups.php"
Cohesion: 0.29
Nodes (5): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}()

### Community 159 - "0001_01_01_000002_create_jobs_table.php"
Cohesion: 0.16
Nodes (5): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#2}()

### Community 160 - ".normalizeHeaderKey"
Cohesion: 0.33
Nodes (3): {closure#21}(), {closure#22}(), {closure#4}()

### Community 199 - ".handle"
Cohesion: 0.14
Nodes (7): LogFilamentErrors, SetDefaultLocalePrefix, get_allowed_locales(), string_to_array(), {closure#1}(), {closure#2}(), {closure#3}()

### Community 200 - "Longman\TelegramBot\Entities\Update"
Cohesion: 0.33
Nodes (5): get_telegram_doc(), get_telegram_message(), get_telegram_photo(), is_telegram_has_doc(), is_telegram_has_photo()

### Community 204 - "EditProduct.php"
Cohesion: 0.10
Nodes (6): CreateBrand, EditBrand, BrandForm, EditManufacturer, EditProductDelete, EditPageTrait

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
Cohesion: 0.10
Nodes (5): {closure#1}(), {closure#2}(), {closure#3}(), AiPromptHasherService, AiTranslationPromptBuilderService

### Community 249 - "psr-4"
Cohesion: 0.33
Nodes (6): autoload, files, psr-4, App\\, Database\\Factories\\, Database\\Seeders\\

## Knowledge Gaps
- **76 isolated node(s):** `EXCEL_FILE`, `GOOGLE_SHEET`, `ADMIN_PANEL`, `LOCAL_PRODUCTS`, `NEW` (+71 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 1228 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **117 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Product` connect `Product` to `ProductImportItem`, `TestCase`, `ProductUpdateQueueService.php`, `Illuminate\Support\Facades\Log`, `Illuminate\Database\Eloquent\Builder`, `ProductShopBindingService`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `ProcessProductImportBatchJobExcelFullCycleDuplicatesTest.php`, `ProductForm.php`, `ProductShopBindingService.php`, `ProductBackups`, `ProductUpdateDeleteActionsTest`, `ProductImportItemsRestoreFromBackupTest.php`, `ProductEditStateBuilderService`, `ProcessCategoryNameTranslationJob`, `ProductImportItemsRelationManager.php`, `ProductUpdateBatchesStatusEnum`, `ProductImportItemsRelationManager`, `ProductUpdateDeleteActionsTest.php`, `AttributeDescription`, `Illuminate\Support\Facades\Schema`, `Illuminate\Database\Schema\Blueprint`, `ProcessCatalogProductRestoreItemJob`, `ProductsTableDeleteQueueTest.php`, `ProductExportItemsStatusEnum`, `ProductShop`, `ProductExportItem`, `Category`, `ProductImportItemProductLinkingTest.php`, `Attribute`, `ProductBatchJobsErrorAuditTest`, `ProcessProductImportBatchJob`, `array_value`, `ProcessProductImportBatchJob.php`, `Illuminate\Database\Capsule\Manager`, `ProcessProductDeleteBatchJob`, `ProcessProductDeleteItemJobTest`, `ProductBackupRestoreService`, `ProductUpdateQueueService`, `Filament\Tables\Table`, `ProductEditPersistenceService`, `ProcessProductUpdateItemJob`, `ProcessProductExportItemJob`, `ProductPayloadBuilderService.php`, `Illuminate\Support\Str`, `ProductForm`, `ProductUpdateSheet`, `ProductsTableLocalUpdateQueueTest.php`, `ProductUpdateLocalApplier`, `ProductShopBindingServiceAttributeTranslationTest.php`, `ProcessProductExportItemJobFailureTest.php`, `Throwable`, `ProcessProductShopBindingJob`, `ProductSearchTablesTest.php`, `ProcessProductImportBatchJobExcelFullCycleDuplicatesTest`, `ProcessProductExportItemJobShopScopePayloadTest`, `ProductUpdateCatalogEntityResolver`, `Category.php`, `Illuminate\Database\Eloquent\Relations\HasMany`, `ProcessProductDeleteItemJob`, `ProductUpdateItemsStatusEnum`, `ProductUpdateBatch`, `ProcessProductUpdateBatchJobDocumentTest`, `ProcessProductImportBatchSeoUrlsLanguagesTest`, `AiTranslationHashCacheServicesTest.php`, `ProductRestoreQueueService.php`, `EditProduct`, `CatalogProductActionsTest`, `Illuminate\Database\Eloquent\Model`, `.saveEditedProduct`, `ProductAttributeTextAiTranslatorService`, `ProductImportActionsTest`, `ProductDescriptionAiTranslatorService`, `ProductNameAiTranslatorService`, `Illuminate\Database\Eloquent\Relations\HasOne`, `ProductUpdateProductResolver.php`, `EditProductPageTest`, `EditProduct.php`, `CreateProduct`?**
  _High betweenness centrality (0.137) - this node is a cross-community bridge._
- **What connects `EXCEL_FILE`, `GOOGLE_SHEET`, `ADMIN_PANEL` to the rest of the system?**
  _76 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `ProductImportItem` be split into smaller, more focused modules?**
  _Cohesion score 0.07207207207207207 - nodes in this community are weakly interconnected._
- **Why does `Shop` connect `Shop` to `TestCase`, `ProductImportActionsTest`, `Illuminate\Support\Facades\Log`, `Illuminate\Database\Eloquent\Builder`, `ProductShopBindingService`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `ProcessProductImportBatchJobExcelFullCycleDuplicatesTest.php`, `ProductForm.php`, `ProductShopBindingService.php`, `ProductBackups`, `ProductUpdateDeleteActionsTest`, `ProductImportItemsRelationManager.php`, `ProductImportItemsRelationManager`, `ProductUpdateDeleteActionsTest.php`, `ProductUpdateItem`, `EditProductPageTest`, `AttributesTable.php`, `ProductDeleteItem`, `Illuminate\Database\Schema\Blueprint`, `ProcessCatalogProductRestoreItemJob`, `ProductImportBatch`, `ProductExportItemsStatusEnum`, `ProductShop`, `ProductExportItem`, `InteractsWithShopApiTest.php`, `InteractsWithShopApi`, `Attribute`, `ProcessProductImportBatchJob`, `BrandsTable.php`, `ProcessProductImportBatchJob.php`, `ProcessProductDeleteItemJobTest`, `CatalogReferenceResourcesTest`, `Filament\Tables\Table`, `ProcessProductUpdateItemJob`, `ProcessProductExportItemJob`, `ManufacturersTable.php`, `ProductForm`, `string_value`, `CategoriesTable.php`, `ProductShopBindingServiceAttributeTranslationTest.php`, `ProcessProductExportItemJobFailureTest.php`, `AdminPagesRenderTest`, `ProcessProductExportItemJobShopScopePayloadTest`, `Category.php`, `Illuminate\Database\Eloquent\Relations\HasMany`, `ProcessProductDeleteItemJob`, `ProductUpdateBatch`, `ProcessProductUpdateBatchJobDocumentTest`, `Filament\Schemas\Schema`, `CatalogProductActionsTest`, `Illuminate\Database\Eloquent\Model`?**
  _High betweenness centrality (0.119) - this node is a cross-community bridge._
- **Should `TestCase` be split into smaller, more focused modules?**
  _Cohesion score 0.04887218045112782 - nodes in this community are weakly interconnected._
- **Why does `TestCase` connect `TestCase` to `ProductImportActionsTest`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `ProcessProductImportBatchJobExcelFullCycleDuplicatesTest.php`, `.parent`, `ProductUpdateDeleteActionsTest`, `ProductBackups`, `ProductUpdateBatchesStatusEnum`, `ProductUpdateDeleteActionsTest.php`, `EditProductPageTest`, `Illuminate\Support\Facades\Schema`, `Illuminate\Database\Schema\Blueprint`, `CreateProductImportBatchGoogleSheetsAsyncTest`, `ProcessCatalogProductRestoreItemJob`, `ProductImportBatch`, `ProductExportItemsStatusEnum`, `ProductExportItem`, `Category`, `InteractsWithShopApiTest.php`, `Shop`, `ProductBatchJobsErrorAuditTest`, `ProcessProductDeleteItemJobTest`, `CatalogReferenceResourcesTest`, `User`, `SdkClientGuardTest.php`, `ProcessProductUpdateItemJob`, `ProcessProductExportItemJob`, `SdkClientGuardTest`, `ProcessProductExportItemJobFailureTest.php`, `ProductExportRecoveryServiceTest`, `AdminPagesRenderTest`, `CreateProduct`, `ProcessProductImportBatchJobGoogleSheetsAsyncExportTest`, `ProcessProductImportBatchJobExcelFullCycleDuplicatesTest`, `ProcessProductShopBindingJob`, `ProcessProductExportItemJobShopScopePayloadTest`, `ProductUpdateCatalogEntityResolver`, `ProcessProductDeleteItemJob`, `ProcessProductUpdateBatchJobDocumentTest`, `ProcessProductImportBatchSeoUrlsLanguagesTest`, `ProductBatchErrorAuditServiceTest.php`, `ProductRestoreQueueService.php`, `AppServiceProvider`, `CatalogProductActionsTest`, `Illuminate\Support\Facades\DB`?**
  _High betweenness centrality (0.068) - this node is a cross-community bridge._
- **Should `CategoryResource` be split into smaller, more focused modules?**
  _Cohesion score 0.08275862068965517 - nodes in this community are weakly interconnected._