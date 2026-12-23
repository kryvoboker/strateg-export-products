<?php

declare(strict_types=1);

namespace App\Models\Trait;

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
}
