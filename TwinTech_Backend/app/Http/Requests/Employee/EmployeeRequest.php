<?php

namespace App\Http\Requests\Employee;

use App\Enums\EmployeeStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class EmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'profile_id' => ['nullable', 'integer', 'exists:profiles,id'],
            'employee_code' => ['required', 'string', 'max:50', 'unique:employees,employee_code'],
            'job_title' => ['nullable', 'string', 'max:255'],
            'team' => ['nullable', 'string', 'max:255'],
            'store_id' => ['nullable', 'integer', 'exists:stores,id'],
            'status' => ['nullable', new Enum(EmployeeStatus::class)],
        ];
    }
}
