<?php

declare(strict_types=1);

namespace Tests\Feature\Filament;

use App\Enums\Product\Import\ProductImportBatchesSourceTypeEnum;
use App\Enums\Product\Import\ProductImportBatchesStatusEnum;
use App\Enums\Product\Import\ProductImportItemsStatusEnum;
use App\Filament\Resources\Catalog\Products\Pages\EditProduct;
use App\Filament\Resources\ProductImports\Pages\ViewProductImportBatch;
use App\Filament\Resources\ProductImports\RelationManagers\ProductImportItemsRelationManager;
use App\Models\Products\Imports\ProductImportBatch;
use App\Models\Products\Imports\ProductImportItem;
use App\Models\Products\Product;
use App\Models\Products\ProductDiscount;
use App\Models\Products\ProductSpecial;
use App\Models\Users\User;
use App\Services\Products\ProductEditPersistenceService;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Str;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\TestWith;
use RuntimeException;
use Tests\Concerns\ReadsProductPrices;
use Tests\Concerns\RunsApplicationMigrations;
use Tests\TestCase;

/**
 * The prices of the product page and of the edit window of an import item.
 */
class ProductEditPricesTest extends TestCase
{
    use ReadsProductPrices;
    use RunsApplicationMigrations;

    private const array DISCOUNT = ['user_group_id' => 1, 'quantity' => 5, 'price' => 9, 'priority' => 1, 'date_start' => '2026-01-01 00:00:00', 'date_end' => '2026-12-31 00:00:00'];

    private const array SPECIAL = ['user_group_id' => 1, 'price' => 8, 'priority' => 1, 'date_start' => '2026-01-01 00:00:00', 'date_end' => '2026-12-31 00:00:00'];

    private ProductImportItem $item;

    private Product $product;

    protected function setUp(): void
    {
        parent::setUp();

        $this->runApplicationMigrations();
        Filament::setCurrentPanel('opa-chirik');
        Queue::fake();

        $user = User::query()->create([
            'name'      => 'Product Editor',
            'email'     => 'product-prices@example.test',
            'password'  => 'password',
            'is_active' => true,
        ]);
        $this->actingAs($user);

        $batch_id = ProductImportBatch::query()->create([
            'user_id'     => $user->id,
            'source_type' => ProductImportBatchesSourceTypeEnum::ADMIN_PANEL->value,
            'source_name' => 'prices',
            'status'      => ProductImportBatchesStatusEnum::COMPLETED->value,
        ])->id;
        $this->item = ProductImportItem::query()->create([
            'product_import_batch_id' => $batch_id,
            'payload'                 => [],
            'status'                  => ProductImportItemsStatusEnum::SUCCESSED->value,
        ]);
        $this->product = Product::query()->create([
            'product_import_item_id' => $this->item->id,
            'family_ulid'            => (string) Str::ulid(),
            'model'                  => 'MODEL',
            'sku'                    => 'SKU',
            'ean'                    => 'EAN',
            'price'                  => 10,
        ]);
        $this->item->update(['product_id' => $this->product->id]);
        ProductDiscount::query()->create(['product_id' => $this->product->id, ...self::DISCOUNT]);
        ProductSpecial::query()->create(['product_id' => $this->product->id, ...self::SPECIAL]);
    }

    #[TestWith([true])]
    #[TestWith([false])]
    public function test_every_price_of_a_group_is_saved_and_shown_again(bool $is_page): void
    {
        $this->save($is_page, [
            'discounts' => [self::DISCOUNT, [...self::DISCOUNT, 'quantity' => 10, 'price' => 7]],
            'specials'  => [self::SPECIAL, [...self::SPECIAL, 'priority' => 2]],
        ])->assertHasNoFormErrors();
        $this->save($is_page, [])->assertHasNoFormErrors();

        self::assertSame([[1, 5, 9.0, 1, '2026-12-31'], [1, 10, 7.0, 1, '2026-12-31']], $this->discounts());
        self::assertSame([[1, 8.0, 1, '2026-12-31'], [1, 8.0, 2, '2026-12-31']], $this->specials());
    }

    #[TestWith([true])]
    #[TestWith([false])]
    public function test_a_cleared_end_date_stays_empty(bool $is_page): void
    {
        $this->save($is_page, [
            'discounts' => [[...self::DISCOUNT, 'date_end' => null]],
            'specials'  => [[...self::SPECIAL, 'date_end' => null]],
        ])->assertHasNoFormErrors();
        $this->save($is_page, [])->assertHasNoFormErrors();

        self::assertSame([[1, 5, 9.0, 1, null]], $this->discounts());
        self::assertSame([[1, 8.0, 1, null]], $this->specials());
    }

    /**
     * @param  array<string, list<array<string, int|string|null>>>  $data
     * @param  array<string, int>  $replace
     */
    #[TestWith([true, ['specials' => [self::SPECIAL, ['price' => 1] + self::SPECIAL]], 'specials', 'price_repeated', ['first' => 1, 'second' => 2]])]
    #[TestWith([false, ['discounts' => [self::DISCOUNT, ['price' => 1] + self::DISCOUNT]], 'discounts', 'price_repeated', ['first' => 1, 'second' => 2]])]
    #[TestWith([true, ['discounts' => [['price' => 0, 'date_end' => null] + self::DISCOUNT]], 'discounts.0.price', 'price_free_forever'])]
    #[TestWith([false, ['specials' => [['price' => 0, 'date_end' => null] + self::SPECIAL]], 'specials.0.price', 'price_free_forever'])]
    public function test_an_unusable_price_changes_nothing(bool $is_page, array $data, string $field, string $message, array $replace = []): void
    {
        $path = $is_page ? 'data' : 'mountedActions.0.data';

        $this->save($is_page, $data)->assertHasErrors(["$path.$field" => __("admin/product_imports/batches.errors.$message", $replace)]);

        self::assertSame([[1, 5, 9.0, 1, '2026-12-31']], $this->discounts());
        self::assertSame([[1, 8.0, 1, '2026-12-31']], $this->specials());
    }

    public function test_the_service_checks_the_prices_before_it_changes_the_product(): void
    {
        try {
            app(ProductEditPersistenceService::class)->persist($this->product, ['discounts' => [self::DISCOUNT, self::DISCOUNT], 'specials' => []]);
            self::fail('A repeat must be refused.');
        } catch (RuntimeException $exception) {
            self::assertStringContainsString('prices 1 and 2', $exception->getMessage());
        }

        self::assertCount(1, $this->discounts());
        self::assertCount(1, $this->specials());
        self::assertSame('MODEL', $this->product->refresh()->model);
    }

    /**
     * @param  array<string, mixed>  $data
     * @return Testable<EditProduct|ProductImportItemsRelationManager>
     */
    private function save(bool $is_page, array $data): Testable
    {
        if ($is_page) {
            $page = Livewire::test(EditProduct::class, ['record' => $this->product->getKey()]);

            return ($data === [] ? $page : $page->fillForm($data))->call('save');
        }

        $window = Livewire::test(ProductImportItemsRelationManager::class, [
            'ownerRecord' => ProductImportBatch::query()->sole(),
            'pageClass'   => ViewProductImportBatch::class,
        ])
            ->mountAction(TestAction::make('editProduct')->table($this->item));

        return ($data === [] ? $window : $window->fillForm($data))->callMountedAction();
    }
}
