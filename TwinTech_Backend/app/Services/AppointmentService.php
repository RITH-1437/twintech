<?php

namespace App\Services;

use App\DTO\Request\Appointment\CreateAppointmentRequestDTO;
use App\DTO\Request\Appointment\UpdateAppointmentRequestDTO;
use App\Exceptions\NotFoundException;
use App\Models\Appointment;
use App\Repositories\Contracts\AppointmentRepositoryContract;
use App\Repositories\Contracts\CustomerRepositoryContract;
use App\Repositories\Contracts\EmployeeRepositoryContract;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Str;

class AppointmentService extends BaseService
{
    protected AppointmentRepositoryContract $repository;

    public function __construct(
        AppointmentRepositoryContract $repository,
        protected CustomerRepositoryContract $customerRepository,
        protected EmployeeRepositoryContract $employeeRepository,
    ) {
        $this->repository = $repository;
    }

    public function all(): Collection
    {
        return $this->repository->all(['*'], ['customer.profile', 'service', 'store', 'technician.profile']);
    }

    public function show(int $id): Appointment
    {
        $appointment = $this->repository->find($id, ['*'], ['customer.profile', 'service', 'store', 'technician.profile']);

        if ($appointment === null) {
            throw new NotFoundException('Appointment not found');
        }

        return $appointment;
    }

    public function getCustomerAppointments(int $customerId): Collection
    {
        return $this->repository->findByCustomer($customerId, ['customer.profile', 'service', 'store', 'technician.profile']);
    }

    public function byStatus(string $status): Collection
    {
        return $this->repository->findByStatus($status, ['customer.profile', 'service', 'store', 'technician.profile']);
    }

    public function create(CreateAppointmentRequestDTO $dto): Appointment
    {
        $this->assertCustomerExists($dto->customerId);

        if ($dto->technicianId !== null) {
            $this->assertTechnicianExists($dto->technicianId);
        }

        $this->assertSlotAvailable($dto->technicianId, $dto->slotAt);

        $attributes = $dto->toArray();
        $attributes['appointment_code'] = $this->generateCode();
        $attributes['status'] = 'pending';

        return $this->repository->create($attributes);
    }

    public function update(int $id, UpdateAppointmentRequestDTO $dto): Appointment
    {
        $appointment = $this->show($id);

        if ($appointment->status === 'completed') {
            throw new \Exception('Completed appointments cannot be updated');
        }

        if ($dto->technicianId !== null && $dto->technicianId !== $appointment->technician_id) {
            $this->assertTechnicianExists($dto->technicianId);
        }

        $data = $dto->toArray();

        if (isset($data['slot_at']) && $data['slot_at'] !== $appointment->slot_at->toDateTimeString()) {
            $this->assertSlotAvailable($data['technician_id'] ?? $appointment->technician_id, $data['slot_at']);
        }

        $this->repository->update($id, $data);

        return $this->show($id);
    }

    public function confirm(int $id): Appointment
    {
        $appointment = $this->show($id);

        if ($appointment->status !== 'pending') {
            throw new \Exception('Only pending appointments can be confirmed');
        }

        $this->repository->updateStatus($id, 'approved');

        return $this->show($id);
    }

    public function cancel(int $id): Appointment
    {
        $appointment = $this->show($id);

        if ($appointment->status === 'completed') {
            throw new \Exception('Completed appointments cannot be cancelled');
        }

        $this->repository->updateStatus($id, 'cancelled');

        return $this->show($id);
    }

    public function availableSlots(string $from, string $to): Collection
    {
        return $this->repository->findAvailableSlots($from, $to, ['customer.profile', 'service', 'store', 'technician.profile']);
    }

    protected function assertCustomerExists(int $customerId): void
    {
        if ($this->customerRepository->find($customerId) === null) {
            throw new NotFoundException('Customer not found');
        }
    }

    protected function assertTechnicianExists(int $technicianId): void
    {
        if ($this->employeeRepository->find($technicianId) === null) {
            throw new NotFoundException('Technician not found');
        }
    }

    protected function assertSlotAvailable(?int $technicianId, string $slotAt): void
    {
        if ($technicianId === null) {
            return;
        }

        $overlapping = $this->repository->findOverlapping($technicianId, $slotAt);

        if ($overlapping->isNotEmpty()) {
            throw new \Exception('Technician is not available at this time slot');
        }
    }

    protected function generateCode(): string
    {
        return 'APT-' . strtoupper(Str::random(10));
    }
}
