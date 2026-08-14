<?php

namespace App\DTO\Request\RepairJob;

use Illuminate\Http\Request;

class SubmitQuoteRequestDTO
{
    public function __construct(
        public readonly float $quoteAmount,
        public readonly ?string $dueAt,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            quoteAmount: (float) $request->input('quote_amount'),
            dueAt: $request->input('due_at'),
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'quote_amount' => $this->quoteAmount,
            'due_at' => $this->dueAt,
        ], fn ($value) => $value !== null);
    }
}