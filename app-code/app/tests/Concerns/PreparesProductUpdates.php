<?php

declare(strict_types=1);

namespace Tests\Concerns;

use App\Enums\Product\Import\ProductImportBatchesSourceTypeEnum;
use App\Enums\Product\Import\ProductImportBatchesStatusEnum;
use App\Enums\Product\Import\ProductImportItemsStatusEnum;
use App\Enums\Product\Update\ProductUpdateBatchesStatusEnum;
use App\Enums\Product\Update\ProductUpdateItemsStatusEnum;
use App\Jobs\ProcessProductUpdateBatchJob;
use App\Jobs\ProcessProductUpdateItemJob;
use App\Models\Products\Imports\ProductImportBatch;
use App\Models\Products\Imports\ProductImportItem;
use App\Models\Products\Product;
use App\Models\Products\ProductDescription;
use App\Models\Products\ProductImage;
use App\Models\Products\ProductShop;
use App\Models\Products\Updates\ProductUpdateBatch;
use App\Models\Products\Updates\ProductUpdateItem;
use App\Models\Shops\Shop;
use App\Models\Users\User;
use App\Services\Products\ProductUpdateQueueService;
use App\Services\Products\Update\ProductUpdateSheet;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use ReflectionMethod;

/**
 * One product of one shop, update files for it, and the requests that these files send.
 */
trait PreparesProductUpdates
{
    private Product $product;

    private int $shop_id;

    private int $batch_id;

    /** @var array<string, int> Code => ID */
    private array $language_ids = [];

    /**
     * @param  array<string, bool>  $languages  Code => is it active. The first one is the default.
     */
    private function createProductInShop(array $languages): void
    {
        $user_id = User::query()->create([
            'name'      => 'Tester',
            'email'     => 'tester@example.test',
            'password'  => 'password',
            'is_active' => true,
        ])->id;
        $this->shop_id = Shop::query()->create([
            'name'      => 'Shop',
            'type'      => 'custom',
            'base_url'  => 'https://shop.example.test',
            'api_url'   => 'https://shop.example.test',
            'is_active' => true,
            'options'   => [
                'part_api_url_backup_prods' => '/backup',
                'part_api_url_update_prods' => '/update',
                'api_token'                 => 'token',
            ],
        ])->id;

        foreach ($languages as $code => $is_active) {
            $this->language_ids[$code] = Schema::getConnection()->table('shop_languages')->insertGetId([
                'shop_id'    => $this->shop_id,
                'code'       => $code,
                'name'       => $code,
                'is_default' => $this->language_ids === [],
                'is_active'  => $is_active,
            ]);
        }

        $import_batch_id = ProductImportBatch::query()->create([
            'user_id'     => $user_id,
            'source_type' => ProductImportBatchesSourceTypeEnum::ADMIN_PANEL->value,
            'source_name' => 'update-test',
            'status'      => ProductImportBatchesStatusEnum::NEW->value,
        ])->id;
        $this->product = Product::query()->create([
            'product_import_item_id' => ProductImportItem::query()->create([
                'product_import_batch_id' => $import_batch_id,
                'payload'                 => [],
                'status'                  => ProductImportItemsStatusEnum::SUCCESSED->value,
            ])->id,
            'family_ulid' => (string) Str::ulid(),
            'model'       => 'MODEL',
            'sku'         => 'SKU',
            'ean'         => 'EAN',
            'quantity'    => 1,
            'minimum'     => 1,
            'price'       => 10,
            'is_active'   => true,
        ]);
        ProductShop::query()->create([
            'product_import_batch_id' => $import_batch_id,
            'product_id'              => $this->product->id,
            'shop_id'                 => $this->shop_id,
            'external_product_id'     => 333,
        ]);
        $this->batch_id = ProductUpdateBatch::query()->create([
            'user_id'     => $user_id,
            'source_type' => 'excel_file',
            'source_name' => 'update.xlsx',
            'status'      => ProductUpdateBatchesStatusEnum::NEW->value,
        ])->id;
    }

    /**
     * @param  array<string, string>  $names  Language code => name; an empty code is the row without a language.
     */
    private function addDescriptions(array $names): void
    {
        foreach ($names as $code => $name) {
            ProductDescription::query()->create([
                'product_id'       => $this->product->id,
                'shop_language_id' => $code === '' ? null : $this->language_ids[$code],
                'name'             => $name,
                'meta_title'       => $name . ' title',
            ]);
        }
    }

