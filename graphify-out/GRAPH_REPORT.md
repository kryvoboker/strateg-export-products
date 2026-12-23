# Graph Report - strateg-export-products  (2026-12-23)

## Corpus Check
- 372 files · ~143,444 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 36 file(s) not represented in the graph (top: (none) 18, .xml 9, .neon 7)

## Summary
- 4034 nodes · 9501 edges · 226 communities (102 shown, 124 thin omitted)
- Extraction: 99% EXTRACTED · 1% INFERRED · 0% AMBIGUOUS · INFERRED: 112 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `833e43f8`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- ProductToAttribute
- TestCase
- ProductImportItemProductLinkingTest.php
- ProductsTable.php
- ProcessProductUpdateItemJob.php
- AttributesTable.php
- ProductShopBindingService
- Illuminate\Database\Eloquent\Relations\BelongsTo
- Manufacturer
- Attribute
- ProductImportItem
- ProductBackups
- ProcessProductExportItemJob
- ProcessProductUpdateItemJob
- ShopLanguage
- ProductImportItemsRelationManager.php
- Illuminate\Database\Eloquent\Builder
- ProductImportItemsRelationManager
- ProductUpdateBatchesStatusEnum
- ProductUpdateItem
- Illuminate\Support\Str
- ProductDeleteItem
- Illuminate\Support\Facades\Schema
- Illuminate\Database\Schema\Blueprint
- ProductImportItemProductLinkingTest
- PHPUnit\Framework\TestCase
- Shop
- ProductsTableDeleteQueueTest.php
- Category
- ProductImportBatch
- ManufacturersTable.php
- ProcessAttributeNameTranslationJob
- ProcessProductShopBindingJob
- CommonTextFormTrait
- ProcessProductUpdateBatchJob.php
- ProductShop
- ProcessProductDeleteItemJob
- ProductExportItem
- ProductPayloadBuilderService.php
- EditProduct.php
- ProductsTable
- ProductDeleteQueueService
- InteractsWithShopApi
- Illuminate\Database\Eloquent\Collection
- ProductForm
- ProcessProductExportItemJobShopScopePayloadTest.php
- CategoryDescription
- ProcessProductImportBatchJob
- ProductUpdateBatch
- ProductUpdateBatchResource
- ProcessProductImportBatchJobCategoryTreeTest
- ProcessProductDeleteBatchJob
- Product
- ProcessProductDeleteBatchJob.php
- .parent
- Illuminate\Database\Capsule\Manager
- ProductUpdateQueueService
- Filament\Tables\Table
- User
- SdkClientGuardTest.php
- ShopLanguage.php
- ProductDeleteQueueService.php
- ProductResourceOptionsService.php
- Illuminate\Http\Client\Response
- Illuminate\Database\Eloquent\Model
- Brand
- Illuminate\Support\Collection
- CreateProductImportBatchGoogleSheetsAsyncTest
- ProductDeletesTable.php
- Throwable
- AiTranslationService.php
- ProductShop.php
- ProductBackupRestoreService
- ProductDeleteBatchesStatusEnum
- ProcessProductUpdateBatchJob
- ProductImportBatchResource
- EditProductExternalProductIdTest.php
- ProductDeleteBatch
- ProcessProductExportItemJobFailureTest.php
- ProductUpdateItemsRelationManager
- ManufacturerResource
- ProductExportRecoveryServiceTest
- ProcessProductImportBatchJobAutoBindShopIdTest.php
- CategoryAttributeDeletionCascadeTest.php
- ProcessProductImportBatchJobExcelFullCycleDuplicatesTest
- Filament\Actions\Action
- .seedDeleteItem
- ProductImportItemsDeleteVisibilityTest
- Category.php
- ProductUpdateItemsStatusEnum
- CreateProductDelete
- UserFactory.php
- CreateProductUpdateBatch
- Filament\Resources\Pages\ListRecords
- ProductTableActionService
- SdkClientGuardTest
- ProcessProductExportItemJobShopScopePayloadTest
- ProcessProductImportBatchSeoUrlsLanguagesTest
- ProductBatchErrorAuditServiceTest.php
- ProductExportItemsStatusEnum
- ProductExportRecoveryService.php
- .getShopLanguageOptions
- ListProductUpdateBatches
- UsersTable.php
- AiTranslationHashCacheServicesTest.php
- ProductsTableLocalUpdateQueueTest
- ProductDeleteItemsRelationManager
- 2026_02_19_190100_create_manufacturers_tables.php
- EditProduct
- ManufacturerNameAiTranslatorService
- .test_it_queues_only_products_with_valid_external_backups_and_creates_failed_items_for_others
- ProductImportBatchesStatusEnum
- ProcessProductRestoreBatchJobTest
- autoload-dev
- ProcessCatalogProductRestoreBatchJobTest.php
- ProductSeoKeywordService
- .getShopLanguages
- Filament\Panel
- helpers.php
- AttributeDescriptionAiTranslatorService
- 0001_01_01_000001_create_cache_table.php
- 2026_02_23_124552_add_jsonb_indexes_to_product_delete_items_table.php
- DatabaseSeeder.php
- ViewProductImportBatchItemsPageTest
- .getCategoryOptionsByScope
- NormalizesSeoSlug
- compilerOptions
- package.json
- ProcessProductImportBatchJob.php
- CategoryResource
- CreateProductImportBatch
- AiTranslationService
- ProcessProductRestoreBatchJobTest.php
- Filament\Schemas\Schema
- CategoryDescriptionAiTranslatorService
- ShopResource
- .handle
- ApiTelegramMessageService
- UserResource
- ProductEditPersistenceService
- require
- CreateAttribute.php
- AiDbCachedTranslatorAbstract
- BrandNameAiTranslatorService
- TelegramChatMessageActionEnum
- composer.json
- NamingConventionSniff
- ProductTranslationDispatchTest
- ProductImportPayloadTranslationService
- require-dev
- Longman\TelegramBot\Entities\Update
- scripts
- File
- config
- Strateg Export Products
- ProcessProductImportBatchJobGoogleSheetsAsyncExportTest
- AppServiceProvider.php
- psr-4
- OpenAiRelationsTrait.php
- OpenAiTranslatorService
- ProductImportItemsRestoreFromBackupTest
- Filament\Resources\Pages\CreateRecord
- clear_telephone
- category-children-browser.blade.php
- category-children-browser-node.blade.php
- vite-env.d.ts
- Controller.php
- 2026_02_19_190200_create_brands_tables.php
- 0001_01_01_000002_create_jobs_table.php
- EditProductAttributeNullLanguagePersistenceTest.php
- .normalizeHeaderKey
- .test_it_exports_single_import_product_to_shop_one_via_real_api

