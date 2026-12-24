<?php

declare(strict_types=1);

namespace Tests\Feature\Models;

use App\Models\Products\Product;
use App\Models\Products\ProductBackups;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/**
 * Uses the real migrations: a table written by hand in a test does not show what the database refuses.
 */
class ProductBackupsMigrationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('product_backups');
        Schema::dropIfExists('shops');
        Schema::create('shops', static function (Blueprint $table): void {
            $table->id();
        });

        $files = glob(database_path('migrations/*product_backups*.php'));
        self::assertIsArray($files);
        self::assertNotSame([], $files);

        foreach ($files as $file) {
            $migration = require $file;
            self::assertIsObject($migration);
            self::assertTrue(method_exists($migration, 'up'));
            $migration->up();
        }
    }

    public function test_a_product_keeps_several_backups_of_one_shop(): void
    {
        $shop_id = Schema::getConnection()->table('shops')->insertGetId([]);

        $first  = ProductBackups::createUsingBackupForProduct(7, ['number' => 1], $shop_id, '555');
        $second = ProductBackups::createUsingBackupForProduct(7, ['number' => 2], $shop_id, '555');

        self::assertSame(2, ProductBackups::query()->where('backupable_type', Product::class)->where('backupable_id', 7)->count());
        self::assertSame(
            (int) $second->id,
            (int) ProductBackups::getLatestUnusedExternalSnapshotForProductShop(7, $shop_id, 555)?->id,
        );

        $second->markAsUsed();
        self::assertSame(
            (int) $first->id,
            (int) ProductBackups::getLatestUnusedExternalSnapshotForProductShop(7, $shop_id, 555)?->id,
        );
    }
}
