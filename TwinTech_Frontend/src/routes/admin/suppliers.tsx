import { createFileRoute } from "@tanstack/react-router";
import { requireAuth } from "@/lib/auth-guards";
import { Building2, Clock, Truck } from "lucide-react";
import { AdminPage } from "@/components/dash/workspace-page";
import { StatCard } from "@/components/shared/stat-card";
import { StatusBadge } from "@/components/shared/status-badge";
import { DataTable, type Column } from "@/components/shared/data-table";
import { Skeleton } from "@/components/ui/skeleton";
import { ErrorState } from "@/components/shared/error-state";
import { EmptyState } from "@/components/shared/empty-state";
import { Button } from "@/components/ui/button";
import { useAdminSuppliers } from "@/hooks/queries/use-admin";
import { currency } from "@/lib/format";
import { seo } from "@/lib/seo";
import type { Supplier } from "@/types";

export const Route = createFileRoute("/admin/suppliers")({
  head: seo(
    "Suppliers — TwinTech Admin",
    "Supplier directory with lead times, open purchase orders and annual spend per vendor.",
  ),
  beforeLoad: () => requireAuth(),
  component: AdminSuppliers,
});

const columns: Column<Supplier>[] = [
  {
    key: "name",
    header: "Supplier",
    render: (r) => <span className="font-medium text-foreground">{r.name}</span>,
  },
  { key: "category", header: "Category", render: (r) => r.category ?? "—" },
  {
    key: "contact_email",
    header: "Contact",
    render: (r) => <span className="text-muted-foreground">{r.contact_email ?? "—"}</span>,
  },
  {
    key: "lead_time_days",
    header: "Lead time",
    render: (r) => (r.lead_time_days != null ? `${r.lead_time_days} days` : "—"),
  },
  {
    key: "total_spend",
    header: "Spend",
    render: (r) => <span className="tabular-nums">{currency(r.total_spend)}</span>,
  },
  { key: "status", header: "Status", render: (r) => <StatusBadge status={r.status} /> },
];

function AdminSuppliers() {
  const { data, isLoading, isError, error, refetch } = useAdminSuppliers({ per_page: 100 });
  const rows = data?.data ?? [];

  const activeSuppliers = rows.filter((supplier) => supplier.status === "active").length;
  const leadTimes = rows
    .map((supplier) => supplier.lead_time_days)
    .filter((days): days is number => days != null);
  const avgLeadTime = leadTimes.length
    ? Math.round(leadTimes.reduce((total, days) => total + days, 0) / leadTimes.length)
    : null;
  const totalSpend = rows.reduce((total, supplier) => total + supplier.total_spend, 0);
  const categories = [
    ...new Set(rows.map((supplier) => supplier.category).filter((c): c is string => !!c)),
  ].sort();

  return (
    <AdminPage
      title="Suppliers"
      description="Vendor performance and procurement contacts."
      actions={<Button>Add supplier</Button>}
    >
      {isLoading ? (
        <div className="grid gap-4 sm:grid-cols-3">
          {Array.from({ length: 3 }).map((_, i) => (
            <Skeleton key={i} className="h-28 w-full rounded-2xl" />
          ))}
        </div>
      ) : isError ? (
        <ErrorState
          code="500"
          title="Couldn't load suppliers"
          detail={error instanceof Error ? error.message : undefined}
          onRetry={() => void refetch()}
        />
      ) : (
        <>
          <div className="grid gap-4 sm:grid-cols-3">
            <StatCard
              label="Active suppliers"
              value={String(activeSuppliers)}
              hint={`Of ${data?.meta.total ?? rows.length} registered`}
              icon={Building2}
              tone="success"
            />
            <StatCard
              label="Avg lead time"
              value={avgLeadTime != null ? `${avgLeadTime} days` : "—"}
              hint="Across live suppliers"
              icon={Clock}
            />
            <StatCard
              label="Annual spend"
              value={currency(totalSpend)}
              hint="Year to date"
              icon={Truck}
            />
          </div>
          {rows.length === 0 ? (
            <EmptyState
              icon={Building2}
              title="No suppliers yet"
              description="Suppliers will appear here once vendor records are added."
            />
          ) : (
            <DataTable
              rows={rows}
              columns={columns}
              searchKeys={["name", "category", "contact_email", "status"]}
              filter={
                categories.length > 0
                  ? { label: "Category", key: "category", options: categories }
                  : undefined
              }
              rowKey="id"
              recordLabel="suppliers"
            />
          )}
        </>
      )}
    </AdminPage>
  );
}
