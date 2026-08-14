<?php

namespace App\DTO\Response\TicketMessage;

use App\Models\TicketMessage;

class TicketMessageResponseDTO
{
    public function __construct(
        public readonly int $id,
        public readonly int $ticketId,
        public readonly ?int $authorId,
        public readonly ?string $authorName,
        public readonly string $body,
        public readonly bool $isInternal,
        public readonly string $sentAt,
        public readonly string $createdAt,
    ) {}

    public static function fromModel(TicketMessage $message): self
    {
        return new self(
            id: $message->id,
            ticketId: $message->ticket_id,
            authorId: $message->author_id,
            authorName: $message->author?->full_name ?? null,
            body: $message->body,
            isInternal: $message->is_internal,
            sentAt: $message->sent_at?->toIso8601String() ?? '',
            createdAt: $message->created_at?->toIso8601String() ?? '',
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'ticket_id' => $this->ticketId,
            'author_id' => $this->authorId,
            'author_name' => $this->authorName,
            'body' => $this->body,
            'is_internal' => $this->isInternal,
            'sent_at' => $this->sentAt,
            'created_at' => $this->createdAt,
        ];
    }
}