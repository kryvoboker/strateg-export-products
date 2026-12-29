<?php

declare(strict_types=1);

namespace Tests\Unit\Services;

use App\Services\Products\ProductNumberText;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class ProductNumberTextTest extends TestCase
{
    #[DataProvider('numbers')]
    public function test_a_text_with_one_number_is_read_completely(string $text, float $number): void
    {
        self::assertSame($number, ProductNumberText::parse($text));
    }

    #[DataProvider('unreadableTexts')]
    public function test_a_text_that_is_not_one_number_is_not_read(string $text): void
    {
        self::assertNull(ProductNumberText::parse($text));
    }

    /**
     * @return array<string, array{string, float}>
     */
    public static function numbers(): array
    {
        return [
            'whole number'                        => ['1200', 1200.0],
            'decimal point'                       => ['199.50', 199.5],
            'decimal comma'                       => ['199,50', 199.5],
            'negative'                            => ['-5,5', -5.5],
            'exponent of a real value'            => ['5.0E-5', 0.00005],
            'spaces around'                       => [' 10 ', 10.0],
            'space between groups'                => ['1 200', 1200.0],
            'space and decimal comma'             => ['1 234,50', 1234.5],
            'space and decimal point'             => ['1 234 567.5', 1234567.5],
            'non-breaking space'                  => ["1\u{00A0}234,50", 1234.5],
            'narrow non-breaking space'           => ["1\u{202F}234,50", 1234.5],
            'comma between groups, decimal point' => ['1,234.50', 1234.5],
            'point between groups, decimal comma' => ['1.234,50', 1234.5],
            'several commas'                      => ['1,234,567', 1234567.0],
            'several points'                      => ['1.234.567', 1234567.0],
            'three digits after the only comma'   => ['1,234', 1234.0],
            'three digits after a zero and comma' => ['0,500', 0.5],
            'four digits before the comma'        => ['1234,500', 1234.5],
            'three digits after the only point'   => ['1.234', 1.234],
            'currency after the number'           => ['199,50 грн', 199.5],
            'currency before the number'          => ['$1,234.50', 1234.5],
            'negative with a currency'            => ['$-5.5', -5.5],
            'unit'                                => ['12 pcs', 12.0],
            'letters directly after the number'   => ['12abc', 12.0],
        ];
    }

    /**
     * @return array<string, array{string}>
     */
    public static function unreadableTexts(): array
    {
        return [
            'empty'                      => [''],
            'only spaces'                => ['  '],
            'letters'                    => ['abc'],
            'range'                      => ['10-20'],
            'fraction'                   => ['1/2'],
            'date'                       => ['2026-03-04'],
            'date with points'           => ['04.03.2026'],
            'two numbers'                => ['1 2'],
            'comma groups of wrong size' => ['1,23,4'],
            'point groups of wrong size' => ['1.23.4'],
            'space groups of wrong size' => ['12 34,5'],
            'Excel error with a number'  => ['#DIV/0!'],
            'Excel error without one'    => ['#N/A'],
        ];
    }
}
