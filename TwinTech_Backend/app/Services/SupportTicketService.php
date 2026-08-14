<?php

namespace App\Services;

use App\DTO\Request\SupportTicket\CreateSupportTicketRequestDTO;
use App\DTO\Request\SupportTicket\UpdateSupportTicketRequestDTO;
use App\Exceptions\NotFoundException;
use App\Models\SupportTicket;
use App\Repositories\Contracts\CustomerRepositoryContract;
use App\Repositories\Contracts\EmployeeRepositoryContract;
use App\Repositories\Contracts\SupportTicketRepositoryContract;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Str;

class SupportTicketService extends BaseService
{
    protected SupportTicketRepositoryContract $repository;

    public function __construct(
        SupportTicketRepositoryContract $repository,
        protected CustomerRepositoryContract $customerRepository,
        protected EmployeeRepositoryContract $employeeRepository,
    ) {
        $this->repository = $repository;
    }

    public function all(array $filters = []): Collection
    {
        return $this->repository->filter($filters, $this->relations(false));
    }

    public function show(int $id): SupportTicket
    {
        $ticket = $this->repository->find($id, ['*'], $this->relations(false));

        if ($ticket === null) {
            throw new NotFoundException('Support ticket not found');
        }

        return $ticket;
    }

    public function showByCode(string $ticketCode, bool $publicMessages = false): SupportTicket
    {
        $ticket = $this->repository->findByCode($ticketCode, $this->relations($publicMessages));

        if ($ticket === null) {
            throw new NotFoundException('Support ticket not found');
        }

        return $ticket;
    }

    public function getCustomerTickets(int $customerId): Collection
    {
        return $this->repository->findByCustomer($customerId, $this->relations(true));
    }

    public function create(CreateSupportTicketRequestDTO $dto): SupportTicket
    {
        $this->assertCustomerExists($dto->customerId);

        $attributes = $dto->toArray();
        $attributes['ticket_code'] = $this->generateTicketCode();
        $attributes['status'] = 'open';
        $attributes['opened_at'] = now();

        return $this->repository->create($attributes);
    }

    public function update(int $id, UpdateSupportTicketRequestDTO $dto): SupportTicket
    {
        $ticket = $this->show($id);

        if ($ticket->status === 'closed') {
            throw new \Exception('Closed tickets cannot be updated');
        }

        $this->repository->update($id, $dto->toArray());

        return $this->show($id);
    }

    public function assign(int $id, int $employeeId): SupportTicket
    {
        $ticket = $this->show($id);

        if ($ticket->status === 'closed') {
            throw new \Exception('Closed tickets cannot be assigned');
        }

        if ($this->employeeRepository->find($employeeId) === null) {
            throw new NotFoundException('Employee not found');
        }

        $this->repository->update($id, ['assigned_to' => $employeeId]);

        if ($ticket->status === 'open') {
            $this->repository->updateStatus($id, 'processing');
        }

        return $this->show($id);
    }

    public function resolve(int $id): SupportTicket
    {
        $ticket = $this->show($id);

        if (! in_array($ticket->status, ['open', 'processing'])) {
            throw new \Exception('Only open or processing tickets can be resolved');
        }

        $this->repository->updateStatus($id, 'completed');

        return $this->show($id);
    }

    public function close(int $id): SupportTicket
    {
        $ticket = $this->show($id);

        if ($ticket->status === 'closed') {
            throw new \Exception('Ticket has already been closed');
        }

        $this->repository->updateStatus($id, 'closed');

        return $this->show($id);
    }

    public function reopen(int $id, bool $publicMessages = false): SupportTicket
    {
        $ticket = $this->repository->find($id, ['*'], $this->relations($publicMessages));

        if ($ticket === null) {
            throw new NotFoundException('Support ticket not found');
        }

        if (! in_array($ticket->status, ['closed', 'completed'])) {
            throw new \Exception('Only closed or completed tickets can be reopened');
        }

        $this->repository->updateStatus($id, 'open');

        return $this->showByCode($ticket->ticket_code, $publicMessages);
    }

    protected function relations(bool $publicMessages): array
    {
        return [
            'customer.profile',
            'assignedAgent.profile',
            'messages' => function ($query) use ($publicMessages) {
                if ($publicMessages) {
                    $query->where('is_internal', false);
                }
            },
        ];
    }

    protected function generateTicketCode(): string
    {
        return 'TKT-' . strtoupper(Str::random(10));
    }

    protected function assertCustomerExists(int $customerId): void
    {
        if ($this->customerRepository->find($customerId) === null) {
            throw new NotFoundException('Customer not found');
        }
    }
}