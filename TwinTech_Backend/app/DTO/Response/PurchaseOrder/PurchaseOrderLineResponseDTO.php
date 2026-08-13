<?php

namespace App\DTO\Response\PurchaseOrder;

use App\Models\PurchaseOrderLine;

class PurchaseOrderLineResponseDTO
{
    public function __construct(
        public readonly int $id,
        public readonly int $purchaseOrderId,
        public readonly int $productId,
        public readonly ?string $productName,
        public readonly ?string $productSku,
        public readonly int $qty,
        public readonly int $qtyReceived,
        public readonly float $unitCost,
        public readonly string $createdAt,
    ) {}

    public static function fromModel(PurchaseOrderLine $line): self
    {
        return new self(
            id: $line->id,
            purchaseOrderId: $line->purchase_order_id,
            productId: $line->product_id,
            productName: $line->product?->product_name ?? null,
            productSku: $line->product?->sku ?? null,
            qty: $line->qty,
            qtyReceived: $line->qty_received,
            unitCost: (float) $line->unit_cost,
            createdAt: $line->created_at?->toIso8601String() ?? '',
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'purchase_order_id' => $this->purchaseOrderId,
            'product_id' => $this->productId,
            'product_name' => $this->productName,
            'product_sku' => $this->productSku,
            'qty' => $this->qty,
            'qty_received' => $this->qtyReceived,
            'unit_cost' => $this->unitCost,
            'created_at' => $this->createdAt,
        ];
    }
}