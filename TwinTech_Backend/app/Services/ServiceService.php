<?php

namespace App\Services;

use App\DTO\Request\Service\CreateServiceRequestDTO;
use App\DTO\Request\Service\UpdateServiceRequestDTO;
use App\Exceptions\NotFoundException;
use App\Models\Service;
use App\Repositories\Contracts\ServiceRepositoryContract;
use Illuminate\Database\Eloquent\Collection;

class ServiceService extends BaseService
{
    protected ServiceRepositoryContract $repository;

    public function __construct(ServiceRepositoryContract $repository)
    {
        $this->repository = $repository;
    }

    public function all(): Collection
    {
        return $this->repository->all();
    }

    public function show(int $id): Service
    {
        $service = $this->repository->find($id);

        if ($service === null) {
            throw new NotFoundException('Service not found');
        }

        return $service;
    }

    public function showBySlug(string $slug): Service
    {
        $service = $this->repository->findBySlug($slug);

        if ($service === null) {
            throw new NotFoundException('Service not found');
        }

        return $service;
    }

    public function create(CreateServiceRequestDTO $dto): Service
    {
        return $this->repository->create($dto->toArray());
    }

    public function update(int $id, UpdateServiceRequestDTO $dto): Service
    {
        $this->assertServiceExists($id);

        $this->repository->update($id, $dto->toArray());

        return $this->show($id);
    }

    public function delete(int $id): void
    {
        $this->assertServiceExists($id);

        $this->repository->delete($id);
    }

    public function activate(int $id): Service
    {
        $this->assertServiceExists($id);

        $this->repository->setActive($id, true);

        return $this->show($id);
    }

    public function deactivate(int $id): Service
    {
        $this->assertServiceExists($id);

        $this->repository->setActive($id, false);

        return $this->show($id);
    }

    protected function assertServiceExists(int $id): void
    {
        if ($this->repository->find($id) === null) {
            throw new NotFoundException('Service not found');
        }
    }
}
