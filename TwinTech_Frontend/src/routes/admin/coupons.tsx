import { createFileRoute } from "@tanstack/react-router";
import { requireAuth } from "@/lib/auth-guards";
import { BadgePercent, Ticket, TrendingUp } from "lucide-react";
import { AdminPage } from "@/components/dash/workspace-page";
import { StatCard } from "@/components/shared/stat-card";
import { StatusBadge } from "@/components/shared/status-badge";
import { DataTable, type Column } from "@/components/shared/data-table";
import { Button } from "@/components/ui/button";
import { Progress } from "@/components/ui/progress";
import { useAdminCoupons } from "@/hooks/queries/use-admin";
import { currency } from "@/lib/format";
import { seo } from "@/lib/seo";
import type { Coupon } from "@/types";

export const Route = createFileRoute("/admin/coupons")({
  head: seo(
    "Coupons — TwinTech Admin",
    "Create and monitor discount codes with redemption caps, expiry dates and live usage tracking.",
  ),
  beforeLoad: () => requireAuth(),
  component: AdminCoupons,
});

const columns: Column<Coupon>[] = [
  {
    key: "code",
    header: "Code",
    render: (r) => <span className="font-mono text-xs font-semibold text-foreground">{r.code}</span>,
  },
  {
    key: "discount_type",
    header: "Type",
    render: (r) => (
      <span className="text-muted-foreground">
        {r.discount_type === "percent" ? "Percentage" : "Fixed amount"}
      </span>
    ),
  },
  {
    key: "value",
    header: "Value",
    render: (r) => (r.discount_type === "percent" ? `${r.value}%` : currency(r.value)),
  },
  {
    key: "used_count",
    header: "Redemptions",
    render: (r) => {
      const cap = r.usage_cap ?? 0;
      const progress = cap > 0 ? Math.min(100, (r.used_count / cap) * 100) : 0;

      return (
        <div className="min-w-28">
          <p className="text-xs tabular-nums text-muted-foreground">
            {r.used_count}
            {r.usage_cap ? ` / ${r.usage_cap}` : ""}
          </p>
          {r.usage_cap ? <Progress value={progress} className="mt-1.5 h-1.5" /> : null}
        </div>
      );
    },
  },
  {
    key: "expires_at",
    header: "Expires",
    render: (r) => (
      <span className="text-muted-foreground">
        {r.expires_at ? new Date(r.expires_at).toLocaleDateString() : "Never"}
      </span>
    ),
  },
  { key: "status", header: "Status", render: (r) => <StatusBadge status={r.status} /> },
];

function AdminCoupons() {
  const { data = [], isLoading } = useAdminCoupons();

  const activeCodes = data.filter((coupon) => coupon.status === "active").length;
  const redemptions = data.reduce((total, coupon) => total + coupon.used_count, 0);
  const soon = Date.now() + 30 * 24 * 60 * 60 * 1000;
  const expiringSoon = data.filter(
    (coupon) =>
      coupon.expires_at &&
      new Date(coupon.expires_at).getTime() > Date.now() &&
      new Date(coupon.expires_at).getTime() <= soon,
  ).length;

  return (
    <AdminPage
      title="Coupons"
      description="Promotions applied at checkout and in-store."
      actions={<Button>New coupon</Button>}
    >
      <div className="grid gap-4 sm:grid-cols-3">
        <StatCard
          label="Active codes"
          value={String(activeCodes)}
          hint={`${expiringSoon} expiring soon`}
          icon={Ticket}
          tone="success"
        />
        <StatCard
          label="Redemptions"
          value={String(redemptions)}
          hint="All time"
          icon={BadgePercent}
        />
        <StatCard
          label="Codes tracked"
          value={String(data.length)}
          hint="Live from the coupon API"
          icon={TrendingUp}
          tone="warning"
        />
      </div>
      <DataTable
        rows={data}
        columns={columns}
        searchKeys={["code", "discount_type", "status"]}
        filter={{ label: "Status", key: "status", options: ["active", "expired", "inactive"] }}
        rowKey="id"
        loading={isLoading}
        recordLabel="coupons"
      />
    </AdminPage>
  );
}
