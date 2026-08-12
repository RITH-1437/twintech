<?php

namespace App\Repositories\Contracts;

use App\Models\Customer;

interface CustomerRepositoryContract extends BaseRepositoryContract
{
    public function findByCode(string $code): ?Customer;

    public function findByProfileId(string $profileId): ?Customer;
}
