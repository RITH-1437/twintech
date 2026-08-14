<?php

namespace App\Repositories\Eloquent;

use App\Models\WarrantyClaim;
use App\Repositories\Contracts\WarrantyClaimRepositoryContract;
use Illuminate\Database\Eloquent\Collection;

class WarrantyClaimRepository extends BaseRepository implements WarrantyClaimRepositoryContract
{
    protected function modelClass(): string
    {
        return WarrantyClaim::class;
    }

    public function findByClaimCode(string $claimCode, array $relations = []): ?WarrantyClaim
    {
        return $this->model
            ->where('claim_code', $claimCode)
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