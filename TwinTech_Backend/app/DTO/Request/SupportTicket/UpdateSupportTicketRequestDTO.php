<?php

namespace App\DTO\Request\SupportTicket;

use Illuminate\Http\Request;

class UpdateSupportTicketRequestDTO
{
    public function __construct(
        public readonly ?string $subject,
        public readonly ?string $channel,
        public readonly ?int $assignedTo,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            subject: $request->input('subject'),
            channel: $request->input('channel'),
            assignedTo: $request->filled('assigned_to') ? (int) $request->input('assigned_to') : null,
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'subject' => $this->subject,
            'channel' => $this->channel,
            'assigned_to' => $this->assignedTo,
        ], fn ($value) => $value !== null);
    }
}