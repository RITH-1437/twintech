<?php

namespace App\Services;

use App\DTO\Request\StockUnit\StockUnitRequestDTO;
use App\DTO\Request\StockUnit\UpdateStockUnitRequestDTO;
use App\Exceptions\NotFoundException;
use App\Exceptions\ValidationException;
use App\Models\StockUnit;
use App\Repositories\Contracts\InventoryItemRepositoryContract;
use App\Repositories\Contracts\StockUnitRepositoryContract;
use Illuminate\Database\Eloquent\Collection;

class StockUnitService extends BaseService
{
    protected StockUnitRepositoryContract $repository;

    private const VALID_STATES = ['in_stock', 'sold', 'rma', 'scrapped'];

    public function __construct(
        StockUnitRepositoryContract $repository,
        protected InventoryItemRepositoryContract $inventoryItemRepository,
    ) {
        $this->repository = $repository;
    }

    public function all(): Collection
    {
        return $this->repository->all(['inventoryItem.product', 'inventoryItem.warehouse']);
    }

    public function show(int $id): StockUnit
    {
        $unit = $this->repository->find($id, ['*'], ['inventoryItem.product', 'inventoryItem.warehouse']);

        if ($unit === null) {
            throw new NotFoundException('Stock unit not found');
        }

        return $unit;
    }

    public function findBySerial(string $serial): StockUnit
    {
        $unit = $this->repository->findBySerial($serial);

        if ($unit === null) {
            throw new NotFoundException('Stock unit not found');
        }

        return $unit;
    }

    public function forInventoryItem(int $inventoryItemId): Collection
    {
        $this->assertInventoryItemExists($inventoryItemId);

        return $this->repository->findByInventoryItem($inventoryItemId);
    }

    public function byState(string $state): Collection
    {
        $this->validateState($state);

        return $this->repository->findByState($state);
    }

    public function create(StockUnitRequestDTO $dto): StockUnit
    {
        $this->assertInventoryItemExists($dto->inventoryItemId);
        $this->validateState($dto->state);

        // Check if serial number already exists
        if ($dto->serial !== null) {
            $existing = $this->repository->findBySerial($dto->serial);
            if ($existing !== null) {
                throw new ValidationException(
                    ['serial' => ['Serial number already exists']],
                    'Serial number already exists'
                );
            }
        }

        return $this->repository->create($dto->toArray());
    }

    public function update(int $id, UpdateStockUnitRequestDTO $dto): StockUnit
    {
        $unit = $this->repository->find($id);

        if ($unit === null) {
            throw new NotFoundException('Stock unit not found');
        }

        // Validate state if provided
        if ($dto->state !== null) {
            $this->validateState($dto->state);
        }

        // Check serial uniqueness if updating
        if ($dto->serial !== null && $dto->serial !== $unit->serial) {
            $existing = $this->repository->findBySerial($dto->serial);
            if ($existing !== null) {
                throw new ValidationException(
                    ['serial' => ['Serial number already exists']],
                    'Serial number already exists'
                );
            }
        }

        $updated = $this->repository->update($id, $dto->toArray());

        if ($updated === null) {
            throw new NotFoundException('Stock unit not found');
        }

        return $updated;
    }

    public function delete(int $id): void
    {
        $deleted = $this->repository->delete($id);

        if (! $deleted) {
            throw new NotFoundException('Stock unit not found');
        }
    }

    public function updateState(int $id, string $state): StockUnit
    {
        $this->validateState($state);

        $unit = $this->repository->find($id);

        if ($unit === null) {
            throw new NotFoundException('Stock unit not found');
        }

        $updated = $this->repository->updateState($id, $state);

        if ($updated === null) {
            throw new NotFoundException('Stock unit not found');
        }

        return $updated;
    }

    protected function validateState(string $state): void
    {
        if (! in_array($state, self::VALID_STATES, true)) {
            throw new ValidationException(
                ['state' => ['Invalid state. Must be one of: '.implode(', ', self::VALID_STATES)]],
                'Invalid state'
            );
        }
    }

    protected function assertInventoryItemExists(int $inventoryItemId): void
    {
        if ($this->inventoryItemRepository->find($inventoryItemId) === null) {
            throw new NotFoundException('Inventory item not found');
        }
    }
}
