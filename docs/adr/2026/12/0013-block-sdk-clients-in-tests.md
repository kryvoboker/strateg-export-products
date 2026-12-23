[Back to ADR index](../../README.md) · [Documentation index](../../../README.md)

# 0013. Block SDK Clients in Tests

- **Date:** 2026-12-23
- **Status:** Accepted
- **Extends:** [ADR 0006](0006-isolated-phpunit-environment.md)
- **Related work:** Beads `strateg-export-products-6vt.7` (epic `strateg-export-products-6vt`)

## Context

`Http::preventStrayRequests()` (ADR 0006) sees only the Laravel HTTP client. The OpenAI, Google Sheets and Telegram SDKs each create their own Guzzle client, so an unfaked call in a test left the process. The dev container has the Google service account enabled, so such a call could reach Google with real credentials.

## Decision

`Tests\TestCase::setUp()` gives each SDK a Guzzle client whose handler sends nothing and throws Laravel's `StrayRequestException` with the address:

- **OpenAI:** the container binding of `OpenAI\Client` is replaced, with a dummy key.
- **Google:** the binding of `GoogleApiClient` is replaced and built without the service account settings. With them, the Google library looks for credentials and the metadata server through a client of its own.
- **Telegram:** `Longman\TelegramBot\Request::setClient()`; the library keeps a client that is already set.

The message leaves out the query string and the Telegram bot token. Runtime code is unchanged. The live shop test (`requiresLiveServices()`) is exempt, as in ADR 0006.

## Alternatives Considered

- **Route the SDKs through the Laravel HTTP client in application code:** `Http::fake()` would then cover them, but runtime behavior changes for the sake of tests. Rejected.
- **Blank keys in `phpunit.xml`:** the calls still go out, only without valid credentials. Rejected.
- **Run tests without a network:** also blocks everything else, but depends on how the tests are started. Rejected as the only guard.

## Consequences

- A test fakes an SDK by binding or setting its own client after `parent::setUp()`.
- Code that catches every exception can hide a blocked call, as with `preventStrayRequests()`; the request is still not sent. `OpenAiTranslatorService` retries first and keeps the address in its final message.
- Not covered: the `file_get_contents()` downloads in `ApiTelegramMessageService` (reached only after a faked `getFile`), and log channels that send over the network, such as `monolog_telegram_bot`, if `LOG_STACK` names one. The dev stack logs to `daily`.

## See Also

- [Testing](../../../testing.md) — how to run and isolate tests.
