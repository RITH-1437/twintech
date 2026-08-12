<?php

namespace App\OpenApi\Schemas;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'Warehouse',
    description: 'Warehouse entity',
    properties: [
        new OA\Property(property: 'id', type: 'integer'),
        new OA\Property(property: 'code', type: 'string', example: 'WH-001'),
        new OA\Property(property: 'name', type: 'string', example: 'Main Warehouse'),
        new OA\Property(property: 'store_id', type: 'integer', nullable: true),
        new OA\Property(property: 'city', type: 'string', nullable: true),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time'),
    ],
)]
class WarehouseSchema {}

#[OA\Schema(
    schema: 'WarehouseRequest',
    description: 'Payload to create a warehouse',
    required: ['code', 'name'],
    properties: [
        new OA\Property(property: 'code', type: 'string', example: 'WH-001'),
        new OA\Property(property: 'name', type: 'string', example: 'Main Warehouse'),
        new OA\Property(property: 'store_id', type: 'integer', nullable: true),
        new OA\Property(property: 'city', type: 'string', nullable: true),
    ],
)]
class WarehouseRequestSchema {}

#[OA\Schema(
    schema: 'UpdateWarehouseRequest',
    description: 'Payload to update a warehouse',
    properties: [
        new OA\Property(property: 'code', type: 'string'),
        new OA\Property(property: 'name', type: 'string'),
        new OA\Property(property: 'store_id', type: 'integer', nullable: true),
        new OA\Property(property: 'city', type: 'string', nullable: true),
    ],
)]
class UpdateWarehouseRequestSchema {}
