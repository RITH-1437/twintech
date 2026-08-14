<?php

namespace App\DTO\Response\RepairPart;

use App\Models\RepairPart;

class RepairPartResponseDTO
{
    public function __construct(
        public readonly int $id,
        public readonly int $repairJobId,
        public readonly int $productId,
        public readonly ?string $productName,
        public readonly ?int $stockUnitId,
        public readonly ?string $stockUnitSerial,
        public readonly int $qty,
        public readonly float $unitCost,
        public readonly float $totalCost,
        public readonly bool $billable,
    ) {}

    public static function fromModel(RepairPart $part): self
    {
        return new self(
            id: $part->id,
            repairJobId: $part->repair_job_id,
            productId: $part->product_id,
            productName: $part->product?->name ?? null,
            stockUnitId: $part->stock_unit_id,
            stockUnitSerial: $part->stockUnit?->serial ?? null,
            qty: $part->qty,
            unitCost: (float) $part->unit_cost,
            totalCost: $part->total_cost,
            billable: (bool) $part->billable,
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'repair_job_id' => $this->repairJobId,
            'product_id' => $this->productId,
            'product_name' => $this->productName,
            'stock_unit_id' => $this->stockUnitId,
            'stock_unit_serial' => $this->stockUnitSerial,
            'qty' => $this->qty,
            'unit_cost' => $this->unitCost,
            'total_cost' => $this->totalCost,
            'billable' => $this->billable,
        ];
    }
}