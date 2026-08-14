<?php

namespace App\Repositories\Contracts;

use App\Models\SupportTicket;
use Illuminate\Database\Eloquent\Collection;

interface SupportTicketRepositoryContract extends BaseRepositoryContract
{
    public function findByCustomer(int $customerId, array $relations = []): Collection;

    public function findByCode(string $ticketCode, array $relations = []): ?SupportTicket;

    public function filter(array $filters, array $relations = []): Collection;

    public function updateStatus(int $id, string $status): bool;
}
