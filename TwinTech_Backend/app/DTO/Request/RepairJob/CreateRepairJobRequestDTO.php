<?php

namespace App\DTO\Request\RepairJob;

use Illuminate\Http\Request;

class CreateRepairJobRequestDTO
{
    public function __construct(
        public readonly int $customerId,
        public readonly string $deviceLabel,
        public readonly ?string $serial,
        public readonly string $issue,
        public readonly ?int $technicianId,
        public readonly ?int $storeId,
        public readonly string $priority,
        public readonly ?float $quoteAmount,
        public readonly ?string $dueAt,
        public readonly ?int $warrantyClaimId,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            customerId: (int) $request->input('customer_id'),
            deviceLabel: (string) $request->input('device_label'),
            serial: $request->input('serial'),
            issue: (string) $request->input('issue'),
            technicianId: $request->filled('technician_id') ? (int) $request->input('technician_id') : null,
            storeId: $request->filled('store_id') ? (int) $request->input('store_id') : null,
            priority: $request->input('priority') ?? 'normal',
            quoteAmount: $request->filled('quote_amount') ? (float) $request->input('quote_amount') : null,
            dueAt: $request->input('due_at'),
            warrantyClaimId: $request->filled('warranty_claim_id') ? (int) $request->input('warranty_claim_id') : null,
        );
    }

    public function toArray(): array
    {
        return [
            'customer_id' => $this->customerId,
            'device_label' => $this->deviceLabel,
            'serial' => $this->serial,
            'issue' => $this->issue,
            'technician_id' => $this->technicianId,
            'store_id' => $this->storeId,
            'priority' => $this->priority,
            'quote_amount' => $this->quoteAmount,
            'due_at' => $this->dueAt,
            'warranty_claim_id' => $this->warrantyClaimId,
        ];
    }
}