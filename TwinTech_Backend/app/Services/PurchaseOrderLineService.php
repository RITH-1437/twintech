<?php

namespace App\Services;

use App\DTO\Request\PurchaseOrder\PurchaseOrderLineRequestDTO;
use App\Exceptions\NotFoundException;
use App\Models\PurchaseOrderLine;
use App\Repositories\Contracts\PurchaseOrderLineRepositoryContract;
use Illuminate\Database\Eloquent\Collection;

class PurchaseOrderLineService extends BaseService
{
    protected PurchaseOrderLineRepositoryContract $repository;

    public function __construct(
        PurchaseOrderLineRepositoryContract $repository,
    ) {
        $this->repository = $repository;
    }

    public function forPurchaseOrder(int $purchaseOrderId): Collection
    {
        return $this->repository->findByPurchaseOrder($purchaseOrderId, ['product']);
    }

    public function show(int $id): PurchaseOrderLine
    {
        $line = $this->repository->find($id, ['*'], ['product', 'purchaseOrder']);

        if ($line === null) {
            throw new NotFoundException('Purchase order line not found');
        }

        return $line;
    }

    public function create(int $purchaseOrderId, PurchaseOrderLineRequestDTO $dto): PurchaseOrderLine
    {
        $data = $dto->toArray();
        $data['purchase_order_id'] = $purchaseOrderId;

        return $this->repository->create($data);
    }

    public function update(int $id, PurchaseOrderLineRequestDTO $dto): PurchaseOrderLine
    {
        $this->assertLineExists($id);

        $data = $dto->toArray();
        $this->repository->update($id, $data);

        return $this->show($id);
    }

    public function delete(int $id): void
    {
        $this->assertLineExists($id);

        $this->repository->delete($id);
    }

    public function receiveQuantity(int $id, int $quantity): PurchaseOrderLine
    {
        $line = $this->show($id);

        $newQuantityReceived = $line->qty_received + $quantity;

        if ($newQuantityReceived > $line->qty) {
            throw new \Exception('Cannot receive more than ordered quantity');
        }

        $this->repository->update($id, [
            'qty_received' => $newQuantityReceived,
        ]);

        return $this->show($id);
    }

    protected function assertLineExists(int $id): void
    {
        if ($this->repository->find($id) === null) {
            throw new NotFoundException('Purchase order line not found');
        }
    }
}
