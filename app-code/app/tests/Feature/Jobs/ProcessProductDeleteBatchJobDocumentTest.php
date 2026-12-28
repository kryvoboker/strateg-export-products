<?php

declare(strict_types=1);

namespace Tests\Feature\Jobs;

use App\Enums\Product\Delete\ProductDeleteBatchesSourceTypeEnum;
use App\Jobs\ProcessProductDeleteBatchJob;
use App\Models\Products\Deletes\ProductDeleteBatch;
use App\Models\Products\Deletes\ProductDeleteItem;
use App\Models\Products\Imports\ProductImportBatch;
use App\Models\Products\Imports\ProductImportItem;
use App\Models\Products\Product;
use App\Models\Products\ProductShop;
use App\Models\Shops\Shop;
use App\Models\Users\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PHPUnit\Framework\Attributes\DataProvider;
use Revolution\Google\Sheets\Facades\Sheets;
use RuntimeException;
use Tests\Concerns\RunsApplicationMigrations;
use Tests\TestCase;

/**
 * Runs the whole job on a document, from reading the source to the prepared items.
 */
class ProcessProductDeleteBatchJobDocumentTest extends TestCase
{
    use RunsApplicationMigrations;

    private const string SOURCE_PATH = 'upload/excel/delete.xlsx';

    private int $user_id;

