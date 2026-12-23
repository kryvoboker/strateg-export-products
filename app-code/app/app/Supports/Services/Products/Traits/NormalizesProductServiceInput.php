<?php

declare(strict_types=1);

namespace App\Supports\Services\Products\Traits;

use Illuminate\Support\Str;

trait NormalizesProductServiceInput
{
    /**
     * @param  array<mixed>  $values
     * @return list<int>
     */
    protected function normalizePositiveIntList(array $values, bool $is_sort = false): array
    {
        return normalize_positive_int_list($values, $is_sort);
    }

    protected function normalizeLanguageCode(string $language_code): string
    {
        $normalized_language_code = Str::lower(Str::trim($language_code));

        return $normalized_language_code === 'ua' ? 'uk' : $normalized_language_code;
    }
}
