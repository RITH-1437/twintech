<?php

namespace App\Services;

use App\DTO\Request\PurchaseOrder\PurchaseOrderRequestDTO;
use App\DTO\Request\PurchaseOrder\UpdatePurchaseOrderRequestDTO;
use App\Exceptions\NotFoundException;
use App\Models\PurchaseOrder;
use App\Repositories\Contracts\PurchaseOrderLineRepositoryContract;
use App\Repositories\Contracts\PurchaseOrderRepositoryContract;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Str;

class PurchaseOrderService extends BaseService
{
    protected PurchaseOrderRepositoryContract $repository;

    public function __construct(
        PurchaseOrderRepositoryContract $repository,
        protected PurchaseOrderLineRepositoryContract $lineRepository,
    ) {
        $this->repository = $repository;
    }

    public function all(): Collection
    {
        return $this->repository->all(['*'], ['supplier', 'raisedBy', 'lines.product']);
    }

    public function show(int $id): PurchaseOrder
    {
        $po = $this->repository->find($id, ['*'], ['supplier', 'raisedBy', 'lines.product']);

        if ($po === null) {
            throw new NotFoundException('Purchase order not found');
        }

        return $po;
    }

    public function showByPoNumber(string $poNumber): PurchaseOrder
    {
        $po = $this->repository->findByPoNumber($poNumber, ['supplier', 'raisedBy', 'lines.product']);

        if ($po === null) {
            throw new NotFoundException('Purchase order not found');
        }

        return $po;
    }

    public function create(PurchaseOrderRequestDTO $dto): PurchaseOrder
    {
        $data = $dto->toArray();
        $data['po_number'] = $this->generatePoNumber();

        return $this->repository->create($data);
    }

    public function update(int $id, UpdatePurchaseOrderRequestDTO $dto): PurchaseOrder
    {
        $this->assertPurchaseOrderExists($id);

        $this->repository->update($id, $dto->toArray());

        return $this->show($id);
    }

    public function delete(int $id): void
    {
        $this->assertPurchaseOrderExists($id);

        $this->repository->delete($id);
    }

    public function submit(int $id): PurchaseOrder
    {
        $po = $this->show($id);

        if ($po->status !== 'pending') {
            throw new \Exception('Only pending purchase orders can be submitted');
        }

        $this->repository->updateStatus($id, 'approved');

        return $this->show($id);
    }

    public function approve(int $id): PurchaseOrder
    {
        $po = $this->show($id);

        if (! in_array($po->status, ['pending', 'approved'])) {
            throw new \Exception('Purchase order cannot be approved');
        }

        $this->repository->updateStatus($id, 'approved');

        return $this->show($id);
    }

    public function receive(int $id): PurchaseOrder
    {
        $po = $this->show($id);

        if ($po->status !== 'approved' && $po->status !== 'processing') {
            throw new \Exception('Purchase order must be approved before receiving');
        }

        $this->repository->updateStatus($id, 'processing');

        return $this->show($id);
    }

    public function complete(int $id): PurchaseOrder
    {
        $po = $this->show($id);

        if ($po->status !== 'processing') {
            throw new \Exception('Purchase order must be in processing status to complete');
        }

        $this->repository->updateStatus($id, 'completed');

        return $this->show($id);
    }

    public function cancel(int $id): PurchaseOrder
    {
        $po = $this->show($id);

        if ($po->status === 'completed') {
            throw new \Exception('Cannot cancel completed purchase order');
        }

        $this->repository->updateStatus($id, 'cancelled');

        return $this->show($id);
    }

    public function byStatus(string $status): Collection
    {
        return $this->repository->findByStatus($status, ['supplier', 'raisedBy']);
    }

    public function bySupplier(int $supplierId): Collection
    {
        return $this->repository->findBySupplier($supplierId, ['supplier', 'raisedBy']);
    }

    public function calculateTotal(int $id): float
    {
        $po = $this->show($id);

        $total = $po->lines->sum(function ($line) {
            return $line->qty * $line->unit_cost;
        });

        $this->repository->update($id, ['total' => $total]);

        return $total;
    }

    protected function generatePoNumber(): string
    {
        $prefix = 'PO';
        $date = now()->format('Ymd');
        $random = strtoupper(Str::random(4));

        return "{$prefix}-{$date}-{$random}";
    }

    protected function assertPurchaseOrderExists(int $id): void
    {
        if ($this->repository->find($id) === null) {
            throw new NotFoundException('Purchase order not found');
        }
    }
}
