<?php

namespace App\Repositories\Contracts;

use App\Models\WarrantyClaim;
use Illuminate\Database\Eloquent\Collection;

interface WarrantyClaimRepositoryContract extends BaseRepositoryContract
{
    public function findByClaimCode(string $claimCode, array $relations = []): ?WarrantyClaim;

    public function findByCustomer(int $customerId, array $relations = []): Collection;

    public function findByStatus(string $status, array $relations = []): Collection;

    public function filter(array $filters, array $relations = []): Collection;

    public function updateStatus(int $id, string $status): bool;
}