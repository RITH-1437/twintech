<?php

namespace App\Repositories\Eloquent;

use App\Models\Appointment;
use App\Repositories\Contracts\AppointmentRepositoryContract;
use Illuminate\Database\Eloquent\Collection;

class AppointmentRepository extends BaseRepository implements AppointmentRepositoryContract
{
    protected function modelClass(): string
    {
        return Appointment::class;
    }

    public function findByCustomer(int $customerId, array $relations = []): Collection
    {
        return $this->model
            ->where('customer_id', $customerId)
            ->with($relations)
            ->orderBy('slot_at', 'desc')
            ->get();
    }

    public function findByStatus(string $status, array $relations = []): Collection
    {
        return $this->model
            ->where('status', $status)
            ->with($relations)
            ->orderBy('slot_at', 'desc')
            ->get();
    }

    public function findByCode(string $code, array $relations = []): ?Appointment
    {
        return $this->model
            ->where('appointment_code', $code)
            ->with($relations)
            ->first();
    }

    public function updateStatus(int $id, string $status): bool
    {
        return $this->model
            ->where('id', $id)
            ->update(['status' => $status]);
    }

    public function findOverlapping(int $technicianId, string $slotAt, array $relations = []): Collection
    {
        return $this->model
            ->where('technician_id', $technicianId)
            ->where('status', '!=', 'cancelled')
            ->where('slot_at', $slotAt)
            ->with($relations)
            ->get();
    }

    public function findAvailableSlots(string $from, string $to, array $relations = []): Collection
    {
        return $this->model
            ->whereBetween('slot_at', [$from, $to])
            ->where('status', '!=', 'cancelled')
            ->with($relations)
            ->orderBy('slot_at', 'asc')
            ->get();
    }
}