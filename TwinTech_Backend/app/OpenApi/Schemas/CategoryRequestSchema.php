<?php

namespace App\OpenApi\Schemas;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'CategoryRequest',
    description: 'Payload to create a category',
    required: ['name', 'slug'],
    properties: [
        new OA\Property(property: 'name', type: 'string', example: 'Laptops'),
        new OA\Property(property: 'slug', type: 'string', example: 'laptops'),
        new OA\Property(property: 'parent_id', type: 'integer', nullable: true),
        new OA\Property(property: 'icon', type: 'string', nullable: true),
        new OA\Property(property: 'sort_order', type: 'integer', example: 0),
    ],
)]
class CategoryRequestSchema {}

#[OA\Schema(
    schema: 'UpdateCategoryRequest',
    description: 'Payload to update a category',
    properties: [
        new OA\Property(property: 'name', type: 'string'),
        new OA\Property(property: 'slug', type: 'string'),
        new OA\Property(property: 'parent_id', type: 'integer', nullable: true),
        new OA\Property(property: 'icon', type: 'string', nullable: true),
        new OA\Property(property: 'sort_order', type: 'integer'),
    ],
)]
class UpdateCategoryRequestSchema {}
