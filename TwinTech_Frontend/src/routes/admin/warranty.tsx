import { createFileRoute } from "@tanstack/react-router";
import { requireAuth } from "@/lib/auth-guards";
import { ShieldAlert, ShieldCheck, Timer } from "lucide-react";
import { AdminPage } from "@/components/dash/workspace-page";
import { StatCard } from "@/components/shared/stat-card";
import { StatusBadge } from "@/components/shared/status-badge";
import { DataTable, type Column } from "@/components/shared/data-table";
import { Button } from "@/components/ui/button";
import { useAdminWarrantyClaims } from "@/hooks/queries/use-admin";
import { seo } from "@/lib/seo";
import type { WarrantyClaim } from "@/types";

export const Route = createFileRoute("/admin/warranty")({
  head: seo(
    "Warranty claims — TwinTech Admin",
    "Serial-level warranty claim queue with coverage windows, approval status and resolution times.",
  ),
  beforeLoad: () => requireAuth(),
  component: AdminWarranty,
});

const columns: Column<WarrantyClaim>[] = [
  {
    key: "claim_code",
    header: "Claim",
    render: (r) => <span className="font-medium text-foreground">{r.claim_code}</span>,
  },
  {
    key: "customer_name",
    header: "Customer",
    render: (r) => r.customer_name ?? "—",
  },
  {
    key: "warranty_device_label",
    header: "Device",
    render: (r) => <span className="text-muted-foreground">{r.warranty_device_label}</span>,
  },
  {
    key: "repair_job_number",
    header: "Repair job",
    render: (r) => (
      <span className="font-mono text-xs text-muted-foreground">{r.repair_job_number ?? "—"}</span>
    ),
  },
  {
    key: "opened_at",
    header: "Opened",
    render: (r) => (
      <span className="text-muted-foreground">
        {r.opened_at ? new Date(r.opened_at).toLocaleDateString() : "—"}
      </span>
    ),
  },
  { key: "status", header: "Status", render: (r) => <StatusBadge status={r.status} /> },
];

function AdminWarranty() {
  const { data: claims, isLoading } = useAdminWarrantyClaims();
  const rows = claims ?? [];

  return (
    <AdminPage
      title="Warranty claims"
      description="Claims raised against serial-tracked units."
      actions={<Button>New claim</Button>}
    >
      <div className="grid gap-4 sm:grid-cols-3">
        <StatCard
          label="Open claims"
          value={String(
            rows.filter((c) => ["open", "pending", "processing"].includes(c.status)).length,
          )}
          hint="Needs attention"
          icon={ShieldAlert}
          tone="warning"
        />
        <StatCard
          label="Approved"
          value={String(rows.filter((c) => c.status === "approved").length)}
          hint="All time"
          icon={ShieldCheck}
          tone="success"
        />
        <StatCard
          label="Rejected"
          value={String(rows.filter((c) => c.status === "rejected").length)}
          hint="All time"
          icon={Timer}
        />
      </div>
      <DataTable
        rows={rows}
        columns={columns}
        searchKeys={["claim_code", "customer_name", "warranty_device_label", "repair_job_number"]}
        filter={{
          label: "Status",
          key: "status",
          options: ["open", "pending", "approved", "rejected", "closed"],
        }}
        rowKey="id"
        pageSize={10}
        loading={isLoading}
        recordLabel="claims"
      />
    </AdminPage>
  );
}
