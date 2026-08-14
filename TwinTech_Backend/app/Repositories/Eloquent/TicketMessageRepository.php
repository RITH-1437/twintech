<?php

namespace App\Repositories\Eloquent;

use App\Models\TicketMessage;
use App\Repositories\Contracts\TicketMessageRepositoryContract;
use Illuminate\Database\Eloquent\Collection;

class TicketMessageRepository extends BaseRepository implements TicketMessageRepositoryContract
{
    protected function modelClass(): string
    {
        return TicketMessage::class;
    }

    public function findByTicket(int $ticketId, bool $publicOnly = false, array $relations = []): Collection
    {
        $query = $this->model
            ->where('ticket_id', $ticketId);

        if ($publicOnly) {
            $query->where('is_internal', false);
        }

        return $query
            ->with($relations)
            ->orderBy('sent_at', 'asc')
            ->get();
    }
}