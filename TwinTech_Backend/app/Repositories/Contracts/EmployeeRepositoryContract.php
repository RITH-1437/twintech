<?php

namespace App\Repositories\Contracts;

use App\Models\Employee;
use Illuminate\Database\Eloquent\Collection;

interface EmployeeRepositoryContract extends BaseRepositoryContract
{
    public function findByCode(string $code): ?Employee;

    public function findByProfileId(string $profileId): ?Employee;

    public function technicians(array $columns = ['*']): Collection;
}
