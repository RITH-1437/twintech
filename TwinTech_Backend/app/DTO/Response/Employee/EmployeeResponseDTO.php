<?php

namespace App\DTO\Response\Employee;

use App\Enums\EmployeeStatus;
use App\Models\Employee;
use App\Models\Profile;

class EmployeeResponseDTO
{
    public static function fromEmployee(Employee $employee): array
    {
        return [
            'id' => $employee->id,
            'profile_id' => $employee->profile_id,
            'employee_code' => $employee->employee_code,
            'job_title' => $employee->job_title,
            'team' => $employee->team,
            'store_id' => $employee->store_id,
            'rating' => $employee->rating,
            'jobs_completed' => $employee->jobs_completed,
            'status' => $employee->status instanceof EmployeeStatus ? $employee->status->value : $employee->status,
            'profile' => $employee->relationLoaded('profile') && $employee->profile !== null ? self::profile($employee->profile) : null,
            'created_at' => $employee->created_at?->toISOString(),
            'updated_at' => $employee->updated_at?->toISOString(),
        ];
    }

    private static function profile(Profile $profile): array
    {
        return [
            'id' => $profile->id,
            'full_name' => $profile->full_name,
            'email' => $profile->email,
            'phone' => $profile->phone,
        ];
    }
}
