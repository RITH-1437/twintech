<?php

namespace App\DTO\Response\Supplier;

use App\Enums\SupplierStatus;
use App\Models\Supplier;

class SupplierResponseDTO
{
    public static function fromSupplier(Supplier $supplier): array
    {
        return [
            'id' => $supplier->id,
            'code' => $supplier->code,
            'name' => $supplier->name,
            'contact_email' => $supplier->contact_email,
            'category' => $supplier->category,
            'lead_time_days' => $supplier->lead_time_days,
            'total_spend' => $supplier->total_spend,
            'status' => $supplier->status instanceof SupplierStatus ? $supplier->status->value : $supplier->status,
            'created_at' => $supplier->created_at?->toISOString(),
            'updated_at' => $supplier->updated_at?->toISOString(),
        ];
    }
}
