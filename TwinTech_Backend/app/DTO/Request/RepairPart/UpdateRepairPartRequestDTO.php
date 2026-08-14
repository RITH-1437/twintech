<?php

namespace App\DTO\Request\RepairPart;

use Illuminate\Http\Request;

class UpdateRepairPartRequestDTO
{
    public function __construct(
        public readonly ?int $stockUnitId,
        public readonly ?int $qty,
        public readonly ?float $unitCost,
        public readonly ?bool $billable,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            stockUnitId: $request->filled('stock_unit_id') ? (int) $request->input('stock_unit_id') : null,
            qty: $request->filled('qty') ? (int) $request->input('qty') : null,
            unitCost: $request->filled('unit_cost') ? (float) $request->input('unit_cost') : null,
            billable: $request->has('billable') ? (bool) $request->boolean('billable') : null,
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'stock_unit_id' => $this->stockUnitId,
            'qty' => $this->qty,
            'unit_cost' => $this->unitCost,
            'billable' => $this->billable,
        ], fn ($value) => $value !== null);
    }
}