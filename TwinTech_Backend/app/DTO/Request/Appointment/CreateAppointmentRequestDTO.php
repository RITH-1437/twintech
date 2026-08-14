<?php

namespace App\DTO\Request\Appointment;

use Illuminate\Http\Request;

class CreateAppointmentRequestDTO
{
    public function __construct(
        public readonly int $customerId,
        public readonly ?int $serviceId,
        public readonly ?int $storeId,
        public readonly ?int $technicianId,
        public readonly string $slotAt,
        public readonly ?string $notes,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            customerId: (int) $request->input('customer_id'),
            serviceId: $request->filled('service_id') ? (int) $request->input('service_id') : null,
            storeId: $request->filled('store_id') ? (int) $request->input('store_id') : null,
            technicianId: $request->filled('technician_id') ? (int) $request->input('technician_id') : null,
            slotAt: (string) $request->input('slot_at'),
            notes: $request->input('notes'),
        );
    }

    public function toArray(): array
    {
        return [
            'customer_id' => $this->customerId,
            'service_id' => $this->serviceId,
            'store_id' => $this->storeId,
            'technician_id' => $this->technicianId,
            'slot_at' => $this->slotAt,
            'notes' => $this->notes,
        ];
    }
}