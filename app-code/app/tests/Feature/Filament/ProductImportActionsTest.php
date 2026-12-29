<?php

declare(strict_types=1);

namespace Tests\Feature\Filament;

use App\Enums\Product\Export\ProductExportItemsStatusEnum;
use App\Enums\Product\Import\ProductImportBatchesSourceTypeEnum;
use App\Enums\Product\Import\ProductImportBatchesStatusEnum;
use App\Enums\Product\Import\ProductImportItemsStatusEnum;
use App\Filament\Resources\ProductImports\Pages\CreateProductImportBatch;
use App\Filament\Resources\ProductImports\Pages\ListProductImportBatches;
use App\Filament\Resources\ProductImports\Pages\ViewProductImportBatch;
use App\Filament\Resources\ProductImports\ProductImportBatchResource;
use App\Filament\Resources\ProductImports\RelationManagers\ProductImportItemsRelationManager;
use App\Models\Attributes\Attribute;
use App\Models\Products\Exports\ProductExportItem;
use App\Models\Products\Imports\ProductImportBatch;
use App\Models\Products\Imports\ProductImportItem;
use App\Models\Products\Product;
use App\Models\Products\ProductShop;
use App\Models\Seo\SeoUrl;
use App\Models\Shops\Shop;
use App\Models\Shops\ShopLanguage;
use App\Models\Users\User;
use App\Services\Products\Import\ProductImportSheet;
use App\Services\Products\ProductExportQueueService;
use App\Services\Products\ProductShopBindingQueueService;
use App\Supports\Services\Products\ProductDeleteQueueService;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Filament\Notifications\Notification;
use Filament\Support\Exceptions\Halt;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Livewire;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PHPUnit\Framework\Attributes\TestWith;
use ReflectionMethod;
use Tests\Concerns\RunsApplicationMigrations;
use Tests\TestCase;

class ProductImportActionsTest extends TestCase
{
    use RunsApplicationMigrations;

    private Shop $first_shop;

    private Shop $second_shop;

    protected function setUp(): void
    {
        parent::setUp();

        $this->runApplicationMigrations();
        Filament::setCurrentPanel('opa-chirik');
        Queue::fake();

        $this->actingAs(User::query()->create([
            'name'      => 'Import Editor',
            'email'     => 'import-actions@example.test',
            'password'  => 'password',
            'is_active' => true,
        ]));

        $this->first_shop  = $this->makeShop('First');
        $this->second_shop = $this->makeShop('Second');
    }

    public function test_import_items_show_their_product_and_source_row_and_only_the_items_of_the_batch(): void
    {
        $batch        = $this->makeBatch();
        $item         = $this->makeItem($batch, 'SHOWN', ['source_meta' => ['row_number' => 7]]);
        $without      = $this->makeItem($batch, null);
        $another_item = $this->makeItem($this->makeBatch(), 'OTHER');
        $empty_value  = __('admin/product_imports/batches.columns.empty_value');

        $this->items($batch)
            ->assertCanSeeTableRecords([$item, $without])
            ->assertCanNotSeeTableRecords([$another_item])
            ->assertTableColumnStateSet('product.model', 'SHOWN', $item)
            ->assertTableColumnStateSet('product.sku', 'SHOWN', $item)
            ->assertTableColumnStateSet('product.ean', 'SHOWN', $item)
            ->assertTableColumnStateSet('product.model', '', $without)
            ->assertTableColumnStateSet('payload.source_meta.row_number', '7', $item)
            ->assertTableColumnStateSet('payload.source_meta.row_number', $empty_value, $without)
            ->filterTable('search_fields', ['model' => 'shown'])
            ->assertCanSeeTableRecords([$item])
            ->assertCanNotSeeTableRecords([$without, $another_item]);
    }

    public function test_the_payload_is_shown_escaped(): void
    {
        $batch = $this->makeBatch();
        $item  = $this->makeItem($batch, 'A', ['name' => '<b>Cable</b>']);

        $this->items($batch)
            ->mountAction(TestAction::make('viewPayload')->table($item))
            ->assertMountedActionModalSeeHtml('&lt;b&gt;Cable&lt;/b&gt;')
            ->assertMountedActionModalDontSeeHtml('<b>Cable</b>');
    }

