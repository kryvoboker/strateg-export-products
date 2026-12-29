<?php

declare(strict_types=1);

namespace App\Filament\Resources\Catalog\Products\Schemas;

use App\Models\Products\Product;
use App\Models\Products\ProductShop;
use App\Models\Shops\ShopLanguage;
use App\Services\Products\Payload\ProductUpdateLanguageScopeService;
use App\Services\Products\ProductUpdateInstructionsBuilder;
use Filament\Forms\Components\CheckboxList;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Utilities\Get;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

/**
 * The languages in which an update changes the texts. The edit page and both catalog actions use it.
 *
 * Shops give the same language different IDs, so the choice holds codes.
 */
class UpdateLanguageChoice
{
    public const string STATE_KEY = 'api_update_languages';

    public static function make(): CheckboxList
    {
        return CheckboxList::make(self::STATE_KEY)
            ->label(__('admin/products/products.api_update.languages.label'))
            ->helperText(__('admin/products/products.api_update.languages.helper'))
            ->options(static fn (?Product $record, Get $get): array => self::options(self::resolveShopIds($record, $get('shop_ids'))))
            ->default(static fn (?Product $record, Get $get): array => self::allCodes(self::resolveShopIds($record, $get('shop_ids'))))
            // A language that was turned off after the page was opened must not stop an ordinary save.
            ->in(static fn (mixed $state): array => array_values(array_value($state)))
            ->visible(static fn (?Product $record, Get $get): bool => self::options(self::resolveShopIds($record, $get('shop_ids'))) !== [])
            ->bulkToggleable()
            ->columns(3)
            ->columnSpanFull();
    }

    /**
     * @param  list<int>  $shop_ids
     * @return list<string>
     */
    public static function allCodes(array $shop_ids): array
    {
        return array_map(strval(...), array_keys(self::options($shop_ids)));
    }

    /**
     * @return list<int>
     */
    public static function productShopIds(Product $product): array
    {
        return normalize_positive_int_list(ProductShop::query()->where('product_id', (int) $product->id)->pluck('shop_id')->all());
    }

    /**
     * Reads the choice for `update_scope`. Tells the user when a text would change in no language.
     *
     * @param  array<mixed>  $data  Form state with `api_update_modes` and the choice.
     * @param  list<int>  $shop_ids
     * @return array<string, list<string>>|null  Empty means all languages. Null means that nothing may be queued.
     */
    public static function resolveTouchedRows(array $data, array $shop_ids): ?array
    {
        $offered_codes = self::allCodes($shop_ids);
        $text_modes    = array_value(Arr::get($data, 'api_update_modes.description'));

        if ($offered_codes === [] || ! app(ProductUpdateInstructionsBuilder::class)->hasSelectedFields($text_modes)) {
            return [];
        }

        $chosen_codes = array_values(array_intersect(
            $offered_codes,
            array_map(string_value(...), array_value($data[self::STATE_KEY] ?? null)),
        ));

        if ($chosen_codes === []) {
            Notification::make()
                ->title(__('admin/products/products.messages.select_update_languages_required'))
                ->danger()
                ->send();

            return null;
        }

        return $chosen_codes === $offered_codes ? [] : [ProductUpdateLanguageScopeService::SHEET => $chosen_codes];
    }

    /**
     * @param  list<int>  $shop_ids
     * @return array<string, string>  Code => name
     */
    private static function options(array $shop_ids): array
    {
        $options = [];

        foreach ($shop_ids as $shop_id) {
            foreach (ShopLanguage::getActiveByShopIdCached($shop_id) as $language) {
                $options[Str::lower(Str::trim((string) $language->code))] ??= (string) $language->name;
            }
        }

        return $options;
    }

    /**
     * @return list<int>  Shops of the product, or the shops that the bulk action has selected.
     */
    private static function resolveShopIds(?Product $product, mixed $selected_shop_ids): array
    {
        return $product instanceof Product
            ? self::productShopIds($product)
            : normalize_positive_int_list(array_value($selected_shop_ids));
    }
}
