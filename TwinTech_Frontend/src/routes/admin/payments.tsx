import { createFileRoute } from "@tanstack/react-router";
import { CreditCard, DollarSign, TrendingDown, Wallet } from "lucide-react";
import { AdminPage } from "@/components/dash/workspace-page";
import { StatCard } from "@/components/shared/stat-card";
import { StatusBadge } from "@/components/shared/status-badge";
import { DataTable, type Column } from "@/components/shared/data-table";
import { Skeleton } from "@/components/ui/skeleton";
import { ErrorState } from "@/components/shared/error-state";
import { EmptyState } from "@/components/shared/empty-state";
import { usePayments } from "@/hooks/queries/use-payments";
import { currency, currencyPrecise, paymentMethodLabel, paymentStatusLabel } from "@/lib/format";
import { seo } from "@/lib/seo";
import type { Payment } from "@/types";

export const Route = createFileRoute("/admin/payments")({
  head: seo(
    "Payments — TwinTech Admin",
    "Reconcile ABA PayWay, KHQR and card settlements with fees, refunds and failed-charge retries.",
  ),
  component: AdminPayments,
});

const columns: Column<Payment>[] = [
  {
    key: "tran_id",
    header: "Reference",
    render: (r) => <span className="font-mono text-xs font-medium text-foreground">{r.tran_id}</span>,
  },
  {
    key: "order_number",
    header: "Order",
    render: (r) => <span className="text-muted-foreground">{r.order_number ?? "—"}</span>,
  },
  {
    key: "method",
    header: "Channel",
    render: (r) => paymentMethodLabel[r.method] ?? r.method,
  },
  {
    key: "amount",
    header: "Amount",
    render: (r) => <span className="tabular-nums">{currency(r.amount)}</span>,
  },
  {
    key: "fee",
    header: "Fee",
    render: (r) => <span className="tabular-nums text-muted-foreground">{currencyPrecise(r.fee)}</span>,
  },
  {
    key: "captured_at",
    header: "Time",
    render: (r) => (
      <span className="text-muted-foreground">
        {r.captured_at ? new Date(r.captured_at).toLocaleDateString() : "—"}
      </span>
    ),
  },
  {
    key: "status",
    header: "Status",
    render: (r) => <StatusBadge status={paymentStatusLabel[r.status] ?? r.status} />,
  },
];

function AdminPayments() {
  const { data: payments, isLoading, isError, error, refetch } = usePayments();

  const settled = (payments ?? []).filter((p) => p.status === "settled");
  const pending = (payments ?? []).filter((p) => p.status === "pending");
  const failed = (payments ?? []).filter((p) => p.status === "failed" || p.status === "refunded");
  const totalFees = settled.reduce((sum, p) => sum + p.fee, 0);
  const totalSettled = settled.reduce((sum, p) => sum + p.amount, 0);
  const totalPending = pending.reduce((sum, p) => sum + p.amount, 0);

  return (
    <AdminPage
      title="Payments"
      description="Settlement window closes daily at 23:00 ICT."
    >
      {isLoading ? (
        <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
          {Array.from({ length: 4 }).map((_, i) => (
            <Skeleton key={i} className="h-28 w-full rounded-2xl" />
          ))}
        </div>
      ) : isError ? (
        <ErrorState
          code="500"
          title="Couldn't load payments"
          detail={error instanceof Error ? error.message : undefined}
          onRetry={() => void refetch()}
        />
      ) : (
        <>
          <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <StatCard
              label="Settled"
              value={currency(totalSettled)}
              hint={`${settled.length} payments`}
              icon={DollarSign}
              tone="success"
            />
            <StatCard
              label="Pending"
              value={currency(totalPending)}
              hint={`${pending.length} authorisations`}
              icon={Wallet}
              tone="warning"
            />
            <StatCard
              label="Fees"
              value={currencyPrecise(totalFees)}
              hint="Blended rate"
              icon={CreditCard}
            />
            <StatCard
              label="Failed / refunded"
              value={String(failed.length)}
              icon={TrendingDown}
              tone="danger"
            />
          </div>
          {(payments ?? []).length === 0 ? (
            <EmptyState
              icon={CreditCard}
              title="No payments yet"
              description="Payment records will appear here once customers place orders."
            />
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
        </>
      )}
    </AdminPage>
  );
}
