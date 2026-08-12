<?php

namespace App\Services;

use App\DTO\Request\User\UpdateProfileRequestDTO;
use App\Exceptions\NotFoundException;
use App\Models\Profile;
use App\Repositories\Contracts\ProfileRepositoryContract;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProfileService extends BaseService
{
    protected ProfileRepositoryContract $repository;

    public function __construct(ProfileRepositoryContract $repository)
    {
        $this->repository = $repository;
    }

    public function me(): Profile
    {
        $user = Auth::guard('api')->user();

        return $this->repository->findOrFail($user->id);
    }

    public function show(string $id): Profile
    {
        $profile = $this->repository->find($id);

        if ($profile === null) {
            throw new NotFoundException('Profile not found');
        }

        return $profile;
    }

    public function updateMe(UpdateProfileRequestDTO $dto): Profile
    {
        $user = Auth::guard('api')->user();

        return $this->update($user->id, $dto);
    }

    public function update(string $id, UpdateProfileRequestDTO $dto): Profile
    {
        $profile = $this->repository->update($id, $dto->toArray());

        if ($profile === null) {
            throw new NotFoundException('Profile not found');
        }

        return $profile;
    }

    public function uploadAvatar(UploadedFile $file): Profile
    {
        $user = Auth::guard('api')->user();
        $profile = $this->repository->findOrFail($user->id);

        if ($profile->avatar_url !== null) {
            Storage::disk('public')->delete($profile->avatar_url);
        }

        $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $slug = Str::slug($originalName);
        $filename = Str::lower(Str::random(5)).'_'.$slug.'.'.$file->getClientOriginalExtension();

        $path = $file->storeAs('avatars', $filename, 'public');

        return $this->repository->update($user->id, ['avatar_url' => $path]);
    }

    public function removeAvatar(): Profile
    {
        $user = Auth::guard('api')->user();
        $profile = $this->repository->findOrFail($user->id);

        if ($profile->avatar_url !== null) {
            Storage::disk('public')->delete($profile->avatar_url);
        }

        return $this->repository->update($user->id, ['avatar_url' => null]);
    }
}
