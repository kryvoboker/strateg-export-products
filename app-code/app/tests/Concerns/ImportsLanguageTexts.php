<?php

declare(strict_types=1);

namespace Tests\Concerns;

use App\Enums\Product\Import\ProductImportBatchesSourceTypeEnum;
use App\Enums\Product\Import\ProductImportBatchesStatusEnum;
use App\Jobs\ProcessProductImportBatchJob;
use App\Jobs\ProcessProductShopBindingJob;
use App\Models\Products\Imports\ProductImportBatch;
use App\Models\Products\Product;
use App\Models\Shops\Shop;
use App\Models\Shops\ShopLanguage;
use App\Models\Users\User;
use App\Supports\Services\Ai\AiTranslationService;
use App\Supports\Services\Products\ProductShopBindingService;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Testing\Fakes\QueueFake;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

/**
 * Imports products with texts in several languages, from the manual form or from a file, and reads what is stored.
 */
trait ImportsLanguageTexts
{
    use RunsApplicationMigrations;

    private User $operator;

    private QueueFake $queue;

    private function setUpLanguageImports(): void
    {
        $this->queue = Queue::fake();
        Http::preventStrayRequests();
        Storage::fake(config('filesystems.default'));
        $this->runApplicationMigrations();
        Filament::setCurrentPanel('opa-chirik');
        $this->operator = User::query()->create([
            'name'      => 'Import Editor',
            'email'     => 'manual-languages@example.test',
            'password'  => 'password',
            'is_active' => true,
        ]);
        $this->actingAs($this->operator);
    }

    /**
     * @param  array<string, bool>  $languages  Code => is it active. The first one is the default.
     */
    private function createShop(string $name, array $languages, bool $is_active = true): Shop
    {
        $shop = (new Shop())->forceFill([
            'name'      => $name,
            'is_active' => $is_active,
            'base_url'  => 'https://shop.example.test',
            'api_url'   => 'https://shop.example.test/api',
            'api_token' => 'token',
            'type'      => 'opencart',
        ]);
        $shop->save();

        foreach ($languages as $code => $is_language_active) {
            ShopLanguage::query()->create([
                'shop_id'    => $shop->id,
                'code'       => $code,
                'name'       => $code,
                'is_active'  => $is_language_active,
                'is_default' => $code === array_key_first($languages),
            ]);
        }

        return $shop;
    }

    /**
     * Imports one file with one product for each entry. Each text starts with its language code.
     *
     * @param  list<array{shop?:int|string, description?:list<string>, attribute?:list<string>, seo?:list<string>}>  $products
     */
    private function importFile(array $products): ProductImportBatch
    {
        $sheets = [
            'Product'           => [['Shop Id', 'Model', 'SKU', 'EAN', 'Quantity', 'Minimum', 'Image', 'Price', 'Manufacturer', 'Brand', 'Is Active', 'Date Available', 'Date Added']],
            'Description'       => [['Shop Language Code', 'Name', 'Description', 'Meta Title', 'Meta Description', 'Meta Keywords']],
            'Image'             => [['Image', 'Sort Order']],
            'Product Category'  => [['Category Name']],
            'Product Attribute' => [['Shop Language Code', 'Attribute Name', 'Attribute Text']],
            'Seo Url'           => [['Shop Language Code', 'Keyword', 'Query Key', 'Query Value', 'Sort Order']],
            'Special'           => [['User Group Id', 'Price', 'Priority', 'Date Start', 'Date End']],
            'Discount'          => [['User Group Id', 'Quantity', 'Price', 'Priority', 'Date Start', 'Date End']],
        ];

        foreach ($products as $index => $product) {
            $sheets['Product'][]           = [(string) ($product['shop'] ?? ''), 'MODEL-' . ($index + 1), '', '', '5', '1', '', '100', '', '', '1', '', ''];
            $sheets['Description'][]       = $product['description'] ?? [''];
            $sheets['Product Attribute'][] = $product['attribute'] ?? [''];
            $sheets['Seo Url'][]           = $product['seo'] ?? [''];
        }

        $spreadsheet = new Spreadsheet();
        $spreadsheet->removeSheetByIndex(0);

        foreach ($sheets as $title => $rows) {
            $spreadsheet->createSheet()->setTitle($title)->fromArray($rows);
        }

        $path = 'upload/excel/languages.xlsx';
        File::ensureDirectoryExists(dirname(Storage::path($path)));
        (new Xlsx($spreadsheet))->save(Storage::path($path));
        $spreadsheet->disconnectWorksheets();

        return $this->processBatch(['source_type' => ProductImportBatchesSourceTypeEnum::EXCEL_FILE->value, 'source_path' => $path, 'options' => []]);
    }

    /**
     * Processes a manual batch as the form stores it.
     *
     * @param  array<string, mixed>  $raw_data
     */
    private function importManual(array $raw_data): ProductImportBatch
    {
        return $this->processBatch([
            'source_type' => ProductImportBatchesSourceTypeEnum::ADMIN_PANEL->value,
            'options'     => ['input_mode' => 'manual', 'raw_data' => ['admin_model' => 'MODEL-1', ...$raw_data]],
        ]);
    }

    /**
     * @param  array<string, mixed>  $values
     */
    private function processBatch(array $values): ProductImportBatch
    {
        $batch = ProductImportBatch::query()->create([
            'user_id'     => $this->operator->id,
            'source_name' => 'Languages',
            'status'      => ProductImportBatchesStatusEnum::NEW->value,
            ...$values,
        ]);
        (new ProcessProductImportBatchJob((int) $batch->id))->handle();

        return $batch->refresh();
    }

    /**
     * Runs the queued bindings. Every translation is the word "translated".
     */
    private function runBindings(): void
    {
        // The service class is final, so a plain object takes its place in the container.
        $this->app->instance(AiTranslationService::class, new class () {
            /**
             * @param  array<int, mixed>  $arguments
             */
            public function __call(string $method, array $arguments): string
            {
                return 'translated';
            }
        });

        foreach ($this->queue->pushed(ProcessProductShopBindingJob::class) as $job) {
            $job->handle(app(ProductShopBindingService::class));
        }
    }

    /**
     * The stored texts as "language: text", or "-: text" without a language.
     *
     * @return array{descriptions:list<string>, attributes:list<string>, seo_urls:list<string>}
     */
    private function textsOf(string $model = 'MODEL-1'): array
    {
        $product_id = (int) Product::query()->where('model', $model)->sole()->id;
        $read       = static fn (string $table, string $column, string $owner): array => array_values(DB::table($table)
            ->leftJoin('shop_languages', 'shop_languages.id', '=', "$table.shop_language_id")
            ->where("$table.$owner", $product_id)
            ->orderBy('shop_languages.id')
            ->orderBy("$table.id")
            ->get(['shop_languages.code', "$table.$column as text"])
            ->map(static fn (object $row): string => ($row->code ?? '-') . ": $row->text")
            ->all());

        return [
            'descriptions' => $read('product_descriptions', 'name', 'product_id'),
            'attributes'   => $read('product_to_attributes', 'text', 'product_id'),
            'seo_urls'     => $read('seo_urls', 'keyword', 'seoable_id'),
        ];
    }
}
