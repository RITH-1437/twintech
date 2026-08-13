<?php

namespace App\Http\Requests\ProductImage;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductImageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'url' => ['sometimes', 'string', 'max:2048'],
            'alt' => ['nullable', 'string', 'max:500'],
            'position' => ['sometimes', 'integer', 'min:0'],
        ];
    }
}
