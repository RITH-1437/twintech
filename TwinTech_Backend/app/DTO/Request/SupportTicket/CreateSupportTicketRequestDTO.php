<?php

namespace App\DTO\Request\SupportTicket;

use Illuminate\Http\Request;

class CreateSupportTicketRequestDTO
{
    public function __construct(
        public readonly int $customerId,
        public readonly string $subject,
        public readonly string $channel,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            customerId: (int) $request->input('customer_id'),
            subject: (string) $request->input('subject'),
            channel: (string) $request->input('channel'),
        );
    }

    public function toArray(): array
    {
        return [
            'customer_id' => $this->customerId,
            'subject' => $this->subject,
            'channel' => $this->channel,
        ];
    }
}