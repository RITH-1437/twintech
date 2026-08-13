<?php

namespace App\DTO\Response\InventoryItem;

use App\Models\InventoryItem;

class InventoryItemResponseDTO
{
    public function __construct(
        public int $id,
        public int $productId,
        public string $productName,
        public ?string $productSku,
        public int $warehouseId,
        public string $warehouseName,
        public int $onHand,
        public int $reserved,
        public int $available,
        public int $reorderPoint,
        public ?float $unitCost,
        public bool $isLowStock,
        public string $createdAt,
        public string $updatedAt,
    ) {}

    public static function fromModel(InventoryItem $item): self
    {
        $available = $item->on_hand - $item->reserved;
        $isLowStock = $available <= $item->reorder_point;

        return new self(
            id: $item->id,
            productId: $item->product_id,
            productName: $item->product?->name ?? 'Unknown Product',
            productSku: $item->product?->sku,
            warehouseId: $item->warehouse_id,
            warehouseName: $item->warehouse?->name ?? 'Unknown Warehouse',
            onHand: $item->on_hand,
            reserved: $item->reserved,
            available: $available,
            reorderPoint: $item->reorder_point,
            unitCost: $item->unit_cost,
            isLowStock: $isLowStock,
            createdAt: $item->created_at->toISOString(),
            updatedAt: $item->updated_at->toISOString(),
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'product_id' => $this->productId,
            'product_name' => $this->productName,
            'product_sku' => $this->productSku,
            'warehouse_id' => $this->warehouseId,
            'warehouse_name' => $this->warehouseName,
            'on_hand' => $this->onHand,
            'reserved' => $this->reserved,
            'available' => $this->available,
            'reorder_point' => $this->reorderPoint,
            'unit_cost' => $this->unitCost,
            'is_low_stock' => $this->isLowStock,
            'created_at' => $this->createdAt,
            'updated_at' => $this->updatedAt,
        ];
    }
}
