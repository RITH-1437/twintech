<?php

namespace App\OpenApi\Schemas;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'MeResponse',
    description: 'Response returned by /auth/me',
    properties: [
        new OA\Property(property: 'user', ref: '#/components/schemas/User'),
        new OA\Property(property: 'profile', ref: '#/components/schemas/Profile', nullable: true),
        new OA\Property(property: 'roles', type: 'array', items: new OA\Items(type: 'string', enum: ['owner', 'manager', 'technician', 'cashier', 'customer'])),
    ],
)]
class MeResponseSchema {}
