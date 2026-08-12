<?php

namespace App\Repositories\Eloquent;

use App\Repositories\Contracts\BaseRepositoryContract;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;

abstract class BaseRepository implements BaseRepositoryContract
{
    protected Model $model;

    public function __construct()
    {
        $this->model = app($this->modelClass());
    }

    abstract protected function modelClass(): string;

    public function newQuery(): Builder
    {
        return $this->model->newQuery();
    }

    public function all(array $columns = ['*']): Collection
    {
        return $this->model->newQuery()->get($columns);
    }

    public function paginate(int $perPage = 20, array $columns = ['*'], array $relations = []): LengthAwarePaginator
    {
        return $this->model->newQuery()
            ->with($relations)
            ->paginate($perPage, $columns);
    }

    public function find(int $id, array $columns = ['*'], array $relations = []): ?Model
    {
        return $this->model->newQuery()
            ->with($relations)
            ->find($id, $columns);
    }

    public function findOrFail(int $id, array $columns = ['*'], array $relations = []): Model
    {
        return $this->model->newQuery()
            ->with($relations)
            ->findOrFail($id, $columns);
    }

    public function create(array $attributes): Model
    {
        return $this->model->newQuery()->create($attributes)->refresh();
    }

    public function update(int $id, array $attributes): ?Model
    {
        $record = $this->find($id);

        if ($record === null) {
            return null;
        }

        $record->update($attributes);

        return $record->fresh();
    }

    public function delete(int $id): bool
    {
        $record = $this->find($id);

        return $record !== null ? (bool) $record->delete() : false;
    }

    public function findBy(array $criteria, array $columns = ['*']): Collection
    {
        return $this->model->newQuery()
            ->where($criteria)
            ->get($columns);
    }

    public function findOneBy(array $criteria, array $columns = ['*']): ?Model
    {
        return $this->model->newQuery()
            ->where($criteria)
            ->first($columns);
    }
}
