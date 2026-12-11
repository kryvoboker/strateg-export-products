# Graph Report - strateg-export-products  (2026-12-04)

## Corpus Check
- 371 files · ~142,629 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 36 file(s) not represented in the graph (top: (none) 18, .xml 9, .neon 7)

## Summary
- 3997 nodes · 9424 edges · 222 communities (96 shown, 126 thin omitted)
- Extraction: 99% EXTRACTED · 1% INFERRED · 0% AMBIGUOUS · INFERRED: 109 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `4e696466`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- ProductShopBindingService.php
- TestCase
- Illuminate\Database\Capsule\Manager
- ProductsTable.php
- Illuminate\Support\Facades\Log
- AttributesTable.php
- ProductShopBindingService
- Illuminate\Database\Eloquent\Relations\BelongsTo
- Manufacturer
- Category
- ProductImportItem
- ProductBackups
- ProcessProductExportItemJob
- ProductImportItemsRestoreFromBackupTest.php
- ProcessProductUpdateItemJob
- ShopLanguage
- ProductImportItemsRelationManager.php
- Attribute
- ProductImportItemsRelationManager
- ProductUpdateBatchesStatusEnum
- ProductUpdateItem
- Illuminate\Support\Str
- ProductDeleteItem
- Illuminate\Support\Facades\Schema
- Illuminate\Database\Schema\Blueprint
- ManufacturerDescription
- PHPUnit\Framework\TestCase
- ProcessCatalogProductRestoreItemJob
- ProductsTableDeleteQueueTest.php
- CategoriesTable.php
- ProductImportBatch
- Shop
- ProcessAttributeNameTranslationJob
- ProcessProductShopBindingJob
- Filament\Schemas\Schema
- ProcessProductUpdateBatchJob.php
- ProductShop
- ProcessProductDeleteItemJob
- ProductExportItem
- ProductPayloadBuilderService.php
- EditProduct.php
- ProductsTable
- Illuminate\Support\Collection
- InteractsWithShopApi
- Illuminate\Database\Eloquent\Collection
- ProductForm
- ProcessProductUpdateBatchJobLocalCreateOnMissingTest.php
- ProcessProductUpdateItemJob.php
- ProcessProductImportBatchJob
- ProductUpdateBatch
- ProductUpdateBatchesTable.php
- CatalogEntityShopScopedDuplicationTest.php
- AttributeDescription
- ProductSearchTablesTest.php
- ProcessProductDeleteBatchJob
- Product
- ProcessProductDeleteBatchJob.php
- ProductExportItem.php
- ProductResourceOptionsService
- ProductUpdateQueueService
- TotalModelItemsResourceTrait
- User
- ProductUpdateQueueService.php
- ShopLanguage.php
- ProductDeleteQueueService.php
- ProductResourceOptionsService.php
- Illuminate\Http\Client\Response
- Illuminate\Database\Eloquent\Model
- .buildOptionsByIds
- ProductShopBindingQueueService.php
- CreateProductImportBatchGoogleSheetsAsyncTest
- ProductExportQueueService
- Throwable
- Filament\Tables\Table
- ProductShop.php
- ProductBackupPayloadRestoreService
- ProductDeleteBatchesStatusEnum
- ProcessProductUpdateBatchJob
- CreateProductUpdateBatch
- ViewProductUpdateBatch.php
- ProductDeleteBatch
- ProcessProductExportItemJobFailureTest.php
- Filament\Forms\Components\DateTimePicker
- CategoryAttributeDeletionCascadeTest.php
- ProductExportRecoveryServiceTest
- ProductsTableLocalUpdateQueueTest
- ProductExportQueueService.php
- ProcessProductImportBatchJobExcelFullCycleDuplicatesTest
- Filament\Actions\Action
- .seedDeleteItem
- ProductImportItemsDeleteVisibilityTest
- .getShopLanguages
- Filament\Panel
- .getAttributeLabelsByIds
- AttributeDescriptionAiTranslatorService
- CategoryNameAiTranslatorService
- ManufacturerDescriptionAiTranslatorService
- Filament\Resources\Pages\ListRecords
- ProductNameAiTranslatorService
- DatabaseSeeder.php
- ProcessProductExportItemJobShopScopePayloadTest
- ProcessProductImportBatchSeoUrlsLanguagesTest
- ProductBatchErrorAuditServiceTest
- .test_it_stops_update_flow_when_backup_request_fails
- ProductExportRecoveryService.php
- .getShopLanguageOptions
- ProductImportBatchResource
- Filament\Tables\Columns\TextColumn
- ViewProductImportBatchItemsPageTest.php
- .getBrandOptionsByScope
- .getCategoryOptionsByScope
- EditProduct
- ProductImportBatchesSourceTypeEnum
- helpers.php
- NormalizesSeoSlug
- compilerOptions
- package.json
- ProcessProductImportBatchJob.php
- CategoryResource
- CreateProductImportBatch
- AiTranslationService
- ProcessProductRestoreBatchJobTest.php
- CategoryForm.php
- CategoryDescriptionAiTranslatorService
- Filament\Resources\Pages\EditRecord
- .handle
- ApiTelegramMessageService
- UserResource.php
- ProductEditPersistenceService
- require
- AttributeResource.php
- AiDbCachedTranslatorAbstract
- OpenAiTranslatorService
- TelegramChatMessageActionEnum
- app/composer.json
- NamingConventionSniff
- ProductTranslationDispatchTest
- FakeAiTranslationService
- ProductImportPayloadTranslationService
- require-dev
- Longman\TelegramBot\Entities\Update
- UserFactory.php
- ListProductUpdateBatches
- bootstrap/app.php
- scripts
- File
- config
- Strateg Export Products
- ProcessProductImportBatchJobGoogleSheetsAsyncExportTest
- AppServiceProvider.php
- psr-4
- OpenAiRelationsTrait.php
- .normalizeOrGenerateSeoUrls
- AiTranslationService.php
- .parent
- ShopLanguageResource
- 0001_01_01_000000_create_users_table.php
- clear_telephone
- extra
- category-children-browser.blade.php
- category-children-browser-node.blade.php
- vite-env.d.ts
- Controller.php
- 2026_02_19_190200_create_brands_tables.php
- 0001_01_01_000001_create_cache_table.php
- 2025_12_04_124023_add_lastname_telephone_avatar_is_active_fields_to_users_table.php
- 2025_12_04_215352_add_jsonb_indexes_to_product_import_items_table.php
- 2026_02_23_124552_add_jsonb_indexes_to_product_delete_items_table.php
- EditProductAttributeNullLanguagePersistenceTest.php
- .normalizeHeaderKey
- ProductExportItemsStatusEnum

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
10. `ProductShopBindingService` - 81 edges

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

