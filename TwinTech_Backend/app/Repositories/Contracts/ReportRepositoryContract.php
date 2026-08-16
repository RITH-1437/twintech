<?php

namespace App\Repositories\Contracts;

use App\Models\Report;
use Illuminate\Database\Eloquent\Collection;

interface ReportRepositoryContract extends BaseRepositoryContract
{
    public function findByReportCode(string $reportCode, array $relations = []): ?Report;

    public function filter(array $filters, array $relations = []): Collection;

    public function updateStatus(int $id, string $status, ?string $fileUrl = null): bool;
}
