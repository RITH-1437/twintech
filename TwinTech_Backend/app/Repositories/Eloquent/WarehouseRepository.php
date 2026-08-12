<?php

namespace App\Repositories\Eloquent;

use App\Models\Warehouse;
use App\Repositories\Contracts\WarehouseRepositoryContract;

class WarehouseRepository extends BaseRepository implements WarehouseRepositoryContract
{
    protected function modelClass(): string
    {
        return Warehouse::class;
    }

    public function findByCode(string $code): ?Warehouse
    {
        return $this->model->newQuery()
            ->where('code', $code)
            ->first();
    }
}
