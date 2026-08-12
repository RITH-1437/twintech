<?php

namespace App\Http\Requests\Customer;

use App\Enums\CustomerTier;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class CustomerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'profile_id' => ['nullable', 'integer', 'exists:profiles,id'],
            'customer_code' => ['required', 'string', 'max:50', 'unique:customers,customer_code'],
            'company' => ['nullable', 'string', 'max:255'],
            'default_address' => ['nullable', 'array'],
            'tier' => ['nullable', new Enum(CustomerTier::class)],
        ];
    }
}
