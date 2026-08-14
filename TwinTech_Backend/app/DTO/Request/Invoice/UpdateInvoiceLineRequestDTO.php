<?php

namespace App\DTO\Request\Invoice;

use Illuminate\Http\Request;

class UpdateInvoiceLineRequestDTO
{
    public function __construct(
        public readonly ?string $description,
        public readonly ?int $qty,
        public readonly ?float $unitPrice,
        public readonly ?float $taxRate,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            description: $request->input('description'),
            qty: $request->filled('qty') ? (int) $request->input('qty') : null,
            unitPrice: $request->filled('unit_price') ? (float) $request->input('unit_price') : null,
            taxRate: $request->filled('tax_rate') ? (float) $request->input('tax_rate') : null,
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'description' => $this->description,
            'qty' => $this->qty,
            'unit_price' => $this->unitPrice,
            'tax_rate' => $this->taxRate,
        ], fn ($value) => $value !== null);
    }
}