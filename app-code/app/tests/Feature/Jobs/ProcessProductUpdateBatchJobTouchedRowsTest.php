<?php

declare(strict_types=1);

namespace Tests\Feature\Jobs;

use App\Enums\Product\Import\ProductImportBatchesSourceTypeEnum;
use App\Enums\Product\Import\ProductImportBatchesStatusEnum;
use App\Enums\Product\Import\ProductImportItemsStatusEnum;
use App\Enums\Product\Update\ProductUpdateBatchesStatusEnum;
use App\Jobs\ProcessProductUpdateBatchJob;
use App\Models\Products\Imports\ProductImportBatch;
use App\Models\Products\Imports\ProductImportItem;
use App\Models\Products\Product;
use App\Models\Products\ProductShop;
use App\Models\Products\Updates\ProductUpdateBatch;
use App\Models\Products\Updates\ProductUpdateItem;
use App\Models\Shops\Shop;
use App\Models\Users\User;
use App\Services\Products\ProductUpdateQueueService;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use ReflectionMethod;
use Tests\Concerns\RunsApplicationMigrations;
use Tests\TestCase;

class ProcessProductUpdateBatchJobTouchedRowsTest extends TestCase
{
    use RunsApplicationMigrations;

    private Product $product;

    private int $shop_id;

    private int $batch_id;

    /** @var list<int> */
    private array $language_ids = [];

    protected function setUp(): void
    {
        parent::setUp();

        $this->runApplicationMigrations();
        Queue::fake();

        $user = User::query()->create([
            'name'      => 'Tester',
            'email'     => 'tester@example.test',
            'password'  => 'password',
            'is_active' => true,
        ]);
        $this->shop_id = Shop::query()->create([
            'name'      => 'Shop',
            'type'      => 'opencart 4',
            'base_url'  => 'https://shop.example.test',
            'is_active' => true,
        ])->id;

        foreach (['uk' => true, 'en' => false] as $code => $is_default) {
            $this->language_ids[] = Schema::getConnection()->table('shop_languages')->insertGetId([
                'shop_id'    => $this->shop_id,
                'code'       => $code,
                'name'       => $code,
                'is_default' => $is_default,
                'is_active'  => true,
            ]);
        }

        $import_batch = ProductImportBatch::query()->create([
            'user_id'     => $user->id,
            'source_type' => ProductImportBatchesSourceTypeEnum::ADMIN_PANEL->value,
            'source_name' => 'touched-rows-test',
            'status'      => ProductImportBatchesStatusEnum::NEW->value,
        ]);
        $import_item = ProductImportItem::query()->create([
            'product_import_batch_id' => $import_batch->id,
            'payload'                 => [],
            'status'                  => ProductImportItemsStatusEnum::SUCCESSED->value,
        ]);
        $this->product = Product::query()->create([
            'product_import_item_id' => $import_item->id,
            'family_ulid'            => (string) Str::ulid(),
            'model'                  => 'MODEL',
            'sku'                    => 'OLD-SKU',
            'ean'                    => 'EAN',
            'quantity'               => 1,
            'minimum'                => 1,
            'price'                  => 10,
            'is_active'              => true,
        ]);
        ProductShop::query()->create([
            'product_import_batch_id' => $import_batch->id,
            'product_id'              => $this->product->id,
            'shop_id'                 => $this->shop_id,
            'external_product_id'     => 333,
        ]);
        $this->batch_id = ProductUpdateBatch::query()->create([
            'user_id'     => $user->id,
            'source_type' => 'excel_file',
            'source_name' => 'update.xlsx',
            'status'      => ProductUpdateBatchesStatusEnum::NEW->value,
        ])->id;
    }

    public function test_a_file_records_only_the_rows_it_changed(): void
    {
        Schema::getConnection()->table('product_images')->insert([
            ['product_id' => $this->product->id, 'image' => 'old.jpg', 'sort_order' => 0],
            ['product_id' => $this->product->id, 'image' => 'kept.jpg', 'sort_order' => 1],
        ]);

        $payload = $this->prepare([
            'Product'          => ['Model' => 'MODEL', 'Shop Id' => (string) $this->shop_id, 'SKU' => 'NEW-SKU'],
            'Image'            => ['Image' => 'new.jpg'],
            'Product Category' => ['Category Name' => 'Toys'],
            'Special'          => ['User Group Id' => '3', 'Price' => '5', 'Date Start' => '2026-01-01', 'Date End' => '2026-12-31'],
        ]);

        self::assertSame('NEW-SKU', $this->product->refresh()->sku);

        $category_id = Schema::getConnection()->table('category_product')->where('product_id', $this->product->id)->value('category_id');
        self::assertSame([
            'Image'            => ['old.jpg', 'new.jpg'],
            'Product Category' => [$category_id],
            'Special'          => [3],
        ], $payload['touched_rows']);
    }

    public function test_the_touched_rows_reach_the_update_item_without_identifiers_of_the_row(): void
    {
        $this->prepare([
            'Product'          => ['Model' => 'MODEL', 'Shop Id' => (string) $this->shop_id, 'SKU' => 'NEW-SKU'],
            'Product Category' => ['Category Name' => 'Toys'],
        ]);

        app(ProductUpdateQueueService::class)->queueForSingleUpdateItem(ProductUpdateItem::query()->sole(), [$this->shop_id]);

        $update_item = ProductUpdateItem::query()->where('payload->operation', 'update')->sole();
        self::assertSame(['sku'], array_keys(array_value($update_item->getPayloadValue('update_instructions.Product.fields'))));
        self::assertSame('rows', $update_item->getPayloadValue('update_scope.mode'));
        self::assertCount(1, array_value($update_item->getPayloadValue('update_scope.touched_rows.Product Category')));
    }

    public function test_a_deleted_attribute_leaves_the_product_in_every_language(): void
    {
        $connection   = Schema::getConnection();
        $attribute_id = $connection->table('attributes')->insertGetId([
            'family_ulid' => (string) Str::ulid(),
            'shop_id'     => $this->shop_id,
        ]);
        foreach ($this->language_ids as $language_id) {
            $connection->table('product_to_attributes')->insert([
                'product_id'       => $this->product->id,
                'attribute_id'     => $attribute_id,
                'shop_language_id' => $language_id,
                'text'             => 'Red',
            ]);
        }

        $payload = $this->prepare([
            'Product'           => ['Model' => 'MODEL', 'Shop Id' => (string) $this->shop_id],
            'Product Attribute' => ['Attribute Name' => 'x'],
        ]);

        self::assertSame(0, $connection->table('product_to_attributes')->count());
        self::assertSame(['Product Attribute' => [$attribute_id]], $payload['touched_rows']);
    }

    /**
     * @param  array<string, array<string, string>>  $sheets  Sheet => header => value of the only row.
     * @return array<string, mixed>
     */
    private function prepare(array $sheets): array
    {
        $job       = new ProcessProductUpdateBatchJob($this->batch_id);
        $normalize = new ReflectionMethod($job, 'normalizeHeaderKey');
        $document  = [];

        foreach ($sheets as $sheet => $row) {
            $headers          = array_map(static fn (string $header): string => string_value($normalize->invoke($job, $header)), array_keys($row));
            $document[$sheet] = [
                'headers' => array_combine($headers, range(1, count($headers))),
                'rows'    => [2 => array_combine($headers, array_values($row))],
            ];
        }

        (new ReflectionMethod($job, 'prepareUpdateItemsFromDocument'))->invoke($job, $this->batch_id, $document);

        $item = ProductUpdateItem::query()->sole();
        self::assertNull($item->error_message);

        return normalize_array_payload($item->payload);
    }
}
