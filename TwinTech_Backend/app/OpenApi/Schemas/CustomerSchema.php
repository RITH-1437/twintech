<?php

namespace App\OpenApi\Schemas;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'Customer',
    description: 'Customer entity',
    properties: [
        new OA\Property(property: 'id', type: 'integer'),
        new OA\Property(property: 'profile_id', type: 'integer', nullable: true),
        new OA\Property(property: 'customer_code', type: 'string', example: 'CUS-0001'),
        new OA\Property(property: 'company', type: 'string', nullable: true),
        new OA\Property(property: 'default_address', type: 'object', nullable: true),
        new OA\Property(property: 'lifetime_spend', type: 'number', format: 'float', example: 0),
        new OA\Property(property: 'orders_count', type: 'integer', example: 0),
        new OA\Property(property: 'tier', type: 'string', enum: ['retail', 'business', 'enterprise']),
        new OA\Property(property: 'joined_at', type: 'string', format: 'date-time'),
        new OA\Property(property: 'profile', ref: '#/components/schemas/Profile', nullable: true),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time'),
    ],
)]
class CustomerSchema {}
