<?php

namespace App\Services;

use App\DTO\Request\Category\CategoryRequestDTO;
use App\DTO\Request\Category\UpdateCategoryRequestDTO;
use App\Exceptions\NotFoundException;
use App\Models\Category;
use App\Repositories\Contracts\CategoryRepositoryContract;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class CategoryService extends BaseService
{
    protected CategoryRepositoryContract $repository;

    public function __construct(CategoryRepositoryContract $repository)
    {
        $this->repository = $repository;
    }

    public function paginate(int $perPage = 20): LengthAwarePaginator
    {
        return $this->repository->newQuery()
            ->orderBy('sort_order')
            ->paginate($perPage);
    }

    public function all(): Collection
    {
        return $this->repository->newQuery()
            ->orderBy('sort_order')
            ->get();
    }

    public function show(int $id): Category
    {
        $category = $this->repository->find($id);

        if ($category === null) {
            throw new NotFoundException('Category not found');
        }

        return $category;
    }

    public function findBySlug(string $slug): Category
    {
        $category = $this->repository->findBySlug($slug);

        if ($category === null) {
            throw new NotFoundException('Category not found');
        }

        return $category;
    }

    public function create(CategoryRequestDTO $dto): Category
    {
        return $this->repository->create($dto->toArray());
    }

    public function update(int $id, UpdateCategoryRequestDTO $dto): Category
    {
        $category = $this->repository->update($id, $dto->toArray());

        if ($category === null) {
            throw new NotFoundException('Category not found');
        }

        return $category;
    }

    public function delete(int $id): void
    {
        $deleted = $this->repository->delete($id);

        if (! $deleted) {
            throw new NotFoundException('Category not found');
        }
    }

    public function tree(): array
    {
        $categories = $this->all();

        $byId = $categories->keyBy('id');
        $tree = [];

        foreach ($categories as $category) {
            if ($category->parent_id !== null && $byId->has($category->parent_id)) {
                $parent = $byId[$category->parent_id];

                if (! array_key_exists('children', $parent->getRelations())) {
                    $parent->setRelation('children', collect());
                }

                $parent->children->push($category);
            } else {
                $tree[] = $category;
            }
        }

        return $tree;
    }
}