## God Nodes (most connected - your core abstractions)
1. `Product` - 230 edges
2. `Shop` - 180 edges
3. `ProductShop` - 123 edges
4. `ProductImportItem` - 122 edges
5. `ProductImportBatch` - 109 edges
6. `ShopLanguage` - 106 edges
7. `Category` - 103 edges
8. `ProcessProductImportBatchJob` - 97 edges
9. `ProductUpdateItem` - 85 edges
10. `TestCase` - 82 edges

## Surprising Connections (you probably didn't know these)
- `{closure#2}()` --calls--> `Shop`  [EXTRACTED]
  app-code/app/app/Filament/Resources/Catalog/Attributes/Schemas/AttributeForm.php → app-code/app/app/Models/Shops/Shop.php
- `{closure#3}()` --references--> `Attribute`  [EXTRACTED]
  app-code/app/app/Filament/Resources/Catalog/Attributes/Tables/AttributesTable.php → app-code/app/app/Models/Attributes/Attribute.php
- `{closure#6}()` --references--> `Attribute`  [EXTRACTED]
  app-code/app/app/Filament/Resources/Catalog/Attributes/Tables/AttributesTable.php → app-code/app/app/Models/Attributes/Attribute.php
- `{closure#7}()` --references--> `Attribute`  [EXTRACTED]
  app-code/app/app/Filament/Resources/Catalog/Attributes/Tables/AttributesTable.php → app-code/app/app/Models/Attributes/Attribute.php
- `{closure#8}()` --calls--> `Shop`  [EXTRACTED]
  app-code/app/app/Filament/Resources/Catalog/Attributes/Tables/AttributesTable.php → app-code/app/app/Models/Shops/Shop.php

## Import Cycles
- None detected.

## Communities (226 total, 124 thin omitted)

### Community 0 - "ProductToAttribute"
Cohesion: 0.04
Nodes (22): {closure#18}(), ProductDiscount, ProductImage, ProductSpecial, ProductToAttribute, {closure#19}(), {closure#1}(), {closure#11}() (+14 more)

### Community 1 - "TestCase"
Cohesion: 0.04
Nodes (34): CategoryFormExternalCategoryIdTest, {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}() (+26 more)

### Community 3 - "ProductsTable.php"
Cohesion: 0.04
Nodes (36): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#16}(), {closure#17}(), {closure#18}() (+28 more)

### Community 4 - "ProcessProductUpdateItemJob.php"
Cohesion: 0.11
Nodes (4): ProcessCatalogProductRestoreBatchJob, ProcessProductRestoreBatchJob, ProcessProductTranslationJob, ProductPayloadBuilderService

### Community 5 - "AttributesTable.php"
Cohesion: 0.11
Nodes (11): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+3 more)

