<?php

namespace App\Services;

use App\DTO\Request\RepairEvent\CreateRepairEventRequestDTO;
use App\DTO\Request\RepairEvent\UpdateRepairEventRequestDTO;
use App\Exceptions\NotFoundException;
use App\Models\RepairEvent;
use App\Repositories\Contracts\RepairEventRepositoryContract;
use App\Repositories\Contracts\RepairJobRepositoryContract;
use Illuminate\Database\Eloquent\Collection;

class RepairEventService extends BaseService
{
    protected RepairEventRepositoryContract $repository;

    public function __construct(
        RepairEventRepositoryContract $repository,
        protected RepairJobRepositoryContract $repairJobRepository,
    ) {
        $this->repository = $repository;
    }

    public function forRepairJob(int $repairJobId, bool $customerVisibleOnly = false): Collection
    {
        $this->assertRepairJobExists($repairJobId);

        return $customerVisibleOnly
            ? $this->repository->findCustomerVisibleByRepairJob($repairJobId, ['actor.profile'])
            : $this->repository->findByRepairJob($repairJobId, ['actor.profile']);
    }

    public function show(int $id): RepairEvent
    {
        $event = $this->repository->find($id, ['*'], ['actor.profile']);

        if ($event === null) {
            throw new NotFoundException('Repair event not found');
        }

        return $event;
    }

    public function create(CreateRepairEventRequestDTO $dto): RepairEvent
    {
        $this->assertRepairJobExists($dto->repairJobId);

        return $this->repository->create($dto->toArray());
    }

    public function update(int $id, UpdateRepairEventRequestDTO $dto): RepairEvent
    {
        $this->show($id);

        $this->repository->update($id, $dto->toArray());

        return $this->show($id);
    }

    public function delete(int $id): void
    {
        $this->show($id);

        $this->repository->delete($id);
    }

    protected function assertRepairJobExists(int $repairJobId): void
    {
        if ($this->repairJobRepository->find($repairJobId) === null) {
            throw new NotFoundException('Repair job not found');
        }
    }
}