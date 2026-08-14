<?php

namespace App\Repositories\Eloquent;

use App\Models\Service;
use App\Repositories\Contracts\ServiceRepositoryContract;
use Illuminate\Database\Eloquent\Collection;

class ServiceRepository extends BaseRepository implements ServiceRepositoryContract
{
    protected function modelClass(): string
    {
        return Service::class;
    }

    public function findBySlug(string $slug, array $relations = []): ?Service
    {
        return $this->model
            ->where('slug', $slug)
            ->with($relations)
            ->first();
    }

    public function findActive(array $relations = []): Collection
    {
        return $this->model
            ->where('is_active', true)
            ->with($relations)
            ->orderBy('title', 'asc')
            ->get();
    }

    public function setActive(int $id, bool $active): bool
    {
        return $this->model
            ->where('id', $id)
            ->update(['is_active' => $active]);
    }
}
