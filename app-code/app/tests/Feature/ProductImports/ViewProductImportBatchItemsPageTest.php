<?php

declare(strict_types=1);

namespace Tests\Feature\ProductImports;

use App\Enums\Product\Import\ProductImportBatchesStatusEnum;
use App\Models\Products\Imports\ProductImportBatch;
use App\Models\Users\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Testing\TestResponse;
use PHPUnit\Framework\Attributes\TestWith;
use Symfony\Component\HttpFoundation\Response;
use Tests\TestCase;

class ViewProductImportBatchItemsPageTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Real migrations for the tables under test, so columns and defaults match the application.
        foreach ([
            '0001_01_01_000000_create_users_table',
            '2025_12_04_124023_add_lastname_telephone_avatar_is_active_fields_to_users_table',
            '2025_12_04_204042_create_product_import_batches_table',
        ] as $migration) {
            $instance = require database_path("migrations/{$migration}.php");

            self::assertIsObject($instance);
            self::assertTrue(method_exists($instance, 'up'));

            $instance->up();
        }

        // The navigation badges only count these tables.
        foreach ([
            'attributes',
            'brands',
            'categories',
            'manufacturers',
            'products',
            'product_delete_batches',
            'product_update_batches',
            'shop_languages',
            'shops',
        ] as $table_name) {
            Schema::create($table_name, static function (Blueprint $table): void {
                $table->id();
            });
        }
    }

    public function test_product_import_batch_view_page_opens_without_server_error(): void
    {
        $response = $this->openBatch(['last_error' => 'Distinctive batch failure reason']);

        $response->assertOk();
        $response->assertSee('distinctive-batch-source.xlsx');
        $response->assertSee('Distinctive batch failure reason');
    }

    #[TestWith(['product_id', 'За Product Id'])]
    #[TestWith(['row_number', 'За номером рядка'])]
    #[TestWith(['row_number_ids_only_in_product', 'За номером рядка: Product Id заповнено лише в листі Product'])]
    public function test_the_page_shows_how_the_rows_of_the_file_were_linked(string $row_link, string $text): void
    {
        $this->app->setLocale('uk');

        $this->openBatch(['row_link' => $row_link])->assertOk()->assertSeeTextInOrder(["Зв'язок рядків", $text]);
    }

    public function test_a_manual_or_earlier_import_shows_no_link(): void
    {
        $this->app->setLocale('uk');

        $this->openBatch([])->assertOk()->assertDontSeeText("Зв'язок рядків");
    }

    public function test_the_form_explains_the_link_at_both_sources(): void
    {
        $this->app->setLocale('uk');

        $response = $this->actingAs($this->createUser())
            ->get(route('filament.opa-chirik.resources.product-imports.product-import-batches.create'))
            ->assertOk();

        self::assertSame(2, substr_count((string) $response->getContent(), 'Щоб товар мав кілька описів, фото чи знижок'));
    }

    /**
     * @param  array<string, string>  $options
     * @return TestResponse<Response>
     */
    private function openBatch(array $options): TestResponse
    {
        $user  = $this->createUser();
        $batch = ProductImportBatch::query()->create([
            'user_id'     => $user->getKey(),
            'source_name' => 'distinctive-batch-source.xlsx',
            'status'      => ProductImportBatchesStatusEnum::FAILED->value,
            'options'     => $options,
        ]);

        return $this
            ->actingAs($user)
            ->get(route('filament.opa-chirik.resources.product-imports.product-import-batches.view', [
                'record' => $batch->getKey(),
            ]));
    }

    private function createUser(): User
    {
        return User::query()->create([
            'name'      => 'Batch Viewer',
            'email'     => 'batch-viewer@example.test',
            'password'  => 'password',
            'is_active' => true,
        ]);
    }
}
