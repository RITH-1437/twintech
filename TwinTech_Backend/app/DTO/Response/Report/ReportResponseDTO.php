<?php

namespace App\DTO\Response\Report;

use App\Models\Report;

class ReportResponseDTO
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

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'report_code' => $this->report_code,
            'name' => $this->name,
            'format' => $this->format,
            'status' => $this->status,
            'scope' => $this->scope,
            'period' => $this->period,
            'file_url' => $this->file_url,
            'requested_by' => $this->requested_by,
            'requester_name' => $this->requester_name,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
