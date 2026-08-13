<?php

namespace App\DTO\Request\InventoryItem;

use Illuminate\Http\Request;

class AdjustStockRequestDTO
{
    public function __construct(
        public int $delta,
        public ?string $reason = null,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            delta: (int) $request->input('delta'),
            reason: $request->input('reason'),
        );
    }

    public function toArray(): array
    {
        return [
            'delta' => $this->delta,
            'reason' => $this->reason,
        ];
    }
}
