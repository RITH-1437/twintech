import { createFileRoute } from "@tanstack/react-router";
import { requireAuth } from "@/lib/auth-guards";
import { DollarSign, PackageCheck, ShoppingBag, Undo2 } from "lucide-react";
import { AdminPage } from "@/components/dash/workspace-page";
import { StatCard } from "@/components/shared/stat-card";
import { StatusBadge } from "@/components/shared/status-badge";
import { DataTable, type Column } from "@/components/shared/data-table";
import { Button } from "@/components/ui/button";
import { currency } from "@/lib/format";
import { useAdminOrders } from "@/hooks/queries/use-admin";
import { seo } from "@/lib/seo";
import type { Order } from "@/types";

export const Route = createFileRoute("/admin/orders")({
  head: seo(
    "Orders — TwinTech Admin",
    "Process, fulfil and refund customer orders with payment channel, basket size and branch context.",
  ),
  beforeLoad: () => requireAuth(),
  component: AdminOrders,
});

const columns: Column<Order>[] = [
  {
    key: "order_number",
    header: "Order",
    render: (r) => <span className="font-medium text-foreground">{r.order_number}</span>,
  },
  {
    key: "customer_name",
    header: "Customer",
    render: (r) => r.customer_name ?? "—",
  },
  {
    key: "store_name",
    header: "Branch",
    render: (r) => <span className="text-muted-foreground">{r.store_name ?? "—"}</span>,
  },
  {
    key: "grand_total",
    header: "Total",
    render: (r) => <span className="tabular-nums">{currency(r.grand_total)}</span>,
  },
  {
    key: "placed_at",
    header: "Date",
    render: (r) => (
      <span className="text-muted-foreground">
        {r.placed_at ? new Date(r.placed_at).toLocaleDateString() : "—"}
      </span>
    ),
  },
  { key: "status", header: "Status", render: (r) => <StatusBadge status={r.status} /> },
];

function AdminOrders() {
  const { data, isLoading } = useAdminOrders({ per_page: 20 });
  const rows = data?.data ?? [];

  return (
    <AdminPage
      title="Orders"
      description="All customer orders across branches."
      actions={<Button>Create order</Button>}
    >
      <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <StatCard
          label="Orders"
          value={String(data?.meta.total ?? 0)}
          hint="Total"
          icon={ShoppingBag}
        />
        <StatCard
          label="Order value"
          value={currency(rows.reduce((sum, o) => sum + o.grand_total, 0))}
          hint="This page"
          icon={DollarSign}
          tone="success"
        />
        <StatCard
          label="Awaiting fulfilment"
          value={String(rows.filter((o) => o.status === "paid").length)}
          hint="Paid on this page"
          icon={PackageCheck}
          tone="warning"
        />
        <StatCard
          label="Refunds"
          value={String(rows.filter((o) => o.status === "refunded").length)}
          hint="On this page"
          icon={Undo2}
          tone="danger"
        />
      </div>
      <DataTable
        rows={rows}
        columns={columns}
        searchKeys={["order_number", "customer_name", "store_name"]}
        filter={{
          label: "Status",
          key: "status",
          options: ["pending", "paid", "fulfilled", "refunded", "cancelled"],
        }}
        rowKey="id"
        pageSize={10}
        loading={isLoading}
        recordLabel="orders"
      />
    </AdminPage>
  );
}
