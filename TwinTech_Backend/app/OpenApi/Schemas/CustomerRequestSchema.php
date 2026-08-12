<?php

namespace App\OpenApi\Schemas;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'CustomerRequest',
    description: 'Payload to create a customer',
    required: ['customer_code'],
    properties: [
        new OA\Property(property: 'profile_id', type: 'integer', nullable: true),
        new OA\Property(property: 'customer_code', type: 'string', example: 'CUS-0001'),
        new OA\Property(property: 'company', type: 'string', nullable: true),
        new OA\Property(property: 'default_address', type: 'object', nullable: true),
        new OA\Property(property: 'tier', type: 'string', enum: ['retail', 'business', 'enterprise'], nullable: true),
    ],
)]
class CustomerRequestSchema {}

#[OA\Schema(
    schema: 'UpdateCustomerRequest',
    description: 'Payload to update a customer',
    properties: [
        new OA\Property(property: 'profile_id', type: 'integer', nullable: true),
        new OA\Property(property: 'customer_code', type: 'string'),
        new OA\Property(property: 'company', type: 'string', nullable: true),
        new OA\Property(property: 'default_address', type: 'object', nullable: true),
    ],
)]
class UpdateCustomerRequestSchema {}
