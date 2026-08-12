<?php

namespace App\Http\Controllers\Api;

use App\DTO\Request\Employee\EmployeeRequestDTO;
use App\DTO\Request\Employee\UpdateEmployeeRequestDTO;
use App\DTO\Request\Employee\UpdateEmployeeStatusDTO;
use App\DTO\Response\Employee\EmployeeResponseDTO;
use App\Http\Requests\Employee\EmployeeRequest;
use App\Http\Requests\Employee\UpdateEmployeeRequest;
use App\Http\Requests\Employee\UpdateEmployeeStatusRequest;
use App\Services\EmployeeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class EmployeeController extends ApiController
{
    public function __construct(
        protected EmployeeService $employeeService,
    ) {}

    #[OA\Get(
        path: '/employees',
        summary: 'List all employees (Manager or higher)',
        tags: ['Employees'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(name: 'per_page', in: 'query', required: false, schema: new OA\Schema(type: 'integer', default: 20)),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Employees retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthorized'),
            new OA\Response(response: 403, description: 'Forbidden'),
        ],
    )]
    public function index(Request $request): JsonResponse
    {
        $perPage = (int) $request->integer('per_page', 20);
        $paginator = $this->employeeService->paginate($perPage);

        $data = $paginator->getCollection()
            ->map(fn ($employee) => EmployeeResponseDTO::fromEmployee($employee))
            ->values();

        return $this->paginated($paginator, $data, 'Employees retrieved successfully');
    }

    #[OA\Get(
        path: '/employees/technicians',
        summary: 'List technicians (Manager or higher)',
        tags: ['Employees'],
        security: [['bearerAuth' => []]],
        responses: [
            new OA\Response(response: 200, description: 'Technicians retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthorized'),
            new OA\Response(response: 403, description: 'Forbidden'),
        ],
    )]
    public function technicians(): JsonResponse
    {
        $technicians = $this->employeeService->technicians();

        $data = $technicians->map(fn ($employee) => EmployeeResponseDTO::fromEmployee($employee))->values();

        return $this->success($data, 'Technicians retrieved successfully');
    }

    #[OA\Get(
        path: '/employees/{id}',
        summary: 'Get employee details (Manager or higher)',
        tags: ['Employees'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Employee retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthorized'),
            new OA\Response(response: 403, description: 'Forbidden'),
            new OA\Response(response: 404, description: 'Employee not found'),
        ],
    )]
    public function show(int $id): JsonResponse
    {
        $employee = $this->employeeService->show($id);

        return $this->success(EmployeeResponseDTO::fromEmployee($employee), 'Employee retrieved successfully');
    }

    #[OA\Post(
        path: '/employees',
        summary: 'Create employee (Owner only)',
        tags: ['Employees'],
        security: [['bearerAuth' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/EmployeeRequest'),
        ),
        responses: [
            new OA\Response(response: 201, description: 'Employee created successfully'),
            new OA\Response(response: 401, description: 'Unauthorized'),
            new OA\Response(response: 403, description: 'Forbidden'),
            new OA\Response(response: 422, description: 'Validation failed'),
        ],
    )]
    public function store(EmployeeRequest $request): JsonResponse
    {
        $employee = $this->employeeService->create(EmployeeRequestDTO::fromRequest($request));

        return $this->created(EmployeeResponseDTO::fromEmployee($employee), 'Employee created successfully');
    }

    #[OA\Put(
        path: '/employees/{id}',
        summary: 'Update employee (Manager or higher)',
        tags: ['Employees'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/UpdateEmployeeRequest'),
        ),
        responses: [
            new OA\Response(response: 200, description: 'Employee updated successfully'),
            new OA\Response(response: 401, description: 'Unauthorized'),
            new OA\Response(response: 403, description: 'Forbidden'),
            new OA\Response(response: 404, description: 'Employee not found'),
            new OA\Response(response: 422, description: 'Validation failed'),
        ],
    )]
    public function update(int $id, UpdateEmployeeRequest $request): JsonResponse
    {
        $employee = $this->employeeService->update($id, UpdateEmployeeRequestDTO::fromRequest($request));

        return $this->success(EmployeeResponseDTO::fromEmployee($employee), 'Employee updated successfully');
    }

    #[OA\Delete(
        path: '/employees/{id}',
        summary: 'Delete employee (Owner only)',
        tags: ['Employees'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 204, description: 'Employee deleted successfully'),
            new OA\Response(response: 401, description: 'Unauthorized'),
            new OA\Response(response: 403, description: 'Forbidden'),
            new OA\Response(response: 404, description: 'Employee not found'),
        ],
    )]
    public function destroy(int $id): JsonResponse
    {
        $this->employeeService->delete($id);

        return $this->noContent('Employee deleted successfully');
    }

    #[OA\Get(
        path: '/employees/{id}/performance',
        summary: 'Get employee performance stats (Manager or higher)',
        tags: ['Employees'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Performance stats retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthorized'),
            new OA\Response(response: 403, description: 'Forbidden'),
            new OA\Response(response: 404, description: 'Employee not found'),
        ],
    )]
    public function performance(int $id): JsonResponse
    {
        return $this->success($this->employeeService->performance($id), 'Performance stats retrieved successfully');
    }

    #[OA\Put(
        path: '/employees/{id}/status',
        summary: 'Update employee status (Manager or higher)',
        tags: ['Employees'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['status'],
                properties: [
                    new OA\Property(property: 'status', type: 'string', enum: ['active', 'on_leave', 'inactive']),
                ],
            ),
        ),
        responses: [
            new OA\Response(response: 200, description: 'Employee status updated successfully'),
            new OA\Response(response: 401, description: 'Unauthorized'),
            new OA\Response(response: 403, description: 'Forbidden'),
            new OA\Response(response: 404, description: 'Employee not found'),
            new OA\Response(response: 422, description: 'Validation failed'),
        ],
    )]
    public function updateStatus(int $id, UpdateEmployeeStatusRequest $request): JsonResponse
    {
        $employee = $this->employeeService->updateStatus($id, UpdateEmployeeStatusDTO::fromRequest($request));

        return $this->success(EmployeeResponseDTO::fromEmployee($employee), 'Employee status updated successfully');
    }
}
