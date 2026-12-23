# Graph Report - strateg-export-products  (2026-12-23)

## Corpus Check
- 375 files · ~140,310 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 37 file(s) not represented in the graph (top: (none) 19, .xml 9, .neon 7)

## Summary
- 4078 nodes · 9666 edges · 212 communities (103 shown, 109 thin omitted)
- Extraction: 99% EXTRACTED · 1% INFERRED · 0% AMBIGUOUS · INFERRED: 115 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `90a5433c`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- ProductToAttribute
- TestCase
- PHPUnit\Framework\TestCase
- ProductsTable.php
- ProcessProductUpdateItemJob.php
- Attribute
- ProductShopBindingService
- Illuminate\Database\Eloquent\Relations\BelongsTo
- Brand
- AttributeDescription
- ProductImportItem
- ProductBackups
- ProcessProductExportItemJob
- ProductImportItemsRestoreFromBackupTest.php
- ProcessProductUpdateItemJob
- ProductShopBindingService.php
- ProductImportItemsRelationManager.php
- ProcessProductImportBatchJobExcelFullCycleDuplicatesTest.php
- ProductImportItemsRelationManager
- ProductUpdateBatchesStatusEnum
- ProductUpdateItem
- RuntimeException
- ProductDeleteItem
- Illuminate\Support\Facades\Schema
- Illuminate\Database\Schema\Blueprint
- CategoryForm.php
- AttributesTable.php
- ProcessCatalogProductRestoreItemJob
- ProductsTableDeleteQueueTest.php
- Category
- ProductImportBatch
- Manufacturer
- ProcessAttributeNameTranslationJob
- ProcessProductShopBindingJob
- ShopLanguagesRelationManager.php
- ProcessProductUpdateBatchJob.php
- ProductShop
- Illuminate\Http\Client\Response
- ProductExportItem
- ProductPayloadBuilderService.php
- EditProduct.php
- ProductsTable
- ProductDeleteResource
- InteractsWithShopApi
- Illuminate\Database\Eloquent\Collection
- ProductForm
- ProductUpdateQueueService.php
- CategoryProduct
- ProcessProductImportBatchJob
- ProductUpdateBatch
- Category.php
- ProcessProductImportBatchJob.php
- Filament\Forms\Components\DateTimePicker
- ProcessProductDeleteBatchJob
- Product
- Illuminate\Support\Str
- AiTranslationHashCacheServicesTest.php
- Illuminate\Database\Capsule\Manager
- ProductUpdateQueueService
- ProductShopBindingServiceExternalMappingsTest.php
- Filament\Tables\Table
- User
- SdkClientGuardTest.php
- ShopLanguage.php
- ProductDeleteBatchesSourceTypeEnum
- ShopLanguage
- ProductUpdateBatchResource
- Filament\Resources\Pages\EditRecord
- BrandsTable.php
- Illuminate\Support\Collection
- CreateProductImportBatchGoogleSheetsAsyncTest
- ProductResourceOptionsService.php
- Throwable
- EditProductAttributeNullLanguagePersistenceTest.php
- Shop
- AiTranslationService.php
- ProductShop.php
- SdkClientGuardTest
- ProcessProductUpdateBatchJob
- FakeAiTranslationService
- ProductBackups.php
- ProductDeleteBatch
- ProcessProductExportItemJobFailureTest.php
- ProductUpdateItemsRelationManager
- 2026_02_19_190100_create_manufacturers_tables.php
- ProductExportRecoveryServiceTest
- ProductDeleteQueueService
- ManufacturerNameAiTranslatorService
- CategoryNameAiTranslatorService
- ProcessProductImportBatchJobExcelFullCycleDuplicatesTest
- 2025_12_05_104745_create_seo_urls_table.php
- .seedDeleteItem
- ProductImportItemsDeleteVisibilityTest
- ProductDeleteBatchesStatusEnum
- 2025_12_05_114046_create_product_to_attributes_table.php
- ProductUpdateItemsStatusEnum
- OpaChirikPanelProvider.php
- CreateProductDelete
- UserFactory.php
- CreateProductUpdateBatch
- Filament\Resources\Pages\ListRecords
- BatchErrorLogDownloadTest.php
- ProductExportItem.php
- ProcessProductExportItemJobShopScopePayloadTest
- ProcessProductImportBatchSeoUrlsLanguagesTest
- ProductBatchErrorAuditServiceTest
- ListProductUpdateBatches
- ProductExportRecoveryService.php
- .getShopLanguageOptions
- Filament\Actions\Action
- UsersTable.php
- ProductBatchErrorAuditServiceTest.php
- ProductBatchJobsErrorAuditTest
- ProductRestoreQueueServiceTest
- .getBrandOptionsByScope
- EditProduct
- ProductExportItemsStatusEnum
- autoload-dev
- ProductExportQueueService.php
- bootstrap/app.php
- helpers.php
- OpenAiTranslatorService
- 0001_01_01_000000_create_users_table.php
- 2026_02_23_124552_add_jsonb_indexes_to_product_delete_items_table.php
- ManufacturerDescriptionAiTranslatorService
- .parent
- ProductNameAiTranslatorService
- NormalizesSeoSlug
- compilerOptions
- package.json
- .getCategoryOptionsByScope
- ProductImportBatchesSourceTypeEnum
- CategoryResource
- CreateProductImportBatch
- AiTranslationService
- ProcessProductRestoreBatchJobTest.php
- Filament\Schemas\Schema
- ShopResource
- .handle
- ApiTelegramMessageService
- UserResource
- ProductEditPersistenceService
- require
- AiDbCachedTranslatorAbstract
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
- Illuminate\Database\Eloquent\Model
- clear_telephone
- category-children-browser.blade.php
- category-children-browser-node.blade.php
- vite-env.d.ts
- Controller.php
- 2026_02_19_190200_create_brands_tables.php
- 2025_12_04_215352_add_jsonb_indexes_to_product_import_items_table.php

