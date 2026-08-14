<?php

namespace App\Services;

use App\DTO\Request\TicketMessage\CreateTicketMessageRequestDTO;
use App\DTO\Request\TicketMessage\UpdateTicketMessageRequestDTO;
use App\Exceptions\NotFoundException;
use App\Models\TicketMessage;
use App\Repositories\Contracts\SupportTicketRepositoryContract;
use App\Repositories\Contracts\TicketMessageRepositoryContract;
use Illuminate\Database\Eloquent\Collection;

class TicketMessageService extends BaseService
{
    protected TicketMessageRepositoryContract $repository;

    public function __construct(
        TicketMessageRepositoryContract $repository,
        protected SupportTicketRepositoryContract $ticketRepository,
    ) {
        $this->repository = $repository;
    }

    public function show(int $id): TicketMessage
    {
        $message = $this->repository->find($id, ['*'], ['author']);

        if ($message === null) {
            throw new NotFoundException('Ticket message not found');
        }

        return $message;
    }

    public function listForTicket(int $ticketId, bool $publicOnly = false): Collection
    {
        return $this->repository->findByTicket($ticketId, $publicOnly, ['author']);
    }

    public function create(CreateTicketMessageRequestDTO $dto): TicketMessage
    {
        $ticket = $this->ticketRepository->find($dto->ticketId);

        if ($ticket === null) {
            throw new NotFoundException('Support ticket not found');
        }

        if ($ticket->status === 'closed') {
            throw new \Exception('Cannot add messages to a closed ticket');
        }

        $attributes = $dto->toArray();
        $attributes['sent_at'] = now();

        $message = $this->repository->create($attributes);

        if ($dto->isStaff && $ticket->first_response_at === null) {
            $this->ticketRepository->update($ticket->id, ['first_response_at' => now()]);
        }

        return $message;
    }

    public function update(int $id, UpdateTicketMessageRequestDTO $dto): TicketMessage
    {
        $this->show($id);

        $this->repository->update($id, $dto->toArray());

        return $this->show($id);
    }

    public function destroy(int $id): void
    {
        $this->show($id);

        $this->repository->delete($id);
    }

    public function ticketBelongsToCustomer(int $ticketId, int $customerId): bool
    {
        $ticket = $this->ticketRepository->find($ticketId);

        return $ticket !== null && (int) $ticket->customer_id === $customerId;
    }
}