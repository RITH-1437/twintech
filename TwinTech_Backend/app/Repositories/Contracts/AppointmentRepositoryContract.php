<?php

namespace App\Repositories\Contracts;

use App\Models\Appointment;

interface AppointmentRepositoryContract extends BaseRepositoryContract
{
    public function findByCustomer(int $customerId, array $relations = []);

    public function findByStatus(string $status, array $relations = []);

    public function findByCode(string $code, array $relations = []): ?Appointment;

    public function updateStatus(int $id, string $status): bool;

    public function findOverlapping(int $technicianId, string $slotAt, array $relations = []);

    public function findAvailableSlots(string $from, string $to, array $relations = []);
}