    public function test_an_unbound_product_is_edited_with_its_seo_language(): void
    {
        $language = ShopLanguage::query()->create([
            'shop_id'    => $this->first_shop->id,
            'name'       => 'Ukrainian',
            'code'       => 'uk',
            'is_default' => true,
        ]);
        $batch   = $this->makeBatch();
        $item    = $this->makeItem($batch, 'EDIT');
        $product = Product::query()->findOrFail($item->product_id);
        SeoUrl::query()->create([
            'seoable_type'     => Product::class,
            'seoable_id'       => $product->id,
            'shop_language_id' => $language->id,
            'query_key'        => 'product_id',
            'query_value'      => '1',
            'keyword'          => 'cable',
            'sort_order'       => 1,
        ]);

        $this->items($batch)
            ->mountAction(TestAction::make('editProduct')->table($item))
            ->assertMountedActionModalSee('Ukrainian')
            ->fillForm(['price' => 25])
            ->callMountedAction()
            ->assertHasNoFormErrors();

        self::assertSame(25.0, (float) $product->refresh()->price);
        self::assertSame('cable', SeoUrl::query()->where('seoable_id', $product->id)->sole()->keyword);
    }

    public function test_choosing_a_shop_for_an_import_item_keeps_the_data_without_a_language(): void
    {
        $default = $this->makeLanguage('Ukrainian', 'uk', true);
        $batch   = $this->makeBatch();
        $item    = $this->makeItem($batch, 'EDIT');
        $product = Product::query()->findOrFail($item->product_id);
        $product->descriptions()->create(['name' => 'Cable', 'description' => 'A long cable']);
        $attribute = Attribute::query()->create(['sort_order' => 1, 'is_active' => true]);
        $attribute->descriptions()->create(['name' => 'Cable length']);
        $product->productToAttributes()->create(['attribute_id' => $attribute->id, 'text' => '3 m']);
        $product->seoUrl()->create(['query_key' => '', 'query_value' => (string) $product->id, 'keyword' => 'cable', 'sort_order' => 1]);

        $this->items($batch)
            ->mountAction(TestAction::make('editProduct')->table($item))
            ->set('mountedActions.0.data.bind_shop_id', $this->first_shop->id)
            ->callMountedAction()
            ->assertHasNoFormErrors();

        self::assertTrue(ProductShop::query()->where('product_id', $product->id)->where('shop_id', $this->first_shop->id)->exists());
        $this->assertDatabaseHas('product_descriptions', [
            'product_id'       => $product->id,
            'shop_language_id' => $default->id,
            'name'             => 'Cable',
            'description'      => 'A long cable',
        ]);
        self::assertSame(
            [['attribute_id' => $attribute->id, 'shop_language_id' => $default->id, 'text' => '3 m']],
            $product->productToAttributes()->get(['attribute_id', 'shop_language_id', 'text'])->toArray(),
        );
        $this->assertDatabaseHas('seo_urls', ['seoable_id' => $product->id, 'shop_language_id' => $default->id, 'keyword' => 'cable']);
    }

    public function test_choosing_a_shop_for_an_import_item_selects_its_default_language(): void
    {
        $default = $this->makeLanguage('Ukrainian', 'uk', true);
        $this->makeLanguage('English', 'en');
        $batch = $this->makeBatch();

        $this->items($batch)
            ->mountAction(TestAction::make('editProduct')->table($this->makeItem($batch, 'EDIT')))
            ->set('mountedActions.0.data.bind_shop_id', $this->first_shop->id)
            ->assertSet('mountedActions.0.data.bind_shop_language_id', $default->id);
    }

    public function test_the_product_of_an_import_item_is_deleted_from_the_selected_shop_only(): void
    {
        $batch = $this->makeBatch();
        $item  = $this->makeItem($batch, 'ONE');
        foreach ([$this->first_shop, $this->second_shop] as $shop) {
            // A product has one binding per import batch.
            ProductShop::query()->create([
                'product_import_batch_id' => $this->makeBatch()->id,
                'product_id'              => $item->product_id,
                'shop_id'                 => $shop->id,
                'external_product_id'     => 1000 + $shop->id,
            ]);
        }
        $this->expectDelete([(int) $item->product_id], [$this->second_shop->id]);

        $this->items($batch)
            ->callAction(TestAction::make('deleteProductFromShops')->table($item), ['shop_ids' => [(string) $this->second_shop->id]])
            ->assertHasNoFormErrors()
            ->assertNotified(__('admin/product_deletes/batches.messages.item_delete_queued'));
    }

