<?php

namespace App\DTO\Request\StockUnit;

use Illuminate\Http\Request;

class UpdateStockUnitRequestDTO
{
    public function __construct(
        public ?string $serial = null,
        public ?int $warrantyMonths = null,
        public ?string $state = null,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            serial: $request->input('serial'),
            warrantyMonths: $request->has('warranty_months') ? (int) $request->input('warranty_months') : null,
            state: $request->input('state'),
        );
    }

    public function toArray(): array
    {
        $data = [];

        if ($this->serial !== null) {
            $data['serial'] = $this->serial;
        }

        if ($this->warrantyMonths !== null) {
            $data['warranty_months'] = $this->warrantyMonths;
        }

        if ($this->state !== null) {
            $data['state'] = $this->state;
        }

        return $data;
    }
}