    private int $shop_id;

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
        $this->shop_id = $this->createShop('Shop');
        $this->product = $this->createProduct('MODEL', 'EAN');
        $this->bindProduct($this->product, $this->shop_id, 333);
    }

    /**
     * @param array<string, string> $unique_values header => value; the shop is added to the row
     */
    #[DataProvider('resolvedProductProvider')]
    public function test_a_row_with_a_shop_finds_the_product_of_that_shop(array $unique_values, string $shop_header = 'Shop Id'): void
    {
        $other_shop_id = $this->createShop('Other shop');
        $this->bindProduct($this->createProduct('MODEL', 'EAN'), $other_shop_id, 333);

        $batch = $this->runDocument([[$shop_header, ...array_keys($unique_values)], [$this->shop_id, ...array_values($unique_values)]]);

        self::assertSame('completed', $batch->status);
        $this->assertPreparedItem(ProductDeleteItem::query()->sole(), $this->shop_id, 333);
    }

    /**
     * @return iterable<string, array{0: array<string, string>, 1?: string}>
     */
    public static function resolvedProductProvider(): iterable
    {
        yield 'external id' => [['External Product Id' => '333']];
        yield 'model' => [['Model' => 'MODEL']];
        yield 'ean' => [['EAN' => 'EAN']];
        yield 'all keys' => [['External Product Id' => '333', 'Model' => 'MODEL', 'EAN' => 'EAN']];
        yield 'capitalized ean header' => [['Ean' => 'EAN']];
        yield 'small ean header' => [['ean' => 'EAN']];
        yield 'headers in capitals' => [['MODEL' => 'MODEL'], 'SHOP ID'];
        yield 'headers without separators' => [['ExternalProductId' => '333'], 'ShopID'];
    }

    /**
     * @param array<string, string> $unique_values header => value; the shop is added to the row
     */
    #[DataProvider('unresolvedProductProvider')]
    public function test_a_row_without_exactly_one_product_fails(array $unique_values, string $message): void
    {
        $this->bindProduct($this->createProduct('MODEL-2', 'EAN-2'), $this->shop_id, 444);
        $this->bindProduct($this->createProduct('MODEL-2', 'EAN-3'), $this->shop_id, 555);

        $batch = $this->runDocument([['Shop Id', ...array_keys($unique_values)], [$this->shop_id, ...array_values($unique_values)]]);

        self::assertSame('failed', $batch->status);
        $item = ProductDeleteItem::query()->sole();
        self::assertNull($item->product_id);
        self::assertSame($message, $item->error_message);
        self::assertSame((string) $this->shop_id, $item->getPayloadValue('row_data.shop_id'));
    }

    /**
     * @return iterable<string, array{array<string, string>, string}>
     */
    public static function unresolvedProductProvider(): iterable
    {
        yield 'no keys' => [['SKU' => 'S'], 'Missing unique values in Product row. Required at least one: product_id, external_product_id, model, ean.'];
        yield 'unknown product id' => [['Product Id' => '999'], 'Product not found by product_id'];
        yield 'unknown external id' => [['External Product Id' => '999'], 'Product not found by external_product_id'];
        yield 'text in the external id' => [['External Product Id' => 'abc'], 'external_product_id must be a positive whole number'];
        yield 'zero external id' => [['External Product Id' => '0'], 'external_product_id must be a positive whole number'];
        yield 'unknown model' => [['Model' => 'NONE'], 'Product not found by model'];
        yield 'unknown ean' => [['Model' => 'MODEL', 'EAN' => 'NONE'], 'Product not found by ean'];
        yield 'keys of different products' => [['Model' => 'MODEL', 'EAN' => 'EAN-2'], 'Product not found by combined unique values'];
        yield 'capitalized ean header of a different product' => [['Model' => 'MODEL', 'Ean' => 'EAN-2'], 'Product not found by combined unique values'];
        yield 'two products' => [['Model' => 'MODEL-2'], 'Multiple products found by: model'];
    }

    public function test_a_failed_row_keeps_its_ean_under_the_common_key(): void
    {
        $this->runDocument([['Shop Id', 'EAN'], [$this->shop_id, 'NONE']]);

        $item = ProductDeleteItem::query()->sole();
        self::assertSame('Product not found by ean', $item->error_message);
        self::assertSame(['shop_id' => (string) $this->shop_id, 'ean' => 'NONE'], $item->getPayloadValue('row_data'));
    }

    public function test_a_row_without_a_product_id_and_a_shop_fails(): void
    {
        $this->runDocument([['Shop Id', 'Model'], ['x', 'MODEL']]);

        self::assertSame(
            'shop_id is required when resolving by external_product_id, model or ean',
            ProductDeleteItem::query()->sole()->error_message,
        );
    }

    #[DataProvider('emptyShopProvider')]
    public function test_a_product_id_without_a_shop_takes_the_latest_binding(?string $shop_id): void
    {
        $latest_shop_id = $this->createShop('Latest shop');
        $this->bindProduct($this->product, $latest_shop_id, 777);

        $batch = $this->runDocument([['Product Id', 'Shop Id'], [$this->product->id, $shop_id]]);

        self::assertSame('completed', $batch->status);
        $this->assertPreparedItem(ProductDeleteItem::query()->sole(), $latest_shop_id, 777);
    }

    /**
     * @return iterable<string, array{string|null}>
     */
    public static function emptyShopProvider(): iterable
    {
        yield 'empty' => [null];
        yield 'latin x' => ['x'];
        yield 'cyrillic x' => ['Х'];
    }

    #[DataProvider('namedBindingHeaderProvider')]
    public function test_a_product_id_with_a_shop_takes_the_named_binding(string $product_header, string $shop_header): void
    {
        $this->bindProduct($this->product, $this->createShop('Latest shop'), 777);

        $batch = $this->runDocument([[$product_header, $shop_header], [$this->product->id, $this->shop_id]]);

        self::assertSame('completed', $batch->status);
        $this->assertPreparedItem(ProductDeleteItem::query()->sole(), $this->shop_id, 333);
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function namedBindingHeaderProvider(): iterable
    {
        yield 'usual headers' => ['Product Id', 'Shop Id'];
        yield 'shop id in capitals' => ['Product Id', 'Shop ID'];
        yield 'both ids in capitals' => ['Product ID', 'Shop ID'];
    }

    public function test_a_google_sheet_row_with_an_id_header_in_capitals_takes_the_named_binding(): void
    {
        $this->bindProduct($this->product, $this->createShop('Latest shop'), 777);
        Sheets::shouldReceive('spreadsheet')->with('sheet-123')->andReturnSelf();
        Sheets::shouldReceive('sheetList')->once()->andReturn(['Product']);
        Sheets::shouldReceive('sheet')->once()->with('Product')->andReturnSelf();
        Sheets::shouldReceive('all')->once()->andReturn([['Product Id', 'Shop ID'], [(string) $this->product->id, (string) $this->shop_id]]);

        $batch = ProductDeleteBatch::query()->create([
            'user_id'     => $this->user_id,
            'source_type' => ProductDeleteBatchesSourceTypeEnum::GOOGLE_SHEET->value,
            'source_name' => 'Document batch',
            'status'      => 'new',
            'options'     => ['spreadsheet_id' => 'sheet-123'],
        ]);
        (new ProcessProductDeleteBatchJob($batch->id))->handle();

        self::assertSame('completed', $batch->refresh()->status);
        $this->assertPreparedItem(ProductDeleteItem::query()->sole(), $this->shop_id, 333);
    }

    public function test_a_row_with_a_shop_the_product_is_not_bound_to_fails_and_the_next_row_is_processed(): void
    {
        $other_shop_id   = $this->createShop('Other shop');
        $unbound_product = $this->createProduct('MODEL-2', 'EAN-2');

        $batch = $this->runDocument([
            ['Product Id', 'Shop Id'],
            [$this->product->id, $other_shop_id],
            [$unbound_product->id, $this->shop_id],
            [$this->product->id, $this->shop_id],
        ]);

        self::assertSame('partial_failed', $batch->status);
        self::assertSame(2, (int) $batch->failed_items);
        $items = ProductDeleteItem::query()->orderBy('id')->get();
        self::assertCount(3, $items);
        self::assertNull($items[0]->product_id);
        self::assertSame('Product is not bound to shop_id ' . $other_shop_id, $items[0]->error_message);
        self::assertNull($items[1]->product_id);
        self::assertSame('Product is not bound to shop_id ' . $this->shop_id, $items[1]->error_message);
        $this->assertPreparedItem($items[2], $this->shop_id, 333);
    }

    public function test_an_external_id_next_to_a_product_id_is_not_checked(): void
    {
        $batch = $this->runDocument([['Product Id', 'External Product Id'], [$this->product->id, 'abc']]);

        self::assertSame('completed', $batch->status);
        $this->assertPreparedItem(ProductDeleteItem::query()->sole(), $this->shop_id, 333);
    }

    public function test_a_row_with_an_exception_fails_with_its_own_error_and_the_other_rows_are_prepared(): void
    {
        $broken_product = $this->createProduct('MODEL-2', 'EAN-2');
        // After the insert, so the item of the failed row must be undone.
        ProductDeleteItem::created(static function (ProductDeleteItem $item) use ($broken_product): void {
            if ($item->product_id === $broken_product->id) {
                throw new RuntimeException('Item is broken');
            }
        });

        $batch = $this->runDocument([['Product Id'], [$this->product->id], [$broken_product->id], [$this->product->id]]);

        self::assertSame('partial_failed', $batch->status);
        self::assertSame(0, DB::transactionLevel());
        $items = ProductDeleteItem::query()->orderBy('id')->get();
        self::assertCount(3, $items);
        $this->assertPreparedItem($items[0], $this->shop_id, 333);
        self::assertNull($items[1]->product_id);
        self::assertSame('Item is broken', $items[1]->error_message);
        $this->assertPreparedItem($items[2], $this->shop_id, 333);
    }

    #[DataProvider('invalidShopProvider')]
    public function test_a_product_id_with_an_invalid_shop_fails(int|string $shop_id): void
    {
        $batch = $this->runDocument([['Product Id', 'Shop Id'], [$this->product->id, $shop_id]]);

        self::assertSame('failed', $batch->status);
        $item = ProductDeleteItem::query()->sole();
        self::assertNull($item->product_id);
        self::assertSame('shop_id must be a positive whole number', $item->error_message);
    }

    /**
     * @return iterable<string, array{int|string}>
     */
    public static function invalidShopProvider(): iterable
    {
        yield 'text' => ['abc'];
        yield 'zero' => [0];
        yield 'negative' => [-1];
        yield 'fraction' => ['1.5'];
    }

    private function assertPreparedItem(ProductDeleteItem $item, int $shop_id, int $external_product_id): void
    {
        self::assertSame('new', $item->status);
        self::assertSame($this->product->id, $item->product_id);
        self::assertSame($shop_id, $item->getPayloadValue('resolved_shop_id'));
        self::assertSame($external_product_id, $item->getPayloadValue('resolved_external_product_id'));
    }

    /**
     * @param list<list<int|string|null>> $rows rows of the sheet "Product", the first one with the headers
     */
    private function runDocument(array $rows): ProductDeleteBatch
    {
        $spreadsheet = new Spreadsheet();
        $spreadsheet->getActiveSheet()->setTitle('Product')->fromArray($rows, null, 'A1', true);

        $full_path = Storage::disk('local')->path(self::SOURCE_PATH);
        File::ensureDirectoryExists(dirname($full_path));
        (new Xlsx($spreadsheet))->save($full_path);
        $spreadsheet->disconnectWorksheets();

        $batch = ProductDeleteBatch::query()->create([
            'user_id'     => $this->user_id,
            'source_type' => ProductDeleteBatchesSourceTypeEnum::EXCEL_FILE->value,
            'source_name' => 'Document batch',
            'source_path' => self::SOURCE_PATH,
            'status'      => 'new',
        ]);

        (new ProcessProductDeleteBatchJob($batch->id))->handle();

        return $batch->refresh();
    }

    private function createShop(string $name): int
    {
        return Shop::query()->create([
            'name'      => $name,
            'type'      => 'opencart 4',
            'base_url'  => 'https://shop.example.test',
            'is_active' => true,
        ])->id;
    }

    private function createProduct(string $model, string $ean): Product
    {
        $import_item = ProductImportItem::query()->create([
            'product_import_batch_id' => ProductImportBatch::query()->create(['user_id' => $this->user_id, 'status' => 'completed'])->id,
            'payload'                 => [],
            'status'                  => 'successed',
        ]);

        return Product::query()->create([
            'product_import_item_id' => $import_item->id,
            'family_ulid'            => (string) Str::ulid(),
            'model'                  => $model,
            'sku'                    => 'SKU',
            'ean'                    => $ean,
            'quantity'               => 1,
            'minimum'                => 1,
            'price'                  => 10,
            'is_active'              => true,
        ]);
    }

    private function bindProduct(Product $product, int $shop_id, int $external_product_id): void
    {
        ProductShop::query()->create([
            'product_import_batch_id' => ProductImportBatch::query()->create(['user_id' => $this->user_id, 'status' => 'completed'])->id,
            'product_id'              => $product->id,
            'shop_id'                 => $shop_id,
            'external_product_id'     => $external_product_id,
        ]);
    }
}
