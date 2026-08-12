<?php

namespace App\Repositories\Eloquent;

use App\Models\Supplier;
use App\Repositories\Contracts\SupplierRepositoryContract;

class SupplierRepository extends BaseRepository implements SupplierRepositoryContract
{
    protected function modelClass(): string
    {
        return Supplier::class;
    }

    public function findByCode(string $code): ?Supplier
    {
        return $this->model->newQuery()
            ->where('code', $code)
            ->first();
    }
}
