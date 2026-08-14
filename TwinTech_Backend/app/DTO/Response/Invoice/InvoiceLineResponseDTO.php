<?php

namespace App\DTO\Response\Invoice;

use App\Models\InvoiceLine;

class InvoiceLineResponseDTO
{
    public function __construct(
        public readonly int $id,
        public readonly int $invoiceId,
        public readonly string $description,
        public readonly int $qty,
        public readonly float $unitPrice,
        public readonly float $lineTotal,
        public readonly float $taxRate,
        public readonly float $taxAmount,
        public readonly float $totalWithTax,
        public readonly ?string $createdAt,
    ) {}

    public static function fromModel(InvoiceLine $line): self
    {
        return new self(
            id: $line->id,
            invoiceId: $line->invoice_id,
            description: $line->description,
            qty: $line->qty,
            unitPrice: $line->unit_price,
            lineTotal: $line->line_total,
            taxRate: $line->tax_rate,
            taxAmount: $line->getTaxAmountAttribute(),
            totalWithTax: $line->getTotalWithTaxAttribute(),
            createdAt: $line->created_at?->toIso8601String() ?? '',
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'invoice_id' => $this->invoiceId,
            'description' => $this->description,
            'qty' => $this->qty,
            'unit_price' => $this->unitPrice,
            'line_total' => $this->lineTotal,
            'tax_rate' => $this->taxRate,
            'tax_amount' => $this->taxAmount,
            'total_with_tax' => $this->totalWithTax,
            'created_at' => $this->createdAt,
        ];
    }
}