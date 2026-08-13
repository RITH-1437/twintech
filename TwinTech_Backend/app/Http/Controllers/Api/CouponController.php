<?php

namespace App\Http\Controllers\Api;

use App\DTO\Request\Coupon\CouponRequestDTO;
use App\DTO\Request\Coupon\UpdateCouponRequestDTO;
use App\DTO\Response\Coupon\CouponResponseDTO;
use App\Services\CouponService;
use App\Utils\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

#[OA\Tag(name: 'Coupons', description: 'Coupon management endpoints')]
class CouponController extends ApiController
{
    public function __construct(
        private readonly CouponService $service,
    ) {}

    #[OA\Get(
        path: '/coupons',
        summary: 'List all coupons',
        security: [['bearerAuth' => []]],
        tags: ['Coupons'],
        responses: [
            new OA\Response(response: 200, description: 'Coupons retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
        ]
    )]
    public function index(): JsonResponse
    {
        $coupons = $this->service->all();

        $data = $coupons->map(fn ($coupon) => CouponResponseDTO::fromModel($coupon)->toArray());

        return ApiResponse::success($data, 'Coupons retrieved successfully');
    }

    #[OA\Get(
        path: '/coupons/active',
        summary: 'List active coupons',
        security: [['bearerAuth' => []]],
        tags: ['Coupons'],
        responses: [
            new OA\Response(response: 200, description: 'Active coupons retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
        ]
    )]
    public function active(): JsonResponse
    {
        $coupons = $this->service->getActive();

        $data = $coupons->map(fn ($coupon) => CouponResponseDTO::fromModel($coupon)->toArray());

        return ApiResponse::success($data, 'Active coupons retrieved successfully');
    }

    #[OA\Get(
        path: '/coupons/{id}',
        summary: 'Get coupon details',
        security: [['bearerAuth' => []]],
        tags: ['Coupons'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Coupon retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Coupon not found'),
        ]
    )]
    public function show(int $id): JsonResponse
    {
        $coupon = $this->service->show($id);

        return ApiResponse::success(
            CouponResponseDTO::fromModel($coupon)->toArray(),
            'Coupon retrieved successfully'
        );
    }

    #[OA\Post(
        path: '/coupons',
        summary: 'Create new coupon',
        security: [['bearerAuth' => []]],
        tags: ['Coupons'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['code', 'discount_type', 'value'],
                properties: [
                    new OA\Property(property: 'code', type: 'string', example: 'SAVE10'),
                    new OA\Property(property: 'discount_type', type: 'string', enum: ['percent', 'fixed'], example: 'percent'),
                    new OA\Property(property: 'value', type: 'number', format: 'float', example: 10),
                    new OA\Property(property: 'usage_cap', type: 'integer', example: 100),
                    new OA\Property(property: 'expires_at', type: 'string', format: 'date', example: '2026-12-31'),
                    new OA\Property(property: 'status', type: 'string', enum: ['active', 'expired'], example: 'active'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Coupon created successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:coupons,code',
            'discount_type' => 'required|string|in:percent,fixed',
            'value' => 'required|numeric|min:0',
            'usage_cap' => 'nullable|integer|min:1',
            'expires_at' => 'nullable|date',
            'status' => 'nullable|string|in:active,expired',
        ]);

        $dto = CouponRequestDTO::fromRequest($request);
        $coupon = $this->service->create($dto);

        return ApiResponse::created(
            CouponResponseDTO::fromModel($coupon)->toArray(),
            'Coupon created successfully'
        );
    }

    #[OA\Put(
        path: '/coupons/{id}',
        summary: 'Update coupon',
        security: [['bearerAuth' => []]],
        tags: ['Coupons'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Coupon updated successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Coupon not found'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function update(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'discount_type' => 'sometimes|string|in:percent,fixed',
            'value' => 'sometimes|numeric|min:0',
            'usage_cap' => 'nullable|integer|min:1',
            'expires_at' => 'nullable|date',
            'status' => 'nullable|string|in:active,expired',
        ]);

        $dto = UpdateCouponRequestDTO::fromRequest($request);
        $coupon = $this->service->update($id, $dto);

        return ApiResponse::success(
            CouponResponseDTO::fromModel($coupon)->toArray(),
            'Coupon updated successfully'
        );
    }

    #[OA\Delete(
        path: '/coupons/{id}',
        summary: 'Delete coupon',
        security: [['bearerAuth' => []]],
        tags: ['Coupons'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 204, description: 'Coupon deleted successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Coupon not found'),
        ]
    )]
    public function destroy(int $id): JsonResponse
    {
        $this->service->delete($id);

        return ApiResponse::noContent('Coupon deleted successfully');
    }

    #[OA\Post(
        path: '/coupons/validate',
        summary: 'Validate coupon code',
        security: [['bearerAuth' => []]],
        tags: ['Coupons'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['code', 'order_amount'],
                properties: [
                    new OA\Property(property: 'code', type: 'string', example: 'SAVE10'),
                    new OA\Property(property: 'order_amount', type: 'number', format: 'float', example: 150.00),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Coupon validated'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
        ]
    )]
    public function validate(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'code' => 'required|string',
            'order_amount' => 'required|numeric|min:0',
        ]);

        $result = $this->service->validateCoupon(
            $request->input('code'),
            $request->input('order_amount')
        );

        return ApiResponse::success($result, 'Coupon validation complete');
    }
}
