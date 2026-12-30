<?php

declare(strict_types=1);

namespace Tests\Feature\Jobs;

use App\Enums\Product\Import\ProductImportBatchesStatusEnum;
use App\Jobs\ProcessProductShopBindingJob;
use App\Models\Products\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\Concerns\ImportsLanguageTexts;
use Tests\TestCase;

class ImportStoresTextsInTheirLanguagesTest extends TestCase
{
    use ImportsLanguageTexts;

    private const array TWO_LANGUAGES = ['admin_descriptions' => [['shop_language_code' => 'uk', 'name' => 'Стіл'], ['shop_language_code' => 'en', 'name' => 'Table']]];

    protected function setUp(): void
    {
        parent::setUp();

        $this->setUpLanguageImports();
    }

    #[TestWith(['EN', 'en'])]
    #[TestWith(['', 'uk'])]
    public function test_the_texts_of_a_file_row_get_the_language_of_their_code(string $code, string $language): void
    {
        $shop = $this->createShop('Strateg', ['uk' => true, 'en' => true]);

        $this->importFile([['shop' => $shop->id, 'description' => [$code, 'Table'], 'attribute' => [$code, 'Color', 'Red'], 'seo' => [$code, 'table']]]);

        self::assertSame(['descriptions' => ["$language: Table"], 'attributes' => ["$language: Red"], 'seo_urls' => ["$language: table"]], $this->textsOf());
    }

    public function test_an_empty_code_is_not_filled_from_another_sheet(): void
    {
        $shop = $this->createShop('Strateg', ['uk' => true, 'en' => true]);

        $this->importFile([['shop' => $shop->id, 'description' => ['en', 'Table'], 'seo' => ['', 'stil']]]);

        self::assertSame(['uk: stil'], $this->textsOf()['seo_urls']);
    }

    public function test_only_the_file_row_with_an_unknown_language_fails(): void
    {
        $shop = $this->createShop('Strateg', ['uk' => true, 'pl' => false]);

        $batch = $this->importFile([
            ['shop' => $shop->id, 'description' => ['pl', 'Stół']],
            ['shop' => $shop->id, 'description' => ['uk', 'Стіл']],
        ]);

        self::assertSame([2, 1], [$batch->total_items, $batch->failed_items]);
        self::assertSame(
            "Description: the shop Strateg (ID $shop->id) has no active language \"pl\". Its languages: uk",
            $batch->items()->orderBy('id')->firstOrFail()->error_message,
        );
        self::assertSame(['MODEL-2'], Product::query()->pluck('model')->all());
        self::assertSame(['uk: Стіл'], $this->textsOf('MODEL-2')['descriptions']);
    }

    #[TestWith([''])]
    #[TestWith(['999'])]
    public function test_a_file_row_without_a_known_shop_has_no_language(string $shop_id): void
    {
        $batch = $this->importFile([['shop' => $shop_id, 'description' => ['en', 'Table'], 'attribute' => ['de', 'Color', 'Rot'], 'seo' => ['en', 'table']]]);

        self::assertSame(0, $batch->failed_items);
        self::assertSame(['descriptions' => ['-: Table'], 'attributes' => ['-: Rot'], 'seo_urls' => ['-: table']], $this->textsOf());
        Queue::assertNotPushed(ProcessProductShopBindingJob::class);
    }

    /**
     * @param  array<string, bool>  $languages
     */
    #[TestWith([['en' => true, 'uk' => true], 'uk'])]
    #[TestWith([['en' => true, 'uk' => false], 'en'])]
    #[TestWith([['en' => true], 'en'])]
    #[TestWith([[], '-'])]
    public function test_the_generated_keyword_gets_a_language_of_the_shop(array $languages, string $language): void
    {
        $shop = $this->createShop('Shop', $languages);

        $batch = $this->importFile([['shop' => $shop->id, 'description' => ['', 'Table']]]);

        self::assertSame(0, $batch->failed_items);
        self::assertSame(["$language: table"], $this->textsOf()['seo_urls']);
    }

    public function test_a_waiting_manual_import_with_several_languages_and_no_shop_fails(): void
    {
        $batch = $this->importManual(self::TWO_LANGUAGES);

        self::assertSame(ProductImportBatchesStatusEnum::FAILED->value, $batch->status);
        self::assertStringContainsString('Choose a shop', string_value($batch->options['last_error'] ?? ''));
        self::assertSame(0, Product::query()->count());
    }

    #[TestWith([true])]
    #[TestWith([false])]
    public function test_a_waiting_manual_import_whose_shop_is_gone_fails(bool $is_deleted): void
    {
        $shop = $this->createShop('Strateg', ['uk' => true, 'en' => true], $is_deleted);

        if ($is_deleted) {
            DB::table('shop_languages')->where('shop_id', $shop->id)->delete();
            DB::table('shops')->where('id', $shop->id)->delete();
        }

        $batch = $this->importManual(['admin_shop_id' => $shop->id, ...self::TWO_LANGUAGES]);

        self::assertSame(ProductImportBatchesStatusEnum::FAILED->value, $batch->status);
        self::assertStringContainsString("shop with ID $shop->id", string_value($batch->options['last_error'] ?? ''));
        self::assertSame(0, Product::query()->count());
    }

    public function test_a_waiting_manual_import_with_a_repeated_language_fails(): void
    {
        $shop = $this->createShop('Strateg', ['uk' => true]);

        $batch = $this->importManual(['admin_shop_id' => $shop->id, 'admin_descriptions' => [['name' => 'A'], ['name' => 'B']]]);

        self::assertStringContainsString('rows 1 and 2', string_value($batch->options['last_error'] ?? ''));
        self::assertSame(0, Product::query()->count());
    }
}
