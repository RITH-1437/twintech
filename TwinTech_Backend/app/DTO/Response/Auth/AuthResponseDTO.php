<?php

namespace App\DTO\Response\Auth;

use App\Enums\UserRole;
use App\Models\Profile;
use App\Models\User;

class AuthResponseDTO
{
    public static function fromUserAndToken(User $user, string $token, ?Profile $profile = null): array
    {
        return [
            'user' => UserResponseDTO::fromUser($user),
            'profile' => $profile !== null ? self::profile($profile) : null,
            'token' => TokenResponseDTO::fromToken($token),
        ];
    }

    public static function fromUser(User $user): array
    {
        return [
            'user' => UserResponseDTO::fromUser($user),
            'profile' => $user->profile !== null ? self::profile($user->profile) : null,
            'roles' => $user->roles
                ->pluck('role')
                ->map(fn ($role) => $role instanceof UserRole ? $role->value : $role)
                ->values()
                ->all(),
        ];
    }

    private static function profile(Profile $profile): array
    {
        return [
            'id' => $profile->id,
            'full_name' => $profile->full_name,
            'email' => $profile->email,
            'phone' => $profile->phone,
            'avatar_url' => $profile->avatar_url,
            'locale' => $profile->locale,
        ];
    }
}
