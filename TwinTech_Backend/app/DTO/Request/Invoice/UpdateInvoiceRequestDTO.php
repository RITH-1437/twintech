<?php

namespace App\DTO\Request\Invoice;

use Illuminate\Http\Request;

class UpdateInvoiceRequestDTO
{
    public function __construct(
        public readonly ?int $orderId,
        public readonly ?int $repairJobId,
        public readonly ?int $customerId,
        public readonly ?float $amount,
        public readonly ?string $dueAt,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            orderId: $request->filled('order_id') ? (int) $request->input('order_id') : null,
            repairJobId: $request->filled('repair_job_id') ? (int) $request->input('repair_job_id') : null,
            customerId: $request->filled('customer_id') ? (int) $request->input('customer_id') : null,
            amount: $request->filled('amount') ? (float) $request->input('amount') : null,
            dueAt: $request->input('due_at'),
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'order_id' => $this->orderId,
            'repair_job_id' => $this->repairJobId,
            'customer_id' => $this->customerId,
            'amount' => $this->amount,
            'due_at' => $this->dueAt,
        ], fn ($value) => $value !== null);
    }
}