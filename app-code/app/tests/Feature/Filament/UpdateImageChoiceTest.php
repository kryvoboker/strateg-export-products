<?php

declare(strict_types=1);

namespace Tests\Feature\Filament;

use App\Filament\Resources\Catalog\Products\Pages\EditProduct;
use App\Filament\Resources\Catalog\Products\Pages\ListProducts;
use App\Models\Products\Updates\ProductUpdateItem;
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

class UpdateImageChoiceTest extends TestCase
{
    use PreparesProductUpdates;
    use RunsApplicationMigrations;

    protected function setUp(): void
    {
        parent::setUp();

        $this->runApplicationMigrations();
        Filament::setCurrentPanel('opa-chirik');
        Queue::fake();

        $this->createProductInShop(['uk' => true]);
        $this->addDescriptions(['uk' => 'Назва']);
        $this->addImages('a.jpg', 'dir/b.jpg');
        $this->actingAs(User::query()->sole());
    }

    public function test_the_page_offers_the_images_of_the_form_and_selects_none(): void
    {
        $page = $this->openPage()->assertSchemaStateSet(['api_update_images' => []]);
        $this->assertImageOptions($page, ['a.jpg' => 'a.jpg', 'dir/b.jpg' => 'dir/b.jpg']);

        $page->set('data.images', [
            ['image' => 'a.jpg', 'sort_order' => 1],
            ['image' => ' new.jpg ', 'sort_order' => 2],
            ['image' => '', 'sort_order' => 3],
            ['image' => 'a.jpg', 'sort_order' => 4],
        ]);
        $this->assertImageOptions($page, ['a.jpg' => 'a.jpg', 'new.jpg' => 'new.jpg']);
    }

    public function test_a_chosen_image_that_left_the_form_stays_visible_so_that_it_can_be_unselected(): void
    {
        $page = $this->openPage()
            ->set('data.api_update_images', ['a.jpg'])
            ->set('data.images', [['image' => 'new.jpg', 'sort_order' => 1]]);

        $this->assertImageOptions($page, [
            'new.jpg' => 'new.jpg',
            'a.jpg'   => __('admin/products/products.api_update.images.missing_option', ['image' => 'a.jpg']),
        ]);
    }

    public function test_a_product_without_images_and_the_catalog_have_no_choice(): void
    {
        $this->openPage()->set('data.images', [])->assertSchemaComponentHidden('api_update_images');

        Livewire::test(ListProducts::class)
            ->mountAction(TestAction::make('updateProductToShops')->table($this->product))
            ->assertFormFieldDoesNotExist('api_update_images');
        Livewire::test(ListProducts::class)
            ->selectTableRecords([$this->product])
            ->mountAction(TestAction::make('updateProductsToShops')->table()->bulk())
            ->assertFormFieldDoesNotExist('api_update_images');
    }

    /**
     * @param  list<string>  $paths
     * @param  array<string, array<string, string>>  $modes
     * @param  array<string, mixed>  $expected_scope
     */
    #[DataProvider('choiceProvider')]
    public function test_the_choice_is_stored_with_the_update(array $paths, array $modes, array $expected_scope): void
    {
        $this->openPage()
            ->set('data.api_update_modes', $modes)
            ->set('data.api_update_images', $paths)
            ->call('saveAndQueueProductUpdateViaApi')
            ->assertHasNoFormErrors();

        self::assertSame($expected_scope, ProductUpdateItem::query()->sole()->getPayloadValue('update_scope'));
        self::assertSame([['a.jpg', 1], ['dir/b.jpg', 2]], $this->localImages());
    }

    /**
     * @return iterable<string, array{list<string>, array<string, array<string, string>>, array<string, mixed>}>
     */
    public static function choiceProvider(): iterable
    {
        $one = ['mode' => 'replace', 'touched_rows' => ['Image' => ['dir/b.jpg']]];

        yield 'update' => [['dir/b.jpg'], ['image' => ['image' => 'update', 'sort_order' => 'update']], $one];
        yield 'order only' => [['dir/b.jpg'], ['image' => ['sort_order' => 'update']], $one];
        yield 'delete' => [['dir/b.jpg'], ['image' => ['image' => 'delete']], $one];
        yield 'nothing chosen' => [[], ['image' => ['image' => 'update']], ['mode' => 'replace']];
        yield 'the image fields are skipped' => [['gone.jpg'], ['image' => ['image' => 'skip'], 'product' => ['price' => 'update']], ['mode' => 'replace']];
    }

    public function test_languages_and_images_are_stored_together(): void
    {
        $this->createSecondLanguage();

        $this->openPage()
            ->set('data.api_update_modes', ['description' => ['name' => 'update'], 'image' => ['image' => 'update']])
            ->set('data.api_update_languages', ['uk'])
            ->set('data.api_update_images', ['a.jpg'])
            ->call('saveAndQueueProductUpdateViaApi')
            ->assertHasNoFormErrors();

        self::assertEquals(
            ['Description' => ['uk'], 'Image' => ['a.jpg']],
            ProductUpdateItem::query()->sole()->getPayloadValue('update_scope.touched_rows'),
        );
    }

    public function test_a_renamed_image_is_saved_but_not_sent(): void
    {
        $this->openPage()
            ->set('data.api_update_modes', ['image' => ['image' => 'update']])
            ->set('data.api_update_images', ['a.jpg', 'dir/b.jpg'])
            ->set('data.images', [['image' => 'a.jpg', 'sort_order' => 1], ['image' => 'new.jpg', 'sort_order' => 2]])
            ->call('saveAndQueueProductUpdateViaApi')
            ->assertNotified(__('admin/products/products.messages.update_images_missing', ['images' => 'dir/b.jpg']));

        self::assertSame([['a.jpg', 1], ['new.jpg', 2]], $this->localImages());
        self::assertSame(0, ProductUpdateItem::query()->count());
        Queue::assertNothingPushed();
    }

    public function test_a_choice_that_left_the_form_does_not_stop_an_ordinary_save(): void
    {
        $this->openPage()
            ->set('data.api_update_images', ['gone.jpg'])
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
    private function assertImageOptions(Testable $component, array $expected_options): void
    {
        $component->assertFormFieldExists(
            'api_update_images',
            checkFieldUsing: static fn (CheckboxList $field): bool => $field->getOptions() === $expected_options,
        );
    }

    private function createSecondLanguage(): void
    {
        Schema::getConnection()->table('shop_languages')->insert([
            'shop_id'    => $this->shop_id,
            'code'       => 'en',
            'name'       => 'English',
            'is_default' => false,
            'is_active'  => true,
        ]);
    }
}
