# Graph Report - finish-stopped-product-jobs  (2026-12-27)

## Corpus Check
- 409 files · ~161,077 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 35 file(s) not represented in the graph (top: (none) 19, .xml 9, .neon 5)

## Summary
- 4538 nodes · 12011 edges · 221 communities (98 shown, 123 thin omitted)
- Extraction: 96% EXTRACTED · 4% INFERRED · 0% AMBIGUOUS · INFERRED: 495 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `226c2a97`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- CategoryDescription
- Illuminate\Database\Eloquent\Model
- Illuminate\Support\Arr
- CategoryResource
- RuntimeException
- Illuminate\Database\Eloquent\Builder
- ProductShopBindingService
- Illuminate\Database\Eloquent\Relations\BelongsTo
- ProductDeleteQueueServiceTest.php
- ProductForm.php
- Manufacturer
- ProductBackups
- ProductUpdateDeleteActionsTest
- ProductEditStateBuilderService
- ProductImportItemsRelationManager.php
- ProductUpdateBatchesStatusEnum
- ProductImportItemsRelationManager
- ProductImportActionsTest.php
- ProductUpdateItem
- EditProduct.php
- TestCase
- ProductDeleteItem
- .schema
- Illuminate\Database\Schema\Blueprint
- Category
- ProductImportItem
- ProcessCatalogProductRestoreItemJob
- ProductsTableDeleteQueueTest.php
- User
- ProductImportBatch
- HelpersTest
- ProductUpdateCatalogEntityResolver
- ProcessProductExportItemJob
- ProductImportItemProductLinkingTest.php
- ProductUpdateProductResolver
- ProductShop
- ProcessProductDeleteBatchJobDocumentTest
- ProductExportItem
- ShopLanguage.php
- ShopLanguage
- InteractsWithShopApiTest.php
- ProductUpdateQueueServiceTest.php
- InteractsWithShopApi
- ProductUpdateItemsStatusEnum
- Product
- ProductExportQueueService
- ProductBatchJobsErrorAuditTest
- ProcessProductImportBatchJob
- ManufacturersTable.php
- Illuminate\Database\Eloquent\Collection
- ProcessProductImportBatchJob.php
- PHPUnit\Framework\TestCase
- ProcessProductDeleteBatchJob
- ProductsTable
- CatalogReferenceResourcesTest
- ProductUpdateBatchResource
- ProductBackupRestoreService
- ProductUpdateQueueService
- TotalModelItemsResourceTrait
- EditProductPageTest
- SdkClientGuardTest.php
- ProductEditPersistenceService
- ProcessProductUpdateItemJob
- ProductExportItemsStatusEnum
- Shop
- ProcessCatalogProductRestoreBatchJobTest.php
- ProductShopBindingQueueService.php
- CreateProduct
- ProductResourceOptionsService.php
- StoppedProductImportTest
- FakeAiTranslationService
- ProductForm
- string_value
- ModelReadMethodsTest
- ProductUpdateSheet
- .parent
- ProductUpdateLocalApplier
- Illuminate\Http\Client\Response
- ProductDeleteBatch
- ProcessProductExportItemJobFailureTest.php
- UserResource.php
- Throwable
- ProductExportRecoveryServiceTest.php
- ProcessCatalogProductRestoreItemJobTest
- ProcessProductShopBindingJob
- AdminPagesRenderTest
- ProcessProductImportBatchJobExcelFullCycleDuplicatesTest
- Brand
- .test_it_builds_export_payload_only_from_target_shop_scoped_categories_and_attributes
- BrandResource
- ProductImportBatchResource
- ProcessProductUpdateBatchJob
- ProductRestoreBatchStatusServiceTest
- ProcessProductDeleteItemJob
- ProductExportQueueServiceTest
- Filament\Forms\Components\DateTimePicker
- ApiTelegramMessageService
- ProductDeleteResource
- ProductUpdateBatch
- ProcessProductUpdateBatchJobDocumentTest
- Illuminate\Support\Collection
- ProcessProductImportBatchSeoUrlsLanguagesTest
- ProductBatchErrorAuditServiceTest.php
- AiTranslationHashCacheServicesTest.php
- ProductExportRecoveryService.php
- UserFactory.php
- integer_value
- UsersTable.php
- ProcessCatalogProductRestoreBatchJob
- ProductDeleteBatchesStatusEnum
- RetryFailedExportsDialog
- Filament\Schemas\Schema
- EditProduct
- CatalogProductActionsTest
- ProductImportPayloadTranslationService
- ProductTranslationDispatchTest
- StoppedDocumentPreparationTest
- BatchErrorLogDownloadTest
- autoload-dev
- ProductExportQueueServiceTest.php
- Filament\Tables\Table
- ProductsTableLocalUpdateQueueTest.php
- .buildProductsPayloadFromSheetsRowBased
- helpers.php
- AiDbCachedTranslatorAbstract
- ProductImportActionsTest
- ProductUpdateDocumentReader
- AttributeDescription
- ListProductUpdateBatches
- CreateProductDelete
- Category.php
- ProductUpdateBackupSnapshot.php
- ProductImportItemProductLinkingTest
- ProcessProductImportBatchJobAutoBindShopIdTest
- ProductDeleteQueueServiceTest
- ProductUpdateInstructionsBuilder
- SingleProductExportToShopOneLiveTest.php
- NormalizesSeoSlug
- ProductImportItemsDeleteVisibilityTest
- .getShopLanguages
- compilerOptions
- ProductBackupRestoreServiceUnusedSelectionTest
- Attribute
- package.json
- CategoryAttributeDeletionCascadeTest
- .getShopLanguageOptions
- CreateProductImportBatchGoogleSheetsAsyncTest
- .getManufacturerOptionsByScope
- {closure#11}
- ProductShopBindingService.php
- .getBrandOptionsByScope
- ProcessProductRestoreBatchJobTest
- .test_it_stops_update_flow_when_backup_request_fails
- CreateProductImportBatch
- OpaChirikPanelProvider.php
- Longman\TelegramBot\Entities\Update
- ManufacturerResource.php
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
1. `Product` - 277 edges
2. `Shop` - 222 edges
3. `ProductImportItem` - 159 edges
4. `ProductShop` - 157 edges
5. `ProductImportBatch` - 155 edges
6. `ProductUpdateItem` - 147 edges
7. `TestCase` - 128 edges
8. `ProductUpdateBatch` - 126 edges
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

## Communities (221 total, 123 thin omitted)

### Community 0 - "CategoryDescription"
Cohesion: 0.05
Nodes (14): {closure#7}(), CategoryDescription, {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#17}(), {closure#18}() (+6 more)

### Community 1 - "Illuminate\Database\Eloquent\Model"
Cohesion: 0.09
Nodes (6): {closure#1}(), AiTranslationCacheRelationTrait, {closure#1}(), DescriptionsTrait, SeoUrlRelationTrait, AiPromptHasherService

### Community 2 - "Illuminate\Support\Arr"
Cohesion: 0.11
Nodes (4): CreateCategory, CreateShopLanguage, EditShopLanguage, CommonTrait

### Community 3 - "CategoryResource"
Cohesion: 0.11
Nodes (4): CategoryResource, {closure#5}(), {closure#6}(), ListCategories

### Community 4 - "RuntimeException"
Cohesion: 0.12
Nodes (7): ProcessAttributeNameTranslationJob, {closure#1}(), ProcessCategoryNameTranslationJob, ProcessProductRestoreBatchJob, ProcessProductTranslationJob, ProductPayloadBuilderService, ProductRestoreBatchStatusService

### Community 5 - "Illuminate\Database\Eloquent\Builder"
Cohesion: 0.05
Nodes (45): {closure#1}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#17}(), {closure#18}(), {closure#20}(), {closure#21}() (+37 more)

### Community 6 - "ProductShopBindingService"
Cohesion: 0.08
Nodes (3): {closure#11}(), {closure#4}(), ProductShopBindingService

### Community 7 - "Illuminate\Database\Eloquent\Relations\BelongsTo"
Cohesion: 0.04
Nodes (10): {closure#2}(), AttributeShop, BrandShop, {closure#1}(), CategoryShop, ManufacturerShop, {closure#1}(), {closure#1}() (+2 more)

### Community 8 - "ProductDeleteQueueServiceTest.php"
Cohesion: 0.11
Nodes (12): ProductDeleteItemsStatusEnum, DELETED, FAILED, NEW, PROCESSING, {closure#2}(), {closure#1}(), {closure#2}() (+4 more)

### Community 9 - "ProductForm.php"
Cohesion: 0.04
Nodes (9): {closure#2}(), {closure#2}(), {closure#3}(), {closure#7}(), {closure#2}(), {closure#1}(), {closure#14}(), {closure#15}() (+1 more)

### Community 10 - "Manufacturer"
Cohesion: 0.06
Nodes (6): BrandDescription, {closure#1}(), {closure#2}(), Manufacturer, ManufacturerDescription, CatalogEntityShopScopedDuplicationTest

### Community 11 - "ProductBackups"
Cohesion: 0.08
Nodes (5): ProductBackups, channel(), ProductImportItemsRestoreFromBackupTest, channel(), ProductBackupsRetentionTest

### Community 16 - "ProductImportItemsRelationManager.php"
Cohesion: 0.04
Nodes (19): {closure#1}(), {closure#23}(), {closure#24}(), {closure#61}(), {closure#63}(), {closure#65}(), {closure#68}(), {closure#69}() (+11 more)

### Community 17 - "ProductUpdateBatchesStatusEnum"
Cohesion: 0.21
Nodes (8): ProductUpdateBatchesStatusEnum, CANCELED, COMPLETED, FAILED, NEW, PARTIAL_FAILED, PROCESSING, ProcessCatalogProductRestoreBatchJobTest

### Community 18 - "ProductImportItemsRelationManager"
Cohesion: 0.09
Nodes (9): {closure#36}(), {closure#43}(), {closure#44}(), {closure#47}(), {closure#49}(), {closure#81}(), {closure#87}(), ProductImportItemsRelationManager (+1 more)

### Community 19 - "ProductImportActionsTest.php"
Cohesion: 0.04
Nodes (39): ProductImportBatchesSourceTypeEnum, ADMIN_PANEL, CSV_FILE, EXCEL_FILE, GOOGLE_SHEET, ProductImportBatchesStatusEnum, CANCELED, COMPLETED (+31 more)

### Community 20 - "ProductUpdateItem"
Cohesion: 0.05
Nodes (39): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#14}(), {closure#16}(), {closure#17}(), {closure#18}() (+31 more)

### Community 21 - "EditProduct.php"
Cohesion: 0.08
Nodes (6): EditAttribute, EditBrand, EditCategory, EditManufacturer, EditProductDelete, EditPageTrait

### Community 22 - "TestCase"
Cohesion: 0.04
Nodes (20): ExampleTest, OpaChirikPanelLoginPageLoadsTest, {closure#1}(), ProductBackupsMigrationTest, {closure#1}(), ViewProductImportBatchItemsPageTest, ProductEditStateBuilderServiceTest, TestCase (+12 more)

### Community 23 - "ProductDeleteItem"
Cohesion: 0.13
Nodes (14): {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+6 more)

### Community 24 - ".schema"
Cohesion: 0.02
Nodes (137): {closure#1}(), {closure#2}(), {closure#3}(), down(), up(), {closure#1}(), {closure#2}(), down() (+129 more)

### Community 25 - "Illuminate\Database\Schema\Blueprint"
Cohesion: 0.02
Nodes (146): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}(), {closure#1}() (+138 more)

### Community 26 - "Category"
Cohesion: 0.05
Nodes (22): CategoriesTable, {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}() (+14 more)

### Community 27 - "ProductImportItem"
Cohesion: 0.08
Nodes (21): {closure#10}(), {closure#11}(), {closure#12}(), {closure#14}(), {closure#22}(), {closure#31}(), {closure#33}(), {closure#34}() (+13 more)

### Community 28 - "ProcessCatalogProductRestoreItemJob"
Cohesion: 0.12
Nodes (3): {closure#4}(), {closure#1}(), ProcessCatalogProductRestoreItemJob

### Community 29 - "ProductsTableDeleteQueueTest.php"
Cohesion: 0.09
Nodes (3): channel(), ProductsTableDeleteQueueTest, setUser()

### Community 30 - "User"
Cohesion: 0.05
Nodes (19): ProductDeleteBatchesSourceTypeEnum, ADMIN_PANEL, EXCEL_FILE, GOOGLE_SHEET, LOCAL_PRODUCTS, ProductUpdateBatchesSourceTypeEnum, CSV_FILE, EDIT_PRODUCT_API (+11 more)

### Community 31 - "ProductImportBatch"
Cohesion: 0.08
Nodes (17): {closure#2}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}() (+9 more)

### Community 32 - "HelpersTest"
Cohesion: 0.14
Nodes (8): {closure#1}(), {closure#2}(), clear_telephone(), parse_telephone(), string_to_array(), trim_strs_in_arr(), HelpersTest, run()

### Community 37 - "ProductShop"
Cohesion: 0.09
Nodes (7): {closure#65}(), {closure#72}(), {closure#13}(), {closure#20}(), {closure#52}(), ProductShop, ProductTableActionService

### Community 39 - "ProductExportItem"
Cohesion: 0.08
Nodes (10): {closure#1}(), ProductExportItem, {closure#1}(), {closure#2}(), ProductExportBatchStatusService, {closure#2}(), {closure#3}(), {closure#4}() (+2 more)

### Community 40 - "ShopLanguage.php"
Cohesion: 0.15
Nodes (8): {closure#1}(), {closure#10}(), {closure#2}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#8}(), {closure#9}()

### Community 41 - "ShopLanguage"
Cohesion: 0.10
Nodes (10): ProductDescription, ShopLanguage, {closure#1}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#19}(), {closure#26}() (+2 more)

### Community 42 - "InteractsWithShopApiTest.php"
Cohesion: 0.16
Nodes (8): {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), dateTime(), InteractsWithShopApiTest, isOpenCart(), send()

### Community 43 - "ProductUpdateQueueServiceTest.php"
Cohesion: 0.20
Nodes (9): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}(), {closure#8}() (+1 more)

### Community 44 - "InteractsWithShopApi"
Cohesion: 0.16
Nodes (3): {closure#1}(), InteractsWithShopApi, validate_url()

### Community 45 - "ProductUpdateItemsStatusEnum"
Cohesion: 0.22
Nodes (7): ProductUpdateItemsStatusEnum, FAILED, NEW, NORMALIZED, NOT_QUEUED, PROCESSING, SUCCESSED

### Community 46 - "Product"
Cohesion: 0.12
Nodes (14): {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#4}(), {closure#42}(), {closure#44}(), {closure#45}() (+6 more)

### Community 50 - "ManufacturersTable.php"
Cohesion: 0.11
Nodes (11): {closure#1}(), {closure#10}(), {closure#11}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}() (+3 more)

### Community 51 - "Illuminate\Database\Eloquent\Collection"
Cohesion: 0.09
Nodes (19): AttributeForm, {closure#12}(), {closure#20}(), {closure#12}(), {closure#41}(), {closure#43}(), {closure#50}(), {closure#52}() (+11 more)

### Community 52 - "ProcessProductImportBatchJob.php"
Cohesion: 0.08
Nodes (7): ProductImportAttributePairsException, {closure#1}(), {closure#10}(), {closure#23}(), {closure#24}(), {closure#5}(), {closure#9}()

### Community 53 - "PHPUnit\Framework\TestCase"
Cohesion: 0.07
Nodes (4): ProductFormImmutableFieldsTest, ExampleTest, ProductUpdateItemsNoInlineEditTest, ProductExportItemBatchableCompatibilityTest

### Community 57 - "CatalogReferenceResourcesTest"
Cohesion: 0.11
Nodes (3): CategoryForm, CategoryFormExternalCategoryIdTest, CatalogReferenceResourcesTest

### Community 58 - "ProductUpdateBatchResource"
Cohesion: 0.07
Nodes (10): DownloadBatchErrorLogAction, ViewProductDeleteBatch, ViewProductImportBatch, {closure#7}(), ViewProductUpdateBatch, ProductUpdateBatchResource, ProductUpdateBatchForm, {closure#7}() (+2 more)

### Community 62 - "TotalModelItemsResourceTrait"
Cohesion: 0.06
Nodes (11): AttributeResource, ListAttributes, ListProducts, ProductResource, ListShopLanguages, ShopLanguageResource, CreateShop, EditShop (+3 more)

### Community 64 - "SdkClientGuardTest.php"
Cohesion: 0.12
Nodes (4): {closure#1}(), {closure#2}(), {closure#3}(), SdkClientGuardTest

### Community 66 - "ProcessProductUpdateItemJob"
Cohesion: 0.09
Nodes (4): {closure#2}(), ProcessProductUpdateItemJob, normalize_array_payload(), ProcessProductUpdateItemJobTest

### Community 67 - "ProductExportItemsStatusEnum"
Cohesion: 0.14
Nodes (8): ProductExportItemsStatusEnum, EXPORTED, FAILED, NORMALIZED, PARTIAL_FAILED, PROCESSING, QUEUED, ProcessProductExportItemJobFailureTest

### Community 70 - "ProcessCatalogProductRestoreBatchJobTest.php"
Cohesion: 0.11
Nodes (11): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#2}() (+3 more)

### Community 73 - "ProductResourceOptionsService.php"
Cohesion: 0.05
Nodes (10): {closure#1}(), {closure#11}(), {closure#15}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#7}() (+2 more)

### Community 77 - "string_value"
Cohesion: 0.14
Nodes (7): {closure#21}(), {closure#1}(), {closure#3}(), {closure#5}(), {closure#7}(), {closure#8}(), string_value()

### Community 80 - ".parent"
Cohesion: 0.12
Nodes (4): channel(), EditProductExternalProductIdTest, ProductFormSeoTabsFallbackTest, ProcessProductImportBatchJobCategoryTreeTest

### Community 83 - "Illuminate\Http\Client\Response"
Cohesion: 0.19
Nodes (8): {closure#4}(), {closure#1}(), {closure#2}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}()

### Community 84 - "ProductDeleteBatch"
Cohesion: 0.10
Nodes (10): {closure#1}(), {closure#2}(), {closure#2}(), {closure#1}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#8}() (+2 more)

### Community 85 - "ProcessProductExportItemJobFailureTest.php"
Cohesion: 0.03
Nodes (68): {closure#1}(), {closure#2}(), {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#2}() (+60 more)

### Community 86 - "UserResource.php"
Cohesion: 0.13
Nodes (4): CreateUser, EditUser, ListUsers, UserResource

### Community 88 - "ProductExportRecoveryServiceTest.php"
Cohesion: 0.24
Nodes (4): {closure#1}(), {closure#2}(), {closure#3}(), ProductExportRecoveryServiceTest

### Community 90 - "ProcessProductShopBindingJob"
Cohesion: 0.13
Nodes (4): ProcessProductShopBindingJob, channel(), ProcessProductShopBindingJobLoggingTest, ProcessProductShopBindingJobTest

### Community 93 - "Brand"
Cohesion: 0.06
Nodes (19): BrandsTable, {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#3}(), {closure#4}(), {closure#5}() (+11 more)

### Community 95 - "BrandResource"
Cohesion: 0.16
Nodes (4): BrandResource, CreateBrand, ListBrands, BrandForm

### Community 103 - "ProductDeleteResource"
Cohesion: 0.11
Nodes (4): ListProductDeletes, ProductDeleteResource, {closure#6}(), {closure#7}()

### Community 104 - "ProductUpdateBatch"
Cohesion: 0.08
Nodes (16): {closure#2}(), {closure#10}(), {closure#11}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+8 more)

### Community 106 - "Illuminate\Support\Collection"
Cohesion: 0.18
Nodes (8): {closure#15}(), {closure#16}(), {closure#60}(), {closure#26}(), ProductDeleteQueueService, {closure#1}(), {closure#3}(), {closure#1}()

### Community 108 - "ProductBatchErrorAuditServiceTest.php"
Cohesion: 0.14
Nodes (4): {closure#1}(), {closure#2}(), {closure#3}(), ProductBatchErrorAuditServiceTest

### Community 109 - "AiTranslationHashCacheServicesTest.php"
Cohesion: 0.09
Nodes (3): {closure#1}(), AiTranslationCache, AiTranslationHashCacheServicesTest

### Community 110 - "ProductExportRecoveryService.php"
Cohesion: 0.13
Nodes (5): ProcessQueueOnceCommand, RecoverStaleProductExportsCommand, {closure#1}(), {closure#2}(), ProductExportRecoveryService

### Community 112 - "integer_value"
Cohesion: 0.13
Nodes (4): {closure#3}(), {closure#4}(), integer_value(), {closure#3}()

### Community 113 - "UsersTable.php"
Cohesion: 0.09
Nodes (10): ShopLanguagesTable, ShopsTable, BooleanFilterTrait, FieldOptionResolverTrait, BooleanTableTrait, CommonTextTableTrait, DateTableTrait, ImageTableTrait (+2 more)

### Community 114 - "ProcessCatalogProductRestoreBatchJob"
Cohesion: 0.09
Nodes (10): ProcessCatalogProductRestoreBatchJob, {closure#2}(), {closure#5}(), ProductRestoreQueueService, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}() (+2 more)

### Community 115 - "ProductDeleteBatchesStatusEnum"
Cohesion: 0.13
Nodes (10): ProductDeleteBatchesStatusEnum, CANCELED, COMPLETED, FAILED, NEW, PARTIAL_FAILED, PROCESSING, {closure#1}() (+2 more)

### Community 116 - "RetryFailedExportsDialog"
Cohesion: 0.22
Nodes (4): RetryFailedExportsDialog, {closure#56}(), {closure#67}(), {closure#23}()

### Community 117 - "Filament\Schemas\Schema"
Cohesion: 0.09
Nodes (8): ProductDeleteForm, ShopLanguageForm, ShopLanguagesRelationManager, ShopForm, CommonTextFormTrait, ImageFormTrait, ToggleCheckboxFormTrait, UserForm

### Community 118 - "EditProduct"
Cohesion: 0.15
Nodes (4): {closure#3}(), EditProduct, EditProductApiSaveSanitizationTest, EditProductImmutableFieldsTest

### Community 124 - "autoload-dev"
Cohesion: 0.67
Nodes (3): autoload-dev, psr-4, Tests\\

### Community 125 - "ProductExportQueueServiceTest.php"
Cohesion: 0.18
Nodes (9): {closure#2}(), {closure#1}(), {closure#3}(), {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}() (+1 more)

### Community 126 - "Filament\Tables\Table"
Cohesion: 0.09
Nodes (8): AdminNavigationGroupEnum, Catalog, ProductManagement, Shops, Users, ApiUpdateModeSchema, ProductDeleteItemsRelationManager, ProductDeletesTable

### Community 129 - "helpers.php"
Cohesion: 0.08
Nodes (20): {closure#13}(), {closure#14}(), {closure#26}(), decode_html_entities(), escape_special_html(), from_json(), get_now_date(), json_decode_throw() (+12 more)

### Community 130 - "AiDbCachedTranslatorAbstract"
Cohesion: 0.05
Nodes (16): AiDbCachedTranslatorAbstract, OpenAiTranslatorService, AiTranslationService, OpenAiRateLimiterService, AttributeDescriptionAiTranslatorService, AttributeNameAiTranslatorService, BrandDescriptionAiTranslatorService, BrandNameAiTranslatorService (+8 more)

### Community 133 - "AttributeDescription"
Cohesion: 0.08
Nodes (3): AttributeDescription, {closure#2}(), {closure#4}()

### Community 136 - "Category.php"
Cohesion: 0.24
Nodes (6): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}()

### Community 137 - "ProductUpdateBackupSnapshot.php"
Cohesion: 0.22
Nodes (3): {closure#4}(), {closure#5}(), {closure#6}()

### Community 143 - "NormalizesSeoSlug"
Cohesion: 0.11
Nodes (9): HasCyrillicTransliterationMaps, NormalizesSeoSlug, DefaultSeoSlugService, DeSeoSlugService, EnSeoSlugService, ProductSeoKeywordService, RuSeoSlugService, UaSeoSlugService (+1 more)

### Community 146 - "compilerOptions"
Cohesion: 0.07
Nodes (29): compilerOptions, allowImportingTsExtensions, allowJs, allowSyntheticDefaultImports, baseUrl, declaration, downlevelIteration, esModuleInterop (+21 more)

### Community 148 - "Attribute"
Cohesion: 0.08
Nodes (14): AttributesTable, {closure#1}(), {closure#10}(), {closure#11}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+6 more)

### Community 149 - "package.json"
Cohesion: 0.07
Nodes (27): author, email, name, devDependencies, concurrently, laravel-vite-plugin, tailwindcss, @tailwindcss/vite (+19 more)

### Community 155 - "ProductShopBindingService.php"
Cohesion: 0.03
Nodes (35): ProductDiscount, ProductImage, ProductSpecial, ProductToAttribute, SeoUrl, {closure#1}(), {closure#1}(), {closure#2}() (+27 more)

### Community 199 - "OpaChirikPanelProvider.php"
Cohesion: 0.06
Nodes (7): LogFilamentErrors, SetDefaultLocalePrefix, OpaChirikPanelProvider, get_allowed_locales(), {closure#1}(), {closure#2}(), {closure#3}()

### Community 200 - "Longman\TelegramBot\Entities\Update"
Cohesion: 0.44
Nodes (5): get_telegram_doc(), get_telegram_message(), get_telegram_photo(), is_telegram_has_doc(), is_telegram_has_photo()

### Community 204 - "ManufacturerResource.php"
Cohesion: 0.12
Nodes (5): ManufacturerResource, CreateManufacturer, ListManufacturers, ManufacturerForm, ManufacturersTable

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
Cohesion: 0.17
Nodes (4): AppServiceProvider, {closure#1}(), {closure#3}(), AppServiceProviderTest

### Community 249 - "psr-4"
Cohesion: 0.33
Nodes (6): autoload, files, psr-4, App\\, Database\\Factories\\, Database\\Seeders\\

## Knowledge Gaps
- **76 isolated node(s):** `EXCEL_FILE`, `GOOGLE_SHEET`, `ADMIN_PANEL`, `LOCAL_PRODUCTS`, `NEW` (+71 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 1162 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **123 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Product` connect `Product` to `CategoryDescription`, `Illuminate\Database\Eloquent\Model`, `Illuminate\Support\Arr`, `RuntimeException`, `Illuminate\Database\Eloquent\Builder`, `ProductShopBindingService`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `ProductDeleteQueueServiceTest.php`, `ProductForm.php`, `Manufacturer`, `ProductBackups`, `ProductUpdateDeleteActionsTest`, `ProductImportItemsRestoreFromBackupTest.php`, `ProductEditStateBuilderService`, `Illuminate\Database\Eloquent\Relations\BelongsToMany`, `ProductImportItemsRelationManager.php`, `ProductUpdateBatchesStatusEnum`, `ProductImportItemsRelationManager`, `ProductImportActionsTest.php`, `EditProduct.php`, `TestCase`, `.schema`, `Illuminate\Database\Schema\Blueprint`, `ProductImportItem`, `ProcessCatalogProductRestoreItemJob`, `ProductsTableDeleteQueueTest.php`, `User`, `ProductUpdateCatalogEntityResolver`, `ProcessProductExportItemJob`, `ProductImportItemProductLinkingTest.php`, `ProductUpdateProductResolver`, `ProductShop`, `ProcessProductDeleteBatchJobDocumentTest`, `ProductExportItem`, `ShopLanguage`, `ProductUpdateQueueServiceTest.php`, `ProductUpdateItemsStatusEnum`, `ProductBatchJobsErrorAuditTest`, `Illuminate\Database\Eloquent\Collection`, `ProcessProductImportBatchJob.php`, `PHPUnit\Framework\TestCase`, `ProductSearchTablesTest.php`, `ProductsTable`, `ProductBackupRestoreService`, `ProductUpdateQueueService`, `TotalModelItemsResourceTrait`, `EditProductPageTest`, `ProductEditPersistenceService`, `ProcessProductUpdateItemJob`, `ProductExportItemsStatusEnum`, `Illuminate\Database\Eloquent\Relations\HasMany`, `Shop`, `ProcessCatalogProductRestoreBatchJobTest.php`, `StoppedProductImportTest`, `ProductForm`, `string_value`, `ProductUpdateLocalApplier`, `ProductShopBindingServiceAttributeTranslationTest.php`, `ProcessProductExportItemJobFailureTest.php`, `ProcessCatalogProductRestoreItemJobTest`, `ProcessProductImportBatchJobExcelFullCycleDuplicatesTest`, `Brand`, `.test_it_builds_export_payload_only_from_target_shop_scoped_categories_and_attributes`, `ProcessProductDeleteItemJob`, `ProductUpdateBatch`, `ProcessProductUpdateBatchJobDocumentTest`, `ProcessProductImportBatchSeoUrlsLanguagesTest`, `AiTranslationHashCacheServicesTest.php`, `ProcessCatalogProductRestoreBatchJob`, `EditProduct`, `CatalogProductActionsTest`, `ProductTranslationDispatchTest`, `ProductsTableLocalUpdateQueueTest.php`, `.buildProductsPayloadFromSheetsRowBased`, `AiDbCachedTranslatorAbstract`, `ProductImportActionsTest`, `AttributeDescription`, `Category.php`, `ProductUpdateBackupSnapshot.php`, `ProductImportItemProductLinkingTest`, `ProductUpdateInstructionsBuilder`, `SingleProductExportToShopOneLiveTest.php`, `ProductBackupRestoreServiceUnusedSelectionTest`, `ProductShopBindingService.php`, `ProcessProductRestoreBatchJobTest`, `.test_it_stops_update_flow_when_backup_request_fails`?**
  _High betweenness centrality (0.122) - this node is a cross-community bridge._
- **What connects `EXCEL_FILE`, `GOOGLE_SHEET`, `ADMIN_PANEL` to the rest of the system?**
  _76 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `CategoryDescription` be split into smaller, more focused modules?**
  _Cohesion score 0.05496828752642706 - nodes in this community are weakly interconnected._
- **Why does `Shop` connect `Shop` to `Illuminate\Database\Eloquent\Model`, `ProductImportActionsTest`, `RuntimeException`, `Illuminate\Database\Eloquent\Builder`, `ProductShopBindingService`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `Category.php`, `ProductForm.php`, `Manufacturer`, `ProductUpdateDeleteActionsTest`, `SingleProductExportToShopOneLiveTest.php`, `Illuminate\Database\Eloquent\Relations\BelongsToMany`, `ProductImportItemsRelationManager.php`, `ProductUpdateBatchesStatusEnum`, `ProductImportItemsRelationManager`, `ProductImportActionsTest.php`, `Attribute`, `ProductUpdateItem`, `TestCase`, `ProductDeleteItem`, `.schema`, `Illuminate\Database\Schema\Blueprint`, `Category`, `{closure#11}`, `ProcessCatalogProductRestoreItemJob`, `ProductShopBindingService.php`, `User`, `ProductImportBatch`, `ProcessProductExportItemJob`, `.test_it_stops_update_flow_when_backup_request_fails`, `ProcessProductDeleteBatchJobDocumentTest`, `InteractsWithShopApiTest.php`, `InteractsWithShopApi`, `ManufacturersTable.php`, `ProcessProductImportBatchJob.php`, `CatalogReferenceResourcesTest`, `TotalModelItemsResourceTrait`, `EditProductPageTest`, `ProcessProductUpdateItemJob`, `ProductExportItemsStatusEnum`, `Illuminate\Database\Eloquent\Relations\HasMany`, `ProcessCatalogProductRestoreBatchJobTest.php`, `StoppedProductImportTest`, `ProductForm`, `string_value`, `ProductShopBindingServiceAttributeTranslationTest.php`, `ProcessProductExportItemJobFailureTest.php`, `ProcessCatalogProductRestoreItemJobTest`, `AdminPagesRenderTest`, `Brand`, `.test_it_builds_export_payload_only_from_target_shop_scoped_categories_and_attributes`, `ProcessProductDeleteItemJob`, `ProductUpdateBatch`, `ProcessProductUpdateBatchJobDocumentTest`, `Filament\Schemas\Schema`, `CatalogProductActionsTest`?**
  _High betweenness centrality (0.096) - this node is a cross-community bridge._
- **Should `Illuminate\Database\Eloquent\Model` be split into smaller, more focused modules?**
  _Cohesion score 0.08534850640113797 - nodes in this community are weakly interconnected._
- **Why does `TestCase` connect `TestCase` to `ProductImportActionsTest`, `ProductDeleteQueueServiceTest.php`, `ProductUpdateDeleteActionsTest`, `ProductDeleteQueueServiceTest`, `SingleProductExportToShopOneLiveTest.php`, `ProductUpdateBatchesStatusEnum`, `ProductImportActionsTest.php`, `CategoryAttributeDeletionCascadeTest`, `.schema`, `Illuminate\Database\Schema\Blueprint`, `CreateProductImportBatchGoogleSheetsAsyncTest`, `User`, `ProductImportBatch`, `HelpersTest`, `ProcessProductRestoreBatchJobTest`, `ProductUpdateCatalogEntityResolver`, `.test_it_stops_update_flow_when_backup_request_fails`, `ProcessProductDeleteBatchJobDocumentTest`, `InteractsWithShopApiTest.php`, `ProductUpdateQueueServiceTest.php`, `ProductBatchJobsErrorAuditTest`, `CatalogReferenceResourcesTest`, `ProductUpdateQueueService`, `EditProductPageTest`, `SdkClientGuardTest.php`, `ProcessProductUpdateItemJob`, `ProductExportItemsStatusEnum`, `Shop`, `ProcessCatalogProductRestoreBatchJobTest.php`, `StoppedProductImportTest`, `ModelReadMethodsTest`, `.parent`, `ProcessProductExportItemJobFailureTest.php`, `ProductExportRecoveryServiceTest.php`, `ProcessCatalogProductRestoreItemJobTest`, `ProcessProductShopBindingJob`, `AdminPagesRenderTest`, `ProcessProductImportBatchJobExcelFullCycleDuplicatesTest`, `ProcessProductImportBatchJobGoogleSheetsAsyncExportTest`, `.test_it_builds_export_payload_only_from_target_shop_scoped_categories_and_attributes`, `ProductRestoreBatchStatusServiceTest`, `ProcessProductDeleteItemJob`, `ProductExportQueueServiceTest`, `ProcessProductUpdateBatchJobDocumentTest`, `ProcessProductImportBatchSeoUrlsLanguagesTest`, `ProductBatchErrorAuditServiceTest.php`, `ProcessCatalogProductRestoreBatchJob`, `CatalogProductActionsTest`, `AppServiceProvider.php`, `ProductTranslationDispatchTest`, `StoppedDocumentPreparationTest`, `BatchErrorLogDownloadTest`, `ProductExportQueueServiceTest.php`?**
  _High betweenness centrality (0.090) - this node is a cross-community bridge._
- **Should `Illuminate\Support\Arr` be split into smaller, more focused modules?**
  _Cohesion score 0.10837438423645321 - nodes in this community are weakly interconnected._