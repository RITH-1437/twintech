<?php

namespace App\Repositories\Contracts;

use App\Models\RepairPart;
use Illuminate\Database\Eloquent\Collection;

interface RepairPartRepositoryContract extends BaseRepositoryContract
{
    public function findByRepairJob(int $repairJobId, array $relations = []): Collection;
}