<?php

namespace App\DTO\Request\Payment;

use Illuminate\Http\Request;

class CreatePaymentRequestDTO
{
    public function __construct(
        public readonly int $orderId,
        public readonly ?int $customerId,
        public readonly float $amount,
        public readonly string $method,
        public readonly ?int $batchId = null,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            orderId: (int) $request->input('order_id'),
            customerId: $request->filled('customer_id') ? (int) $request->input('customer_id') : null,
            amount: (float) $request->input('amount'),
            method: (string) $request->input('method'),
            batchId: $request->filled('batch_id') ? (int) $request->input('batch_id') : null,
        );
    }

    public function toArray(): array
    {
        return [
            'order_id' => $this->orderId,
            'customer_id' => $this->customerId,
            'amount' => $this->amount,
            'method' => $this->method,
            'batch_id' => $this->batchId,
        ];
    }
}
