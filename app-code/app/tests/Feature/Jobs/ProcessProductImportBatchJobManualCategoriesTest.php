<?php

declare(strict_types=1);

namespace Tests\Feature\Jobs;

use App\Enums\Product\Import\ProductImportBatchesSourceTypeEnum;
use App\Enums\Product\Import\ProductImportBatchesStatusEnum;
use App\Jobs\ProcessProductImportBatchJob;
use App\Models\Categories\Category;
use App\Models\Products\Imports\ProductImportBatch;
use App\Models\Products\Imports\ProductImportItem;
use App\Models\Products\Product;
use App\Models\Users\User;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\Concerns\ReadsProductCategoryPaths;
use Tests\Concerns\RunsApplicationMigrations;
use Tests\TestCase;

class ProcessProductImportBatchJobManualCategoriesTest extends TestCase
{
    use ReadsProductCategoryPaths;
    use RunsApplicationMigrations;

    protected function setUp(): void
    {
        parent::setUp();

        Queue::fake();
        $this->runApplicationMigrations();
    }

    /**
     * @param  list<array<string, string>>  $rows
     * @param  list<string>  $paths
     */
    #[TestWith([[['name' => 'Phones', 'parent_name' => 'Electronics']], ['Electronics > Phones'], 2], 'with a parent')]
    #[TestWith([[['name' => 'Sale']], ['Sale'], 1], 'without a parent')]
    #[TestWith([[['name' => 'Phones', 'parent_name' => 'Electronics'], ['name' => 'Sale']], ['Electronics > Phones', 'Sale'], 3], 'several')]
    #[TestWith([[['name' => 'Android', 'parent_name' => 'Electronics > Phones']], ['Electronics > Phones > Android'], 3], 'path in the parent')]
    #[TestWith([[['name' => 'Electronics > Phones']], ['Electronics > Phones'], 2], 'path in the name')]
    #[TestWith([[['name' => ' Phones ', 'parent_name' => '  ']], ['Phones'], 1], 'blank parent')]
    #[TestWith([[['name' => 'Phones', 'parent_name' => ' > ']], ['Phones'], 1], 'parent without text')]
    public function test_a_waiting_import_links_the_product_to_its_categories(array $rows, array $paths, int $categories_total): void
    {
        $batch = $this->runImport($rows);

        self::assertSame(ProductImportBatchesStatusEnum::COMPLETED->value, $batch->status);
        self::assertSame($paths, $this->productCategoryPaths());
        self::assertSame($categories_total, Category::query()->count());
    }

    public function test_the_import_item_stores_the_category_as_a_file_import_does(): void
    {
        $this->runImport([['name' => 'Phones', 'parent_name' => 'Electronics']]);

        $rows = ProductImportItem::query()->sole()->payload['categories'];

        self::assertCount(1, $rows);
        self::assertSame('Electronics > Phones', $rows[0]['category_name']);
        self::assertArrayNotHasKey('parent_name', $rows[0]);
    }

    public function test_existing_categories_without_a_shop_are_used(): void
    {
        $parent   = $this->makeCategory('Electronics');
        $category = $this->makeCategory('Phones', $parent->id);

        $this->runImport([['name' => 'PHONES', 'parent_name' => 'electronics']]);

        self::assertSame([$category->id], Product::query()->sole()->categories()->pluck('categories.id')->all());
        self::assertSame(2, Category::query()->count());
    }

    public function test_an_empty_row_is_ignored(): void
    {
        $batch = $this->runImport([['name' => ' ', 'parent_name' => '']]);

        self::assertSame(ProductImportBatchesStatusEnum::COMPLETED->value, $batch->status);
        self::assertSame([], $this->productCategoryPaths());
        self::assertSame(0, Category::query()->count());
    }

    /**
     * @param  array<string, string>  $row
     */
    #[TestWith([['parent_name' => 'Electronics'], 'without a category name'], 'parent without a name')]
    #[TestWith([['name' => ' ', 'parent_name' => 'Electronics'], 'without a category name'], 'parent with a blank name')]
    #[TestWith([['name' => ' > '], 'no text'], 'name without text')]
    #[TestWith([['name' => '>>', 'parent_name' => 'Electronics'], 'no text'], 'name without text under a parent')]
    #[TestWith([['name' => 'Phones|Sale'], 'separate row'], 'list in the name')]
    #[TestWith([['name' => 'Phones', 'parent_name' => 'Electronics|Sale'], 'separate row'], 'list in the parent')]
    public function test_a_waiting_import_with_an_unusable_category_row_fails_with_a_message(array $row, string $message): void
    {
        $batch = $this->runImport([['name' => 'Usable'], $row]);

        self::assertSame(ProductImportBatchesStatusEnum::FAILED->value, $batch->status);
        self::assertStringContainsString($message, string_value($batch->getOption('last_error')));
        self::assertSame(0, Product::query()->count());
        self::assertSame(0, Category::query()->count());
    }

    public function test_a_finished_import_does_not_change(): void
    {
        $batch = $this->runImport([]);
        $batch->update(['options' => [...$batch->options ?? [], 'raw_data' => [
            'admin_model'      => 'MODEL-1',
            'admin_categories' => ['first' => ['name' => 'Phones']],
        ]]]);
        $before = $batch->refresh()->getAttributes();

        (new ProcessProductImportBatchJob((int) $batch->id))->handle();

        self::assertSame($before, $batch->refresh()->getAttributes());
        self::assertSame([], $this->productCategoryPaths());
    }

    /**
     * @param  list<array<string, string>>  $rows
     */
    private function runImport(array $rows): ProductImportBatch
    {
        $batch = ProductImportBatch::query()->create([
            'user_id' => User::query()->create([
                'name'      => 'Batch Owner',
                'email'     => 'manual-categories@example.test',
                'password'  => 'password',
                'is_active' => true,
            ])->id,
            'source_type' => ProductImportBatchesSourceTypeEnum::ADMIN_PANEL->value,
            'source_name' => 'Manual import',
            'status'      => ProductImportBatchesStatusEnum::NEW->value,
            'options'     => ['raw_data' => ['admin_model' => 'MODEL-1', 'admin_categories' => $rows]],
        ]);

        (new ProcessProductImportBatchJob((int) $batch->id))->handle();

        return $batch->refresh();
    }

    private function makeCategory(string $name, ?int $parent_id = null): Category
    {
        $category = Category::query()->create(['parent_id' => $parent_id, 'sort_order' => 0, 'is_active' => true]);
        $category->descriptions()->create(['name' => $name]);

        return $category;
    }
}
