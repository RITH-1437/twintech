<?php

namespace App\Repositories\Eloquent;

use App\Models\RepairPart;
use App\Repositories\Contracts\RepairPartRepositoryContract;
use Illuminate\Database\Eloquent\Collection;

class RepairPartRepository extends BaseRepository implements RepairPartRepositoryContract
{
    protected function modelClass(): string
    {
        return RepairPart::class;
    }

    public function findByRepairJob(int $repairJobId, array $relations = []): Collection
    {
        return $this->model
            ->where('repair_job_id', $repairJobId)
            ->with($relations)
            ->get();
    }
}