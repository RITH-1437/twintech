<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\RepairJob;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AnalyticsService
{
    public function summary(): array
    {
        $yearStart = Carbon::now()->startOfYear();
        $paidStatuses = ['paid', 'fulfilled'];

        $revenue = (float) Order::query()
            ->whereIn('status', $paidStatuses)
            ->where('placed_at', '>=', $yearStart)
            ->sum('grand_total');

        $orders = (int) Order::query()->count();
        $newCustomers = (int) Customer::query()
            ->where('created_at', '>=', $yearStart)
            ->count();

        $repairJobs = (int) RepairJob::query()->count();
        $repairAttachRate = $orders > 0 ? round(($repairJobs / $orders) * 100, 1) : 0.0;
        $avgBasket = $orders > 0 ? round($revenue / $orders, 2) : 0.0;

        return [
            'revenue' => $revenue,
            'orders' => $orders,
            'new_customers' => $newCustomers,
            'repair_attach_rate' => $repairAttachRate,
            'avg_basket' => $avgBasket,
            'monthly_series' => $this->monthlySeries(),
            'channel_split' => $this->channelSplit(),
            'top_products' => $this->topProducts(),
        ];
    }

    protected function monthlySeries(): array
    {
        $months = collect(range(6, 0))->map(fn (int $i) => Carbon::now()->startOfMonth()->subMonths($i));

        $revenueByMonth = Order::query()
            ->selectRaw("TO_CHAR(placed_at, 'YYYY-MM') as ym, SUM(grand_total) as total")
            ->whereIn('status', ['paid', 'fulfilled'])
            ->where('placed_at', '>=', $months->first())
            ->groupBy('ym')
            ->pluck('total', 'ym');

        $ordersByMonth = Order::query()
            ->selectRaw("TO_CHAR(placed_at, 'YYYY-MM') as ym, COUNT(*) as total")
            ->where('placed_at', '>=', $months->first())
            ->groupBy('ym')
            ->pluck('total', 'ym');

        $repairsByMonth = RepairJob::query()
            ->selectRaw("TO_CHAR(completed_at, 'YYYY-MM') as ym, SUM(final_amount) as total")
            ->where('status', 'completed')
            ->whereNotNull('completed_at')
            ->where('completed_at', '>=', $months->first())
            ->groupBy('ym')
            ->pluck('total', 'ym');

        return $months->map(function (Carbon $month) use ($revenueByMonth, $ordersByMonth, $repairsByMonth) {
            $ym = $month->format('Y-m');

            return [
                'month' => $month->format('M'),
                'revenue' => round((float) ($revenueByMonth[$ym] ?? 0), 2),
                'repairs' => round((float) ($repairsByMonth[$ym] ?? 0), 2),
                'orders' => (int) ($ordersByMonth[$ym] ?? 0),
            ];
        })->values()->all();
    }

    protected function channelSplit(): array
    {
        $totals = Order::query()
            ->selectRaw('payment_method, COUNT(*) as total')
            ->whereNotNull('payment_method')
            ->groupBy('payment_method')
            ->pluck('total', 'payment_method');

        $sum = (float) $totals->sum();

        if ($sum <= 0) {
            return [];
        }

        return $totals->map(function (int $total, string $method) use ($sum) {
            return [
                'name' => ucwords(str_replace('_', ' ', $method)),
                'value' => round(($total / $sum) * 100, 1),
            ];
        })->values()->all();
    }

    protected function topProducts(): array
    {
        return OrderItem::query()
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->join('products', 'products.id', '=', 'order_items.product_id')
            ->whereIn('orders.status', ['paid', 'fulfilled'])
            ->where('orders.placed_at', '>=', Carbon::now()->startOfYear())
            ->selectRaw('products.name as name, SUM(order_items.qty) as units')
            ->groupBy('products.id', 'products.name')
            ->orderByDesc('units')
            ->limit(8)
            ->get()
            ->map(fn ($row) => [
                'name' => $row->name,
                'units' => (int) $row->units,
            ])
            ->all();
    }
}