import { createFileRoute } from "@tanstack/react-router";
import { requireAuth } from "@/lib/auth-guards";
import { Star, Users, Wrench } from "lucide-react";
import { AdminPage } from "@/components/dash/workspace-page";
import { StatCard } from "@/components/shared/stat-card";
import { StatusBadge } from "@/components/shared/status-badge";
import { BarsChart, ChartCard } from "@/components/shared/charts";
import { DataTable, type Column } from "@/components/shared/data-table";
import { Skeleton } from "@/components/ui/skeleton";
import { ErrorState } from "@/components/shared/error-state";
import { EmptyState } from "@/components/shared/empty-state";
import { Button } from "@/components/ui/button";
import { useAdminTechnicians } from "@/hooks/queries/use-admin";
import { seo } from "@/lib/seo";
import type { Employee } from "@/types";

export const Route = createFileRoute("/admin/technicians")({
  head: seo(
    "Technicians — TwinTech Admin",
    "Technician workload, completed job counts, customer ratings and availability across service branches.",
  ),
  beforeLoad: () => requireAuth(),
  component: AdminTechnicians,
});

type TechnicianRow = {
  id: number;
  name: string;
  role: string | null;
  team: string | null;
  jobs_completed: number;
  rating: number | null;
  status: string;
};

function displayName(technician: Employee): string {
  return technician.profile?.full_name ?? technician.profile?.email ?? technician.employee_code;
}

const columns: Column<TechnicianRow>[] = [
  {
    key: "name",
    header: "Technician",
    render: (r) => <span className="font-medium text-foreground">{r.name}</span>,
  },
  {
    key: "role",
    header: "Role",
    render: (r) => (
      <div className="flex flex-col">
        <span className="text-muted-foreground">{r.role ?? "—"}</span>
        {r.team && <span className="text-xs text-muted-foreground">{r.team}</span>}
      </div>
    ),
  },
  {
    key: "jobs_completed",
    header: "Jobs closed",
    render: (r) => <span className="tabular-nums">{r.jobs_completed}</span>,
  },
  {
    key: "rating",
    header: "Rating",
    render: (r) =>
      r.rating != null ? (
        <span className="inline-flex items-center gap-1 tabular-nums">
          <Star className="size-3.5 fill-warning text-warning" />
          {r.rating}
        </span>
      ) : (
        "—"
      ),
  },
  { key: "status", header: "Status", render: (r) => <StatusBadge status={r.status} /> },
];

function AdminTechnicians() {
  const { data, isLoading, isError, error, refetch } = useAdminTechnicians();
  const rows: TechnicianRow[] = (data?.data ?? []).map((technician) => ({
    id: technician.id,
    name: displayName(technician),
    role: technician.job_title,
    team: technician.team,
    jobs_completed: technician.jobs_completed,
    rating: technician.rating,
    status: technician.status,
  }));

  const available = rows.filter((technician) => technician.status === "active").length;
  const totalJobs = rows.reduce((total, technician) => total + technician.jobs_completed, 0);
  const ratings = rows
    .map((technician) => technician.rating)
    .filter((rating): rating is number => rating != null);
  const avgRating = ratings.length
    ? (ratings.reduce((total, rating) => total + rating, 0) / ratings.length).toFixed(1)
    : "—";

  return (
    <AdminPage
      title="Technicians"
      description="Service team capacity and quality."
      actions={<Button>Assign job</Button>}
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
          title="Couldn't load technicians"
          detail={error instanceof Error ? error.message : undefined}
          onRetry={() => void refetch()}
        />
      ) : (
        <>
          <div className="grid gap-4 sm:grid-cols-3">
            <StatCard
              label="Technicians"
              value={String(rows.length)}
              hint={`${available} available now`}
              icon={Users}
            />
            <StatCard
              label="Jobs closed"
              value={String(totalJobs)}
              hint="All time"
              icon={Wrench}
              tone="success"
            />
            <StatCard
              label="Avg rating"
              value={avgRating}
              hint="Post-service survey"
              icon={Star}
              tone="success"
            />
          </div>
          {rows.length === 0 ? (
            <EmptyState
              icon={Wrench}
              title="No technicians yet"
              description="Technicians will appear here once service team employees are added."
            />
          ) : (
            <div className="grid gap-5 xl:grid-cols-[1fr_380px] xl:items-start">
              <DataTable
                rows={rows}
                columns={columns}
                searchKeys={["name", "role", "team", "status"]}
                filter={{
                  label: "Status",
                  key: "status",
                  options: ["active", "on_leave", "inactive"],
                }}
                rowKey="id"
                recordLabel="technicians"
              />
              <ChartCard title="Workload" description="Jobs closed per technician">
                <BarsChart data={rows} dataKey="jobs_completed" labelKey="name" />
              </ChartCard>
            </div>
          )}
        </>
      )}
    </AdminPage>
  );
}
