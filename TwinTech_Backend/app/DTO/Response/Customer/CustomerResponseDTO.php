<?php

namespace App\DTO\Response\Customer;

use App\Enums\CustomerTier;
use App\Models\Customer;
use App\Models\Profile;

class CustomerResponseDTO
{
    public static function fromCustomer(Customer $customer): array
    {
        return [
            'id' => $customer->id,
            'profile_id' => $customer->profile_id,
            'customer_code' => $customer->customer_code,
            'company' => $customer->company,
            'default_address' => $customer->default_address,
            'lifetime_spend' => $customer->lifetime_spend,
            'orders_count' => $customer->orders_count,
            'tier' => $customer->tier instanceof CustomerTier ? $customer->tier->value : $customer->tier,
            'joined_at' => $customer->joined_at?->toISOString(),
            'profile' => $customer->relationLoaded('profile') && $customer->profile !== null ? self::profile($customer->profile) : null,
            'created_at' => $customer->created_at?->toISOString(),
            'updated_at' => $customer->updated_at?->toISOString(),
        ];
    }

    private static function profile(Profile $profile): array
    {
        return [
            'id' => $profile->id,
            'full_name' => $profile->full_name,
            'email' => $profile->email,
            'phone' => $profile->phone,
        ];
    }
}