## Communities (222 total, 126 thin omitted)

### Community 0 - "ProductShopBindingService.php"
Cohesion: 0.03
Nodes (33): {closure#18}(), {closure#16}(), ProductDiscount, ProductImage, ProductSpecial, ProductToAttribute, SeoUrl, {closure#1}() (+25 more)

### Community 1 - "TestCase"
Cohesion: 0.03
Nodes (40): CategoryFormExternalCategoryIdTest, {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}() (+32 more)

### Community 2 - "Illuminate\Database\Capsule\Manager"
Cohesion: 0.05
Nodes (4): channel(), ProcessProductImportBatchJobAutoBindShopIdTest, {closure#4}(), ProductExportItemBatchableCompatibilityTest

### Community 3 - "ProductsTable.php"
Cohesion: 0.05
Nodes (40): {closure#1}(), {closure#14}(), {closure#15}(), {closure#17}(), {closure#18}(), {closure#20}(), {closure#21}(), {closure#23}() (+32 more)

### Community 4 - "Illuminate\Support\Facades\Log"
Cohesion: 0.15
Nodes (3): ProcessCatalogProductRestoreBatchJob, ProcessProductRestoreBatchJob, ProcessProductTranslationJob

### Community 5 - "AttributesTable.php"
Cohesion: 0.05
Nodes (29): {closure#1}(), {closure#10}(), {closure#11}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}() (+21 more)

### Community 6 - "ProductShopBindingService"
Cohesion: 0.09
Nodes (3): {closure#11}(), {closure#4}(), ProductShopBindingService

### Community 7 - "Illuminate\Database\Eloquent\Relations\BelongsTo"
Cohesion: 0.06
Nodes (4): AttributeShop, BrandShop, CategoryShop, ManufacturerShop

### Community 8 - "Manufacturer"
Cohesion: 0.07
Nodes (8): Brand, {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}(), Manufacturer, ProductToManufacturerBrand, ProductShopBindingServiceExternalMappingsTest

### Community 9 - "Category"
Cohesion: 0.06
Nodes (5): Category, CategoryDescription, CategoryProduct, {closure#8}(), CatalogEntityShopScopedDuplicationTest

### Community 10 - "ProductImportItem"
Cohesion: 0.06
Nodes (24): {closure#10}(), {closure#11}(), {closure#12}(), {closure#14}(), {closure#21}(), {closure#22}(), {closure#31}(), {closure#33}() (+16 more)

### Community 11 - "ProductBackups"
Cohesion: 0.06
Nodes (5): ProductBackups, ProcessCatalogProductRestoreBatchJobTest, ProcessProductRestoreBatchJobTest, channel(), ProductBackupsRetentionTest

### Community 13 - "ProductImportItemsRestoreFromBackupTest.php"
Cohesion: 0.06
Nodes (4): normalize_array_payload(), ProductBackupRestoreService, channel(), ProductBackupRestoreServiceUnusedSelectionTest

### Community 15 - "ShopLanguage"
Cohesion: 0.08
Nodes (9): {closure#20}(), ProductDescription, ShopLanguage, {closure#1}(), {closure#12}(), ProductEditStateBuilderService, {closure#26}(), {closure#6}() (+1 more)

### Community 16 - "ProductImportItemsRelationManager.php"
Cohesion: 0.03
Nodes (14): {closure#1}(), {closure#112}(), {closure#79}(), {closure#80}(), {closure#81}(), {closure#82}(), {closure#84}(), {closure#85}() (+6 more)

### Community 17 - "Attribute"
Cohesion: 0.05
Nodes (10): Attribute, {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), AiTranslationCacheRelationTrait (+2 more)

### Community 18 - "ProductImportItemsRelationManager"
Cohesion: 0.07
Nodes (8): {closure#108}(), {closure#23}(), {closure#36}(), {closure#40}(), {closure#44}(), {closure#92}(), ProductImportItemsRelationManager, ProductImportItemsEditSanitizationTest

### Community 19 - "ProductUpdateBatchesStatusEnum"
Cohesion: 0.07
Nodes (16): ProductUpdateBatchesStatusEnum, CANCELED, COMPLETED, FAILED, NEW, PARTIAL_FAILED, PROCESSING, {closure#2}() (+8 more)

### Community 20 - "ProductUpdateItem"
Cohesion: 0.04
Nodes (33): {closure#1}(), {closure#10}(), {closure#11}(), {closure#14}(), {closure#16}(), {closure#17}(), {closure#18}(), {closure#19}() (+25 more)

### Community 21 - "Illuminate\Support\Str"
Cohesion: 0.09
Nodes (7): ProductUpdateItemsStatusEnum, FAILED, NEW, NORMALIZED, NOT_QUEUED, PROCESSING, SUCCESSED

### Community 23 - "ProductDeleteItem"
Cohesion: 0.11
Nodes (14): {closure#1}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#3}(), {closure#4}(), {closure#5}() (+6 more)

### Community 24 - "Illuminate\Support\Facades\Schema"
Cohesion: 0.02
Nodes (34): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#1}(), {closure#1}(), {closure#1}(), {closure#1}() (+26 more)

### Community 25 - "Illuminate\Database\Schema\Blueprint"
Cohesion: 0.03
Nodes (100): {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#17}() (+92 more)

### Community 27 - "PHPUnit\Framework\TestCase"
Cohesion: 0.09
Nodes (5): EditProductImmutableFieldsTest, ProductFormImmutableFieldsTest, ExampleTest, ProductUpdateItemsNoInlineEditTest, AiTranslationHashCacheServicesTest

### Community 29 - "ProductsTableDeleteQueueTest.php"
Cohesion: 0.09
Nodes (3): channel(), ProductsTableDeleteQueueTest, setUser()

### Community 30 - "CategoriesTable.php"
Cohesion: 0.08
Nodes (16): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}() (+8 more)

### Community 31 - "ProductImportBatch"
Cohesion: 0.06
Nodes (21): {closure#2}(), {closure#3}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}() (+13 more)

### Community 32 - "Shop"
Cohesion: 0.09
Nodes (17): {closure#11}(), {closure#8}(), {closure#16}(), {closure#51}(), {closure#53}(), {closure#55}(), {closure#57}(), {closure#59}() (+9 more)

### Community 33 - "ProcessAttributeNameTranslationJob"
Cohesion: 0.11
Nodes (4): CreateProduct, ProcessAttributeNameTranslationJob, ProcessCategoryNameTranslationJob, AiTranslationPromptBuilderService

### Community 34 - "ProcessProductShopBindingJob"
Cohesion: 0.10
Nodes (5): ProcessProductShopBindingJob, channel(), ProcessProductShopBindingJobLoggingTest, ProcessProductShopBindingJobTest, ProductShopBindingQueueServiceTest

### Community 35 - "Filament\Schemas\Schema"
Cohesion: 0.08
Nodes (9): ProductImportBatchForm, ProductUpdateBatchForm, ShopLanguageForm, ShopLanguagesRelationManager, ShopForm, CommonTextFormTrait, ImageFormTrait, ToggleCheckboxFormTrait (+1 more)

### Community 37 - "ProductShop"
Cohesion: 0.08
Nodes (9): {closure#41}(), {closure#45}(), {closure#69}(), {closure#76}(), {closure#13}(), {closure#20}(), {closure#52}(), {closure#9}() (+1 more)

### Community 39 - "ProductExportItem"
Cohesion: 0.10
Nodes (6): {closure#4}(), ProductExportItem, {closure#1}(), ProductExportBatchStatusService, SingleProductExportToShopOneLiveTest, ProductExportQueueServiceTest

### Community 40 - "ProductPayloadBuilderService.php"
Cohesion: 0.09
Nodes (8): {closure#10}(), {closure#11}(), {closure#15}(), {closure#19}(), {closure#2}(), {closure#20}(), {closure#23}(), {closure#3}()

### Community 43 - "Illuminate\Support\Collection"
Cohesion: 0.14
Nodes (11): {closure#15}(), {closure#16}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#8}(), {closure#9}(), {closure#22}() (+3 more)

### Community 44 - "InteractsWithShopApi"
Cohesion: 0.16
Nodes (3): {closure#1}(), InteractsWithShopApi, validate_url()

### Community 45 - "Illuminate\Database\Eloquent\Collection"
Cohesion: 0.11
Nodes (10): {closure#12}(), {closure#12}(), {closure#20}(), {closure#12}(), {closure#52}(), {closure#54}(), {closure#56}(), {closure#58}() (+2 more)

### Community 47 - "ProcessProductUpdateBatchJobLocalCreateOnMissingTest.php"
Cohesion: 0.10
Nodes (20): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#15}(), {closure#16}() (+12 more)

### Community 50 - "ProductUpdateBatch"
Cohesion: 0.14
Nodes (4): {closure#2}(), {closure#3}(), ProductUpdateBatch, ProductUpdateQueueServiceTest

### Community 51 - "ProductUpdateBatchesTable.php"
Cohesion: 0.11
Nodes (11): ProductUpdateBatchResource, {closure#10}(), {closure#13}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+3 more)

### Community 56 - "Product"
Cohesion: 0.04
Nodes (26): {closure#1}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#17}(), {closure#18}(), {closure#19}(), {closure#2}() (+18 more)

### Community 57 - "ProcessProductDeleteBatchJob.php"
Cohesion: 0.12
Nodes (5): ProductDeleteItemsStatusEnum, DELETED, FAILED, NEW, PROCESSING

### Community 59 - "ProductResourceOptionsService"
Cohesion: 0.16
Nodes (3): {closure#3}(), {closure#9}(), ProductResourceOptionsService

### Community 62 - "TotalModelItemsResourceTrait"
Cohesion: 0.07
Nodes (11): AdminNavigationGroupEnum, Catalog, ProductManagement, Shops, Users, BrandResource, ManufacturerResource, ListManufacturers (+3 more)

### Community 64 - "ProductUpdateQueueService.php"
Cohesion: 0.14
Nodes (7): ProductUpdateBatchesSourceTypeEnum, CSV_FILE, EDIT_PRODUCT_API, EXCEL_FILE, GOOGLE_SHEET, LOCAL_PRODUCTS, {closure#3}()

### Community 65 - "ShopLanguage.php"
Cohesion: 0.20
Nodes (6): {closure#1}(), {closure#2}(), {closure#4}(), {closure#5}(), {closure#8}(), {closure#9}()

### Community 66 - "ProductDeleteQueueService.php"
Cohesion: 0.15
Nodes (6): ProductDeleteBatchesSourceTypeEnum, ADMIN_PANEL, EXCEL_FILE, GOOGLE_SHEET, LOCAL_PRODUCTS, NormalizesProductServiceInput

### Community 67 - "ProductResourceOptionsService.php"
Cohesion: 0.06
Nodes (4): {closure#13}(), {closure#14}(), {closure#15}(), {closure#19}()

### Community 68 - "Illuminate\Http\Client\Response"
Cohesion: 0.26
Nodes (6): {closure#1}(), {closure#1}(), {closure#2}(), {closure#5}(), {closure#4}(), {closure#5}()

### Community 69 - "Illuminate\Database\Eloquent\Model"
Cohesion: 0.07
Nodes (10): CreateBrand, EditBrand, BrandForm, {closure#2}(), CreateManufacturer, EditManufacturer, ManufacturerForm, CreateShopLanguage (+2 more)

### Community 70 - ".buildOptionsByIds"
Cohesion: 0.23
Nodes (4): {closure#1}(), {closure#11}(), {closure#4}(), {closure#5}()

### Community 77 - "Filament\Tables\Table"
Cohesion: 0.06
Nodes (7): BrandsTable, CategoriesTable, ManufacturersTable, ProductDeleteItemsRelationManager, ProductDeletesTable, ProductUpdateBatchesTable, ShopLanguagesTable

### Community 80 - "ProductDeleteBatchesStatusEnum"
Cohesion: 0.25
Nodes (7): ProductDeleteBatchesStatusEnum, CANCELED, COMPLETED, FAILED, NEW, PARTIAL_FAILED, PROCESSING

### Community 81 - "ProcessProductUpdateBatchJob"
Cohesion: 0.08
Nodes (3): ProcessProductUpdateBatchJob, ProcessProductUpdateBatchJobLocalCreateOnMissingTest, ProductUpdateInstructionsLogicTest

### Community 83 - "ViewProductUpdateBatch.php"
Cohesion: 0.36
Nodes (3): {closure#1}(), {closure#2}(), ViewProductUpdateBatch

### Community 84 - "ProductDeleteBatch"
Cohesion: 0.12
Nodes (5): CreateProductDelete, {closure#2}(), {closure#3}(), ProductDeleteBatch, ProductDeleteQueueServiceTest

### Community 85 - "ProcessProductExportItemJobFailureTest.php"
Cohesion: 0.04
Nodes (53): {closure#1}(), {closure#1}(), {closure#10}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+45 more)

### Community 87 - "CategoryAttributeDeletionCascadeTest.php"
Cohesion: 0.25
Nodes (7): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}()

### Community 103 - "Filament\Resources\Pages\ListRecords"
Cohesion: 0.07
Nodes (8): ListBrands, ListProductDeletes, ProductDeleteResource, ProductDeleteForm, {closure#6}(), {closure#7}(), ListProductImportBatches, ListShops

### Community 110 - "ProductExportRecoveryService.php"
Cohesion: 0.13
Nodes (5): ProcessQueueOnceCommand, RecoverStaleProductExportsCommand, {closure#1}(), {closure#2}(), ProductExportRecoveryService

### Community 112 - "ProductImportBatchResource"
Cohesion: 0.12
Nodes (7): {closure#1}(), {closure#2}(), ViewProductDeleteBatch, {closure#1}(), {closure#2}(), ViewProductImportBatch, ProductImportBatchResource

### Community 113 - "Filament\Tables\Columns\TextColumn"
Cohesion: 0.11
Nodes (7): ShopsTable, BooleanFilterTrait, FieldOptionResolverTrait, BooleanTableTrait, CommonTextTableTrait, DateTableTrait, ImageTableTrait

### Community 118 - "EditProduct"
Cohesion: 0.09
Nodes (5): {closure#3}(), EditProduct, EditProductApiSaveSanitizationTest, channel(), EditProductExternalProductIdTest

### Community 122 - "ProductImportBatchesSourceTypeEnum"
Cohesion: 0.13
Nodes (9): ProductImportBatchesSourceTypeEnum, ADMIN_PANEL, CSV_FILE, EXCEL_FILE, GOOGLE_SHEET, {closure#1}(), {closure#1}(), {closure#1}() (+1 more)

### Community 129 - "helpers.php"
Cohesion: 0.07
Nodes (21): {closure#11}(), {closure#12}(), {closure#24}(), decode_html_entities(), escape_special_html(), from_json(), get_now_date(), json_decode_throw() (+13 more)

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
Nodes (7): CategoryResource, CreateCategory, EditCategory, {closure#5}(), {closure#6}(), ListCategories, CategoryForm

### Community 174 - "AiTranslationService"
Cohesion: 0.11
Nodes (3): AiTranslationService, BrandDescriptionAiTranslatorService, AiTranslationServiceRoutingTest

### Community 178 - "ProcessProductRestoreBatchJobTest.php"
Cohesion: 0.11
Nodes (13): channel(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#2}(), {closure#3}(), {closure#4}() (+5 more)

### Community 190 - "CategoryForm.php"
Cohesion: 0.06
Nodes (5): {closure#2}(), {closure#2}(), {closure#3}(), {closure#7}(), {closure#2}()

### Community 193 - "Filament\Resources\Pages\EditRecord"
Cohesion: 0.12
Nodes (4): EditProductDelete, CreateShop, EditShop, ShopResource

### Community 199 - ".handle"
Cohesion: 0.19
Nodes (5): LogFilamentErrors, SetDefaultLocalePrefix, get_allowed_locales(), string_to_array(), string_value()

### Community 203 - "UserResource.php"
Cohesion: 0.11
Nodes (5): CreateUser, EditUser, ListUsers, UsersTable, UserResource

### Community 205 - "require"
Cohesion: 0.13
Nodes (15): require, ext-pdo, ext-xhprof, filament/filament, laravel/framework, laravel-lang/lang, laravel/tinker, livewire/livewire (+7 more)

### Community 210 - "AttributeResource.php"
Cohesion: 0.09
Nodes (6): AttributeResource, CreateAttribute, EditAttribute, ListAttributes, AttributeForm, AttributesTable

### Community 213 - "OpenAiTranslatorService"
Cohesion: 0.14
Nodes (4): OpenAiTranslatorService, OpenAiRateLimiterService, BrandNameAiTranslatorService, ManufacturerNameAiTranslatorService

### Community 214 - "TelegramChatMessageActionEnum"
Cohesion: 0.15
Nodes (12): TelegramChatMessageActionEnum, CHOOSE_STICKER, FIND_LOCATION, RECORD_VIDEO, RECORD_VIDEO_NOTE, RECORD_VOICE, TYPING, UPLOAD_DOCUMENT (+4 more)

### Community 215 - "app/composer.json"
Cohesion: 0.15
Nodes (12): authors, autoload-dev, psr-4, description, keywords, license, minimum-stability, name (+4 more)

### Community 227 - "require-dev"
Cohesion: 0.17
Nodes (12): require-dev, barryvdh/laravel-debugbar, fakerphp/faker, filament/upgrade, larastan/larastan, laravel/boost, laravel/pail, laravel/pint (+4 more)

### Community 232 - "Longman\TelegramBot\Entities\Update"
Cohesion: 0.38
Nodes (5): get_telegram_doc(), get_telegram_message(), get_telegram_photo(), is_telegram_has_doc(), is_telegram_has_photo()

### Community 236 - "bootstrap/app.php"
Cohesion: 0.38
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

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

### Community 256 - "AiTranslationService.php"
Cohesion: 0.15
Nodes (3): AttributeNameAiTranslatorService, ProductAttributeTextAiTranslatorService, ProductDescriptionAiTranslatorService

### Community 258 - "ShopLanguageResource"
Cohesion: 0.14
Nodes (4): EditShopLanguage, ListShopLanguages, CommonTrait, ShopLanguageResource

### Community 261 - "0001_01_01_000000_create_users_table.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 262 - "clear_telephone"
Cohesion: 0.50
Nodes (4): {closure#1}(), {closure#2}(), clear_telephone(), parse_telephone()

### Community 266 - "extra"
Cohesion: 0.67
Nodes (3): extra, laravel, dont-discover

### Community 337 - "2026_02_19_190200_create_brands_tables.php"
Cohesion: 0.18
Nodes (4): {closure#1}(), {closure#1}(), {closure#2}(), {closure#3}()

### Community 345 - "EditProductAttributeNullLanguagePersistenceTest.php"
Cohesion: 0.25
Nodes (4): {closure#1}(), {closure#2}(), {closure#3}(), EditProductAttributeNullLanguagePersistenceTest

### Community 346 - ".normalizeHeaderKey"
Cohesion: 0.33
Nodes (3): {closure#21}(), {closure#22}(), {closure#4}()

### Community 350 - "ProductExportItemsStatusEnum"
Cohesion: 0.04
Nodes (35): ProductExportItemsStatusEnum, EXPORTED, FAILED, NORMALIZED, PARTIAL_FAILED, PROCESSING, QUEUED, ProductImportBatchesStatusEnum (+27 more)

## Knowledge Gaps
- **76 isolated node(s):** `EXCEL_FILE`, `GOOGLE_SHEET`, `ADMIN_PANEL`, `LOCAL_PRODUCTS`, `NEW` (+71 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 1319 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **126 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Product` connect `Product` to `ProductShopBindingService.php`, `AiTranslationService.php`, `TestCase`, `ProductsTable.php`, `Illuminate\Support\Facades\Log`, `Illuminate\Database\Capsule\Manager`, `ProductShopBindingService`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `Manufacturer`, `Category`, `ProductImportItem`, `ProductBackups`, `ProcessProductExportItemJob`, `ProductImportItemsRestoreFromBackupTest.php`, `ProcessProductUpdateItemJob`, `ShopLanguage`, `ProductImportItemsRelationManager.php`, `Attribute`, `ProductImportItemsRelationManager`, `ProductUpdateBatchesStatusEnum`, `ProductUpdateItem`, `Illuminate\Support\Str`, `ProductShopBindingServiceAttributeTranslationTest.php`, `Illuminate\Database\Schema\Blueprint`, `ManufacturerDescription`, `PHPUnit\Framework\TestCase`, `ProcessCatalogProductRestoreItemJob`, `ProductsTableDeleteQueueTest.php`, `ProcessProductImportBatchJob.php`, `ProcessAttributeNameTranslationJob`, `ProcessProductShopBindingJob`, `ProcessProductUpdateBatchJob.php`, `ProductShop`, `ProcessProductDeleteItemJob`, `ProductExportItem`, `ProductPayloadBuilderService.php`, `EditProduct.php`, `ProductsTable`, `Illuminate\Database\Eloquent\Collection`, `ProductForm`, `ProcessProductUpdateBatchJobLocalCreateOnMissingTest.php`, `ProcessProductUpdateItemJob.php`, `ProcessProductImportBatchJob`, `ProcessProductRestoreBatchJobTest.php`, `ProductUpdateBatch`, `ProductSearchTablesTest.php`, `ProcessProductDeleteBatchJob`, `ProcessProductDeleteBatchJob.php`, `ProductExportItem.php`, `ProductUpdateQueueService`, `TotalModelItemsResourceTrait`, `ProductUpdateQueueService.php`, `Illuminate\Database\Eloquent\Model`, `Throwable`, `ProductEditPersistenceService`, `ProductBackupPayloadRestoreService`, `ProcessProductUpdateBatchJob`, `ProcessProductExportItemJobFailureTest.php`, `ProductsTableLocalUpdateQueueTest`, `ProductTranslationDispatchTest`, `ProcessProductImportBatchJobExcelFullCycleDuplicatesTest`, `Filament\Actions\Action`, `.seedDeleteItem`, `ProductExportItemsStatusEnum`, `ProductNameAiTranslatorService`, `ProcessProductExportItemJobShopScopePayloadTest`, `ProcessProductImportBatchSeoUrlsLanguagesTest`, `.test_it_stops_update_flow_when_backup_request_fails`, `Illuminate\Database\Eloquent\Relations\HasOne`, `EditProduct`?**
  _High betweenness centrality (0.096) - this node is a cross-community bridge._
- **What connects `EXCEL_FILE`, `GOOGLE_SHEET`, `ADMIN_PANEL` to the rest of the system?**
  _76 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `ProductShopBindingService.php` be split into smaller, more focused modules?**
  _Cohesion score 0.03119015047879617 - nodes in this community are weakly interconnected._
- **Why does `Shop` connect `Shop` to `ProductShopBindingService.php`, `TestCase`, `ProductsTable.php`, `Illuminate\Support\Facades\Log`, `AttributesTable.php`, `ProductShopBindingService`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `Category`, `ProductImportItem`, `ProductBackups`, `ProcessProductExportItemJob`, `ProcessProductUpdateItemJob`, `ProductImportItemsRelationManager.php`, `Attribute`, `ProductImportItemsRelationManager`, `ProductUpdateItem`, `ProductShopBindingServiceAttributeTranslationTest.php`, `ProductDeleteItem`, `Illuminate\Database\Schema\Blueprint`, `ManufacturerDescription`, `ProcessCatalogProductRestoreItemJob`, `CategoriesTable.php`, `ProductImportBatch`, `ProcessProductImportBatchJob.php`, `ProcessProductDeleteItemJob`, `ProductExportItem`, `InteractsWithShopApi`, `ProductForm`, `ProcessProductUpdateItemJob.php`, `ProcessProductImportBatchJob`, `ProductUpdateBatchesTable.php`, `CatalogEntityShopScopedDuplicationTest.php`, `Product`, `TotalModelItemsResourceTrait`, `CategoryForm.php`, `Illuminate\Database\Eloquent\Model`, `Filament\Tables\Table`, `ProductShop.php`, `ProcessProductExportItemJobFailureTest.php`, `.seedDeleteItem`, `ProductExportItemsStatusEnum`, `ProcessProductExportItemJobShopScopePayloadTest`, `.test_it_stops_update_flow_when_backup_request_fails`?**
  _High betweenness centrality (0.077) - this node is a cross-community bridge._
- **Should `TestCase` be split into smaller, more focused modules?**
  _Cohesion score 0.03467954345917471 - nodes in this community are weakly interconnected._
- **Why does `Category` connect `Category` to `ProductShopBindingService.php`, `.parent`, `TestCase`, `ProductsTable.php`, `Illuminate\Database\Capsule\Manager`, `ProductShopBindingService`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `Manufacturer`, `ShopLanguage`, `ProductImportItemsRelationManager.php`, `Attribute`, `ProductImportItemsRelationManager`, `ProductShopBindingServiceAttributeTranslationTest.php`, `Illuminate\Database\Schema\Blueprint`, `ManufacturerDescription`, `PHPUnit\Framework\TestCase`, `CategoriesTable.php`, `ProcessProductImportBatchJob.php`, `ProcessProductUpdateBatchJob.php`, `CategoryResource`, `EditProduct.php`, `ProductPayloadBuilderService.php`, `ProcessProductImportBatchJob`, `CatalogEntityShopScopedDuplicationTest.php`, `ProductSearchTablesTest.php`, `ProductShopBindingServiceExternalMappingsTest.php`, `CategoryForm.php`, `CategoryDescriptionAiTranslatorService`, `ProductResourceOptionsService.php`, `Illuminate\Database\Eloquent\Model`, `.buildOptionsByIds`, `ProductEditPersistenceService`, `Filament\Tables\Table`, `ProductBackupPayloadRestoreService`, `ProcessProductUpdateBatchJob`, `CategoryAttributeDeletionCascadeTest.php`, `CategoryNameAiTranslatorService`, `EditProduct`?**
  _High betweenness centrality (0.045) - this node is a cross-community bridge._
- **Should `Illuminate\Database\Capsule\Manager` be split into smaller, more focused modules?**
  _Cohesion score 0.05076679005817028 - nodes in this community are weakly interconnected._