## God Nodes (most connected - your core abstractions)
1. `Product` - 232 edges
2. `Shop` - 180 edges
3. `ProductImportItem` - 125 edges
4. `ProductShop` - 123 edges
5. `ProductImportBatch` - 117 edges
6. `ShopLanguage` - 106 edges
7. `Category` - 103 edges
8. `ProcessProductImportBatchJob` - 101 edges
9. `TestCase` - 86 edges
10. `ProductUpdateItem` - 85 edges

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

## Communities (212 total, 109 thin omitted)

### Community 0 - "ProductToAttribute"
Cohesion: 0.04
Nodes (22): {closure#18}(), ProductDiscount, ProductImage, ProductSpecial, ProductToAttribute, {closure#18}(), {closure#11}(), {closure#12}() (+14 more)

### Community 1 - "TestCase"
Cohesion: 0.04
Nodes (35): CategoryFormExternalCategoryIdTest, {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}() (+27 more)

### Community 2 - "PHPUnit\Framework\TestCase"
Cohesion: 0.07
Nodes (6): EditProductImmutableFieldsTest, ProductFormAttributeTabsFallbackTest, ProductFormImmutableFieldsTest, ExampleTest, ProductUpdateItemsNoInlineEditTest, {closure#4}()

### Community 3 - "ProductsTable.php"
Cohesion: 0.06
Nodes (33): {closure#1}(), {closure#14}(), {closure#15}(), {closure#17}(), {closure#18}(), {closure#20}(), {closure#21}(), {closure#23}() (+25 more)

### Community 4 - "ProcessProductUpdateItemJob.php"
Cohesion: 0.10
Nodes (6): ProcessCatalogProductRestoreBatchJob, ProcessCategoryNameTranslationJob, ProcessProductRestoreBatchJob, ProcessProductTranslationJob, ProductPayloadBuilderService, ProductExportBatchStatusService

### Community 5 - "Attribute"
Cohesion: 0.12
Nodes (4): AttributesTable, Attribute, {closure#1}(), {closure#2}()

### Community 6 - "ProductShopBindingService"
Cohesion: 0.08
Nodes (3): {closure#11}(), {closure#4}(), ProductShopBindingService

### Community 7 - "Illuminate\Database\Eloquent\Relations\BelongsTo"
Cohesion: 0.05
Nodes (6): {closure#2}(), AttributeShop, BrandShop, CategoryShop, ManufacturerShop, UserGroupToShop

### Community 8 - "Brand"
Cohesion: 0.08
Nodes (6): BrandsTable, Brand, {closure#1}(), {closure#2}(), ProductToManufacturerBrand, ProductShopBindingServiceExternalMappingsTest

### Community 9 - "AttributeDescription"
Cohesion: 0.05
Nodes (6): {closure#7}(), AttributeDescription, BrandDescription, CategoryDescription, ManufacturerDescription, CatalogEntityShopScopedDuplicationTest

### Community 10 - "ProductImportItem"
Cohesion: 0.05
Nodes (26): {closure#10}(), {closure#11}(), {closure#12}(), {closure#14}(), {closure#21}(), {closure#22}(), {closure#31}(), {closure#33}() (+18 more)

### Community 11 - "ProductBackups"
Cohesion: 0.06
Nodes (8): ProductBackups, ProcessCatalogProductRestoreBatchJobTest, ProcessProductRestoreBatchJobTest, ProductImportItemsRestoreFromBackupTest, channel(), ProductBackupsRetentionTest, channel(), ProductBackupRestoreServiceUnusedSelectionTest

### Community 14 - "ProcessProductUpdateItemJob"
Cohesion: 0.08
Nodes (9): ProcessProductUpdateItemJob, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}() (+1 more)

### Community 15 - "ProductShopBindingService.php"
Cohesion: 0.07
Nodes (13): {closure#16}(), SeoUrl, {closure#1}(), {closure#16}(), {closure#14}(), {closure#19}(), {closure#20}(), {closure#21}() (+5 more)

### Community 16 - "ProductImportItemsRelationManager.php"
Cohesion: 0.03
Nodes (13): {closure#1}(), {closure#79}(), {closure#80}(), {closure#81}(), {closure#82}(), {closure#84}(), {closure#85}(), {closure#86}() (+5 more)

### Community 17 - "ProcessProductImportBatchJobExcelFullCycleDuplicatesTest.php"
Cohesion: 0.07
Nodes (21): {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#17}() (+13 more)

### Community 18 - "ProductImportItemsRelationManager"
Cohesion: 0.07
Nodes (9): {closure#108}(), {closure#23}(), {closure#40}(), {closure#42}(), {closure#44}(), {closure#45}(), {closure#92}(), ProductImportItemsRelationManager (+1 more)

### Community 19 - "ProductUpdateBatchesStatusEnum"
Cohesion: 0.10
Nodes (10): ProductUpdateBatchesStatusEnum, CANCELED, COMPLETED, FAILED, NEW, PARTIAL_FAILED, PROCESSING, {closure#2}() (+2 more)

### Community 20 - "ProductUpdateItem"
Cohesion: 0.05
Nodes (33): {closure#1}(), {closure#10}(), {closure#12}(), {closure#16}(), {closure#17}(), {closure#18}(), {closure#19}(), {closure#20}() (+25 more)

### Community 21 - "RuntimeException"
Cohesion: 0.13
Nodes (5): ProductImportAttributePairsException, {closure#1}(), AiTranslationCacheRelationTrait, DescriptionsTrait, SeoUrlRelationTrait

### Community 23 - "ProductDeleteItem"
Cohesion: 0.11
Nodes (14): {closure#1}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#3}(), {closure#4}(), {closure#5}() (+6 more)

### Community 24 - "Illuminate\Support\Facades\Schema"
Cohesion: 0.02
Nodes (34): {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#2}(), {closure#1}() (+26 more)

### Community 25 - "Illuminate\Database\Schema\Blueprint"
Cohesion: 0.03
Nodes (106): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}(), {closure#10}() (+98 more)

### Community 26 - "CategoryForm.php"
Cohesion: 0.10
Nodes (3): CategoryForm, {closure#3}(), {closure#7}()

### Community 27 - "AttributesTable.php"
Cohesion: 0.11
Nodes (11): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+3 more)

### Community 29 - "ProductsTableDeleteQueueTest.php"
Cohesion: 0.09
Nodes (3): channel(), ProductsTableDeleteQueueTest, setUser()

### Community 30 - "Category"
Cohesion: 0.06
Nodes (17): CategoriesTable, {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}() (+9 more)

### Community 31 - "ProductImportBatch"
Cohesion: 0.07
Nodes (18): {closure#2}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}() (+10 more)

### Community 32 - "Manufacturer"
Cohesion: 0.08
Nodes (15): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+7 more)

### Community 33 - "ProcessAttributeNameTranslationJob"
Cohesion: 0.08
Nodes (5): CreateAttribute, EditAttribute, AttributeForm, ProcessAttributeNameTranslationJob, AiTranslationPromptBuilderService

### Community 34 - "ProcessProductShopBindingJob"
Cohesion: 0.12
Nodes (4): ProcessProductShopBindingJob, channel(), ProcessProductShopBindingJobLoggingTest, ProcessProductShopBindingJobTest

### Community 37 - "ProductShop"
Cohesion: 0.07
Nodes (11): CreateProduct, {closure#41}(), {closure#45}(), {closure#69}(), {closure#76}(), {closure#13}(), {closure#20}(), {closure#36}() (+3 more)

### Community 38 - "Illuminate\Http\Client\Response"
Cohesion: 0.11
Nodes (7): {closure#1}(), {closure#1}(), {closure#2}(), ProcessProductDeleteItemJob, {closure#5}(), {closure#4}(), {closure#5}()

### Community 39 - "ProductExportItem"
Cohesion: 0.10
Nodes (5): {closure#4}(), ProductExportItem, ProcessProductUpdateItemJobBackupFlowTest, SingleProductExportToShopOneLiveTest, ProductExportQueueServiceTest

### Community 40 - "ProductPayloadBuilderService.php"
Cohesion: 0.09
Nodes (8): {closure#10}(), {closure#11}(), {closure#15}(), {closure#19}(), {closure#2}(), {closure#20}(), {closure#23}(), {closure#3}()

### Community 43 - "ProductDeleteResource"
Cohesion: 0.11
Nodes (5): ListProductDeletes, ProductDeleteResource, {closure#6}(), {closure#7}(), ProductDeletesTable

### Community 44 - "InteractsWithShopApi"
Cohesion: 0.16
Nodes (3): {closure#1}(), InteractsWithShopApi, validate_url()

### Community 45 - "Illuminate\Database\Eloquent\Collection"
Cohesion: 0.13
Nodes (6): {closure#20}(), {closure#52}(), {closure#54}(), {closure#56}(), {closure#58}(), {closure#60}()

### Community 47 - "ProductUpdateQueueService.php"
Cohesion: 0.14
Nodes (7): ProductUpdateBatchesSourceTypeEnum, CSV_FILE, EDIT_PRODUCT_API, EXCEL_FILE, GOOGLE_SHEET, LOCAL_PRODUCTS, {closure#3}()

### Community 48 - "CategoryProduct"
Cohesion: 0.16
Nodes (3): CategoryProduct, {closure#8}(), ProductSearchTablesTest

### Community 49 - "ProcessProductImportBatchJob"
Cohesion: 0.06
Nodes (6): {closure#21}(), {closure#22}(), {closure#4}(), {closure#6}(), {closure#9}(), ProcessProductImportBatchJob

### Community 50 - "ProductUpdateBatch"
Cohesion: 0.09
Nodes (12): {closure#2}(), {closure#10}(), {closure#13}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+4 more)

### Community 51 - "Category.php"
Cohesion: 0.24
Nodes (6): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}()

### Community 56 - "Product"
Cohesion: 0.03
Nodes (25): {closure#1}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#17}(), {closure#18}(), {closure#19}(), {closure#2}() (+17 more)

### Community 57 - "Illuminate\Support\Str"
Cohesion: 0.07
Nodes (6): ProductDeleteItemsStatusEnum, DELETED, FAILED, NEW, PROCESSING, {closure#10}()

### Community 59 - "Illuminate\Database\Capsule\Manager"
Cohesion: 0.06
Nodes (3): channel(), ProcessProductImportBatchJobAutoBindShopIdTest, ProductExportItemBatchableCompatibilityTest

### Community 62 - "Filament\Tables\Table"
Cohesion: 0.07
Nodes (11): AdminNavigationGroupEnum, Catalog, ProductManagement, Shops, Users, AttributeResource, BrandResource, ManufacturerResource (+3 more)

### Community 63 - "User"
Cohesion: 0.12
Nodes (4): {closure#1}(), User, DatabaseSeeder, ViewProductImportBatchItemsPageTest

### Community 64 - "SdkClientGuardTest.php"
Cohesion: 0.19
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 65 - "ShopLanguage.php"
Cohesion: 0.17
Nodes (6): {closure#1}(), {closure#2}(), {closure#4}(), {closure#5}(), {closure#8}(), {closure#9}()

### Community 66 - "ProductDeleteBatchesSourceTypeEnum"
Cohesion: 0.15
Nodes (6): ProductDeleteBatchesSourceTypeEnum, ADMIN_PANEL, EXCEL_FILE, GOOGLE_SHEET, LOCAL_PRODUCTS, NormalizesProductServiceInput

### Community 67 - "ShopLanguage"
Cohesion: 0.08
Nodes (12): {closure#20}(), {closure#112}(), ProductDescription, ShopLanguage, {closure#1}(), ProductEditStateBuilderService, {closure#13}(), {closure#14}() (+4 more)

### Community 68 - "ProductUpdateBatchResource"
Cohesion: 0.17
Nodes (4): ProductUpdateBatchResource, {closure#7}(), {closure#8}(), ProductUpdateBatchesTable

### Community 69 - "Filament\Resources\Pages\EditRecord"
Cohesion: 0.11
Nodes (5): EditBrand, EditCategory, EditManufacturer, EditProductDelete, EditPageTrait

### Community 70 - "BrandsTable.php"
Cohesion: 0.08
Nodes (14): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+6 more)

### Community 71 - "Illuminate\Support\Collection"
Cohesion: 0.12
Nodes (8): {closure#15}(), {closure#16}(), {closure#8}(), {closure#9}(), {closure#20}(), {closure#24}(), {closure#27}(), ProductShopBindingQueueService

### Community 73 - "ProductResourceOptionsService.php"
Cohesion: 0.05
Nodes (10): {closure#1}(), {closure#11}(), {closure#15}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#7}() (+2 more)

### Community 75 - "EditProductAttributeNullLanguagePersistenceTest.php"
Cohesion: 0.25
Nodes (4): {closure#1}(), {closure#2}(), {closure#3}(), EditProductAttributeNullLanguagePersistenceTest

### Community 76 - "Shop"
Cohesion: 0.06
Nodes (13): {closure#16}(), {closure#51}(), {closure#53}(), {closure#55}(), {closure#57}(), {closure#59}(), {closure#24}(), {closure#63}() (+5 more)

### Community 77 - "AiTranslationService.php"
Cohesion: 0.12
Nodes (4): AttributeDescriptionAiTranslatorService, BrandDescriptionAiTranslatorService, CategoryDescriptionAiTranslatorService, ProductDescriptionAiTranslatorService

### Community 81 - "ProcessProductUpdateBatchJob"
Cohesion: 0.08
Nodes (3): ProcessProductUpdateBatchJob, ProcessProductUpdateBatchJobLocalCreateOnMissingTest, ProductUpdateInstructionsLogicTest

### Community 83 - "ProductBackups.php"
Cohesion: 0.29
Nodes (4): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}()

### Community 84 - "ProductDeleteBatch"
Cohesion: 0.14
Nodes (5): {closure#1}(), {closure#2}(), {closure#2}(), ProductDeleteBatch, ProductDeleteQueueServiceTest

### Community 85 - "ProcessProductExportItemJobFailureTest.php"
Cohesion: 0.04
Nodes (53): {closure#1}(), {closure#1}(), {closure#10}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+45 more)

### Community 86 - "ProductUpdateItemsRelationManager"
Cohesion: 0.21
Nodes (3): {closure#11}(), ProductUpdateItemsRelationManager, ProductUpdateItemsDeleteVisibilityTest

### Community 87 - "2026_02_19_190100_create_manufacturers_tables.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 96 - "ProductDeleteBatchesStatusEnum"
Cohesion: 0.25
Nodes (7): ProductDeleteBatchesStatusEnum, CANCELED, COMPLETED, FAILED, NEW, PARTIAL_FAILED, PROCESSING

### Community 98 - "ProductUpdateItemsStatusEnum"
Cohesion: 0.22
Nodes (7): ProductUpdateItemsStatusEnum, FAILED, NEW, NORMALIZED, NOT_QUEUED, PROCESSING, SUCCESSED

### Community 103 - "Filament\Resources\Pages\ListRecords"
Cohesion: 0.07
Nodes (8): ListAttributes, ListBrands, ListManufacturers, ListProducts, ListProductImportBatches, ProductImportBatchResource, ListShops, ListUsers

### Community 110 - "ProductExportRecoveryService.php"
Cohesion: 0.13
Nodes (5): ProcessQueueOnceCommand, RecoverStaleProductExportsCommand, {closure#1}(), {closure#2}(), ProductExportRecoveryService

### Community 112 - "Filament\Actions\Action"
Cohesion: 0.16
Nodes (4): DownloadBatchErrorLogAction, ViewProductDeleteBatch, ViewProductImportBatch, ViewProductUpdateBatch

### Community 113 - "UsersTable.php"
Cohesion: 0.10
Nodes (10): ShopLanguagesTable, ShopsTable, BooleanFilterTrait, FieldOptionResolverTrait, BooleanTableTrait, CommonTextTableTrait, DateTableTrait, ImageTableTrait (+2 more)

### Community 114 - "ProductBatchErrorAuditServiceTest.php"
Cohesion: 0.14
Nodes (4): {closure#1}(), {closure#2}(), {closure#3}(), TestIsolationGuardTest

### Community 118 - "EditProduct"
Cohesion: 0.09
Nodes (5): {closure#3}(), EditProduct, EditProductApiSaveSanitizationTest, channel(), EditProductExternalProductIdTest

### Community 122 - "ProductExportItemsStatusEnum"
Cohesion: 0.04
Nodes (37): ProductExportItemsStatusEnum, EXPORTED, FAILED, NORMALIZED, PARTIAL_FAILED, PROCESSING, QUEUED, ProductImportBatchesStatusEnum (+29 more)

### Community 124 - "autoload-dev"
Cohesion: 0.67
Nodes (3): autoload-dev, psr-4, Tests\\

### Community 126 - "bootstrap/app.php"
Cohesion: 0.38
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 129 - "helpers.php"
Cohesion: 0.07
Nodes (21): {closure#11}(), {closure#12}(), {closure#24}(), decode_html_entities(), escape_special_html(), from_json(), get_now_date(), json_decode_throw() (+13 more)

### Community 130 - "OpenAiTranslatorService"
Cohesion: 0.15
Nodes (4): OpenAiTranslatorService, OpenAiRateLimiterService, BrandNameAiTranslatorService, ProductAttributeTextAiTranslatorService

### Community 131 - "0001_01_01_000000_create_users_table.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 143 - "NormalizesSeoSlug"
Cohesion: 0.11
Nodes (9): HasCyrillicTransliterationMaps, NormalizesSeoSlug, DefaultSeoSlugService, DeSeoSlugService, EnSeoSlugService, ProductSeoKeywordService, RuSeoSlugService, UaSeoSlugService (+1 more)

### Community 146 - "compilerOptions"
Cohesion: 0.07
Nodes (29): compilerOptions, allowImportingTsExtensions, allowJs, allowSyntheticDefaultImports, baseUrl, declaration, downlevelIteration, esModuleInterop (+21 more)

### Community 149 - "package.json"
Cohesion: 0.07
Nodes (27): author, email, name, devDependencies, concurrently, laravel-vite-plugin, tailwindcss, @tailwindcss/vite (+19 more)

### Community 160 - "ProductImportBatchesSourceTypeEnum"
Cohesion: 0.13
Nodes (9): ProductImportBatchesSourceTypeEnum, ADMIN_PANEL, CSV_FILE, EXCEL_FILE, GOOGLE_SHEET, {closure#1}(), {closure#1}(), {closure#1}() (+1 more)

### Community 168 - "CategoryResource"
Cohesion: 0.12
Nodes (4): CategoryResource, {closure#5}(), {closure#6}(), ListCategories

### Community 174 - "AiTranslationService"
Cohesion: 0.11
Nodes (3): AiTranslationService, AttributeNameAiTranslatorService, AiTranslationServiceRoutingTest

### Community 178 - "ProcessProductRestoreBatchJobTest.php"
Cohesion: 0.11
Nodes (13): channel(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#2}(), {closure#3}(), {closure#4}() (+5 more)

### Community 190 - "Filament\Schemas\Schema"
Cohesion: 0.04
Nodes (14): {closure#2}(), BrandForm, {closure#2}(), {closure#2}(), ManufacturerForm, ProductDeleteForm, ProductImportBatchForm, ProductUpdateBatchForm (+6 more)

### Community 193 - "ShopResource"
Cohesion: 0.14
Nodes (3): CreateShop, EditShop, ShopResource

### Community 199 - ".handle"
Cohesion: 0.19
Nodes (5): LogFilamentErrors, SetDefaultLocalePrefix, get_allowed_locales(), string_to_array(), string_value()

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

### Community 227 - "require-dev"
Cohesion: 0.18
Nodes (11): require-dev, barryvdh/laravel-debugbar, fakerphp/faker, filament/upgrade, larastan/larastan, laravel/pail, laravel/pint, laravel/sail (+3 more)

### Community 232 - "Longman\TelegramBot\Entities\Update"
Cohesion: 0.38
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

### Community 258 - "Illuminate\Database\Eloquent\Model"
Cohesion: 0.10
Nodes (7): CreateBrand, CreateCategory, CreateManufacturer, CreateShopLanguage, EditShopLanguage, ListShopLanguages, CommonTrait

### Community 262 - "clear_telephone"
Cohesion: 0.50
Nodes (4): {closure#1}(), {closure#2}(), clear_telephone(), parse_telephone()

### Community 337 - "2026_02_19_190200_create_brands_tables.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

## Knowledge Gaps
- **76 isolated node(s):** `EXCEL_FILE`, `GOOGLE_SHEET`, `ADMIN_PANEL`, `LOCAL_PRODUCTS`, `NEW` (+71 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 1340 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **109 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Product` connect `Product` to `ProductToAttribute`, `TestCase`, `Illuminate\Database\Eloquent\Model`, `ProductsTable.php`, `ProcessProductUpdateItemJob.php`, `OpenAiTranslatorService`, `ProductShopBindingService`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `PHPUnit\Framework\TestCase`, `AttributeDescription`, `ProductImportItem`, `ProductNameAiTranslatorService`, `ProcessProductExportItemJob`, `ProductImportItemsRestoreFromBackupTest.php`, `ProcessProductUpdateItemJob`, `ProductShopBindingService.php`, `ProductImportItemsRelationManager.php`, `ProductBackups`, `ProductImportItemsRelationManager`, `ProductUpdateBatchesStatusEnum`, `ProcessProductImportBatchJobExcelFullCycleDuplicatesTest.php`, `RuntimeException`, `ProductShopBindingServiceAttributeTranslationTest.php`, `Illuminate\Database\Schema\Blueprint`, `ProcessCatalogProductRestoreItemJob`, `ProductsTableDeleteQueueTest.php`, `ProcessAttributeNameTranslationJob`, `ProcessProductShopBindingJob`, `ProcessProductUpdateBatchJob.php`, `ProductShop`, `Illuminate\Http\Client\Response`, `ProductExportItem`, `ProductPayloadBuilderService.php`, `EditProduct.php`, `ProductsTable`, `ProductForm`, `ProductUpdateQueueService.php`, `CategoryProduct`, `ProcessProductImportBatchJob`, `ProcessProductRestoreBatchJobTest.php`, `Category.php`, `ProcessProductImportBatchJob.php`, `ProductUpdateBatch`, `ProductSearchTablesTest.php`, `ProcessProductDeleteBatchJob`, `Illuminate\Support\Str`, `AiTranslationHashCacheServicesTest.php`, `Illuminate\Database\Capsule\Manager`, `ProductUpdateQueueService`, `Filament\Tables\Table`, `ShopLanguage`, `Throwable`, `Shop`, `ProductEditPersistenceService`, `AiTranslationService.php`, `ProcessProductUpdateBatchJob`, `ProcessProductExportItemJobFailureTest.php`, `ProductTranslationDispatchTest`, `ProcessProductImportBatchJobExcelFullCycleDuplicatesTest`, `.seedDeleteItem`, `ProductUpdateItemsStatusEnum`, `ProductExportItem.php`, `ProcessProductExportItemJobShopScopePayloadTest`, `ProcessProductImportBatchSeoUrlsLanguagesTest`, `ProductBatchJobsErrorAuditTest`, `ProductRestoreQueueServiceTest`, `EditProduct`, `ProductExportItemsStatusEnum`?**
  _High betweenness centrality (0.108) - this node is a cross-community bridge._
- **What connects `EXCEL_FILE`, `GOOGLE_SHEET`, `ADMIN_PANEL` to the rest of the system?**
  _76 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `ProductToAttribute` be split into smaller, more focused modules?**
  _Cohesion score 0.040825285338015806 - nodes in this community are weakly interconnected._
- **Why does `Shop` connect `Shop` to `TestCase`, `Illuminate\Database\Eloquent\Model`, `ProductsTable.php`, `ProcessProductUpdateItemJob.php`, `ProductShopBindingService`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `AttributeDescription`, `ProductImportItem`, `ProductBackups`, `ProcessProductExportItemJob`, `ProcessProductUpdateItemJob`, `ProductShopBindingService.php`, `ProductImportItemsRelationManager.php`, `ProductImportItemsRelationManager`, `ProductUpdateItem`, `RuntimeException`, `ProductShopBindingServiceAttributeTranslationTest.php`, `ProductDeleteItem`, `Illuminate\Database\Schema\Blueprint`, `CategoryForm.php`, `AttributesTable.php`, `ProcessCatalogProductRestoreItemJob`, `Category`, `ProductImportBatch`, `Manufacturer`, `ShopLanguagesRelationManager.php`, `ProductShop`, `Illuminate\Http\Client\Response`, `ProductExportItem`, `InteractsWithShopApi`, `ProductForm`, `ProcessProductImportBatchJob`, `ProductUpdateBatch`, `Category.php`, `ProcessProductImportBatchJob.php`, `Product`, `Filament\Tables\Table`, `Filament\Schemas\Schema`, `BrandsTable.php`, `ProductShop.php`, `ProcessProductExportItemJobFailureTest.php`, `.seedDeleteItem`, `ProcessProductExportItemJobShopScopePayloadTest`, `ProductExportItemsStatusEnum`?**
  _High betweenness centrality (0.070) - this node is a cross-community bridge._
- **Should `TestCase` be split into smaller, more focused modules?**
  _Cohesion score 0.036635006784260515 - nodes in this community are weakly interconnected._
- **Why does `ProductImportBatch` connect `ProductImportBatch` to `Illuminate\Database\Eloquent\Model`, `ProductsTable.php`, `ProcessProductUpdateItemJob.php`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `AttributeDescription`, `ProductImportItem`, `ProcessProductExportItemJob`, `ProductImportItemsRelationManager.php`, `ProcessProductImportBatchJobExcelFullCycleDuplicatesTest.php`, `ProductImportItemsRelationManager`, `RuntimeException`, `Illuminate\Database\Schema\Blueprint`, `ProductImportBatchesSourceTypeEnum`, `ProcessProductShopBindingJob`, `ProductShop`, `ProductExportItem`, `CreateProductImportBatch`, `ProcessProductImportBatchJob`, `ProcessProductImportBatchJob.php`, `Product`, `Illuminate\Support\Str`, `Illuminate\Database\Capsule\Manager`, `Filament\Tables\Table`, `User`, `Illuminate\Support\Collection`, `Throwable`, `ProductShop.php`, `ProductDeleteBatch`, `ProcessProductExportItemJobFailureTest.php`, `ProductExportRecoveryServiceTest`, `ProcessProductImportBatchJobExcelFullCycleDuplicatesTest`, `BatchErrorLogDownloadTest.php`, `ProductExportItem.php`, `ProcessProductImportBatchSeoUrlsLanguagesTest`, `ProductBatchErrorAuditServiceTest`, `ProductExportRecoveryService.php`, `Filament\Actions\Action`, `ProductBatchErrorAuditServiceTest.php`, `ProductBatchJobsErrorAuditTest`, `ProcessProductImportBatchJobGoogleSheetsAsyncExportTest`, `ProductExportItemsStatusEnum`, `ProductExportQueueService.php`?**
  _High betweenness centrality (0.044) - this node is a cross-community bridge._
- **Should `PHPUnit\Framework\TestCase` be split into smaller, more focused modules?**
  _Cohesion score 0.06612685560053981 - nodes in this community are weakly interconnected._