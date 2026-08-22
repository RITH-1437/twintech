import { createFileRoute, Link } from "@tanstack/react-router";
import { requireAuth } from "@/lib/auth-guards";
import { MessageSquare } from "lucide-react";
import { CustomerPage } from "@/components/dash/workspace-page";
import { StatCard } from "@/components/shared/stat-card";
import { StatusBadge } from "@/components/shared/status-badge";
import { DataTable, type Column } from "@/components/shared/data-table";
import { Button } from "@/components/ui/button";
import { useMySupportTickets } from "@/hooks/queries/use-customer";
import { seo } from "@/lib/seo";
import type { SupportTicket } from "@/types";

export const Route = createFileRoute("/dashboard/support")({
  head: seo(
    "Support tickets — TwinTech",
    "Open, track and reply to TwinTech support tickets across email, phone and live chat channels.",
  ),
  beforeLoad: () => requireAuth(),
  component: CustomerSupport,
});

const columns: Column<SupportTicket>[] = [
  {
    key: "ticket_code",
    header: "Ticket",
    render: (r) => <span className="font-medium text-foreground">{r.ticket_code}</span>,
  },
  { key: "subject", header: "Subject", render: (r) => r.subject },
  {
    key: "channel",
    header: "Channel",
    render: (r) => <span className="text-muted-foreground">{r.channel}</span>,
  },
  {
    key: "assigned_agent_name",
    header: "Agent",
    render: (r) => r.assigned_agent_name ?? "—",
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

function CustomerSupport() {
  const { data: tickets, isLoading } = useMySupportTickets();
  const rows = tickets ?? [];

  return (
    <CustomerPage
      title="Support tickets"
      description="Track your support requests across every channel."
      actions={
        <Button asChild>
          <Link to="/contact">New ticket</Link>
        </Button>
      }
    >
      <div className="grid gap-4 sm:grid-cols-3">
        <StatCard
          label="Open tickets"
          value={String(
            rows.filter((t) => ["open", "pending", "processing"].includes(t.status)).length,
          )}
          hint="Being worked on"
          icon={MessageSquare}
          tone="warning"
        />
        <StatCard
          label="Resolved"
          value={String(
            rows.filter((t) => ["resolved", "closed", "completed"].includes(t.status)).length,
          )}
          hint="All time"
          icon={MessageSquare}
          tone="success"
        />
        <StatCard
          label="Total tickets"
          value={String(rows.length)}
          hint="All time"
          icon={MessageSquare}
        />
      </div>
      <DataTable
        rows={rows}
        columns={columns}
        searchKeys={["ticket_code", "subject", "channel"]}
        filter={{
          label: "Status",
          key: "status",
          options: ["open", "pending", "resolved", "closed"],
        }}
        rowKey="id"
        pageSize={10}
        loading={isLoading}
        recordLabel="tickets"
      />
    </CustomerPage>
  );
}
