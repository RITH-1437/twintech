<?php

namespace App\Services;

use App\DTO\Request\Invoice\CreateInvoiceLineRequestDTO;
use App\DTO\Request\Invoice\UpdateInvoiceLineRequestDTO;
use App\Exceptions\NotFoundException;
use App\Models\InvoiceLine;
use App\Repositories\Contracts\InvoiceLineRepositoryContract;
use App\Repositories\Contracts\InvoiceRepositoryContract;
use Illuminate\Database\Eloquent\Collection;

class InvoiceLineService extends BaseService
{
    protected InvoiceLineRepositoryContract $repository;

    public function __construct(
        InvoiceLineRepositoryContract $repository,
        protected InvoiceRepositoryContract $invoiceRepository,
    ) {
        $this->repository = $repository;
    }

    public function forInvoice(int $invoiceId): Collection
    {
        $this->assertInvoiceExists($invoiceId);

        return $this->repository->findByInvoice($invoiceId);
    }

    public function show(int $id): InvoiceLine
    {
        $line = $this->repository->find($id, ['*'], ['invoice']);

        if ($line === null) {
            throw new NotFoundException('Invoice line not found');
        }

        return $line;
    }

    public function create(int $invoiceId, CreateInvoiceLineRequestDTO $dto): InvoiceLine
    {
        $invoice = $this->assertInvoiceEditable($invoiceId);

        $data = $dto->toArray();
        $data['invoice_id'] = $invoiceId;

        $line = $this->repository->create($data);

        $this->recalculateAmount($invoiceId);

        return $line;
    }

    public function update(int $id, UpdateInvoiceLineRequestDTO $dto): InvoiceLine
    {
        $line = $this->show($id);

        $this->assertInvoiceEditable($line->invoice_id);

        $data = $dto->toArray();
        $data['line_total'] = round(
            ($data['qty'] ?? $line->qty) * ($data['unit_price'] ?? $line->unit_price),
            2
        );

        $this->repository->update($id, $data);

        $this->recalculateAmount($line->invoice_id);

        return $this->show($id);
    }

    public function delete(int $id): void
    {
        $line = $this->show($id);

        $this->assertInvoiceEditable($line->invoice_id);

        $this->repository->delete($id);

        $this->recalculateAmount($line->invoice_id);
    }

    protected function recalculateAmount(int $invoiceId): void
    {
        $lines = $this->repository->findByInvoice($invoiceId);

        $total = $lines->sum(function (InvoiceLine $line) {
            return $line->line_total + $line->getTaxAmountAttribute();
        });

        $this->invoiceRepository->update($invoiceId, ['amount' => round($total, 2)]);
    }

    protected function assertInvoiceExists(int $invoiceId): void
    {
        if ($this->invoiceRepository->find($invoiceId) === null) {
            throw new NotFoundException('Invoice not found');
        }
    }

    protected function assertInvoiceEditable(int $invoiceId)
    {
        $invoice = $this->invoiceRepository->find($invoiceId);

        if ($invoice === null) {
            throw new NotFoundException('Invoice not found');
        }

        if ($invoice->status === 'paid' || $invoice->status === 'void') {
            throw new \Exception('Paid or void invoices cannot be modified');
        }

        return $invoice;
    }
}
