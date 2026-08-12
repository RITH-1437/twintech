<?php

namespace App\Repositories\Eloquent;

use App\Models\Profile;
use App\Repositories\Contracts\ProfileRepositoryContract;

class ProfileRepository extends BaseRepository implements ProfileRepositoryContract
{
    protected function modelClass(): string
    {
        return Profile::class;
    }

    public function findByUserId(string $userId): ?Profile
    {
        return $this->model->newQuery()->find($userId);
    }
}
