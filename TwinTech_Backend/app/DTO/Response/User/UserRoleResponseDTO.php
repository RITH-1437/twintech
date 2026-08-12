<?php

namespace App\DTO\Response\User;

use App\Models\UserRole;

class UserRoleResponseDTO
{
    public static function fromUserRole(UserRole $userRole): array
    {
        return [
            'id' => $userRole->id,
            'user_id' => $userRole->user_id,
            'role' => $userRole->role instanceof \App\Enums\UserRole ? $userRole->role->value : $userRole->role,
            'created_at' => $userRole->created_at?->toISOString(),
        ];
    }
}
