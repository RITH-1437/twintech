<?php

namespace App\DTO\Request\Payment;

use Illuminate\Http\Request;

class SettlePaywayBatchRequestDTO
{
    public function __construct(
        public readonly ?float $postedPayout,
        public readonly ?int $reconciledBy,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            postedPayout: $request->filled('posted_payout') ? (float) $request->input('posted_payout') : null,
            reconciledBy: $request->filled('reconciled_by') ? (int) $request->input('reconciled_by') : null,
        );
    }

    public function toArray(): array
    {
        return [
            'posted_payout' => $this->postedPayout,
            'reconciled_by' => $this->reconciledBy,
        ];
    }
}
