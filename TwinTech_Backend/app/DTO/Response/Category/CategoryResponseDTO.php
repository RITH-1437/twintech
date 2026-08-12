<?php

namespace App\DTO\Response\Category;

use App\Models\Category;

class CategoryResponseDTO
{
    public static function fromCategory(Category $category): array
    {
        return [
            'id' => $category->id,
            'slug' => $category->slug,
            'name' => $category->name,
            'parent_id' => $category->parent_id,
            'icon' => $category->icon,
            'sort_order' => $category->sort_order,
            'created_at' => $category->created_at?->toISOString(),
            'updated_at' => $category->updated_at?->toISOString(),
        ];
    }
}
