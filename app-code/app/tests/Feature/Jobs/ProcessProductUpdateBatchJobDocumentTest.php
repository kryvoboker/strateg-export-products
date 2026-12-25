<?php

declare(strict_types=1);

namespace Tests\Feature\Jobs;

use App\Enums\Product\Update\ProductUpdateBatchesSourceTypeEnum;
use App\Jobs\ProcessProductUpdateBatchJob;
use App\Models\Categories\Category;
use App\Models\Products\Imports\ProductImportBatch;
use App\Models\Products\Imports\ProductImportItem;
use App\Models\Products\Product;
use App\Models\Products\ProductBackups;
use App\Models\Products\ProductShop;
use App\Models\Products\Updates\ProductUpdateBatch;
use App\Models\Products\Updates\ProductUpdateItem;
use App\Models\Shops\Shop;
use App\Models\Users\User;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\RichText\RichText;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PHPUnit\Framework\Attributes\DataProvider;
use Revolution\Google\Sheets\Facades\Sheets;
use Tests\Concerns\RunsApplicationMigrations;
use Tests\TestCase;

/**
 * Runs the whole job on a document, from reading the source to the prepared items.
 */
class ProcessProductUpdateBatchJobDocumentTest extends TestCase
{
    use RunsApplicationMigrations;

    private const string SOURCE_PATH = 'upload/excel/update.xlsx';

    private int $user_id;

    private int $shop_id;

    private int $import_batch_id;

    private Product $product;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
        $this->runApplicationMigrations();

