import { createFileRoute, Link } from "@tanstack/react-router";
import { requireAuth } from "@/lib/auth-guards";
import { Package, ShoppingBag, Truck, Wallet } from "lucide-react";
import { CustomerPage } from "@/components/dash/workspace-page";
import { StatCard } from "@/components/shared/stat-card";
import { StatusBadge } from "@/components/shared/status-badge";
import { DataTable, type Column } from "@/components/shared/data-table";
import { Button } from "@/components/ui/button";
import { Skeleton } from "@/components/ui/skeleton";
import { useMyOrders } from "@/hooks/queries/use-cart";
import { currency } from "@/lib/format";
import { seo } from "@/lib/seo";
import type { Order } from "@/types";

export const Route = createFileRoute("/dashboard/orders")({
  head: seo(
    "My orders — TwinTech",
    "Track every TwinTech order: fulfilment status, payment method, delivery estimate and invoices in one place.",
  ),
  beforeLoad: () => requireAuth(),
  component: CustomerOrders,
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
    key: "shipping_address",
    header: "Delivery",
    render: (r) => (
      <span className="text-muted-foreground">{r.shipping_address ?? "Store pickup"}</span>
    ),
  },
  { key: "status", header: "Status", render: (r) => <StatusBadge status={r.status} /> },
];

function CustomerOrders() {
  const { data: orders, isLoading } = useMyOrders();

  return (
    <CustomerPage
      title="My orders"
      crumb="My orders"
      description="Purchases across store pickup and delivery."
      actions={
        <Button asChild variant="outline">
          <Link to="/products">Continue shopping</Link>
        </Button>
      }
    >
      <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <StatCard
          label="Orders placed"
          value={String(orders?.length ?? 0)}
          hint="Lifetime"
          icon={ShoppingBag}
        />
        <StatCard
          label="Lifetime spend"
          value={currency((orders ?? []).reduce((s, o) => s + o.grand_total, 0))}
          hint="All time"
          icon={Wallet}
          tone="success"
        />
        <StatCard
          label="In transit"
          value={String((orders ?? []).filter((o) => o.status === "paid").length)}
          hint="Paid & awaiting fulfilment"
          icon={Truck}
          tone="warning"
        />
        <StatCard
          label="Fulfilled"
          value={String((orders ?? []).filter((o) => o.status === "fulfilled").length)}
          hint="Delivered"
          icon={Package}
        />
      </div>
      {isLoading ? (
        <div className="space-y-3">
          {Array.from({ length: 4 }).map((_, i) => (
            <Skeleton key={i} className="h-14 w-full rounded-xl" />
          ))}
        </div>
      ) : (
        <DataTable
          rows={orders ?? []}
          columns={columns}
          searchKeys={["order_number", "status"]}
          filter={{
            label: "Status",
            key: "status",
            options: ["pending", "paid", "fulfilled", "refunded", "cancelled"],
          }}
          rowKey="id"
        />
      )}
    </CustomerPage>
  );
}
