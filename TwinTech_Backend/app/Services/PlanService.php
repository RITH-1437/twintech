<?php

namespace App\Services;

use App\DTO\Request\Plan\CreatePlanRequestDTO;
use App\DTO\Request\Plan\UpdatePlanRequestDTO;
use App\Exceptions\NotFoundException;
use App\Models\Plan;
use App\Repositories\Contracts\PlanRepositoryContract;
use Illuminate\Database\Eloquent\Collection;

class PlanService extends BaseService
{
    protected PlanRepositoryContract $repository;

    public function __construct(PlanRepositoryContract $repository)
    {
        $this->repository = $repository;
    }

    public function all(): Collection
    {
        return $this->repository->allOrdered();
    }

    public function show(int $id): Plan
    {
        $plan = $this->repository->find($id);

        if ($plan === null) {
            throw new NotFoundException('Plan not found');
        }

        return $plan;
    }

    public function create(CreatePlanRequestDTO $dto): Plan
    {
        return $this->repository->create($dto->toArray());
    }

    public function update(int $id, UpdatePlanRequestDTO $dto): Plan
    {
        $this->show($id);

        $this->repository->update($id, $dto->toArray());

        return $this->show($id);
    }

    public function destroy(int $id): void
    {
        $this->show($id);

        $this->repository->delete($id);
    }

    public function toggleFeatured(int $id): Plan
    {
        $plan = $this->show($id);

        $this->repository->toggleFeatured($id, ! $plan->is_featured);

        return $this->show($id);
    }
}