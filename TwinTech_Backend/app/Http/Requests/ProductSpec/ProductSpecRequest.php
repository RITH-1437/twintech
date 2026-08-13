<?php

namespace App\Http\Requests\ProductSpec;

use Illuminate\Foundation\Http\FormRequest;

class ProductSpecRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'cpu' => ['nullable', 'string', 'max:255'],
            'gpu' => ['nullable', 'string', 'max:255'],
            'ram' => ['nullable', 'string', 'max:255'],
            'storage' => ['nullable', 'string', 'max:255'],
            'motherboard' => ['nullable', 'string', 'max:255'],
            'warranty_terms' => ['nullable', 'string', 'max:1000'],
            'extra' => ['nullable', 'array'],
        ];
    }
}
