import { createFileRoute } from "@tanstack/react-router";
import { requireAuth } from "@/lib/auth-guards";
import { ClipboardList, Clock, Truck } from "lucide-react";
import { AdminPage } from "@/components/dash/workspace-page";
import { StatCard } from "@/components/shared/stat-card";
import { StatusBadge } from "@/components/shared/status-badge";
import { DataTable, type Column } from "@/components/shared/data-table";
import { Button } from "@/components/ui/button";
import { Skeleton } from "@/components/ui/skeleton";
import { ErrorState } from "@/components/shared/error-state";
import { EmptyState } from "@/components/shared/empty-state";
import { useAdminPurchaseOrders } from "@/hooks/queries/use-admin";
import { currency } from "@/lib/format";
import { seo } from "@/lib/seo";
import type { PurchaseOrder } from "@/types";

export const Route = createFileRoute("/admin/purchase-orders")({
  head: seo(
    "Purchase orders - TwinTech Admin",
    "Raise, approve and receive purchase orders with supplier ETAs and landed-cost tracking.",
  ),
  beforeLoad: () => requireAuth(),
  component: AdminPurchaseOrders,
});

const columns: Column<PurchaseOrder>[] = [
  {
    key: "po_number",
    header: "PO",
    render: (r) => <span className="font-medium text-foreground">{r.po_number}</span>,
  },
  {
    key: "supplier_name",
    header: "Supplier",
    render: (r) => r.supplier_name ?? "-",
  },
  {
    key: "total",
    header: "Total",
    render: (r) => <span className="tabular-nums">{currency(r.total)}</span>,
  },
  {
    key: "raised_at",
    header: "Raised",
    render: (r) => (
      <span className="text-muted-foreground">
        {r.raised_at ? new Date(r.raised_at).toLocaleDateString() : "-"}
      </span>
    ),
  },
  {
    key: "eta",
    header: "ETA",
    render: (r) => (r.eta ? new Date(r.eta).toLocaleDateString() : "-"),
  },
  { key: "status", header: "Status", render: (r) => <StatusBadge status={r.status} /> },
];

const OPEN_STATUSES = new Set(["pending", "approved", "processing"]);

function AdminPurchaseOrders() {
  const { data, isLoading, isError, error, refetch } = useAdminPurchaseOrders();
  const rows = data?.data ?? [];

  const openOrders = rows.filter((order) => OPEN_STATUSES.has(order.status));
  const committedValue = openOrders.reduce((total, order) => total + order.total, 0);
  const weekFromNow = Date.now() + 7 * 24 * 60 * 60 * 1000;
  const arrivingSoon = openOrders.filter((order) => {
    if (!order.eta) return false;
    const eta = new Date(order.eta).getTime();
    return eta >= Date.now() && eta <= weekFromNow;
  }).length;

  return (
    <AdminPage
      title="Purchase orders"
      description="Inbound stock commitments and receiving."
      actions={<Button>Raise PO</Button>}
    >
      {isLoading ? (
        <div className="space-y-4">
          <div className="grid gap-4 sm:grid-cols-3">
            {Array.from({ length: 3 }).map((_, i) => (
              <Skeleton key={i} className="h-28 w-full rounded-2xl" />
            ))}
          </div>
          <Skeleton className="h-96 w-full rounded-2xl" />
        </div>
      ) : isError ? (
        <ErrorState
          code="500"
          title="Couldn't load purchase orders"
          detail={error instanceof Error ? error.message : undefined}
          onRetry={() => void refetch()}
        />
      ) : rows.length === 0 ? (
        <EmptyState
          icon={ClipboardList}
          title="No purchase orders yet"
          description="Purchase orders will appear here once suppliers are committed."
        />
      ) : (
        <>
          <div className="grid gap-4 sm:grid-cols-3">
            <StatCard
              label="Open POs"
              value={String(openOrders.length)}
              hint={`${arrivingSoon} arriving this week`}
              icon={ClipboardList}
              tone="warning"
            />
            <StatCard
              label="Committed value"
              value={currency(committedValue)}
              hint="Not yet received"
              icon={Truck}
            />
            <StatCard
              label="Total POs"
              value={String(rows.length)}
              hint="Live from the purchase order API"
              icon={Clock}
              tone="success"
            />
          </div>
          <DataTable
            rows={rows}
            columns={columns}
            searchKeys={["po_number", "supplier_name", "status"]}
            filter={{
              label: "Status",
              key: "status",
              options: ["pending", "approved", "processing", "completed", "cancelled"],
            }}
            rowKey="id"
            recordLabel="purchase orders"
          />
        </>
      )}
    </AdminPage>
  );
}
