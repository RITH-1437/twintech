<?php

namespace App\Repositories\Eloquent;

use App\Models\Warranty;
use App\Repositories\Contracts\WarrantyRepositoryContract;
use Illuminate\Database\Eloquent\Collection;

class WarrantyRepository extends BaseRepository implements WarrantyRepositoryContract
{
    protected function modelClass(): string
    {
        return Warranty::class;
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

    public function findBySerial(string $serial, array $relations = []): ?Warranty
    {
        return $this->model
            ->where('serial', $serial)
            ->with($relations)
            ->first();
    }

    public function findActiveBySerial(string $serial, array $relations = []): ?Warranty
    {
        return $this->model
            ->where('serial', $serial)
            ->where('status', 'active')
            ->where('covered_until', '>', now())
            ->with($relations)
            ->first();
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