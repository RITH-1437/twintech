<?php

namespace App\Http\Requests\ProductSpec;

use Illuminate\Foundation\Http\FormRequest;

class BatchProductSpecRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'specs' => ['required', 'array'],
            'specs.*.key' => ['required', 'string', 'max:255'],
            'specs.*.value' => ['nullable'],
        ];
    }
}
