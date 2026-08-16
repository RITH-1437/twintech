<?php

namespace App\Services;

use App\DTO\Request\Product\ProductQueryDTO;
use App\DTO\Request\Product\ProductRequestDTO;
use App\DTO\Request\Product\UpdateProductRequestDTO;
use App\Exceptions\NotFoundException;
use App\Models\Product;
use App\Repositories\Contracts\ProductRepositoryContract;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class ProductService extends BaseService
{
    protected ProductRepositoryContract $repository;

    public function __construct(ProductRepositoryContract $repository)
    {
        $this->repository = $repository;
    }

    public function paginate(ProductQueryDTO $query): LengthAwarePaginator
    {
        $builder = $this->repository->newQuery()
            ->with(['category', 'images'])
            ->where('is_active', true);

        if ($query->categoryId !== null) {
            $builder->where('category_id', $query->categoryId);
        }

        if ($query->minPrice !== null) {
            $builder->where('price', '>=', $query->minPrice);
        }

        if ($query->maxPrice !== null) {
            $builder->where('price', '<=', $query->maxPrice);
        }

        if ($query->isFeatured !== null) {
            $builder->where('is_featured', $query->isFeatured);
        }

        if ($query->search !== null) {
            $term = strtolower($query->search);
            $builder->where(function ($q) use ($term) {
                $q->whereRaw('lower(name) like ?', ["%{$term}%"])
                    ->orWhereRaw('lower(sku) like ?', ["%{$term}%"])
                    ->orWhereRaw('lower(brand) like ?', ["%{$term}%"]);
            });
        }

        $order = $query->order === 'asc' ? 'asc' : 'desc';

        if ($query->sort === 'price') {
            $builder->orderBy('price', $order);
        } elseif ($query->sort === 'name') {
            $builder->orderBy('name', $order);
        } else {
            $builder->orderBy('created_at', $order);
        }

        return $builder->paginate($query->perPage);
    }

    public function show(int $id): Product
    {
        $product = $this->repository->find($id, ['*'], ['category', 'spec', 'images']);

        if ($product === null) {
            throw new NotFoundException('Product not found');
        }

        return $product;
    }

    public function findBySlug(string $slug): Product
    {
        $product = $this->repository->findBySlug($slug);

        if ($product === null) {
            throw new NotFoundException('Product not found');
        }

        return $product->load(['category', 'spec', 'images']);
    }

    public function create(ProductRequestDTO $dto): Product
    {
        $attributes = $dto->toArray();
        $attributes['sku'] = $attributes['sku'] ?? $this->generateSku();

        return $this->repository->create($attributes);
    }

    public function update(int $id, UpdateProductRequestDTO $dto): Product
    {
        $product = $this->repository->update($id, $dto->toArray());

        if ($product === null) {
            throw new NotFoundException('Product not found');
        }

        return $product;
    }

    public function delete(int $id): void
    {
        $deleted = $this->repository->delete($id);

        if (! $deleted) {
            throw new NotFoundException('Product not found');
        }
    }

    public function featured(int $limit = 20): Collection
    {
        return $this->repository->featured($limit)->load(['category', 'images']);
    }

    public function search(string $term, int $perPage = 20): LengthAwarePaginator
    {
        $query = new ProductQueryDTO(
            categoryId: null,
            minPrice: null,
            maxPrice: null,
            search: $term,
            isFeatured: null,
            sort: 'created_at',
            order: 'desc',
            perPage: $perPage,
        );

        return $this->paginate($query);
    }

    public function availability(int $id): array
    {
        $product = $this->show($id);

        $onHand = (int) $product->inventoryItems->sum('on_hand');
        $reserved = (int) $product->inventoryItems->sum('reserved');
        $available = $onHand - $reserved;

        return [
            'product_id' => $product->id,
            'on_hand' => $onHand,
            'reserved' => $reserved,
            'available' => $available,
            'in_stock' => $available > 0,
        ];
    }

    public function publish(int $id): Product
    {
        $product = $this->repository->update($id, ['is_active' => true]);

        if ($product === null) {
            throw new NotFoundException('Product not found');
        }

        return $product;
    }

    public function unpublish(int $id): Product
    {
        $product = $this->repository->update($id, ['is_active' => false]);

        if ($product === null) {
            throw new NotFoundException('Product not found');
        }

        return $product;
    }

    protected function generateSku(): string
    {
        do {
            $sku = strtoupper('TW-'.Str::random(8));
        } while ($this->repository->findBySku($sku) !== null);

        return $sku;
    }
}
