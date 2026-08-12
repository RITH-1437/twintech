<?php

namespace App\Repositories\Eloquent;

use App\Models\Category;
use App\Repositories\Contracts\CategoryRepositoryContract;
use Illuminate\Database\Eloquent\Collection;

class CategoryRepository extends BaseRepository implements CategoryRepositoryContract
{
    protected function modelClass(): string
    {
        return Category::class;
    }

    public function findBySlug(string $slug): ?Category
    {
        return $this->model->newQuery()
            ->where('slug', $slug)
            ->first();
    }

    public function childrenOf(string $parentId): Collection
    {
        return $this->model->newQuery()
            ->where('parent_id', $parentId)
            ->orderBy('sort_order')
            ->get();
    }
}
