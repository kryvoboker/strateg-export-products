<?php

declare(strict_types=1);

namespace Tests\Feature\Filament;

use App\Enums\Product\Import\ProductImportBatchesSourceTypeEnum;
use App\Enums\Product\Import\ProductImportBatchesStatusEnum;
use App\Filament\Resources\Catalog\Products\Pages\EditProduct;
use App\Filament\Resources\Catalog\Products\Pages\ListProducts;
use App\Models\Products\Imports\ProductImportBatch;
use App\Models\Products\ProductShop;
use App\Models\Products\Updates\ProductUpdateItem;
use App\Models\Shops\Shop;
use App\Models\Users\User;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Filament\Forms\Components\CheckboxList;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Schema;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Concerns\PreparesProductUpdates;
use Tests\Concerns\RunsApplicationMigrations;
use Tests\TestCase;

class UpdateLanguageChoiceTest extends TestCase
{
    use PreparesProductUpdates;
    use RunsApplicationMigrations;

    private const array TEXT = ['description' => ['name' => 'update']];

    private const array PRICE = ['product' => ['price' => 'update']];

    protected function setUp(): void
    {
        parent::setUp();

        $this->runApplicationMigrations();
        Filament::setCurrentPanel('opa-chirik');
        Queue::fake();

        $this->createProductInShop(['uk' => true, 'en' => true, 'pl' => false]);
        $this->addDescriptions(['uk' => 'Назва', 'en' => 'Name']);
        $this->actingAs(User::query()->sole());
    }

    public function test_every_form_offers_the_active_languages_of_the_product_and_selects_them(): void
    {
        $catalog = Livewire::test(ListProducts::class)->mountAction(TestAction::make('updateProductToShops')->table($this->product));
        $catalog->assertSchemaStateSet(['api_update_languages' => ['uk', 'en']]);
        $this->assertLanguageOptions($catalog, ['uk' => 'uk', 'en' => 'en']);

        $page = $this->openPage();
        $page->assertSchemaStateSet(['api_update_languages' => ['uk', 'en']]);
        $this->assertLanguageOptions($page, ['uk' => 'uk', 'en' => 'en']);
    }

    public function test_the_bulk_action_offers_the_languages_of_the_selected_shops(): void
    {
        $second_shop_id = $this->createSecondShop();

        $list = Livewire::test(ListProducts::class)
            ->selectTableRecords([$this->product])
            ->mountAction(TestAction::make('updateProductsToShops')->table()->bulk())
            ->set('mountedActions.0.data.shop_ids', [$this->shop_id])
            ->assertSchemaStateSet(['api_update_languages' => ['uk', 'en']])
            ->set('mountedActions.0.data.api_update_languages', ['en'])
            ->set('mountedActions.0.data.shop_ids', [$this->shop_id, $second_shop_id])
            ->assertSchemaStateSet(['api_update_languages' => ['uk', 'en', 'de']]);

        $this->assertLanguageOptions($list, ['uk' => 'uk', 'en' => 'en', 'de' => 'German']);
    }

    /**
     * @param  list<string>  $codes
     * @param  array<string, array<string, string>>  $modes
     * @param  array<string, mixed>  $expected_scope
     */
    #[DataProvider('choiceProvider')]
    public function test_the_choice_is_stored_with_the_update(array $codes, array $modes, array $expected_scope): void
    {
        $data = ['api_update_modes' => $modes, 'api_update_languages' => $codes];

        Livewire::test(ListProducts::class)
            ->callAction(TestAction::make('updateProductToShops')->table($this->product), $data)
            ->assertHasNoFormErrors();
        Livewire::test(ListProducts::class)
            ->selectTableRecords([$this->product])
            ->callAction(TestAction::make('updateProductsToShops')->table()->bulk(), ['shop_ids' => [$this->shop_id], ...$data])
            ->assertHasNoFormErrors();
        $this->openPage()
            ->set('data.api_update_modes', $modes)
            ->set('data.api_update_languages', $codes)
            ->call('saveAndQueueProductUpdateViaApi')
            ->assertHasNoFormErrors();

        $scopes = ProductUpdateItem::query()->get()
            ->map(static fn (ProductUpdateItem $item): mixed => $item->getPayloadValue('update_scope'))
            ->all();
        self::assertSame(array_fill(0, 3, $expected_scope), $scopes);
    }

    /**
     * @return iterable<string, array{list<string>, array<string, array<string, string>>, array<string, mixed>}>
     */
    public static function choiceProvider(): iterable
    {
        yield 'one language' => [['en'], self::TEXT, ['mode' => 'replace', 'touched_rows' => ['Description' => ['en']]]];
        yield 'all languages' => [['uk', 'en'], self::TEXT, ['mode' => 'replace']];
        yield 'no language and only the price' => [[], self::PRICE, ['mode' => 'replace']];
    }

