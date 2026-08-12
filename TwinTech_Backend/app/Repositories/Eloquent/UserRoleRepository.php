<?php

namespace App\Repositories\Eloquent;

use App\Models\UserRole;
use App\Repositories\Contracts\UserRoleRepositoryContract;
use Illuminate\Database\Eloquent\Collection;

class UserRoleRepository extends BaseRepository implements UserRoleRepositoryContract
{
    protected function modelClass(): string
    {
        return UserRole::class;
    }

    public function findByUserId(int $userId): Collection
    {
        return $this->model->newQuery()
            ->where('user_id', $userId)
            ->get();
    }

    public function findRoleForUser(int $userId, string $role): ?UserRole
    {
        return $this->model->newQuery()
            ->where('user_id', $userId)
            ->where('role', $role)
            ->first();
    }
}
