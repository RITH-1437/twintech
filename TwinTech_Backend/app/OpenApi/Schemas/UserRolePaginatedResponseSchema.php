<?php

namespace App\OpenApi\Schemas;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'UserRolePaginatedResponse',
    description: 'Paginated list of user roles',
    properties: [
        new OA\Property(property: 'success', type: 'boolean', example: true),
        new OA\Property(property: 'message', type: 'string', example: 'User roles retrieved successfully'),
        new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/UserRole')),
        new OA\Property(
            property: 'meta',
            type: 'object',
            properties: [
                new OA\Property(property: 'page', type: 'integer', example: 1),
                new OA\Property(property: 'per_page', type: 'integer', example: 20),
                new OA\Property(property: 'total', type: 'integer', example: 50),
                new OA\Property(property: 'last_page', type: 'integer', example: 3),
            ],
        ),
    ],
)]
class UserRolePaginatedResponseSchema {}
