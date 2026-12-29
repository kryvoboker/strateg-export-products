<?php

declare(strict_types=1);

namespace Tests\Feature\Jobs;

use App\Enums\Product\Update\ProductUpdateItemsStatusEnum;
use Illuminate\Support\Facades\Http;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Concerns\PreparesProductUpdates;
use Tests\Concerns\RunsApplicationMigrations;
use Tests\TestCase;

class ProductUpdateItemLanguagesTest extends TestCase
{
    use PreparesProductUpdates;
    use RunsApplicationMigrations;

    private const array SET = ['action' => 'set', 'value' => null];

    private const array DELETE = ['action' => 'delete', 'value' => null];

    protected function setUp(): void
    {
        parent::setUp();

        $this->runApplicationMigrations();
        Http::preventStrayRequests();
        $this->fakeShop();
        $this->createProductInShop(['uk' => true, 'en' => true, 'pl' => false]);
    }

    /**
     * @param  list<string>|null  $codes
     * @param  array<string, string>  $expected_names
     */
    #[DataProvider('sentLanguageProvider')]
    public function test_the_request_holds_only_the_chosen_languages(string $mode, ?array $codes, array $expected_names): void
    {
        $this->addDescriptions(['uk' => 'Назва', 'en' => 'Name']);
        $touched_rows = $codes === null ? [] : ['touched_rows' => ['Description' => $codes]];

        $item = $this->sendFields(['Description' => ['name' => self::SET]], ['mode' => $mode, ...$touched_rows]);

        self::assertNull($item->error_message);
        $update = $this->sentUpdates()[0];
        self::assertSame($expected_names, array_column(array_value($update['descriptions']), 'name', 'shop_language_code'));
        self::assertArrayNotHasKey('update_scopes', $update);
    }

    /**
     * @return iterable<string, array{string, list<string>|null, array<string, string>}>
     */
    public static function sentLanguageProvider(): iterable
    {
        $all = ['uk' => 'Назва', 'en' => 'Name'];

        yield 'an item without a choice' => ['replace', null, $all];
        yield 'a file row without a choice' => ['rows', null, $all];
        yield 'all languages' => ['replace', ['en', 'uk'], $all];
        yield 'one language' => ['replace', ['en'], ['en' => 'Name']];
        yield 'one language of a file row' => ['rows', ['uk'], ['uk' => 'Назва']];
        yield 'one more language that the shop does not have' => ['replace', ['EN', 'de'], ['en' => 'Name']];
    }

    public function test_deleting_a_text_in_one_language_sends_an_empty_text(): void
    {
        $this->addDescriptions(['uk' => 'Назва', 'en' => 'Name']);

        $this->sendFields(
            ['Description' => ['name' => self::SET, 'meta_title' => self::DELETE]],
            ['mode' => 'replace', 'touched_rows' => ['Description' => ['en']]],
        );

        $update = $this->sentUpdates()[0];
        self::assertSame(['Name' => ''], array_column(array_value($update['descriptions']), 'meta_title', 'name'));
        self::assertSame('set', data_get($update, 'update_directives.Description.name.action'));
        self::assertSame('set', data_get($update, 'update_directives.Description.meta_title.action'));
    }

    public function test_deleting_a_text_in_all_languages_stays_a_delete(): void
    {
        $this->addDescriptions(['uk' => 'Назва', 'en' => 'Name']);

        $this->sendFields(['Description' => ['meta_title' => self::DELETE]], ['mode' => 'replace', 'touched_rows' => ['Description' => ['uk', 'en']]]);

        self::assertSame('delete', data_get($this->sentUpdates()[0], 'update_directives.Description.meta_title.action'));
    }

    public function test_the_choice_does_not_matter_when_no_text_is_updated(): void
    {
        $this->addDescriptions(['uk' => 'Назва', 'en' => 'Name']);

        $item = $this->sendFields(['Product' => ['price' => self::SET]], ['mode' => 'replace', 'touched_rows' => ['Description' => ['de']]]);

        self::assertNull($item->error_message);
        self::assertCount(2, array_value($this->sentUpdates()[0]['descriptions']));
    }

    /**
     * @param  array<string, array{action: string, value: null}>  $fields
     * @param  list<string>  $codes
     */
    #[DataProvider('failedChoiceProvider')]
    public function test_an_unusable_choice_sends_nothing_not_even_the_backup_request(array $fields, array $codes, string $expected_error): void
    {
        $this->addDescriptions(['uk' => 'Назва']);

        $item = $this->sendFields(['Description' => $fields], ['mode' => 'replace', 'touched_rows' => ['Description' => $codes]]);

        self::assertSame(ProductUpdateItemsStatusEnum::FAILED->value, $item->status);
        self::assertStringContainsString($expected_error, (string) $item->error_message);
        Http::assertNothingSent();
    }

    /**
     * @return iterable<string, array{array<string, array{action: string, value: null}>, list<string>, string}>
     */
    public static function failedChoiceProvider(): iterable
    {
        yield 'no common language' => [['name' => self::SET], ['de', 'pl'], 'de, pl'];
        yield 'an empty choice' => [['name' => self::SET], [], 'no active language'];
        yield 'no local text' => [['name' => self::SET], ['en'], 'no text'];
        yield 'deleted name' => [['name' => self::DELETE], ['uk'], 'name'];
    }
}
