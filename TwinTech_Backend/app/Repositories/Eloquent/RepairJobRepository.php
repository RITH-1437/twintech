<?php

namespace App\Repositories\Eloquent;

use App\Models\RepairJob;
use App\Repositories\Contracts\RepairJobRepositoryContract;
use Illuminate\Database\Eloquent\Collection;

class RepairJobRepository extends BaseRepository implements RepairJobRepositoryContract
{
    protected function modelClass(): string
    {
        return RepairJob::class;
    }

    public function findByJobNumber(string $jobNumber, array $relations = []): ?RepairJob
    {
        return $this->model
            ->where('job_number', $jobNumber)
            ->with($relations)
            ->first();
    }

    public function findByCustomer(int $customerId, array $relations = []): Collection
    {
        return $this->model
            ->where('customer_id', $customerId)
            ->with($relations)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function findByStatus(string $status, array $relations = []): Collection
    {
        return $this->model
            ->where('status', $status)
            ->with($relations)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function findByPriority(string $priority, array $relations = []): Collection
    {
        return $this->model
            ->where('priority', $priority)
            ->with($relations)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function filter(array $filters, array $relations = []): Collection
    {
        $query = $this->model->newQuery();

        foreach ($filters as $key => $value) {
            if ($value !== null && $value !== '') {
                $query->where($key, $value);
            }
        }

        return $query
            ->with($relations)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function updateStatus(int $id, string $status): bool
    {
        return $this->model
            ->where('id', $id)
            ->update(['status' => $status]);
    }
}
