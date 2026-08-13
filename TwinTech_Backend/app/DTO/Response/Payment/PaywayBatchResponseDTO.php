<?php

namespace App\DTO\Response\Payment;

use App\Models\PaywayBatch;

class PaywayBatchResponseDTO
{
    public function __construct(
        public readonly int $id,
        public readonly string $batchCode,
        public readonly ?string $windowStart,
        public readonly ?string $windowEnd,
        public readonly int $txnCount,
        public readonly float $gross,
        public readonly float $fees,
        public readonly float $expectedPayout,
        public readonly float $postedPayout,
        public readonly float $variance,
        public readonly string $status,
        public readonly ?int $reconciledBy,
        public readonly ?string $reconciledAt,
        public readonly ?string $createdAt,
        public readonly ?string $updatedAt,
    ) {}

    public static function fromModel(PaywayBatch $batch): self
    {
        return new self(
            id: $batch->id,
            batchCode: $batch->batch_code,
            windowStart: $batch->window_start?->toIso8601String(),
            windowEnd: $batch->window_end?->toIso8601String(),
            txnCount: $batch->txn_count,
            gross: $batch->gross,
            fees: $batch->fees,
            expectedPayout: $batch->expected_payout,
            postedPayout: $batch->posted_payout,
            variance: $batch->variance ?? ($batch->posted_payout - $batch->expected_payout),
            status: $batch->status,
            reconciledBy: $batch->reconciled_by,
            reconciledAt: $batch->reconciled_at?->toIso8601String(),
            createdAt: $batch->created_at?->toIso8601String() ?? '',
            updatedAt: $batch->updated_at?->toIso8601String() ?? '',
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'batch_code' => $this->batchCode,
            'window_start' => $this->windowStart,
            'window_end' => $this->windowEnd,
            'txn_count' => $this->txnCount,
            'gross' => $this->gross,
            'fees' => $this->fees,
            'expected_payout' => $this->expectedPayout,
            'posted_payout' => $this->postedPayout,
            'variance' => $this->variance,
            'status' => $this->status,
            'reconciled_by' => $this->reconciledBy,
            'reconciled_at' => $this->reconciledAt,
            'created_at' => $this->createdAt,
            'updated_at' => $this->updatedAt,
        ];
    }
}
