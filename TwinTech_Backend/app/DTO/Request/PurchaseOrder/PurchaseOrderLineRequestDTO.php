<?php

namespace App\DTO\Request\PurchaseOrder;

use Illuminate\Http\Request;

class PurchaseOrderLineRequestDTO
{
    public function __construct(
        public readonly int $productId,
        public readonly int $qty,
        public readonly float $unitCost,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            productId: (int) $request->input('product_id'),
            qty: (int) $request->input('qty'),
            unitCost: (float) $request->input('unit_cost'),
        );
    }

    public function toArray(): array
    {
        return [
            'product_id' => $this->productId,
            'qty' => $this->qty,
            'unit_cost' => $this->unitCost,
            'qty_received' => 0,
        ];
    }
}
