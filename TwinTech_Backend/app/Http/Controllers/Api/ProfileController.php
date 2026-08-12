<?php

namespace App\Http\Controllers\Api;

use App\DTO\Request\User\UpdateProfileRequestDTO;
use App\DTO\Response\User\ProfileResponseDTO;
use App\Http\Requests\User\UpdateProfileRequest;
use App\Services\ProfileService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class ProfileController extends ApiController
{
    public function __construct(
        protected ProfileService $profileService,
    ) {}

    #[OA\Get(
        path: '/profiles/me',
        summary: 'Get the authenticated user\'s own profile',
        tags: ['Profiles'],
        security: [['bearerAuth' => []]],
        responses: [
            new OA\Response(response: 200, description: 'Profile retrieved successfully', content: new OA\JsonContent(ref: '#/components/schemas/ProfileResponse')),
            new OA\Response(response: 401, description: 'Unauthorized'),
        ],
    )]
    public function me(): JsonResponse
    {
        $profile = $this->profileService->me();

        return $this->success(ProfileResponseDTO::fromProfile($profile), 'Profile retrieved successfully');
    }

    #[OA\Get(
        path: '/profiles/{id}',
        summary: 'Get a profile by user id (Owner or Manager only)',
        tags: ['Profiles'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid'), example: '550e8400-e29b-41d4-a716-446655440000'),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Profile retrieved successfully', content: new OA\JsonContent(ref: '#/components/schemas/ProfileResponse')),
            new OA\Response(response: 401, description: 'Unauthorized'),
            new OA\Response(response: 403, description: 'Forbidden - Owner/Manager role required'),
            new OA\Response(response: 404, description: 'Profile not found'),
        ],
    )]
    public function show(string $id): JsonResponse
    {
        $profile = $this->profileService->show($id);

        return $this->success(ProfileResponseDTO::fromProfile($profile), 'Profile retrieved successfully');
    }

    #[OA\Put(
        path: '/profiles/me',
        summary: 'Update the authenticated user\'s own profile',
        tags: ['Profiles'],
        security: [['bearerAuth' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/UpdateProfileRequest'),
        ),
        responses: [
            new OA\Response(response: 200, description: 'Profile updated successfully', content: new OA\JsonContent(ref: '#/components/schemas/ProfileResponse')),
            new OA\Response(response: 401, description: 'Unauthorized'),
            new OA\Response(response: 422, description: 'Validation failed'),
        ],
    )]
    public function updateMe(UpdateProfileRequest $request): JsonResponse
    {
        $profile = $this->profileService->updateMe(UpdateProfileRequestDTO::fromRequest($request));

        return $this->success(ProfileResponseDTO::fromProfile($profile), 'Profile updated successfully');
    }

    #[OA\Put(
        path: '/profiles/{id}',
        summary: 'Update any profile by user id (Owner or Manager only)',
        tags: ['Profiles'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid'), example: '550e8400-e29b-41d4-a716-446655440000'),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/UpdateProfileRequest'),
        ),
        responses: [
            new OA\Response(response: 200, description: 'Profile updated successfully', content: new OA\JsonContent(ref: '#/components/schemas/ProfileResponse')),
            new OA\Response(response: 401, description: 'Unauthorized'),
            new OA\Response(response: 403, description: 'Forbidden - Owner/Manager role required'),
            new OA\Response(response: 404, description: 'Profile not found'),
            new OA\Response(response: 422, description: 'Validation failed'),
        ],
    )]
    public function update(string $id, UpdateProfileRequest $request): JsonResponse
    {
        $profile = $this->profileService->update($id, UpdateProfileRequestDTO::fromRequest($request));

        return $this->success(ProfileResponseDTO::fromProfile($profile), 'Profile updated successfully');
    }

    #[OA\Post(
        path: '/profiles/me/avatar',
        summary: 'Upload the authenticated user\'s avatar',
        tags: ['Profiles'],
        security: [['bearerAuth' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'multipart/form-data',
                schema: new OA\Schema(
                    required: ['avatar'],
                    properties: [
                        new OA\Property(property: 'avatar', type: 'string', format: 'binary', description: 'Image file (jpeg, png, jpg, webp) max 2MB'),
                    ],
                ),
            ),
        ),
        responses: [
            new OA\Response(response: 200, description: 'Avatar uploaded successfully', content: new OA\JsonContent(ref: '#/components/schemas/ProfileResponse')),
            new OA\Response(response: 401, description: 'Unauthorized'),
            new OA\Response(response: 422, description: 'Validation failed'),
        ],
    )]
    public function uploadAvatar(Request $request): JsonResponse
    {
        $request->validate([
            'avatar' => ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);

        $profile = $this->profileService->uploadAvatar($request->file('avatar'));

        return $this->success(ProfileResponseDTO::fromProfile($profile), 'Avatar uploaded successfully');
    }

    #[OA\Delete(
        path: '/profiles/me/avatar',
        summary: 'Remove the authenticated user\'s avatar',
        tags: ['Profiles'],
        security: [['bearerAuth' => []]],
        responses: [
            new OA\Response(response: 200, description: 'Avatar removed successfully', content: new OA\JsonContent(ref: '#/components/schemas/ProfileResponse')),
            new OA\Response(response: 401, description: 'Unauthorized'),
        ],
    )]
    public function removeAvatar(): JsonResponse
    {
        $profile = $this->profileService->removeAvatar();

        return $this->success(ProfileResponseDTO::fromProfile($profile), 'Avatar removed successfully');
    }
}
