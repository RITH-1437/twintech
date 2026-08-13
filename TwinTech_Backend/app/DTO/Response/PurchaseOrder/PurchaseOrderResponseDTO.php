<?php

namespace App\DTO\Response\PurchaseOrder;

use App\Models\PurchaseOrder;

class PurchaseOrderResponseDTO
{
    public function __construct(
        public readonly int $id,
        public readonly string $poNumber,
        public readonly int $supplierId,
        public readonly ?string $supplierName,
        public readonly ?int $raisedBy,
        public readonly ?string $raisedByName,
        public readonly string $status,
        public readonly float $total,
        public readonly ?string $eta,
        public readonly string $raisedAt,
        public readonly string $createdAt,
        public readonly string $updatedAt,
    ) {}

    public static function fromModel(PurchaseOrder $po): self
    {
        return new self(
            id: $po->id,
            poNumber: $po->po_number,
            supplierId: $po->supplier_id,
            supplierName: $po->supplier?->supplier_name ?? null,
            raisedBy: $po->raised_by,
            raisedByName: $po->raisedBy?->name ?? null,
            status: $po->status,
            total: (float) $po->total,
            eta: $po->eta?->toDateString(),
            raisedAt: $po->raised_at?->toIso8601String() ?? '',
            createdAt: $po->created_at?->toIso8601String() ?? '',
            updatedAt: $po->updated_at?->toIso8601String() ?? '',
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'po_number' => $this->poNumber,
            'supplier_id' => $this->supplierId,
            'supplier_name' => $this->supplierName,
            'raised_by' => $this->raisedBy,
            'raised_by_name' => $this->raisedByName,
            'status' => $this->status,
            'total' => $this->total,
            'eta' => $this->eta,
            'raised_at' => $this->raisedAt,
            'created_at' => $this->createdAt,
            'updated_at' => $this->updatedAt,
        ];
    }
}