    private function addImages(string ...$paths): void
    {
        foreach (array_values($paths) as $index => $path) {
            ProductImage::query()->create([
                'product_id' => $this->product->id,
                'image'      => $path,
                'sort_order' => $index + 1,
            ]);
        }
    }

    /**
     * @return array<string, string|null>  Language code => name; an empty code is the row without a language.
     */
    private function localNames(string $column = 'name'): array
    {
        $codes = array_flip($this->language_ids);
        $names = [];

        foreach (ProductDescription::query()->where('product_id', $this->product->id)->orderBy('id')->get() as $description) {
            $value = $description->getAttribute($column);

            $names[$codes[$description->shop_language_id] ?? ''] = is_string($value) ? $value : null;
        }

        return $names;
    }

    /**
     * @return list<array{string, int}>  Path and order
     */
    private function localImages(): array
    {
        return array_values(ProductImage::query()
            ->where('product_id', $this->product->id)
            ->orderBy('id')
            ->get()
            ->map(static fn (ProductImage $image): array => [(string) $image->image, (int) $image->sort_order])
            ->all());
    }

    /**
     * Prepares a file in which every row names the product of the test.
     *
     * @param  array<string, array<string, string>>  ...$rows  For each row: sheet => header => value.
     * @return list<ProductUpdateItem>
     */
    private function prepareFile(array ...$rows): array
    {
        $document = [];

        foreach (array_values($rows) as $index => $sheets) {
            $sheets = ['Product' => ['Model' => 'MODEL', 'Shop Id' => (string) $this->shop_id], ...$sheets];

            foreach ($sheets as $sheet => $row) {
                $headers = array_map(ProductUpdateSheet::normalizeHeaderKey(...), array_keys($row));

                $document[$sheet]['headers']          = [...$document[$sheet]['headers'] ?? [], ...array_fill_keys($headers, 1)];
                $document[$sheet]['rows'][$index + 2] = array_combine($headers, array_values($row));
            }
        }

        $job = new ProcessProductUpdateBatchJob($this->batch_id);
        (new ReflectionMethod($job, 'prepareUpdateItemsFromDocument'))->invoke($job, $this->batch_id, $document);

        return array_values(ProductUpdateItem::query()->orderBy('id')->get()->all());
    }

    private function sendPreparedItem(ProductUpdateItem $prepared_item): ProductUpdateItem
    {
        app(ProductUpdateQueueService::class)->queueForSingleUpdateItem($prepared_item, [$this->shop_id]);

        return $this->runItem(ProductUpdateItem::query()->where('payload->operation', 'update')->latest('id')->firstOrFail());
    }

    /**
     * @param  array<string, array<string, array{action: string, value: mixed}>>  $fields  Sheet => fields
     * @param  array<string, mixed>  $scope
     */
    private function sendFields(array $fields, array $scope): ProductUpdateItem
    {
        return $this->runItem(ProductUpdateItem::query()->create([
            'product_update_batch_id' => $this->batch_id,
            'product_id'              => $this->product->id,
            'status'                  => ProductUpdateItemsStatusEnum::NEW->value,
            'payload'                 => [
                'operation'           => 'update',
                'shop_id'             => $this->shop_id,
                'update_instructions' => array_map(static fn (array $sheet_fields): array => ['fields' => $sheet_fields], $fields),
                'update_scope'        => $scope,
            ],
        ]));
    }

    private function runItem(ProductUpdateItem $item): ProductUpdateItem
    {
        (new ProcessProductUpdateItemJob($item->id))->handle();

        return $item->refresh();
    }

    private function fakeShop(): void
    {
        Http::fake([
            'shop.example.test/backup' => Http::response(['id' => 333]),
            'shop.example.test/update' => Http::response(['status' => 'ok']),
        ]);
    }

    /**
     * @return list<array<array-key, mixed>>  Data of the update requests, in the order they were sent
     */
    private function sentUpdates(): array
    {
        return array_values(Http::recorded(static fn (Request $request): bool => str_ends_with($request->url(), '/update'))
            ->map(static fn (array $pair): array => $pair[0]->data())
            ->all());
    }
}
