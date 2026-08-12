<?php

namespace App\Repositories\Contracts;

use App\Models\Category;
use Illuminate\Database\Eloquent\Collection;

interface CategoryRepositoryContract extends BaseRepositoryContract
{
    public function findBySlug(string $slug): ?Category;

    public function childrenOf(string $parentId): Collection;
}
