<?php

namespace App\DTO\Response\Report;

use App\DTO\BaseDTO;
use App\Models\Report;

class ReportResponseDTO extends BaseDTO
{
    public function __construct(
        public readonly int $id,
        public readonly string $report_code,
        public readonly string $name,
        public readonly string $format,
        public readonly string $status,
        public readonly ?string $scope,
        public readonly ?string $period,
        public readonly ?string $file_url,
        public readonly ?int $requested_by,
        public readonly ?string $requester_name,
        public readonly string $created_at,
        public readonly string $updated_at,
    ) {}

    public static function fromModel(Report $report): self
    {
        return new self(
            id: $report->id,
            report_code: $report->report_code,
            name: $report->name,
            format: $report->format,
            status: $report->status,
            scope: $report->scope,
            period: $report->period,
            file_url: $report->file_url,
            requested_by: $report->requested_by,
            requester_name: $report->requester?->full_name,
            created_at: $report->created_at->toISOString(),
            updated_at: $report->updated_at->toISOString(),
        );
    }
}
