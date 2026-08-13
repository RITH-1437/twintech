<?php

namespace App\Services;

use App\DTO\Request\Payment\SettlePaywayBatchRequestDTO;
use App\Exceptions\NotFoundException;
use App\Models\PaywayBatch;
use App\Repositories\Contracts\PaywayBatchRepositoryContract;
use App\Repositories\Contracts\PaymentRepositoryContract;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Str;

class PaywayBatchService extends BaseService
{
    protected PaywayBatchRepositoryContract $repository;

    public function __construct(
        PaywayBatchRepositoryContract $repository,
        protected PaymentRepositoryContract $paymentRepository,
    ) {
        $this->repository = $repository;
    }

    public function all(): Collection
    {
        return $this->repository->all(['*'], ['reconciledBy']);
    }

    public function show(int $id): PaywayBatch
    {
        $batch = $this->repository->find($id, ['*'], ['reconciledBy']);

        if ($batch === null) {
            throw new NotFoundException('Payway batch not found');
        }

        return $batch;
    }

    public function transactions(int $batchId): Collection
    {
        $this->show($batchId);

        return $this->repository->transactions($batchId, ['order', 'customer.profile']);
    }

    public function settle(SettlePaywayBatchRequestDTO $dto): PaywayBatch
    {
        // Gather settled payments that are not yet assigned to a batch
        $payments = $this->paymentRepository->findByStatus('settled')
            ->filter(fn ($payment) => $payment->batch_id === null);

        if ($payments->isEmpty()) {
            throw new \Exception('No settled payments available to settle');
        }

        $gross = $payments->sum('amount');
        $fees = $payments->sum('fee');
        $expectedPayout = $gross - $fees;

        $batch = $this->repository->create([
            'batch_code' => $this->generateBatchCode(),
            'window_start' => $payments->min('created_at'),
            'window_end' => now(),
            'txn_count' => $payments->count(),
            'gross' => $gross,
            'fees' => $fees,
            'expected_payout' => $expectedPayout,
            'posted_payout' => $dto->postedPayout ?? $expectedPayout,
            'status' => 'settled',
            'reconciled_by' => $dto->reconciledBy,
            'reconciled_at' => now(),
        ]);

        // Assign the batch to its payments
        foreach ($payments as $payment) {
            $this->paymentRepository->update($payment->id, ['batch_id' => $batch->id]);
        }

        return $this->show($batch->id);
    }

    protected function generateBatchCode(): string
    {
        return 'BATCH-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));
    }
}