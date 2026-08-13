<?php

namespace App\Services;

use App\DTO\Request\StockMovement\StockMovementRequestDTO;
use App\Exceptions\NotFoundException;
use App\Models\StockMovement;
use App\Repositories\Contracts\InventoryItemRepositoryContract;
use App\Repositories\Contracts\StockMovementRepositoryContract;
use Illuminate\Database\Eloquent\Collection;

class StockMovementService extends BaseService
{
    protected StockMovementRepositoryContract $repository;

    private const VALID_REASONS = ['purchase', 'sale', 'return', 'repair_part', 'adjustment', 'transfer'];

    public function __construct(
        StockMovementRepositoryContract $repository,
        protected InventoryItemRepositoryContract $inventoryItemRepository,
    ) {
        $this->repository = $repository;
    }

    public function all(): Collection
    {
        return $this->repository->all(['inventoryItem.product', 'inventoryItem.warehouse', 'actor']);
    }

    public function show(int $id): StockMovement
    {
        $movement = $this->repository->find($id, ['*'], ['inventoryItem.product', 'inventoryItem.warehouse', 'actor']);

        if ($movement === null) {
            throw new NotFoundException('Stock movement not found');
        }

        return $movement;
    }

    public function forInventoryItem(int $inventoryItemId): Collection
    {
        $this->assertInventoryItemExists($inventoryItemId);

        return $this->repository->findByInventoryItem($inventoryItemId);
    }

    public function byReason(string $reason): Collection
    {
        return $this->repository->findByReason($reason);
    }

    public function byActor(int $actorId): Collection
    {
        return $this->repository->findByActor($actorId);
    }

    public function recent(int $limit = 50): Collection
    {
        return $this->repository->findRecent($limit);
    }

    public function create(StockMovementRequestDTO $dto): StockMovement
    {
        $this->assertInventoryItemExists($dto->inventoryItemId);

        return $this->repository->create($dto->toArray());
    }

    /**
     * Log a stock movement and update inventory
     */
    public function logMovement(
        int $inventoryItemId,
        int $delta,
        string $reason,
        ?int $actorId = null,
        ?string $refType = null,
        ?int $refId = null
    ): StockMovement {
        $this->assertInventoryItemExists($inventoryItemId);

        // Create the movement record
        $movement = $this->repository->create([
            'inventory_item_id' => $inventoryItemId,
            'delta' => $delta,
            'reason' => $reason,
            'actor_id' => $actorId,
            'ref_type' => $refType,
            'ref_id' => $refId,
        ]);

        // Update the inventory item's on_hand quantity
        $this->inventoryItemRepository->adjustStock($inventoryItemId, $delta);

        return $movement;
    }

    protected function assertInventoryItemExists(int $inventoryItemId): void
    {
        if ($this->inventoryItemRepository->find($inventoryItemId) === null) {
            throw new NotFoundException('Inventory item not found');
        }
    }
}
