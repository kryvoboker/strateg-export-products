<?php

declare(strict_types=1);

namespace App\Filament\Resources\Catalog\Products\Schemas;

use App\Models\Products\Product;
use App\Models\Products\ProductImage;
use App\Services\Products\Payload\ProductUpdateScopeService;
use App\Services\Products\ProductUpdateInstructionsBuilder;
use Filament\Forms\Components\CheckboxList;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Utilities\Get;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

/**
 * The images that an update changes. Only the edit page uses it: the catalog has no form with images.
 *
 * Saving the page recreates the image rows with new IDs, so the choice holds paths.
 */
class UpdateImageChoice
{
    public const string STATE_KEY = 'api_update_images';

    public static function make(): CheckboxList
    {
        return CheckboxList::make(self::STATE_KEY)
            ->label(__('admin/products/products.api_update.images.label'))
            ->helperText(__('admin/products/products.api_update.images.helper'))
            ->options(static fn (Get $get): array => self::options($get('images'), $get(self::STATE_KEY)))
            // The paths are checked when the update is queued. A path that left the form must not stop an ordinary save.
            ->in(static fn (mixed $state): array => array_values(array_value($state)))
            ->visible(static fn (Get $get): bool => self::options($get('images'), $get(self::STATE_KEY)) !== [])
            ->columnSpanFull();
    }

    /**
     * Reads the choice for `update_scope`. Tells the user when the saved product no longer has a chosen image.
     *
     * @param  array<mixed>  $data  Form state with `api_update_modes` and the choice.
     * @param  Product  $product  The product after the save.
     * @return array<string, list<string>>|null  Empty means the whole list. Null means that nothing may be queued.
     */
    public static function resolveTouchedRows(array $data, Product $product): ?array
    {
        $image_modes  = array_value(Arr::get($data, 'api_update_modes.image'));
        $chosen_paths = self::readPaths(array_value($data[self::STATE_KEY] ?? null));

        if ($chosen_paths === [] || ! app(ProductUpdateInstructionsBuilder::class)->hasSelectedFields($image_modes)) {
            return [];
        }

        $saved_paths   = ProductImage::query()->where('product_id', (int) $product->id)->pluck('image')->all();
        $missing_paths = array_diff($chosen_paths, self::readPaths($saved_paths));

        if ($missing_paths !== []) {
            Notification::make()
                ->title(__('admin/products/products.messages.update_images_missing', ['images' => implode(', ', $missing_paths)]))
                ->danger()
                ->send();

            return null;
        }

        return [ProductUpdateScopeService::SHEET_IMAGE => $chosen_paths];
    }

    /**
     * @return array<string, string>  Path => label. A chosen path that left the form stays, so that it can be unselected.
     */
    private static function options(mixed $image_rows, mixed $chosen_paths): array
    {
        $form_paths    = self::readPaths(Arr::pluck(array_value($image_rows), 'image'));
        $missing_paths = array_diff(self::readPaths(array_value($chosen_paths)), $form_paths);
        $options       = array_combine($form_paths, $form_paths);

        foreach ($missing_paths as $path) {
            $options[$path] = __('admin/products/products.api_update.images.missing_option', ['image' => $path]);
        }

        return $options;
    }

    /**
     * @param  array<mixed>  $values
     * @return list<string>
     */
    private static function readPaths(array $values): array
    {
        $paths = array_map(static fn (mixed $value): string => Str::trim(string_value($value)), $values);

        return array_values(array_unique(array_filter($paths, static fn (string $path): bool => $path !== '')));
    }
}
