<?php

namespace App\Services;

use App\DTO\Request\Employee\EmployeeRequestDTO;
use App\DTO\Request\Employee\UpdateEmployeeRequestDTO;
use App\DTO\Request\Employee\UpdateEmployeeStatusDTO;
use App\Exceptions\NotFoundException;
use App\Models\Employee;
use App\Repositories\Contracts\EmployeeRepositoryContract;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class EmployeeService extends BaseService
{
    protected EmployeeRepositoryContract $repository;

    public function __construct(EmployeeRepositoryContract $repository)
    {
        $this->repository = $repository;
    }

    public function paginate(int $perPage = 20): LengthAwarePaginator
    {
        return $this->repository->newQuery()
            ->with('profile', 'store')
            ->paginate($perPage);
    }

    public function show(int $id): Employee
    {
        $employee = $this->repository->find($id, ['*'], ['profile', 'store']);

        if ($employee === null) {
            throw new NotFoundException('Employee not found');
        }

        return $employee;
    }

    public function create(EmployeeRequestDTO $dto): Employee
    {
        return $this->repository->create($dto->toArray());
    }

    public function update(int $id, UpdateEmployeeRequestDTO $dto): Employee
    {
        $employee = $this->repository->update($id, $dto->toArray());

        if ($employee === null) {
            throw new NotFoundException('Employee not found');
        }

        return $employee;
    }

    public function delete(int $id): void
    {
        $deleted = $this->repository->delete($id);

        if (! $deleted) {
            throw new NotFoundException('Employee not found');
        }
    }

    public function updateStatus(int $id, UpdateEmployeeStatusDTO $dto): Employee
    {
        $employee = $this->repository->update($id, ['status' => $dto->status]);

        if ($employee === null) {
            throw new NotFoundException('Employee not found');
        }

        return $employee;
    }

    public function performance(int $id): array
    {
        $employee = $this->show($id);

        return [
            'employee_code' => $employee->employee_code,
            'rating' => $employee->rating,
            'jobs_completed' => $employee->jobs_completed,
            'status' => $employee->status,
        ];
    }

    public function technicians(): Collection
    {
        return $this->repository->newQuery()
            ->with('profile')
            ->where('job_title', 'ilike', '%technician%')
            ->orWhere('team', 'ilike', '%technician%')
            ->get();
    }
}
