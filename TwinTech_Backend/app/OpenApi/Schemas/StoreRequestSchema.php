<?php

namespace App\OpenApi\Schemas;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'StoreRequest',
    description: 'Payload to create a store',
    required: ['name'],
    properties: [
        new OA\Property(property: 'name', type: 'string', example: 'TwinTech Main Store'),
        new OA\Property(property: 'address', type: 'string', nullable: true),
        new OA\Property(property: 'city', type: 'string', nullable: true),
        new OA\Property(property: 'phone', type: 'string', nullable: true),
        new OA\Property(property: 'hours', type: 'object', nullable: true),
        new OA\Property(property: 'lat', type: 'number', nullable: true),
        new OA\Property(property: 'lng', type: 'number', nullable: true),
        new OA\Property(property: 'is_active', type: 'boolean', example: true),
        new OA\Property(property: 'services', type: 'array', items: new OA\Items(type: 'string'), nullable: true),
    ],
)]
class StoreRequestSchema {}

#[OA\Schema(
    schema: 'UpdateStoreRequest',
    description: 'Payload to update a store',
    properties: [
        new OA\Property(property: 'name', type: 'string'),
        new OA\Property(property: 'address', type: 'string', nullable: true),
        new OA\Property(property: 'city', type: 'string', nullable: true),
        new OA\Property(property: 'phone', type: 'string', nullable: true),
        new OA\Property(property: 'hours', type: 'object', nullable: true),
        new OA\Property(property: 'lat', type: 'number', nullable: true),
        new OA\Property(property: 'lng', type: 'number', nullable: true),
        new OA\Property(property: 'is_active', type: 'boolean'),
        new OA\Property(property: 'services', type: 'array', items: new OA\Items(type: 'string'), nullable: true),
    ],
)]
class UpdateStoreRequestSchema {}
