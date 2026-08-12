<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: '1.0.0',
    title: 'TwinTech API',
    description: 'Backend API for the TwinTech platform - e-commerce, repairs, warranty and inventory management.',
)]
#[OA\Server(
    url: L5_SWAGGER_CONST_HOST.'/api/v1',
    description: 'API Server',
)]
#[OA\SecurityScheme(
    securityScheme: 'bearerAuth',
    type: 'http',
    scheme: 'bearer',
    bearerFormat: 'JWT',
    description: 'JWT Bearer token obtained from login or register',
)]
class OpenApiConfig {}