### Community 6 - "ProductShopBindingService"
Cohesion: 0.08
Nodes (3): {closure#11}(), {closure#4}(), ProductShopBindingService

### Community 7 - "Illuminate\Database\Eloquent\Relations\BelongsTo"
Cohesion: 0.05
Nodes (5): {closure#2}(), AttributeShop, BrandShop, CategoryShop, ManufacturerShop

### Community 8 - "Manufacturer"
Cohesion: 0.09
Nodes (5): CategoryProduct, Manufacturer, ProductToManufacturerBrand, {closure#8}(), ProductShopBindingServiceExternalMappingsTest

### Community 9 - "Attribute"
Cohesion: 0.06
Nodes (11): {closure#20}(), Attribute, AttributeDescription, BrandDescription, ManufacturerDescription, ProductDescription, {closure#12}(), {closure#26}() (+3 more)

### Community 10 - "ProductImportItem"
Cohesion: 0.06
Nodes (24): {closure#10}(), {closure#11}(), {closure#12}(), {closure#14}(), {closure#21}(), {closure#22}(), {closure#31}(), {closure#33}() (+16 more)

### Community 11 - "ProductBackups"
Cohesion: 0.10
Nodes (3): ProductBackups, channel(), ProductBackupsRetentionTest

### Community 15 - "ShopLanguage"
Cohesion: 0.05
Nodes (19): {closure#112}(), {closure#16}(), SeoUrl, ShopLanguage, {closure#1}(), {closure#16}(), ProductEditStateBuilderService, {closure#13}() (+11 more)

### Community 16 - "ProductImportItemsRelationManager.php"
Cohesion: 0.03
Nodes (4): {closure#24}(), {closure#63}(), {closure#70}(), {closure#74}()

### Community 17 - "Illuminate\Database\Eloquent\Builder"
Cohesion: 0.04
Nodes (45): {closure#14}(), {closure#15}(), {closure#20}(), {closure#21}(), {closure#23}(), {closure#24}(), {closure#29}(), {closure#32}() (+37 more)

### Community 18 - "ProductImportItemsRelationManager"
Cohesion: 0.07
Nodes (9): {closure#108}(), {closure#23}(), {closure#36}(), {closure#40}(), {closure#41}(), {closure#44}(), {closure#92}(), ProductImportItemsRelationManager (+1 more)

### Community 19 - "ProductUpdateBatchesStatusEnum"
Cohesion: 0.06
Nodes (22): ProductUpdateBatchesSourceTypeEnum, CSV_FILE, EDIT_PRODUCT_API, EXCEL_FILE, GOOGLE_SHEET, LOCAL_PRODUCTS, ProductUpdateBatchesStatusEnum, CANCELED (+14 more)

### Community 20 - "ProductUpdateItem"
Cohesion: 0.06
Nodes (21): {closure#10}(), {closure#12}(), {closure#14}(), {closure#16}(), {closure#17}(), {closure#18}(), {closure#19}(), {closure#20}() (+13 more)

### Community 21 - "Illuminate\Support\Str"
Cohesion: 0.06
Nodes (8): {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}(), {closure#1}(), AiTranslationCacheRelationTrait, DescriptionsTrait, SeoUrlRelationTrait

### Community 23 - "ProductDeleteItem"
Cohesion: 0.11
Nodes (14): {closure#1}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#3}(), {closure#4}(), {closure#5}() (+6 more)

### Community 24 - "Illuminate\Support\Facades\Schema"
Cohesion: 0.02
Nodes (32): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#1}(), {closure#1}(), {closure#1}(), {closure#1}() (+24 more)

### Community 25 - "Illuminate\Database\Schema\Blueprint"
Cohesion: 0.04
Nodes (96): {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#17}() (+88 more)

### Community 27 - "PHPUnit\Framework\TestCase"
Cohesion: 0.17
Nodes (4): EditProductImmutableFieldsTest, ProductFormImmutableFieldsTest, ExampleTest, ProductUpdateItemsNoInlineEditTest

### Community 28 - "Shop"
Cohesion: 0.10
Nodes (3): ProcessCatalogProductRestoreItemJob, Shop, ProductShopReadModelTest

### Community 29 - "ProductsTableDeleteQueueTest.php"
Cohesion: 0.09
Nodes (3): channel(), ProductsTableDeleteQueueTest, setUser()

### Community 30 - "Category"
Cohesion: 0.06
Nodes (17): CategoriesTable, {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}() (+9 more)

### Community 31 - "ProductImportBatch"
Cohesion: 0.06
Nodes (21): {closure#2}(), {closure#3}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}() (+13 more)

### Community 32 - "ManufacturersTable.php"
Cohesion: 0.12
Nodes (11): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+3 more)

### Community 33 - "ProcessAttributeNameTranslationJob"
Cohesion: 0.11
Nodes (3): EditAttribute, CreateProduct, ProcessAttributeNameTranslationJob

### Community 34 - "ProcessProductShopBindingJob"
Cohesion: 0.11
Nodes (5): ProcessProductShopBindingJob, channel(), ProcessProductShopBindingJobLoggingTest, ProcessProductShopBindingJobTest, ProductShopBindingQueueServiceTest

### Community 35 - "CommonTextFormTrait"
Cohesion: 0.09
Nodes (7): ShopLanguagesRelationManager, ShopForm, CommonTextFormTrait, DateFormTrait, ImageFormTrait, ToggleCheckboxFormTrait, UserForm

### Community 37 - "ProductShop"
Cohesion: 0.07
Nodes (10): {closure#41}(), {closure#45}(), {closure#69}(), {closure#76}(), {closure#13}(), {closure#20}(), {closure#52}(), {closure#9}() (+2 more)

### Community 39 - "ProductExportItem"
Cohesion: 0.09
Nodes (7): {closure#4}(), ProductExportItem, {closure#1}(), ProductExportBatchStatusService, {closure#3}(), ProductExportQueueService, ProductExportQueueServiceTest

### Community 40 - "ProductPayloadBuilderService.php"
Cohesion: 0.09
Nodes (8): {closure#10}(), {closure#11}(), {closure#15}(), {closure#18}(), {closure#2}(), {closure#20}(), {closure#23}(), {closure#3}()

### Community 44 - "InteractsWithShopApi"
Cohesion: 0.16
Nodes (3): {closure#1}(), InteractsWithShopApi, validate_url()

### Community 45 - "Illuminate\Database\Eloquent\Collection"
Cohesion: 0.13
Nodes (6): {closure#20}(), {closure#52}(), {closure#54}(), {closure#56}(), {closure#58}(), {closure#60}()

### Community 47 - "ProcessProductExportItemJobShopScopePayloadTest.php"
Cohesion: 0.07
Nodes (24): {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#17}() (+16 more)

### Community 48 - "CategoryDescription"
Cohesion: 0.12
Nodes (3): {closure#7}(), CategoryDescription, ProductSearchTablesTest

### Community 50 - "ProductUpdateBatch"
Cohesion: 0.08
Nodes (11): {closure#2}(), {closure#3}(), {closure#10}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+3 more)

### Community 51 - "ProductUpdateBatchResource"
Cohesion: 0.17
Nodes (4): ProductUpdateBatchResource, {closure#7}(), {closure#8}(), ProductUpdateBatchesTable

### Community 56 - "Product"
Cohesion: 0.07
Nodes (11): {closure#1}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#17}(), {closure#18}(), {closure#19}(), {closure#2}() (+3 more)

### Community 57 - "ProcessProductDeleteBatchJob.php"
Cohesion: 0.12
Nodes (5): ProductDeleteItemsStatusEnum, DELETED, FAILED, NEW, PROCESSING

### Community 62 - "Filament\Tables\Table"
Cohesion: 0.08
Nodes (11): AdminNavigationGroupEnum, Catalog, ProductManagement, Shops, Users, AttributeResource, AttributesTable, BrandResource (+3 more)

### Community 64 - "SdkClientGuardTest.php"
Cohesion: 0.18
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 65 - "ShopLanguage.php"
Cohesion: 0.14
Nodes (7): {closure#1}(), {closure#2}(), {closure#4}(), {closure#5}(), {closure#8}(), {closure#9}(), OpenAiRateLimiterService

### Community 66 - "ProductDeleteQueueService.php"
Cohesion: 0.15
Nodes (6): ProductDeleteBatchesSourceTypeEnum, ADMIN_PANEL, EXCEL_FILE, GOOGLE_SHEET, LOCAL_PRODUCTS, NormalizesProductServiceInput

### Community 67 - "ProductResourceOptionsService.php"
Cohesion: 0.05
Nodes (10): {closure#1}(), {closure#11}(), {closure#14}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#7}() (+2 more)

### Community 68 - "Illuminate\Http\Client\Response"
Cohesion: 0.26
Nodes (6): {closure#1}(), {closure#1}(), {closure#2}(), {closure#5}(), {closure#4}(), {closure#5}()

### Community 69 - "Illuminate\Database\Eloquent\Model"
Cohesion: 0.06
Nodes (8): EditBrand, EditCategory, EditManufacturer, EditProductDelete, EditShopLanguage, EditPageTrait, ProcessCategoryNameTranslationJob, UserGroupToShop

### Community 70 - "Brand"
Cohesion: 0.08
Nodes (15): BrandsTable, {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#3}(), {closure#4}(), {closure#5}() (+7 more)

### Community 71 - "Illuminate\Support\Collection"
Cohesion: 0.11
Nodes (9): {closure#15}(), {closure#16}(), {closure#8}(), {closure#9}(), {closure#22}(), {closure#26}(), {closure#29}(), {closure#13}() (+1 more)

### Community 73 - "ProductDeletesTable.php"
Cohesion: 0.14
Nodes (6): ProductDeleteResource, {closure#3}(), {closure#5}(), {closure#6}(), {closure#7}(), ProductDeletesTable

### Community 77 - "AiTranslationService.php"
Cohesion: 0.13
Nodes (3): CategoryNameAiTranslatorService, ManufacturerDescriptionAiTranslatorService, ProductAttributeTextAiTranslatorService

### Community 79 - "ProductBackupRestoreService"
Cohesion: 0.16
Nodes (4): normalize_array_payload(), ProductBackupRestoreService, channel(), ProductBackupRestoreServiceUnusedSelectionTest

### Community 80 - "ProductDeleteBatchesStatusEnum"
Cohesion: 0.25
Nodes (7): ProductDeleteBatchesStatusEnum, CANCELED, COMPLETED, FAILED, NEW, PARTIAL_FAILED, PROCESSING

### Community 81 - "ProcessProductUpdateBatchJob"
Cohesion: 0.08
Nodes (3): ProcessProductUpdateBatchJob, ProcessProductUpdateBatchJobLocalCreateOnMissingTest, ProductUpdateInstructionsLogicTest

### Community 84 - "ProductDeleteBatch"
Cohesion: 0.13
Nodes (5): {closure#2}(), {closure#3}(), {closure#4}(), ProductDeleteBatch, ProductDeleteQueueServiceTest

### Community 85 - "ProcessProductExportItemJobFailureTest.php"
Cohesion: 0.05
Nodes (44): {closure#1}(), {closure#1}(), {closure#10}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+36 more)

### Community 86 - "ProductUpdateItemsRelationManager"
Cohesion: 0.21
Nodes (3): {closure#11}(), ProductUpdateItemsRelationManager, ProductUpdateItemsDeleteVisibilityTest

### Community 87 - "ManufacturerResource"
Cohesion: 0.10
Nodes (5): ManufacturerResource, CreateManufacturer, ListManufacturers, ManufacturerForm, ManufacturersTable

### Community 91 - "CategoryAttributeDeletionCascadeTest.php"
Cohesion: 0.17
Nodes (8): CategoryAttributeDeletionCascadeTest, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}()

### Community 96 - "Category.php"
Cohesion: 0.24
Nodes (6): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}()

### Community 98 - "ProductUpdateItemsStatusEnum"
Cohesion: 0.12
Nodes (8): ProductUpdateItemsStatusEnum, FAILED, NEW, NORMALIZED, NOT_QUEUED, PROCESSING, SUCCESSED, {closure#3}()

### Community 103 - "Filament\Resources\Pages\ListRecords"
Cohesion: 0.08
Nodes (7): ListAttributes, ListBrands, ListProducts, ListProductDeletes, ListShopLanguages, ListShops, ListUsers

### Community 108 - "ProductBatchErrorAuditServiceTest.php"
Cohesion: 0.22
Nodes (4): {closure#1}(), {closure#2}(), {closure#3}(), ProductBatchErrorAuditServiceTest

### Community 109 - "ProductExportItemsStatusEnum"
Cohesion: 0.08
Nodes (18): ProductExportItemsStatusEnum, EXPORTED, FAILED, NORMALIZED, PARTIAL_FAILED, PROCESSING, QUEUED, {closure#1}() (+10 more)

### Community 110 - "ProductExportRecoveryService.php"
Cohesion: 0.13
Nodes (5): ProcessQueueOnceCommand, RecoverStaleProductExportsCommand, {closure#1}(), {closure#2}(), ProductExportRecoveryService

### Community 112 - "ListProductUpdateBatches"
Cohesion: 0.09
Nodes (11): {closure#1}(), {closure#2}(), ViewProductDeleteBatch, {closure#1}(), {closure#2}(), ViewProductImportBatch, ListProductUpdateBatches, {closure#1}() (+3 more)

### Community 113 - "UsersTable.php"
Cohesion: 0.10
Nodes (10): ShopLanguagesTable, ShopsTable, BooleanFilterTrait, FieldOptionResolverTrait, BooleanTableTrait, CommonTextTableTrait, DateTableTrait, ImageTableTrait (+2 more)

### Community 117 - "2026_02_19_190100_create_manufacturers_tables.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 118 - "EditProduct"
Cohesion: 0.10
Nodes (4): {closure#3}(), EditProduct, EditProductApiSaveSanitizationTest, EditProductAttributeNullLanguagePersistenceTest

### Community 122 - "ProductImportBatchesStatusEnum"
Cohesion: 0.04
Nodes (34): ProductImportBatchesSourceTypeEnum, ADMIN_PANEL, CSV_FILE, EXCEL_FILE, GOOGLE_SHEET, ProductImportBatchesStatusEnum, CANCELED, COMPLETED (+26 more)

### Community 124 - "autoload-dev"
Cohesion: 0.67
Nodes (3): autoload-dev, psr-4, Tests\\

### Community 125 - "ProcessCatalogProductRestoreBatchJobTest.php"
Cohesion: 0.29
Nodes (6): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}()

### Community 129 - "helpers.php"
Cohesion: 0.07
Nodes (22): {closure#11}(), {closure#12}(), {closure#24}(), decode_html_entities(), escape_special_html(), from_json(), get_now_date(), json_decode_throw() (+14 more)

### Community 143 - "NormalizesSeoSlug"
Cohesion: 0.13
Nodes (7): HasCyrillicTransliterationMaps, NormalizesSeoSlug, DefaultSeoSlugService, DeSeoSlugService, EnSeoSlugService, RuSeoSlugService, UaSeoSlugService

### Community 146 - "compilerOptions"
Cohesion: 0.07
Nodes (29): compilerOptions, allowImportingTsExtensions, allowJs, allowSyntheticDefaultImports, baseUrl, declaration, downlevelIteration, esModuleInterop (+21 more)

### Community 149 - "package.json"
Cohesion: 0.07
Nodes (27): author, email, name, devDependencies, concurrently, laravel-vite-plugin, tailwindcss, @tailwindcss/vite (+19 more)

### Community 160 - "ProcessProductImportBatchJob.php"
Cohesion: 0.07
Nodes (5): ProductImportAttributePairsException, {closure#6}(), {closure#8}(), AiPromptHasherService, {closure#1}()

### Community 168 - "CategoryResource"
Cohesion: 0.08
Nodes (6): CategoryResource, CreateCategory, {closure#5}(), {closure#6}(), ListCategories, CategoryForm

### Community 174 - "AiTranslationService"
Cohesion: 0.11
Nodes (3): AiTranslationService, ProductDescriptionAiTranslatorService, AiTranslationServiceRoutingTest

### Community 178 - "ProcessProductRestoreBatchJobTest.php"
Cohesion: 0.11
Nodes (13): channel(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#2}(), {closure#3}(), {closure#4}() (+5 more)

### Community 190 - "Filament\Schemas\Schema"
Cohesion: 0.04
Nodes (10): {closure#2}(), BrandForm, {closure#2}(), {closure#3}(), {closure#7}(), {closure#2}(), ProductDeleteForm, ProductImportBatchForm (+2 more)

### Community 193 - "ShopResource"
Cohesion: 0.14
Nodes (3): CreateShop, EditShop, ShopResource

### Community 199 - ".handle"
Cohesion: 0.15
Nodes (7): LogFilamentErrors, SetDefaultLocalePrefix, get_allowed_locales(), string_to_array(), {closure#1}(), {closure#2}(), {closure#3}()

### Community 203 - "UserResource"
Cohesion: 0.14
Nodes (3): CreateUser, EditUser, UserResource

### Community 205 - "require"
Cohesion: 0.13
Nodes (15): require, ext-pdo, ext-xhprof, filament/filament, laravel/framework, laravel-lang/lang, laravel/tinker, livewire/livewire (+7 more)

### Community 214 - "TelegramChatMessageActionEnum"
Cohesion: 0.15
Nodes (12): TelegramChatMessageActionEnum, CHOOSE_STICKER, FIND_LOCATION, RECORD_VIDEO, RECORD_VIDEO_NOTE, RECORD_VOICE, TYPING, UPLOAD_DOCUMENT (+4 more)

### Community 215 - "composer.json"
Cohesion: 0.15
Nodes (12): authors, description, extra, laravel, keywords, dont-discover, license, minimum-stability (+4 more)

### Community 219 - "ProductImportPayloadTranslationService"
Cohesion: 0.12
Nodes (3): AiTranslationPromptBuilderService, ProductImportPayloadTranslationService, FakeAiTranslationService

### Community 227 - "require-dev"
Cohesion: 0.18
Nodes (11): require-dev, barryvdh/laravel-debugbar, fakerphp/faker, filament/upgrade, larastan/larastan, laravel/pail, laravel/pint, laravel/sail (+3 more)

### Community 232 - "Longman\TelegramBot\Entities\Update"
Cohesion: 0.33
Nodes (5): get_telegram_doc(), get_telegram_message(), get_telegram_photo(), is_telegram_has_doc(), is_telegram_has_photo()

### Community 237 - "scripts"
Cohesion: 0.20
Nodes (10): scripts, dev, post-autoload-dump, post-create-project-cmd, post-install-cmd, post-root-package-install, post-update-cmd, pre-package-uninstall (+2 more)

### Community 245 - "config"
Cohesion: 0.29
Nodes (7): pestphp/pest-plugin, php-http/discovery, config, allow-plugins, optimize-autoloader, preferred-install, sort-packages

### Community 246 - "Strateg Export Products"
Cohesion: 0.29
Nodes (6): Development, Frontend, Production, Stop Containers, Strateg Export Products, Tests

### Community 249 - "psr-4"
Cohesion: 0.33
Nodes (6): autoload, files, psr-4, App\\, Database\\Factories\\, Database\\Seeders\\

### Community 256 - "OpenAiTranslatorService"
Cohesion: 0.18
Nodes (3): OpenAiTranslatorService, AttributeNameAiTranslatorService, BrandDescriptionAiTranslatorService

### Community 258 - "Filament\Resources\Pages\CreateRecord"
Cohesion: 0.13
Nodes (3): CreateBrand, CreateShopLanguage, CommonTrait

### Community 262 - "clear_telephone"
Cohesion: 0.50
Nodes (4): {closure#1}(), {closure#2}(), clear_telephone(), parse_telephone()

### Community 337 - "2026_02_19_190200_create_brands_tables.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 341 - "0001_01_01_000002_create_jobs_table.php"
Cohesion: 0.11
Nodes (7): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}()

### Community 345 - "EditProductAttributeNullLanguagePersistenceTest.php"
Cohesion: 0.40
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 346 - ".normalizeHeaderKey"
Cohesion: 0.33
Nodes (3): {closure#21}(), {closure#22}(), {closure#4}()

## Knowledge Gaps
- **76 isolated node(s):** `EXCEL_FILE`, `GOOGLE_SHEET`, `ADMIN_PANEL`, `LOCAL_PRODUCTS`, `NEW` (+71 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 1330 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **124 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Product` connect `Product` to `ProductToAttribute`, `TestCase`, `ProductImportItemsRestoreFromBackupTest`, `ProductsTable.php`, `ProcessProductUpdateItemJob.php`, `ProductImportItemProductLinkingTest.php`, `ProductShopBindingService`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `Manufacturer`, `Attribute`, `ProductImportItem`, `ProductBackups`, `ProcessProductExportItemJob`, `ProductImportItemsRestoreFromBackupTest.php`, `ProcessProductUpdateItemJob`, `ShopLanguage`, `ProductImportItemsRelationManager.php`, `ProductImportItemsRelationManager`, `ProductUpdateBatchesStatusEnum`, `Illuminate\Support\Str`, `ProductShopBindingServiceAttributeTranslationTest.php`, `Illuminate\Database\Schema\Blueprint`, `ProductImportItemProductLinkingTest`, `PHPUnit\Framework\TestCase`, `Shop`, `ProductsTableDeleteQueueTest.php`, `ProcessProductImportBatchJob.php`, `ProcessAttributeNameTranslationJob`, `ProcessProductUpdateBatchJob.php`, `ProductShop`, `ProcessProductDeleteItemJob`, `ProductPayloadBuilderService.php`, `EditProduct.php`, `ProductsTable`, `ProductForm`, `AiTranslationService`, `ProcessProductExportItemJobShopScopePayloadTest.php`, `ProcessProductImportBatchJob`, `ProductUpdateBatch`, `ProcessProductRestoreBatchJobTest.php`, `CategoryDescription`, `Illuminate\Database\Eloquent\Relations\HasMany`, `ProductSearchTablesTest.php`, `ProcessProductDeleteBatchJob`, `ProcessProductDeleteBatchJob.php`, `.parent`, `Illuminate\Database\Capsule\Manager`, `ProductUpdateQueueService`, `Filament\Tables\Table`, `Illuminate\Database\Eloquent\Model`, `Illuminate\Support\Collection`, `Throwable`, `Illuminate\Database\Eloquent\Relations\BelongsToMany`, `ProductEditPersistenceService`, `AiTranslationService.php`, `ProductBackupRestoreService`, `ProcessProductUpdateBatchJob`, `ProcessProductExportItemJobFailureTest.php`, `ProductTranslationDispatchTest`, `ProcessProductImportBatchJobExcelFullCycleDuplicatesTest`, `Filament\Actions\Action`, `.seedDeleteItem`, `.test_it_exports_single_import_product_to_shop_one_via_real_api`, `Category.php`, `ProductUpdateItemsStatusEnum`, `ProductTableActionService`, `ProcessProductExportItemJobShopScopePayloadTest`, `ProcessProductImportBatchSeoUrlsLanguagesTest`, `ProductExportItemsStatusEnum`, `AiTranslationHashCacheServicesTest.php`, `ProductsTableLocalUpdateQueueTest`, `EditProduct`, `.test_it_queues_only_products_with_valid_external_backups_and_creates_failed_items_for_others`, `ProductImportBatchesStatusEnum`, `ProcessProductRestoreBatchJobTest`, `ProcessCatalogProductRestoreBatchJobTest.php`?**
  _High betweenness centrality (0.089) - this node is a cross-community bridge._
- **What connects `EXCEL_FILE`, `GOOGLE_SHEET`, `ADMIN_PANEL` to the rest of the system?**
  _76 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `ProductToAttribute` be split into smaller, more focused modules?**
  _Cohesion score 0.040825285338015806 - nodes in this community are weakly interconnected._
- **Why does `Shop` connect `Shop` to `TestCase`, `ProductsTable.php`, `ProcessProductUpdateItemJob.php`, `AttributesTable.php`, `ProductShopBindingService`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `Attribute`, `ProductImportItem`, `ProcessProductExportItemJob`, `ProcessProductUpdateItemJob`, `ShopLanguage`, `ProductImportItemsRelationManager.php`, `ProductImportItemsRelationManager`, `ProductUpdateItem`, `Illuminate\Support\Str`, `ProductShopBindingServiceAttributeTranslationTest.php`, `ProductDeleteItem`, `Illuminate\Database\Schema\Blueprint`, `Category`, `ProductImportBatch`, `ManufacturersTable.php`, `ProcessProductImportBatchJob.php`, `CommonTextFormTrait`, `ProductShop`, `ProcessProductDeleteItemJob`, `InteractsWithShopApi`, `ProductForm`, `ProcessProductExportItemJobShopScopePayloadTest.php`, `ProcessProductImportBatchJob`, `ProductUpdateBatch`, `Illuminate\Database\Eloquent\Relations\HasMany`, `Product`, `Filament\Tables\Table`, `Filament\Schemas\Schema`, `Illuminate\Database\Eloquent\Model`, `Brand`, `Illuminate\Database\Eloquent\Relations\BelongsToMany`, `ProductShop.php`, `ProcessProductExportItemJobFailureTest.php`, `.seedDeleteItem`, `.test_it_exports_single_import_product_to_shop_one_via_real_api`, `Category.php`, `CatalogEntityShopScopedDuplicationTest.php`, `ProcessProductExportItemJobShopScopePayloadTest`, `ProductExportItemsStatusEnum`, `.test_it_queues_only_products_with_valid_external_backups_and_creates_failed_items_for_others`, `ProductImportBatchesStatusEnum`, `ProcessCatalogProductRestoreBatchJobTest.php`?**
  _High betweenness centrality (0.078) - this node is a cross-community bridge._
- **Should `TestCase` be split into smaller, more focused modules?**
  _Cohesion score 0.036435469710272166 - nodes in this community are weakly interconnected._
- **Why does `ProductShop` connect `ProductShop` to `ProductToAttribute`, `TestCase`, `ProductsTable.php`, `ProcessProductUpdateItemJob.php`, `ProductShopBindingService`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `Attribute`, `ProductImportItem`, `ProcessProductExportItemJob`, `ProcessProductUpdateItemJob`, `ShopLanguage`, `ProductImportItemsRelationManager.php`, `ProductImportItemsRelationManager`, `ProductUpdateItem`, `Illuminate\Support\Str`, `ProductShopBindingServiceAttributeTranslationTest.php`, `Illuminate\Database\Schema\Blueprint`, `Shop`, `ProcessAttributeNameTranslationJob`, `ProcessProductUpdateBatchJob.php`, `ProcessProductDeleteItemJob`, `ProductExportItem`, `ProductPayloadBuilderService.php`, `EditProduct.php`, `ProductsTable`, `ProductDeleteQueueService`, `ProductForm`, `CategoryDescription`, `ProductUpdateBatch`, `ProductSearchTablesTest.php`, `ProcessProductDeleteBatchJob`, `Product`, `ProcessProductDeleteBatchJob.php`, `ProductUpdateQueueService`, `ProductDeleteQueueService.php`, `Illuminate\Database\Eloquent\Model`, `Illuminate\Support\Collection`, `ProductEditPersistenceService`, `ProductShop.php`, `ProcessProductUpdateBatchJob`, `EditProductExternalProductIdTest.php`, `ProcessProductExportItemJobFailureTest.php`, `.seedDeleteItem`, `.test_it_exports_single_import_product_to_shop_one_via_real_api`, `ProductUpdateItemsStatusEnum`, `ProductTableActionService`, `ProductExportItemsStatusEnum`, `EditProduct`, `.test_it_queues_only_products_with_valid_external_backups_and_creates_failed_items_for_others`, `ProductImportBatchesStatusEnum`, `ProcessCatalogProductRestoreBatchJobTest.php`?**
  _High betweenness centrality (0.044) - this node is a cross-community bridge._
- **Should `ProductImportItemProductLinkingTest.php` be split into smaller, more focused modules?**
  _Cohesion score 0.1111111111111111 - nodes in this community are weakly interconnected._