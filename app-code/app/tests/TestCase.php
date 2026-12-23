<?php

declare(strict_types=1);

namespace Tests;

use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\HandlerStack;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Http\Client\StrayRequestException;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Http;
use Longman\TelegramBot\Request as TelegramRequest;
use OpenAI;
use OpenAI\Client as OpenAiClient;
use Psr\Http\Message\RequestInterface;
use Revolution\Google\Client\GoogleApiClient;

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
            $this->preventStraySdkRequests();
        }
    }

    /**
     * SDK clients bring their own Guzzle client, which Http::preventStrayRequests() does not see (ADR 0013).
     * A test that needs one of them binds or sets its own fake after parent::setUp().
     */
    private function preventStraySdkRequests(): void
    {
        $this->app->singleton(
            OpenAiClient::class,
            fn (): OpenAiClient => OpenAI::factory()->withApiKey('test')->withHttpClient($this->blockedHttpClient())->make(),
        );

        // Without the service account: its credentials would look for the Google metadata server through another client.
        $this->app->scoped(GoogleApiClient::class, function (): GoogleApiClient {
            $google = new GoogleApiClient(Arr::except((array) config('google'), 'service'));
            $google->getClient()->setHttpClient($this->blockedHttpClient());

            return $google;
        });

        TelegramRequest::setClient($this->blockedHttpClient('https://api.telegram.org'));
    }

    private function blockedHttpClient(string $base_uri = ''): GuzzleClient
    {
        return new GuzzleClient([
            'base_uri' => $base_uri,
            'handler'  => HandlerStack::create(static function (RequestInterface $request): never {
                // Google puts its API key in the query, Telegram its bot token in the path.
                $url = (string) $request->getUri()->withQuery('');

                throw new StrayRequestException((string) preg_replace('~/bot[^/]+~', '/bot***', $url));
            }),
        ]);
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
