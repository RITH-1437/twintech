<?php

namespace App\DTO\Response\RepairEvent;

use App\Models\RepairEvent;

class RepairEventResponseDTO
{
    public function __construct(
        public readonly int $id,
        public readonly int $repairJobId,
        public readonly string $label,
        public readonly ?string $note,
        public readonly ?int $actorId,
        public readonly ?string $actorName,
        public readonly string $at,
        public readonly bool $isCustomerVisible,
        public readonly ?array $attachments,
    ) {}

    public static function fromModel(RepairEvent $event): self
    {
        return new self(
            id: $event->id,
            repairJobId: $event->repair_job_id,
            label: $event->label,
            note: $event->note,
            actorId: $event->actor_id,
            actorName: $event->actor?->profile?->full_name ?? null,
            at: $event->at?->toIso8601String() ?? '',
            isCustomerVisible: (bool) $event->is_customer_visible,
            attachments: $event->attachments,
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'repair_job_id' => $this->repairJobId,
            'label' => $this->label,
            'note' => $this->note,
            'actor_id' => $this->actorId,
            'actor_name' => $this->actorName,
            'at' => $this->at,
            'is_customer_visible' => $this->isCustomerVisible,
            'attachments' => $this->attachments,
        ];
    }
}