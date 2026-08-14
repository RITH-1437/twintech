<?php

namespace App\DTO\Response\Invoice;

use App\Models\Invoice;

class InvoiceResponseDTO
{
    public function __construct(
        public readonly int $id,
        public readonly string $invoiceNumber,
        public readonly ?int $orderId,
        public readonly ?string $orderNumber,
        public readonly ?int $repairJobId,
        public readonly ?string $repairJobNumber,
        public readonly int $customerId,
        public readonly ?string $customerName,
        public readonly float $amount,
        public readonly string $status,
        public readonly ?string $issuedAt,
        public readonly ?string $dueAt,
        public readonly ?string $pdfUrl,
        public readonly ?string $createdAt,
        public readonly ?array $lines,
    ) {}

    public static function fromModel(Invoice $invoice): self
    {
        return new self(
            id: $invoice->id,
            invoiceNumber: $invoice->invoice_number,
            orderId: $invoice->order_id,
            orderNumber: $invoice->order?->order_number ?? null,
            repairJobId: $invoice->repair_job_id,
            repairJobNumber: $invoice->repairJob?->job_number ?? null,
            customerId: $invoice->customer_id,
            customerName: $invoice->customer?->profile?->full_name ?? null,
            amount: $invoice->amount,
            status: $invoice->status,
            issuedAt: $invoice->issued_at?->toIso8601String(),
            dueAt: $invoice->due_at?->toIso8601String(),
            pdfUrl: $invoice->pdf_url,
            createdAt: $invoice->created_at?->toIso8601String() ?? '',
            lines: $invoice->relationLoaded('lines')
                ? $invoice->lines->map(fn ($line) => InvoiceLineResponseDTO::fromModel($line)->toArray())->all()
                : null,
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'invoice_number' => $this->invoiceNumber,
            'order_id' => $this->orderId,
            'order_number' => $this->orderNumber,
            'repair_job_id' => $this->repairJobId,
            'repair_job_number' => $this->repairJobNumber,
            'customer_id' => $this->customerId,
            'customer_name' => $this->customerName,
            'amount' => $this->amount,
            'status' => $this->status,
            'issued_at' => $this->issuedAt,
            'due_at' => $this->dueAt,
            'pdf_url' => $this->pdfUrl,
            'created_at' => $this->createdAt,
            'lines' => $this->lines,
        ];
    }
}