    public function test_the_products_of_the_selected_import_items_are_deleted_from_the_selected_shops(): void
    {
        $batch  = $this->makeBatch();
        $first  = $this->makeItem($batch, 'A');
        $second = $this->makeItem($batch, 'B');
        $this->expectDelete([(int) $first->product_id, (int) $second->product_id], [$this->first_shop->id, $this->second_shop->id]);

        $this->items($batch)
            ->selectTableRecords([$first, $this->makeItem($batch, null), $second])
            ->callAction(TestAction::make('deleteProductsFromShops')->table()->bulk(), $this->bothShops())
            ->assertHasNoFormErrors()
            ->assertNotified(__('admin/product_deletes/batches.messages.bulk_delete_queued'));
    }

    /**
     * @param  class-string  $service
     */
    #[TestWith([ProductShopBindingQueueService::class, 'bindProductsToShops', 'bulk_bind_queued'])]
    #[TestWith([ProductExportQueueService::class, 'exportProductsToShops', 'bulk_export_queued'])]
    public function test_the_selected_items_and_batches_are_queued_for_the_selected_shops(string $service, string $action, string $message): void
    {
        $batch = $this->makeBatch();
        $items = [$this->makeItem($batch, 'A'), $this->makeItem($batch, 'B')];
        $this->expectQueued($service, $items, [$batch]);

        $this->items($batch)
            ->selectTableRecords($items)
            ->callAction(TestAction::make($action)->table()->bulk(), $this->bothShops())
            ->assertHasNoFormErrors()
            ->assertNotified(__('admin/product_imports/batches.messages.' . $message));

        Livewire::test(ListProductImportBatches::class)
            ->selectTableRecords([$batch])
            ->callAction(TestAction::make($action)->table()->bulk(), $this->bothShops())
            ->assertHasNoFormErrors()
            ->assertNotified(__('admin/product_imports/batches.messages.' . $message));
    }

    public function test_the_failed_exports_of_the_selected_items_are_retried(): void
    {
        $batch = $this->makeBatch();
        $item  = $this->makeItem($batch, 'A');
        $this->mock(ProductExportQueueService::class)
            ->shouldReceive('retryFailedForImportItems')
            ->once()
            ->withArgs(static fn (Collection $records): bool => $records->pluck('id')->all() === [$item->id])
            ->andReturn(['failed_found' => 1, 'queued' => 1]);

        $this->items($batch)
            ->selectTableRecords([$item])
            ->callAction(TestAction::make('retryFailedExports')->table()->bulk())
            ->assertNotified(__('admin/product_imports/batches.messages.bulk_retry_queued'));
    }

    /**
     * @param  'retryFailedForImportBatches'|'retryFailedForImportItems'|'retryFailedForSingleImportItem'  $method
     */
    #[TestWith(['retryFailedForImportBatches', false, 1])]
    #[TestWith(['retryFailedForImportBatches', true, 1])]
    #[TestWith(['retryFailedForImportItems', false, 1])]
    #[TestWith(['retryFailedForImportItems', true, 0])]
    #[TestWith(['retryFailedForSingleImportItem', false, 0])]
    #[TestWith(['retryFailedForSingleImportItem', true, 1])]
    public function test_a_retry_passes_the_confirmation_and_shows_what_it_skipped(string $method, bool $is_confirmed, int $queued): void
    {
        $batch = $this->makeBatch();
        $item  = $this->makeItem($batch, 'A');
        ProductExportItem::query()->create([
            'batchable_type' => ProductImportBatch::class,
            'batchable_id'   => $batch->id,
            'product_id'     => $item->product_id,
            'status'         => ProductExportItemsStatusEnum::FAILED->value,
        ]);
        $this->mock(ProductExportQueueService::class)
            ->shouldReceive($method)
            ->once()
            ->withArgs(static fn (mixed $selected, bool $retry_ambiguous): bool => $retry_ambiguous === $is_confirmed)
            ->andReturn(['failed_found' => 9, 'queued' => $queued, 'skipped_not_bound' => 5, 'skipped_ambiguous' => 3]);

        [$page, $action] = match ($method) {
            'retryFailedForImportBatches'    => [Livewire::test(ListProductImportBatches::class)->selectTableRecords([$batch]), TestAction::make('retryFailedExports')->table()->bulk()],
            'retryFailedForImportItems'      => [$this->items($batch)->selectTableRecords([$item]), TestAction::make('retryFailedExports')->table()->bulk()],
            'retryFailedForSingleImportItem' => [$this->items($batch), TestAction::make('retryFailedProductExports')->table($item)],
        };
        $page->mountAction($action)
            ->assertMountedActionModalSee(__('admin/product_imports/batches.retry_dialog.retry_ambiguous'))
            ->assertSchemaStateSet(['retry_ambiguous' => false]);

        if ($is_confirmed) {
            $page->fillForm(['retry_ambiguous' => true]);
        }

        $title = match (true) {
            $queued === 0                                => 'retry_nothing_queued',
            $method === 'retryFailedForSingleImportItem' => 'item_retry_queued',
            default                                      => 'bulk_retry_queued',
        };
        $notification = Notification::make()
            ->title(__('admin/product_imports/batches.messages.' . $title))
            ->body("Знайдено невдалих вигрузок: 9; поставлено в чергу повторно: $queued; не прив'язані до магазину: 5; потребують перевірки в магазині: 3.");

        $page->callMountedAction()
            ->assertHasNoFormErrors()
            ->assertNotified($queued === 0 ? $notification->warning() : $notification->success());
    }

