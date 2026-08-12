<?php

namespace App\OpenApi\Schemas;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'AuthResponse',
    description: 'Response returned after register/login',
    properties: [
        new OA\Property(property: 'user', ref: '#/components/schemas/User'),
        new OA\Property(property: 'profile', ref: '#/components/schemas/Profile', nullable: true),
        new OA\Property(property: 'token', ref: '#/components/schemas/TokenResponse'),
    ],
)]
class AuthResponseSchema {}
