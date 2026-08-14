<?php

namespace App\Repositories\Eloquent;

use App\Models\InvoiceLine;
use App\Repositories\Contracts\InvoiceLineRepositoryContract;
use Illuminate\Database\Eloquent\Collection;

class InvoiceLineRepository extends BaseRepository implements InvoiceLineRepositoryContract
{
    protected function modelClass(): string
    {
        return InvoiceLine::class;
    }

    public function findByInvoice(int $invoiceId, array $relations = []): Collection
    {
        return $this->model
            ->where('invoice_id', $invoiceId)
            ->with($relations)
            ->orderBy('id', 'asc')
            ->get();
    }
}