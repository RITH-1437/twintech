<?php

namespace App\Repositories\Eloquent;

use App\Models\Store;
use App\Repositories\Contracts\StoreRepositoryContract;
use Illuminate\Database\Eloquent\Collection;

class StoreRepository extends BaseRepository implements StoreRepositoryContract
{
    protected function modelClass(): string
    {
        return Store::class;
    }

    public function findBySlugOrName(string $value): ?Store
    {
        return $this->model->newQuery()
            ->where('name', $value)
            ->first();
    }

    public function employeesOf(string $storeId): Collection
    {
        return $this->model->newQuery()
            ->findOrFail($storeId)
            ->employees()
            ->with('profile')
            ->get();
    }
}
