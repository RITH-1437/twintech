<?php

namespace App\DTO\Request\InventoryItem;

use Illuminate\Http\Request;

class InventoryItemRequestDTO
{
    public function __construct(
        public int $productId,
        public int $warehouseId,
        public int $onHand,
        public int $reserved = 0,
        public int $reorderPoint = 10,
        public ?float $unitCost = null,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            productId: (int) $request->input('product_id'),
            warehouseId: (int) $request->input('warehouse_id'),
            onHand: (int) $request->input('on_hand'),
            reserved: (int) $request->input('reserved', 0),
            reorderPoint: (int) $request->input('reorder_point', 10),
            unitCost: $request->has('unit_cost') ? (float) $request->input('unit_cost') : null,
        );
    }

    public function toArray(): array
    {
        return [
            'product_id' => $this->productId,
            'warehouse_id' => $this->warehouseId,
            'on_hand' => $this->onHand,
            'reserved' => $this->reserved,
            'reorder_point' => $this->reorderPoint,
            'unit_cost' => $this->unitCost,
        ];
    }
}
