<?php

namespace App\OpenApi\Schemas;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'Supplier',
    description: 'Supplier entity',
    properties: [
        new OA\Property(property: 'id', type: 'integer'),
        new OA\Property(property: 'code', type: 'string', example: 'SUP-001'),
        new OA\Property(property: 'name', type: 'string', example: 'Tech Distributor Co.'),
        new OA\Property(property: 'contact_email', type: 'string', format: 'email', nullable: true),
        new OA\Property(property: 'category', type: 'string', nullable: true),
        new OA\Property(property: 'lead_time_days', type: 'integer', nullable: true),
        new OA\Property(property: 'total_spend', type: 'number', format: 'float', example: 0),
        new OA\Property(property: 'status', type: 'string', enum: ['active', 'on_leave', 'inactive']),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time'),
    ],
)]
class SupplierSchema {}

#[OA\Schema(
    schema: 'SupplierRequest',
    description: 'Payload to create a supplier',
    required: ['code', 'name'],
    properties: [
        new OA\Property(property: 'code', type: 'string', example: 'SUP-001'),
        new OA\Property(property: 'name', type: 'string', example: 'Tech Distributor Co.'),
        new OA\Property(property: 'contact_email', type: 'string', format: 'email', nullable: true),
        new OA\Property(property: 'category', type: 'string', nullable: true),
        new OA\Property(property: 'lead_time_days', type: 'integer', nullable: true),
        new OA\Property(property: 'status', type: 'string', enum: ['active', 'on_leave', 'inactive'], nullable: true),
    ],
)]
class SupplierRequestSchema {}

#[OA\Schema(
    schema: 'UpdateSupplierRequest',
    description: 'Payload to update a supplier',
    properties: [
        new OA\Property(property: 'code', type: 'string'),
        new OA\Property(property: 'name', type: 'string'),
        new OA\Property(property: 'contact_email', type: 'string', format: 'email', nullable: true),
        new OA\Property(property: 'category', type: 'string', nullable: true),
        new OA\Property(property: 'lead_time_days', type: 'integer', nullable: true),
    ],
)]
class UpdateSupplierRequestSchema {}
