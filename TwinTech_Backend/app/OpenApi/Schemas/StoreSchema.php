<?php

namespace App\OpenApi\Schemas;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'Store',
    description: 'Store entity',
    properties: [
        new OA\Property(property: 'id', type: 'integer'),
        new OA\Property(property: 'name', type: 'string', example: 'TwinTech Main Store'),
        new OA\Property(property: 'address', type: 'string', nullable: true),
        new OA\Property(property: 'city', type: 'string', nullable: true),
        new OA\Property(property: 'phone', type: 'string', nullable: true),
        new OA\Property(property: 'hours', type: 'object', nullable: true, description: 'Operating hours JSON'),
        new OA\Property(property: 'lat', type: 'number', nullable: true, format: 'float'),
        new OA\Property(property: 'lng', type: 'number', nullable: true, format: 'float'),
        new OA\Property(property: 'is_active', type: 'boolean', example: true),
        new OA\Property(property: 'services', type: 'array', items: new OA\Items(type: 'string'), nullable: true),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time'),
    ],
)]
class StoreSchema {}
