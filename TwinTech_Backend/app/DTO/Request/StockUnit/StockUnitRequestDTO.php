<?php

namespace App\DTO\Request\StockUnit;

use Illuminate\Http\Request;

class StockUnitRequestDTO
{
    public function __construct(
        public int $inventoryItemId,
        public ?string $serial = null,
        public ?int $purchaseOrderLineId = null,
        public ?int $warrantyMonths = null,
        public string $state = 'in_stock',
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            inventoryItemId: (int) $request->input('inventory_item_id'),
            serial: $request->input('serial'),
            purchaseOrderLineId: $request->has('purchase_order_line_id') ? (int) $request->input('purchase_order_line_id') : null,
            warrantyMonths: $request->has('warranty_months') ? (int) $request->input('warranty_months') : null,
            state: $request->input('state', 'in_stock'),
        );
    }

    public function toArray(): array
    {
        return [
            'inventory_item_id' => $this->inventoryItemId,
            'serial' => $this->serial,
            'purchase_order_line_id' => $this->purchaseOrderLineId,
            'warranty_months' => $this->warrantyMonths,
            'state' => $this->state,
        ];
    }
}
