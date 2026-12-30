<?php

declare(strict_types=1);

namespace App\Services\Products\Import;

use App\Models\Shops\Shop;
use App\Models\Shops\ShopLanguage;
use Illuminate\Support\Str;

/**
 * Decides to which language of the shop each text of an import belongs. Without a shop a text has no language yet.
 */
final readonly class ImportLanguages
{
    public const array SHEETS = [
        'descriptions' => 'Description',
        'attributes'   => 'Product Attribute',
        'seo_urls'     => 'Seo Url',
    ];

    private const string GENERATED_KEYWORD_CODE = 'uk';

    /**
     * @param  array<string, int>  $ids  the active languages of the shop by code
     */
    private function __construct(
        public bool $has_shop,
        public string $default_code,
        private string $shop_name,
        private array $ids,
    ) {
    }

    public static function withoutShop(): self
    {
        return new self(false, '', '', []);
    }

    public static function ofShop(Shop $shop): self
    {
        $ids          = [];
        $default_code = '';

        foreach (ShopLanguage::getActiveByShopId((int) $shop->id) as $language) {
            $code = self::normalizeCode($language->code);

            if ($code === '') {
                continue;
            }

            $ids[$code] ??= (int) $language->id;

            if ($language->is_default) {
                $default_code = $code;
            }
        }

        return new self(true, $default_code, Str::squish(string_value($shop->name)) . " (ID $shop->id)", $ids);
    }

    /**
     * The keyword generated for a product without SEO rows is Ukrainian, if the shop has this language.
     */
    public function generatedKeywordCode(): string
    {
        if (! $this->has_shop || isset($this->ids[self::GENERATED_KEYWORD_CODE])) {
            return self::GENERATED_KEYWORD_CODE;
        }

        return $this->default_code;
    }

    public function idOf(mixed $row): ?int
    {
        return $this->ids[$this->codeOf($row)] ?? null;
    }

    /**
     * Writes the language of each text into its row, so that the binding and the stored item show it too.
     *
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    public function fillCodes(array $payload): array
    {
        if (! $this->has_shop) {
            return $payload;
        }

        foreach (array_keys(self::SHEETS) as $list) {
            $payload[$list] = array_map(
                fn (mixed $row): mixed => is_array($row) ? [...$row, 'shop_language_code' => $this->codeOf($row)] : $row,
                array_value($payload[$list] ?? []),
            );
        }

        return $payload;
    }

    /**
     * The form opens with an empty row in each list. Such a row is not a text.
     *
     * @param  array<array-key, mixed>  $rows
     * @return list<mixed>
     */
    public static function withoutUntouchedRows(array $rows): array
    {
        return array_values(array_filter($rows, self::isTouched(...)));
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return list<ImportLanguageProblem>
     */
    public function findUnknown(array $payload): array
    {
        if (! $this->has_shop) {
            return [];
        }

        $problems = [];

        foreach (array_keys(self::SHEETS) as $list) {
            foreach (array_filter(array_value($payload[$list] ?? []), self::isTouched(...)) as $key => $row) {
                $code = $this->codeOf($row);

                if ($code !== '' && ! isset($this->ids[$code])) {
                    $problems[] = new ImportLanguageProblem(ImportLanguageProblem::UNKNOWN, $list, $key, [
                        'code'  => $code,
                        'shop'  => $this->shop_name,
                        'codes' => implode(', ', array_keys($this->ids)) ?: '-',
                    ]);
                }
            }
        }

        return $problems;
    }

    /**
     * The checks of a stored item. Unlike the form it allows several codes without a shop, when each place has one text:
     * files with one row for each sheet name the languages of their sheets as they like.
     *
     * @param  array<string, mixed>  $payload
     * @return list<ImportLanguageProblem>
     */
    public function findItemProblems(array $payload): array
    {
        $repeats = $this->findRepeats($payload);

        if ($this->has_shop) {
            return [...$this->findUnknown($payload), ...$repeats];
        }

        return array_map(
            static fn (ImportLanguageProblem $problem): ImportLanguageProblem => $problem->details['first_code'] === $problem->details['code']
                ? $problem
                : new ImportLanguageProblem(ImportLanguageProblem::SHOP_REQUIRED),
            $repeats,
        );
    }

    /**
     * The checks of the manual form.
     *
     * @param  array<string, mixed>  $payload
     * @return list<ImportLanguageProblem>
     */
    public function findProblems(array $payload): array
    {
        $repeats = $this->findRepeats($payload);

        if ($this->has_shop) {
            return [...$this->findUnknown($payload), ...$repeats];
        }

        return $repeats !== [] || $this->countCodes($payload) > 1
            ? [new ImportLanguageProblem(ImportLanguageProblem::SHOP_REQUIRED)]
            : [];
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return list<ImportLanguageProblem>
     */
    private function findRepeats(array $payload): array
    {
        $problems = [];

        foreach (array_keys(self::SHEETS) as $list) {
            $first_rows  = [];
            $row_numbers = ImportRowMapper::rowNumbers($payload, $list);
            $position    = 0;

            foreach (array_value($payload[$list] ?? []) as $key => $row) {
                $position++;
                $number = $row_numbers[$key] ?? $position;

                if (! self::isTouched($row)) {
                    continue;
                }

                // Without a shop the second text of a place would replace the first one in any language.
                $code       = $this->codeOf($row) ?: '-';
                $place_code = $this->has_shop ? $code : '';

                foreach ($list === 'attributes' ? self::attributeNames($row) : [''] as $name) {
                    $place = "$place_code|$name";

                    if (! isset($first_rows[$place])) {
                        $first_rows[$place] = ['number' => $number, 'code' => $code];

                        continue;
                    }

                    $problems[] = new ImportLanguageProblem(
                        $name === '' ? ImportLanguageProblem::REPEATED : ImportLanguageProblem::ATTRIBUTE_REPEATED,
                        $list,
                        $key,
                        [
                            'first'      => $first_rows[$place]['number'],
                            'second'     => $number,
                            'first_code' => $first_rows[$place]['code'],
                            'code'       => $code,
                            'attribute'  => $name,
                        ],
                    );

                    break;
                }
            }
        }

        return $problems;
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function countCodes(array $payload): int
    {
        $codes = [];

        foreach (array_keys(self::SHEETS) as $list) {
            foreach (array_value($payload[$list] ?? []) as $row) {
                $codes[$this->codeOf($row)] = true;
            }
        }

        unset($codes['']);

        return count($codes);
    }

    private function codeOf(mixed $row): string
    {
        $code = is_array($row) ? self::normalizeCode($row['shop_language_code'] ?? '') : '';

        return $code !== '' ? $code : $this->default_code;
    }

    /**
     * The names as the import compares them. "|" separates attributes.
     *
     * @return list<string>
     */
    private static function attributeNames(mixed $row): array
    {
        $names = is_array($row) ? normalize_str(string_value($row['attribute_name'] ?? '')) : '';
        $names = array_map(static fn (string $name): string => Str::lower(Str::trim($name)), explode('|', $names));

        return array_values(array_unique(array_filter($names, static fn (string $name): bool => $name !== '')));
    }

    private static function isTouched(mixed $row): bool
    {
        if (! is_array($row)) {
            return false;
        }

        foreach ($row as $field => $value) {
            if (! in_array($field, ['sort_order', 'product_id'], true) && Str::trim(string_value($value)) !== '') {
                return true;
            }
        }

        return false;
    }

    private static function normalizeCode(mixed $code): string
    {
        return Str::lower(Str::trim(string_value($code)));
    }
}
