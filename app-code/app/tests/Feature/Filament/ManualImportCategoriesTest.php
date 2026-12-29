<?php

declare(strict_types=1);

namespace Tests\Feature\Filament;

use App\Enums\Product\Import\ProductImportBatchesStatusEnum;
use App\Filament\Resources\ProductImports\Pages\CreateProductImportBatch;
use App\Jobs\ProcessProductImportBatchJob;
use App\Models\Products\Imports\ProductImportBatch;
use App\Models\Users\User;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\Queue;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\Concerns\ReadsProductCategoryPaths;
use Tests\Concerns\RunsApplicationMigrations;
use Tests\TestCase;

class ManualImportCategoriesTest extends TestCase
{
    use ReadsProductCategoryPaths;
    use RunsApplicationMigrations;

    protected function setUp(): void
    {
        parent::setUp();

        Queue::fake();
        $this->runApplicationMigrations();
        Filament::setCurrentPanel('opa-chirik');

        $this->actingAs(User::query()->create([
            'name'      => 'Import Editor',
            'email'     => 'manual-form@example.test',
            'password'  => 'password',
            'is_active' => true,
        ]));
    }

    /**
     * @param  list<array<string, string|null>>  $rows
     * @param  list<string>  $paths
     */
    #[TestWith([[['name' => 'Phones', 'parent_name' => 'Electronics']], ['Electronics > Phones']], 'with a parent')]
    #[TestWith([[['name' => 'Sale', 'parent_name' => null]], ['Sale']], 'without a parent')]
    #[TestWith([[['name' => 'Phones', 'parent_name' => 'Electronics'], ['name' => 'Sale', 'parent_name' => null]], ['Electronics > Phones', 'Sale']], 'several')]
    #[TestWith([[['name' => 'Android', 'parent_name' => 'Electronics > Phones']], ['Electronics > Phones > Android']], 'path in the parent')]
    #[TestWith([[['name' => 'Electronics > Phones', 'parent_name' => null]], ['Electronics > Phones']], 'path in the name')]
    #[TestWith([[['name' => null, 'parent_name' => null]], []], 'empty row')]
    public function test_the_categories_of_the_form_reach_the_product(array $rows, array $paths): void
    {
        $this->submit($rows)->assertHasNoFormErrors();

        $batch = ProductImportBatch::query()->sole();
        (new ProcessProductImportBatchJob((int) $batch->id))->handle();

        self::assertSame(ProductImportBatchesStatusEnum::COMPLETED->value, $batch->refresh()->status);
        self::assertSame($paths, $this->productCategoryPaths());
    }

    /**
     * @param  array<string, string|null>  $row
     */
    #[TestWith([['name' => null, 'parent_name' => 'Electronics'], 'name', 'category_name_required'], 'parent without a name')]
    #[TestWith([['name' => ' > ', 'parent_name' => null], 'name', 'category_name_no_text'], 'name without text')]
    #[TestWith([['name' => ' > ', 'parent_name' => 'Electronics'], 'name', 'category_name_no_text'], 'name without text under a parent')]
    #[TestWith([['name' => 'Phones|Sale', 'parent_name' => null], 'name', 'category_list_forbidden'], 'list in the name')]
    #[TestWith([['name' => 'Phones', 'parent_name' => 'Electronics|Sale'], 'parent_name', 'category_list_forbidden'], 'list in the parent')]
    public function test_the_form_refuses_an_unusable_category_row(array $row, string $field, string $message): void
    {
        $page = $this->submit([$row]);

        $page->assertHasErrors(["data.admin_categories.0.$field" => __("admin/product_imports/batches.errors.$message")]);
        self::assertCount(1, $page->errors());
        self::assertSame(0, ProductImportBatch::query()->count());
    }

    /**
     * @param  list<array<string, string|null>>  $rows
     * @return Testable<CreateProductImportBatch>
     */
    private function submit(array $rows): Testable
    {
        return Livewire::test(CreateProductImportBatch::class)
            ->fillForm(['admin_model' => 'MODEL-1', 'admin_categories' => $rows])
            ->call('create');
    }
}
