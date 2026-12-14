<?php

declare(strict_types=1);

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Http;

abstract class TestCase extends BaseTestCase
{
    /**
     * Settings that keep a test inside its own process (ADR 0006).
     *
     * @var array<string, string>
     */
    private const array ISOLATED_SETTINGS = [
        'database.default'                     => 'sqlite',
        'database.connections.sqlite.database' => ':memory:',
        'cache.default'                        => 'array',
        'session.driver'                       => 'array',
        'queue.default'                        => 'sync',
        'mail.default'                         => 'array',
    ];

    protected function setUp(): void
    {
        parent::setUp();

        if (! $this->requiresLiveServices()) {
            Http::preventStrayRequests();
        }
    }

    /**
     * Laravel runs RefreshDatabase and the other database traits here, inside parent::setUp(),
     * so the guard must run first.
     *
     * @return array<array-key, mixed>
     */
    protected function setUpTraits()
    {
        if (! $this->requiresLiveServices()) {
            $problems = $this->isolationProblems();

            if ($problems !== []) {
                self::fail("Test environment is not isolated; refusing to run:\n- " . implode("\n- ", $problems));
            }
        }

        return parent::setUpTraits();
    }

    /**
     * Only a live test that its own gate protects may return true.
     */
    protected function requiresLiveServices(): bool
    {
        return false;
    }

    /**
     * @return list<string>
     */
    protected function isolationProblems(): array
    {
        $problems = [];

        foreach (self::ISOLATED_SETTINGS as $key => $expected) {
            $actual = config($key);

            if ($actual !== $expected) {
                $problems[] = sprintf('%s is %s, expected %s', $key, var_export($actual, true), var_export($expected, true));
            }
        }

        return $problems;
    }
}
