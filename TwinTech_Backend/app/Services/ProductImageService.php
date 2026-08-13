<?php

namespace App\Services;

use App\DTO\Request\ProductImage\ProductImageRequestDTO;
use App\DTO\Request\ProductImage\UpdateProductImageRequestDTO;
use App\Exceptions\NotFoundException;
use App\Models\ProductImage;
use App\Repositories\Contracts\ProductImageRepositoryContract;
use App\Repositories\Contracts\ProductRepositoryContract;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Storage;

class ProductImageService extends BaseService
{
    protected ProductImageRepositoryContract $repository;

    public function __construct(
        ProductImageRepositoryContract $repository,
        protected ProductRepositoryContract $productRepository,
    ) {
        $this->repository = $repository;
    }

    public function forProduct(int $productId): Collection
    {
        $this->assertProductExists($productId);

        return $this->repository->findByProductId($productId);
    }

    public function create(int $productId, ProductImageRequestDTO $dto): ProductImage
    {
        $this->assertProductExists($productId);

        // Get the max position for this product
        $maxPosition = $this->repository->findByProductId($productId)->max('position') ?? 0;

        // Store the file with a sequential, human-readable name (e.g. 0001_asus.jpg)
        $sequence = $maxPosition + 1;
        $originalName = pathinfo($dto->file->getClientOriginalName(), PATHINFO_FILENAME);
        $extension = strtolower($dto->file->getClientOriginalExtension() ?: $dto->file->extension());
        $safeName = preg_replace('/[^A-Za-z0-9._-]/', '_', $originalName) ?: 'image';
        $fileName = sprintf('%04d_%s.%s', $sequence, $safeName, $extension);

        $disk = Storage::disk('public');
        $counter = 1;
        while ($disk->exists('product-images/' . $fileName)) {
            $fileName = sprintf('%04d_%s_%d.%s', $sequence, $safeName, $counter, $extension);
            $counter++;
        }

        $path = $dto->file->storeAs('product-images', $fileName, 'public');

        $attributes = array_merge(['product_id' => $productId, 'url' => Storage::url($path)], $dto->toArray());
        $attributes['position'] = $sequence;

        // If this is the first image, make it primary
        if ($maxPosition === 0) {
            $attributes['is_primary'] = true;
        }

        // If the request explicitly sets is_primary, honor it
        if ($dto->isPrimary === true) {
            $this->repository->unsetPrimaryForProduct($productId);
            $attributes['is_primary'] = true;
        } elseif ($dto->isPrimary === false) {
            $attributes['is_primary'] = false;
        }

        return $this->repository->create($attributes);
    }

    public function update(int $id, UpdateProductImageRequestDTO $dto): ProductImage
    {
        $image = $this->repository->update($id, $dto->toArray());

        if ($image === null) {
            throw new NotFoundException('Product image not found');
        }

        return $image;
    }

    public function delete(int $id): void
    {
        $image = $this->repository->find($id);

        if ($image === null) {
            throw new NotFoundException('Product image not found');
        }

        $wasPrimary = $image->is_primary;
        $productId = $image->product_id;

        $deleted = $this->repository->delete($id);

        if (! $deleted) {
            throw new NotFoundException('Product image not found');
        }

        // If deleted image was primary, set another image as primary
        if ($wasPrimary) {
            $remaining = $this->repository->findByProductId($productId);
            if ($remaining->isNotEmpty()) {
                $newPrimary = $remaining->first();
                $this->repository->update($newPrimary->id, ['is_primary' => true]);
            }
        }
    }

    public function setPrimary(int $id): ProductImage
    {
        $image = $this->repository->find($id);

        if ($image === null) {
            throw new NotFoundException('Product image not found');
        }

        // Unset current primary image for this product
        $this->repository->unsetPrimaryForProduct($image->product_id);

        // Set this image as primary
        $image = $this->repository->update($id, ['is_primary' => true]);

        if ($image === null) {
            throw new NotFoundException('Product image not found');
        }

        return $image;
    }

    protected function assertProductExists(int $productId): void
    {
        if ($this->productRepository->find($productId) === null) {
            throw new NotFoundException('Product not found');
        }
    }
}
