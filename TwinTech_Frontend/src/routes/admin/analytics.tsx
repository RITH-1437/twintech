import { createFileRoute } from "@tanstack/react-router";
import { requireAuth } from "@/lib/auth-guards";
import { Activity, DollarSign, ShoppingBag, Users } from "lucide-react";
import { AdminPage } from "@/components/dash/workspace-page";
import { StatCard } from "@/components/shared/stat-card";
import {
  BarsChart,
  ChannelPieChart,
  ChartCard,
  RevenueAreaChart,
  TrendLineChart,
} from "@/components/shared/charts";
import { useAnalyticsSummary } from "@/hooks/queries/use-admin";
import { currency } from "@/lib/format";
import { seo } from "@/lib/seo";

export const Route = createFileRoute("/admin/analytics")({
  head: seo(
    "Analytics — TwinTech Admin",
    "Revenue trends, repair income, channel mix and product performance across every TwinTech branch.",
  ),
  beforeLoad: () => requireAuth(),
  component: AdminAnalytics,
});

function AdminAnalytics() {
  const { data: summary, isLoading } = useAnalyticsSummary();

  if (isLoading || !summary) {
    return (
      <AdminPage title="Analytics" description="Rolling 7-month view · updated hourly">
        <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
          {Array.from({ length: 4 }).map((_, i) => (
            <div key={i} className="surface-panel h-28 animate-pulse p-5" />
          ))}
        </div>
        <div className="mt-5 grid gap-5 xl:grid-cols-3">
          <div className="surface-panel h-[300px] animate-pulse xl:col-span-2" />
          <div className="surface-panel h-[300px] animate-pulse" />
        </div>
      </AdminPage>
    );
  }

  return (
    <AdminPage title="Analytics" description="Rolling 7-month view · updated hourly">
      <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <StatCard
          label="Revenue"
          value={currency(summary.revenue)}
          hint="Year to date"
          icon={DollarSign}
          tone="success"
        />
        <StatCard
          label="Orders"
          value={summary.orders.toLocaleString()}
          hint={`Avg $${summary.avg_basket.toLocaleString()} basket`}
          icon={ShoppingBag}
        />
        <StatCard
          label="New customers"
          value={summary.new_customers.toLocaleString()}
          hint="This year"
          icon={Users}
        />
        <StatCard
          label="Repair attach rate"
          value={`${summary.repair_attach_rate}%`}
          hint="Of total orders"
          icon={Activity}
          tone="warning"
        />
      </div>
      <div className="grid gap-5 xl:grid-cols-3">
        <ChartCard
          className="xl:col-span-2"
          title="Revenue vs repair income"
          description="Monthly, USD"
        >
          <RevenueAreaChart data={summary.monthly_series} />
        </ChartCard>
        <ChartCard title="Payment channels" description="Share of orders by method">
          <ChannelPieChart data={summary.channel_split} />
        </ChartCard>
      </div>
      <div className="grid gap-5 xl:grid-cols-2">
        <ChartCard title="Top products" description="Units sold, year to date">
          <BarsChart data={summary.top_products} dataKey="units" labelKey="name" />
        </ChartCard>
        <ChartCard title="Order volume" description="Orders per month">
          <TrendLineChart data={summary.monthly_series} dataKey="orders" />
        </ChartCard>
      </div>
    </AdminPage>
  );
}
