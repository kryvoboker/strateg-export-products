<?php

declare(strict_types=1);

namespace Tests\Feature\Jobs;

use App\Enums\Product\Update\ProductUpdateItemsStatusEnum;
use App\Models\Products\ProductDescription;
use App\Models\Products\ProductShop;
use App\Models\Products\Updates\ProductUpdateItem;
use App\Models\Shops\Shop;
use App\Models\Shops\ShopLanguage;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Concerns\PreparesProductUpdates;
use Tests\Concerns\RunsApplicationMigrations;
use Tests\TestCase;

class ProductUpdateFileLanguagesTest extends TestCase
{
    use PreparesProductUpdates;
    use RunsApplicationMigrations;

    protected function setUp(): void
    {
        parent::setUp();

        $this->runApplicationMigrations();
        Queue::fake();
        Http::preventStrayRequests();
    }

    /**
     * @param  array<string, bool>  $languages
     * @param  array<string, string>  $row
     * @param  array<string, string|null>  $expected_names
     * @param  list<string>|null  $expected_codes
     */
    #[DataProvider('changedLanguageProvider')]
    public function test_a_row_changes_the_named_or_the_default_language(array $languages, array $row, array $expected_names, ?array $expected_codes): void
    {
        $this->createProductInShop($languages);
        $this->addDescriptions(['' => 'None', ...array_fill_keys(array_keys($languages), 'Old')]);

        $item = $this->prepareFile(['Description' => $row])[0];

        self::assertNull($item->error_message);
        self::assertSame($expected_names, $this->localNames());
        self::assertSame($expected_codes, $item->getPayloadValue('touched_rows.Description'));
    }

    /**
     * @return iterable<string, array{array<string, bool>, array<string, string>, array<string, string|null>, list<string>|null}>
     */
    public static function changedLanguageProvider(): iterable
    {
        $languages = ['uk' => true, 'en' => true];

        yield 'named language' => [$languages, ['Name' => 'New', 'Language Code' => 'EN'], ['' => 'None', 'uk' => 'Old', 'en' => 'New'], ['en']];
        yield 'no code: default' => [$languages, ['Name' => 'New', 'Language Code' => ''], ['' => 'None', 'uk' => 'New', 'en' => 'Old'], ['uk']];
        yield 'no column: default' => [$languages, ['Name' => 'New'], ['' => 'None', 'uk' => 'New', 'en' => 'Old'], ['uk']];
        yield 'a code without a text' => [$languages, ['Name' => '', 'Language Code' => 'en'], ['' => 'None', 'uk' => 'Old', 'en' => 'Old'], null];
        yield 'no shop languages: all texts' => [[], ['Name' => 'New'], ['' => 'New'], null];
        yield 'the only language can lose its name' => [['uk' => true, 'en' => false], ['Name' => 'x'], ['' => 'None', 'uk' => null, 'en' => 'Old'], ['uk']];
    }

    /**
     * @param  array<string, bool>  $languages
     * @param  array<string, string>  $row
     */
    #[DataProvider('failedLanguageProvider')]
    public function test_a_row_with_an_unusable_language_fails_and_changes_nothing(array $languages, array $row, string $expected_error): void
    {
        $this->createProductInShop($languages);
        $this->addDescriptions(['' => 'None', ...array_fill_keys(array_keys($languages), 'Old')]);
        $names = $this->localNames();

        $item = $this->prepareFile(['Description' => $row])[0];

        self::assertSame(ProductUpdateItemsStatusEnum::FAILED->value, $item->status);
        self::assertStringContainsString($expected_error, (string) $item->error_message);
        self::assertSame($names, $this->localNames());
    }

    /**
     * @return iterable<string, array{array<string, bool>, array<string, string>, string}>
     */
    public static function failedLanguageProvider(): iterable
    {
        $languages = ['uk' => true, 'en' => true, 'pl' => false];

        yield 'unknown code' => [$languages, ['Name' => 'New', 'Language Code' => 'de'], '"de"'];
        yield 'unknown code without a text' => [$languages, ['Language Code' => 'de'], '"de"'];
        yield 'inactive language' => [$languages, ['Name' => 'New', 'Language Code' => 'pl'], '"pl"'];
        yield 'an x as the code' => [$languages, ['Name' => 'New', 'Language Code' => 'x'], '"x"'];
        yield 'shop without languages' => [[], ['Name' => 'New', 'Language Code' => 'en'], '"en"'];
        yield 'no active default language' => [['uk' => false, 'en' => true], ['Name' => 'New'], 'default language'];
        yield 'deleted name with another language' => [$languages, ['Name' => 'x', 'Language Code' => 'en'], 'name'];
    }

