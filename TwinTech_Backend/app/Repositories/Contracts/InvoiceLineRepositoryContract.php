<?php

namespace App\Repositories\Contracts;

interface InvoiceLineRepositoryContract extends BaseRepositoryContract
{
    public function findByInvoice(int $invoiceId, array $relations = []);
}
