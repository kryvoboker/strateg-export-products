<?php

declare(strict_types=1);

namespace Tests\Unit\Models;

use App\Models\Users\User;
use Database\Factories\Users\UserFactory;
use Database\Seeders\DatabaseSeeder;
use Filament\Facades\Filament;
use Tests\TestCase;

class UserFactoryTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Real migrations, so the is_active default matches the application.
        foreach ([
            '0001_01_01_000000_create_users_table',
            '2025_12_04_124023_add_lastname_telephone_avatar_is_active_fields_to_users_table',
        ] as $migration) {
            $instance = require database_path("migrations/{$migration}.php");

            self::assertIsObject($instance);
            self::assertTrue(method_exists($instance, 'up'));

            $instance->up();
        }
    }

    public function test_factory_creates_an_active_user_with_panel_access(): void
    {
        $user = User::factory()->create();

        self::assertTrue($user->canAccessPanel(Filament::getDefaultPanel()));
        $this->assertDatabaseHas('users', ['id' => $user->getKey(), 'is_active' => true]);
    }

    public function test_inactive_state_creates_a_user_without_panel_access(): void
    {
        $user = User::factory()->inactive()->create();

        self::assertFalse($user->canAccessPanel(Filament::getDefaultPanel()));
        $this->assertDatabaseHas('users', ['id' => $user->getKey(), 'is_active' => false]);
    }

    public function test_factory_class_resolves_the_user_model(): void
    {
        self::assertSame(User::class, UserFactory::new()->modelName());
    }

    public function test_database_seeder_creates_no_user_with_a_known_password(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('users', 0);
    }
}
