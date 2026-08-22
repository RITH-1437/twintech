import { createFileRoute } from "@tanstack/react-router";
import { requireAuth } from "@/lib/auth-guards";
import { Activity, ShieldAlert, Users } from "lucide-react";
import { AdminPage } from "@/components/dash/workspace-page";
import { StatCard } from "@/components/shared/stat-card";
import { StatusBadge } from "@/components/shared/status-badge";
import { DataTable, type Column } from "@/components/shared/data-table";
import { useAdminAuditLogs } from "@/hooks/queries/use-admin";
import { seo } from "@/lib/seo";
import type { AuditLog } from "@/types";

export const Route = createFileRoute("/admin/audit-logs")({
  head: seo(
    "Audit logs — TwinTech Admin",
    "Signed, immutable record of every staff and system action with actor, target and IP address.",
  ),
  beforeLoad: () => requireAuth(),
  component: AdminAuditLogs,
});

const columns: Column<AuditLog>[] = [
  {
    key: "at",
    header: "When",
    render: (r) => (
      <span className="tabular-nums text-muted-foreground">
        {new Date(r.at).toLocaleString(undefined, { dateStyle: "medium", timeStyle: "short" })}
      </span>
    ),
  },
  {
    key: "actor",
    header: "Actor",
    render: (r) => <span className="font-medium text-foreground">{r.actor_name ?? "System"}</span>,
  },
  { key: "action", header: "Action", render: (r) => r.action },
  {
    key: "target",
    header: "Target",
    render: (r) => (
      <span className="font-mono text-xs text-muted-foreground">
        {r.entity_type}
        {r.entity_id ? ` #${r.entity_id}` : ""}
      </span>
    ),
  },
  {
    key: "ip",
    header: "IP",
    render: (r) => <span className="font-mono text-xs text-muted-foreground">{r.ip ?? "—"}</span>,
  },
  { key: "severity", header: "Result", render: (r) => <StatusBadge status={r.severity} /> },
];

function AdminAuditLogs() {
  const { data: logs, isLoading } = useAdminAuditLogs();
  const rows = logs ?? [];
  const actors = new Set(rows.map((r) => r.actor_name ?? "System")).size;
  const failures = rows.filter((r) => r.severity === "failed").length;

  return (
    <AdminPage
      title="Audit logs"
      description="Retained 24 months · export is cryptographically signed."
    >
      <div className="grid gap-4 sm:grid-cols-3">
        <StatCard label="Events" value={String(rows.length)} hint="In view" icon={Activity} />
        <StatCard label="Unique actors" value={String(actors)} hint="Incl. system" icon={Users} />
        <StatCard
          label="Failures"
          value={String(failures)}
          hint="Severity: failed"
          icon={ShieldAlert}
          tone="danger"
        />
      </div>
      <DataTable
        rows={rows}
        columns={columns}
        searchKeys={["actor_name", "action", "entity_type", "ip"]}
        filter={{ label: "Result", key: "severity", options: ["info", "warning", "failed"] }}
        rowKey="id"
        loading={isLoading}
        recordLabel="events"
      />
    </AdminPage>
  );
}
