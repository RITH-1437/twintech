import { createFileRoute } from "@tanstack/react-router";
import { requireAuth } from "@/lib/auth-guards";
import { DashShell } from "@/components/dash/dash-shell";
import { customerNav } from "@/components/dash/nav-config";
import { PageHeader } from "@/components/shared/page-header";
import { StatusBadge } from "@/components/shared/status-badge";
import { RepairTimeline } from "@/components/shared/repair-timeline";
import { DataTable, type Column } from "@/components/shared/data-table";
import { Skeleton } from "@/components/ui/skeleton";
import { useMyRepairJobs } from "@/hooks/queries/use-repairs";
import { currency } from "@/lib/format";
import { seo } from "@/lib/seo";
import type { RepairJob } from "@/types";

export const Route = createFileRoute("/dashboard/repairs")({
  head: seo(
    "My repair requests — TwinTech",
    "Follow every TwinTech repair job: diagnostics, quotes, parts status and handover, timestamped end to end.",
  ),
  beforeLoad: () => requireAuth(),
  component: CustomerRepairs,
});

const columns: Column<RepairJob>[] = [
  {
    key: "job_number",
    header: "Job",
    render: (r) => <span className="font-medium text-foreground">{r.job_number}</span>,
  },
  { key: "device_label", header: "Device", render: (r) => r.device_label },
  {
    key: "issue",
    header: "Issue",
    render: (r) => <span className="text-muted-foreground">{r.issue}</span>,
  },
  {
    key: "quote_amount",
    header: "Quote",
    render: (r) => (
      <span className="tabular-nums">
        {r.quote_amount !== null ? currency(r.quote_amount) : "—"}
      </span>
    ),
  },
  {
    key: "due_at",
    header: "Due",
    render: (r) => (
      <span className="text-muted-foreground">
        {r.due_at ? new Date(r.due_at).toLocaleDateString() : "—"}
      </span>
    ),
  },
  { key: "status", header: "Status", render: (r) => <StatusBadge status={r.status} /> },
];

function CustomerRepairs() {
  const { data: jobs, isLoading } = useMyRepairJobs();
  const activeJob = (jobs ?? []).find((j) => j.timeline && j.timeline.length > 0) ?? jobs?.[0];

  const timelineSteps = (activeJob?.timeline ?? []).map((e) => ({
    label: e.label,
    at: e.at ? new Date(e.at).toLocaleString() : "",
    note: e.note ?? "",
    done: true,
  }));

  return (
    <DashShell
      groups={customerNav}
      workspace="Customer portal"
      breadcrumb={["TwinTech", "Dashboard", "Repair requests"]}
    >
      <PageHeader
        title="Repair requests"
        description="Every job you've booked, with live status."
      />
      <div className="grid gap-5 lg:grid-cols-[1fr_360px] lg:items-start">
        {isLoading ? (
          <div className="space-y-3">
            {Array.from({ length: 4 }).map((_, i) => (
              <Skeleton key={i} className="h-14 w-full rounded-xl" />
            ))}
          </div>
        ) : (
          <DataTable
            rows={jobs ?? []}
            columns={columns}
            searchKeys={["job_number", "device_label", "issue"]}
            filter={{
              label: "Status",
              key: "status",
              options: [
                "received",
                "diagnosing",
                "awaiting_parts",
                "in_repair",
                "quality_check",
                "ready",
                "completed",
                "cancelled",
              ],
            }}
            rowKey="id"
          />
        )}
        {activeJob && (
          <div className="surface-panel p-5">
            <h2 className="text-sm font-semibold text-foreground">
              {activeJob.job_number} timeline
            </h2>
            <p className="mt-1 mb-5 text-xs text-muted-foreground">
              {activeJob.device_label} · {activeJob.technician_name ?? "Unassigned"}
            </p>
            {timelineSteps.length > 0 ? (
              <RepairTimeline steps={timelineSteps} />
            ) : (
              <p className="text-sm text-muted-foreground">No timeline events published yet.</p>
            )}
          </div>
        )}
      </div>
    </DashShell>
  );
}
