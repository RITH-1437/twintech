<?php

namespace App\Repositories\Eloquent;

use App\Models\Report;
use App\Repositories\Contracts\ReportRepositoryContract;
use Illuminate\Database\Eloquent\Collection;

class ReportRepository extends BaseRepository implements ReportRepositoryContract
{
    protected function modelClass(): string
    {
        return Report::class;
    }

    public function findByReportCode(string $reportCode, array $relations = []): ?Report
    {
        return $this->model
            ->where('report_code', $reportCode)
            ->with($relations)
            ->first();
    }

    public function filter(array $filters, array $relations = []): Collection
    {
        $query = $this->model->with($relations);

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['format'])) {
            $query->where('format', $filters['format']);
        }

        if (! empty($filters['scope'])) {
            $query->where('scope', $filters['scope']);
        }

        if (! empty($filters['requested_by'])) {
            $query->where('requested_by', $filters['requested_by']);
        }

        if (! empty($filters['date_from']) && ! empty($filters['date_to'])) {
            $query->whereBetween('created_at', [$filters['date_from'], $filters['date_to']]);
        }

        return $query->orderBy('created_at', 'desc')->get();
    }

    public function updateStatus(int $id, string $status, ?string $fileUrl = null): bool
    {
        $data = ['status' => $status];

        if ($fileUrl !== null) {
            $data['file_url'] = $fileUrl;
        }

        return (bool) $this->model
            ->where('id', $id)
            ->update($data);
    }
}
