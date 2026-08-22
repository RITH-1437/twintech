import { createFileRoute } from "@tanstack/react-router";
import { requireAuth } from "@/lib/auth-guards";
import { FileText, Receipt, Undo2 } from "lucide-react";
import { AdminPage } from "@/components/dash/workspace-page";
import { StatCard } from "@/components/shared/stat-card";
import { StatusBadge } from "@/components/shared/status-badge";
import { DataTable, type Column } from "@/components/shared/data-table";
import { Button } from "@/components/ui/button";
import { currency } from "@/lib/format";
import { useMyInvoices } from "@/hooks/queries/use-customer";
import { seo } from "@/lib/seo";
import type { Invoice } from "@/types";

export const Route = createFileRoute("/admin/invoices")({
  head: seo(
    "Invoicing — TwinTech Admin",
    "Issue, chase and reconcile customer invoices with due dates, credit notes and payment status.",
  ),
  beforeLoad: () => requireAuth(),
  component: AdminInvoices,
});

const columns: Column<Invoice>[] = [
  {
    key: "invoice_number",
    header: "Invoice",
    render: (r) => <span className="font-medium text-foreground">{r.invoice_number}</span>,
  },
  {
    key: "customer_name",
    header: "Customer",
    render: (r) => r.customer_name ?? "—",
  },
  {
    key: "order_number",
    header: "Order",
    render: (r) => (
      <span className="text-muted-foreground">{r.order_number ?? r.repair_job_number ?? "—"}</span>
    ),
  },
  {
    key: "issued_at",
    header: "Issued",
    render: (r) => (
      <span className="text-muted-foreground">
        {r.issued_at ? new Date(r.issued_at).toLocaleDateString() : "—"}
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
    key: "amount",
    header: "Amount",
    render: (r) => <span className="tabular-nums">{currency(r.amount)}</span>,
  },
  { key: "status", header: "Status", render: (r) => <StatusBadge status={r.status} /> },
];

function AdminInvoices() {
  const { data: invoices, isLoading } = useMyInvoices();
  const rows = invoices ?? [];

  return (
    <AdminPage
      title="Invoicing"
      description="Issued automatically on payment capture."
      actions={<Button>Create invoice</Button>}
    >
      <div className="grid gap-4 sm:grid-cols-3">
        <StatCard
          label="Invoiced"
          value={currency(rows.reduce((sum, i) => sum + i.amount, 0))}
          hint="All time"
          icon={Receipt}
          tone="success"
        />
        <StatCard
          label="Outstanding"
          value={currency(
            rows
              .filter((i) => ["pending", "overdue"].includes(i.status))
              .reduce((sum, i) => sum + i.amount, 0),
          )}
          hint="Unpaid"
          icon={FileText}
          tone="warning"
        />
        <StatCard
          label="Credit notes"
          value={currency(
            rows.filter((i) => i.status === "refunded").reduce((sum, i) => sum + i.amount, 0),
          )}
          hint="Refunds"
          icon={Undo2}
          tone="danger"
        />
      </div>
      <DataTable
        rows={rows}
        columns={columns}
        searchKeys={["invoice_number", "customer_name", "order_number"]}
        filter={{
          label: "Status",
          key: "status",
          options: ["paid", "pending", "overdue", "refunded"],
        }}
        rowKey="id"
        pageSize={10}
        loading={isLoading}
        recordLabel="invoices"
      />
    </AdminPage>
  );
}
