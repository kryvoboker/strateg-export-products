<?php

declare(strict_types=1);

namespace Tests\Unit\Jobs;

use App\Jobs\Traits\InteractsWithShopApi;
use App\Models\Shops\Shop;
use Illuminate\Http\Client\Request;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use PHPUnit\Framework\Attributes\DataProvider;
use RuntimeException;
use Tests\TestCase;

class InteractsWithShopApiTest extends TestCase
{
    private const string BASE_URL = 'https://shop-api-test.local';

    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('shops');
        Schema::create('shops', function ($table): void {
            $table->id();
            $table->string('type')->nullable();
            $table->string('api_token')->nullable();
            $table->string('part_api_url_login')->nullable();
            $table->json('options')->nullable();
            $table->timestamps();
        });
    }

    public function test_success_with_empty_messages_is_not_an_error_and_keeps_the_token(): void
    {
        Http::fake(['*/export*' => Http::response(['product_id' => 7, 'error' => [], 'warning' => []])]);

        $response = $this->send($this->makeShop(['auth_api_token' => 'stored']));

        self::assertSame(7, $response->json('product_id'));
        Http::assertSentCount(1);
        Http::assertSent(static fn (Request $request): bool => str_contains($request->url(), 'api_token=stored'));
    }

    public function test_missing_token_is_requested_once_and_stored(): void
    {
        Http::fake([
            '*/login'   => Http::response(['api_token' => ' fresh ']),
            '*/export*' => Http::response(['success' => 'ok']),
        ]);
        $shop = $this->makeShop(['api_username' => 'admin']);

        $this->send($shop);

        self::assertSame('fresh', $shop->fresh()?->options['auth_api_token'] ?? null);
        self::assertSame('admin', $shop->fresh()?->options['api_username'] ?? null);
        Http::assertSent(static fn (Request $request): bool => $request->url() === self::BASE_URL . '/login'
            && $request->data() === ['username' => 'admin', 'key' => 'master']);
        Http::assertSent(static fn (Request $request): bool => str_contains($request->url(), 'api_token=fresh'));
    }

    public function test_rejected_token_is_refreshed_and_the_request_repeated(): void
    {
        Http::fake([
            '*/login'   => Http::response(['api_token' => 'fresh']),
            '*/export*' => Http::sequence()->push(['error' => 'Invalid token'])->push(['success' => 'ok']),
        ]);

        $response = $this->send($this->makeShop(['auth_api_token' => 'old']));

        self::assertSame('ok', $response->json('success'));
        Http::assertSentCount(3);
    }

    public function test_product_text_in_a_snapshot_is_not_an_expired_session(): void
    {
        Http::fake(['*/export*' => Http::response(['product_id' => 7, 'snapshot' => '{"name":"Token set, invalid parts, permission denied"}'])]);

        $response = $this->send($this->makeShop(['auth_api_token' => 'stored']));

        self::assertSame(7, $response->json('product_id'));
        Http::assertSentCount(1);
    }

    #[DataProvider('loginResponsesWithoutToken')]
    public function test_login_without_a_usable_token_fails_with_a_clear_message(mixed $login_body): void
    {
        Http::fake(['*/login' => Http::response($login_body)]);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('OpenCart login API did not return api_token');

        $this->send($this->makeShop([]));
    }

    /**
     * @return array<string, array{mixed}>
     */
    public static function loginResponsesWithoutToken(): array
    {
        return [
            'no token'        => [['success' => 'ok']],
            'empty token'     => [['api_token' => '']],
            'token is a list' => [['api_token' => ['x']]],
            'plain text'      => ['welcome'],
        ];
    }

    public function test_open_cart_shop_is_found_by_type_ignoring_case_and_spaces(): void
    {
        config(['app.allowed_projects_types.opencart' => [' OpenCart ', 'ocstore']]);
        $client = $this->client();

        self::assertTrue($client->isOpenCart(new Shop(['type' => 'opencart'])));
        self::assertFalse($client->isOpenCart(new Shop(['type' => 'other'])));

        config(['app.allowed_projects_types.opencart' => 'opencart']);

        self::assertFalse($client->isOpenCart(new Shop(['type' => 'opencart'])));
    }

    public function test_date_time_value_is_normalized(): void
    {
        $client = $this->client();

        self::assertSame('2026-12-23 10:00:00', $client->dateTime(Carbon::parse('2026-12-23 10:00:00')));
        self::assertSame('2026-12-23', $client->dateTime(' 2026-12-23 '));
        self::assertNull($client->dateTime(' '));
        self::assertNull($client->dateTime(null));
    }

    /**
     * @param  array<string, string>  $options
     */
    private function makeShop(array $options): Shop
    {
        $shop = new Shop();
        $shop->forceFill([
            'type'               => 'opencart',
            'api_token'          => 'master',
            'part_api_url_login' => 'login',
            'options'            => $options,
        ])->save();

        return $shop;
    }

    private function send(Shop $shop): Response
    {
        return $this->client()->send($shop, self::BASE_URL);
    }

    private function client(): object
    {
        return new class () {
            use InteractsWithShopApi;

            public function send(Shop $shop, string $base_url): Response
            {
                $request = fn (string $token): Response => $this->shopApiSendOpenCartRequestWithQueryAuthToken($base_url . '/export', $token, ['a' => 1], 5);

                return $this->shopApiSendAuthenticatedOpenCartRequest($shop, $base_url, 5, 'export', $request);
            }

            public function isOpenCart(Shop $shop): bool
            {
                return $this->shopApiIsOpenCartShop($shop);
            }

            public function dateTime(mixed $value): ?string
            {
                return $this->shopApiNormalizeDateTimeValue($value);
            }
        };
    }
}
