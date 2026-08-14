<?php

namespace App\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;

interface PlanRepositoryContract extends BaseRepositoryContract
{
    public function allOrdered(array $relations = []): Collection;

    public function toggleFeatured(int $id, bool $featured): bool;
}