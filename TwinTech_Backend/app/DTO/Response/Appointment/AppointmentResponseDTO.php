<?php

namespace App\DTO\Response\Appointment;

use App\Models\Appointment;

class AppointmentResponseDTO
{
    public function __construct(
        public readonly int $id,
        public readonly string $appointmentCode,
        public readonly int $customerId,
        public readonly ?string $customerName,
        public readonly ?int $serviceId,
        public readonly ?string $serviceTitle,
        public readonly ?int $storeId,
        public readonly ?string $storeName,
        public readonly ?int $technicianId,
        public readonly ?string $technicianName,
        public readonly ?int $repairJobId,
        public readonly string $slotAt,
        public readonly ?string $notes,
        public readonly string $status,
        public readonly ?string $createdAt,
    ) {}

    public static function fromModel(Appointment $appointment): self
    {
        return new self(
            id: $appointment->id,
            appointmentCode: $appointment->appointment_code,
            customerId: $appointment->customer_id,
            customerName: $appointment->customer?->profile?->full_name ?? null,
            serviceId: $appointment->service_id,
            serviceTitle: $appointment->service?->title ?? null,
            storeId: $appointment->store_id,
            storeName: $appointment->store?->name ?? null,
            technicianId: $appointment->technician_id,
            technicianName: $appointment->technician?->profile?->full_name ?? null,
            repairJobId: $appointment->repair_job_id,
            slotAt: $appointment->slot_at?->toIso8601String() ?? '',
            notes: $appointment->notes,
            status: $appointment->status,
            createdAt: $appointment->created_at?->toIso8601String() ?? '',
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'appointment_code' => $this->appointmentCode,
            'customer_id' => $this->customerId,
            'customer_name' => $this->customerName,
            'service_id' => $this->serviceId,
            'service_title' => $this->serviceTitle,
            'store_id' => $this->storeId,
            'store_name' => $this->storeName,
            'technician_id' => $this->technicianId,
            'technician_name' => $this->technicianName,
            'repair_job_id' => $this->repairJobId,
            'slot_at' => $this->slotAt,
            'notes' => $this->notes,
            'status' => $this->status,
            'created_at' => $this->createdAt,
        ];
    }
}