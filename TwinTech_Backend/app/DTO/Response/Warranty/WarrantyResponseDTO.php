<?php

namespace App\DTO\Response\Warranty;

use App\Models\Warranty;

class WarrantyResponseDTO
{
    public function __construct(
        public readonly int $id,
        public readonly int $customerId,
        public readonly ?string $customerName,
        public readonly ?int $stockUnitId,
        public readonly ?string $stockUnitSerial,
        public readonly ?int $orderItemId,
        public readonly ?int $productId,
        public readonly ?string $productName,
        public readonly string $deviceLabel,
        public readonly ?string $serial,
        public readonly string $purchasedAt,
        public readonly string $coveredUntil,
        public readonly ?string $terms,
        public readonly string $status,
        public readonly bool $isActive,
        public readonly bool $isExpired,
        public readonly ?array $claims,
        public readonly string $createdAt,
    ) {}

    public static function fromModel(Warranty $warranty): self
    {
        return new self(
            id: $warranty->id,
            customerId: $warranty->customer_id,
            customerName: $warranty->customer?->profile?->full_name ?? null,
            stockUnitId: $warranty->stock_unit_id,
            stockUnitSerial: $warranty->stockUnit?->serial ?? null,
            orderItemId: $warranty->order_item_id,
            productId: $warranty->orderItem?->product_id ?? null,
            productName: $warranty->orderItem?->product?->name ?? null,
            deviceLabel: $warranty->device_label,
            serial: $warranty->serial,
            purchasedAt: $warranty->purchased_at?->toIso8601String() ?? '',
            coveredUntil: $warranty->covered_until?->toIso8601String() ?? '',
            terms: $warranty->terms,
            status: $warranty->status,
            isActive: $warranty->isActive(),
            isExpired: $warranty->isExpired(),
            claims: $warranty->relationLoaded('claims')
                ? $warranty->claims->map(fn ($c) => [
                    'id' => $c->id,
                    'claim_code' => $c->claim_code,
                    'status' => $c->status,
                    'opened_at' => $c->opened_at?->toIso8601String(),
                ])->all()
                : null,
            createdAt: $warranty->created_at?->toIso8601String() ?? '',
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'customer_id' => $this->customerId,
            'customer_name' => $this->customerName,
            'stock_unit_id' => $this->stockUnitId,
            'stock_unit_serial' => $this->stockUnitSerial,
            'order_item_id' => $this->orderItemId,
            'product_id' => $this->productId,
            'product_name' => $this->productName,
            'device_label' => $this->deviceLabel,
            'serial' => $this->serial,
            'purchased_at' => $this->purchasedAt,
            'covered_until' => $this->coveredUntil,
            'terms' => $this->terms,
            'status' => $this->status,
            'is_active' => $this->isActive,
            'is_expired' => $this->isExpired,
            'claims' => $this->claims,
            'created_at' => $this->createdAt,
        ];
    }
}