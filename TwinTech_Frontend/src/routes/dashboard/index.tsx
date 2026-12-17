import { createFileRoute, Link } from "@tanstack/react-router";
import { requireAuth } from "@/lib/auth-guards";
import { CreditCard, FileText, ShoppingBag, Wrench } from "lucide-react";
import { DashShell } from "@/components/dash/dash-shell";
import { customerNav } from "@/components/dash/nav-config";
import { PageHeader } from "@/components/shared/page-header";
import { StatCard } from "@/components/shared/stat-card";
import { StatusBadge } from "@/components/shared/status-badge";
import { ChartCard, TrendLineChart } from "@/components/shared/charts";
import { RepairTimeline } from "@/components/shared/repair-timeline";
import { DataTable, type Column } from "@/components/shared/data-table";
import { Button } from "@/components/ui/button";
import { Skeleton } from "@/components/ui/skeleton";
import { ErrorState } from "@/components/shared/error-state";
import { useAuth } from "@/lib/auth/auth-context";
import { useMyOrders } from "@/hooks/queries/use-cart";
import { useMyRepairJobs } from "@/hooks/queries/use-repairs";
import { useMyInvoices } from "@/hooks/queries/use-customer";
import { currency, orderStatusLabel, repairStatusLabel } from "@/lib/format";
import { seo } from "@/lib/seo";
import type { Order } from "@/types";

export const Route = createFileRoute("/dashboard/")({
  head: seo(
    "Customer dashboard - TwinTech",
    "Track your TwinTech orders, active repair jobs, warranties and payment history in one place.",
  ),
  beforeLoad: () => requireAuth(),
  component: CustomerDashboard,
});

const columns: Column<Order>[] = [
  {
    key: "order_number",
    header: "Order",
    render: (r) => <span className="font-medium text-foreground">{r.order_number}</span>,
  },
  {
    key: "placed_at",
    header: "Placed",
    render: (r) => (
      <span className="text-muted-foreground">
        {r.placed_at ? new Date(r.placed_at).toLocaleDateString() : "—"}
      </span>
    ),
  },
  {
    key: "grand_total",
    header: "Total",
    render: (r) => <span className="tabular-nums">{currency(r.grand_total)}</span>,
  },
  {
    key: "status",
    header: "Status",
    render: (r) => <StatusBadge status={orderStatusLabel[r.status] ?? r.status} />,
  },
];

function monthlySpend(orders: Order[]) {
  const now = new Date();
  const buckets = Array.from({ length: 6 }, (_, i) => {
    const d = new Date(now.getFullYear(), now.getMonth() - (5 - i), 1);
    return {
      key: `${d.getFullYear()}-${d.getMonth()}`,
      month: d.toLocaleString("en-US", { month: "short" }),
      orders: 0,
    };
  });
  const byKey = new Map(buckets.map((b) => [b.key, b]));

  for (const order of orders) {
    if (order.status !== "paid" && order.status !== "fulfilled") continue;
    const raw = order.placed_at ?? order.created_at;
    if (!raw) continue;
    const d = new Date(raw);
    const bucket = byKey.get(`${d.getFullYear()}-${d.getMonth()}`);
    if (bucket) bucket.orders += order.grand_total;
  }

  return buckets.map(({ month, orders: total }) => ({ month, orders: Math.round(total) }));
}

