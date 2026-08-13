<?php

namespace App\DTO\Request\StockMovement;

use Illuminate\Http\Request;

class StockMovementRequestDTO
{
    public function __construct(
        public int $inventoryItemId,
        public int $delta,
        public string $reason,
        public ?int $actorId = null,
        public ?string $refType = null,
        public ?int $refId = null,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            inventoryItemId: (int) $request->input('inventory_item_id'),
            delta: (int) $request->input('delta'),
            reason: $request->input('reason'),
            actorId: $request->has('actor_id') ? (int) $request->input('actor_id') : null,
            refType: $request->input('ref_type'),
            refId: $request->has('ref_id') ? (int) $request->input('ref_id') : null,
        );
    }

    public function toArray(): array
    {
        return [
            'inventory_item_id' => $this->inventoryItemId,
            'delta' => $this->delta,
            'reason' => $this->reason,
            'actor_id' => $this->actorId,
            'ref_type' => $this->refType,
            'ref_id' => $this->refId,
        ];
    }
}
