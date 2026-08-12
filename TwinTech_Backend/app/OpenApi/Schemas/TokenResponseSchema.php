<?php

namespace App\OpenApi\Schemas;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'TokenResponse',
    description: 'JWT token payload',
    properties: [
        new OA\Property(property: 'access_token', type: 'string', description: 'JWT access token'),
        new OA\Property(property: 'token_type', type: 'string', example: 'bearer'),
        new OA\Property(property: 'expires_in', type: 'integer', description: 'Token lifetime in seconds', example: 3600),
    ],
)]
class TokenResponseSchema {}
