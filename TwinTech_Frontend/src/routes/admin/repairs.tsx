import { createFileRoute } from "@tanstack/react-router";
import { Clock, Timer, Wrench } from "lucide-react";
import { AdminPage } from "@/components/dash/workspace-page";
import { StatCard } from "@/components/shared/stat-card";
import { StatusBadge } from "@/components/shared/status-badge";
import { DataTable, type Column } from "@/components/shared/data-table";
import { Skeleton } from "@/components/ui/skeleton";
import { ErrorState } from "@/components/shared/error-state";
import { EmptyState } from "@/components/shared/empty-state";
import { useAdminRepairJobs } from "@/hooks/queries/use-repairs";
import { currency, repairStatusLabel } from "@/lib/format";
import { seo } from "@/lib/seo";
import type { RepairJob } from "@/types";

export const Route = createFileRoute("/admin/repairs")({
  head: seo(
    "Repair jobs — TwinTech Admin",
    "Service desk queue with technician assignment, quotes, parts status and SLA due dates.",
  ),
  component: AdminRepairs,
});

const columns: Column<RepairJob>[] = [
  {
    key: "job_number",
    header: "Job",
    render: (r) => <span className="font-medium text-foreground">{r.job_number}</span>,
  },
  {
    key: "customer_name",
    header: "Customer",
    render: (r) => r.customer_name ?? "—",
  },
  {
    key: "device_label",
    header: "Device",
    render: (r) => <span className="text-muted-foreground">{r.device_label}</span>,
  },
  {
    key: "technician_name",
    header: "Technician",
    render: (r) => r.technician_name ?? "Unassigned",
  },
  {
    key: "priority",
    header: "Priority",
    render: (r) => <StatusBadge status={r.priority} />,
  },
  {
    key: "quote_amount",
    header: "Quote",
    render: (r) => (
      <span className="tabular-nums">
        {r.quote_amount != null ? currency(r.quote_amount) : "—"}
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
  {
    key: "status",
    header: "Status",
    render: (r) => <StatusBadge status={repairStatusLabel[r.status] ?? r.status} />,
  },
];

function AdminRepairs() {
  const { data: jobs, isLoading, isError, error, refetch } = useAdminRepairJobs();

  const queue = (jobs ?? []).filter((j) => !["completed", "cancelled"].includes(j.status));
  const awaitingParts = queue.filter((j) => j.status === "awaiting_parts").length;
  const highPriority = queue.filter((j) => j.priority === "high" || j.priority === "urgent").length;

  return (
    <AdminPage
      title="Repair jobs"
      description="Live service desk queue across all branches."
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
          title="Couldn't load repair jobs"
          detail={error instanceof Error ? error.message : undefined}
          onRetry={() => void refetch()}
        />
      ) : (
        <>
          <div className="grid gap-4 sm:grid-cols-3">
            <StatCard
              label="Jobs in queue"
              value={String(queue.length)}
              hint={`${highPriority} high priority`}
              icon={Wrench}
              tone="warning"
            />
            <StatCard
              label="Awaiting parts"
              value={String(awaitingParts)}
              icon={Clock}
            />
            <StatCard
              label="Total active"
              value={String(jobs?.length ?? 0)}
              hint="All statuses"
              icon={Timer}
              tone="success"
            />
          </div>
          {(jobs ?? []).length === 0 ? (
            <EmptyState
              icon={Wrench}
              title="No repair jobs"
              description="Repair jobs will appear here once customers book repairs."
            />
          ) : (
            <DataTable
              rows={jobs ?? []}
              columns={columns}
              searchKeys={["job_number", "customer_name", "device_label", "technician_name"]}
              filter={{
                label: "Status",
                key: "status",
                options: ["received", "diagnosing", "awaiting_parts", "in_repair", "quality_check", "ready", "completed"],
              }}
              rowKey="id"
            />
          )}
        </>
      )}
    </AdminPage>
  );
}
