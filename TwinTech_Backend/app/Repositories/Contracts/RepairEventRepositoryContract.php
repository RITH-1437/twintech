<?php

namespace App\Repositories\Contracts;

use App\Models\RepairEvent;
use Illuminate\Database\Eloquent\Collection;

interface RepairEventRepositoryContract extends BaseRepositoryContract
{
    public function findByRepairJob(int $repairJobId, array $relations = []): Collection;

    public function findCustomerVisibleByRepairJob(int $repairJobId, array $relations = []): Collection;
}