    public function test_a_text_without_a_language_is_not_queued(): void
    {
        $message = __('admin/products/products.messages.select_update_languages_required');
        $data    = ['api_update_modes' => self::TEXT, 'api_update_languages' => []];

        Livewire::test(ListProducts::class)
            ->callAction(TestAction::make('updateProductToShops')->table($this->product), $data)
            ->assertNotified($message);
        Livewire::test(ListProducts::class)
            ->selectTableRecords([$this->product])
            ->callAction(TestAction::make('updateProductsToShops')->table()->bulk(), ['shop_ids' => [$this->shop_id], ...$data])
            ->assertNotified($message);
        $this->openPage()
            ->set('data.api_update_modes', self::TEXT)
            ->set('data.api_update_languages', [])
            ->set('data.sku', 'CHANGED')
            ->call('saveAndQueueProductUpdateViaApi')
            ->assertNotified($message);

        self::assertSame(0, ProductUpdateItem::query()->count());
        self::assertSame('SKU', $this->product->refresh()->sku);
        Queue::assertNothingPushed();
    }

    public function test_the_page_saves_every_language_when_one_is_sent(): void
    {
        $this->openPage()
            ->set('data.descriptions_by_language.' . $this->language_ids['uk'] . '.name', 'Нова назва')
            ->set('data.descriptions_by_language.' . $this->language_ids['en'] . '.name', 'New name')
            ->set('data.api_update_modes', self::TEXT)
            ->set('data.api_update_languages', ['en'])
            ->call('saveAndQueueProductUpdateViaApi')
            ->assertHasNoFormErrors();

        self::assertEquals(['uk' => 'Нова назва', 'en' => 'New name'], $this->localNames());
        self::assertSame(['en'], ProductUpdateItem::query()->sole()->getPayloadValue('update_scope.touched_rows.Description'));
    }

    public function test_a_shop_without_languages_has_no_choice_and_does_not_stop_a_text(): void
    {
        Schema::getConnection()->table('shop_languages')->delete();

        Livewire::test(ListProducts::class)
            ->callAction(TestAction::make('updateProductToShops')->table($this->product), ['api_update_modes' => self::TEXT])
            ->assertHasNoFormErrors();
        $page = $this->openPage()->assertSchemaComponentHidden('api_update_languages');
        $page->set('data.api_update_modes', self::TEXT)
            ->call('saveAndQueueProductUpdateViaApi')
            ->assertHasNoFormErrors();

        foreach (ProductUpdateItem::query()->get() as $item) {
            self::assertSame(['mode' => 'replace'], $item->getPayloadValue('update_scope'));
        }
        self::assertSame(2, ProductUpdateItem::query()->count());
    }

    public function test_a_language_that_was_turned_off_does_not_stop_an_ordinary_save(): void
    {
        $this->openPage()
            ->set('data.api_update_languages', ['uk', 'old'])
            ->set('data.sku', 'CHANGED')
            ->call('save')
            ->assertHasNoFormErrors();

        self::assertSame('CHANGED', $this->product->refresh()->sku);
    }

    /**
     * @return Testable<EditProduct>
     */
    private function openPage(): Testable
    {
        return Livewire::test(EditProduct::class, ['record' => $this->product->getKey()]);
    }

    /**
     * @param  Testable<covariant \Livewire\Component>  $component
     * @param  array<string, string>  $expected_options
     */
    private function assertLanguageOptions(Testable $component, array $expected_options): void
    {
        $component->assertFormFieldExists(
            'api_update_languages',
            checkFieldUsing: static fn (CheckboxList $field): bool => $field->getOptions() === $expected_options,
        );
    }

    private function createSecondShop(): int
    {
        $shop_id = Shop::query()->create([
            'name'      => 'Second shop',
            'type'      => 'custom',
            'base_url'  => 'https://second.example.test',
            'is_active' => true,
        ])->id;

        foreach (['EN' => 'English', 'de' => 'German'] as $code => $name) {
            Schema::getConnection()->table('shop_languages')->insert([
                'shop_id'    => $shop_id,
                'code'       => $code,
                'name'       => $name,
                'is_default' => $code === 'EN',
                'is_active'  => true,
            ]);
        }

        ProductShop::query()->create([
            'product_import_batch_id' => ProductImportBatch::query()->create([
                'user_id'     => User::query()->sole()->id,
                'source_type' => ProductImportBatchesSourceTypeEnum::ADMIN_PANEL->value,
                'source_name' => 'second-shop',
                'status'      => ProductImportBatchesStatusEnum::NEW->value,
            ])->id,
            'product_id'          => $this->product->id,
            'shop_id'             => $shop_id,
            'external_product_id' => 444,
        ]);

        return $shop_id;
    }
}
