<?php

namespace App\DTO\Response\Store;

use App\Models\Store;

class StoreResponseDTO
{
    public static function fromStore(Store $store): array
    {
        return [
            'id' => $store->id,
            'name' => $store->name,
            'address' => $store->address,
            'city' => $store->city,
            'phone' => $store->phone,
            'hours' => $store->hours,
            'lat' => $store->lat,
            'lng' => $store->lng,
            'is_active' => $store->is_active,
            'services' => $store->services,
            'created_at' => $store->created_at?->toISOString(),
            'updated_at' => $store->updated_at?->toISOString(),
        ];
    }
}
