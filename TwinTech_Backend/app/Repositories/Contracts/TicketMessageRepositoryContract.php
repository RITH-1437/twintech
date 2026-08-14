<?php

namespace App\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;

interface TicketMessageRepositoryContract extends BaseRepositoryContract
{
    public function findByTicket(int $ticketId, bool $publicOnly = false, array $relations = []): Collection;
}