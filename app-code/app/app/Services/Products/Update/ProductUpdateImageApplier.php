<?php

declare(strict_types=1);

namespace App\Services\Products\Update;

use App\Models\Products\ProductImage;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Applies the image of one document row to the local product: changes the named image, or adds a new one.
 *
 * The shop knows an image only by its path, so rows with the same path are one image.
 */
class ProductUpdateImageApplier
{
    /**
     * @param  array{fields?:array<string,array{action:string,value:mixed}>,current_image?:string}  $sheet
     * @return list<string>  Paths of the image before and after the change
     */
    public function apply(int $product_id, array $sheet): array
    {
        if ($product_id <= 0) {
            return [];
        }

        $fields       = $sheet['fields'] ?? [];
        $current_path = $sheet['current_image'] ?? '';
        $image_field  = ProductUpdateSheet::resolveSheetFieldInstruction($fields, 'image');
        $image_action = $image_field['action'] ?? 'no_change';
        $sort_order   = $image_action === 'delete' ? null : $this->readSortOrder($fields);
        $images       = ProductImage::query()->where('product_id', $product_id)->orderBy('id')->get();

        // A wrong path fails the row even when nothing changes: the operator meant another image.
        $current_images = $current_path !== '' ? $this->findCurrentImages($images, $current_path) : null;

        if ($image_action === 'set') {
            $new_path = Str::trim(string_value($image_field['value'] ?? null));

            return $current_images === null
                ? $this->add($product_id, $images, $new_path, $sort_order)
                : $this->replace($images, $current_images, $current_path, $new_path, $sort_order);
        }

        if ($image_action !== 'delete' && $sort_order === null) {
            return [];
        }

        if ($current_images === null) {
            throw new RuntimeException('Fill in "Current Image" on the sheet "Image": the row does not say which image it changes.');
        }

        if ($image_action === 'delete') {
            ProductImage::query()->whereKey($current_images->modelKeys())->delete();
        } else {
            ProductImage::query()->whereKey($current_images->modelKeys())->update(['sort_order' => $sort_order]);
        }

        return [$current_path];
    }

    /**
     * @param  Collection<int, ProductImage>  $images
     * @return list<string>
     */
    private function add(int $product_id, Collection $images, string $path, ?int $sort_order): array
    {
        $same_images = $this->withPath($images, $path);

        if ($same_images->isEmpty()) {
            ProductImage::query()->create([
                'product_id' => $product_id,
                'image'      => $path,
                'sort_order' => $sort_order ?? 0,
            ]);
        } elseif ($sort_order !== null) {
            ProductImage::query()->whereKey($same_images->modelKeys())->update(['sort_order' => $sort_order]);
        }

        return [$path];
    }

    /**
     * @param  Collection<int, ProductImage>  $images
     * @param  Collection<int, ProductImage>  $current_images
     * @return list<string>
     */
    private function replace(Collection $images, Collection $current_images, string $current_path, string $new_path, ?int $sort_order): array
    {
        $order_update = $sort_order === null ? [] : ['sort_order' => $sort_order];

        if ($new_path === $current_path) {
            if ($order_update !== []) {
                ProductImage::query()->whereKey($current_images->modelKeys())->update($order_update);
            }

            return [$current_path];
        }

        if ($this->withPath($images, $new_path)->isNotEmpty()) {
            throw new RuntimeException('The product already has the image "' . $new_path . '", so it cannot replace "' . $current_path . '".');
        }

        $current_images->first()?->update(['image' => $new_path, ...$order_update]);
        ProductImage::query()->whereKey($current_images->slice(1)->modelKeys())->delete();

        return [$current_path, $new_path];
    }

    /**
     * @param  Collection<int, ProductImage>  $images
     * @return Collection<int, ProductImage>
     */
    private function findCurrentImages(Collection $images, string $path): Collection
    {
        $current_images = $this->withPath($images, $path);

        if ($current_images->isEmpty()) {
            throw new RuntimeException('The product has no image "' . $path . '" from the column "Current Image".');
        }

        return $current_images;
    }

    /**
     * @param  Collection<int, ProductImage>  $images
     * @return Collection<int, ProductImage>
     */
    private function withPath(Collection $images, string $path): Collection
    {
        return $images->filter(static fn (ProductImage $image): bool => Str::trim((string) $image->image) === $path);
    }

    /**
     * @param  array<string,array{action:string,value:mixed}>  $fields
     */
    private function readSortOrder(array $fields): ?int
    {
        $sort_field = ProductUpdateSheet::resolveSheetFieldInstruction($fields, 'sort_order');

        return match ($sort_field['action'] ?? 'no_change') {
            'set'    => (int) ProductUpdateSheet::number('Image', 'Sort Order', $sort_field['value'] ?? null),
            'delete' => 0,
            default  => null,
        };
    }
}
