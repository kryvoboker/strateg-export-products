<?php

declare(strict_types=1);

namespace App\Services\Products\Update;

use App\Models\Products\ProductDescription;
use App\Models\Shops\ShopLanguage;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Applies the texts of one document row to one language of the local product.
 */
class ProductUpdateDescriptionApplier
{
    private const array COLUMNS = ['name', 'description', 'meta_title', 'meta_description', 'meta_keywords'];

    /**
     * @param  array{fields?:array<string,array{action:string,value:mixed}>,language_code?:string}  $sheet
     * @return list<string>  Code of the changed language. Empty when nothing changed or the texts have no shop language.
     */
    public function apply(int $product_id, int $shop_id, array $sheet): array
    {
        if ($product_id <= 0) {
            return [];
        }

        $updates       = $this->buildUpdates($sheet['fields'] ?? []);
        $language_code = $sheet['language_code'] ?? '';
        $languages     = ShopLanguage::getActiveByShopId($shop_id);

        // A wrong code fails the row even when no text changes: the operator meant another language.
        $language = $language_code !== '' ? $this->findLanguage($languages, $language_code, $shop_id) : null;

        if ($updates === []) {
            return [];
        }

        if (! $language instanceof ShopLanguage && $languages->isEmpty()) {
            $this->updateAllTexts($product_id, $updates);

            return [];
        }

        $language ??= $this->defaultLanguage($languages);

        if (array_key_exists('name', $updates) && $updates['name'] === null && $languages->count() > 1) {
            throw new RuntimeException('The name cannot be deleted in one language: the shop needs a name in each of its languages.');
        }

        $this->updateLanguage($product_id, $language, $updates);

        return [$this->normalizeCode($language)];
    }

    /**
     * @param  array<string,array{action:string,value:mixed}>  $fields
     * @return array<string, string|null>
     */
    private function buildUpdates(array $fields): array
    {
        $updates = [];

        foreach (self::COLUMNS as $column) {
            $instruction = $fields[$column] ?? null;
            $action      = $instruction['action'] ?? null;

            if ($action === 'delete') {
                $updates[$column] = null;
            } elseif ($action === 'set') {
                $updates[$column] = Str::trim(string_value($instruction['value']));
            }
        }

        return $updates;
    }

    /**
     * @param  Collection<int, ShopLanguage>  $languages
     */
    private function findLanguage(Collection $languages, string $language_code, int $shop_id): ShopLanguage
    {
        if ($shop_id <= 0) {
            throw new RuntimeException('The row names the language "' . $language_code . '" but no shop.');
        }

        return $languages->first(fn (ShopLanguage $language): bool => $this->normalizeCode($language) === $language_code)
            ?? throw new RuntimeException('The shop has no active language "' . $language_code . '".');
    }

    /**
     * @param  Collection<int, ShopLanguage>  $languages
     */
    private function defaultLanguage(Collection $languages): ShopLanguage
    {
        return $languages->first(static fn (ShopLanguage $language): bool => (bool) $language->is_default)
            ?? throw new RuntimeException('The shop has no active default language. Name the language of the row.');
    }

    private function normalizeCode(ShopLanguage $language): string
    {
        return Str::lower(Str::trim((string) $language->code));
    }

    /**
     * @param  non-empty-array<string, string|null>  $updates
     */
    private function updateAllTexts(int $product_id, array $updates): void
    {
        $updated_rows = ProductDescription::query()
            ->where('product_id', $product_id)
            ->update($updates);

        if ($updated_rows === 0) {
            ProductDescription::query()->create(['product_id' => $product_id, 'shop_language_id' => null, ...$updates]);
        }
    }

    /**
     * @param  non-empty-array<string, string|null>  $updates
     */
    private function updateLanguage(int $product_id, ShopLanguage $language, array $updates): void
    {
        $updated_rows = ProductDescription::query()
            ->where('product_id', $product_id)
            ->where('shop_language_id', $language->id)
            ->update($updates);

        if ($updated_rows > 0) {
            return;
        }

        // The editor shows the row without a language as the default one, so its other texts must not get lost.
        $unassigned = (bool) $language->is_default
            ? ProductDescription::query()->where('product_id', $product_id)->whereNull('shop_language_id')->orderBy('id')->first()
            : null;

        ProductDescription::query()->create([
            ...Arr::only($unassigned?->attributesToArray() ?? [], self::COLUMNS),
            ...$updates,
            'product_id'       => $product_id,
            'shop_language_id' => $language->id,
        ]);
    }
}
