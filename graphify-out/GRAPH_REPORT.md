# Graph Report - strateg-export-products  (2026-12-23)

## Corpus Check
- 378 files · ~142,752 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 35 file(s) not represented in the graph (top: (none) 19, .xml 9, .neon 5)

## Summary
- 4143 nodes · 9921 edges · 223 communities (96 shown, 127 thin omitted)
- Extraction: 98% EXTRACTED · 2% INFERRED · 0% AMBIGUOUS · INFERRED: 177 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `5aa8d7fe`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- ProductToAttribute
- TestCase
- ProductImportItem
- ProductsTable.php
- ProcessProductUpdateItemJob.php
- ProductBackupRestoreService
- ProductShopBindingService
- Illuminate\Database\Eloquent\Relations\BelongsTo
- Shop
- CategoryProduct
- Attribute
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
- Filament\Resources\Pages\CreateRecord
- ProductDeleteItem
- Illuminate\Support\Facades\Schema
- Illuminate\Database\Schema\Blueprint
- Illuminate\Database\Eloquent\Collection
- Manufacturer
- ProcessCatalogProductRestoreItemJob
- ProductsTableDeleteQueueTest.php
- Category
- ProductImportBatch
- .test_it_exports_single_import_product_to_shop_one_via_real_api
- Illuminate\Database\Eloquent\Model
- ProcessProductShopBindingJob
- CommonTextFormTrait
- ProcessProductUpdateBatchJob.php
- ProductShop
- ProcessProductDeleteItemJob
- ProductExportItem
- ProductPayloadBuilderService.php
- ModelReadMethodsTest
- ProcessAttributeNameTranslationJob
- ProductResourceOptionsService
- InteractsWithShopApi
- EditProduct.php
- ProductForm
- CreateProductUpdateBatch
- ProductExportQueueService.php
- ProcessProductImportBatchJob
- ProductUpdateBatch
- .getAttributeLabelsByIds
- ProcessProductImportBatchJob.php
- InteractsWithShopApiTest.php
- PHPUnit\Framework\TestCase
- ProcessProductDeleteBatchJob
- Product
- Illuminate\Support\Str
- AiTranslationHashCacheServicesTest.php
- Illuminate\Database\Capsule\Manager
- ProductUpdateQueueService
- Filament\Tables\Table
- User
- SdkClientGuardTest.php
- ShopLanguage.php
- AttributeDescription
- ShopLanguage
- ProductAttributeTextAiTranslatorService
- Filament\Resources\Pages\EditRecord
- Brand
- ProductShopBindingQueueService.php
- CreateProductImportBatchGoogleSheetsAsyncTest
- ProductResourceOptionsService.php
- Illuminate\Support\Arr
- .buildProductsPayloadFromSheetsRowBased
- HelpersTest
- OpenAiTranslatorService
- string_value
- .buildOptionsByIds
- ProductImportItemProductLinkingTest.php
- ProcessProductUpdateBatchJob
- FakeAiTranslationService
- ProductBatchErrorAuditServiceTest.php
- ProductDeleteBatch
- ProcessProductExportItemJobFailureTest.php
- CategoryDescription
- 2026_02_19_190100_create_manufacturers_tables.php
- ProductExportRecoveryServiceTest
- ProductDeleteQueueService
- ProductUpdateItemsRelationManager
- AttributeResource
- ProcessProductImportBatchJobExcelFullCycleDuplicatesTest
- Illuminate\Http\Client\Response
- .seedDeleteItem
- ProductBackupRestoreServiceUnusedSelectionTest.php
- ProductDeleteQueueServiceTest.php
- ProductImportBatchesSourceTypeEnum
- ProductExportQueueService
- OpaChirikPanelProvider.php
- CreateProductDelete
- ProductUpdateItemsStatusEnum
- ApiTelegramMessageService
- Filament\Resources\Pages\ListRecords
- ListProductUpdateBatches
- .normalizeOrGenerateSeoUrls
- .parent
- ProcessProductImportBatchSeoUrlsLanguagesTest
- ProductBatchErrorAuditServiceTest
- ProductUpdateQueueService.php
- ProductExportRecoveryService.php
- ProductImportItemProductLinkingTest
- Filament\Actions\Action
- UsersTable.php
- ProductDeleteBatchesStatusEnum
- ProductBatchJobsErrorAuditTest
- ProductImportPayloadTranslationService
- Filament\Forms\Components\DateTimePicker
- EditProduct
- ManufacturerResource
- ProcessProductImportBatchJobAutoBindShopIdTest
- EditProductAttributeNullLanguagePersistenceTest.php
- ProductExportItemsStatusEnum
- BatchErrorLogDownloadTest
- autoload-dev
- ProductsTableLocalUpdateQueueTest
- ProductDeleteBatchesSourceTypeEnum
- UserFactory.php
- CatalogEntityShopScopedDuplicationTest.php
- helpers.php
- CategoryDescriptionAiTranslatorService
- 0001_01_01_000000_create_users_table.php
- {closure#92}
- {closure#9}
- .getManufacturerLabelsByIds
- ManufacturerNameAiTranslatorService
- ProductNameAiTranslatorService
- 2025_12_04_124023_add_lastname_telephone_avatar_is_active_fields_to_users_table.php
- 2025_12_04_215352_add_jsonb_indexes_to_product_import_items_table.php
- .test_it_stops_update_flow_when_backup_request_fails
- ProductDeleteQueueServiceTest
- .getShopLanguageOptions
- ViewProductImportBatchItemsPageTest
- NormalizesSeoSlug
- .getAttributeOptionsByScope
- ManufacturerDescriptionAiTranslatorService
- compilerOptions
- .getManufacturerOptionsByScope
- DatabaseSeeder.php
- package.json
- .getBrandOptionsByScope
- .getCategoryOptionsByScope
- CategoryResource
- CreateProductImportBatch
- AiTranslationService
- ProcessProductRestoreBatchJobTest.php
- Filament\Schemas\Schema
- ShopResource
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
- AppServiceProvider.php
- psr-4
- BrandResource
- category-children-browser.blade.php
- category-children-browser-node.blade.php
- vite-env.d.ts
- Controller.php
- 2026_02_19_190200_create_brands_tables.php

## God Nodes (most connected - your core abstractions)
1. `Product` - 233 edges
2. `Shop` - 186 edges
3. `ProductImportItem` - 127 edges
4. `ProductShop` - 125 edges
5. `ProductImportBatch` - 118 edges
6. `ShopLanguage` - 110 edges
7. `Category` - 108 edges
8. `ProcessProductImportBatchJob` - 101 edges
9. `TestCase` - 94 edges
10. `ProductUpdateItem` - 87 edges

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

## Communities (223 total, 127 thin omitted)

### Community 0 - "ProductToAttribute"
Cohesion: 0.05
Nodes (18): ProductDiscount, ProductImage, ProductSpecial, ProductToAttribute, {closure#11}(), {closure#13}(), {closure#15}(), {closure#17}() (+10 more)

### Community 1 - "TestCase"
Cohesion: 0.04
Nodes (30): CategoryFormExternalCategoryIdTest, {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}() (+22 more)

### Community 2 - "ProductImportItem"
Cohesion: 0.06
Nodes (26): {closure#10}(), {closure#11}(), {closure#12}(), {closure#14}(), {closure#21}(), {closure#22}(), {closure#31}(), {closure#33}() (+18 more)

### Community 3 - "ProductsTable.php"
Cohesion: 0.04
Nodes (51): {closure#1}(), {closure#14}(), {closure#15}(), {closure#17}(), {closure#18}(), {closure#20}(), {closure#21}(), {closure#23}() (+43 more)

### Community 6 - "ProductShopBindingService"
Cohesion: 0.08
Nodes (3): {closure#11}(), {closure#4}(), ProductShopBindingService

### Community 7 - "Illuminate\Database\Eloquent\Relations\BelongsTo"
Cohesion: 0.05
Nodes (6): AttributeShop, BrandDescription, BrandShop, CategoryShop, ManufacturerDescription, ManufacturerShop

### Community 8 - "Shop"
Cohesion: 0.05
Nodes (11): {closure#11}(), {closure#8}(), {closure#16}(), {closure#51}(), {closure#53}(), {closure#55}(), {closure#57}(), {closure#59}() (+3 more)

### Community 9 - "CategoryProduct"
Cohesion: 0.14
Nodes (4): CategoryProduct, ProductToManufacturerBrand, {closure#8}(), ProductShopBindingServiceExternalMappingsTest

### Community 10 - "Attribute"
Cohesion: 0.07
Nodes (16): AttributesTable, {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#3}(), {closure#4}(), {closure#5}() (+8 more)

### Community 11 - "ProductBackups"
Cohesion: 0.07
Nodes (6): ProductBackups, ProcessCatalogProductRestoreBatchJobTest, ProcessProductRestoreBatchJobTest, ProductImportItemsRestoreFromBackupTest, channel(), ProductBackupsRetentionTest

### Community 14 - "ProcessProductUpdateItemJob"
Cohesion: 0.08
Nodes (9): ProcessProductUpdateItemJob, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}() (+1 more)

### Community 15 - "ProductShopBindingService.php"
Cohesion: 0.07
Nodes (14): {closure#16}(), SeoUrl, {closure#1}(), {closure#16}(), {closure#10}(), {closure#14}(), {closure#19}(), {closure#20}() (+6 more)

### Community 16 - "ProductImportItemsRelationManager.php"
Cohesion: 0.03
Nodes (4): {closure#24}(), {closure#63}(), {closure#70}(), {closure#74}()

### Community 17 - "ProcessProductImportBatchJobExcelFullCycleDuplicatesTest.php"
Cohesion: 0.07
Nodes (21): {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#17}() (+13 more)

### Community 18 - "ProductImportItemsRelationManager"
Cohesion: 0.10
Nodes (6): {closure#42}(), {closure#44}(), {closure#45}(), ProductImportItemsRelationManager, ProductImportItemsDeleteVisibilityTest, ProductImportItemsEditSanitizationTest

### Community 19 - "ProductUpdateBatchesStatusEnum"
Cohesion: 0.07
Nodes (17): ProductUpdateBatchesStatusEnum, CANCELED, COMPLETED, FAILED, NEW, PARTIAL_FAILED, PROCESSING, ProcessProductRestoreBatchJob (+9 more)

### Community 20 - "ProductUpdateItem"
Cohesion: 0.05
Nodes (33): {closure#1}(), {closure#10}(), {closure#12}(), {closure#16}(), {closure#17}(), {closure#18}(), {closure#19}(), {closure#20}() (+25 more)

### Community 21 - "Filament\Resources\Pages\CreateRecord"
Cohesion: 0.09
Nodes (6): CreateShopLanguage, EditShopLanguage, ListShopLanguages, CommonTrait, ShopLanguageResource, CreateUser

### Community 23 - "ProductDeleteItem"
Cohesion: 0.11
Nodes (16): {closure#1}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#3}() (+8 more)

### Community 24 - "Illuminate\Support\Facades\Schema"
Cohesion: 0.02
Nodes (35): {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#1}(), {closure#1}() (+27 more)

### Community 25 - "Illuminate\Database\Schema\Blueprint"
Cohesion: 0.03
Nodes (107): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}(), {closure#10}() (+99 more)

### Community 26 - "Illuminate\Database\Eloquent\Collection"
Cohesion: 0.06
Nodes (7): {closure#20}(), {closure#52}(), {closure#54}(), {closure#56}(), {closure#58}(), {closure#60}(), ProductsTable

### Community 27 - "Manufacturer"
Cohesion: 0.07
Nodes (15): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+7 more)

### Community 29 - "ProductsTableDeleteQueueTest.php"
Cohesion: 0.09
Nodes (3): channel(), ProductsTableDeleteQueueTest, setUser()

### Community 30 - "Category"
Cohesion: 0.05
Nodes (23): CategoriesTable, {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}() (+15 more)

### Community 31 - "ProductImportBatch"
Cohesion: 0.06
Nodes (19): {closure#2}(), {closure#23}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}() (+11 more)

### Community 34 - "ProcessProductShopBindingJob"
Cohesion: 0.13
Nodes (4): ProcessProductShopBindingJob, channel(), ProcessProductShopBindingJobLoggingTest, ProcessProductShopBindingJobTest

### Community 35 - "CommonTextFormTrait"
Cohesion: 0.08
Nodes (8): ProductDeleteItemsRelationManager, ShopLanguagesTable, ShopLanguagesRelationManager, ShopForm, CommonTextFormTrait, ImageFormTrait, ToggleCheckboxFormTrait, UserForm

### Community 37 - "ProductShop"
Cohesion: 0.07
Nodes (11): {closure#41}(), {closure#45}(), {closure#69}(), {closure#76}(), {closure#13}(), {closure#20}(), {closure#36}(), {closure#52}() (+3 more)

### Community 39 - "ProductExportItem"
Cohesion: 0.10
Nodes (6): {closure#4}(), ProductExportItem, {closure#1}(), ProductExportBatchStatusService, ProductExportItemBatchableCompatibilityTest, ProductExportQueueServiceTest

### Community 40 - "ProductPayloadBuilderService.php"
Cohesion: 0.09
Nodes (10): {closure#10}(), {closure#11}(), {closure#15}(), {closure#18}(), {closure#19}(), {closure#2}(), {closure#20}(), {closure#23}() (+2 more)

### Community 42 - "ProcessAttributeNameTranslationJob"
Cohesion: 0.11
Nodes (4): CreateProduct, ProcessAttributeNameTranslationJob, ProcessCategoryNameTranslationJob, AiTranslationPromptBuilderService

### Community 44 - "InteractsWithShopApi"
Cohesion: 0.18
Nodes (3): {closure#1}(), InteractsWithShopApi, validate_url()

### Community 45 - "EditProduct.php"
Cohesion: 0.07
Nodes (3): {closure#16}(), {closure#18}(), ProductEditStateBuilderService

### Community 50 - "ProductUpdateBatch"
Cohesion: 0.08
Nodes (14): {closure#20}(), {closure#24}(), {closure#27}(), {closure#2}(), {closure#10}(), {closure#13}(), {closure#2}(), {closure#3}() (+6 more)

### Community 53 - "InteractsWithShopApiTest.php"
Cohesion: 0.16
Nodes (8): {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), dateTime(), InteractsWithShopApiTest, isOpenCart(), send()

### Community 54 - "PHPUnit\Framework\TestCase"
Cohesion: 0.09
Nodes (3): ProductFormImmutableFieldsTest, ExampleTest, ProductUpdateItemsNoInlineEditTest

### Community 56 - "Product"
Cohesion: 0.05
Nodes (26): {closure#1}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#17}(), {closure#18}(), {closure#19}(), {closure#2}() (+18 more)

### Community 57 - "Illuminate\Support\Str"
Cohesion: 0.10
Nodes (3): {closure#1}(), {closure#10}(), AiPromptHasherService

### Community 62 - "Filament\Tables\Table"
Cohesion: 0.06
Nodes (16): AdminNavigationGroupEnum, Catalog, ProductManagement, Shops, Users, ProductDeleteResource, ProductDeletesTable, ProductImportBatchResource (+8 more)

### Community 64 - "SdkClientGuardTest.php"
Cohesion: 0.12
Nodes (4): {closure#1}(), {closure#2}(), {closure#3}(), SdkClientGuardTest

### Community 65 - "ShopLanguage.php"
Cohesion: 0.08
Nodes (11): {closure#1}(), {closure#1}(), {closure#1}(), {closure#10}(), {closure#2}(), {closure#4}(), {closure#5}(), {closure#6}() (+3 more)

### Community 67 - "ShopLanguage"
Cohesion: 0.09
Nodes (9): {closure#20}(), {closure#112}(), ProductDescription, ShopLanguage, {closure#1}(), {closure#12}(), {closure#26}(), {closure#6}() (+1 more)

### Community 69 - "Filament\Resources\Pages\EditRecord"
Cohesion: 0.07
Nodes (8): EditAttribute, EditBrand, {closure#2}(), EditCategory, EditManufacturer, EditProductDelete, EditPageTrait, EditUser

### Community 70 - "Brand"
Cohesion: 0.07
Nodes (15): BrandsTable, {closure#1}(), {closure#10}(), {closure#12}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+7 more)

### Community 73 - "ProductResourceOptionsService.php"
Cohesion: 0.06
Nodes (4): {closure#13}(), {closure#14}(), {closure#15}(), {closure#19}()

### Community 75 - ".buildProductsPayloadFromSheetsRowBased"
Cohesion: 0.17
Nodes (3): {closure#21}(), {closure#22}(), {closure#4}()

### Community 76 - "HelpersTest"
Cohesion: 0.11
Nodes (10): {closure#1}(), {closure#2}(), clear_telephone(), normalize_array_payload(), normalize_positive_int_list(), parse_telephone(), string_to_array(), trim_strs_in_arr() (+2 more)

### Community 77 - "OpenAiTranslatorService"
Cohesion: 0.15
Nodes (4): OpenAiTranslatorService, OpenAiRateLimiterService, CategoryNameAiTranslatorService, ProductDescriptionAiTranslatorService

### Community 78 - "string_value"
Cohesion: 0.10
Nodes (8): {closure#1}(), {closure#3}(), {closure#5}(), {closure#7}(), {closure#8}(), {closure#1}(), array_value(), string_value()

### Community 79 - ".buildOptionsByIds"
Cohesion: 0.23
Nodes (4): {closure#1}(), {closure#11}(), {closure#4}(), {closure#5}()

### Community 81 - "ProcessProductUpdateBatchJob"
Cohesion: 0.08
Nodes (4): {closure#1}(), ProcessProductUpdateBatchJob, ProcessProductUpdateBatchJobLocalCreateOnMissingTest, ProductUpdateInstructionsLogicTest

### Community 83 - "ProductBatchErrorAuditServiceTest.php"
Cohesion: 0.12
Nodes (4): {closure#1}(), {closure#2}(), {closure#3}(), TestIsolationGuardTest

### Community 84 - "ProductDeleteBatch"
Cohesion: 0.10
Nodes (11): {closure#1}(), {closure#2}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}() (+3 more)

### Community 85 - "ProcessProductExportItemJobFailureTest.php"
Cohesion: 0.04
Nodes (53): {closure#1}(), {closure#1}(), {closure#10}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+45 more)

### Community 87 - "2026_02_19_190100_create_manufacturers_tables.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 90 - "ProductUpdateItemsRelationManager"
Cohesion: 0.21
Nodes (3): {closure#11}(), ProductUpdateItemsRelationManager, ProductUpdateItemsDeleteVisibilityTest

### Community 93 - "Illuminate\Http\Client\Response"
Cohesion: 0.23
Nodes (6): {closure#1}(), {closure#1}(), {closure#2}(), {closure#5}(), {closure#4}(), {closure#5}()

### Community 96 - "ProductDeleteQueueServiceTest.php"
Cohesion: 0.12
Nodes (11): ProductDeleteItemsStatusEnum, DELETED, FAILED, NEW, PROCESSING, {closure#1}(), {closure#1}(), {closure#2}() (+3 more)

### Community 97 - "ProductImportBatchesSourceTypeEnum"
Cohesion: 0.13
Nodes (9): ProductImportBatchesSourceTypeEnum, ADMIN_PANEL, CSV_FILE, EXCEL_FILE, GOOGLE_SHEET, {closure#1}(), {closure#1}(), {closure#1}() (+1 more)

### Community 101 - "ProductUpdateItemsStatusEnum"
Cohesion: 0.25
Nodes (7): ProductUpdateItemsStatusEnum, FAILED, NEW, NORMALIZED, NOT_QUEUED, PROCESSING, SUCCESSED

### Community 103 - "Filament\Resources\Pages\ListRecords"
Cohesion: 0.07
Nodes (7): ListAttributes, ListProducts, ProductResource, ListProductDeletes, ListProductImportBatches, ListShops, ListUsers

### Community 109 - "ProductUpdateQueueService.php"
Cohesion: 0.14
Nodes (7): ProductUpdateBatchesSourceTypeEnum, CSV_FILE, EDIT_PRODUCT_API, EXCEL_FILE, GOOGLE_SHEET, LOCAL_PRODUCTS, {closure#3}()

### Community 110 - "ProductExportRecoveryService.php"
Cohesion: 0.13
Nodes (5): ProcessQueueOnceCommand, RecoverStaleProductExportsCommand, {closure#1}(), {closure#2}(), ProductExportRecoveryService

### Community 112 - "Filament\Actions\Action"
Cohesion: 0.16
Nodes (4): DownloadBatchErrorLogAction, ViewProductDeleteBatch, ViewProductImportBatch, ViewProductUpdateBatch

### Community 113 - "UsersTable.php"
Cohesion: 0.10
Nodes (7): BooleanFilterTrait, FieldOptionResolverTrait, BooleanTableTrait, CommonTextTableTrait, DateTableTrait, ImageTableTrait, {closure#2}()

### Community 114 - "ProductDeleteBatchesStatusEnum"
Cohesion: 0.25
Nodes (7): ProductDeleteBatchesStatusEnum, CANCELED, COMPLETED, FAILED, NEW, PARTIAL_FAILED, PROCESSING

### Community 118 - "EditProduct"
Cohesion: 0.08
Nodes (6): {closure#3}(), EditProduct, EditProductApiSaveSanitizationTest, channel(), EditProductExternalProductIdTest, EditProductImmutableFieldsTest

### Community 119 - "ManufacturerResource"
Cohesion: 0.15
Nodes (4): ManufacturerResource, CreateManufacturer, ListManufacturers, ManufacturerForm

### Community 121 - "EditProductAttributeNullLanguagePersistenceTest.php"
Cohesion: 0.25
Nodes (4): {closure#1}(), {closure#2}(), {closure#3}(), EditProductAttributeNullLanguagePersistenceTest

### Community 122 - "ProductExportItemsStatusEnum"
Cohesion: 0.05
Nodes (32): ProductExportItemsStatusEnum, EXPORTED, FAILED, NORMALIZED, PARTIAL_FAILED, PROCESSING, QUEUED, ProductImportBatchesStatusEnum (+24 more)

### Community 124 - "autoload-dev"
Cohesion: 0.67
Nodes (3): autoload-dev, psr-4, Tests\\

### Community 126 - "ProductDeleteBatchesSourceTypeEnum"
Cohesion: 0.33
Nodes (5): ProductDeleteBatchesSourceTypeEnum, ADMIN_PANEL, EXCEL_FILE, GOOGLE_SHEET, LOCAL_PRODUCTS

### Community 129 - "helpers.php"
Cohesion: 0.09
Nodes (20): {closure#11}(), {closure#12}(), {closure#24}(), decode_html_entities(), escape_special_html(), from_json(), get_now_date(), json_decode_throw() (+12 more)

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

### Community 168 - "CategoryResource"
Cohesion: 0.08
Nodes (6): CategoryResource, CreateCategory, {closure#5}(), {closure#6}(), ListCategories, CategoryForm

### Community 174 - "AiTranslationService"
Cohesion: 0.08
Nodes (6): AiTranslationService, AttributeDescriptionAiTranslatorService, AttributeNameAiTranslatorService, BrandDescriptionAiTranslatorService, BrandNameAiTranslatorService, AiTranslationServiceRoutingTest

### Community 178 - "ProcessProductRestoreBatchJobTest.php"
Cohesion: 0.11
Nodes (13): channel(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#2}(), {closure#3}(), {closure#4}() (+5 more)

### Community 190 - "Filament\Schemas\Schema"
Cohesion: 0.04
Nodes (10): AttributeForm, {closure#2}(), {closure#2}(), {closure#3}(), {closure#7}(), {closure#2}(), ProductDeleteForm, ProductImportBatchForm (+2 more)

### Community 193 - "ShopResource"
Cohesion: 0.15
Nodes (3): CreateShop, EditShop, ShopResource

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

### Community 248 - "AppServiceProvider.php"
Cohesion: 0.15
Nodes (5): AppServiceProvider, {closure#1}(), {closure#2}(), {closure#3}(), AppServiceProviderTest

### Community 249 - "psr-4"
Cohesion: 0.33
Nodes (6): autoload, files, psr-4, App\\, Database\\Factories\\, Database\\Seeders\\

### Community 258 - "BrandResource"
Cohesion: 0.15
Nodes (4): BrandResource, CreateBrand, ListBrands, BrandForm

### Community 337 - "2026_02_19_190200_create_brands_tables.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

## Knowledge Gaps
- **76 isolated node(s):** `EXCEL_FILE`, `GOOGLE_SHEET`, `ADMIN_PANEL`, `LOCAL_PRODUCTS`, `NEW` (+71 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 1305 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **127 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Product` connect `Product` to `ProductToAttribute`, `TestCase`, `ProductImportItem`, `ProductsTable.php`, `{closure#92}`, `ProcessProductUpdateItemJob.php`, `ProductBackupRestoreService`, `{closure#9}`, `Shop`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `Attribute`, `ProductShopBindingService`, `ProcessProductExportItemJob`, `ProductNameAiTranslatorService`, `ProcessProductUpdateItemJob`, `ProductShopBindingService.php`, `ProductImportItemsRelationManager.php`, `ProductBackups`, `ProcessProductImportBatchJobExcelFullCycleDuplicatesTest.php`, `ProductUpdateBatchesStatusEnum`, `.test_it_stops_update_flow_when_backup_request_fails`, `ProductImportItemsRestoreFromBackupTest.php`, `ProductShopBindingServiceAttributeTranslationTest.php`, `Illuminate\Database\Schema\Blueprint`, `Illuminate\Database\Eloquent\Collection`, `Manufacturer`, `ProcessCatalogProductRestoreItemJob`, `ProductsTableDeleteQueueTest.php`, `Category`, `.test_it_exports_single_import_product_to_shop_one_via_real_api`, `Illuminate\Database\Eloquent\Model`, `ProcessProductUpdateBatchJob.php`, `ProductShop`, `ProcessProductDeleteItemJob`, `ProductPayloadBuilderService.php`, `ProcessAttributeNameTranslationJob`, `EditProduct.php`, `ProductForm`, `ProductUpdateBatch`, `ProcessProductRestoreBatchJobTest.php`, `ProcessProductImportBatchJob.php`, `PHPUnit\Framework\TestCase`, `ProcessProductDeleteBatchJob`, `Illuminate\Support\Str`, `AiTranslationHashCacheServicesTest.php`, `Illuminate\Database\Capsule\Manager`, `ProductUpdateQueueService`, `Filament\Tables\Table`, `AttributeDescription`, `ShopLanguage`, `ProductAttributeTextAiTranslatorService`, `Brand`, `Illuminate\Support\Arr`, `ProductEditPersistenceService`, `OpenAiTranslatorService`, `string_value`, `ProductImportItemProductLinkingTest.php`, `ProcessProductUpdateBatchJob`, `ProcessProductExportItemJobFailureTest.php`, `ProductTranslationDispatchTest`, `ProcessProductImportBatchJobExcelFullCycleDuplicatesTest`, `.seedDeleteItem`, `ProductBackupRestoreServiceUnusedSelectionTest.php`, `.parent`, `ProcessProductImportBatchSeoUrlsLanguagesTest`, `ProductUpdateQueueService.php`, `ProductImportItemProductLinkingTest`, `ProductBatchJobsErrorAuditTest`, `EditProduct`, `ProductExportItemsStatusEnum`, `ProductsTableLocalUpdateQueueTest`?**
  _High betweenness centrality (0.115) - this node is a cross-community bridge._
- **What connects `EXCEL_FILE`, `GOOGLE_SHEET`, `ADMIN_PANEL` to the rest of the system?**
  _76 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `ProductToAttribute` be split into smaller, more focused modules?**
  _Cohesion score 0.046994535519125684 - nodes in this community are weakly interconnected._
- **Why does `Shop` connect `Shop` to `CatalogEntityShopScopedDuplicationTest.php`, `TestCase`, `ProductImportItem`, `ProductsTable.php`, `{closure#92}`, `ProcessProductUpdateItemJob.php`, `{closure#9}`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `ProductShopBindingService`, `Attribute`, `ProductBackups`, `ProcessProductExportItemJob`, `.test_it_stops_update_flow_when_backup_request_fails`, `ProcessProductUpdateItemJob`, `ProductShopBindingService.php`, `ProductImportItemsRelationManager.php`, `ProductImportItemsRelationManager`, `ProductUpdateItem`, `ProductShopBindingServiceAttributeTranslationTest.php`, `ProductDeleteItem`, `Illuminate\Database\Schema\Blueprint`, `Manufacturer`, `ProcessCatalogProductRestoreItemJob`, `Category`, `ProductImportBatch`, `.test_it_exports_single_import_product_to_shop_one_via_real_api`, `Illuminate\Database\Eloquent\Model`, `CommonTextFormTrait`, `ProductShop`, `ProcessProductDeleteItemJob`, `InteractsWithShopApi`, `ProductForm`, `ProductUpdateBatch`, `ProcessProductImportBatchJob.php`, `InteractsWithShopApiTest.php`, `Product`, `Filament\Tables\Table`, `Filament\Schemas\Schema`, `Brand`, `string_value`, `ProcessProductExportItemJobFailureTest.php`, `.seedDeleteItem`, `.parent`, `ProductExportItemsStatusEnum`?**
  _High betweenness centrality (0.095) - this node is a cross-community bridge._
- **Should `TestCase` be split into smaller, more focused modules?**
  _Cohesion score 0.03942652329749104 - nodes in this community are weakly interconnected._
- **Why does `TestCase` connect `TestCase` to `ProductBackups`, `ProcessProductExportItemJob`, `.test_it_stops_update_flow_when_backup_request_fails`, `ViewProductImportBatchItemsPageTest`, `ProductDeleteQueueServiceTest`, `ProcessProductUpdateItemJob`, `ProcessProductImportBatchJobExcelFullCycleDuplicatesTest.php`, `ProductUpdateBatchesStatusEnum`, `Illuminate\Database\Schema\Blueprint`, `ProductImportBatch`, `.test_it_exports_single_import_product_to_shop_one_via_real_api`, `ProcessProductShopBindingJob`, `ProductShop`, `ProductExportItem`, `ModelReadMethodsTest`, `ProductUpdateBatch`, `ProcessProductRestoreBatchJobTest.php`, `InteractsWithShopApiTest.php`, `Illuminate\Support\Str`, `Illuminate\Database\Capsule\Manager`, `Filament\Tables\Table`, `SdkClientGuardTest.php`, `CreateProductImportBatchGoogleSheetsAsyncTest`, `HelpersTest`, `ProcessProductUpdateBatchJob`, `ProductBatchErrorAuditServiceTest.php`, `ProcessProductExportItemJobFailureTest.php`, `ProductExportRecoveryServiceTest`, `ProductTranslationDispatchTest`, `ProcessProductImportBatchJobExcelFullCycleDuplicatesTest`, `.seedDeleteItem`, `ProductDeleteQueueServiceTest.php`, `ProductImportBatchesSourceTypeEnum`, `.parent`, `ProcessProductImportBatchSeoUrlsLanguagesTest`, `ProductBatchErrorAuditServiceTest`, `ProductBatchJobsErrorAuditTest`, `ProcessProductImportBatchJobGoogleSheetsAsyncExportTest`, `AppServiceProvider.php`, `EditProductAttributeNullLanguagePersistenceTest.php`, `ProductExportItemsStatusEnum`, `BatchErrorLogDownloadTest`?**
  _High betweenness centrality (0.050) - this node is a cross-community bridge._
- **Should `ProductImportItem` be split into smaller, more focused modules?**
  _Cohesion score 0.0613107822410148 - nodes in this community are weakly interconnected._