    public function test_a_processing_batch_can_not_be_opened(): void
    {
        $batch      = $this->makeBatch();
        $processing = $this->makeBatch(ProductImportBatchesStatusEnum::PROCESSING);

        Livewire::test(ListProductImportBatches::class)
            ->assertActionHasUrl(TestAction::make('openResult')->table($batch), ProductImportBatchResource::getUrl('view', ['record' => $batch]))
            ->assertActionEnabled(TestAction::make('openResult')->table($batch))
            ->assertActionDisabled(TestAction::make('openResult')->table($processing));
    }

    public function test_an_excel_file_needs_every_required_sheet_and_column(): void
    {
        $validate = new ReflectionMethod(CreateProductImportBatch::class, 'validateExcelStructure');
        $page     = new CreateProductImportBatch();
        Storage::fake();

        $validate->invoke($page, $this->makeExcel('valid.xlsx'));

        foreach ([$this->makeExcel('column.xlsx', without_column: 'Model'), $this->makeExcel('sheet.xlsx', without_sheet: 'Seo Url')] as $path) {
            try {
                $validate->invoke($page, $path);
                self::fail("$path was accepted");
            } catch (Halt) {
                $this->addToAssertionCount(1);
            }
        }
    }

    public function test_an_excel_file_with_other_spellings_of_the_required_columns_is_accepted(): void
    {
        Storage::fake();
        $path = $this->makeExcel('spellings.xlsx', renamed_columns: ['Product Id' => 'Product ID', 'Model' => 'MODEL', 'SKU' => 'Sku', 'EAN' => 'Ean']);

        (new ReflectionMethod(CreateProductImportBatch::class, 'validateExcelStructure'))->invoke(new CreateProductImportBatch(), $path);

        Notification::assertNotNotified();
    }

    public function test_the_message_names_the_missing_column_of_an_excel_file(): void
    {
        Storage::fake();
        $path = $this->makeExcel('no-ean.xlsx', without_column: 'EAN');

        try {
            (new ReflectionMethod(CreateProductImportBatch::class, 'validateExcelStructure'))->invoke(new CreateProductImportBatch(), $path);
            self::fail('A file without EAN was accepted');
        } catch (Halt) {
            Notification::assertNotified(
                Notification::make()
                    ->title(__('admin/default.errors.title'))
                    ->body(__('admin/product_imports/batches.errors.sheet_missing_columns', ['sheet' => 'Product', 'columns' => 'EAN']))
                    ->danger(),
            );
        }
    }

    /**
     * @param  list<list<string>>  $product_rows
     */
    #[TestWith([[]], 'only the header')]
    #[TestWith([[['', ''], [' ', "\u{00a0}"]]], 'blank rows')]
    public function test_an_excel_file_without_product_data_is_rejected(array $product_rows): void
    {
        Storage::fake();
        $path = $this->makeExcel('no-data.xlsx', product_rows: $product_rows);

        try {
            (new ReflectionMethod(CreateProductImportBatch::class, 'validateExcelStructure'))->invoke(new CreateProductImportBatch(), $path);
            self::fail('A file without product data was accepted');
        } catch (Halt) {
            Notification::assertNotified(
                Notification::make()
                    ->title(__('admin/default.errors.title'))
                    ->body(__('admin/product_imports/batches.errors.product_sheet_has_no_data'))
                    ->danger(),
            );
        }
    }

