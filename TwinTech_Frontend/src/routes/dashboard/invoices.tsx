import { createFileRoute } from "@tanstack/react-router";
import { requireAuth } from "@/lib/auth-guards";
import { FileText } from "lucide-react";
import { CustomerPage } from "@/components/dash/workspace-page";
import { StatCard } from "@/components/shared/stat-card";
import { StatusBadge } from "@/components/shared/status-badge";
import { DataTable, type Column } from "@/components/shared/data-table";
import { Button } from "@/components/ui/button";
import { currency } from "@/lib/format";
import { useMyInvoices } from "@/hooks/queries/use-customer";
import { seo } from "@/lib/seo";
import type { Invoice } from "@/types";

export const Route = createFileRoute("/dashboard/invoices")({
  head: seo(
    "Invoices — TwinTech dashboard",
    "Download TwinTech invoices and receipts for every order, repair job and service contract you hold.",
  ),
  beforeLoad: () => requireAuth(),
  component: CustomerInvoices,
});

const columns: Column<Invoice>[] = [
  {
    key: "invoice_number",
    header: "Invoice",
    render: (r) => <span className="font-medium text-foreground">{r.invoice_number}</span>,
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

function CustomerInvoices() {
  const { data: invoices, isLoading } = useMyInvoices();
  const rows = invoices ?? [];

  return (
    <CustomerPage
      title="Invoices"
      description="Tax-ready documents, issued the moment a payment settles."
      actions={<Button variant="outline">Download all (PDF)</Button>}
    >
      <div className="grid gap-4 sm:grid-cols-3">
        <StatCard
          label="Total invoiced"
          value={currency(rows.reduce((sum, i) => sum + i.amount, 0))}
          hint="All time"
          icon={FileText}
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
          label="Refunded"
          value={currency(
            rows.filter((i) => i.status === "refunded").reduce((sum, i) => sum + i.amount, 0),
          )}
          hint="Credit notes"
          icon={FileText}
          tone="danger"
        />
      </div>
      <DataTable
        rows={rows}
        columns={columns}
        searchKeys={["invoice_number", "order_number", "repair_job_number"]}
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
    </CustomerPage>
  );
}
