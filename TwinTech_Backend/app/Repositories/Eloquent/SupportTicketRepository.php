<?php

namespace App\Repositories\Eloquent;

use App\Models\SupportTicket;
use App\Repositories\Contracts\SupportTicketRepositoryContract;
use Illuminate\Database\Eloquent\Collection;

class SupportTicketRepository extends BaseRepository implements SupportTicketRepositoryContract
{
    protected function modelClass(): string
    {
        return SupportTicket::class;
    }

    public function findByCustomer(int $customerId, array $relations = []): Collection
    {
        return $this->model
            ->where('customer_id', $customerId)
            ->with($relations)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function findByCode(string $ticketCode, array $relations = []): ?SupportTicket
    {
        return $this->model
            ->where('ticket_code', $ticketCode)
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