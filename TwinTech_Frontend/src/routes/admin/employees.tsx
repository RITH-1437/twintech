import { createFileRoute } from "@tanstack/react-router";
import { requireAuth } from "@/lib/auth-guards";
import { ShieldCheck, UserCog, Users } from "lucide-react";
import { AdminPage } from "@/components/dash/workspace-page";
import { StatCard } from "@/components/shared/stat-card";
import { StatusBadge } from "@/components/shared/status-badge";
import { DataTable, type Column } from "@/components/shared/data-table";
import { Badge } from "@/components/ui/badge";
import { Button } from "@/components/ui/button";
import { useAdminEmployees } from "@/hooks/queries/use-admin";
import { seo } from "@/lib/seo";
import type { Employee } from "@/types";

export const Route = createFileRoute("/admin/employees")({
  head: seo(
    "Employees & roles — TwinTech Admin",
    "Staff directory with role-based permissions, team assignment and account status controls.",
  ),
  beforeLoad: () => requireAuth(),
  component: AdminEmployees,
});

const columns: Column<Employee>[] = [
  {
    key: "profile",
    header: "Employee",
    render: (r) => (
      <span className="font-medium text-foreground">{r.profile?.full_name ?? r.employee_code}</span>
    ),
  },
  {
    key: "job_title",
    header: "Role",
    render: (r) => r.job_title ?? "—",
  },
  {
    key: "team",
    header: "Team",
    render: (r) => (r.team ? <Badge variant="soft">{r.team}</Badge> : "—"),
  },
  {
    key: "jobs_completed",
    header: "Jobs closed",
    render: (r) => <span className="tabular-nums">{r.jobs_completed}</span>,
  },
  {
    key: "rating",
    header: "Rating",
    render: (r) => <span className="tabular-nums">{r.rating ?? "—"}</span>,
  },
  { key: "status", header: "Status", render: (r) => <StatusBadge status={r.status} /> },
];

function AdminEmployees() {
  const { data, isLoading } = useAdminEmployees({ per_page: 20 });
  const rows = data?.data ?? [];

  return (
    <AdminPage
      title="Employees & roles"
      crumb="Employees"
      description="Role-based access across retail, warehouse and service teams."
      actions={<Button>Invite employee</Button>}
    >
      <div className="grid gap-4 sm:grid-cols-3">
        <StatCard
          label="Staff accounts"
          value={String(data?.meta.total ?? 0)}
          hint="All time"
          icon={Users}
        />
        <StatCard
          label="Active"
          value={String(rows.filter((e) => e.status === "active").length)}
          hint="On this page"
          icon={UserCog}
        />
        <StatCard
          label="On leave"
          value={String(rows.filter((e) => e.status === "on_leave").length)}
          hint="On this page"
          icon={ShieldCheck}
          tone="success"
        />
      </div>
      <DataTable
        rows={rows}
        columns={columns}
        searchKeys={["employee_code", "job_title", "team"]}
        filter={{ label: "Status", key: "status", options: ["active", "on_leave", "inactive"] }}
        rowKey="id"
        pageSize={10}
        loading={isLoading}
        recordLabel="employees"
      />
    </AdminPage>
  );
}
