<?php

namespace App\DTO\Request\TicketMessage;

use Illuminate\Http\Request;

class CreateTicketMessageRequestDTO
{
    public function __construct(
        public readonly int $ticketId,
        public readonly int $authorId,
        public readonly string $body,
        public readonly bool $isInternal,
        public readonly bool $isStaff,
    ) {}

    public static function fromRequest(Request $request, int $ticketId, int $authorId, bool $isInternal, bool $isStaff): self
    {
        return new self(
            ticketId: $ticketId,
            authorId: $authorId,
            body: (string) $request->input('body'),
            isInternal: $isInternal,
            isStaff: $isStaff,
        );
    }

    public function toArray(): array
    {
        return [
            'ticket_id' => $this->ticketId,
            'author_id' => $this->authorId,
            'body' => $this->body,
            'is_internal' => $this->isInternal,
        ];
    }
}