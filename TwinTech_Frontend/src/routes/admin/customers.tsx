import { createFileRoute } from "@tanstack/react-router";
import { requireAuth } from "@/lib/auth-guards";
import { HeartHandshake, UserPlus, Users } from "lucide-react";
import { AdminPage } from "@/components/dash/workspace-page";
import { StatCard } from "@/components/shared/stat-card";
import { DataTable, type Column } from "@/components/shared/data-table";
import { Badge } from "@/components/ui/badge";
import { Button } from "@/components/ui/button";
import { currency } from "@/lib/format";
import { useAdminCustomers } from "@/hooks/queries/use-admin";
import { seo } from "@/lib/seo";
import type { Customer } from "@/types";

export const Route = createFileRoute("/admin/customers")({
  head: seo(
    "Customers — TwinTech Admin",
    "Customer directory with tiers, lifetime spend, order counts and service history in one record.",
  ),
  beforeLoad: () => requireAuth(),
  component: AdminCustomers,
});

const columns: Column<Customer>[] = [
  {
    key: "profile",
    header: "Customer",
    render: (r) => (
      <span className="font-medium text-foreground">{r.profile?.full_name ?? r.customer_code}</span>
    ),
  },
  {
    key: "email",
    header: "Email",
    render: (r) => <span className="text-muted-foreground">{r.profile?.email ?? "—"}</span>,
  },
  {
    key: "tier",
    header: "Tier",
    render: (r) => <Badge variant="soft">{r.tier}</Badge>,
  },
  {
    key: "orders_count",
    header: "Orders",
    render: (r) => <span className="tabular-nums">{r.orders_count}</span>,
  },
  {
    key: "lifetime_spend",
    header: "Lifetime spend",
    render: (r) => <span className="tabular-nums">{currency(r.lifetime_spend)}</span>,
  },
  {
    key: "joined_at",
    header: "Since",
    render: (r) => (
      <span className="text-muted-foreground">
        {r.joined_at ? new Date(r.joined_at).getFullYear() : "—"}
      </span>
    ),
  },
];

function AdminCustomers() {
  const { data, isLoading } = useAdminCustomers({ per_page: 20 });
  const rows = data?.data ?? [];

  return (
    <AdminPage
      title="Customers"
      description="Retail, business and enterprise accounts."
      actions={<Button>Add customer</Button>}
    >
      <div className="grid gap-4 sm:grid-cols-3">
        <StatCard
          label="Total customers"
          value={String(data?.meta.total ?? 0)}
          hint="All time"
          icon={Users}
        />
        <StatCard
          label="Business & enterprise"
          value={String(rows.filter((c) => c.tier !== "retail").length)}
          hint="On this page"
          icon={HeartHandshake}
          tone="success"
        />
        <StatCard
          label="Retail"
          value={String(rows.filter((c) => c.tier === "retail").length)}
          hint="On this page"
          icon={UserPlus}
        />
      </div>
      <DataTable
        rows={rows}
        columns={columns}
        searchKeys={["customer_code", "company"]}
        filter={{ label: "Tier", key: "tier", options: ["retail", "business", "enterprise"] }}
        rowKey="id"
        pageSize={10}
        loading={isLoading}
        recordLabel="customers"
      />
    </AdminPage>
  );
}
