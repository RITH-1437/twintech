<?php

namespace App\DTO\Response\RepairJob;

use App\Models\RepairJob;

class RepairJobResponseDTO
{
    public function __construct(
        public readonly int $id,
        public readonly string $jobNumber,
        public readonly int $customerId,
        public readonly ?string $customerName,
        public readonly string $deviceLabel,
        public readonly ?string $serial,
        public readonly string $issue,
        public readonly ?int $technicianId,
        public readonly ?string $technicianName,
        public readonly ?int $storeId,
        public readonly ?string $storeName,
        public readonly string $status,
        public readonly string $priority,
        public readonly ?float $quoteAmount,
        public readonly ?float $finalAmount,
        public readonly ?string $quoteApprovedAt,
        public readonly ?string $dueAt,
        public readonly ?string $completedAt,
        public readonly ?int $warrantyClaimId,
        public readonly ?string $createdAt,
        public readonly ?array $timeline,
    ) {}

    public static function fromModel(RepairJob $job): self
    {
        return new self(
            id: $job->id,
            jobNumber: $job->job_number,
            customerId: $job->customer_id,
            customerName: $job->customer?->profile?->full_name ?? null,
            deviceLabel: $job->device_label,
            serial: $job->serial,
            issue: $job->issue,
            technicianId: $job->technician_id,
            technicianName: $job->technician?->profile?->full_name ?? null,
            storeId: $job->store_id,
            storeName: $job->store?->name ?? null,
            status: $job->status,
            priority: $job->priority,
            quoteAmount: $job->quote_amount !== null ? (float) $job->quote_amount : null,
            finalAmount: $job->final_amount !== null ? (float) $job->final_amount : null,
            quoteApprovedAt: $job->quote_approved_at?->toIso8601String(),
            dueAt: $job->due_at?->toIso8601String(),
            completedAt: $job->completed_at?->toIso8601String(),
            warrantyClaimId: $job->warranty_claim_id,
            createdAt: $job->created_at?->toIso8601String() ?? '',
            timeline: $job->relationLoaded('events')
                ? $job->events->map(fn ($e) => [
                    'id' => $e->id,
                    'label' => $e->label,
                    'note' => $e->note,
                    'actor' => $e->actor?->profile?->full_name,
                    'at' => $e->at?->toIso8601String(),
                    'is_customer_visible' => (bool) $e->is_customer_visible,
                ])->all()
                : null,
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'job_number' => $this->jobNumber,
            'customer_id' => $this->customerId,
            'customer_name' => $this->customerName,
            'device_label' => $this->deviceLabel,
            'serial' => $this->serial,
            'issue' => $this->issue,
            'technician_id' => $this->technicianId,
            'technician_name' => $this->technicianName,
            'store_id' => $this->storeId,
            'store_name' => $this->storeName,
            'status' => $this->status,
            'priority' => $this->priority,
            'quote_amount' => $this->quoteAmount,
            'final_amount' => $this->finalAmount,
            'quote_approved_at' => $this->quoteApprovedAt,
            'due_at' => $this->dueAt,
            'completed_at' => $this->completedAt,
            'warranty_claim_id' => $this->warrantyClaimId,
            'created_at' => $this->createdAt,
            'timeline' => $this->timeline,
        ];
    }
}