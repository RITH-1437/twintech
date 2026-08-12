<?php

namespace App\DTO\Response\User;

use App\Models\Profile;

class ProfileResponseDTO
{
    public static function fromProfile(Profile $profile): array
    {
        return [
            'id' => $profile->id,
            'full_name' => $profile->full_name,
            'email' => $profile->email,
            'phone' => $profile->phone,
            'avatar_url' => $profile->avatar_url,
            'locale' => $profile->locale,
            'created_at' => $profile->created_at?->toISOString(),
            'updated_at' => $profile->updated_at?->toISOString(),
        ];
    }
}
