import { createFileRoute, Link } from "@tanstack/react-router";
import { requireAuth } from "@/lib/auth-guards";
import { AlertTriangle, PackageSearch, Truck } from "lucide-react";
import { AdminPage } from "@/components/dash/workspace-page";
import { StatCard } from "@/components/shared/stat-card";
import { StatusBadge } from "@/components/shared/status-badge";
import { DataTable, type Column } from "@/components/shared/data-table";
import { Button } from "@/components/ui/button";
import { currency } from "@/lib/format";
import { useAdminLowStock } from "@/hooks/queries/use-admin";
import { seo } from "@/lib/seo";
import type { InventoryItem } from "@/types";

export const Route = createFileRoute("/admin/inventory/low-stock")({
  head: seo(
    "Low stock — TwinTech Admin",
    "Items at or below their reorder point, ranked by urgency, with one-click purchase order drafting.",
  ),
  beforeLoad: () => requireAuth(),
  component: LowStock,
});

const columns: Column<InventoryItem>[] = [
  {
    key: "product_name",
    header: "Item",
    render: (r) => <span className="font-medium text-foreground">{r.product_name}</span>,
  },
  {
    key: "product_sku",
    header: "SKU",
    render: (r) => (
      <span className="font-mono text-xs text-muted-foreground">{r.product_sku ?? "—"}</span>
    ),
  },
  { key: "warehouse_name", header: "Location", render: (r) => r.warehouse_name },
  {
    key: "on_hand",
    header: "On hand",
    render: (r) => <span className="tabular-nums font-medium text-destructive">{r.on_hand}</span>,
  },
  {
    key: "reorder_point",
    header: "Reorder at",
    render: (r) => <span className="tabular-nums text-muted-foreground">{r.reorder_point}</span>,
  },
  {
    key: "available",
    header: "Shortfall",
    render: (r) => (
      <span className="tabular-nums">{Math.max(0, r.reorder_point - r.available)}</span>
    ),
  },
  {
    key: "is_low_stock",
    header: "Status",
    render: (r) => <StatusBadge status={r.is_low_stock ? "Low" : "Healthy"} />,
  },
  {
    key: "action",
    header: "",
    render: () => (
      <Button size="sm" variant="ghost">
        Draft PO
      </Button>
    ),
  },
];

function LowStock() {
  const { data, isLoading } = useAdminLowStock();
  const rows = data?.data ?? [];

  return (
    <AdminPage
      title="Low stock"
      description="Items at or under their reorder threshold."
      actions={
        <Button asChild variant="outline">
          <Link to="/admin/inventory">All inventory</Link>
        </Button>
      }
    >
      <div className="grid gap-4 sm:grid-cols-3">
        <StatCard
          label="Items flagged"
          value={String(rows.length)}
          hint="At or below reorder"
          icon={AlertTriangle}
          tone="warning"
        />
        <StatCard
          label="Out of stock"
          value={String(rows.filter((i) => i.available <= 0).length)}
          hint="Lost sales risk"
          icon={PackageSearch}
          tone="danger"
        />
        <StatCard
          label="Suggested spend"
          value={currency(
            rows.reduce(
              (sum, i) => sum + Math.max(0, i.reorder_point - i.available) * (i.unit_cost ?? 0),
              0,
            ),
          )}
          hint="To restore cover"
          icon={Truck}
        />
      </div>
      <DataTable
        rows={rows}
        columns={columns}
        searchKeys={["product_name", "product_sku"]}
        rowKey="id"
        pageSize={10}
        loading={isLoading}
        recordLabel="items"
      />
    </AdminPage>
  );
}
