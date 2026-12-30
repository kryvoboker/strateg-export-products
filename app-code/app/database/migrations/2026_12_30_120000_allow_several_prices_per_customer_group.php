<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    private const array TABLES = ['product_discounts', 'product_specials'];

    /**
     * A customer group can have several prices (by quantity, priority and period), and a price without an end date has no time limit.
     */
    public function up(): void
    {
        foreach (self::TABLES as $table_name) {
            Schema::table($table_name, function (Blueprint $table): void {
                $table->dropUnique(['product_id', 'user_group_id']);
            });

            Schema::table($table_name, function (Blueprint $table): void {
                $table->index(['product_id', 'user_group_id']);
                $table->timestamp('date_start')->nullable()->change();
                $table->timestamp('date_end')->nullable()->change();
            });
        }
    }

    /**
     * Refuses while a table has prices that the old schema cannot hold: which of them to keep is not a choice for a rollback.
     */
    public function down(): void
    {
        foreach (self::TABLES as $table_name) {
            $this->assertOldSchemaFits($table_name);
        }

        foreach (self::TABLES as $table_name) {
            Schema::table($table_name, function (Blueprint $table): void {
                $table->dropIndex(['product_id', 'user_group_id']);
            });

            Schema::table($table_name, function (Blueprint $table): void {
                $table->timestamp('date_start')->nullable(false)->change();
                $table->timestamp('date_end')->nullable(false)->change();
                $table->unique(['product_id', 'user_group_id']);
            });
        }
    }

    private function assertOldSchemaFits(string $table_name): void
    {
        $repeated_groups = DB::table($table_name)
            ->select('product_id', 'user_group_id')
            ->groupBy('product_id', 'user_group_id')
            ->havingRaw('COUNT(*) > 1');
        $groups              = DB::query()->fromSub($repeated_groups, 'repeated_groups')->count();
        $prices_without_date = DB::table($table_name)->whereNull('date_start')->orWhereNull('date_end')->count();

        if ($groups > 0 || $prices_without_date > 0) {
            throw new RuntimeException(sprintf(
                'The table "%s" cannot get its old schema: %d customer groups have several prices, %d prices have no start or end date. Nothing was changed.',
                $table_name,
                $groups,
                $prices_without_date,
            ));
        }
    }
};
