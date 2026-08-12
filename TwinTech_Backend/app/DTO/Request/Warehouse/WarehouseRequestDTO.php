<?php

namespace App\DTO\Request\Warehouse;

use Illuminate\Http\Request;

class WarehouseRequestDTO
{
    public function __construct(
        public readonly string $code,
        public readonly string $name,
        public readonly ?string $storeId,
        public readonly ?string $city,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            code: $request->string('code')->toString(),
            name: $request->string('name')->toString(),
            storeId: $request->string('store_id')->toString() ?: null,
            city: $request->string('city')->toString() ?: null,
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'code' => $this->code,
            'name' => $this->name,
            'store_id' => $this->storeId,
            'city' => $this->city,
        ], fn ($value) => $value !== null);
    }
}
