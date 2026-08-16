<?php

namespace App\Repositories\Eloquent;

use App\Models\Order;
use App\Repositories\Contracts\OrderRepositoryContract;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class OrderRepository extends BaseRepository implements OrderRepositoryContract
{
    protected function modelClass(): string
    {
        return Order::class;
    }

    public function findByCustomer(int $customerId, array $relations = []): Collection
    {
        return $this->model
            ->where('customer_id', $customerId)
            ->with($relations)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function findByOrderNumber(string $orderNumber, array $relations = []): ?Order
    {
        return $this->model
            ->where('order_number', $orderNumber)
            ->with($relations)
            ->first();
    }

    public function updateStatus(int $id, string $status): bool
    {
        return $this->model
            ->where('id', $id)
            ->update(['status' => $status]);
    }

    public function filterByStatus(string $status, array $relations = []): Collection
    {
        return $this->model
            ->where('status', $status)
            ->with($relations)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function paginateByStatus(string $status, int $perPage = 20, array $relations = []): LengthAwarePaginator
    {
        return $this->model
            ->where('status', $status)
            ->with($relations)
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    public function filterByDateRange(string $from, string $to, array $relations = []): Collection
    {
        return $this->model
            ->whereBetween('created_at', [$from, $to])
            ->with($relations)
            ->orderBy('created_at', 'desc')
            ->get();
    }
}
