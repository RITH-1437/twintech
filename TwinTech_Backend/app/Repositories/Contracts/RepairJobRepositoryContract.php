<?php

namespace App\Repositories\Contracts;

use App\Models\RepairJob;

interface RepairJobRepositoryContract extends BaseRepositoryContract
{
    public function findByJobNumber(string $jobNumber, array $relations = []): ?RepairJob;

    public function findByCustomer(int $customerId, array $relations = []);

    public function findByStatus(string $status, array $relations = []);

    public function findByPriority(string $priority, array $relations = []);

    public function filter(array $filters, array $relations = []);

    public function updateStatus(int $id, string $status): bool;
}