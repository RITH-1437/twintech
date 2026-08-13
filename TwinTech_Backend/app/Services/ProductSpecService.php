<?php

namespace App\Services;

use App\DTO\Request\ProductSpec\BatchProductSpecRequestDTO;
use App\DTO\Request\ProductSpec\ProductSpecRequestDTO;
use App\DTO\Request\ProductSpec\UpdateProductSpecRequestDTO;
use App\Exceptions\NotFoundException;
use App\Exceptions\ValidationException;
use App\Models\ProductSpec;
use App\Repositories\Contracts\ProductRepositoryContract;
use App\Repositories\Contracts\ProductSpecRepositoryContract;

class ProductSpecService extends BaseService
{
    protected ProductSpecRepositoryContract $repository;

    public function __construct(
        ProductSpecRepositoryContract $repository,
        protected ProductRepositoryContract $productRepository,
    ) {
        $this->repository = $repository;
    }

    public function forProduct(int $productId): ?ProductSpec
    {
        $this->assertProductExists($productId);

        return $this->repository->findByProductId($productId);
    }

    public function create(int $productId, ProductSpecRequestDTO $dto): ProductSpec
    {
        $this->assertProductExists($productId);

        if ($this->repository->findByProductId($productId) !== null) {
            throw new ValidationException(['product_id' => ['Product already has specs']], 'Product already has specs');
        }

        return $this->repository->create(array_merge(['product_id' => $productId], $dto->toArray()));
    }

    public function update(int $id, UpdateProductSpecRequestDTO $dto): ProductSpec
    {
        $spec = $this->repository->update($id, $dto->toArray());

        if ($spec === null) {
            throw new NotFoundException('Product spec not found');
        }

        return $spec;
    }

    public function delete(int $id): void
    {
        $deleted = $this->repository->delete($id);

        if (! $deleted) {
            throw new NotFoundException('Product spec not found');
        }
    }

    public function batch(int $productId, BatchProductSpecRequestDTO $dto): ProductSpec
    {
        $this->assertProductExists($productId);

        $spec = $this->repository->findByProductId($productId);
        $known = ['cpu', 'gpu', 'ram', 'storage', 'motherboard', 'warranty_terms'];
        $attributes = $spec?->toArray() ?? [];
        $extra = is_array($spec?->extra) ? $spec->extra : [];

        foreach ($dto->specs as $item) {
            $key = $item['key'];
            $value = $item['value'] ?? null;

            if (in_array($key, $known, true)) {
                $attributes[$key] = $value;
            } else {
                $extra[$key] = $value;
            }
        }

        $attributes['extra'] = $extra;

        if ($spec === null) {
            return $this->repository->create(array_merge(['product_id' => $productId], $attributes));
        }

        $spec->update($attributes);

        return $spec->fresh();
    }

    protected function assertProductExists(int $productId): void
    {
        if ($this->productRepository->find($productId) === null) {
            throw new NotFoundException('Product not found');
        }
    }
}