        $this->user_id = User::query()->create([
            'name'      => 'Batch Owner',
            'email'     => 'batch-owner@example.test',
            'password'  => 'password',
            'is_active' => true,
        ])->id;
        $this->shop_id = Shop::query()->create([
            'name'      => 'Shop',
            'type'      => 'opencart 4',
            'base_url'  => 'https://shop.example.test',
            'is_active' => true,
        ])->id;
        Schema::getConnection()->table('shop_languages')->insert([
            'shop_id'    => $this->shop_id,
            'code'       => 'uk',
            'name'       => 'uk',
            'is_default' => true,
            'is_active'  => true,
        ]);
        $this->import_batch_id = ProductImportBatch::query()->create(['user_id' => $this->user_id, 'status' => 'completed'])->id;
        $this->product         = $this->createBoundProduct('MODEL', 'EAN', 333);
    }

    #[DataProvider('documentSourceProvider')]
    public function test_a_document_row_updates_the_product_and_its_related_rows(string $source_type): void
    {
        $category = Category::query()->create(['shop_id' => $this->shop_id, 'sort_order' => 4, 'is_active' => true]);
        $this->product->categories()->attach($category->id);

        $batch = $this->runDocument($source_type, [
            'Product' => [
                ['Shop Id', 'External Product Id', 'Model', 'EAN', 'SKU', 'Quantity', 'Price', 'Manufacturer', 'Brand', 'Is Active', 'Date Available'],
                [$this->shop_id, 333, 'MODEL', 'EAN', ' NEW-SKU ', 7, 12.5, 'Maker', 'Label', true, 46023],
            ],
            'Description'       => [['Name', 'Meta Title'], ['New name', 'x']],
            'Image'             => [['Image', 'Sort Order'], ['new.jpg', 5]],
            'Product Attribute' => [['Attribute Name', 'Attribute Text'], ['Color | Size', 'Red | XL']],
            'Seo Url'           => [['Query Value', 'Keyword', 'Sort Order'], ['77', 'new-url', 3]],
            'Special'           => [['User Group Id', 'Price', 'Date Start', 'Date End'], [3, 5.5, '2026-01-01', '2026-12-31']],
            'Discount'          => [['User Group Id', 'Quantity', 'Price', 'Date Start', 'Date End'], [2, 10, 4, '2026-01-01', '2026-12-31']],
        ]);

        self::assertSame('completed', $batch->status);

        $product_id = $this->product->id;
        self::assertDatabaseHas('products', [
            'id'             => $product_id,
            'sku'            => 'NEW-SKU',
            'quantity'       => 7,
            'price'          => 12.5,
            'is_active'      => true,
            'date_available' => '2026-01-01 00:00:00',
        ]);
        self::assertDatabaseHas('product_descriptions', ['product_id' => $product_id, 'name' => 'New name', 'meta_title' => null]);
        self::assertDatabaseHas('product_images', ['product_id' => $product_id, 'image' => 'new.jpg', 'sort_order' => 5]);
        self::assertDatabaseHas('product_to_attributes', ['product_id' => $product_id, 'text' => 'Red']);
        self::assertDatabaseHas('product_to_attributes', ['product_id' => $product_id, 'text' => 'XL']);
        self::assertDatabaseHas('seo_urls', ['seoable_id' => $product_id, 'query_value' => '77', 'keyword' => 'new-url', 'sort_order' => 3]);
        self::assertDatabaseHas('product_specials', ['product_id' => $product_id, 'user_group_id' => 3, 'price' => 5.5]);
        self::assertDatabaseHas('product_discounts', ['product_id' => $product_id, 'user_group_id' => 2, 'quantity' => 10, 'price' => 4]);

        $binding = Schema::getConnection()->table('product_to_manufacturer_brand')->where('product_id', $product_id)->sole();
        self::assertDatabaseHas('manufacturer_descriptions', ['manufacturer_id' => $binding->manufacturer_id, 'name' => 'Maker']);
        self::assertDatabaseHas('brand_descriptions', ['brand_id' => $binding->brand_id, 'name' => 'Label']);

        // The backup holds the values from before the update.
        $snapshot = normalize_array_payload(ProductBackups::query()->where('backupable_id', $product_id)->sole()->payload);
        self::assertSame('OLD-SKU', data_get($snapshot, 'product.sku'));
        self::assertSame($category->id, data_get($snapshot, 'categories.0.id'));
        self::assertSame(4, data_get($snapshot, 'categories.0.sort_order'));
        self::assertSame($this->shop_id, data_get($snapshot, 'product_shops'));
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function documentSourceProvider(): iterable
    {
        yield 'excel' => [ProductUpdateBatchesSourceTypeEnum::EXCEL_FILE->value];
        yield 'google' => [ProductUpdateBatchesSourceTypeEnum::GOOGLE_SHEET->value];
    }

    public function test_a_later_row_removes_the_manufacturer_and_keeps_the_brand(): void
    {
        $headers = ['Product Id', 'Manufacturer', 'Brand'];
        $this->runDocument(ProductUpdateBatchesSourceTypeEnum::EXCEL_FILE->value, [
            'Product' => [$headers, [$this->product->id, 'Maker', 'Label'], [$this->product->id, 'x', '']],
        ]);

        $binding = Schema::getConnection()->table('product_to_manufacturer_brand')->where('product_id', $this->product->id)->sole();
        self::assertNull($binding->manufacturer_id);
        self::assertNotNull($binding->brand_id);
    }

    public function test_excel_cells_with_formatted_text_and_formulas_are_read_as_their_text(): void
    {
        $header = new RichText();
        $header->createTextRun('SK');
        $header->createTextRun('U')->getFont()?->setBold(true);
        $value = new RichText();
        $value->createText('RICH-');
        $value->createTextRun('SKU')->getFont()?->setBold(true);

        $this->runDocument(ProductUpdateBatchesSourceTypeEnum::EXCEL_FILE->value, [
            'Product' => [['Product Id', $header, 'Quantity'], [$this->product->id, $value, '=2+3']],
        ]);

        $this->product->refresh();
        self::assertSame('RICH-SKU', $this->product->sku);
        self::assertSame(5, (int) $this->product->quantity);
    }

    #[DataProvider('isActiveCellProvider')]
    public function test_a_false_cell_deactivates_the_product_and_an_empty_one_keeps_it(bool|string|null $cell, bool $is_active): void
    {
        $this->product->update(['is_active' => true]);

        $this->runDocument(ProductUpdateBatchesSourceTypeEnum::EXCEL_FILE->value, [
            'Product' => [['Product Id', 'SKU', 'Is Active'], [$this->product->id, 'NEW-SKU', $cell]],
        ]);

        self::assertDatabaseHas('products', ['id' => $this->product->id, 'sku' => 'NEW-SKU', 'is_active' => $is_active]);
    }

    /**
     * @return iterable<string, array{bool|string|null, bool}>
     */
    public static function isActiveCellProvider(): iterable
    {
        yield 'boolean FALSE' => [false, false];
        yield 'formula with the result FALSE' => ['=1>2', false];
        yield 'text FALSE' => ['FALSE', false];
        yield 'boolean TRUE' => [true, true];
        yield 'empty' => [null, true];
    }

    public function test_a_false_cell_in_another_column_changes_nothing(): void
    {
        $this->runDocument(ProductUpdateBatchesSourceTypeEnum::EXCEL_FILE->value, [
            'Product' => [['Product Id', 'SKU', 'Quantity', 'Price'], [$this->product->id, false, false, '=IF(1>2,5)']],
        ]);

        self::assertDatabaseHas('products', ['id' => $this->product->id, 'sku' => 'OLD-SKU', 'quantity' => 1, 'price' => 10]);
    }

    public function test_a_row_with_only_a_false_cell_is_skipped(): void
    {
        $batch = $this->runDocument(ProductUpdateBatchesSourceTypeEnum::EXCEL_FILE->value, [
            'Product' => [['Product Id', 'SKU', 'Is Active'], [$this->product->id, 'NEW-SKU', true], [null, null, false]],
        ]);

        self::assertSame('completed', $batch->status);
        self::assertSame($this->product->id, ProductUpdateItem::query()->sole()->product_id);
    }

    /**
     * @param array<string, string> $unique_values header => value; the shop is added to every row
     */
    #[DataProvider('unresolvedProductProvider')]
    public function test_a_row_without_exactly_one_product_fails(array $unique_values, string $message): void
    {
        $this->createBoundProduct('MODEL-2', 'EAN-2', 444);
        $this->createBoundProduct('MODEL-2', 'EAN-3', 555);

        $batch = $this->runDocument(ProductUpdateBatchesSourceTypeEnum::EXCEL_FILE->value, [
            'Product' => [['Shop Id', ...array_keys($unique_values)], [$this->shop_id, ...array_values($unique_values)]],
        ]);

        self::assertSame('failed', $batch->status);
        $item = ProductUpdateItem::query()->sole();
        self::assertNull($item->product_id);
        self::assertSame($message, $item->error_message);
        self::assertSame((string) $this->shop_id, $item->getPayloadValue('source_row.shop_id'));
    }

    /**
     * @return iterable<string, array{array<string, string>, string}>
     */
    public static function unresolvedProductProvider(): iterable
    {
        yield 'no keys' => [['SKU' => 'S'], 'Missing unique values in Product row. Required at least one: product_id, external_product_id, model, ean.'];
        yield 'unknown external id' => [['External Product Id' => '999'], 'Product not found by external_product_id'];
        yield 'unknown ean' => [['Model' => 'MODEL', 'EAN' => 'NONE'], 'Product not found by ean'];
        yield 'keys of different products' => [['Model' => 'MODEL', 'EAN' => 'EAN-2'], 'Product not found by combined unique values'];
        yield 'two products' => [['Model' => 'MODEL-2'], 'Multiple products found by: model'];
    }

    /**
     * @param array<string, list<list<bool|float|int|RichText|string|null>>> $sheets sheet => rows, the first one with the headers
     */
    private function runDocument(string $source_type, array $sheets): ProductUpdateBatch
    {
        if ($source_type === ProductUpdateBatchesSourceTypeEnum::GOOGLE_SHEET->value) {
            Sheets::shouldReceive('spreadsheet')->with('sheet-123')->andReturnSelf();
            Sheets::shouldReceive('sheetList')->once()->andReturn(array_keys($sheets));
            foreach (array_keys($sheets) as $title) {
                Sheets::shouldReceive('sheet')->once()->with($title)->andReturnSelf();
            }
            Sheets::shouldReceive('all')->times(count($sheets))->andReturn(...array_values($sheets));
        } else {
            $this->saveSourceFile($sheets);
        }

        $batch = ProductUpdateBatch::query()->create([
            'user_id'     => $this->user_id,
            'source_type' => $source_type,
            'source_name' => 'Document batch',
            'source_path' => self::SOURCE_PATH,
            'status'      => 'new',
            'options'     => ['google_sheet_url' => 'https://docs.google.com/spreadsheets/d/sheet-123/edit#gid=0'],
        ]);

        (new ProcessProductUpdateBatchJob($batch->id))->handle();

        return $batch->refresh();
    }

    /**
     * @param array<string, list<list<bool|float|int|RichText|string|null>>> $sheets
     */
    private function saveSourceFile(array $sheets): void
    {
        $spreadsheet = new Spreadsheet();
        $spreadsheet->removeSheetByIndex(0);

        foreach ($sheets as $title => $rows) {
            $spreadsheet->createSheet()->setTitle($title)->fromArray($rows, null, 'A1', true);
        }

        $full_path = Storage::disk('local')->path(self::SOURCE_PATH);
        File::ensureDirectoryExists(dirname($full_path));
        (new Xlsx($spreadsheet))->save($full_path);
        $spreadsheet->disconnectWorksheets();
    }

    private function createBoundProduct(string $model, string $ean, int $external_product_id): Product
    {
        $import_item = ProductImportItem::query()->create([
            'product_import_batch_id' => $this->import_batch_id,
            'payload'                 => [],
            'status'                  => 'successed',
        ]);
        $product = Product::query()->create([
            'product_import_item_id' => $import_item->id,
            'family_ulid'            => (string) Str::ulid(),
            'model'                  => $model,
            'sku'                    => 'OLD-SKU',
            'ean'                    => $ean,
            'quantity'               => 1,
            'minimum'                => 1,
            'price'                  => 10,
            'is_active'              => false,
        ]);
        ProductShop::query()->create([
            'product_import_batch_id' => $this->import_batch_id,
            'product_id'              => $product->id,
            'shop_id'                 => $this->shop_id,
            'external_product_id'     => $external_product_id,
        ]);

        return $product;
    }
}
