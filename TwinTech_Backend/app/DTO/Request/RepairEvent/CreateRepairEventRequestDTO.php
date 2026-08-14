<?php

namespace App\DTO\Request\RepairEvent;

use Illuminate\Http\Request;

class CreateRepairEventRequestDTO
{
    public function __construct(
        public readonly int $repairJobId,
        public readonly string $label,
        public readonly ?string $note,
        public readonly ?int $actorId,
        public readonly bool $isCustomerVisible,
        public readonly ?array $attachments,
    ) {}

    public static function fromRequest(Request $request, int $repairJobId): self
    {
        return new self(
            repairJobId: $repairJobId,
            label: (string) $request->input('label'),
            note: $request->input('note'),
            actorId: $request->filled('actor_id') ? (int) $request->input('actor_id') : null,
            isCustomerVisible: (bool) $request->boolean('is_customer_visible', false),
            attachments: $request->input('attachments'),
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'repair_job_id' => $this->repairJobId,
            'label' => $this->label,
            'note' => $this->note,
            'actor_id' => $this->actorId,
            'is_customer_visible' => $this->isCustomerVisible,
            'attachments' => $this->attachments,
            'at' => now(),
        ], fn ($value) => $value !== null);
    }
}