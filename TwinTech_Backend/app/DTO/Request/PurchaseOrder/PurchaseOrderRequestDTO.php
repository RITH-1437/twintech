<?php

namespace App\DTO\Request\PurchaseOrder;

use Illuminate\Http\Request;

class PurchaseOrderRequestDTO
{
    public function __construct(
        public readonly int $supplierId,
        public readonly ?int $raisedBy = null,
        public readonly ?string $eta = null,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            supplierId: (int) $request->input('supplier_id'),
            raisedBy: $request->filled('raised_by') ? (int) $request->input('raised_by') : null,
            eta: $request->input('eta'),
        );
    }

    public function toArray(): array
    {
        return [
            'supplier_id' => $this->supplierId,
            'raised_by' => $this->raisedBy,
            'eta' => $this->eta,
            'status' => 'pending',
            'raised_at' => now(),
        ];
    }
}