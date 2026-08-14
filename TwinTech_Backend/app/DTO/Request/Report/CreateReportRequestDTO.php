<?php

namespace App\DTO\Request\Report;

use App\DTO\BaseDTO;

class CreateReportRequestDTO extends BaseDTO
{
    public function __construct(
        public readonly string $name,
        public readonly string $format,
        public readonly ?string $scope = null,
        public readonly ?string $period = null,
    ) {}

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
