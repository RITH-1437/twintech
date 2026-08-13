<?php

namespace App\DTO\Request\InventoryItem;

use Illuminate\Http\Request;

class UpdateInventoryItemRequestDTO
{
    public function __construct(
        public ?int $onHand = null,
        public ?int $reserved = null,
        public ?int $reorderPoint = null,
        public ?float $unitCost = null,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            onHand: $request->has('on_hand') ? (int) $request->input('on_hand') : null,
            reserved: $request->has('reserved') ? (int) $request->input('reserved') : null,
            reorderPoint: $request->has('reorder_point') ? (int) $request->input('reorder_point') : null,
            unitCost: $request->has('unit_cost') ? (float) $request->input('unit_cost') : null,
        );
    }

    public function toArray(): array
    {
        $data = [];

        if ($this->onHand !== null) {
            $data['on_hand'] = $this->onHand;
        }

        if ($this->reserved !== null) {
            $data['reserved'] = $this->reserved;
        }

        if ($this->reorderPoint !== null) {
            $data['reorder_point'] = $this->reorderPoint;
        }

        if ($this->unitCost !== null) {
            $data['unit_cost'] = $this->unitCost;
        }

        return $data;
    }
}
