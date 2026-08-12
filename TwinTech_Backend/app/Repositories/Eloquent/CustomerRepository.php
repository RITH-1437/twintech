<?php

namespace App\Repositories\Eloquent;

use App\Models\Customer;
use App\Repositories\Contracts\CustomerRepositoryContract;

class CustomerRepository extends BaseRepository implements CustomerRepositoryContract
{
    protected function modelClass(): string
    {
        return Customer::class;
    }

    public function findByCode(string $code): ?Customer
    {
        return $this->model->newQuery()
            ->where('customer_code', $code)
            ->first();
    }

    public function findByProfileId(string $profileId): ?Customer
    {
        return $this->model->newQuery()
            ->where('profile_id', $profileId)
            ->first();
    }
}
