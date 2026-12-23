<?php

declare(strict_types=1);

namespace App\Models\Trait;

use App\Models\Shops\ShopLanguage;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

trait DescriptionsTrait
{
    /**
     * @return string
     */
    protected function getNameForFilamentPage(): string
    {
        $descriptions     = $this->getRelationValue('descriptions');
        $description_name = collect($descriptions instanceof Collection ? $descriptions->all() : array_value($descriptions))
            ->map(static fn (mixed $description): string => Str::trim(string_value(data_get($description, 'name'))))
            ->first(static fn (string $name): bool => $name !== '');

        if (is_string($description_name) && $description_name !== '') {
            return $description_name;
        }

        $name_from_db = Str::trim(string_value($this->descriptions()
            ->whereNotNull('name')
            ->where('name', '!=', '')
            ->orderByRaw('shop_language_id IS NULL DESC')
            ->orderBy('id')
            ->value('name')));

        if ($name_from_db !== '') {
            return $name_from_db;
        }

        return '#'.(int) $this->id;
    }

    /**
     * Name in the default language of the shop, then the row without a language, then any filled name.
     */
    protected function getNameForShopDefaultLanguage(int $shop_id): string
    {
        return Str::trim(string_value($this->descriptions()
            ->whereNotNull('name')
            ->where('name', '!=', '')
            ->orderByRaw(
                'CASE WHEN shop_language_id = ? THEN 0 WHEN shop_language_id IS NULL THEN 1 ELSE 2 END',
                [ShopLanguage::getDefaultLanguageIdByShopId($shop_id)],
            )
            ->orderBy('id')
            ->value('name')));
    }
}
