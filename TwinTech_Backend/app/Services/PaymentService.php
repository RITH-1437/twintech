<?php

namespace App\Services;

use App\DTO\Request\Payment\CreatePaymentRequestDTO;
use App\Exceptions\NotFoundException;
use App\Models\Payment;
use App\Repositories\Contracts\OrderRepositoryContract;
use App\Repositories\Contracts\PaymentRepositoryContract;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Str;

class PaymentService extends BaseService
{
    protected PaymentRepositoryContract $repository;

    public function __construct(
        PaymentRepositoryContract $repository,
        protected OrderRepositoryContract $orderRepository,
    ) {
        $this->repository = $repository;
    }

    public function all(): Collection
    {
        return $this->repository->all(['*'], ['order', 'customer.profile', 'batch']);
    }

    public function show(int $id): Payment
    {
        $payment = $this->repository->find($id, ['*'], ['order', 'customer.profile', 'batch']);

        if ($payment === null) {
            throw new NotFoundException('Payment not found');
        }

        return $payment;
    }

    public function getByOrder(int $orderId): Collection
    {
        return $this->repository->findByOrder($orderId, ['order', 'customer.profile', 'batch']);
    }

    public function create(CreatePaymentRequestDTO $dto): Payment
    {
        $this->assertOrderExists($dto->orderId);

        $attributes = $dto->toArray();
        $attributes['tran_id'] = $this->generateTranId();
        $attributes['status'] = 'pending';

        return $this->repository->create($attributes);
    }

    public function confirm(int $id): Payment
    {
        $payment = $this->show($id);

        if (! in_array($payment->status, ['pending', 'failed'])) {
            throw new \Exception('Only pending or failed payments can be confirmed');
        }

        $this->repository->update($id, [
            'status' => 'settled',
            'captured_at' => now(),
        ]);

        // Update the order to paid
        if ($payment->order_id !== null) {
            $this->orderRepository->updateStatus($payment->order_id, 'paid');
        }

        return $this->show($id);
    }

    public function refund(int $id): Payment
    {
        $payment = $this->show($id);

        if ($payment->status !== 'settled') {
            throw new \Exception('Only settled payments can be refunded');
        }

        $this->repository->updateStatus($id, 'refunded');

        // Update the order to refunded
        if ($payment->order_id !== null) {
            $this->orderRepository->updateStatus($payment->order_id, 'refunded');
        }

        return $this->show($id);
    }

    public function filterByStatus(string $status): Collection
    {
        return $this->repository->findByStatus($status, ['order', 'customer.profile', 'batch']);
    }

    public function filterByMethod(string $method): Collection
    {
        return $this->repository->findByMethod($method, ['order', 'customer.profile', 'batch']);
    }

    protected function generateTranId(): string
    {
        return 'TXN-' . strtoupper(Str::random(16)) . '-' . now()->format('YmdHis');
    }

    protected function assertOrderExists(int $orderId): void
    {
        if ($this->orderRepository->find($orderId) === null) {
            throw new NotFoundException('Order not found');
        }
    }
}