<?php

namespace App\DTO\Request\Employee;

use Illuminate\Http\Request;

class EmployeeRequestDTO
{
    public function __construct(
        public readonly ?string $profileId,
        public readonly string $employeeCode,
        public readonly ?string $jobTitle,
        public readonly ?string $team,
        public readonly ?string $storeId,
        public readonly ?string $status,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            profileId: $request->string('profile_id')->toString() ?: null,
            employeeCode: $request->string('employee_code')->toString(),
            jobTitle: $request->string('job_title')->toString() ?: null,
            team: $request->string('team')->toString() ?: null,
            storeId: $request->string('store_id')->toString() ?: null,
            status: $request->string('status')->toString() ?: null,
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
            'status' => $this->status,
        ], fn ($value) => $value !== null);
    }
}
