import { createFileRoute, Link } from "@tanstack/react-router";
import { requireAuth } from "@/lib/auth-guards";
import { AlertTriangle, Boxes, PackageSearch, Warehouse } from "lucide-react";
import { AdminPage } from "@/components/dash/workspace-page";
import { StatCard } from "@/components/shared/stat-card";
import { StatusBadge } from "@/components/shared/status-badge";
import { BarsChart, ChartCard } from "@/components/shared/charts";
import { DataTable, type Column } from "@/components/shared/data-table";
import { Button } from "@/components/ui/button";
import { currency } from "@/lib/format";
import { useAdminInventory } from "@/hooks/queries/use-admin";
import { seo } from "@/lib/seo";
import type { InventoryItem } from "@/types";

export const Route = createFileRoute("/admin/inventory/")({
  head: seo(
    "Inventory — TwinTech Admin",
    "Stock levels, serial counts and valuation across every TwinTech warehouse and branch.",
  ),
  beforeLoad: () => requireAuth(),
  component: AdminInventory,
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
    render: (r) => <span className="tabular-nums">{r.on_hand}</span>,
  },
  {
    key: "available",
    header: "Available",
    render: (r) => <span className="tabular-nums text-muted-foreground">{r.available}</span>,
  },
  {
    key: "reorder_point",
    header: "Reorder at",
    render: (r) => <span className="tabular-nums text-muted-foreground">{r.reorder_point}</span>,
  },
  {
    key: "unit_cost",
    header: "Unit cost",
    render: (r) => (
      <span className="tabular-nums">{r.unit_cost !== null ? currency(r.unit_cost) : "—"}</span>
    ),
  },
  {
    key: "is_low_stock",
    header: "Status",
    render: (r) => <StatusBadge status={r.is_low_stock ? "Low" : "Healthy"} />,
  },
];

function AdminInventory() {
  const { data, isLoading } = useAdminInventory({ per_page: 20 });
  const rows = data?.data ?? [];

  return (
    <AdminPage
      title="Stock & warehouse"
      crumb="Inventory"
      description="Serial-tracked units across all locations."
      actions={
        <div className="flex gap-2">
          <Button asChild variant="outline">
            <Link to="/admin/inventory/low-stock">Low stock</Link>
          </Button>
          <Button>Stock adjustment</Button>
        </div>
      }
    >
      <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <StatCard
          label="Stock value"
          value={currency(rows.reduce((sum, i) => sum + (i.unit_cost ?? 0) * i.on_hand, 0))}
          hint="At cost"
          icon={Boxes}
          tone="success"
        />
        <StatCard
          label="Units on hand"
          value={String(rows.reduce((sum, i) => sum + i.on_hand, 0))}
          hint="This page"
          icon={Warehouse}
        />
        <StatCard
          label="Below reorder"
          value={String(rows.filter((i) => i.is_low_stock).length)}
          hint="Action needed"
          icon={AlertTriangle}
          tone="warning"
        />
        <StatCard
          label="Out of stock"
          value={String(rows.filter((i) => i.available <= 0).length)}
          hint="On this page"
          icon={PackageSearch}
          tone="danger"
        />
      </div>
      <div className="grid gap-5 xl:grid-cols-[1fr_380px] xl:items-start">
        <DataTable
          rows={rows}
          columns={columns}
          searchKeys={["product_name", "product_sku", "warehouse_name"]}
          filter={{ label: "Status", key: "is_low_stock", options: ["true", "false"] }}
          rowKey="id"
          pageSize={10}
          loading={isLoading}
          recordLabel="items"
        />
        <ChartCard title="Stock by item" description="Units on hand">
          <BarsChart data={rows} dataKey="on_hand" labelKey="product_sku" />
        </ChartCard>
      </div>
    </AdminPage>
  );
}