    public function test_a_product_without_a_shop_takes_no_language_code(): void
    {
        $this->createProductInShop(['uk' => true, 'en' => true]);
        $this->addDescriptions(['uk' => 'Old', 'en' => 'Old']);
        ProductShop::query()->delete();
        $product = ['Product Id' => (string) $this->product->id];

        $items = $this->prepareFile(
            ['Product' => $product, 'Description' => ['Name' => 'New', 'Language Code' => '']],
            ['Product' => $product, 'Description' => ['Name' => 'Other', 'Language Code' => 'en']],
        );

        self::assertNull($items[0]->error_message);
        self::assertNull($items[0]->getPayloadValue('touched_rows.Description'));
        self::assertStringContainsString('"en"', (string) $items[1]->error_message);
        self::assertSame(['uk' => 'New', 'en' => 'New'], $this->localNames());
    }

    public function test_a_missing_language_gets_its_own_row(): void
    {
        $this->createProductInShop(['uk' => true, 'en' => true]);
        $this->addDescriptions(['' => 'None']);

        $this->prepareFile(['Description' => ['Name' => 'English', 'Language Code' => 'en']]);

        self::assertSame(['' => 'None', 'en' => 'English'], $this->localNames());
        self::assertSame(['' => 'None title', 'en' => null], $this->localNames('meta_title'));
    }

    public function test_a_missing_default_language_starts_from_the_row_without_a_language(): void
    {
        $this->createProductInShop(['uk' => true, 'en' => true]);
        $this->addDescriptions(['' => 'None']);

        $this->prepareFile(['Description' => ['Name' => 'New']]);

        self::assertSame(['' => 'None', 'uk' => 'New'], $this->localNames());
        self::assertSame(['' => 'None title', 'uk' => 'None title'], $this->localNames('meta_title'));
    }

    public function test_the_same_language_of_another_shop_keeps_its_text(): void
    {
        $this->createProductInShop(['uk' => true, 'en' => true]);
        $this->addDescriptions(['en' => 'Old']);
        $other_shop_id = Shop::query()->create(['name' => 'Other', 'type' => 'custom', 'base_url' => 'https://other.example.test', 'is_active' => true])->id;

        $this->language_ids['other en'] = ShopLanguage::query()->create(['shop_id' => $other_shop_id, 'code' => 'en', 'name' => 'en', 'is_default' => true])->id;
        ProductDescription::query()->create(['product_id' => $this->product->id, 'shop_language_id' => $this->language_ids['other en'], 'name' => 'Other']);

        $this->prepareFile(['Description' => ['Name' => 'New', 'Language Code' => 'en']]);

        self::assertSame(['en' => 'New', 'other en' => 'Other'], $this->localNames());
    }

    public function test_each_row_sends_its_own_language_and_only_the_bad_row_fails(): void
    {
        $this->createProductInShop(['uk' => true, 'en' => true]);
        $this->addDescriptions(['uk' => 'Стара', 'en' => 'Old']);
        $this->fakeShop();

        $items = $this->prepareFile(
            ['Description' => ['Name' => 'Нова', 'Language Code' => 'uk']],
            ['Description' => ['Name' => 'Neu', 'Language Code' => 'de']],
            ['Description' => ['Name' => 'New', 'Language Code' => 'en']],
        );

        self::assertSame([false, true, false], array_map(static fn (ProductUpdateItem $item): bool => $item->error_message !== null, $items));

        self::assertNull($this->sendPreparedItem($items[0])->error_message);
        self::assertNull($this->sendPreparedItem($items[2])->error_message);

        $updates = $this->sentUpdates();
        self::assertSame([['uk' => 'Нова'], ['en' => 'New']], array_map(
            static fn (array $update): array => array_column(array_value($update['descriptions']), 'name', 'shop_language_code'),
            $updates,
        ));
        self::assertStringNotContainsString('language_code', (string) json_encode(array_column($updates, 'update_directives')));
        self::assertSame([], array_column($updates, 'update_scopes'));
    }
}
