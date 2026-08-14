<?php

namespace App\Repositories\Eloquent;

use App\Models\Plan;
use App\Repositories\Contracts\PlanRepositoryContract;
use Illuminate\Database\Eloquent\Collection;

class PlanRepository extends BaseRepository implements PlanRepositoryContract
{
    protected function modelClass(): string
    {
        return Plan::class;
    }

    public function allOrdered(array $relations = []): Collection
    {
        return $this->model
            ->with($relations)
            ->orderBy('sort_order', 'asc')
            ->get();
    }

    public function toggleFeatured(int $id, bool $featured): bool
    {
        return (bool) $this->model
            ->where('id', $id)
            ->update(['is_featured' => $featured]);
    }
}