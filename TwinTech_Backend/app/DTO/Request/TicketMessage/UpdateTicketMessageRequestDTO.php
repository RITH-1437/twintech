<?php

namespace App\DTO\Request\TicketMessage;

use Illuminate\Http\Request;

class UpdateTicketMessageRequestDTO
{
    public function __construct(
        public readonly ?string $body,
        public readonly ?bool $isInternal,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            body: $request->input('body'),
            isInternal: $request->has('is_internal') ? (bool) $request->input('is_internal') : null,
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'body' => $this->body,
            'is_internal' => $this->isInternal,
        ], fn ($value) => $value !== null);
    }
}