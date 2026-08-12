<?php

namespace App\Repositories\Eloquent;

use App\Models\Employee;
use App\Repositories\Contracts\EmployeeRepositoryContract;
use Illuminate\Database\Eloquent\Collection;

class EmployeeRepository extends BaseRepository implements EmployeeRepositoryContract
{
    protected function modelClass(): string
    {
        return Employee::class;
    }

    public function findByCode(string $code): ?Employee
    {
        return $this->model->newQuery()
            ->where('employee_code', $code)
            ->first();
    }

    public function findByProfileId(string $profileId): ?Employee
    {
        return $this->model->newQuery()
            ->where('profile_id', $profileId)
            ->first();
    }

    public function technicians(array $columns = ['*']): Collection
    {
        return $this->model->newQuery()
            ->where('job_title', 'like', '%technician%')
            ->orWhere('team', 'like', '%technician%')
            ->get($columns);
    }
}
