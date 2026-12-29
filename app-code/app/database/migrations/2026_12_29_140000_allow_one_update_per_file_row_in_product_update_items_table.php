<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class () extends Migration {
    /**
     * An update file can name one product in several rows, and each row has its own update. Updates without a file row
     * keep the limit of one per batch, product and shop.
     */
    public function up(): void
    {
        $this->replaceIndex(
            'product_update_items_unique_update_scope',
            'product_update_items_unique_update_row',
            ", COALESCE((payload->>'prepared_item_id')::bigint, 0)",
        );
    }

    /**
     * Fails when a product already has updates of several rows in one batch: which of them to keep is not a choice for a
     * rollback.
     */
    public function down(): void
    {
        $this->replaceIndex(
            'product_update_items_unique_update_row',
            'product_update_items_unique_update_scope',
            '',
        );
    }

    private function replaceIndex(string $old_index, string $new_index, string $row_column): void
    {
        if (DB::getDriverName() !== 'pgsql') {
            return;
        }

        $table_name = DB::getTablePrefix() . 'product_update_items';

        DB::statement("
            CREATE UNIQUE INDEX {$new_index}
            ON {$table_name} (
                product_update_batch_id,
                product_id,
                ((payload->>'shop_id')::bigint)
                {$row_column}
            )
            WHERE (payload->>'operation') = 'update'
        ");
        DB::statement("DROP INDEX IF EXISTS {$old_index}");
    }
};
