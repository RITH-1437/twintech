<?php

namespace App\DTO\Response\Order;

use App\Models\OrderItem;

class OrderItemResponseDTO
{
    public function __construct(
        public readonly int $id,
        public readonly int $orderId,
        public readonly int $productId,
        public readonly ?string $productName,
        public readonly ?string $productSku,
        public readonly int $qty,
        public readonly float $unitPrice,
        public readonly float $lineTotal,
        public readonly string $createdAt,
        public readonly string $updatedAt,
    ) {}

    public static function fromModel(OrderItem $item): self
    {
        return new self(
            id: $item->id,
            orderId: $item->order_id,
            productId: $item->product_id,
            productName: $item->product?->name ?? null,
            productSku: $item->product?->sku ?? null,
            qty: $item->qty,
            unitPrice: $item->unit_price,
            lineTotal: $item->line_total,
            createdAt: $item->created_at?->toIso8601String() ?? '',
            updatedAt: $item->updated_at?->toIso8601String() ?? '',
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'order_id' => $this->orderId,
            'product_id' => $this->productId,
            'product_name' => $this->productName,
            'product_sku' => $this->productSku,
            'qty' => $this->qty,
            'unit_price' => $this->unitPrice,
            'line_total' => $this->lineTotal,
            'created_at' => $this->createdAt,
            'updated_at' => $this->updatedAt,
        ];
    }
}
