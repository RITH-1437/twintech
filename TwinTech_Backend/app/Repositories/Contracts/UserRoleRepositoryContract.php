<?php

namespace App\Repositories\Contracts;

use App\Models\UserRole;
use Illuminate\Database\Eloquent\Collection;

interface UserRoleRepositoryContract extends BaseRepositoryContract
{
    public function findByUserId(int $userId): Collection;

    public function findRoleForUser(int $userId, string $role): ?UserRole;
}
