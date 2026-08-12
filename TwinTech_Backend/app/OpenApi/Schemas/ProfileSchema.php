<?php

namespace App\OpenApi\Schemas;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'Profile',
    description: 'User profile',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'full_name', type: 'string', example: 'John Doe'),
        new OA\Property(property: 'email', type: 'string', format: 'email', example: 'john@example.com'),
        new OA\Property(property: 'phone', type: 'string', nullable: true, example: '+6281234567890'),
        new OA\Property(property: 'avatar_url', type: 'string', nullable: true, example: '/storage/avatars/abc123.jpg'),
        new OA\Property(property: 'locale', type: 'string', example: 'en'),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time'),
    ],
)]
class ProfileSchema {}
