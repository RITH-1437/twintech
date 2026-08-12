<?php

namespace App\OpenApi\Schemas;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'UserRole',
    description: 'User role assignment',
    properties: [
        new OA\Property(property: 'id', type: 'string', format: 'uuid'),
        new OA\Property(property: 'user_id', type: 'string', format: 'uuid'),
        new OA\Property(property: 'role', type: 'string', enum: ['owner', 'manager', 'technician', 'cashier', 'customer']),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time'),
    ],
)]
class UserRoleSchema {}
