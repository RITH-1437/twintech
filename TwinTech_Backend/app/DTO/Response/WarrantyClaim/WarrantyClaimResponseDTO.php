<?php

namespace App\DTO\Response\WarrantyClaim;

use App\Models\WarrantyClaim;

class WarrantyClaimResponseDTO
{
    public function __construct(
        public readonly int $id,
        public readonly string $claimCode,
        public readonly int $warrantyId,
        public readonly string $warrantyDeviceLabel,
        public readonly int $customerId,
        public readonly ?string $customerName,
        public readonly string $openedAt,
        public readonly string $status,
        public readonly ?string $resolution,
        public readonly ?int $repairJobId,
        public readonly ?string $repairJobNumber,
        public readonly ?int $handledBy,
        public readonly ?string $handlerName,
        public readonly string $createdAt,
    ) {}

    public static function fromModel(WarrantyClaim $claim): self
    {
        return new self(
            id: $claim->id,
            claimCode: $claim->claim_code,
            warrantyId: $claim->warranty_id,
            warrantyDeviceLabel: $claim->warranty?->device_label ?? '',
            customerId: $claim->customer_id,
            customerName: $claim->customer?->profile?->full_name ?? null,
            openedAt: $claim->opened_at?->toIso8601String() ?? '',
            status: $claim->status,
            resolution: $claim->resolution,
            repairJobId: $claim->repair_job_id,
            repairJobNumber: $claim->repairJob?->job_number ?? null,
            handledBy: $claim->handled_by,
            handlerName: $claim->handler?->profile?->full_name ?? null,
            createdAt: $claim->created_at?->toIso8601String() ?? '',
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'claim_code' => $this->claimCode,
            'warranty_id' => $this->warrantyId,
            'warranty_device_label' => $this->warrantyDeviceLabel,
            'customer_id' => $this->customerId,
            'customer_name' => $this->customerName,
            'opened_at' => $this->openedAt,
            'status' => $this->status,
            'resolution' => $this->resolution,
            'repair_job_id' => $this->repairJobId,
            'repair_job_number' => $this->repairJobNumber,
            'handled_by' => $this->handledBy,
            'handler_name' => $this->handlerName,
            'created_at' => $this->createdAt,
        ];
    }
}