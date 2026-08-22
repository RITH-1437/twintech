import { createFileRoute, Link } from "@tanstack/react-router";
import { requireAuth } from "@/lib/auth-guards";
import { CreditCard, Receipt, Wallet } from "lucide-react";
import { CustomerPage } from "@/components/dash/workspace-page";
import { StatCard } from "@/components/shared/stat-card";
import { StatusBadge } from "@/components/shared/status-badge";
import { DataTable, type Column } from "@/components/shared/data-table";
import { Button } from "@/components/ui/button";
import { Skeleton } from "@/components/ui/skeleton";
import { usePayments } from "@/hooks/queries/use-payments";
import { currency } from "@/lib/format";
import { seo } from "@/lib/seo";
import type { Payment } from "@/types";

export const Route = createFileRoute("/dashboard/payments")({
  head: seo(
    "Payment history — TwinTech",
    "Every TwinTech payment, refund and settlement across ABA PayWay, KHQR and card, with downloadable receipts.",
  ),
  beforeLoad: () => requireAuth(),
  component: CustomerPayments,
});

const columns: Column<Payment>[] = [
  {
    key: "tran_id",
    header: "Reference",
    render: (r) => (
      <span className="font-mono text-xs font-medium text-foreground">{r.tran_id}</span>
    ),
  },
  {
    key: "order_number",
    header: "Order",
    render: (r) => <span className="text-muted-foreground">{r.order_number ?? "—"}</span>,
  },
  {
    key: "method",
    header: "Method",
    render: (r) => r.method.replace(/_/g, " "),
  },
  {
    key: "captured_at",
    header: "Date",
    render: (r) => (
      <span className="text-muted-foreground">
        {r.captured_at ? new Date(r.captured_at).toLocaleDateString() : "—"}
      </span>
    ),
  },
  {
    key: "amount",
    header: "Amount",
    render: (r) => <span className="tabular-nums">{currency(r.amount)}</span>,
  },
  { key: "status", header: "Status", render: (r) => <StatusBadge status={r.status} /> },
  {
    key: "receipt",
    header: "Receipt",
    className: "text-right",
    render: (r) => (
      <Button asChild variant="ghost" size="sm">
        <Link to="/dashboard/receipt/$id" params={{ id: String(r.id) }}>
          <Receipt /> View
        </Link>
      </Button>
    ),
  },
];

function CustomerPayments() {
  const { data: payments, isLoading } = usePayments();

  const settled = (payments ?? []).filter((p) => p.status === "settled");
  const refunded = (payments ?? []).filter((p) => p.status === "refunded");

  return (
    <CustomerPage
      title="Payment history"
      crumb="Payment history"
      description="Settlements post within seconds of an ABA PayWay confirmation."
      actions={<Button variant="outline">Manage payment methods</Button>}
    >
      <div className="grid gap-4 sm:grid-cols-3">
        <StatCard
          label="Settled"
          value={currency(settled.reduce((s, p) => s + p.amount, 0))}
          hint={`${settled.length} payments`}
          icon={Wallet}
          tone="success"
        />
        <StatCard
          label="Refunded"
          value={currency(refunded.reduce((s, p) => s + p.amount, 0))}
          hint={`${refunded.length} returns`}
          icon={CreditCard}
          tone="danger"
        />
        <StatCard
          label="Pending"
          value={String((payments ?? []).filter((p) => p.status === "pending").length)}
          hint="Awaiting capture"
          icon={CreditCard}
        />
      </div>
      {isLoading ? (
        <div className="space-y-3">
          {Array.from({ length: 4 }).map((_, i) => (
            <Skeleton key={i} className="h-14 w-full rounded-xl" />
          ))}
        </div>
      ) : (
        <DataTable
          rows={payments ?? []}
          columns={columns}
          searchKeys={["tran_id", "order_number", "method"]}
          filter={{
            label: "Status",
            key: "status",
            options: ["pending", "settled", "refunded", "failed"],
          }}
          rowKey="id"
        />
      )}
    </CustomerPage>
  );
}
