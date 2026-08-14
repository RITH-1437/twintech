<?php

namespace App\DTO\Request\Warranty;

use Illuminate\Http\Request;

class CreateWarrantyRequestDTO
{
    public function __construct(
        public readonly int $customerId,
        public readonly ?int $stockUnitId,
        public readonly ?int $orderItemId,
        public readonly string $deviceLabel,
        public readonly ?string $serial,
        public readonly string $purchasedAt,
        public readonly string $coveredUntil,
        public readonly ?string $terms,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            customerId: (int) $request->input('customer_id'),
            stockUnitId: $request->filled('stock_unit_id') ? (int) $request->input('stock_unit_id') : null,
            orderItemId: $request->filled('order_item_id') ? (int) $request->input('order_item_id') : null,
            deviceLabel: (string) $request->input('device_label'),
            serial: $request->input('serial'),
            purchasedAt: (string) $request->input('purchased_at'),
            coveredUntil: (string) $request->input('covered_until'),
            terms: $request->input('terms'),
        );
    }

    public function toArray(): array
    {
        return [
            'customer_id' => $this->customerId,
            'stock_unit_id' => $this->stockUnitId,
            'order_item_id' => $this->orderItemId,
            'device_label' => $this->deviceLabel,
            'serial' => $this->serial,
            'purchased_at' => $this->purchasedAt,
            'covered_until' => $this->coveredUntil,
            'terms' => $this->terms,
            'status' => 'active',
        ];
    }
}