<?php

namespace App\Services;

use App\DTO\Request\Invoice\CreateInvoiceRequestDTO;
use App\DTO\Request\Invoice\UpdateInvoiceRequestDTO;
use App\Exceptions\NotFoundException;
use App\Models\Invoice;
use App\Repositories\Contracts\CustomerRepositoryContract;
use App\Repositories\Contracts\InvoiceRepositoryContract;
use App\Repositories\Contracts\OrderRepositoryContract;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class InvoiceService extends BaseService
{
    protected InvoiceRepositoryContract $repository;

    public function __construct(
        InvoiceRepositoryContract $repository,
        protected OrderRepositoryContract $orderRepository,
        protected CustomerRepositoryContract $customerRepository,
    ) {
        $this->repository = $repository;
    }

    public function all(): Collection
    {
        return $this->repository->all(['*'], ['order', 'customer.profile', 'repairJob', 'lines']);
    }

    public function show(int $id): Invoice
    {
        $invoice = $this->repository->find($id, ['*'], ['order', 'customer.profile', 'repairJob', 'lines']);

        if ($invoice === null) {
            throw new NotFoundException('Invoice not found');
        }

        return $invoice;
    }

    public function create(CreateInvoiceRequestDTO $dto): Invoice
    {
        $this->assertCustomerExists($dto->customerId);

        if ($dto->orderId !== null) {
            $this->assertOrderExists($dto->orderId);
        }

        $attributes = $dto->toArray();
        $attributes['invoice_number'] = $this->generateInvoiceNumber();
        $attributes['status'] = 'pending';

        return $this->repository->create($attributes);
    }

    public function update(int $id, UpdateInvoiceRequestDTO $dto): Invoice
    {
        $invoice = $this->show($id);

        if ($invoice->status === 'paid' || $invoice->status === 'void') {
            throw new \Exception('Paid or void invoices cannot be updated');
        }

        if ($dto->customerId !== null && $dto->customerId !== $invoice->customer_id) {
            $this->assertCustomerExists($dto->customerId);
        }

        $this->repository->update($id, $dto->toArray());

        return $this->show($id);
    }

    public function markPaid(int $id): Invoice
    {
        $invoice = $this->show($id);

        if ($invoice->status !== 'pending') {
            throw new \Exception('Only pending invoices can be marked as paid');
        }

        $this->repository->updateStatus($id, 'paid');

        return $this->show($id);
    }

    public function void(int $id): Invoice
    {
        $invoice = $this->show($id);

        if ($invoice->status === 'paid') {
            throw new \Exception('Paid invoices cannot be voided');
        }

        $this->repository->updateStatus($id, 'void');

        return $this->show($id);
    }

    public function byStatus(string $status): Collection
    {
        return $this->repository->findByStatus($status, ['order', 'customer.profile', 'repairJob', 'lines']);
    }

    public function byCustomer(int $customerId): Collection
    {
        return $this->repository->findByCustomer($customerId, ['order', 'customer.profile', 'repairJob', 'lines']);
    }

    public function byOrder(int $orderId): Collection
    {
        return $this->repository->findByOrder($orderId, ['order', 'customer.profile', 'repairJob', 'lines']);
    }

    public function generatePdf(int $id): string
    {
        $invoice = $this->show($id);

        $filename = 'invoice-' . $invoice->invoice_number . '.pdf';
        $path = 'invoices/' . $filename;

        $pdf = Pdf::loadView('pdf.invoice', ['invoice' => $invoice]);

        \Illuminate\Support\Facades\Storage::disk('public')->put($path, $pdf->output());

        $this->repository->update($id, [
            'pdf_url' => '/storage/' . $path,
        ]);

        return $path;
    }

    public function sendEmail(int $id, ?string $to = null): Invoice
    {
        $invoice = $this->show($id);

        $email = $to ?? $invoice->customer?->profile?->email;

        if (! $email) {
            throw new \Exception('No email address available for this invoice');
        }

        $pdfPath = $this->generatePdf($id);

        Mail::raw(
            'Please find attached invoice ' . $invoice->invoice_number . ' for amount $' . number_format($invoice->amount, 2) . '.',
            function ($message) use ($invoice, $email, $pdfPath) {
                $message->to($email)
                    ->subject('Invoice ' . $invoice->invoice_number . ' from TwinTech')
                    ->attach(\Illuminate\Support\Facades\Storage::disk('public')->path($pdfPath));
            }
        );

        return $this->show($id);
    }

    protected function generateInvoiceNumber(): string
    {
        $prefix = 'INV';
        $date = now()->format('Ymd');
        $random = strtoupper(Str::random(4));

        return "{$prefix}-{$date}-{$random}";
    }

    protected function assertCustomerExists(int $customerId): void
    {
        if ($this->customerRepository->find($customerId) === null) {
            throw new NotFoundException('Customer not found');
        }
    }

    protected function assertOrderExists(int $orderId): void
    {
        if ($this->orderRepository->find($orderId) === null) {
            throw new NotFoundException('Order not found');
        }
    }
}
