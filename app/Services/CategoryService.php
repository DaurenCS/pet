<?php

namespace App\Services;

use App\Models\Category;

class CategoryService
{
    public function collectCategoryIds(int $categoryId): array
    {
        $ids = [$categoryId];

        $children = Category::where('parent_id', $categoryId)->get();

        foreach ($children as $child) {
            $ids = array_merge($ids, $this->collectCategoryIds($child->id));
        }

        return $ids;
    }
}
