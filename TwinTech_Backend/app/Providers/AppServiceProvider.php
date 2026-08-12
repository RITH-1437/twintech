<?php

namespace App\Providers;

use App\Repositories\Contracts\ProfileRepositoryContract;
use App\Repositories\Contracts\UserRepositoryContract;
use App\Repositories\Contracts\UserRoleRepositoryContract;
use App\Repositories\Eloquent\ProfileRepository;
use App\Repositories\Eloquent\UserRepository;
use App\Repositories\Eloquent\UserRoleRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(UserRepositoryContract::class, UserRepository::class);
        $this->app->bind(ProfileRepositoryContract::class, ProfileRepository::class);
        $this->app->bind(UserRoleRepositoryContract::class, UserRoleRepository::class);
    }

    public function boot(): void
    {
        //
    }
}
