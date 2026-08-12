<?php

namespace App\OpenApi\Schemas;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'UpdateProfileRequest',
    description: 'Payload to update a profile',
    properties: [
        new OA\Property(property: 'full_name', type: 'string', example: 'John Doe'),
        new OA\Property(property: 'email', type: 'string', format: 'email', example: 'john@example.com'),
        new OA\Property(property: 'phone', type: 'string', example: '+6281234567890'),
        new OA\Property(property: 'avatar_url', type: 'string', example: '/storage/avatars/abc123.jpg'),
        new OA\Property(property: 'locale', type: 'string', example: 'en'),
    ],
)]
class UpdateProfileRequestSchema {}
