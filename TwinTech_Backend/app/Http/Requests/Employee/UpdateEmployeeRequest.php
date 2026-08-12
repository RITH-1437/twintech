<?php

namespace App\Http\Requests\Employee;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'profile_id' => ['nullable', 'integer', 'exists:profiles,id'],
            'employee_code' => ['sometimes', 'string', 'max:50', 'unique:employees,employee_code,'.$this->route('id')],
            'job_title' => ['nullable', 'string', 'max:255'],
            'team' => ['nullable', 'string', 'max:255'],
            'store_id' => ['nullable', 'integer', 'exists:stores,id'],
        ];
    }
}
