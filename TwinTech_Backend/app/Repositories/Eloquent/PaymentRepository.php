<?php

namespace App\Repositories\Eloquent;

use App\Models\Payment;
use App\Repositories\Contracts\PaymentRepositoryContract;
use Illuminate\Database\Eloquent\Collection;

class PaymentRepository extends BaseRepository implements PaymentRepositoryContract
{
    protected function modelClass(): string
    {
        return Payment::class;
    }

    public function findByStatus(string $status, array $relations = []): Collection
    {
        return $this->model
            ->where('status', $status)
            ->with($relations)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function findByMethod(string $method, array $relations = []): Collection
    {
        return $this->model
            ->where('method', $method)
            ->with($relations)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function findByOrder(int $orderId, array $relations = []): Collection
    {
        return $this->model
            ->where('order_id', $orderId)
            ->with($relations)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function findByTranId(string $tranId): ?Payment
    {
        return $this->model
            ->where('tran_id', $tranId)
            ->first();
    }

    public function updateStatus(int $id, string $status): bool
    {
        return $this->model
            ->where('id', $id)
            ->update(['status' => $status]);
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
