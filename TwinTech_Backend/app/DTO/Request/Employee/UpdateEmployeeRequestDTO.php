<?php

namespace App\DTO\Request\Employee;

use Illuminate\Http\Request;

class UpdateEmployeeRequestDTO
{
    public function __construct(
        public readonly ?string $profileId,
        public readonly ?string $employeeCode,
        public readonly ?string $jobTitle,
        public readonly ?string $team,
        public readonly ?string $storeId,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            profileId: $request->has('profile_id') ? ($request->string('profile_id')->toString() ?: null) : null,
            employeeCode: $request->has('employee_code') ? $request->string('employee_code')->toString() : null,
            jobTitle: $request->has('job_title') ? ($request->string('job_title')->toString() ?: null) : null,
            team: $request->has('team') ? ($request->string('team')->toString() ?: null) : null,
            storeId: $request->has('store_id') ? ($request->string('store_id')->toString() ?: null) : null,
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'profile_id' => $this->profileId,
            'employee_code' => $this->employeeCode,
            'job_title' => $this->jobTitle,
            'team' => $this->team,
            'store_id' => $this->storeId,
        ], fn ($value) => $value !== null);
    }
}
