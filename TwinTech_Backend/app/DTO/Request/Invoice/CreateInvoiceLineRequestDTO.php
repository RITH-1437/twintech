<?php

namespace App\DTO\Request\Invoice;

use Illuminate\Http\Request;

class CreateInvoiceLineRequestDTO
{
    public function __construct(
        public readonly string $description,
        public readonly int $qty,
        public readonly float $unitPrice,
        public readonly float $taxRate = 0,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            description: (string) $request->input('description'),
            qty: (int) $request->input('qty'),
            unitPrice: (float) $request->input('unit_price'),
            taxRate: $request->filled('tax_rate') ? (float) $request->input('tax_rate') : 0,
        );
    }

    public function toArray(): array
    {
        return [
            'description' => $this->description,
            'qty' => $this->qty,
            'unit_price' => $this->unitPrice,
            'line_total' => round($this->qty * $this->unitPrice, 2),
            'tax_rate' => $this->taxRate,
        ];
    }
}