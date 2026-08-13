<?php

namespace App\DTO\Request\PurchaseOrder;

use Illuminate\Http\Request;

class UpdatePurchaseOrderRequestDTO
{
    public function __construct(
        public readonly ?int $supplierId = null,
        public readonly ?int $raisedBy = null,
        public readonly ?string $eta = null,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            supplierId: $request->filled('supplier_id') ? (int) $request->input('supplier_id') : null,
            raisedBy: $request->filled('raised_by') ? (int) $request->input('raised_by') : null,
            eta: $request->input('eta'),
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'supplier_id' => $this->supplierId,
            'raised_by' => $this->raisedBy,
            'eta' => $this->eta,
        ], fn ($value) => $value !== null);
    }
}