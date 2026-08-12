<?php

namespace App\DTO\Response\Warehouse;

use App\Models\Warehouse;

class WarehouseResponseDTO
{
    public static function fromWarehouse(Warehouse $warehouse): array
    {
        return [
            'id' => $warehouse->id,
            'code' => $warehouse->code,
            'name' => $warehouse->name,
            'store_id' => $warehouse->store_id,
            'city' => $warehouse->city,
            'created_at' => $warehouse->created_at?->toISOString(),
            'updated_at' => $warehouse->updated_at?->toISOString(),
        ];
    }
}
