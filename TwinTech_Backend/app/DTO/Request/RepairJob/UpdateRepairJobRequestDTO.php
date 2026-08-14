<?php

namespace App\DTO\Request\RepairJob;

use Illuminate\Http\Request;

class UpdateRepairJobRequestDTO
{
    public function __construct(
        public readonly ?string $deviceLabel,
        public readonly ?string $serial,
        public readonly ?string $issue,
        public readonly ?int $technicianId,
        public readonly ?int $storeId,
        public readonly ?string $priority,
        public readonly ?float $quoteAmount,
        public readonly ?float $finalAmount,
        public readonly ?string $dueAt,
        public readonly ?int $warrantyClaimId,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            deviceLabel: $request->input('device_label'),
            serial: $request->input('serial'),
            issue: $request->input('issue'),
            technicianId: $request->filled('technician_id') ? (int) $request->input('technician_id') : null,
            storeId: $request->filled('store_id') ? (int) $request->input('store_id') : null,
            priority: $request->input('priority'),
            quoteAmount: $request->filled('quote_amount') ? (float) $request->input('quote_amount') : null,
            finalAmount: $request->filled('final_amount') ? (float) $request->input('final_amount') : null,
            dueAt: $request->input('due_at'),
            warrantyClaimId: $request->filled('warranty_claim_id') ? (int) $request->input('warranty_claim_id') : null,
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'device_label' => $this->deviceLabel,
            'serial' => $this->serial,
            'issue' => $this->issue,
            'technician_id' => $this->technicianId,
            'store_id' => $this->storeId,
            'priority' => $this->priority,
            'quote_amount' => $this->quoteAmount,
            'final_amount' => $this->finalAmount,
            'due_at' => $this->dueAt,
            'warranty_claim_id' => $this->warrantyClaimId,
        ], fn ($value) => $value !== null);
    }
}