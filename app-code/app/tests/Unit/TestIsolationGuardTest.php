<?php

declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\AssertionFailedError;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

final class TestIsolationGuardTest extends TestCase
{
    /**
     * @var array<string, string>
     */
    private const array ISOLATED_CONFIG = [
        'database.default'                     => 'sqlite',
        'database.connections.sqlite.database' => ':memory:',
        'cache.default'                        => 'array',
        'session.driver'                       => 'array',
        'queue.default'                        => 'sync',
        'mail.default'                         => 'array',
    ];

    public function test_isolated_config_has_no_problems(): void
    {
        config(self::ISOLATED_CONFIG);

        self::assertSame([], $this->isolationProblems());
    }

    #[DataProvider('nonIsolatedSettings')]
    public function test_non_isolated_setting_is_reported_by_name(string $key, string $value): void
    {
        config(self::ISOLATED_CONFIG);
        config([$key => $value]);

        $problems = $this->isolationProblems();

        self::assertCount(1, $problems);
        self::assertStringContainsString($key, $problems[0]);
        self::assertStringContainsString($value, $problems[0]);
    }

    /**
     * Laravel runs RefreshDatabase and the other database traits inside setUpTraits(),
     * so the guard must stop the test there, before any trait can touch a database.
     */
    public function test_guard_stops_before_database_traits_run(): void
    {
        config(self::ISOLATED_CONFIG);
        config(['database.default' => 'pgsql']);

        $this->expectException(AssertionFailedError::class);
        $this->expectExceptionMessage('database.default');

        $this->setUpTraits();
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function nonIsolatedSettings(): array
    {
        return [
            'default database connection' => ['database.default', 'pgsql'],
            'sqlite database path'        => ['database.connections.sqlite.database', '/tmp/shared.sqlite'],
            'cache store'                 => ['cache.default', 'redis'],
            'session driver'              => ['session.driver', 'database'],
            'queue connection'            => ['queue.default', 'database'],
            'mailer'                      => ['mail.default', 'smtp'],
        ];
    }
}
