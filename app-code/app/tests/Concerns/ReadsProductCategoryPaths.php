<?php

declare(strict_types=1);

namespace Tests\Concerns;

use App\Models\Categories\Category;
use App\Models\Categories\CategoryDescription;
use App\Models\Products\Product;

trait ReadsProductCategoryPaths
{
    /**
     * @return list<string> Sorted paths of the linked categories, for example 'Electronics > Phones'
     */
    private function productCategoryPaths(): array
    {
        $paths = [];

        foreach (Product::query()->sole()->categories()->get() as $category) {
            $names = [];

            for ($level = $category; $level instanceof Category; $level = $level->parent()->first()) {
                array_unshift($names, CategoryDescription::query()->where('category_id', $level->id)->sole()->name);
            }

            $paths[] = implode(' > ', $names);
        }

        sort($paths);

        return $paths;
    }
}
