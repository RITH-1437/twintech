<?php

namespace App\DTO\Request\RepairPart;

use Illuminate\Http\Request;

class CreateRepairPartRequestDTO
{
    public function __construct(
        public readonly int $repairJobId,
        public readonly int $productId,
        public readonly ?int $stockUnitId,
        public readonly int $qty,
        public readonly float $unitCost,
        public readonly bool $billable,
    ) {}

    public static function fromRequest(Request $request, int $repairJobId): self
    {
        return new self(
            repairJobId: $repairJobId,
            productId: (int) $request->input('product_id'),
            stockUnitId: $request->filled('stock_unit_id') ? (int) $request->input('stock_unit_id') : null,
            qty: (int) $request->input('qty'),
            unitCost: (float) $request->input('unit_cost'),
            billable: (bool) $request->boolean('billable', true),
        );
    }

    public function toArray(): array
    {
        return [
            'repair_job_id' => $this->repairJobId,
            'product_id' => $this->productId,
            'stock_unit_id' => $this->stockUnitId,
            'qty' => $this->qty,
            'unit_cost' => $this->unitCost,
            'billable' => $this->billable,
        ];
    }
}