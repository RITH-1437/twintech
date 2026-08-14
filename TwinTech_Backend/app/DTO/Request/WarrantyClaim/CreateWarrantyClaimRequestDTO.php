<?php

namespace App\DTO\Request\WarrantyClaim;

use Illuminate\Http\Request;

class CreateWarrantyClaimRequestDTO
{
    public function __construct(
        public readonly int $warrantyId,
        public readonly int $customerId,
    ) {}

    public static function fromRequest(Request $request, int $customerId): self
    {
        return new self(
            warrantyId: (int) $request->input('warranty_id'),
            customerId: $customerId,
        );
    }

    public function toArray(): array
    {
        return [
            'warranty_id' => $this->warrantyId,
            'customer_id' => $this->customerId,
        ];
    }
}