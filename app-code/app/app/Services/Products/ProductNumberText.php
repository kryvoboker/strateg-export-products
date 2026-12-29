<?php

declare(strict_types=1);

namespace App\Services\Products;

use Illuminate\Support\Str;

/**
 * Reads a number that a document holds as text: '199,50', '1 234,50 грн', '$1,234.50'.
 */
class ProductNumberText
{
    /**
     * The forms of a number with separators. In each form `group` separates thousands, and any other separator is the decimal one.
     * The order matters: '1,234' has a thousands separator, but '0,500' and '1234,500' have a decimal comma.
     */
    private const array FORMS = [
        ['pattern' => '/^\d{1,3}(?: \d{3})+(?:[.,]\d+)?$/', 'group' => ' '],
        ['pattern' => '/^\d+(?:\.\d+)?$/', 'group' => ''],
        ['pattern' => '/^[1-9]\d{0,2}(?:,\d{3})+(?:\.\d+)?$/', 'group' => ','],
        ['pattern' => '/^[1-9]\d{0,2}(?:(?:\.\d{3})+,\d+|(?:\.\d{3}){2,})$/', 'group' => '.'],
        ['pattern' => '/^\d+,\d+$/', 'group' => ''],
    ];

    /**
     * Returns null when the text is not exactly one number.
     */
    public static function parse(string $text): ?float
    {
        $text = Str::trim((string) preg_replace('/[\s\x{00A0}\x{202F}\x{2009}]+/u', ' ', $text));

        if (is_numeric($text)) {
            return (float) $text;
        }

        // An Excel error such as '#DIV/0!' has a digit too. Around the number only a text without digits is allowed.
        if (Str::startsWith($text, '#') || preg_match('/^\D*?(-?)(\d(?:[\d., ]*\d)?)\D*$/u', $text, $matches) !== 1) {
            return null;
        }

        foreach (self::FORMS as $form) {
            if (preg_match($form['pattern'], $matches[2]) === 1) {
                return (float) ($matches[1] . str_replace([$form['group'], ','], ['', '.'], $matches[2]));
            }
        }

        return null;
    }
}
