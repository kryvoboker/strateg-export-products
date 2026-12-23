<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Services\Api\Ai\OpenAiTranslatorService;
use App\Services\Api\Telegram\ApiTelegramMessageService;
use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use Illuminate\Http\Client\StrayRequestException;
use Longman\TelegramBot\Request as TelegramRequest;
use Longman\TelegramBot\Telegram;
use OpenAI;
use OpenAI\Client as OpenAiClient;
use Revolution\Google\Client\GoogleApiClient;
use Revolution\Google\Sheets\Facades\Sheets;
use RuntimeException;
use Tests\TestCase;

final class SdkClientGuardTest extends TestCase
{
    public function test_unfaked_open_ai_call_is_blocked(): void
    {
        $this->expectException(StrayRequestException::class);
        $this->expectExceptionMessage('api.openai.com/v1/chat/completions');

        $this->app->make(OpenAiClient::class)->chat()->create(['model' => 'test', 'messages' => []]);
    }

    /**
     * The service retries and wraps every error, so the blocked address must survive in its message.
     */
    public function test_unfaked_translation_reports_the_blocked_address(): void
    {
        config(['open-ai.api_max_retries' => 1, 'open-ai.api_max_calls' => 10]);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('api.openai.com/v1/chat/completions');

        $this->app->make(OpenAiTranslatorService::class)->translate('text');
    }

    public function test_unfaked_google_sheets_call_is_blocked(): void
    {
        $this->expectException(StrayRequestException::class);
        $this->expectExceptionMessage('sheets.googleapis.com/v4/spreadsheets/test-id');

        Sheets::spreadsheet('test-id')->sheetList();
    }

    /**
     * The dev container enables the service account; it must not be used or looked up in a test.
     */
    public function test_google_sheets_call_is_blocked_with_the_service_account_enabled(): void
    {
        config(['google.service.enable' => true, 'google.service.file' => '']);
        $this->app->forgetInstance(GoogleApiClient::class);

        $this->expectException(StrayRequestException::class);
        $this->expectExceptionMessage('sheets.googleapis.com/v4/spreadsheets/test-id');

        Sheets::spreadsheet('test-id')->sheetList();
    }

    public function test_unfaked_telegram_call_is_blocked(): void
    {
        new Telegram('123456:test-token', 'test_bot');

        $this->expectException(StrayRequestException::class);
        $this->expectExceptionMessage('https://api.telegram.org/bot***/sendMessage');

        (new ApiTelegramMessageService())->sendMessage(1, ['text' => 'text']);
    }

    public function test_a_test_can_replace_the_blocked_clients_with_fakes(): void
    {
        new Telegram('123456:test-token', 'test_bot');
        TelegramRequest::setClient($this->fakeHttpClient('{"ok":true,"result":true}'));

        $this->app->instance(
            OpenAiClient::class,
            OpenAI::factory()->withApiKey('test')->withHttpClient($this->fakeHttpClient(
                '{"id":"1","object":"chat.completion","created":1,"model":"test","choices":[{"index":0,"message":{"role":"assistant","content":"переклад"},"finish_reason":"stop"}]}',
            ))->make(),
        );
        config(['open-ai.api_max_retries' => 1, 'open-ai.api_max_calls' => 10]);

        self::assertTrue((new ApiTelegramMessageService())->deleteMessage(1, 2)->isOk());
        self::assertSame('переклад', $this->app->make(OpenAiTranslatorService::class)->translate('text'));
    }

    private function fakeHttpClient(string $body): GuzzleClient
    {
        return new GuzzleClient([
            'base_uri' => 'https://fake.test',
            'handler'  => HandlerStack::create(new MockHandler([
                new Response(200, ['Content-Type' => 'application/json'], $body),
            ])),
        ]);
    }
}
