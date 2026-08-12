<?php

namespace App\Repositories\Contracts;

use App\Models\Store;
use Illuminate\Database\Eloquent\Collection;

interface StoreRepositoryContract extends BaseRepositoryContract
{
    public function findBySlugOrName(string $value): ?Store;

    public function employeesOf(string $storeId): Collection;
}
