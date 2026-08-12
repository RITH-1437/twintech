<?php

namespace App\OpenApi\Schemas;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'Employee',
    description: 'Employee entity',
    properties: [
        new OA\Property(property: 'id', type: 'integer'),
        new OA\Property(property: 'profile_id', type: 'integer', nullable: true),
        new OA\Property(property: 'employee_code', type: 'string', example: 'EMP-0001'),
        new OA\Property(property: 'job_title', type: 'string', nullable: true),
        new OA\Property(property: 'team', type: 'string', nullable: true),
        new OA\Property(property: 'store_id', type: 'integer', nullable: true),
        new OA\Property(property: 'rating', type: 'number', format: 'float', example: 4.5),
        new OA\Property(property: 'jobs_completed', type: 'integer', example: 0),
        new OA\Property(property: 'status', type: 'string', enum: ['active', 'on_leave', 'inactive']),
        new OA\Property(property: 'profile', ref: '#/components/schemas/Profile', nullable: true),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time'),
    ],
)]
class EmployeeSchema {}
