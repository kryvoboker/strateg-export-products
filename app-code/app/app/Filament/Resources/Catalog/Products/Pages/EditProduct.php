<?php

declare(strict_types=1);

namespace App\Filament\Resources\Catalog\Products\Pages;

use App\Filament\Resources\Catalog\Products\ProductResource;
use App\Filament\Resources\Catalog\Products\Schemas\UpdateImageChoice;
use App\Filament\Resources\Catalog\Products\Schemas\UpdateLanguageChoice;
use App\Models\Products\Product;
use App\Models\Products\ProductShop;
use App\Services\Products\ProductEditPersistenceService;
use App\Services\Products\ProductEditStateBuilderService;
use App\Services\Products\ProductUpdateInstructionsBuilder;
use App\Services\Products\ProductUpdateQueueService;
use Exception;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Throwable;

class EditProduct extends EditRecord
{
    protected static string $resource = ProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('updateProductViaApi')
                ->label(__('admin/products/products.actions.update_product_via_api'))
                ->icon(Heroicon::ArrowPathRoundedSquare)
                ->color('success')
                ->requiresConfirmation()
                ->action('saveAndQueueProductUpdateViaApi'),
            ...parent::getFormActions(),
        ];
    }

    /**
     * @throws Throwable
     */
    public function saveAndQueueProductUpdateViaApi(): void
    {
        // The choice is made for the shops that the product had when the page showed it.
        $touched_rows = $this->record instanceof Product
            ? UpdateLanguageChoice::resolveTouchedRows(array_value($this->data), UpdateLanguageChoice::productShopIds($this->record))
            : [];

        if ($touched_rows === null) {
            return;
        }

        try {
            $this->data = $this->sanitizeAttributesSelectionBeforeSave(is_array($this->data) ? $this->data : []);
            $this->save(false);
        } catch (Throwable $e) {
            Notification::make()
                ->title(__('admin/products/products.errors.product_save_before_update_by_api'))
                ->body($e->getMessage())
                ->danger()
                ->send();

            return;
        }

        if (! $this->record instanceof Product) {
            return;
        }

        $touched_images = UpdateImageChoice::resolveTouchedRows(array_value($this->data), $this->record);

        if ($touched_images === null) {
            return;
        }

        $summary = $this->queueProductUpdateViaApi($this->record->refresh(), [...$touched_rows, ...$touched_images]);

        if (($summary['updates_queued'] ?? 0) > 0) {
            Notification::make()
                ->title(__('admin/products/products.messages.item_update_queued'))
                ->body(__('admin/products/products.messages.item_update_result', $summary))
                ->success()
                ->send();

            return;
        }

        Notification::make()
            ->title(__('admin/products/products.messages.item_update_not_queued'))
            ->body(__('admin/products/products.messages.item_update_result', $summary))
            ->warning()
            ->send();
    }

    /**
     * @param  array<string, mixed>  $form_data
     * @return array<string, mixed>
     */
    private function sanitizeAttributesSelectionBeforeSave(array $form_data): array
    {
        $selected_by_language = Arr::get($form_data, 'attributes_selected_by_language', []);
        $custom_by_language   = Arr::get($form_data, 'attributes_custom_by_language', []);

        if (! is_array($selected_by_language) || ! is_array($custom_by_language)) {
            return $form_data;
        }

        foreach ($selected_by_language as $shop_language_id => $selected_attribute_ids) {
            if (! is_array($selected_attribute_ids)) {
                continue;
            }

            $custom_rows = $custom_by_language[$shop_language_id] ?? null;
            if (! is_array($custom_rows)) {
                continue;
            }

            $has_custom_attribute_names = collect($custom_rows)
                ->filter(static fn ($row): bool => is_array($row))
                ->contains(static fn (array $row): bool => Str::trim((string) Arr::get($row, 'attribute_name', '')) !== '');

            if (! $has_custom_attribute_names) {
                continue;
            }

            Arr::set($form_data, 'attributes_selected_by_language.'.$shop_language_id, []);
        }

        return $form_data;
    }

    public function renderingHasRelationManagers(): void
    {
        $managers                = $this->getRelationManagers();
        $active_relation_manager = (string) ($this->activeRelationManager ?? '');

        if (array_key_exists($active_relation_manager, $managers)) {
            $this->activeRelationManager = $active_relation_manager;

            return;
        }

        if ($this->hasCombinedRelationManagerTabsWithContent()) {
            $this->activeRelationManager = $active_relation_manager;

            return;
        }

        $this->activeRelationManager = (string) array_key_first($managers);
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        if (! $this->record instanceof Product) {
            return $data;
        }

        $product = Product::query()->with([
            'descriptions',
            'images',
            'categories.descriptions',
            'productToAttributes',
            'specials',
            'discounts',
            'productToManufacturerBrand',
        ])->find((int) $this->record->id);

        if (! $product instanceof Product) {
            return $data;
        }

        return [
            ...$data,
            ...app(ProductEditStateBuilderService::class)->buildForProduct($product),
            UpdateImageChoice::STATE_KEY    => [],
            UpdateLanguageChoice::STATE_KEY => UpdateLanguageChoice::allCodes(UpdateLanguageChoice::productShopIds($product)),
        ];
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        if (! $record instanceof Product) {
            return $record;
        }

        $data                  = $this->sanitizeAttributesSelectionBeforeSave($data);
        $data                  = $this->enforceImmutableProductFields($record, $data);
        $bind_shop_language_id = (int) Arr::get($data, 'bind_shop_language_id', 0);

        DB::transaction(function () use ($record, $data, $bind_shop_language_id): void {
            try {
                $this->persistEditedProductData($record, $data, $bind_shop_language_id);
            } catch (Exception $e) {
                Notification::make()
                    ->title(__('admin/products/products.errors.product_update'))
                    ->body($e->getMessage())
                    ->danger()
                    ->send();

                throw $e;
            }
        });

        return $record->refresh();
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function enforceImmutableProductFields(Product $record, array $data): array
    {
        $data['product_id'] = (int) $record->id;
        $data['model']      = (string) ($record->model ?? '');
        $data['ean']        = (string) ($record->ean ?? '');

        return $data;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function persistEditedProductData(Product $product, array $data, int $default_shop_language_id = 0): void
    {
        app(ProductEditPersistenceService::class)->persist(
            $product,
            $data,
            $default_shop_language_id,
            [
                'sync_external_product_id' => true,
            ],
        );
    }

    /**
     * @param  array<string, list<string>>  $touched_rows
     * @return array<string, int>
     */
    private function queueProductUpdateViaApi(Product $product, array $touched_rows): array
    {
        $summary = [
            'products_total'              => 1,
            'shops_total'                 => 0,
            'updates_queued'              => 0,
            'already_failed'              => 0,
            'already_queued_or_exported'  => 0,
            'skipped_not_bound'           => 0,
            'skipped_without_external_id' => 0,
            'failed_created'              => 0,
            'errors'                      => 0,
        ];

        $form_data           = $this->form->getState();
        $update_instructions = app(ProductUpdateInstructionsBuilder::class)->build(
            $product,
            normalize_array_payload(Arr::get($form_data, 'api_update_modes')),
        );

        if ($update_instructions === []) {
            return $summary;
        }

        $shop_ids = normalize_positive_int_list(ProductShop::query()
            ->where('product_id', (int) $product->id)
            ->pluck('shop_id')
            ->all());

        if ($shop_ids === []) {
            $summary['skipped_not_bound'] = 1;

            return $summary;
        }

        return app(ProductUpdateQueueService::class)->queueForEditProductApi(
            $product,
            $shop_ids,
            $update_instructions,
            is_numeric(auth()->id()) ? (int) auth()->id() : null,
            $touched_rows,
        );
    }
}
