<?php

namespace App\DTO\Request\Invoice;

use Illuminate\Http\Request;

class CreateInvoiceRequestDTO
{
    public function __construct(
        public readonly ?int $orderId,
        public readonly ?int $repairJobId,
        public readonly int $customerId,
        public readonly float $amount,
        public readonly ?string $dueAt = null,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            orderId: $request->filled('order_id') ? (int) $request->input('order_id') : null,
            repairJobId: $request->filled('repair_job_id') ? (int) $request->input('repair_job_id') : null,
            customerId: (int) $request->input('customer_id'),
            amount: (float) $request->input('amount'),
            dueAt: $request->input('due_at'),
        );
    }

    public function toArray(): array
    {
        return [
            'order_id' => $this->orderId,
            'repair_job_id' => $this->repairJobId,
            'customer_id' => $this->customerId,
            'amount' => $this->amount,
            'due_at' => $this->dueAt,
        ];
    }
}