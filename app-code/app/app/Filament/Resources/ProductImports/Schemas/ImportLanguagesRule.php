<?php

declare(strict_types=1);

namespace App\Filament\Resources\ProductImports\Schemas;

use App\Models\Shops\Shop;
use App\Services\Products\Import\ImportLanguages;
use Closure;
use Filament\Schemas\Components\Utilities\Get;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Shows what {@see ImportLanguages} refuses: at the rows of one list, or at the shop field when no list is given.
 */
final class ImportLanguagesRule implements ValidationRule
{
    /**
     * Laravel runs only an implicit rule for an empty field, and the shop field is wrong when it is empty.
     */
    public bool $implicit = true;

    public function __construct(private readonly Get $get, private readonly ?string $list = null)
    {
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $shop_id = integer_value(($this->get)('admin_shop_id'));
        $shop    = $shop_id > 0 ? Shop::query()->find($shop_id) : null;

        if ($shop_id > 0 && $shop === null) {
            // The select field reports it.
            return;
        }

        $languages = $shop === null ? ImportLanguages::withoutShop() : ImportLanguages::ofShop($shop);
        $payload   = [];

        foreach (array_keys(ImportLanguages::SHEETS) as $list) {
            $payload[$list] = ($this->get)("admin_$list");
        }

        foreach ($languages->findProblems($payload) as $problem) {
            if ($problem->list === $this->list) {
                $fail(
                    $problem->list === null ? $attribute : "$attribute.$problem->row.shop_language_code",
                    __("admin/product_imports/batches.errors.$problem->type", $problem->details),
                );
            }
        }
    }
}
