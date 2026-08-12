<?php

namespace App\Repositories\Contracts;

use App\Models\UserRole;
use Illuminate\Database\Eloquent\Collection;

interface UserRoleRepositoryContract extends BaseRepositoryContract
{
    public function findByUserId(string $userId): Collection;

    public function findRoleForUser(string $userId, string $role): ?UserRole;
}
