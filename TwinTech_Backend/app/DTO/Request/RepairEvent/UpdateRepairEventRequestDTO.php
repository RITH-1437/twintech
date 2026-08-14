<?php

namespace App\DTO\Request\RepairEvent;

use Illuminate\Http\Request;

class UpdateRepairEventRequestDTO
{
    public function __construct(
        public readonly ?string $label,
        public readonly ?string $note,
        public readonly ?bool $isCustomerVisible,
        public readonly ?array $attachments,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            label: $request->input('label'),
            note: $request->input('note'),
            isCustomerVisible: $request->has('is_customer_visible') ? (bool) $request->boolean('is_customer_visible') : null,
            attachments: $request->input('attachments'),
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'label' => $this->label,
            'note' => $this->note,
            'is_customer_visible' => $this->isCustomerVisible,
            'attachments' => $this->attachments,
        ], fn ($value) => $value !== null);
    }
}