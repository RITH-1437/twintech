<?php

namespace App\Providers;

use App\Repositories\Contracts\CategoryRepositoryContract;
use App\Repositories\Contracts\CustomerRepositoryContract;
use App\Repositories\Contracts\EmployeeRepositoryContract;
use App\Repositories\Contracts\ProfileRepositoryContract;
use App\Repositories\Contracts\StoreRepositoryContract;
use App\Repositories\Contracts\SupplierRepositoryContract;
use App\Repositories\Contracts\UserRepositoryContract;
use App\Repositories\Contracts\UserRoleRepositoryContract;
use App\Repositories\Contracts\WarehouseRepositoryContract;
use App\Repositories\Eloquent\CategoryRepository;
use App\Repositories\Eloquent\CustomerRepository;
use App\Repositories\Eloquent\EmployeeRepository;
use App\Repositories\Eloquent\ProfileRepository;
use App\Repositories\Eloquent\StoreRepository;
use App\Repositories\Eloquent\SupplierRepository;
use App\Repositories\Eloquent\UserRepository;
use App\Repositories\Eloquent\UserRoleRepository;
use App\Repositories\Eloquent\WarehouseRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(UserRepositoryContract::class, UserRepository::class);
        $this->app->bind(ProfileRepositoryContract::class, ProfileRepository::class);
        $this->app->bind(UserRoleRepositoryContract::class, UserRoleRepository::class);
        $this->app->bind(StoreRepositoryContract::class, StoreRepository::class);
        $this->app->bind(EmployeeRepositoryContract::class, EmployeeRepository::class);
        $this->app->bind(CustomerRepositoryContract::class, CustomerRepository::class);
        $this->app->bind(CategoryRepositoryContract::class, CategoryRepository::class);
        $this->app->bind(WarehouseRepositoryContract::class, WarehouseRepository::class);
        $this->app->bind(SupplierRepositoryContract::class, SupplierRepository::class);
    }

    public function boot(): void
    {
        //
    }
}
