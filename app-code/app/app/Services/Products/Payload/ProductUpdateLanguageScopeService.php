<?php

declare(strict_types=1);

namespace App\Services\Products\Payload;

use App\Models\Products\ProductDescription;
use App\Models\Shops\ShopLanguage;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Limits the texts of an update to the chosen languages.
 *
 * The shop leaves a language that the request does not name as it is, so the texts need no scope of their own.
 */
class ProductUpdateLanguageScopeService
{
    public const string SHEET = 'Description';

    public function __construct(private readonly ProductUpdateScopeService $scope_service)
    {
    }

    /**
     * Runs before any request to the shop, so that a wrong choice sends nothing.
     *
     * @param  array<string, array<mixed>>  $directives  Sheet => directives of its fields.
     * @param  array<string, mixed>  $scope  `touched_rows.Description` holds language codes. Without it all languages are sent.
     * @return non-empty-list<int>|null  Null means all languages.
     */
    public function resolveLanguageIds(int $product_id, int $shop_id, array $directives, array $scope): ?array
    {
        $text_directives = $directives[self::SHEET] ?? [];

        if (! Arr::has($scope, 'touched_rows.' . self::SHEET) || ! $this->scope_service->hasChange($text_directives)) {
            return null;
        }

        $chosen_codes = array_map(
            static fn (mixed $code): string => Str::lower(Str::trim(string_value($code))),
            array_values(array_value(Arr::get($scope, 'touched_rows.' . self::SHEET))),
        );
        $shop_languages = ShopLanguage::getActiveByShopId($shop_id);
        $languages      = $shop_languages->filter(
            static fn (ShopLanguage $language): bool => in_array(Str::lower(Str::trim((string) $language->code)), $chosen_codes, true),
        );
        $language_ids = array_values($languages->map(static fn (ShopLanguage $language): int => (int) $language->id)->all());

        if ($language_ids === []) {
            throw new RuntimeException('The shop has no active language of the update: ' . implode(', ', $chosen_codes) . '.');
        }

        if ($languages->count() === $shop_languages->count()) {
            return null;
        }

        if ($this->scope_service->hasChange(Arr::only($text_directives, ['name']), ['delete'])) {
            throw new RuntimeException('The name cannot be deleted in one language: the shop needs a name in each of its languages.');
        }

        if (! ProductDescription::query()->where('product_id', $product_id)->whereIn('shop_language_id', $language_ids)->exists()) {
            throw new RuntimeException('The product has no text in the languages of the update: ' . $languages->implode('code', ', ') . '.');
        }

        return $language_ids;
    }

    /**
     * @param  array<string, mixed>  $payload  Result of `ProductPayloadBuilderService::build()` with directives.
     * @param  non-empty-list<int>|null  $language_ids  Result of `resolveLanguageIds()`.
     * @return array<string, mixed>
     */
    public function apply(array $payload, ?array $language_ids): array
    {
        if ($language_ids === null) {
            return $payload;
        }

        $directives   = array_value(Arr::get($payload, 'update_directives.' . self::SHEET));
        $empty_fields = [];

        // The shop deletes a text in all its languages, so one language gets an empty text instead.
        foreach ($directives as $field => $directive) {
            if (is_array($directive) && ($directive['action'] ?? null) === 'delete') {
                $directives[$field]   = ['action' => 'set', 'value' => ''];
                $empty_fields[$field] = '';
            }
        }

        $descriptions = [];

        foreach (array_value($payload['descriptions'] ?? []) as $row) {
            if (is_array($row) && in_array($row['shop_language_id'] ?? null, $language_ids, true)) {
                $descriptions[] = [...$row, ...$empty_fields];
            }
        }

        $payload['update_directives'] = [...array_value($payload['update_directives'] ?? null), self::SHEET => $directives];
        $payload['descriptions']      = $descriptions;

        return $payload;
    }
}
