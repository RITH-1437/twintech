<?php

namespace App\Http\Requests\Customer;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCustomerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'profile_id' => ['nullable', 'integer', 'exists:profiles,id'],
            'customer_code' => ['sometimes', 'string', 'max:50', 'unique:customers,customer_code,'.$this->route('id')],
            'company' => ['nullable', 'string', 'max:255'],
            'default_address' => ['nullable', 'array'],
        ];
    }
}
