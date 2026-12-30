<?php

declare(strict_types=1);

namespace App\Services\Products\Import;

/**
 * One reason why the language rows of an import cannot be stored.
 */
final readonly class ImportLanguageProblem
{
    public const string SHOP_REQUIRED = 'language_shop_required';

    public const string UNKNOWN = 'language_unknown';

    public const string REPEATED = 'language_repeated';

    public const string ATTRIBUTE_REPEATED = 'language_attribute_repeated';

    /**
     * @param  string  $type  also the key of the message in the form
     * @param  string|null  $list  the payload list, null when the problem belongs to the shop
     * @param  array-key|null  $row  the key of the row in its list
     * @param  array<string, int|string>  $details
     */
    public function __construct(
        public string $type,
        public ?string $list = null,
        public int|string|null $row = null,
        public array $details = [],
    ) {
    }

    /**
     * The text for the error of a batch or of an item.
     */
    public function describe(): string
    {
        $sheet   = ImportLanguages::SHEETS[$this->list ?? ''] ?? '';
        $details = array_map(strval(...), $this->details);

        return match ($this->type) {
            self::UNKNOWN            => "$sheet: the shop {$details['shop']} has no active language \"{$details['code']}\". Its languages: {$details['codes']}",
            self::REPEATED           => "$sheet: rows {$details['first']} and {$details['second']} have the same language \"{$details['code']}\"",
            self::ATTRIBUTE_REPEATED => "$sheet: rows {$details['first']} and {$details['second']} have the same attribute \"{$details['attribute']}\" and language \"{$details['code']}\"",
            default                  => 'Choose a shop: without a shop an import has one language and one text for each place',
        };
    }
}
