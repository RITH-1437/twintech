<?php

namespace App\DTO\Response\SupportTicket;

use App\DTO\Response\TicketMessage\TicketMessageResponseDTO;
use App\Models\SupportTicket;

class SupportTicketResponseDTO
{
    public function __construct(
        public readonly int $id,
        public readonly string $ticketCode,
        public readonly int $customerId,
        public readonly ?string $customerName,
        public readonly string $subject,
        public readonly string $channel,
        public readonly string $status,
        public readonly ?int $assignedTo,
        public readonly ?string $assignedAgentName,
        public readonly ?string $firstResponseAt,
        public readonly string $openedAt,
        public readonly ?array $messages,
        public readonly string $createdAt,
    ) {}

    public static function fromModel(SupportTicket $ticket): self
    {
        return new self(
            id: $ticket->id,
            ticketCode: $ticket->ticket_code,
            customerId: $ticket->customer_id,
            customerName: $ticket->customer?->profile?->full_name ?? null,
            subject: $ticket->subject,
            channel: $ticket->channel,
            status: $ticket->status,
            assignedTo: $ticket->assigned_to,
            assignedAgentName: $ticket->assignedAgent?->profile?->full_name ?? null,
            firstResponseAt: $ticket->first_response_at?->toIso8601String(),
            openedAt: $ticket->opened_at?->toIso8601String() ?? '',
            messages: $ticket->relationLoaded('messages')
                ? $ticket->messages->map(fn ($m) => TicketMessageResponseDTO::fromModel($m)->toArray())->all()
                : null,
            createdAt: $ticket->created_at?->toIso8601String() ?? '',
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'ticket_code' => $this->ticketCode,
            'customer_id' => $this->customerId,
            'customer_name' => $this->customerName,
            'subject' => $this->subject,
            'channel' => $this->channel,
            'status' => $this->status,
            'assigned_to' => $this->assignedTo,
            'assigned_agent_name' => $this->assignedAgentName,
            'first_response_at' => $this->firstResponseAt,
            'opened_at' => $this->openedAt,
            'messages' => $this->messages,
            'created_at' => $this->createdAt,
        ];
    }
}