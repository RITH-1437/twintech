<?php

namespace App\Repositories\Contracts;

use App\Models\User;

interface UserRepositoryContract extends BaseRepositoryContract
{
    public function findByEmail(string $email): ?User;

    public function findWithProfileAndRoles(string $id): ?User;
}
