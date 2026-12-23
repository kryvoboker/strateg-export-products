<?php

declare(strict_types=1);

namespace Tests\Unit\Providers;

use App\Providers\AppServiceProvider;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use OpenAI\Client;
use RuntimeException;
use Tests\TestCase;

class AppServiceProviderTest extends TestCase
{
    public function test_storage_and_public_paths_are_moved_when_configured(): void
    {
        config(['filesystems.new_storage_path' => '/new/storage', 'filesystems.new_public_path' => '/new/public']);

        $provider = new AppServiceProvider($this->app);
        $provider->register();
        $provider->boot();

        self::assertSame('/new/storage/framework/views', config('view.compiled'));
        self::assertSame('/new/storage/debugbar', config('debugbar.storage.path'));
        self::assertSame('/new/storage/logs/laravel.log', config('logging.channels.single.path'));
        self::assertSame('/new/storage/logs/laravel.log', config('logging.channels.daily.path'));
        self::assertSame('/new/storage/logs/laravel.log', config('logging.channels.stack.path'));
        self::assertSame(['/new/public/storage' => '/new/storage/app/public'], config('filesystems.links'));
    }

    public function test_paths_stay_when_nothing_is_configured(): void
    {
        config([
            'filesystems.new_storage_path' => null,
            'filesystems.new_public_path'  => null,
            'view.compiled'                => 'views',
            'filesystems.links'            => ['a' => 'b'],
        ]);

        $provider = new AppServiceProvider($this->app);
        $provider->register();
        $provider->boot();

        self::assertSame('views', config('view.compiled'));
        self::assertSame(['a' => 'b'], config('filesystems.links'));
    }

    public function test_open_ai_client_needs_an_api_key(): void
    {
        config(['open-ai.api_key' => null]);
        (new AppServiceProvider($this->app))->register();

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('OpenAI API key is not configured');

        $this->app->make(Client::class);
    }

    public function test_local_query_listener_accepts_every_binding_type(): void
    {
        $this->app->detectEnvironment(static fn (): string => 'local');
        config(['app.debug' => true]);
        (new AppServiceProvider($this->app))->boot();

        $row = DB::selectOne(
            'select ? as a, ? as b, ? as c, ? as d, ? as e, ? as f',
            ["it's", 5, 1.5, true, null, now()],
        );
        DB::select('select ? as a', [Str::of('stringable')]);

        self::assertSame("it's", $row->a);
    }
}
