<?php

namespace App\DTO\Response\StockMovement;

use App\Models\StockMovement;

class StockMovementResponseDTO
{
    public function __construct(
        public int $id,
        public int $inventoryItemId,
        public ?string $productName,
        public ?string $warehouseName,
        public int $delta,
        public string $reason,
        public ?string $refType,
        public ?int $refId,
        public ?int $actorId,
        public ?string $actorName,
        public string $createdAt,
    ) {}

    public static function fromModel(StockMovement $movement): self
    {
        return new self(
            id: $movement->id,
            inventoryItemId: $movement->inventory_item_id,
            productName: $movement->inventoryItem?->product?->name,
            warehouseName: $movement->inventoryItem?->warehouse?->name,
            delta: $movement->delta,
            reason: $movement->reason,
            refType: $movement->ref_type,
            refId: $movement->ref_id,
            actorId: $movement->actor_id,
            actorName: $movement->actor?->full_name,
            createdAt: $movement->created_at->toISOString(),
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'inventory_item_id' => $this->inventoryItemId,
            'product_name' => $this->productName,
            'warehouse_name' => $this->warehouseName,
            'delta' => $this->delta,
            'reason' => $this->reason,
            'ref_type' => $this->refType,
            'ref_id' => $this->refId,
            'actor_id' => $this->actorId,
            'actor_name' => $this->actorName,
            'created_at' => $this->createdAt,
        ];
    }
}
