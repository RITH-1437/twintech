<?php

namespace App\Repositories\Contracts;

use App\Models\PaywayBatch;

interface PaywayBatchRepositoryContract extends BaseRepositoryContract
{
    public function findByStatus(string $status, array $relations = []);

    public function findByBatchCode(string $batchCode): ?PaywayBatch;

    public function updateStatus(int $id, string $status): bool;

    public function transactions(int $batchId, array $relations = []);
}
