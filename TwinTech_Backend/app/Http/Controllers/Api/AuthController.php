<?php

namespace App\Http\Controllers\Api;

use App\DTO\Request\Auth\ForgotPasswordRequestDTO;
use App\DTO\Request\Auth\LoginRequestDTO;
use App\DTO\Request\Auth\RegisterRequestDTO;
use App\DTO\Request\Auth\ResetPasswordRequestDTO;
use App\DTO\Response\Auth\AuthResponseDTO;
use App\DTO\Response\Auth\TokenResponseDTO;
use App\Http\Requests\Auth\ForgotPasswordRequest;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Requests\Auth\ResetPasswordRequest;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

class AuthController extends ApiController
{
    public function __construct(
        protected AuthService $authService,
    ) {}

    #[OA\Post(
        path: '/auth/register',
        summary: 'Register a new user',
        tags: ['Auth'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['name', 'email', 'password', 'password_confirmation'],
                properties: [
                    new OA\Property(property: 'name', type: 'string', example: 'John Doe'),
                    new OA\Property(property: 'email', type: 'string', format: 'email', example: 'john@example.com'),
                    new OA\Property(property: 'password', type: 'string', format: 'password', example: 'password123'),
                    new OA\Property(property: 'password_confirmation', type: 'string', format: 'password', example: 'password123'),
                ],
            ),
        ),
        responses: [
            new OA\Response(response: 201, description: 'User registered successfully', content: new OA\JsonContent(ref: '#/components/schemas/AuthResponse')),
            new OA\Response(response: 422, description: 'Validation failed'),
        ],
    )]
    public function register(RegisterRequest $request): JsonResponse
    {
        $result = $this->authService->register(RegisterRequestDTO::fromRequest($request));

        return $this->created(
            AuthResponseDTO::fromUserAndToken($result['user'], $result['token'], $result['profile']),
            'User registered successfully',
        );
    }

    #[OA\Post(
        path: '/auth/login',
        summary: 'Login with email and password',
        tags: ['Auth'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['email', 'password'],
                properties: [
                    new OA\Property(property: 'email', type: 'string', format: 'email', example: 'john@example.com'),
                    new OA\Property(property: 'password', type: 'string', format: 'password', example: 'password123'),
                ],
            ),
        ),
        responses: [
            new OA\Response(response: 200, description: 'Login successful', content: new OA\JsonContent(ref: '#/components/schemas/AuthResponse')),
            new OA\Response(response: 401, description: 'Invalid credentials'),
            new OA\Response(response: 422, description: 'Validation failed'),
        ],
    )]
    public function login(LoginRequest $request): JsonResponse
    {
        $result = $this->authService->login(LoginRequestDTO::fromRequest($request));

        return $this->success(
            AuthResponseDTO::fromUserAndToken($result['user'], $result['token'], $result['profile']),
            'Login successful',
        );
    }

    #[OA\Post(
        path: '/auth/logout',
        summary: 'Logout and invalidate the token',
        tags: ['Auth'],
        security: [['bearerAuth' => []]],
        responses: [
            new OA\Response(response: 200, description: 'Successfully logged out'),
            new OA\Response(response: 401, description: 'Unauthorized'),
        ],
    )]
    public function logout(): JsonResponse
    {
        $this->authService->logout();

        return $this->success(null, 'Successfully logged out');
    }

    #[OA\Post(
        path: '/auth/refresh',
        summary: 'Refresh the access token',
        tags: ['Auth'],
        security: [['bearerAuth' => []]],
        responses: [
            new OA\Response(response: 200, description: 'Token refreshed', content: new OA\JsonContent(ref: '#/components/schemas/TokenResponse')),
            new OA\Response(response: 401, description: 'Unauthorized'),
        ],
    )]
    public function refresh(): JsonResponse
    {
        $token = $this->authService->refresh();

        return $this->success(TokenResponseDTO::fromToken($token), 'Token refreshed');
    }

    #[OA\Get(
        path: '/auth/me',
        summary: 'Get the currently authenticated user',
        tags: ['Auth'],
        security: [['bearerAuth' => []]],
        responses: [
            new OA\Response(response: 200, description: 'User retrieved successfully', content: new OA\JsonContent(ref: '#/components/schemas/MeResponse')),
            new OA\Response(response: 401, description: 'Unauthorized'),
        ],
    )]
    public function me(): JsonResponse
    {
        $user = $this->authService->me();
        $user->load('profile', 'roles');

        return $this->success(AuthResponseDTO::fromUser($user), 'User retrieved successfully');
    }

    #[OA\Post(
        path: '/auth/forgot-password',
        summary: 'Request a password reset link',
        tags: ['Auth'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['email'],
                properties: [
                    new OA\Property(property: 'email', type: 'string', format: 'email', example: 'john@example.com'),
                ],
            ),
        ),
        responses: [
            new OA\Response(response: 200, description: 'Password reset link sent to your email'),
            new OA\Response(response: 422, description: 'Validation failed'),
        ],
    )]
    public function forgotPassword(ForgotPasswordRequest $request): JsonResponse
    {
        $this->authService->forgotPassword(ForgotPasswordRequestDTO::fromRequest($request));

        return $this->success(null, 'Password reset link sent to your email');
    }

    #[OA\Post(
        path: '/auth/reset-password',
        summary: 'Reset the password with the reset token',
        tags: ['Auth'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['email', 'token', 'password', 'password_confirmation'],
                properties: [
                    new OA\Property(property: 'email', type: 'string', format: 'email', example: 'john@example.com'),
                    new OA\Property(property: 'token', type: 'string', description: 'Reset token from email'),
                    new OA\Property(property: 'password', type: 'string', format: 'password', example: 'newpassword123'),
                    new OA\Property(property: 'password_confirmation', type: 'string', format: 'password', example: 'newpassword123'),
                ],
            ),
        ),
        responses: [
            new OA\Response(response: 200, description: 'Password reset successfully'),
            new OA\Response(response: 401, description: 'Unable to reset password'),
            new OA\Response(response: 422, description: 'Validation failed'),
        ],
    )]
    public function resetPassword(ResetPasswordRequest $request): JsonResponse
    {
        $this->authService->resetPassword(ResetPasswordRequestDTO::fromRequest($request));

        return $this->success(null, 'Password reset successfully');
    }
}
