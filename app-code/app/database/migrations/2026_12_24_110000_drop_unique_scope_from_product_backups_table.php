<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    /**
     * A product keeps several backups per shop; ProductBackups removes the oldest above the configured limit.
     */
    public function up(): void
    {
        Schema::table('product_backups', function (Blueprint $table): void {
            $table->dropUnique('product_backups_unique_scope');
        });
    }

    /**
     * Fails when a product already has several backups in one scope: which of them to keep is not a choice for a rollback.
     */
    public function down(): void
    {
        Schema::table('product_backups', function (Blueprint $table): void {
            $table->unique([
                'backupable_type',
                'backupable_id',
                'backup_source',
                'backup_kind',
                'shop_id',
            ], 'product_backups_unique_scope');
        });
    }
};
