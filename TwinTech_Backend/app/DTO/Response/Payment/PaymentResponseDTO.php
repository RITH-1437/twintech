<?php

namespace App\DTO\Response\Payment;

use App\Models\Payment;

class PaymentResponseDTO
{
    public function __construct(
        public readonly int $id,
        public readonly string $tranId,
        public readonly ?int $orderId,
        public readonly ?string $orderNumber,
        public readonly ?int $customerId,
        public readonly ?string $customerName,
        public readonly ?int $batchId,
        public readonly float $amount,
        public readonly float $fee,
        public readonly float $net,
        public readonly string $method,
        public readonly string $status,
        public readonly ?string $authCode,
        public readonly ?string $capturedAt,
        public readonly ?string $createdAt,
    ) {}

    public static function fromModel(Payment $payment): self
    {
        return new self(
            id: $payment->id,
            tranId: $payment->tran_id,
            orderId: $payment->order_id,
            orderNumber: $payment->order?->order_number ?? null,
            customerId: $payment->customer_id,
            customerName: $payment->customer?->profile?->full_name ?? null,
            batchId: $payment->batch_id,
            amount: $payment->amount,
            fee: $payment->fee,
            net: $payment->net ?? ($payment->amount - $payment->fee),
            method: $payment->method,
            status: $payment->status,
            authCode: $payment->auth_code,
            capturedAt: $payment->captured_at?->toIso8601String(),
            createdAt: $payment->created_at?->toIso8601String() ?? '',
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'tran_id' => $this->tranId,
            'order_id' => $this->orderId,
            'order_number' => $this->orderNumber,
            'customer_id' => $this->customerId,
            'customer_name' => $this->customerName,
            'batch_id' => $this->batchId,
            'amount' => $this->amount,
            'fee' => $this->fee,
            'net' => $this->net,
            'method' => $this->method,
            'status' => $this->status,
            'auth_code' => $this->authCode,
            'captured_at' => $this->capturedAt,
            'created_at' => $this->createdAt,
        ];
    }
}
