<?php

namespace App\Repositories\Eloquent;

use App\Models\RepairEvent;
use App\Repositories\Contracts\RepairEventRepositoryContract;
use Illuminate\Database\Eloquent\Collection;

class RepairEventRepository extends BaseRepository implements RepairEventRepositoryContract
{
    protected function modelClass(): string
    {
        return RepairEvent::class;
    }

    public function findByRepairJob(int $repairJobId, array $relations = []): Collection
    {
        return $this->model
            ->where('repair_job_id', $repairJobId)
            ->with($relations)
            ->orderBy('at', 'desc')
            ->get();
    }

    public function findCustomerVisibleByRepairJob(int $repairJobId, array $relations = []): Collection
    {
        return $this->model
            ->where('repair_job_id', $repairJobId)
            ->where('is_customer_visible', true)
            ->with($relations)
            ->orderBy('at', 'desc')
            ->get();
    }
}