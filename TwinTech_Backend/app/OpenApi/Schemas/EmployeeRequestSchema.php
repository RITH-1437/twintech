<?php

namespace App\OpenApi\Schemas;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'EmployeeRequest',
    description: 'Payload to create an employee',
    required: ['employee_code'],
    properties: [
        new OA\Property(property: 'profile_id', type: 'integer', nullable: true),
        new OA\Property(property: 'employee_code', type: 'string', example: 'EMP-0001'),
        new OA\Property(property: 'job_title', type: 'string', nullable: true),
        new OA\Property(property: 'team', type: 'string', nullable: true),
        new OA\Property(property: 'store_id', type: 'integer', nullable: true),
        new OA\Property(property: 'status', type: 'string', enum: ['active', 'on_leave', 'inactive'], nullable: true),
    ],
)]
class EmployeeRequestSchema {}

#[OA\Schema(
    schema: 'UpdateEmployeeRequest',
    description: 'Payload to update an employee',
    properties: [
        new OA\Property(property: 'profile_id', type: 'integer', nullable: true),
        new OA\Property(property: 'employee_code', type: 'string'),
        new OA\Property(property: 'job_title', type: 'string', nullable: true),
        new OA\Property(property: 'team', type: 'string', nullable: true),
        new OA\Property(property: 'store_id', type: 'integer', nullable: true),
    ],
)]
class UpdateEmployeeRequestSchema {}
