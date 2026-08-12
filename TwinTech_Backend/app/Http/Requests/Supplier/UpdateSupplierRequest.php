<?php

namespace App\Http\Requests\Supplier;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSupplierRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'code' => ['sometimes', 'string', 'max:50', 'unique:suppliers,code,'.$this->route('id')],
            'name' => ['sometimes', 'string', 'max:255'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'category' => ['nullable', 'string', 'max:255'],
            'lead_time_days' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
