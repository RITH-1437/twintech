<?php

namespace App\Repositories\Contracts;

use App\Models\Profile;

interface ProfileRepositoryContract extends BaseRepositoryContract
{
    public function findByUserId(string $userId): ?Profile;
}
