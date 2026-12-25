# Graph Report - strateg-export-products  (2026-12-25)

## Corpus Check
- 403 files · ~153,569 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 35 file(s) not represented in the graph (top: (none) 19, .xml 9, .neon 5)

## Summary
- 4331 nodes · 11094 edges · 224 communities (104 shown, 120 thin omitted)
- Extraction: 97% EXTRACTED · 3% INFERRED · 0% AMBIGUOUS · INFERRED: 336 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `580c963d`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- ProductImportItem
- ProductEditStateBuilderServiceTest
- ProductUpdateQueueService.php
- CategoryResource
- Illuminate\Support\Facades\Log
- Illuminate\Database\Eloquent\Builder
- ShopLanguage
- Illuminate\Database\Eloquent\Relations\BelongsTo
- TestIsolationGuardTest
- ProductForm.php
- ProductShopBindingService.php
- ProductBackups
- ProductUpdateDeleteActionsTest
- ProductEditStateBuilderService
- ProductImportBatchesStatusEnum
- ProductImportItemsRelationManager.php
- ProductUpdateBatchesStatusEnum
- ProductImportItemsRelationManager
- TestCase
- ProductUpdateItem
- ManufacturerResource
- Brand
- ProductDeleteItem
- Illuminate\Support\Facades\Schema
- Illuminate\Database\Schema\Blueprint
- UserResource
- Attribute
- Shop
- ProductsTableDeleteQueueTest.php
- ProductDeleteBatchesStatusEnum
- ProductImportBatch
- HelpersTest
- AttributeDescriptionAiTranslatorService
- ProductExportItemsStatusEnum
- integer_value
- ProductShop
- FakeAiTranslationService
- ProductExportItem
- ShopLanguage.php
- CategoryDescription
- InteractsWithShopApiTest.php
- ProcessProductUpdateItemJob
- InteractsWithShopApi
- ProductImportItemProductLinkingTest.php
- .normalizeOrGenerateSeoUrls
- Illuminate\Database\Eloquent\Relations\BelongsToMany
- ProductBatchJobsErrorAuditTest
- ProcessProductImportBatchJob
- BrandsTable.php
- array_value
- ProcessProductImportBatchJob.php
- Illuminate\Database\Capsule\Manager
- ProductDeleteItemsStatusEnum
- ProcessProductDeleteBatchJob
- ModelReadMethodsTest
- CatalogReferenceResourcesTest
- ProductDeleteResource
- ProductBackupRestoreService
- ProductUpdateQueueService
- Filament\Tables\Table
- BatchErrorLogDownloadTest
- SdkClientGuardTest.php
- ProductEditPersistenceService
- ProcessProductUpdateItemJobTest
- ProcessProductExportItemJob
- Product
- ProcessProductRestoreBatchJobTest.php
- ProcessProductDeleteBatchJobDocumentTest
- ProductShopBindingQueueService.php
- AiTranslationPromptBuilderService
- ProductResourceOptionsService.php
- Manufacturer
- Illuminate\Support\Collection
- ProductForm
- string_value
- CategoriesTable.php
- ProductUpdateSheet
- ProductsTableLocalUpdateQueueTest.php
- ProductUpdateLocalApplier
- ProductUpdateItemsRelationManager
- ProductDeleteBatch
- ProcessProductExportItemJobFailureTest.php
- Filament\Schemas\Schema
- Throwable
- ProductExportRecoveryServiceTest
- AdminPagesRenderTest
- ProcessProductShopBindingJob
- ProcessProductImportBatchJobExcelFullCycleDuplicatesTest
- CreateProductDelete
- ProcessProductExportItemJobShopScopePayloadTest
- ProductUpdateCatalogEntityResolver
- Category
- CreateProductUpdateBatch
- Illuminate\Http\Client\Response
- ProductUpdateItemsStatusEnum
- Filament\Forms\Components\DateTimePicker
- ApiTelegramMessageService
- Filament\Resources\Pages\ListRecords
- ProductUpdateBatch
- ProcessProductUpdateBatchJobDocumentTest
- ProductDeleteQueueService
- ProcessProductImportBatchSeoUrlsLanguagesTest
- ProductBatchErrorAuditServiceTest.php
- AiTranslationHashCacheServicesTest.php
- ProductExportRecoveryService.php
- UserFactory.php
- Filament\Actions\Action
- UsersTable.php
- ProcessCatalogProductRestoreBatchJob
- ProductUpdateInstructionsBuilder.php
- ProductImportPayloadTranslationService
- CommonTextFormTrait
- EditProduct
- CatalogProductActionsTest
- OpaChirikPanelProvider.php
- ProcessAttributeNameTranslationJob
- ShopResource
- autoload-dev
- ProductImportItemProductLinkingTest
- ApiUpdateModeSchema
- bootstrap/app.php
- ProcessProductImportBatchJobCategoryTreeTest
- helpers.php
- AiTranslationService
- ProductImportActionsTest
- ProductUpdateDocumentReader
- .seedSearchData
- PHPUnit\Framework\TestCase
- Illuminate\Database\Eloquent\Collection
- Shop.php
- ProductNameAiTranslatorService
- 0001_01_01_000000_create_users_table.php
- .parent
- ProductTranslationDispatchTest.php
- .getCategoryOptionsByScope
- ProductUpdateProductResolver.php
- NormalizesSeoSlug
- .getShopLanguages
- {closure#9}
- compilerOptions
- DatabaseSeeder.php
- EditProductPageTest
- package.json
- AttributesTable.php
- EditProductAttributeNullLanguagePersistenceTest.php
- CreateProductImportBatchGoogleSheetsAsyncTest
- .test_it_stops_update_flow_when_backup_request_fails
- .test_it_exports_single_import_product_to_shop_one_via_real_api
- AttributeDescription
- .getOwnerRecord
- ProductBackups.php
- 0001_01_01_000002_create_jobs_table.php
- .normalizeHeaderKey
- CreateProductImportBatch
- .handle
- Longman\TelegramBot\Entities\Update
- Illuminate\Database\Eloquent\Model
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
- Illuminate\Support\Str
- psr-4
- category-children-browser.blade.php
- category-children-browser-node.blade.php
- vite-env.d.ts
- Controller.php

## God Nodes (most connected - your core abstractions)
1. `Product` - 271 edges
2. `Shop` - 215 edges
3. `ProductShop` - 149 edges
4. `ProductImportItem` - 145 edges
5. `ProductImportBatch` - 143 edges
6. `ShopLanguage` - 125 edges
7. `TestCase` - 122 edges
8. `Category` - 117 edges
9. `ProductUpdateItem` - 115 edges
10. `ProductUpdateBatch` - 102 edges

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

## Communities (224 total, 120 thin omitted)

### Community 0 - "ProductImportItem"
Cohesion: 0.06
Nodes (23): {closure#10}(), {closure#11}(), {closure#12}(), {closure#14}(), {closure#22}(), {closure#31}(), {closure#33}(), {closure#34}() (+15 more)

### Community 2 - "ProductUpdateQueueService.php"
Cohesion: 0.18
Nodes (7): ProductUpdateBatchesSourceTypeEnum, CSV_FILE, EDIT_PRODUCT_API, EXCEL_FILE, GOOGLE_SHEET, LOCAL_PRODUCTS, {closure#2}()

### Community 3 - "CategoryResource"
Cohesion: 0.11
Nodes (4): CategoryResource, {closure#5}(), {closure#6}(), ListCategories

### Community 4 - "Illuminate\Support\Facades\Log"
Cohesion: 0.13
Nodes (5): ProcessCategoryNameTranslationJob, ProcessProductRestoreBatchJob, ProcessProductTranslationJob, ProcessProductUpdateBatchJob, ProductPayloadBuilderService

### Community 5 - "Illuminate\Database\Eloquent\Builder"
Cohesion: 0.04
Nodes (54): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}() (+46 more)

### Community 6 - "ShopLanguage"
Cohesion: 0.05
Nodes (14): ProductDescription, ShopLanguage, {closure#1}(), {closure#12}(), {closure#13}(), {closure#11}(), {closure#19}(), {closure#23}() (+6 more)

### Community 7 - "Illuminate\Database\Eloquent\Relations\BelongsTo"
Cohesion: 0.05
Nodes (5): {closure#2}(), AttributeShop, BrandShop, CategoryShop, ManufacturerShop

### Community 9 - "ProductForm.php"
Cohesion: 0.04
Nodes (9): {closure#2}(), {closure#2}(), {closure#3}(), {closure#7}(), {closure#2}(), {closure#1}(), {closure#14}(), {closure#15}() (+1 more)

### Community 10 - "ProductShopBindingService.php"
Cohesion: 0.03
Nodes (32): ProductDiscount, ProductImage, ProductSpecial, {closure#1}(), ProductToAttribute, SeoUrl, {closure#1}(), {closure#1}() (+24 more)

### Community 11 - "ProductBackups"
Cohesion: 0.10
Nodes (3): ProductBackups, ProductImportItemsRestoreFromBackupTest, ProductBackupsRetentionTest

### Community 15 - "ProductImportBatchesStatusEnum"
Cohesion: 0.05
Nodes (29): ProductImportBatchesStatusEnum, CANCELED, COMPLETED, FAILED, NEW, PARTIAL_FAILED, PROCESSING, ProductImportItemsStatusEnum (+21 more)

### Community 16 - "ProductImportItemsRelationManager.php"
Cohesion: 0.04
Nodes (19): {closure#24}(), {closure#37}(), {closure#38}(), {closure#61}(), {closure#63}(), {closure#65}(), {closure#68}(), {closure#69}() (+11 more)

### Community 17 - "ProductUpdateBatchesStatusEnum"
Cohesion: 0.16
Nodes (8): ProductUpdateBatchesStatusEnum, CANCELED, COMPLETED, FAILED, NEW, PARTIAL_FAILED, PROCESSING, ProductUpdateQueueServiceTest

### Community 18 - "ProductImportItemsRelationManager"
Cohesion: 0.08
Nodes (10): {closure#40}(), {closure#41}(), {closure#44}(), {closure#47}(), {closure#49}(), {closure#81}(), {closure#87}(), ProductImportItemsRelationManager (+2 more)

### Community 19 - "TestCase"
Cohesion: 0.03
Nodes (28): ProductImportBatchesSourceTypeEnum, ADMIN_PANEL, CSV_FILE, EXCEL_FILE, GOOGLE_SHEET, CreateBrand, ListProducts, EditShop (+20 more)

### Community 20 - "ProductUpdateItem"
Cohesion: 0.06
Nodes (35): {closure#10}(), {closure#12}(), {closure#14}(), {closure#16}(), {closure#17}(), {closure#18}(), {closure#19}(), {closure#20}() (+27 more)

### Community 21 - "ManufacturerResource"
Cohesion: 0.19
Nodes (3): ManufacturerResource, CreateManufacturer, ManufacturerForm

### Community 22 - "Brand"
Cohesion: 0.06
Nodes (9): BrandsTable, Brand, {closure#1}(), {closure#2}(), CategoryProduct, {closure#1}(), ProductToManufacturerBrand, {closure#8}() (+1 more)

### Community 23 - "ProductDeleteItem"
Cohesion: 0.14
Nodes (13): {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+5 more)

### Community 24 - "Illuminate\Support\Facades\Schema"
Cohesion: 0.02
Nodes (44): {closure#1}(), {closure#2}(), {closure#1}(), {closure#1}(), {closure#1}(), {closure#1}(), {closure#2}(), {closure#1}() (+36 more)

### Community 25 - "Illuminate\Database\Schema\Blueprint"
Cohesion: 0.02
Nodes (143): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}(), {closure#1}() (+135 more)

### Community 26 - "UserResource"
Cohesion: 0.15
Nodes (3): CreateUser, EditUser, UserResource

### Community 27 - "Attribute"
Cohesion: 0.11
Nodes (5): AttributesTable, Attribute, {closure#1}(), {closure#2}(), CategoryAttributeDeletionCascadeTest

### Community 28 - "Shop"
Cohesion: 0.08
Nodes (4): ProcessCatalogProductRestoreItemJob, Shop, ProcessCatalogProductRestoreItemJobTest, ProductShopReadModelTest

### Community 29 - "ProductsTableDeleteQueueTest.php"
Cohesion: 0.09
Nodes (3): channel(), ProductsTableDeleteQueueTest, setUser()

### Community 30 - "ProductDeleteBatchesStatusEnum"
Cohesion: 0.11
Nodes (13): ProductDeleteBatchesSourceTypeEnum, ADMIN_PANEL, EXCEL_FILE, GOOGLE_SHEET, LOCAL_PRODUCTS, ProductDeleteBatchesStatusEnum, CANCELED, COMPLETED (+5 more)

### Community 31 - "ProductImportBatch"
Cohesion: 0.08
Nodes (18): {closure#2}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}() (+10 more)

### Community 32 - "HelpersTest"
Cohesion: 0.14
Nodes (8): {closure#1}(), {closure#2}(), clear_telephone(), parse_telephone(), string_to_array(), trim_strs_in_arr(), HelpersTest, run()

### Community 35 - "ProductExportItemsStatusEnum"
Cohesion: 0.17
Nodes (7): ProductExportItemsStatusEnum, EXPORTED, FAILED, NORMALIZED, PARTIAL_FAILED, PROCESSING, QUEUED

### Community 36 - "integer_value"
Cohesion: 0.11
Nodes (4): {closure#1}(), ProductUpdateProductResolver, integer_value(), {closure#3}()

### Community 37 - "ProductShop"
Cohesion: 0.09
Nodes (8): {closure#65}(), {closure#72}(), {closure#13}(), {closure#20}(), {closure#36}(), {closure#52}(), ProductShop, EditProductExternalProductIdTest

### Community 39 - "ProductExportItem"
Cohesion: 0.11
Nodes (6): {closure#1}(), ProductExportItem, {closure#1}(), ProductExportBatchStatusService, {closure#2}(), ProductExportQueueService

### Community 40 - "ShopLanguage.php"
Cohesion: 0.15
Nodes (8): {closure#1}(), {closure#10}(), {closure#2}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#8}(), {closure#9}()

### Community 41 - "CategoryDescription"
Cohesion: 0.05
Nodes (16): {closure#7}(), CategoryDescription, {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#17}(), {closure#18}() (+8 more)

### Community 42 - "InteractsWithShopApiTest.php"
Cohesion: 0.16
Nodes (8): {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), dateTime(), InteractsWithShopApiTest, isOpenCart(), send()

### Community 43 - "ProcessProductUpdateItemJob"
Cohesion: 0.13
Nodes (8): ProcessProductUpdateItemJob, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}()

### Community 44 - "InteractsWithShopApi"
Cohesion: 0.16
Nodes (3): {closure#1}(), InteractsWithShopApi, validate_url()

### Community 45 - "ProductImportItemProductLinkingTest.php"
Cohesion: 0.14
Nodes (3): get_now_date(), resolve_upload_path_placeholders(), get_now_date()

### Community 47 - "Illuminate\Database\Eloquent\Relations\BelongsToMany"
Cohesion: 0.07
Nodes (4): {closure#1}(), AiTranslationCacheRelationTrait, DescriptionsTrait, SeoUrlRelationTrait

### Community 50 - "BrandsTable.php"
Cohesion: 0.12
Nodes (10): {closure#1}(), {closure#10}(), {closure#11}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}() (+2 more)

### Community 51 - "array_value"
Cohesion: 0.12
Nodes (14): CategoryForm, {closure#20}(), {closure#41}(), {closure#43}(), {closure#59}(), {closure#62}(), {closure#64}(), {closure#66}() (+6 more)

### Community 53 - "Illuminate\Database\Capsule\Manager"
Cohesion: 0.06
Nodes (3): channel(), {closure#4}(), ProductExportItemBatchableCompatibilityTest

### Community 54 - "ProductDeleteItemsStatusEnum"
Cohesion: 0.33
Nodes (5): ProductDeleteItemsStatusEnum, DELETED, FAILED, NEW, PROCESSING

### Community 58 - "ProductDeleteResource"
Cohesion: 0.11
Nodes (5): ListProductDeletes, ProductDeleteResource, {closure#6}(), {closure#7}(), ProductDeletesTable

### Community 59 - "ProductBackupRestoreService"
Cohesion: 0.18
Nodes (3): ProductBackupRestoreService, channel(), ProductBackupRestoreServiceUnusedSelectionTest

### Community 62 - "Filament\Tables\Table"
Cohesion: 0.07
Nodes (11): AdminNavigationGroupEnum, Catalog, ProductManagement, Shops, Users, AttributeResource, BrandResource, ProductResource (+3 more)

### Community 64 - "SdkClientGuardTest.php"
Cohesion: 0.12
Nodes (4): {closure#1}(), {closure#2}(), {closure#3}(), SdkClientGuardTest

### Community 68 - "Product"
Cohesion: 0.08
Nodes (3): ProductsTable, Product, ProductUpdateBackupSnapshot

### Community 69 - "ProcessProductRestoreBatchJobTest.php"
Cohesion: 0.11
Nodes (13): channel(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#2}(), {closure#3}(), {closure#4}() (+5 more)

### Community 73 - "ProductResourceOptionsService.php"
Cohesion: 0.05
Nodes (12): {closure#1}(), {closure#11}(), {closure#14}(), {closure#15}(), {closure#19}(), {closure#2}(), {closure#3}(), {closure#4}() (+4 more)

### Community 74 - "Manufacturer"
Cohesion: 0.07
Nodes (15): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+7 more)

### Community 75 - "Illuminate\Support\Collection"
Cohesion: 0.14
Nodes (10): {closure#15}(), {closure#16}(), {closure#60}(), {closure#67}(), {closure#23}(), {closure#26}(), {closure#1}(), {closure#1}() (+2 more)

### Community 77 - "string_value"
Cohesion: 0.14
Nodes (7): {closure#21}(), {closure#1}(), {closure#3}(), {closure#5}(), {closure#7}(), {closure#8}(), string_value()

### Community 78 - "CategoriesTable.php"
Cohesion: 0.09
Nodes (15): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}() (+7 more)

### Community 83 - "ProductUpdateItemsRelationManager"
Cohesion: 0.19
Nodes (4): {closure#1}(), {closure#11}(), ProductUpdateItemsRelationManager, ProductUpdateItemsDeleteVisibilityTest

### Community 84 - "ProductDeleteBatch"
Cohesion: 0.10
Nodes (10): {closure#1}(), {closure#2}(), {closure#2}(), {closure#1}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#8}() (+2 more)

### Community 85 - "ProcessProductExportItemJobFailureTest.php"
Cohesion: 0.03
Nodes (64): {closure#1}(), {closure#2}(), {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#2}(), {closure#3}() (+56 more)

### Community 86 - "Filament\Schemas\Schema"
Cohesion: 0.10
Nodes (7): BrandForm, ProductDeleteForm, ProductImportBatchForm, ProductUpdateBatchResource, ProductUpdateBatchForm, {closure#7}(), {closure#8}()

### Community 90 - "ProcessProductShopBindingJob"
Cohesion: 0.13
Nodes (4): ProcessProductShopBindingJob, channel(), ProcessProductShopBindingJobLoggingTest, ProcessProductShopBindingJobTest

### Community 97 - "Category"
Cohesion: 0.09
Nodes (10): CategoriesTable, Category, {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#2}(), {closure#4}() (+2 more)

### Community 99 - "Illuminate\Http\Client\Response"
Cohesion: 0.07
Nodes (14): {closure#1}(), {closure#1}(), {closure#2}(), ProcessProductDeleteItemJob, {closure#2}(), {closure#2}(), {closure#3}(), ProcessProductDeleteItemJobTest (+6 more)

### Community 100 - "ProductUpdateItemsStatusEnum"
Cohesion: 0.14
Nodes (7): ProductUpdateItemsStatusEnum, FAILED, NEW, NORMALIZED, NOT_QUEUED, PROCESSING, SUCCESSED

### Community 103 - "Filament\Resources\Pages\ListRecords"
Cohesion: 0.07
Nodes (8): ListAttributes, ListBrands, ListManufacturers, ListProductImportBatches, ListShopLanguages, ShopLanguageResource, ListShops, ListUsers

### Community 104 - "ProductUpdateBatch"
Cohesion: 0.11
Nodes (10): {closure#2}(), {closure#10}(), {closure#11}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+2 more)

### Community 108 - "ProductBatchErrorAuditServiceTest.php"
Cohesion: 0.14
Nodes (4): {closure#1}(), {closure#2}(), {closure#3}(), ProductBatchErrorAuditServiceTest

### Community 110 - "ProductExportRecoveryService.php"
Cohesion: 0.13
Nodes (5): ProcessQueueOnceCommand, RecoverStaleProductExportsCommand, {closure#1}(), {closure#2}(), ProductExportRecoveryService

### Community 112 - "Filament\Actions\Action"
Cohesion: 0.20
Nodes (3): DownloadBatchErrorLogAction, ViewProductDeleteBatch, ViewProductImportBatch

### Community 113 - "UsersTable.php"
Cohesion: 0.09
Nodes (10): ShopLanguagesTable, ShopsTable, BooleanFilterTrait, FieldOptionResolverTrait, BooleanTableTrait, CommonTextTableTrait, DateTableTrait, ImageTableTrait (+2 more)

### Community 114 - "ProcessCatalogProductRestoreBatchJob"
Cohesion: 0.10
Nodes (10): ProcessCatalogProductRestoreBatchJob, {closure#2}(), {closure#5}(), ProductRestoreQueueService, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}() (+2 more)

### Community 115 - "ProductUpdateInstructionsBuilder.php"
Cohesion: 0.21
Nodes (3): {closure#2}(), {closure#4}(), ProductUpdateInstructionsBuilder

### Community 117 - "CommonTextFormTrait"
Cohesion: 0.09
Nodes (8): ProductDeleteItemsRelationManager, ShopLanguageForm, ShopLanguagesRelationManager, ShopForm, CommonTextFormTrait, ImageFormTrait, ToggleCheckboxFormTrait, UserForm

### Community 118 - "EditProduct"
Cohesion: 0.15
Nodes (4): {closure#3}(), EditProduct, EditProductApiSaveSanitizationTest, EditProductImmutableFieldsTest

### Community 121 - "ProcessAttributeNameTranslationJob"
Cohesion: 0.08
Nodes (7): CreateAttribute, AttributeForm, CreateCategory, CreateProduct, CreateShopLanguage, CommonTrait, ProcessAttributeNameTranslationJob

### Community 124 - "autoload-dev"
Cohesion: 0.67
Nodes (3): autoload-dev, psr-4, Tests\\

### Community 127 - "bootstrap/app.php"
Cohesion: 0.38
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 129 - "helpers.php"
Cohesion: 0.09
Nodes (17): {closure#11}(), {closure#12}(), {closure#24}(), decode_html_entities(), escape_special_html(), from_json(), json_decode_throw(), json_encode_throw() (+9 more)

### Community 130 - "AiTranslationService"
Cohesion: 0.05
Nodes (12): OpenAiTranslatorService, AiTranslationService, OpenAiRateLimiterService, AttributeNameAiTranslatorService, BrandDescriptionAiTranslatorService, BrandNameAiTranslatorService, CategoryDescriptionAiTranslatorService, CategoryNameAiTranslatorService (+4 more)

### Community 134 - "PHPUnit\Framework\TestCase"
Cohesion: 0.11
Nodes (6): ListProductUpdateBatches, ProductFormImmutableFieldsTest, ExampleTest, ProductUpdateItemsNoInlineEditTest, ProcessProductImportBatchJobAutoBindShopIdTest, UpdateInstructionsImmutableFieldsTest

### Community 135 - "Illuminate\Database\Eloquent\Collection"
Cohesion: 0.14
Nodes (6): {closure#12}(), {closure#48}(), {closure#50}(), {closure#52}(), {closure#54}(), {closure#56}()

### Community 138 - "0001_01_01_000000_create_users_table.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 139 - ".parent"
Cohesion: 0.07
Nodes (8): ProcessCatalogProductRestoreBatchJobTest, ProcessProductRestoreBatchJobTest, ProductBackupsMigrationTest, EditProductAttributeNullLanguagePersistenceTest, channel(), ProductFormSeoTabsFallbackTest, channel(), channel()

### Community 140 - "ProductTranslationDispatchTest.php"
Cohesion: 0.33
Nodes (4): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}()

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
Cohesion: 0.13
Nodes (11): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+3 more)

### Community 151 - "EditProductAttributeNullLanguagePersistenceTest.php"
Cohesion: 0.40
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 155 - "AttributeDescription"
Cohesion: 0.05
Nodes (4): AttributeDescription, BrandDescription, ManufacturerDescription, CatalogEntityShopScopedDuplicationTest

### Community 158 - "ProductBackups.php"
Cohesion: 0.29
Nodes (5): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}()

### Community 159 - "0001_01_01_000002_create_jobs_table.php"
Cohesion: 0.11
Nodes (7): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}()

### Community 160 - ".normalizeHeaderKey"
Cohesion: 0.33
Nodes (3): {closure#21}(), {closure#22}(), {closure#4}()

### Community 199 - ".handle"
Cohesion: 0.22
Nodes (3): LogFilamentErrors, SetDefaultLocalePrefix, get_allowed_locales()

### Community 200 - "Longman\TelegramBot\Entities\Update"
Cohesion: 0.44
Nodes (5): get_telegram_doc(), get_telegram_message(), get_telegram_photo(), is_telegram_has_doc(), is_telegram_has_photo()

### Community 204 - "Illuminate\Database\Eloquent\Model"
Cohesion: 0.06
Nodes (8): EditAttribute, EditBrand, EditCategory, EditManufacturer, EditProductDelete, EditShopLanguage, EditPageTrait, UserGroupToShop

### Community 205 - "require"
Cohesion: 0.13
Nodes (15): require, ext-pdo, ext-xhprof, filament/filament, laravel/framework, laravel-lang/lang, laravel/tinker, livewire/livewire (+7 more)

### Community 212 - "AiDbCachedTranslatorAbstract"
Cohesion: 0.18
Nodes (3): AiDbCachedTranslatorAbstract, {closure#1}(), ManufacturerNameAiTranslatorService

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

### Community 248 - "Illuminate\Support\Str"
Cohesion: 0.08
Nodes (6): AppServiceProvider, {closure#1}(), {closure#2}(), {closure#3}(), AiPromptHasherService, AppServiceProviderTest

### Community 249 - "psr-4"
Cohesion: 0.33
Nodes (6): autoload, files, psr-4, App\\, Database\\Factories\\, Database\\Seeders\\

## Knowledge Gaps
- **76 isolated node(s):** `EXCEL_FILE`, `GOOGLE_SHEET`, `ADMIN_PANEL`, `LOCAL_PRODUCTS`, `NEW` (+71 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 1226 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **120 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Product` connect `Product` to `ProductImportItem`, `ProductUpdateQueueService.php`, `Illuminate\Support\Facades\Log`, `Illuminate\Database\Eloquent\Builder`, `ShopLanguage`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `ProductForm.php`, `ProductShopBindingService.php`, `ProductBackups`, `ProductUpdateDeleteActionsTest`, `ProductImportItemsRestoreFromBackupTest.php`, `ProductEditStateBuilderService`, `ProductImportBatchesStatusEnum`, `ProductImportItemsRelationManager.php`, `ProductUpdateBatchesStatusEnum`, `ProductImportItemsRelationManager`, `TestCase`, `ProductUpdateItem`, `Brand`, `Illuminate\Support\Facades\Schema`, `Illuminate\Database\Schema\Blueprint`, `Attribute`, `Shop`, `ProductsTableDeleteQueueTest.php`, `ProductExportItemsStatusEnum`, `integer_value`, `CategoryDescription`, `ProcessProductUpdateItemJob`, `ProductImportItemProductLinkingTest.php`, `Illuminate\Database\Eloquent\Relations\BelongsToMany`, `ProductBatchJobsErrorAuditTest`, `array_value`, `ProcessProductImportBatchJob.php`, `Illuminate\Database\Capsule\Manager`, `ProductBackupRestoreService`, `ProductUpdateQueueService`, `Filament\Tables\Table`, `ProductEditPersistenceService`, `ProcessProductUpdateItemJobTest`, `ProcessProductExportItemJob`, `ProcessProductRestoreBatchJobTest.php`, `ProcessProductDeleteBatchJobDocumentTest`, `ProductForm`, `string_value`, `ProductsTableLocalUpdateQueueTest.php`, `ProductUpdateLocalApplier`, `ProductShopBindingServiceAttributeTranslationTest.php`, `ProcessProductExportItemJobFailureTest.php`, `Throwable`, `ProductSearchTablesTest.php`, `ProcessProductImportBatchJobExcelFullCycleDuplicatesTest`, `ProcessProductExportItemJobShopScopePayloadTest`, `ProductUpdateCatalogEntityResolver`, `Category`, `Illuminate\Http\Client\Response`, `ProductUpdateItemsStatusEnum`, `ProductUpdateBatch`, `ProcessProductUpdateBatchJobDocumentTest`, `ProcessProductImportBatchSeoUrlsLanguagesTest`, `AiTranslationHashCacheServicesTest.php`, `ProcessCatalogProductRestoreBatchJob`, `ProductUpdateInstructionsBuilder.php`, `EditProduct`, `CatalogProductActionsTest`, `ProcessAttributeNameTranslationJob`, `ProductImportItemProductLinkingTest`, `AiTranslationService`, `ProductImportActionsTest`, `.seedSearchData`, `Shop.php`, `ProductNameAiTranslatorService`, `.parent`, `ProductTranslationDispatchTest.php`, `ProductUpdateProductResolver.php`, `{closure#9}`, `EditProductPageTest`, `.test_it_stops_update_flow_when_backup_request_fails`, `.test_it_exports_single_import_product_to_shop_one_via_real_api`, `AttributeDescription`, `Illuminate\Database\Eloquent\Model`, `ProductTranslationDispatchTest`, `Illuminate\Support\Str`?**
  _High betweenness centrality (0.130) - this node is a cross-community bridge._
- **What connects `EXCEL_FILE`, `GOOGLE_SHEET`, `ADMIN_PANEL` to the rest of the system?**
  _76 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `ProductImportItem` be split into smaller, more focused modules?**
  _Cohesion score 0.05851063829787234 - nodes in this community are weakly interconnected._
- **Why does `Shop` connect `Shop` to `ProductEditStateBuilderServiceTest`, `ProductImportActionsTest`, `Illuminate\Support\Facades\Log`, `Illuminate\Database\Eloquent\Builder`, `ShopLanguage`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `Shop.php`, `ProductForm.php`, `ProductShopBindingService.php`, `.parent`, `ProductUpdateDeleteActionsTest`, `ProductImportBatchesStatusEnum`, `ProductImportItemsRelationManager.php`, `{closure#9}`, `ProductImportItemsRelationManager`, `TestCase`, `ProductUpdateItem`, `EditProductPageTest`, `AttributesTable.php`, `ProductDeleteItem`, `Illuminate\Database\Schema\Blueprint`, `.test_it_stops_update_flow_when_backup_request_fails`, `Attribute`, `.test_it_exports_single_import_product_to_shop_one_via_real_api`, `AttributeDescription`, `ProductImportBatch`, `ProductShop`, `InteractsWithShopApiTest.php`, `ProcessProductUpdateItemJob`, `InteractsWithShopApi`, `Illuminate\Database\Eloquent\Relations\BelongsToMany`, `BrandsTable.php`, `ProcessProductImportBatchJob.php`, `CatalogReferenceResourcesTest`, `Filament\Tables\Table`, `ProcessProductUpdateItemJobTest`, `ProcessProductExportItemJob`, `ProcessProductDeleteBatchJobDocumentTest`, `Manufacturer`, `ProductForm`, `string_value`, `CategoriesTable.php`, `Illuminate\Database\Eloquent\Model`, `ProductShopBindingServiceAttributeTranslationTest.php`, `ProcessProductExportItemJobFailureTest.php`, `AdminPagesRenderTest`, `ProcessProductExportItemJobShopScopePayloadTest`, `Category`, `Illuminate\Http\Client\Response`, `ProductUpdateBatch`, `ProcessProductUpdateBatchJobDocumentTest`, `CommonTextFormTrait`, `CatalogProductActionsTest`, `CatalogEntityShopScopedDuplicationTest.php`?**
  _High betweenness centrality (0.110) - this node is a cross-community bridge._
- **Should `CategoryResource` be split into smaller, more focused modules?**
  _Cohesion score 0.11462450592885376 - nodes in this community are weakly interconnected._
- **Why does `ShopLanguage` connect `ShopLanguage` to `ProcessProductImportBatchJobCategoryTreeTest`, `ProductEditStateBuilderServiceTest`, `ProductImportActionsTest`, `Illuminate\Support\Facades\Log`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `Illuminate\Database\Eloquent\Collection`, `ProductForm.php`, `ProductShopBindingService.php`, `ProductEditStateBuilderService`, `ProductImportItemsRelationManager.php`, `.getShopLanguages`, `TestCase`, `EditProductPageTest`, `Brand`, `Illuminate\Database\Schema\Blueprint`, `AttributeDescription`, `Attribute`, `Shop`, `integer_value`, `ShopLanguage.php`, `CategoryDescription`, `.normalizeOrGenerateSeoUrls`, `Illuminate\Database\Eloquent\Relations\BelongsToMany`, `ProcessProductImportBatchJob.php`, `Illuminate\Database\Capsule\Manager`, `ModelReadMethodsTest`, `CatalogReferenceResourcesTest`, `Filament\Tables\Table`, `AiTranslationPromptBuilderService`, `ProductResourceOptionsService.php`, `Manufacturer`, `Illuminate\Support\Collection`, `ProductForm`, `Illuminate\Database\Eloquent\Model`, `string_value`, `ProductUpdateLocalApplier`, `ProductShopBindingServiceAttributeTranslationTest.php`, `AdminPagesRenderTest`, `Category`, `ProductImportPayloadTranslationService`, `ProcessAttributeNameTranslationJob`?**
  _High betweenness centrality (0.051) - this node is a cross-community bridge._
- **Should `Illuminate\Support\Facades\Log` be split into smaller, more focused modules?**
  _Cohesion score 0.12858464384828863 - nodes in this community are weakly interconnected._