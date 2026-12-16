import { createFileRoute, Link } from "@tanstack/react-router";
import { requireAuth } from "@/lib/auth-guards";
import { Boxes, DollarSign, ShoppingBag, Wrench } from "lucide-react";
import { AdminPage } from "@/components/dash/workspace-page";
import { StatCard } from "@/components/shared/stat-card";
import { StatusBadge } from "@/components/shared/status-badge";
import {
  BarsChart,
  ChannelPieChart,
  ChartCard,
  RevenueAreaChart,
} from "@/components/shared/charts";
import { DataTable, type Column } from "@/components/shared/data-table";
import { Button } from "@/components/ui/button";
import { Skeleton } from "@/components/ui/skeleton";
import { ErrorState } from "@/components/shared/error-state";
import { useAnalyticsSummary, useAdminLowStock } from "@/hooks/queries/use-admin";
import { useAdminRepairJobs } from "@/hooks/queries/use-repairs";
import { currency, repairStatusLabel } from "@/lib/format";
import { seo } from "@/lib/seo";
import type { RepairJob } from "@/types";

export const Route = createFileRoute("/admin/")({
  head: seo(
    "Admin console - TwinTech Operations",
    "Revenue, inventory health, repair throughput and payment settlement analytics for your TwinTech stores.",
  ),
  beforeLoad: () => requireAuth(),
  component: AdminDashboard,
});

const columns: Column<RepairJob>[] = [
  {
    key: "job_number",
    header: "Job",
    render: (r) => <span className="font-medium text-foreground">{r.job_number}</span>,
  },
  {
    key: "customer_name",
    header: "Customer",
    render: (r) => r.customer_name ?? "-",
  },
  {
    key: "device_label",
    header: "Device",
    render: (r) => <span className="text-muted-foreground">{r.device_label}</span>,
  },
  {
    key: "technician_name",
    header: "Technician",
    render: (r) => r.technician_name ?? "Unassigned",
  },
  {
    key: "quote_amount",
    header: "Quote",
    render: (r) => (
      <span className="tabular-nums">
        {r.quote_amount != null ? currency(r.quote_amount) : "-"}
      </span>
    ),
  },
  {
    key: "status",
    header: "Status",
    render: (r) => <StatusBadge status={repairStatusLabel[r.status] ?? r.status} />,
  },
];

function AdminDashboard() {
  const analytics = useAnalyticsSummary();
  const repairs = useAdminRepairJobs();
  const lowStock = useAdminLowStock();

  const isLoading = analytics.isLoading || repairs.isLoading || lowStock.isLoading;
  const isError = analytics.isError || repairs.isError || lowStock.isError;
  const error = analytics.error ?? repairs.error ?? lowStock.error;

  const summary = analytics.data;
  const jobs = repairs.data ?? [];
  const lowStockRows = lowStock.data?.data ?? [];
  const activeRepairs = jobs.filter((job) => !["completed", "cancelled"].includes(job.status));
  const highPriority = activeRepairs.filter(
    (job) => job.priority === "high" || job.priority === "urgent",
  ).length;
  const outOfStock = lowStockRows.filter((item) => item.available <= 0).length;

  const retry = () => {
    void analytics.refetch();
    void repairs.refetch();
    void lowStock.refetch();
  };

  return (
    <AdminPage
      title="Operations overview"
      crumb="Dashboard"
      description="Live snapshot of revenue, repairs and inventory across TwinTech branches."
      actions={
        <Button asChild variant="outline">
          <Link to="/admin/analytics">Open analytics</Link>
        </Button>
      }
    >
      {isLoading ? (
        <div className="space-y-5">
          <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            {Array.from({ length: 4 }).map((_, i) => (
              <Skeleton key={i} className="h-28 w-full rounded-2xl" />
            ))}
          </div>
          <div className="grid gap-5 xl:grid-cols-[1.5fr_1fr]">
            <Skeleton className="h-[340px] w-full rounded-2xl" />
            <Skeleton className="h-[340px] w-full rounded-2xl" />
          </div>
          <Skeleton className="h-96 w-full rounded-2xl" />
        </div>
      ) : isError || !summary ? (
        <ErrorState
          code="500"
          title="Couldn't load the operations overview"
          detail={error instanceof Error ? error.message : undefined}
          onRetry={retry}
        />
      ) : (
        <>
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
              hint={`Avg ${currency(summary.avg_basket)} basket`}
              icon={ShoppingBag}
            />
            <StatCard
              label="Repairs in queue"
              value={String(activeRepairs.length)}
              hint={`${highPriority} high priority`}
              icon={Wrench}
              tone="warning"
            />
            <StatCard
              label="Low stock SKUs"
              value={String(lowStockRows.length)}
              hint={`${outOfStock} out of stock`}
              icon={Boxes}
              tone="danger"
            />
          </div>
          <div className="grid gap-5 xl:grid-cols-[1.5fr_1fr]">
            <ChartCard title="Revenue vs repair income" description="Monthly, USD">
              <RevenueAreaChart data={summary.monthly_series} />
            </ChartCard>
            <ChartCard title="Payment channels" description="Share of orders by method">
              <ChannelPieChart data={summary.channel_split} />
            </ChartCard>
          </div>
          <ChartCard title="Top products by units" description="Units sold, year to date">
            <BarsChart data={summary.top_products} dataKey="units" labelKey="name" />
          </ChartCard>
          <div className="space-y-3">
            <h2 className="text-sm font-semibold text-foreground">Repair queue</h2>
            <DataTable
              rows={jobs}
              columns={columns}
              searchKeys={["job_number", "customer_name", "device_label", "technician_name"]}
              filter={{
                label: "Status",
                key: "status",
                options: [
                  "received",
                  "diagnosing",
                  "awaiting_parts",
                  "in_repair",
                  "quality_check",
                  "ready",
                  "completed",
                  "cancelled",
                ],
              }}
              rowKey="id"
              pageSize={6}
              bulkActions={[]}
              recordLabel="repair jobs"
              emptyTitle="No repair jobs yet"
              emptyDescription="Repair jobs will appear here once customers book repairs."
            />
          </div>
        </>
      )}
    </AdminPage>
  );
}
