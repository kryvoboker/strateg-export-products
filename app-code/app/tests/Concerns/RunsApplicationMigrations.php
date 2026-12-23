<?php

declare(strict_types=1);

namespace Tests\Concerns;

trait RunsApplicationMigrations
{
    /**
     * Real migrations, so columns and defaults match the application. The JSONB indexes need PostgreSQL.
     */
    private function runApplicationMigrations(): void
    {
        foreach (glob(database_path('migrations/*.php')) ?: [] as $migration_path) {
            if (str_contains($migration_path, '_jsonb_indexes_')) {
                continue;
            }

            $migration = require $migration_path;

            self::assertIsObject($migration);
            self::assertTrue(method_exists($migration, 'up'));

            $migration->up();
        }
    }
}
