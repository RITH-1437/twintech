<?php

namespace App\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;

interface BaseRepositoryContract
{
    public function all(array $columns = ['*']): Collection;

    public function paginate(int $perPage = 20, array $columns = ['*'], array $relations = []): LengthAwarePaginator;

    public function find(string $id, array $columns = ['*'], array $relations = []): ?Model;

    public function findOrFail(string $id, array $columns = ['*'], array $relations = []): Model;

    public function create(array $attributes): Model;

    public function update(string $id, array $attributes): ?Model;

    public function delete(string $id): bool;

    public function findBy(array $criteria, array $columns = ['*']): Collection;

    public function findOneBy(array $criteria, array $columns = ['*']): ?Model;
}
