<?php

namespace App\Services;

use App\DTO\Request\Auth\ForgotPasswordRequestDTO;
use App\DTO\Request\Auth\LoginRequestDTO;
use App\DTO\Request\Auth\RegisterRequestDTO;
use App\DTO\Request\Auth\ResetPasswordRequestDTO;
use App\Exceptions\UnauthorizedException;
use App\Models\User;
use App\Repositories\Contracts\ProfileRepositoryContract;
use App\Repositories\Contracts\UserRepositoryContract;
use App\Repositories\Contracts\UserRoleRepositoryContract;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;

class AuthService extends BaseService
{
    protected UserRepositoryContract $repository;

    public function __construct(
        UserRepositoryContract $repository,
        protected ProfileRepositoryContract $profileRepository,
        protected UserRoleRepositoryContract $userRoleRepository,
    ) {
        $this->repository = $repository;
    }

    public function register(RegisterRequestDTO $dto): array
    {
        return DB::transaction(function () use ($dto) {
            $user = $this->repository->create([
                'name' => $dto->name,
                'email' => $dto->email,
                'password' => $dto->password,
            ]);

            $profile = $this->profileRepository->create([
                'id' => $user->id,
                'full_name' => $dto->name,
                'email' => $dto->email,
                'locale' => 'en',
            ]);

            $this->userRoleRepository->create([
                'user_id' => $user->id,
                'role' => 'customer',
            ]);

            $token = Auth::guard('api')->login($user);

            return ['user' => $user, 'profile' => $profile, 'token' => $token];
        });
    }

    public function login(LoginRequestDTO $dto): array
    {
        $token = Auth::guard('api')->attempt($dto->toArray());

        if (! $token) {
            throw new UnauthorizedException('Invalid credentials');
        }

        $user = Auth::guard('api')->user();

        return ['user' => $user, 'profile' => $user->profile, 'token' => $token];
    }

    public function logout(): void
    {
        Auth::guard('api')->logout();
    }

    public function refresh(): string
    {
        return Auth::guard('api')->refresh();
    }

    public function me(): User
    {
        return Auth::guard('api')->user();
    }

    public function forgotPassword(ForgotPasswordRequestDTO $dto): string
    {
        $status = Password::sendResetLink($dto->toArray());

        if ($status !== Password::RESET_LINK_SENT) {
            throw new UnauthorizedException('Unable to send reset link');
        }

        return $status;
    }

    public function resetPassword(ResetPasswordRequestDTO $dto): void
    {
        $status = Password::reset($dto->toArray(), function (User $user, string $password) {
            $user->password = $password;
            $user->save();
        });

        if ($status !== Password::PASSWORD_RESET) {
            throw new UnauthorizedException('Unable to reset password');
        }
    }
}
