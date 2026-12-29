<?php

declare(strict_types=1);

namespace App\Filament\Resources\Catalog\Products\Schemas;

use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Components\Section;
use Filament\Support\Icons\Heroicon;

/**
 * The choice between skip, delete and update for every product field. The edit page and both catalog actions use it.
 */
class ApiUpdateModeSchema
{
    /**
     * @param  bool  $has_image_choice  True for the edit page: the catalog has no form with the images of the product.
     * @return array<Section>
     */
    public static function make(bool $has_image_choice = false): array
    {
        return [
            Section::make(__('admin/products/products.api_update.sections.product'))
                ->schema([
                    self::makeApiUpdateModeToggle('api_update_modes.product.sku', __('admin/product_imports/batches.product_edit.fields.sku')),
                    self::makeApiUpdateModeToggle('api_update_modes.product.quantity', __('admin/product_imports/batches.product_edit.fields.quantity')),
                    self::makeApiUpdateModeToggle('api_update_modes.product.minimum', __('admin/product_imports/batches.product_edit.fields.minimum')),
                    self::makeApiUpdateModeToggle('api_update_modes.product.image', __('admin/product_imports/batches.product_edit.fields.image')),
                    self::makeApiUpdateModeToggle('api_update_modes.product.price', __('admin/product_imports/batches.product_edit.fields.price')),
                    self::makeApiUpdateModeToggle('api_update_modes.product.manufacturer', 'Manufacturer'),
                    self::makeApiUpdateModeToggle('api_update_modes.product.brand', 'Brand'),
                    self::makeApiUpdateModeToggle('api_update_modes.product.is_active', __('admin/product_imports/batches.product_edit.fields.is_active')),
                    self::makeApiUpdateModeToggle('api_update_modes.product.date_available', __('admin/product_imports/batches.product_edit.fields.date_available')),
                    self::makeApiUpdateModeToggle('api_update_modes.product.date_added', __('admin/product_imports/batches.product_edit.fields.date_added')),
                ])
                ->columns(2),
            Section::make(__('admin/product_imports/batches.product_edit.tabs.descriptions'))
                ->schema([
                    UpdateLanguageChoice::make(),
                    self::makeApiUpdateModeToggle('api_update_modes.description.name', __('admin/product_imports/batches.product_edit.fields.name')),
                    self::makeApiUpdateModeToggle('api_update_modes.description.description', __('admin/product_imports/batches.product_edit.fields.description')),
                    self::makeApiUpdateModeToggle('api_update_modes.description.meta_title', __('admin/product_imports/batches.product_edit.fields.meta_title')),
                    self::makeApiUpdateModeToggle('api_update_modes.description.meta_description', __('admin/product_imports/batches.product_edit.fields.meta_description')),
                    self::makeApiUpdateModeToggle('api_update_modes.description.meta_keywords', __('admin/product_imports/batches.product_edit.fields.meta_keywords')),
                ])
                ->columns(2),
            Section::make(__('admin/product_imports/batches.product_edit.tabs.images'))
                ->schema([
                    ...($has_image_choice ? [UpdateImageChoice::make()] : []),
                    self::makeApiUpdateModeToggle('api_update_modes.image.image', __('admin/product_imports/batches.product_edit.fields.image_path')),
                    self::makeApiUpdateModeToggle('api_update_modes.image.sort_order', __('admin/product_imports/batches.product_edit.fields.sort_order')),
                ])
                ->columns(2),
            Section::make(__('admin/product_imports/batches.product_edit.tabs.categories'))
                ->schema([
                    self::makeApiUpdateModeToggle('api_update_modes.product_category.category_name', __('admin/product_imports/batches.product_edit.fields.category_id')),
                ]),
            Section::make(__('admin/product_imports/batches.product_edit.tabs.attributes'))
                ->schema([
                    self::makeApiUpdateModeToggle('api_update_modes.product_attribute.attribute_name', __('admin/product_imports/batches.product_edit.fields.attribute_name')),
                    self::makeApiUpdateModeToggle('api_update_modes.product_attribute.attribute_text', __('admin/product_imports/batches.product_edit.fields.text')),
                ])
                ->columns(2),
            Section::make(__('admin/product_imports/batches.product_edit.tabs.seo'))
                ->schema([
                    self::makeApiUpdateModeToggle('api_update_modes.seo_url.query_key', __('admin/product_imports/batches.product_edit.fields.query_key')),
                    self::makeApiUpdateModeToggle('api_update_modes.seo_url.query_value', __('admin/product_imports/batches.product_edit.fields.query_value')),
                    self::makeApiUpdateModeToggle('api_update_modes.seo_url.keyword', __('admin/product_imports/batches.product_edit.fields.keyword')),
                    self::makeApiUpdateModeToggle('api_update_modes.seo_url.sort_order', __('admin/product_imports/batches.product_edit.fields.sort_order')),
                ])
                ->columns(2),
            Section::make(__('admin/product_imports/batches.product_edit.sections.specials'))
                ->schema([
                    self::makeApiUpdateModeToggle('api_update_modes.special.user_group_id', __('admin/product_imports/batches.product_edit.fields.user_group_id')),
                    self::makeApiUpdateModeToggle('api_update_modes.special.price', __('admin/product_imports/batches.product_edit.fields.price')),
                    self::makeApiUpdateModeToggle('api_update_modes.special.priority', __('admin/product_imports/batches.product_edit.fields.priority')),
                    self::makeApiUpdateModeToggle('api_update_modes.special.date_start', __('admin/product_imports/batches.product_edit.fields.date_start')),
                    self::makeApiUpdateModeToggle('api_update_modes.special.date_end', __('admin/product_imports/batches.product_edit.fields.date_end')),
                ])
                ->columns(2),
            Section::make(__('admin/product_imports/batches.product_edit.sections.discounts'))
                ->schema([
                    self::makeApiUpdateModeToggle('api_update_modes.discount.user_group_id', __('admin/product_imports/batches.product_edit.fields.user_group_id')),
                    self::makeApiUpdateModeToggle('api_update_modes.discount.quantity', __('admin/product_imports/batches.product_edit.fields.quantity')),
                    self::makeApiUpdateModeToggle('api_update_modes.discount.price', __('admin/product_imports/batches.product_edit.fields.price')),
                    self::makeApiUpdateModeToggle('api_update_modes.discount.priority', __('admin/product_imports/batches.product_edit.fields.priority')),
                    self::makeApiUpdateModeToggle('api_update_modes.discount.date_start', __('admin/product_imports/batches.product_edit.fields.date_start')),
                    self::makeApiUpdateModeToggle('api_update_modes.discount.date_end', __('admin/product_imports/batches.product_edit.fields.date_end')),
                ])
                ->columns(2),
        ];
    }

    private static function makeApiUpdateModeToggle(string $state_path, string $label): ToggleButtons
    {
        return ToggleButtons::make($state_path)
            ->label($label)
            ->options([
                'skip'   => __('admin/products/products.api_update.actions.skip'),
                'delete' => __('admin/products/products.api_update.actions.delete'),
                'update' => __('admin/products/products.api_update.actions.update'),
            ])
            ->colors([
                'skip'   => 'gray',
                'delete' => 'danger',
                'update' => 'success',
            ])
            ->icons([
                'skip'   => Heroicon::PauseCircle,
                'delete' => Heroicon::Trash,
                'update' => Heroicon::CheckCircle,
            ])
            ->inline()
            ->nullable()
            ->helperText(__('admin/products/products.api_update.mode_helper'));
    }
}
