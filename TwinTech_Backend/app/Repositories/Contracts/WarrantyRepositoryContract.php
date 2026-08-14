<?php

namespace App\Repositories\Contracts;

use App\Models\Warranty;
use Illuminate\Database\Eloquent\Collection;

interface WarrantyRepositoryContract extends BaseRepositoryContract
{
    public function findByCustomer(int $customerId, array $relations = []): Collection;

    public function findByStatus(string $status, array $relations = []): Collection;

    public function findBySerial(string $serial, array $relations = []): ?Warranty;

    public function findActiveBySerial(string $serial, array $relations = []): ?Warranty;

    public function filter(array $filters, array $relations = []): Collection;

    public function updateStatus(int $id, string $status): bool;
}