<?php

namespace App\Http\Controllers\Api;

use App\DTO\Response\CouponRedemption\CouponRedemptionResponseDTO;
use App\Services\CouponRedemptionService;
use App\Utils\ApiResponse;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

#[OA\Tag(name: 'Coupon Redemptions', description: 'Coupon redemption endpoints')]
class CouponRedemptionController extends ApiController
{
    public function __construct(
        private readonly CouponRedemptionService $service,
    ) {}

    #[OA\Get(
        path: '/coupon-redemptions',
        summary: 'List all coupon redemptions',
        security: [['bearerAuth' => []]],
        tags: ['Coupon Redemptions'],
        responses: [
            new OA\Response(response: 200, description: 'Redemptions retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
        ]
    )]
    public function index(): JsonResponse
    {
        $redemptions = $this->service->all();

        $data = $redemptions->map(fn ($redemption) => CouponRedemptionResponseDTO::fromModel($redemption)->toArray());

        return ApiResponse::success($data, 'Redemptions retrieved successfully');
    }

    #[OA\Get(
        path: '/coupon-redemptions/{id}',
        summary: 'Get redemption details',
        security: [['bearerAuth' => []]],
        tags: ['Coupon Redemptions'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Redemption retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Redemption not found'),
        ]
    )]
    public function show(int $id): JsonResponse
    {
        $redemption = $this->service->show($id);

        return ApiResponse::success(
            CouponRedemptionResponseDTO::fromModel($redemption)->toArray(),
            'Redemption retrieved successfully'
        );
    }

    #[OA\Get(
        path: '/coupons/{couponId}/redemptions',
        summary: 'List redemptions for a coupon',
        security: [['bearerAuth' => []]],
        tags: ['Coupon Redemptions'],
        parameters: [
            new OA\Parameter(name: 'couponId', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Coupon redemptions retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
        ]
    )]
    public function byCoupon(int $couponId): JsonResponse
    {
        $redemptions = $this->service->getByCoupon($couponId);

        $data = $redemptions->map(fn ($redemption) => CouponRedemptionResponseDTO::fromModel($redemption)->toArray());

        return ApiResponse::success($data, 'Coupon redemptions retrieved successfully');
    }

    #[OA\Get(
        path: '/customers/{customerId}/redemptions',
        summary: 'List redemptions for a customer',
        security: [['bearerAuth' => []]],
        tags: ['Coupon Redemptions'],
        parameters: [
            new OA\Parameter(name: 'customerId', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Customer redemptions retrieved successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
        ]
    )]
    public function byCustomer(int $customerId): JsonResponse
    {
        $redemptions = $this->service->getByCustomer($customerId);

        $data = $redemptions->map(fn ($redemption) => CouponRedemptionResponseDTO::fromModel($redemption)->toArray());

        return ApiResponse::success($data, 'Customer redemptions retrieved successfully');
    }
}