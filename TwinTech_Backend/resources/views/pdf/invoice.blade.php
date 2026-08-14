<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice {{ $invoice->invoice_number }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #333; }
        .header { width: 100%; border-bottom: 2px solid #1a365d; padding-bottom: 12px; margin-bottom: 20px; }
        .brand { font-size: 22px; font-weight: bold; color: #1a365d; }
        .invoice-title { font-size: 18px; color: #555; text-align: right; }
        .meta { margin-bottom: 24px; }
        .meta table { width: 100%; }
        .meta td { padding: 2px 0; }
        .label { color: #777; width: 120px; }
        .bill-to { margin-bottom: 24px; }
        .bill-to h4 { margin: 0 0 6px 0; color: #1a365d; }
        table.items { width: 100%; border-collapse: collapse; margin-bottom: 24px; }
        table.items th { background: #1a365d; color: #fff; padding: 8px; text-align: left; }
        table.items td { padding: 8px; border-bottom: 1px solid #ddd; }
        table.items .right { text-align: right; }
        .totals { width: 100%; }
        .totals td { padding: 4px 0; }
        .totals .grand { font-size: 15px; font-weight: bold; border-top: 2px solid #1a365d; padding-top: 8px; }
        .footer { margin-top: 30px; color: #888; font-size: 10px; text-align: center; }
        .status-badge { color: #b45309; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <table style="width:100%;">
            <tr>
                <td><div class="brand">TwinTech</div></td>
                <td style="text-align:right;"><div class="invoice-title">INVOICE</div></td>
            </tr>
        </table>
    </div>

    <div class="meta">
        <table>
            <tr><td class="label">Invoice Number:</td><td>{{ $invoice->invoice_number }}</td></tr>
            <tr><td class="label">Status:</td><td><span class="status-badge">{{ strtoupper($invoice->status) }}</span></td></tr>
            <tr><td class="label">Issued At:</td><td>{{ $invoice->issued_at?->format('Y-m-d H:i') }}</td></tr>
            <tr><td class="label">Due Date:</td><td>{{ $invoice->due_at?->format('Y-m-d') ?? 'N/A' }}</td></tr>
            @if($invoice->order_id)
                <tr><td class="label">Order:</td><td>{{ $invoice->order?->order_number }}</td></tr>
            @endif
            @if($invoice->repair_job_id)
                <tr><td class="label">Repair Job:</td><td>{{ $invoice->repairJob?->job_number }}</td></tr>
            @endif
        </table>
    </div>

    <div class="bill-to">
        <h4>BILL TO</h4>
        <div>{{ $invoice->customer?->profile?->full_name }}</div>
        @if($invoice->customer?->profile?->email)
            <div>{{ $invoice->customer->profile->email }}</div>
        @endif
    </div>

    <table class="items">
        <thead>
            <tr>
                <th style="width:50%;">Description</th>
                <th class="right">Qty</th>
                <th class="right">Unit Price</th>
                <th class="right">Tax</th>
                <th class="right">Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse($invoice->lines as $line)
                <tr>
                    <td>{{ $line->description }}</td>
                    <td class="right">{{ $line->qty }}</td>
                    <td class="right">${{ number_format($line->unit_price, 2) }}</td>
                    <td class="right">{{ $line->tax_rate }}%</td>
                    <td class="right">${{ number_format($line->getTotalWithTaxAttribute(), 2) }}</td>
                </tr>
            @empty
                <tr><td colspan="5">No line items</td></tr>
            @endforelse
        </tbody>
    </table>

    <table class="totals">
        <tr>
            <td style="width:60%;"></td>
            <td class="label">Total Amount:</td>
            <td class="right">${{ number_format($invoice->amount, 2) }}</td>
        </tr>
        <tr>
            <td></td>
            <td class="label">Amount Due:</td>
            <td class="right grand">${{ number_format($invoice->amount, 2) }}</td>
        </tr>
    </table>

    <div class="footer">
        Thank you for your business!<br>
        TwinTech &middot; Generated {{ now()->format('Y-m-d H:i') }}
    </div>
</body>
</html>
