<?php

namespace App\DTO\Response\StockUnit;

use App\Models\StockUnit;

class StockUnitResponseDTO
{
    public function __construct(
        public int $id,
        public int $inventoryItemId,
        public ?string $productName,
        public ?string $warehouseName,
        public ?string $serial,
        public ?int $purchaseOrderLineId,
        public ?int $soldOrderItemId,
        public ?int $warrantyMonths,
        public string $state,
        public string $createdAt,
        public string $updatedAt,
    ) {}

    public static function fromModel(StockUnit $unit): self
    {
        return new self(
            id: $unit->id,
            inventoryItemId: $unit->inventory_item_id,
            productName: $unit->inventoryItem?->product?->name,
            warehouseName: $unit->inventoryItem?->warehouse?->name,
            serial: $unit->serial,
            purchaseOrderLineId: $unit->purchase_order_line_id,
            soldOrderItemId: $unit->sold_order_item_id,
            warrantyMonths: $unit->warranty_months,
            state: $unit->state,
            createdAt: $unit->created_at->toISOString(),
            updatedAt: $unit->updated_at->toISOString(),
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'inventory_item_id' => $this->inventoryItemId,
            'product_name' => $this->productName,
            'warehouse_name' => $this->warehouseName,
            'serial' => $this->serial,
            'purchase_order_line_id' => $this->purchaseOrderLineId,
            'sold_order_item_id' => $this->soldOrderItemId,
            'warranty_months' => $this->warrantyMonths,
            'state' => $this->state,
            'created_at' => $this->createdAt,
            'updated_at' => $this->updatedAt,
        ];
    }
}