    /**
     * @param  array<string, string>  $renamed_columns
     * @param  list<list<string>>|null  $product_rows  The rows below the header of the Product sheet; null for one filled row
     */
    private function makeExcel(string $name, string $without_column = '', string $without_sheet = '', array $renamed_columns = [], ?array $product_rows = null): string
    {
        $spreadsheet = new Spreadsheet();
        $spreadsheet->removeSheetByIndex(0);

        foreach (array_diff(ProductImportSheet::sheetNames(), [$without_sheet]) as $sheet) {
            $columns = array_values(array_diff(ProductImportSheet::REQUIRED_HEADERS[$sheet], [$without_column]));
            $columns = array_map(static fn (string $column): string => $renamed_columns[$column] ?? $column, $columns);
            $rows    = $sheet === 'Product' && $product_rows !== null ? $product_rows : [array_fill(0, count($columns), 'value')];
            $spreadsheet->createSheet()->setTitle($sheet)->fromArray([$columns, ...$rows]);
        }

        Storage::put($name, '');
        (new Xlsx($spreadsheet))->save(Storage::path($name));

        return $name;
    }

    private function items(ProductImportBatch $batch): mixed
    {
        return Livewire::test(ProductImportItemsRelationManager::class, ['ownerRecord' => $batch, 'pageClass' => ViewProductImportBatch::class]);
    }

    /**
     * @return array{shop_ids: list<string>}
     */
    private function bothShops(): array
    {
        return ['shop_ids' => [(string) $this->first_shop->id, (string) $this->second_shop->id]];
    }

    /**
     * @param  class-string  $service
     * @param  list<ProductImportItem>  $items
     * @param  list<ProductImportBatch>  $batches
     */
    private function expectQueued(string $service, array $items, array $batches): void
    {
        $mock = $this->mock($service);

        foreach (['queueForImportItems' => $items, 'queueForImportBatches' => $batches] as $method => $expected) {
            $mock->shouldReceive($method)
                ->once()
                ->withArgs(function (Collection $records, array $shop_ids, ?int $user_id) use ($expected): bool {
                    self::assertEqualsCanonicalizing(collect($expected)->pluck('id')->all(), $records->pluck('id')->all());

                    return $shop_ids === [$this->first_shop->id, $this->second_shop->id] && $user_id === auth()->id();
                })
                ->andReturn(['products_total' => 2]);
        }
    }

    /**
     * The delete service uses PostgreSQL-only SQL, so the test checks what the table passes to it.
     *
     * @param  list<int>  $product_ids
     * @param  list<int>  $shop_ids
     */
    private function expectDelete(array $product_ids, array $shop_ids): void
    {
        $this->mock(ProductDeleteQueueService::class)
            ->shouldReceive('queueForProductIdsAndShopIds')
            ->once()
            ->withArgs(static function (array $ids, array $shops, string $source, ?int $user_id) use ($product_ids, $shop_ids): bool {
                self::assertEqualsCanonicalizing($product_ids, $ids);

                return array_is_list($ids) && $shops === $shop_ids && $source === 'product_import_items' && $user_id === auth()->id();
            })
            ->andReturn(['products_total' => count($product_ids), 'deletes_queued' => count($product_ids)]);
    }

    private function makeShop(string $name): Shop
    {
        return Shop::query()->create([
            'name'      => $name,
            'type'      => 'opencart 4',
            'base_url'  => 'https://' . Str::lower($name) . '.example.test',
            'is_active' => true,
        ]);
    }

    private function makeLanguage(string $name, string $code, bool $is_default = false): ShopLanguage
    {
        return ShopLanguage::query()->create([
            'shop_id'    => $this->first_shop->id,
            'name'       => $name,
            'code'       => $code,
            'is_active'  => true,
            'is_default' => $is_default,
        ]);
    }

    private function makeBatch(ProductImportBatchesStatusEnum $status = ProductImportBatchesStatusEnum::COMPLETED): ProductImportBatch
    {
        return ProductImportBatch::query()->create([
            'user_id'     => auth()->id(),
            'source_type' => ProductImportBatchesSourceTypeEnum::ADMIN_PANEL->value,
            'source_name' => 'import-actions-test',
            'status'      => $status->value,
        ]);
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function makeItem(ProductImportBatch $batch, ?string $model, array $payload = []): ProductImportItem
    {
        $item = ProductImportItem::query()->create([
            'product_import_batch_id' => $batch->id,
            'payload'                 => $payload,
            'status'                  => ProductImportItemsStatusEnum::SUCCESSED->value,
        ]);

        if ($model !== null) {
            $product = Product::query()->create([
                'product_import_item_id' => $item->id,
                'family_ulid'            => (string) Str::ulid(),
                'model'                  => $model,
                'sku'                    => $model,
                'ean'                    => $model,
                'quantity'               => 1,
                'minimum'                => 1,
                'price'                  => 10,
                'is_active'              => true,
            ]);
            $item->update(['product_id' => $product->id]);
        }

        return $item;
    }
}
