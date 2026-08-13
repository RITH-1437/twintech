<?php

namespace App\Http\Requests\ProductSpec;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductSpecRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'cpu' => ['sometimes', 'nullable', 'string', 'max:255'],
            'gpu' => ['sometimes', 'nullable', 'string', 'max:255'],
            'ram' => ['sometimes', 'nullable', 'string', 'max:255'],
            'storage' => ['sometimes', 'nullable', 'string', 'max:255'],
            'motherboard' => ['sometimes', 'nullable', 'string', 'max:255'],
            'warranty_terms' => ['sometimes', 'nullable', 'string', 'max:1000'],
            'extra' => ['sometimes', 'nullable', 'array'],
        ];
    }
}