function CustomerDashboard() {
  const { user, profile } = useAuth();
  const ordersQuery = useMyOrders();
  const repairsQuery = useMyRepairJobs();
  const invoicesQuery = useMyInvoices();

  const orders = ordersQuery.data ?? [];
  const repairs = repairsQuery.data ?? [];
  const invoices = invoicesQuery.data ?? [];

  const isLoading = ordersQuery.isLoading || repairsQuery.isLoading || invoicesQuery.isLoading;
  const isError = ordersQuery.isError || repairsQuery.isError || invoicesQuery.isError;
  const error = ordersQuery.error ?? repairsQuery.error ?? invoicesQuery.error;

  const openOrders = orders.filter((o) => o.status === "pending" || o.status === "paid");
  const activeRepairs = repairs.filter((j) => j.status !== "completed" && j.status !== "cancelled");
  const lifetimeSpend = orders
    .filter((o) => o.status === "paid" || o.status === "fulfilled")
    .reduce((sum, o) => sum + o.grand_total, 0);
  const openInvoices = invoices.filter(
    (i) => !["paid", "void", "cancelled"].includes(i.status.toLowerCase()),
  );
  const openInvoiceTotal = openInvoices.reduce((sum, i) => sum + i.amount, 0);
  const readyForPickup = activeRepairs.filter((j) => j.status === "ready").length;
  const awaitingApproval = activeRepairs.filter(
    (j) => j.quote_amount != null && !j.quote_approved_at,
  ).length;

  const timelineJob =
    activeRepairs.find((j) => j.timeline && j.timeline.length > 0) ??
    activeRepairs[0] ??
    repairs[0];
  const timelineSteps = (timelineJob?.timeline ?? []).map((e) => ({
    label: e.label,
    at: e.at ? new Date(e.at).toLocaleString() : "",
    note: e.note ?? "",
    done: true,
  }));

  const firstName = (profile?.full_name ?? user?.name ?? "there").split(" ")[0];

  const retry = () => {
    void ordersQuery.refetch();
    void repairsQuery.refetch();
    void invoicesQuery.refetch();
  };

  return (
    <DashShell groups={customerNav} workspace="Customer portal" breadcrumb={["TwinTech", "Dashboard"]}>
      <PageHeader
        title={`Welcome back, ${firstName}`}
        description="Live snapshot of your orders, repairs and invoices."
        actions={
          <>
            <Button variant="outline" asChild>
              <Link to="/dashboard/repairs">View repairs</Link>
            </Button>
            <Button asChild>
              <Link to="/repairs">Book a repair</Link>
            </Button>
          </>
        }
      />
      {isLoading ? (
        <div className="space-y-5">
          <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            {Array.from({ length: 4 }).map((_, i) => (
              <Skeleton key={i} className="h-28 w-full rounded-2xl" />
            ))}
          </div>
          <div className="grid gap-5 lg:grid-cols-[1.4fr_1fr]">
            <Skeleton className="h-[340px] w-full rounded-2xl" />
            <Skeleton className="h-[340px] w-full rounded-2xl" />
          </div>
          <Skeleton className="h-80 w-full rounded-2xl" />
        </div>
      ) : isError ? (
        <ErrorState
          code="500"
          title="Couldn't load your dashboard"
          detail={error instanceof Error ? error.message : undefined}
          onRetry={retry}
        />
      ) : (
        <>
          <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <StatCard
              label="Open orders"
              value={String(openOrders.length)}
              hint={`${orders.length} placed lifetime`}
              icon={ShoppingBag}
            />
            <StatCard
              label="Active repairs"
              value={String(activeRepairs.length)}
              hint={
                readyForPickup > 0
                  ? `${readyForPickup} ready for pickup`
                  : awaitingApproval > 0
                    ? `${awaitingApproval} awaiting approval`
                    : "All up to date"
              }
              icon={Wrench}
              tone="warning"
            />
            <StatCard
              label="Lifetime spend"
              value={currency(lifetimeSpend)}
              hint={`${orders.filter((o) => o.status === "fulfilled").length} fulfilled orders`}
              icon={CreditCard}
              tone="success"
            />
            <StatCard
              label="Open invoices"
              value={String(openInvoices.length)}
              hint={openInvoices.length > 0 ? `${currency(openInvoiceTotal)} due` : "Nothing due"}
              icon={FileText}
              tone="danger"
            />
          </div>
          <div className="grid gap-5 lg:grid-cols-[1.4fr_1fr]">
            <ChartCard title="Your spend" description="Monthly order total, last 6 months">
              <TrendLineChart data={monthlySpend(orders)} dataKey="orders" />
            </ChartCard>
            <div className="surface-panel p-5">
              <h3 className="text-sm font-semibold text-foreground">
                {timelineJob
                  ? `${timelineJob.job_number} · ${timelineJob.device_label}`
                  : "Repair status"}
              </h3>
              <p className="mt-1 mb-5 text-xs text-muted-foreground">
                {timelineJob
                  ? `${repairStatusLabel[timelineJob.status] ?? timelineJob.status} · ${
                      timelineJob.technician_name ?? "Unassigned"
                    }`
                  : "Book a repair to see live progress here."}
              </p>
              {timelineSteps.length > 0 ? (
                <RepairTimeline steps={timelineSteps} />
              ) : (
                <p className="text-sm text-muted-foreground">
                  {timelineJob
                    ? "No timeline events published yet."
                    : "No active repair jobs right now."}
                </p>
              )}
            </div>
          </div>
          <div className="space-y-3">
            <h2 className="text-sm font-semibold text-foreground">Recent orders</h2>
            <DataTable
              rows={orders}
              columns={columns}
              searchKeys={["order_number", "status"]}
              filter={{
                label: "Status",
                key: "status",
                options: ["pending", "paid", "fulfilled", "refunded", "cancelled"],
              }}
              rowKey="id"
              pageSize={5}
              emptyTitle="No orders yet"
              emptyDescription="Orders you place will appear here with live status."
            />
          </div>
        </>
      )}
    </DashShell>
  );
}
