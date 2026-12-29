<?php

declare(strict_types=1);

namespace Tests\Unit\ProductUpdates;

use App\Services\Products\Update\ProductUpdateSheet;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class ProductUpdateSheetIdentifiersTest extends TestCase
{
    /**
     * @param  array<string, string>  $row
     * @param  array<string, string>  $expected_identifiers
     */
    #[DataProvider('identifierProvider')]
    public function test_an_identifier_stands_beside_the_fields(string $sheet, array $row, array $expected_identifiers): void
    {
        $headers = array_map(ProductUpdateSheet::normalizeHeaderKey(...), array_keys($row));

        $instructions = ProductUpdateSheet::buildRowInstructions(2, [
            $sheet => [
                'headers' => array_fill_keys($headers, 1),
                'rows'    => [2 => array_combine($headers, array_values($row))],
            ],
        ])[$sheet] ?? ['fields' => []];

        $fields = $instructions['fields'];
        unset($instructions['fields']);

        self::assertSame($expected_identifiers, $instructions);
        self::assertSame([], array_intersect(array_keys($fields), ['language_code', 'shop_language_code', 'current_image']));
    }

    /**
     * @return iterable<string, array{string, array<string, string>, array<string, string>}>
     */
    public static function identifierProvider(): iterable
    {
        yield 'shop language code' => ['Description', ['Name' => 'A', 'Shop Language Code' => 'en'], ['language_code' => 'en']];
        yield 'language code' => ['Description', ['Name' => 'A', 'Language Code' => 'en'], ['language_code' => 'en']];
        yield 'the shop code wins' => ['Description', ['Name' => 'A', 'Language Code' => 'uk', 'Shop Language Code' => 'en'], ['language_code' => 'en']];
        yield 'an empty shop code does not win' => ['Description', ['Name' => 'A', 'Language Code' => 'uk', 'Shop Language Code' => ' '], ['language_code' => 'uk']];
        yield 'spaces and letter case' => ['Description', ['Name' => 'A', 'language_code' => ' EN '], ['language_code' => 'en']];
        yield 'an empty code' => ['Description', ['Name' => 'A', 'Language Code' => ''], []];
        yield 'no language column' => ['Description', ['Name' => 'A'], []];
        yield 'only the language column' => ['Description', ['Language Code' => 'en'], ['language_code' => 'en']];
        yield 'an x is a code' => ['Description', ['Name' => 'A', 'Language Code' => 'x'], ['language_code' => 'x']];
        yield 'current image keeps its letter case' => ['Image', ['Current Image' => ' A.jpg ', 'Image' => 'B.jpg'], ['current_image' => 'A.jpg']];
        yield 'only the current image' => ['Image', ['Current Image' => 'a.jpg'], ['current_image' => 'a.jpg']];
        yield 'an empty current image' => ['Image', ['Current Image' => ' ', 'Image' => 'b.jpg'], []];
    }
}
