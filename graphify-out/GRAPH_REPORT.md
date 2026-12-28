# Graph Report - finish-send-error-files  (2026-12-28)

## Corpus Check
- 414 files · ~164,996 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 35 file(s) not represented in the graph (top: (none) 19, .xml 9, .neon 5)

## Summary
- 4658 nodes · 12457 edges · 211 communities (94 shown, 117 thin omitted)
- Extraction: 96% EXTRACTED · 4% INFERRED · 0% AMBIGUOUS · INFERRED: 500 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `61bbc297`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- CategoryDescription
- Illuminate\Support\Str
- ProcessAttributeNameTranslationJob
- CategoryResource
- Illuminate\Support\Facades\DB
- Illuminate\Database\Eloquent\Builder
- ProductShopBindingService
- Illuminate\Database\Eloquent\Relations\BelongsTo
- ProductDeleteQueueServiceTest.php
- ProductForm.php
- Manufacturer
- ProductBackups
- ProductUpdateDeleteActionsTest
- ProductEditStateBuilderService
- User
- .getOwnerRecord
- ProductUpdateBatchesStatusEnum
- ProductImportItemsRelationManager
- ProductImportActionsTest.php
- ProductUpdateItem
- Illuminate\Database\Eloquent\Model
- TestCase
- ProductDeleteItem
- .schema
- Illuminate\Database\Schema\Blueprint
- Category
- ProcessCatalogProductRestoreItemJob
- ProductsTableDeleteQueueTest.php
- Illuminate\Support\Facades\Storage
- ProductImportBatch
- HelpersTest
- ProductUpdateCatalogEntityResolver
- ProcessProductExportItemJob
- ProductShopBindingService.php
- ProductUpdateProductResolver
- ProductShop
- ProcessProductDeleteBatchJobDocumentTest
- ProductExportItem
- ShopLanguage.php
- ShopLanguage
- InteractsWithShopApiTest.php
- ProcessProductRestoreBatchJobTest.php
- InteractsWithShopApi
- ProductUpdateItemsStatusEnum
- Product
- ProductExportQueueService
- ProductBatchJobsErrorAuditTest
- ProcessProductImportBatchJob
- ProductImportItem
- Illuminate\Support\Collection
- ProcessProductImportBatchJob.php
- Illuminate\Database\Capsule\Manager
- ProcessProductDeleteBatchJob
- Illuminate\Database\Eloquent\Collection
- ProductDeleteBatchStatusServiceTest
- ProductImportBatchResource
- ProductImportItemProductLinkingTest.php
- Illuminate\Database\Eloquent\Relations\BelongsToMany
- Filament\Tables\Table
- ProductUpdateBatchStatusServiceTest
- SdkClientGuardTest.php
- ProductEditPersistenceService
- ProcessProductUpdateItemJob
- ProductExportItemsStatusEnum
- Shop
- ProcessProductUpdateBatchJob
- ProcessCatalogProductRestoreBatchJobTest.php
- ProcessProductImportBatchJobAutoBindShopIdTest.php
- ProductUpdateScopeService.php
- ProductResourceOptionsService.php
- StoppedProductImportTest
- ProductImportPayloadTranslationService
- ProductForm
- string_value
- ProductUpdateSheet
- ProductBackupRestoreService
- ProductUpdateLocalApplier
- Illuminate\Http\Client\Response
- ProductDeleteBatch
- ProcessProductExportItemJobFailureTest.php
- UserResource
- Throwable
- ProductExportRecoveryServiceTest
- ProductUpdateBatch
- ProcessProductShopBindingJobLoggingTest.php
- ProductExportQueueServiceTest
- ProcessProductImportBatchJobExcelFullCycleDuplicatesTest
- Brand
- .test_it_builds_export_payload_only_from_target_shop_scoped_categories_and_attributes
- ProductShopBindingQueueService.php
- ProductDeleteResource
- CreateProductUpdateBatch
- ProductRestoreBatchStatusServiceTest
- ProcessProductDeleteItemJob
- EditShop
- Filament\Forms\Components\DateTimePicker
- ApiTelegramMessageService
- Filament\Resources\Pages\ListRecords
- ProductUpdateQueueService
- ProcessProductUpdateBatchJobDocumentTest
- ProductDeleteQueueService
- ProcessProductImportBatchSeoUrlsLanguagesTest
- ProductBatchErrorAuditServiceTest.php
- AiTranslationHashCacheServicesTest.php
- RecoverStaleProductExportsCommand.php
- UserFactory.php
- integer_value
- UsersTable.php
- ProcessCatalogProductRestoreBatchJob
- ItemsFinishedWhileQueueingTest
- RetryFailedExportsDialog
- Filament\Schemas\Schema
- EditProduct
- CatalogProductActionsTest
- ProductExportRecoveryService.php
- PHPUnit\Framework\TestCase
- StoppedDocumentPreparationTest
- autoload-dev
- ProductSeoKeywordService
- ApiUpdateModeSchema
- ProductsTableLocalUpdateQueueTest
- .buildProductsPayloadFromSheetsRowBased
- helpers.php
- AiDbCachedTranslatorAbstract
- ProductImportActionsTest
- ProductUpdateDocumentReader
- ProductUpdateInstructionsBuilder
- ListProductUpdateBatches
- Filament\Actions\Action
- ProcessProductRestoreBatchJobTest
- CreateProductDelete
- .getShopLanguageOptions
- .parent
- ProductDeleteItemsStatusEnum
- NormalizesSeoSlug
- compilerOptions
- SdkClientGuardTest
- Attribute
- package.json
- CreateProductImportBatchGoogleSheetsAsyncTest
- {closure#11}
- ProductToAttribute
- CreateProductImportBatch
- .test_it_stops_update_flow_when_backup_request_fails
- OpaChirikPanelProvider.php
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
1. `Product` - 283 edges
2. `Shop` - 225 edges
3. `ProductUpdateItem` - 170 edges
4. `ProductImportItem` - 166 edges
5. `ProductShop` - 159 edges
6. `ProductImportBatch` - 157 edges
7. `ProductUpdateBatch` - 148 edges
8. `TestCase` - 134 edges
9. `ShopLanguage` - 125 edges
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

## Communities (211 total, 117 thin omitted)

### Community 0 - "CategoryDescription"
Cohesion: 0.09
Nodes (7): {closure#7}(), CategoryDescription, {closure#14}(), {closure#15}(), {closure#4}(), {closure#5}(), {closure#6}()

### Community 1 - "Illuminate\Support\Str"
Cohesion: 0.07
Nodes (9): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), AiTranslationCacheRelationTrait, {closure#1}(), DescriptionsTrait, SeoUrlRelationTrait (+1 more)

### Community 2 - "ProcessAttributeNameTranslationJob"
Cohesion: 0.12
Nodes (3): ProcessAttributeNameTranslationJob, ProcessCategoryNameTranslationJob, AiTranslationPromptBuilderService

### Community 3 - "CategoryResource"
Cohesion: 0.08
Nodes (7): CategoryResource, CreateCategory, {closure#5}(), {closure#6}(), ListCategories, CategoryForm, CategoryFormExternalCategoryIdTest

### Community 4 - "Illuminate\Support\Facades\DB"
Cohesion: 0.10
Nodes (5): {closure#1}(), ProcessProductRestoreBatchJob, ProcessProductShopBindingJob, ProcessProductTranslationJob, ProcessProductShopBindingJobTest

### Community 5 - "Illuminate\Database\Eloquent\Builder"
Cohesion: 0.03
Nodes (67): {closure#1}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#17}(), {closure#18}(), {closure#20}() (+59 more)

### Community 6 - "ProductShopBindingService"
Cohesion: 0.06
Nodes (6): CategoryProduct, {closure#1}(), {closure#11}(), {closure#4}(), {closure#8}(), ProductShopBindingService

### Community 7 - "Illuminate\Database\Eloquent\Relations\BelongsTo"
Cohesion: 0.04
Nodes (16): {closure#2}(), AttributeShop, BrandShop, CategoryShop, ManufacturerShop, {closure#1}(), {closure#13}(), {closure#16}() (+8 more)

### Community 8 - "ProductDeleteQueueServiceTest.php"
Cohesion: 0.10
Nodes (14): ProductDeleteBatchesStatusEnum, CANCELED, COMPLETED, FAILED, NEW, PARTIAL_FAILED, PROCESSING, {closure#2}() (+6 more)

### Community 9 - "ProductForm.php"
Cohesion: 0.05
Nodes (9): {closure#2}(), {closure#2}(), {closure#3}(), {closure#7}(), {closure#2}(), {closure#1}(), {closure#14}(), {closure#15}() (+1 more)

### Community 10 - "Manufacturer"
Cohesion: 0.08
Nodes (15): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+7 more)

### Community 11 - "ProductBackups"
Cohesion: 0.08
Nodes (5): ProductBackups, channel(), ProductBackupsRetentionTest, channel(), ProductBackupRestoreServiceUnusedSelectionTest

### Community 15 - "User"
Cohesion: 0.07
Nodes (8): {closure#1}(), User, DatabaseSeeder, AdminPagesRenderTest, BatchErrorLogDownloadTest, {closure#1}(), ViewProductImportBatchItemsPageTest, {closure#1}()

### Community 17 - "ProductUpdateBatchesStatusEnum"
Cohesion: 0.18
Nodes (8): ProductUpdateBatchesStatusEnum, CANCELED, COMPLETED, FAILED, NEW, PARTIAL_FAILED, PROCESSING, ProcessCatalogProductRestoreBatchJobTest

### Community 18 - "ProductImportItemsRelationManager"
Cohesion: 0.06
Nodes (14): {closure#40}(), {closure#41}(), {closure#42}(), {closure#43}(), {closure#44}(), {closure#45}(), {closure#49}(), {closure#81}() (+6 more)

### Community 19 - "ProductImportActionsTest.php"
Cohesion: 0.03
Nodes (40): ProductImportBatchesSourceTypeEnum, ADMIN_PANEL, CSV_FILE, EXCEL_FILE, GOOGLE_SHEET, ProductImportBatchesStatusEnum, CANCELED, COMPLETED (+32 more)

### Community 20 - "ProductUpdateItem"
Cohesion: 0.05
Nodes (33): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#14}(), {closure#16}(), {closure#17}(), {closure#18}() (+25 more)

### Community 21 - "Illuminate\Database\Eloquent\Model"
Cohesion: 0.07
Nodes (7): EditAttribute, EditBrand, EditCategory, EditManufacturer, EditProductDelete, EditPageTrait, UserGroupToShop

### Community 22 - "TestCase"
Cohesion: 0.03
Nodes (31): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), ExampleTest, OpaChirikPanelLoginPageLoadsTest, {closure#1}(), ProcessProductShopBindingUniqueDispatchTest (+23 more)

### Community 23 - "ProductDeleteItem"
Cohesion: 0.09
Nodes (18): {closure#1}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#3}() (+10 more)

### Community 24 - ".schema"
Cohesion: 0.02
Nodes (134): {closure#1}(), {closure#2}(), {closure#3}(), down(), up(), {closure#1}(), {closure#2}(), down() (+126 more)

### Community 25 - "Illuminate\Database\Schema\Blueprint"
Cohesion: 0.03
Nodes (133): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}(), {closure#1}() (+125 more)

### Community 26 - "Category"
Cohesion: 0.04
Nodes (20): CategoriesTable, {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}() (+12 more)

### Community 28 - "ProcessCatalogProductRestoreItemJob"
Cohesion: 0.09
Nodes (5): {closure#4}(), {closure#1}(), {closure#3}(), ProcessCatalogProductRestoreItemJob, ProcessCatalogProductRestoreItemJobTest

### Community 29 - "ProductsTableDeleteQueueTest.php"
Cohesion: 0.09
Nodes (3): channel(), ProductsTableDeleteQueueTest, setUser()

### Community 30 - "Illuminate\Support\Facades\Storage"
Cohesion: 0.05
Nodes (27): ProductDeleteBatchesSourceTypeEnum, ADMIN_PANEL, EXCEL_FILE, GOOGLE_SHEET, LOCAL_PRODUCTS, ProductUpdateBatchesSourceTypeEnum, CSV_FILE, EDIT_PRODUCT_API (+19 more)

### Community 31 - "ProductImportBatch"
Cohesion: 0.07
Nodes (20): {closure#1}(), {closure#2}(), {closure#2}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}() (+12 more)

### Community 32 - "HelpersTest"
Cohesion: 0.13
Nodes (8): {closure#1}(), {closure#2}(), clear_telephone(), parse_telephone(), string_to_array(), trim_strs_in_arr(), HelpersTest, run()

### Community 35 - "ProductShopBindingService.php"
Cohesion: 0.07
Nodes (14): SeoUrl, {closure#1}(), {closure#16}(), {closure#14}(), {closure#19}(), {closure#20}(), {closure#21}(), {closure#22}() (+6 more)

### Community 37 - "ProductShop"
Cohesion: 0.06
Nodes (13): {closure#43}(), {closure#65}(), {closure#72}(), {closure#13}(), {closure#20}(), {closure#52}(), ProductShop, {closure#2}() (+5 more)

### Community 39 - "ProductExportItem"
Cohesion: 0.11
Nodes (6): {closure#1}(), ProductExportItem, {closure#1}(), {closure#2}(), ProductExportBatchStatusService, {closure#3}()

### Community 40 - "ShopLanguage.php"
Cohesion: 0.18
Nodes (8): {closure#1}(), {closure#10}(), {closure#2}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#8}(), {closure#9}()

### Community 41 - "ShopLanguage"
Cohesion: 0.05
Nodes (9): AttributeDescription, BrandDescription, ManufacturerDescription, ShopLanguage, {closure#13}(), {closure#14}(), {closure#15}(), CatalogEntityShopScopedDuplicationTest (+1 more)

### Community 42 - "InteractsWithShopApiTest.php"
Cohesion: 0.16
Nodes (8): {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), dateTime(), InteractsWithShopApiTest, isOpenCart(), send()

### Community 43 - "ProcessProductRestoreBatchJobTest.php"
Cohesion: 0.11
Nodes (13): channel(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#2}(), {closure#3}(), {closure#4}() (+5 more)

### Community 44 - "InteractsWithShopApi"
Cohesion: 0.16
Nodes (3): {closure#1}(), InteractsWithShopApi, validate_url()

### Community 45 - "ProductUpdateItemsStatusEnum"
Cohesion: 0.22
Nodes (7): ProductUpdateItemsStatusEnum, FAILED, NEW, NORMALIZED, NOT_QUEUED, PROCESSING, SUCCESSED

### Community 46 - "Product"
Cohesion: 0.11
Nodes (12): {closure#10}(), {closure#11}(), {closure#12}(), {closure#42}(), {closure#44}(), {closure#45}(), {closure#46}(), {closure#8}() (+4 more)

### Community 50 - "ProductImportItem"
Cohesion: 0.04
Nodes (29): {closure#10}(), {closure#11}(), {closure#12}(), {closure#14}(), {closure#22}(), {closure#24}(), {closure#31}(), {closure#33}() (+21 more)

### Community 51 - "Illuminate\Support\Collection"
Cohesion: 0.15
Nodes (18): AttributeForm, {closure#20}(), {closure#59}(), {closure#62}(), {closure#64}(), {closure#66}(), {closure#20}(), {closure#22}() (+10 more)

### Community 52 - "ProcessProductImportBatchJob.php"
Cohesion: 0.08
Nodes (7): ProductImportAttributePairsException, {closure#1}(), {closure#10}(), {closure#23}(), {closure#24}(), {closure#5}(), {closure#9}()

### Community 56 - "Illuminate\Database\Eloquent\Collection"
Cohesion: 0.07
Nodes (6): {closure#48}(), {closure#50}(), {closure#52}(), {closure#54}(), {closure#56}(), ProductsTable

### Community 58 - "ProductImportBatchResource"
Cohesion: 0.07
Nodes (7): DownloadBatchErrorLogAction, ViewProductDeleteBatch, ViewProductImportBatch, ProductImportBatchResource, ViewProductUpdateBatch, ProductUpdateBatchResource, ProductUpdateBatchesTable

### Community 62 - "Filament\Tables\Table"
Cohesion: 0.07
Nodes (11): AdminNavigationGroupEnum, Catalog, ProductManagement, Shops, Users, BrandResource, ManufacturerResource, ProductResource (+3 more)

### Community 64 - "SdkClientGuardTest.php"
Cohesion: 0.13
Nodes (4): OpenAiRateLimiterService, {closure#1}(), {closure#2}(), {closure#3}()

### Community 66 - "ProcessProductUpdateItemJob"
Cohesion: 0.08
Nodes (5): {closure#2}(), {closure#4}(), ProcessProductUpdateItemJob, normalize_array_payload(), ProcessProductUpdateItemJobTest

### Community 67 - "ProductExportItemsStatusEnum"
Cohesion: 0.14
Nodes (8): ProductExportItemsStatusEnum, EXPORTED, FAILED, NORMALIZED, PARTIAL_FAILED, PROCESSING, QUEUED, ProcessProductExportItemJobFailureTest

### Community 68 - "Shop"
Cohesion: 0.13
Nodes (4): {closure#49}(), {closure#27}(), Shop, ProductShopReadModelTest

### Community 70 - "ProcessCatalogProductRestoreBatchJobTest.php"
Cohesion: 0.11
Nodes (11): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#2}() (+3 more)

### Community 72 - "ProductUpdateScopeService.php"
Cohesion: 0.22
Nodes (5): {closure#1}(), {closure#2}(), {closure#4}(), {closure#5}(), ProductUpdateScopeService

### Community 73 - "ProductResourceOptionsService.php"
Cohesion: 0.05
Nodes (10): {closure#1}(), {closure#11}(), {closure#19}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#7}() (+2 more)

### Community 77 - "string_value"
Cohesion: 0.13
Nodes (8): {closure#21}(), {closure#1}(), {closure#3}(), {closure#5}(), {closure#7}(), {closure#8}(), string_value(), {closure#4}()

### Community 83 - "Illuminate\Http\Client\Response"
Cohesion: 0.21
Nodes (7): {closure#4}(), {closure#1}(), {closure#2}(), {closure#2}(), {closure#4}(), {closure#5}(), {closure#6}()

### Community 84 - "ProductDeleteBatch"
Cohesion: 0.11
Nodes (10): {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#8}(), {closure#9}(), ProductDeleteBatch, {closure#1}() (+2 more)

### Community 85 - "ProcessProductExportItemJobFailureTest.php"
Cohesion: 0.03
Nodes (68): {closure#1}(), {closure#2}(), {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#2}() (+60 more)

### Community 86 - "UserResource"
Cohesion: 0.14
Nodes (3): CreateUser, EditUser, UserResource

### Community 87 - "Throwable"
Cohesion: 0.14
Nodes (3): ProductBatchErrorAuditService, ProductRestoreBatchStatusService, ProductUpdateBatchStatusService

### Community 89 - "ProductUpdateBatch"
Cohesion: 0.08
Nodes (18): {closure#2}(), {closure#11}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}() (+10 more)

### Community 93 - "Brand"
Cohesion: 0.06
Nodes (17): BrandsTable, {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#3}(), {closure#4}(), {closure#5}() (+9 more)

### Community 96 - "ProductDeleteResource"
Cohesion: 0.13
Nodes (5): ProductDeleteResource, ProductDeleteForm, {closure#6}(), {closure#7}(), ProductDeletesTable

### Community 103 - "Filament\Resources\Pages\ListRecords"
Cohesion: 0.06
Nodes (8): AttributeResource, ListAttributes, ListBrands, ListManufacturers, ListProductDeletes, ListProductImportBatches, ListShops, ListUsers

### Community 104 - "ProductUpdateQueueService"
Cohesion: 0.10
Nodes (17): ProductUpdateQueueService, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}() (+9 more)

### Community 106 - "ProductDeleteQueueService"
Cohesion: 0.11
Nodes (10): ProductDeleteBatchStatusService, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), ProductDeleteQueueService, NormalizesProductServiceInput, {closure#10}() (+2 more)

### Community 108 - "ProductBatchErrorAuditServiceTest.php"
Cohesion: 0.14
Nodes (4): {closure#1}(), {closure#2}(), {closure#3}(), ProductBatchErrorAuditServiceTest

### Community 109 - "AiTranslationHashCacheServicesTest.php"
Cohesion: 0.11
Nodes (3): {closure#1}(), AiTranslationCache, AiTranslationHashCacheServicesTest

### Community 113 - "UsersTable.php"
Cohesion: 0.10
Nodes (10): ShopLanguagesTable, ShopsTable, BooleanFilterTrait, FieldOptionResolverTrait, BooleanTableTrait, CommonTextTableTrait, DateTableTrait, ImageTableTrait (+2 more)

### Community 114 - "ProcessCatalogProductRestoreBatchJob"
Cohesion: 0.09
Nodes (10): ProcessCatalogProductRestoreBatchJob, {closure#2}(), {closure#5}(), ProductRestoreQueueService, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}() (+2 more)

### Community 116 - "RetryFailedExportsDialog"
Cohesion: 0.22
Nodes (4): RetryFailedExportsDialog, {closure#56}(), {closure#67}(), {closure#23}()

### Community 117 - "Filament\Schemas\Schema"
Cohesion: 0.07
Nodes (11): BrandForm, ManufacturerForm, ProductImportBatchForm, ProductUpdateBatchForm, ShopLanguageForm, ShopLanguagesRelationManager, ShopForm, CommonTextFormTrait (+3 more)

### Community 118 - "EditProduct"
Cohesion: 0.15
Nodes (4): {closure#3}(), EditProduct, EditProductApiSaveSanitizationTest, EditProductImmutableFieldsTest

### Community 119 - "CatalogProductActionsTest"
Cohesion: 0.15
Nodes (3): CreateProduct, ProductTranslationDispatchTest, CatalogProductActionsTest

### Community 120 - "ProductExportRecoveryService.php"
Cohesion: 0.31
Nodes (3): {closure#1}(), {closure#2}(), ProductExportRecoveryService

### Community 121 - "PHPUnit\Framework\TestCase"
Cohesion: 0.27
Nodes (3): ProductFormImmutableFieldsTest, ExampleTest, ProductUpdateItemsNoInlineEditTest

### Community 124 - "autoload-dev"
Cohesion: 0.67
Nodes (3): autoload-dev, psr-4, Tests\\

### Community 129 - "helpers.php"
Cohesion: 0.08
Nodes (20): {closure#13}(), {closure#14}(), {closure#26}(), decode_html_entities(), escape_special_html(), from_json(), get_now_date(), json_decode_throw() (+12 more)

### Community 130 - "AiDbCachedTranslatorAbstract"
Cohesion: 0.05
Nodes (15): AiDbCachedTranslatorAbstract, OpenAiTranslatorService, AiTranslationService, AttributeDescriptionAiTranslatorService, AttributeNameAiTranslatorService, BrandDescriptionAiTranslatorService, BrandNameAiTranslatorService, CategoryDescriptionAiTranslatorService (+7 more)

### Community 139 - ".parent"
Cohesion: 0.13
Nodes (3): ProductFormSeoTabsFallbackTest, ProcessProductImportBatchJobCategoryTreeTest, ProductExportItemBatchableCompatibilityTest

### Community 140 - "ProductDeleteItemsStatusEnum"
Cohesion: 0.21
Nodes (6): ProductDeleteItemsStatusEnum, DELETED, FAILED, NEW, PROCESSING, ProductDeleteQueueServiceTest

### Community 143 - "NormalizesSeoSlug"
Cohesion: 0.14
Nodes (7): HasCyrillicTransliterationMaps, NormalizesSeoSlug, DefaultSeoSlugService, DeSeoSlugService, EnSeoSlugService, RuSeoSlugService, UaSeoSlugService

### Community 146 - "compilerOptions"
Cohesion: 0.07
Nodes (29): compilerOptions, allowImportingTsExtensions, allowJs, allowSyntheticDefaultImports, baseUrl, declaration, downlevelIteration, esModuleInterop (+21 more)

### Community 148 - "Attribute"
Cohesion: 0.05
Nodes (18): AttributesTable, {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#3}(), {closure#4}(), {closure#5}() (+10 more)

### Community 149 - "package.json"
Cohesion: 0.07
Nodes (27): author, email, name, devDependencies, concurrently, laravel-vite-plugin, tailwindcss, @tailwindcss/vite (+19 more)

### Community 155 - "ProductToAttribute"
Cohesion: 0.03
Nodes (27): ProductDescription, ProductDiscount, ProductImage, ProductSpecial, ProductToAttribute, {closure#1}(), {closure#2}(), {closure#3}() (+19 more)

### Community 199 - "OpaChirikPanelProvider.php"
Cohesion: 0.06
Nodes (7): LogFilamentErrors, SetDefaultLocalePrefix, OpaChirikPanelProvider, get_allowed_locales(), {closure#1}(), {closure#2}(), {closure#3}()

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
Cohesion: 0.18
Nodes (4): AppServiceProvider, {closure#1}(), {closure#3}(), AppServiceProviderTest

### Community 249 - "psr-4"
Cohesion: 0.33
Nodes (6): autoload, files, psr-4, App\\, Database\\Factories\\, Database\\Seeders\\

## Knowledge Gaps
- **76 isolated node(s):** `EXCEL_FILE`, `GOOGLE_SHEET`, `ADMIN_PANEL`, `LOCAL_PRODUCTS`, `NEW` (+71 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 1170 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **117 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Product` connect `Product` to `CategoryDescription`, `Illuminate\Support\Str`, `ProcessAttributeNameTranslationJob`, `Illuminate\Support\Facades\DB`, `Illuminate\Database\Eloquent\Builder`, `ProductShopBindingService`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `ProductDeleteQueueServiceTest.php`, `ProductForm.php`, `ProductBackups`, `ProductUpdateDeleteActionsTest`, `ProductImportItemsRestoreFromBackupTest.php`, `ProductEditStateBuilderService`, `ProductUpdateBatchesStatusEnum`, `ProductImportItemsRelationManager`, `ProductImportActionsTest.php`, `ProductUpdateItem`, `Illuminate\Database\Eloquent\Model`, `TestCase`, `.schema`, `Illuminate\Database\Schema\Blueprint`, `Category`, `Illuminate\Database\Eloquent\Relations\HasMany`, `ProcessCatalogProductRestoreItemJob`, `ProductsTableDeleteQueueTest.php`, `Illuminate\Support\Facades\Storage`, `ProductUpdateCatalogEntityResolver`, `ProcessProductExportItemJob`, `ProductShopBindingService.php`, `ProductUpdateProductResolver`, `ProductShop`, `ProcessProductDeleteBatchJobDocumentTest`, `ShopLanguage`, `ProcessProductRestoreBatchJobTest.php`, `ProductUpdateItemsStatusEnum`, `ProductBatchJobsErrorAuditTest`, `ProductImportItem`, `ProcessProductImportBatchJob.php`, `Illuminate\Database\Capsule\Manager`, `ProductSearchTablesTest.php`, `Illuminate\Database\Eloquent\Collection`, `ProductImportItemProductLinkingTest.php`, `Illuminate\Database\Eloquent\Relations\BelongsToMany`, `Filament\Tables\Table`, `ProductEditPersistenceService`, `ProcessProductUpdateItemJob`, `ProductExportItemsStatusEnum`, `Shop`, `ProcessCatalogProductRestoreBatchJobTest.php`, `StoppedProductImportTest`, `ProductForm`, `string_value`, `ProductBackupRestoreService`, `ProductUpdateLocalApplier`, `ProductShopBindingServiceAttributeTranslationTest.php`, `ProcessProductExportItemJobFailureTest.php`, `ProductUpdateBatch`, `ProcessProductImportBatchJobExcelFullCycleDuplicatesTest`, `.test_it_builds_export_payload_only_from_target_shop_scoped_categories_and_attributes`, `ProcessProductDeleteItemJob`, `ProductUpdateQueueService`, `ProcessProductUpdateBatchJobDocumentTest`, `ProcessProductImportBatchSeoUrlsLanguagesTest`, `AiTranslationHashCacheServicesTest.php`, `ProcessCatalogProductRestoreBatchJob`, `ItemsFinishedWhileQueueingTest`, `EditProduct`, `CatalogProductActionsTest`, `ProductExportItem.php`, `ProductsTableLocalUpdateQueueTest`, `.buildProductsPayloadFromSheetsRowBased`, `AiDbCachedTranslatorAbstract`, `ProductImportActionsTest`, `ProductUpdateInstructionsBuilder`, `Filament\Actions\Action`, `ProcessProductRestoreBatchJobTest`, `Attribute`, `ProductToAttribute`, `.test_it_stops_update_flow_when_backup_request_fails`?**
  _High betweenness centrality (0.112) - this node is a cross-community bridge._
- **What connects `EXCEL_FILE`, `GOOGLE_SHEET`, `ADMIN_PANEL` to the rest of the system?**
  _76 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `CategoryDescription` be split into smaller, more focused modules?**
  _Cohesion score 0.08666666666666667 - nodes in this community are weakly interconnected._
- **Why does `Shop` connect `Shop` to `Illuminate\Support\Str`, `ProductImportActionsTest`, `Illuminate\Support\Facades\DB`, `Illuminate\Database\Eloquent\Builder`, `ProductShopBindingService`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `ProductForm.php`, `Manufacturer`, `ProductUpdateDeleteActionsTest`, `User`, `ProductUpdateBatchesStatusEnum`, `ProductImportItemsRelationManager`, `ProductImportActionsTest.php`, `Attribute`, `ProductUpdateItem`, `Illuminate\Database\Eloquent\Model`, `ProductDeleteItem`, `TestCase`, `Illuminate\Database\Schema\Blueprint`, `Category`, `{closure#11}`, `ProcessCatalogProductRestoreItemJob`, `Illuminate\Database\Eloquent\Relations\HasMany`, `Illuminate\Support\Facades\Storage`, `ProductImportBatch`, `ProcessProductExportItemJob`, `ProductShopBindingService.php`, `ProductShop`, `ProcessProductDeleteBatchJobDocumentTest`, `ShopLanguage`, `InteractsWithShopApiTest.php`, `.test_it_stops_update_flow_when_backup_request_fails`, `InteractsWithShopApi`, `ProductImportItem`, `ProcessProductImportBatchJob.php`, `Illuminate\Database\Eloquent\Relations\BelongsToMany`, `Filament\Tables\Table`, `ProcessProductUpdateItemJob`, `ProductExportItemsStatusEnum`, `ProcessCatalogProductRestoreBatchJobTest.php`, `StoppedProductImportTest`, `ProductForm`, `string_value`, `CatalogEntityShopScopedDuplicationTest.php`, `ProductShopBindingServiceAttributeTranslationTest.php`, `ProcessProductExportItemJobFailureTest.php`, `ProductUpdateBatch`, `Brand`, `.test_it_builds_export_payload_only_from_target_shop_scoped_categories_and_attributes`, `ProcessProductDeleteItemJob`, `ProductUpdateQueueService`, `ProcessProductUpdateBatchJobDocumentTest`, `ItemsFinishedWhileQueueingTest`, `Filament\Schemas\Schema`, `CatalogProductActionsTest`?**
  _High betweenness centrality (0.098) - this node is a cross-community bridge._
- **Should `Illuminate\Support\Str` be split into smaller, more focused modules?**
  _Cohesion score 0.0707070707070707 - nodes in this community are weakly interconnected._
- **Why does `TestCase` connect `TestCase` to `CategoryResource`, `ProductImportActionsTest`, `ProcessProductRestoreBatchJobTest`, `ProductDeleteQueueServiceTest.php`, `.parent`, `ProductUpdateDeleteActionsTest`, `ProductDeleteItemsStatusEnum`, `User`, `ProductUpdateBatchesStatusEnum`, `ProductImportActionsTest.php`, `Attribute`, `ProductUpdateItem`, `SdkClientGuardTest`, `CreateProductImportBatchGoogleSheetsAsyncTest`, `Illuminate\Database\Schema\Blueprint`, `Category`, `.schema`, `ProcessCatalogProductRestoreItemJob`, `Illuminate\Support\Facades\Storage`, `ProductImportBatch`, `HelpersTest`, `ProductUpdateCatalogEntityResolver`, `ProductShop`, `ProcessProductDeleteBatchJobDocumentTest`, `InteractsWithShopApiTest.php`, `ProcessProductRestoreBatchJobTest.php`, `.test_it_stops_update_flow_when_backup_request_fails`, `ProductBatchJobsErrorAuditTest`, `ProductDeleteBatchStatusServiceTest`, `ProductUpdateBatchStatusServiceTest`, `SdkClientGuardTest.php`, `ProcessProductUpdateItemJob`, `ProductExportItemsStatusEnum`, `Shop`, `ProcessCatalogProductRestoreBatchJobTest.php`, `StoppedProductImportTest`, `ProcessProductExportItemJobFailureTest.php`, `ProductExportRecoveryServiceTest`, `ProcessProductShopBindingJobLoggingTest.php`, `ProcessProductImportBatchJobGoogleSheetsAsyncExportTest`, `ProcessProductImportBatchJobExcelFullCycleDuplicatesTest`, `ProductExportQueueServiceTest`, `.test_it_builds_export_payload_only_from_target_shop_scoped_categories_and_attributes`, `ProductRestoreBatchStatusServiceTest`, `ProcessProductDeleteItemJob`, `ProductUpdateQueueService`, `ProcessProductUpdateBatchJobDocumentTest`, `ProcessProductImportBatchSeoUrlsLanguagesTest`, `ProductBatchErrorAuditServiceTest.php`, `ProcessCatalogProductRestoreBatchJob`, `ItemsFinishedWhileQueueingTest`, `CatalogProductActionsTest`, `AppServiceProvider.php`, `StoppedDocumentPreparationTest`?**
  _High betweenness centrality (0.087) - this node is a cross-community bridge._
- **Should `ProcessAttributeNameTranslationJob` be split into smaller, more focused modules?**
  _Cohesion score 0.12380952380952381 - nodes in this community are weakly interconnected._