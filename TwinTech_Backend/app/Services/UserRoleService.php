<?php

namespace App\Services;

use App\DTO\Request\User\AssignRoleRequestDTO;
use App\Enums\UserRole as UserRoleEnum;
use App\Exceptions\NotFoundException;
use App\Models\UserRole;
use App\Repositories\Contracts\UserRepositoryContract;
use App\Repositories\Contracts\UserRoleRepositoryContract;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class UserRoleService extends BaseService
{
    protected UserRoleRepositoryContract $repository;

    public function __construct(
        UserRoleRepositoryContract $repository,
        protected UserRepositoryContract $userRepository,
    ) {
        $this->repository = $repository;
    }

    public function paginate(int $perPage = 20): LengthAwarePaginator
    {
        return $this->repository->paginate($perPage, ['*'], ['user']);
    }

    public function rolesOfUser(string $userId): Collection
    {
        $this->ensureUserExists($userId);

        return $this->repository->findByUserId($userId);
    }

    public function assign(string $userId, AssignRoleRequestDTO $dto): UserRole
    {
        $this->ensureUserExists($userId);

        $existing = $this->repository->findRoleForUser($userId, $dto->role);

        if ($existing !== null) {
            return $existing;
        }

        return $this->repository->create([
            'user_id' => $userId,
            'role' => $dto->role,
        ]);
    }

    public function remove(string $id): void
    {
        $deleted = $this->repository->delete($id);

        if (! $deleted) {
            throw new NotFoundException('User role not found');
        }
    }

    public function availableRoles(): array
    {
        return UserRoleEnum::values();
    }

    protected function ensureUserExists(string $userId): void
    {
        if ($this->userRepository->find($userId) === null) {
            throw new NotFoundException('User not found');
        }
    }
}
