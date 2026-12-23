<?php

declare(strict_types=1);

namespace Tests\Feature\Filament;

use App\Filament\Resources\Shops\Shops\Pages\CreateShop;
use App\Filament\Resources\Shops\Shops\Pages\EditShop;
use App\Models\Shops\Shop;
use App\Models\Users\User;
use Filament\Facades\Filament;
use Livewire\Livewire;
use Tests\Concerns\RunsApplicationMigrations;
use Tests\TestCase;

class ShopBackupUrlFieldTest extends TestCase
{
    use RunsApplicationMigrations;

    protected function setUp(): void
    {
        parent::setUp();

        $this->runApplicationMigrations();
        Filament::setCurrentPanel('opa-chirik');

        $this->actingAs(User::query()->create([
            'name'      => 'Shop Editor',
            'email'     => 'shop-editor@example.test',
            'password'  => 'password',
            'is_active' => true,
        ]));
    }

    public function test_the_backup_url_is_saved_when_a_shop_is_created(): void
    {
        Livewire::test(CreateShop::class)
            ->fillForm([
                'name'                      => 'New Shop',
                'type'                      => 'opencart 4',
                'base_url'                  => 'https://new-shop.example.test',
                'part_api_url_backup_prods' => '/index.php?route=api/product/backup',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        self::assertSame('/index.php?route=api/product/backup', Shop::query()->sole()->part_api_url_backup_prods);
    }

    public function test_the_backup_url_is_edited_without_changing_the_options(): void
    {
        $options = ['part_api_url_backup_prods' => '/api/option-backup', 'api_username' => 'api-user'];
        $shop    = Shop::query()->create([
            'name'                      => 'Existing Shop',
            'type'                      => 'opencart 4',
            'base_url'                  => 'https://shop.example.test',
            'part_api_url_backup_prods' => '/api/old-backup',
            'options'                   => $options,
        ]);

        Livewire::test(EditShop::class, ['record' => $shop->getKey()])
            ->assertFormFieldExists('part_api_url_backup_prods')
            ->assertFormSet(['part_api_url_backup_prods' => '/api/old-backup'])
            ->fillForm(['part_api_url_backup_prods' => '/api/new-backup'])
            ->call('save')
            ->assertHasNoFormErrors();

        $shop->refresh();

        self::assertSame('/api/new-backup', $shop->part_api_url_backup_prods);
        self::assertSame($options, $shop->options);
    }
}
