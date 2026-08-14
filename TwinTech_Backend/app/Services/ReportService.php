<?php

namespace App\Services;

use App\DTO\Request\Report\CreateReportRequestDTO;
use App\Exceptions\NotFoundException;
use App\Models\Report;
use App\Repositories\Contracts\ReportRepositoryContract;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Str;

class ReportService extends BaseService
{
    protected ReportRepositoryContract $repository;

    public function __construct(ReportRepositoryContract $repository)
    {
        $this->repository = $repository;
    }

    public function all(array $filters = []): Collection
    {
        return $this->repository->filter($filters, ['requester']);
    }

    public function show(int $id): Report
    {
        $report = $this->repository->find($id, ['*'], ['requester']);

        if ($report === null) {
            throw new NotFoundException('Report not found');
        }

        return $report;
    }

    public function showByReportCode(string $reportCode): Report
    {
        $report = $this->repository->findByReportCode($reportCode, ['requester']);

        if ($report === null) {
            throw new NotFoundException('Report not found');
        }

        return $report;
    }

    public function create(CreateReportRequestDTO $dto, int $requestedBy): Report
    {
        $data = [
            'report_code' => $this->generateReportCode(),
            'name' => $dto->name,
            'format' => $dto->format,
            'scope' => $dto->scope,
            'period' => $dto->period,
            'status' => 'pending',
            'requested_by' => $requestedBy,
        ];

        return $this->repository->create($data);
    }

    public function destroy(int $id): void
    {
        $this->show($id);

        $this->repository->delete($id);
    }

    public function updateStatus(int $id, string $status, ?string $fileUrl = null): Report
    {
        $this->show($id);

        $this->repository->updateStatus($id, $status, $fileUrl);

        return $this->show($id);
    }

    public function markAsCompleted(int $id, string $fileUrl): Report
    {
        return $this->updateStatus($id, 'completed', $fileUrl);
    }

    public function markAsFailed(int $id): Report
    {
        return $this->updateStatus($id, 'failed');
    }

    public function getAvailableTypes(): array
    {
        return [
            'sales_summary' => 'Sales Summary',
            'inventory_report' => 'Inventory Report',
            'repair_jobs_summary' => 'Repair Jobs Summary',
            'customer_analytics' => 'Customer Analytics',
            'employee_performance' => 'Employee Performance',
            'financial_summary' => 'Financial Summary',
        ];
    }

    protected function generateReportCode(): string
    {
        return 'RPT-'.strtoupper(Str::random(8)).'-'.time();
    }
}
