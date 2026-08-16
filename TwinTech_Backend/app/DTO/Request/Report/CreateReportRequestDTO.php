<?php

namespace App\DTO\Request\Report;

use Illuminate\Http\Request;

class CreateReportRequestDTO
{
    public function __construct(
        public readonly string $name,
        public readonly string $format,
        public readonly ?string $scope = null,
        public readonly ?string $period = null,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            name: (string) $request->input('name'),
            format: (string) $request->input('format'),
            scope: $request->input('scope'),
            period: $request->input('period'),
        );
    }

    public static function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'format' => ['required', 'string', 'in:pdf,excel,csv'],
            'scope' => ['nullable', 'string', 'max:255'],
            'period' => ['nullable', 'string', 'max:255'],
        ];
    }
}
