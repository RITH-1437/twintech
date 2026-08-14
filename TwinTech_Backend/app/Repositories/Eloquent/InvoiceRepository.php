<?php

namespace App\Repositories\Eloquent;

use App\Models\Invoice;
use App\Repositories\Contracts\InvoiceRepositoryContract;
use Illuminate\Database\Eloquent\Collection;

class InvoiceRepository extends BaseRepository implements InvoiceRepositoryContract
{
    protected function modelClass(): string
    {
        return Invoice::class;
    }

    public function findByStatus(string $status, array $relations = []): Collection
    {
        return $this->model
            ->where('status', $status)
            ->with($relations)
            ->orderBy('issued_at', 'desc')
            ->get();
    }

    public function findByCustomer(int $customerId, array $relations = []): Collection
    {
        return $this->model
            ->where('customer_id', $customerId)
            ->with($relations)
            ->orderBy('issued_at', 'desc')
            ->get();
    }

    public function findByOrder(int $orderId, array $relations = []): Collection
    {
        return $this->model
            ->where('order_id', $orderId)
            ->with($relations)
            ->orderBy('issued_at', 'desc')
            ->get();
    }

    public function findByInvoiceNumber(string $invoiceNumber, array $relations = []): ?Invoice
    {
        return $this->model
            ->where('invoice_number', $invoiceNumber)
            ->with($relations)
            ->first();
    }

    public function updateStatus(int $id, string $status): bool
    {
        return $this->model
            ->where('id', $id)
            ->update(['status' => $status]);
    }
}
