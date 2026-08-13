<?php

namespace App\OpenApi\Schemas;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'ProductSpecRequest',
    description: 'Payload to create product specs',
    properties: [
        new OA\Property(property: 'cpu', type: 'string', nullable: true, example: 'Intel Core i7-13700H'),
        new OA\Property(property: 'gpu', type: 'string', nullable: true, example: 'NVIDIA RTX 4060'),
        new OA\Property(property: 'ram', type: 'string', nullable: true, example: '16GB DDR5'),
        new OA\Property(property: 'storage', type: 'string', nullable: true, example: '512GB NVMe SSD'),
        new OA\Property(property: 'motherboard', type: 'string', nullable: true),
        new OA\Property(property: 'warranty_terms', type: 'string', nullable: true),
        new OA\Property(property: 'extra', type: 'object', nullable: true),
    ],
)]
class ProductSpecRequestSchema {}

#[OA\Schema(
    schema: 'UpdateProductSpecRequest',
    description: 'Payload to update product specs',
    properties: [
        new OA\Property(property: 'cpu', type: 'string', nullable: true),
        new OA\Property(property: 'gpu', type: 'string', nullable: true),
        new OA\Property(property: 'ram', type: 'string', nullable: true),
        new OA\Property(property: 'storage', type: 'string', nullable: true),
        new OA\Property(property: 'motherboard', type: 'string', nullable: true),
        new OA\Property(property: 'warranty_terms', type: 'string', nullable: true),
        new OA\Property(property: 'extra', type: 'object', nullable: true),
    ],
)]
class UpdateProductSpecRequestSchema {}