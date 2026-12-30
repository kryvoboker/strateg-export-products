<?php

declare(strict_types=1);

namespace Tests\Feature\Filament;

use App\Enums\Product\Import\ProductImportBatchesStatusEnum;
use App\Filament\Resources\ProductImports\Pages\CreateProductImportBatch;
use App\Jobs\ProcessProductImportBatchJob;
use App\Models\Products\Imports\ProductImportBatch;
use App\Models\Products\Product;
use App\Models\Products\ProductDiscount;
use App\Models\Users\User;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\Queue;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\Concerns\ReadsProductPrices;
use Tests\Concerns\RunsApplicationMigrations;
use Tests\TestCase;

class ManualImportPricesTest extends TestCase
{
    use ReadsProductPrices;
    use RunsApplicationMigrations;

    private const array DISCOUNT = ['user_group_id' => 1, 'quantity' => 5, 'price' => 9, 'priority' => 1, 'date_start' => '2026-01-01 00:00:00', 'date_end' => '2026-12-31 00:00:00'];

    private const array SPECIAL = ['user_group_id' => 1, 'price' => 8, 'priority' => 1, 'date_start' => '2026-01-01 00:00:00', 'date_end' => '2026-01-31 00:00:00'];

    protected function setUp(): void
    {
        parent::setUp();

        Queue::fake();
        $this->runApplicationMigrations();
        Filament::setCurrentPanel('opa-chirik');

        $this->actingAs(User::query()->create([
            'name'      => 'Import Editor',
            'email'     => 'manual-prices@example.test',
            'password'  => 'password',
            'is_active' => true,
        ]));
    }

    public function test_every_price_of_a_group_reaches_the_product(): void
    {
        $this->submit([
            'admin_discounts' => [self::DISCOUNT, [...self::DISCOUNT, 'quantity' => 10, 'price' => 7]],
            'admin_specials'  => [self::SPECIAL, [...self::SPECIAL, 'priority' => 2], [...self::SPECIAL, 'date_start' => '2026-02-01 00:00:00', 'date_end' => '2026-02-28 00:00:00']],
        ])->assertHasNoFormErrors();
        $this->process();

        self::assertSame([[1, 5, 9.0, 1, '2026-12-31'], [1, 10, 7.0, 1, '2026-12-31']], $this->discounts());
        self::assertSame([[1, 8.0, 1, '2026-01-31'], [1, 8.0, 2, '2026-01-31'], [1, 8.0, 1, '2026-02-28']], $this->specials());
    }

    public function test_empty_dates_mean_from_now_without_a_limit(): void
    {
        $this->travelTo('2026-05-05 10:00:00');

        $this->submit([
            'admin_discounts' => [[...self::DISCOUNT, 'date_start' => null, 'date_end' => null]],
            'admin_specials'  => [[...self::SPECIAL, 'date_start' => null, 'date_end' => null]],
        ])->assertHasNoFormErrors();
        $this->process();

        self::assertSame([[1, 5, 9.0, 1, null]], $this->discounts());
        self::assertSame([[1, 8.0, 1, null]], $this->specials());
        self::assertSame('2026-05-05 10:00:00', ProductDiscount::query()->sole()->date_start?->toDateTimeString());
    }

    public function test_an_untouched_form_adds_no_prices(): void
    {
        $this->submit([])->assertHasNoFormErrors();
        $this->process();

        self::assertSame([[], []], [$this->discounts(), $this->specials()]);
    }

    /**
     * @param  array<string, list<array<string, int|string|null>>>  $data
     * @param  array<string, int>  $replace
     */
    #[TestWith([['admin_discounts' => [self::DISCOUNT, ['quantity' => 6] + self::DISCOUNT, ['price' => 1] + self::DISCOUNT]], 'admin_discounts', 'price_repeated', ['first' => 1, 'second' => 3]])]
    #[TestWith([['admin_specials' => [self::SPECIAL, ['price' => 1] + self::SPECIAL]], 'admin_specials', 'price_repeated', ['first' => 1, 'second' => 2]])]
    #[TestWith([['admin_discounts' => [['price' => 0, 'date_end' => null] + self::DISCOUNT]], 'admin_discounts.0.price', 'price_free_forever'])]
    #[TestWith([['admin_specials' => [['price' => null, 'date_end' => null] + self::SPECIAL]], 'admin_specials.0.price', 'price_free_forever'])]
    public function test_the_form_refuses_an_unusable_price(array $data, string $field, string $message, array $replace = []): void
    {
        $page = $this->submit($data);

        $page->assertHasErrors(["data.$field" => __("admin/product_imports/batches.errors.$message", $replace)]);
        self::assertCount(1, $page->errors());
        self::assertSame(0, ProductImportBatch::query()->count());
    }

    public function test_a_waiting_import_with_a_repeat_fails(): void
    {
        $batch = $this->processWaitingBatch(['admin_specials' => [self::SPECIAL, [...self::SPECIAL, 'price' => 1]]]);

        self::assertSame(ProductImportBatchesStatusEnum::FAILED->value, $batch->status);
        self::assertStringContainsString('prices 1 and 2', string_value($batch->items()->sole()->error_message));
        self::assertSame(0, Product::query()->count());
    }

    public function test_the_untouched_rows_of_a_waiting_import_are_left_out(): void
    {
        $untouched = ['user_group_id' => 1, 'price' => 0, 'priority' => 1];

        $batch = $this->processWaitingBatch(['admin_discounts' => [[...$untouched, 'quantity' => 1], self::DISCOUNT], 'admin_specials' => [$untouched]]);

        self::assertSame(ProductImportBatchesStatusEnum::COMPLETED->value, $batch->status);
        self::assertSame([[[1, 5, 9.0, 1, '2026-12-31']], []], [$this->discounts(), $this->specials()]);
    }

    /**
     * @param  array<string, mixed>  $data
     * @return Testable<CreateProductImportBatch>
     */
    private function submit(array $data): Testable
    {
        return Livewire::test(CreateProductImportBatch::class)
            ->fillForm(['admin_model' => 'MODEL-1', ...$data])
            ->call('create');
    }

    private function process(): ProductImportBatch
    {
        $batch = ProductImportBatch::query()->sole();
        (new ProcessProductImportBatchJob((int) $batch->id))->handle();

        return $batch->refresh();
    }

    /**
     * Processes a batch that the form saved before it had its present checks.
     *
     * @param  array<string, mixed>  $data
     */
    private function processWaitingBatch(array $data): ProductImportBatch
    {
        $this->submit([])->assertHasNoFormErrors();
        ProductImportBatch::query()->sole()->update(['options' => ['raw_data' => ['admin_model' => 'MODEL-1', ...$data]]]);

        return $this->process();
    }
}
