<?php

namespace App\Services;

use App\DTO\Request\RepairJob\AssignTechnicianRequestDTO;
use App\DTO\Request\RepairJob\CreateRepairJobRequestDTO;
use App\DTO\Request\RepairJob\SubmitQuoteRequestDTO;
use App\DTO\Request\RepairJob\UpdateRepairJobRequestDTO;
use App\Exceptions\NotFoundException;
use App\Models\RepairJob;
use App\Repositories\Contracts\CustomerRepositoryContract;
use App\Repositories\Contracts\EmployeeRepositoryContract;
use App\Repositories\Contracts\RepairJobRepositoryContract;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Str;

class RepairJobService extends BaseService
{
    protected RepairJobRepositoryContract $repository;

    private const VALID_STATUSES = [
        'received', 'diagnosing', 'awaiting_parts', 'in_repair',
        'quality_check', 'ready', 'completed', 'cancelled',
    ];

    private const ALLOWED_TRANSITIONS = [
        'received' => ['diagnosing', 'cancelled'],
        'diagnosing' => ['awaiting_parts', 'in_repair', 'cancelled'],
        'awaiting_parts' => ['in_repair', 'cancelled'],
        'in_repair' => ['quality_check', 'cancelled'],
        'quality_check' => ['ready', 'in_repair', 'cancelled'],
        'ready' => ['completed', 'cancelled'],
        'completed' => [],
        'cancelled' => [],
    ];

    public function __construct(
        RepairJobRepositoryContract $repository,
        protected CustomerRepositoryContract $customerRepository,
        protected EmployeeRepositoryContract $employeeRepository,
    ) {
        $this->repository = $repository;
    }

    public function all(array $filters = []): Collection
    {
        return $this->repository->filter($filters, ['customer.profile', 'technician.profile', 'store', 'events']);
    }

    public function show(int $id): RepairJob
    {
        $job = $this->repository->find($id, ['*'], ['customer.profile', 'technician.profile', 'store', 'events.actor.profile']);

        if ($job === null) {
            throw new NotFoundException('Repair job not found');
        }

        return $job;
    }

    public function showByJobNumber(string $jobNumber): RepairJob
    {
        $job = $this->repository->findByJobNumber($jobNumber, ['customer.profile', 'technician.profile', 'store', 'events.actor.profile']);

        if ($job === null) {
            throw new NotFoundException('Repair job not found');
        }

        return $job;
    }

    public function getCustomerRepairJobs(int $customerId): Collection
    {
        return $this->repository->findByCustomer($customerId, ['customer.profile', 'technician.profile', 'store', 'events']);
    }

    public function create(CreateRepairJobRequestDTO $dto): RepairJob
    {
        $this->assertCustomerExists($dto->customerId);

        if ($dto->technicianId !== null) {
            $this->assertTechnicianExists($dto->technicianId);
        }

        $attributes = $dto->toArray();
        $attributes['job_number'] = $this->generateJobNumber();
        $attributes['status'] = 'received';

        return $this->repository->create($attributes);
    }

    public function update(int $id, UpdateRepairJobRequestDTO $dto): RepairJob
    {
        $job = $this->show($id);

        if (in_array($job->status, ['completed', 'cancelled'])) {
            throw new \Exception('Completed or cancelled repair jobs cannot be updated');
        }

        $data = $dto->toArray();

        if (isset($data['technician_id']) && $data['technician_id'] !== $job->technician_id) {
            $this->assertTechnicianExists($data['technician_id']);
        }

        $this->repository->update($id, $data);

        return $this->show($id);
    }

    public function submitQuote(int $id, SubmitQuoteRequestDTO $dto): RepairJob
    {
        $job = $this->show($id);

        if (in_array($job->status, ['completed', 'cancelled'])) {
            throw new \Exception('Cannot quote a completed or cancelled repair job');
        }

        $this->repository->update($id, $dto->toArray());

        return $this->show($id);
    }

    public function approveQuote(int $id): RepairJob
    {
        $job = $this->show($id);

        if ($job->quote_amount === null) {
            throw new \Exception('No quote has been submitted for this repair job');
        }

        if ($job->quote_approved_at !== null) {
            throw new \Exception('Quote has already been approved');
        }

        $this->repository->update($id, [
            'quote_approved_at' => now(),
        ]);

        return $this->show($id);
    }

    public function assign(int $id, AssignTechnicianRequestDTO $dto): RepairJob
    {
        $job = $this->show($id);

        if (in_array($job->status, ['completed', 'cancelled'])) {
            throw new \Exception('Cannot assign a completed or cancelled repair job');
        }

        $this->assertTechnicianExists($dto->technicianId);

        $this->repository->update($id, $dto->toArray());

        return $this->show($id);
    }

    public function updateStatus(int $id, string $status): RepairJob
    {
        $job = $this->show($id);

        if (! in_array($status, self::VALID_STATUSES)) {
            throw new \Exception('Invalid repair job status');
        }

        if (! in_array($status, self::ALLOWED_TRANSITIONS[$job->status] ?? [])) {
            throw new \Exception("Cannot transition repair job from '{$job->status}' to '{$status}'");
        }

        $this->repository->updateStatus($id, $status);

        return $this->show($id);
    }

    public function complete(int $id): RepairJob
    {
        $job = $this->show($id);

        if ($job->status !== 'ready') {
            throw new \Exception('Only ready repair jobs can be marked complete');
        }

        $this->repository->update($id, [
            'status' => 'completed',
            'completed_at' => now(),
        ]);

        return $this->show($id);
    }

    public function timeline(int $id): Collection
    {
        $this->show($id);

        return $this->repository->find($id, ['*'], ['events.actor.profile'])->events;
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

    protected function generateJobNumber(): string
    {
        return 'RJB-' . strtoupper(Str::random(10));
    }
}