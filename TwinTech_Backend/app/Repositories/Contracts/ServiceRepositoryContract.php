<?php

namespace App\Repositories\Contracts;

use App\Models\Service;

interface ServiceRepositoryContract extends BaseRepositoryContract
{
    public function findBySlug(string $slug, array $relations = []): ?Service;

    public function findActive(array $relations = []);

    public function setActive(int $id, bool $active): bool;
}