import { createFileRoute } from "@tanstack/react-router";
import { requireAuth } from "@/lib/auth-guards";
import { ShieldCheck } from "lucide-react";
import { CustomerPage } from "@/components/dash/workspace-page";
import { StatCard } from "@/components/shared/stat-card";
import { StatusBadge } from "@/components/shared/status-badge";
import { DataTable, type Column } from "@/components/shared/data-table";
import { Button } from "@/components/ui/button";
import { useMyWarranties } from "@/hooks/queries/use-customer";
import { seo } from "@/lib/seo";
import type { Warranty } from "@/types";

export const Route = createFileRoute("/dashboard/warranty")({
  head: seo(
    "Warranty coverage — TwinTech",
    "Every TwinTech device you own with serial-level warranty windows, claim history and one-click claim filing.",
  ),
  beforeLoad: () => requireAuth(),
  component: CustomerWarrantyPage,
});

const columns: Column<Warranty>[] = [
  {
    key: "device_label",
    header: "Device",
    render: (r) => <span className="font-medium text-foreground">{r.device_label}</span>,
  },
  {
    key: "serial",
    header: "Serial",
    render: (r) => (
      <span className="font-mono text-xs text-muted-foreground">{r.serial ?? "—"}</span>
    ),
  },
  {
    key: "purchased_at",
    header: "Purchased",
    render: (r) => (
      <span className="text-muted-foreground">
        {r.purchased_at ? new Date(r.purchased_at).toLocaleDateString() : "—"}
      </span>
    ),
  },
  {
    key: "covered_until",
    header: "Coverage until",
    render: (r) => (
      <span className="text-muted-foreground">
        {r.covered_until ? new Date(r.covered_until).toLocaleDateString() : "—"}
      </span>
    ),
  },
  {
    key: "status",
    header: "Status",
    render: (r) => (
      <StatusBadge status={r.is_expired ? "Expired" : r.is_active ? "Active" : r.status} />
    ),
  },
];

function CustomerWarrantyPage() {
  const { data: warranties, isLoading } = useMyWarranties();
  const rows = warranties ?? [];

  return (
    <CustomerPage
      title="Warranty"
      description="Serial-level coverage across every device you bought from TwinTech."
      actions={<Button>File a claim</Button>}
    >
      <div className="grid gap-4 sm:grid-cols-3">
        <StatCard
          label="Devices covered"
          value={String(rows.filter((w) => w.is_active && !w.is_expired).length)}
          hint="Active coverage"
          icon={ShieldCheck}
          tone="success"
        />
        <StatCard
          label="Expiring soon"
          value={String(
            rows.filter((w) => {
              if (!w.covered_until || w.is_expired) return false;
              const days = (new Date(w.covered_until).getTime() - Date.now()) / 86400000;
              return days <= 90;
            }).length,
          )}
          hint="Next 90 days"
          icon={ShieldCheck}
        />
        <StatCard
          label="Expired"
          value={String(rows.filter((w) => w.is_expired).length)}
          hint="Renew available"
          icon={ShieldCheck}
          tone="warning"
        />
      </div>
      <DataTable
        rows={rows}
        columns={columns}
        searchKeys={["device_label", "serial", "product_name"]}
        rowKey="id"
        pageSize={10}
        loading={isLoading}
        recordLabel="warranties"
      />
    </CustomerPage>
  );
}
