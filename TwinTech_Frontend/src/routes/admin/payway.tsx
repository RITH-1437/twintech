import { createFileRoute } from "@tanstack/react-router";
import {
  Download,
  Landmark,
  RefreshCw,
  ScanLine,
  TriangleAlert,
  Wallet,
} from "lucide-react";
import { AdminPage } from "@/components/dash/workspace-page";
import { StatCard } from "@/components/shared/stat-card";
import { StatusBadge } from "@/components/shared/status-badge";
import { ChartCard, TrendLineChart } from "@/components/shared/charts";
import { DataTable, type Column } from "@/components/shared/data-table";
import { Skeleton } from "@/components/ui/skeleton";
import { ErrorState } from "@/components/shared/error-state";
import { EmptyState } from "@/components/shared/empty-state";
import { Tabs, TabsContent, TabsList, TabsTrigger } from "@/components/ui/tabs";
import { Button } from "@/components/ui/button";
import { usePayments, usePaywayBatches, usePaywayWebhooks } from "@/hooks/queries/use-payments";
import { currency, currencyPrecise, paymentMethodLabel, paymentStatusLabel } from "@/lib/format";
import { seo } from "@/lib/seo";
import type { Payment, PaywayBatch, PaywayWebhook } from "@/types";

export const Route = createFileRoute("/admin/payway")({
  head: seo(
    "ABA PayWay tracking — TwinTech Admin",
    "Track ABA PayWay and KHQR transactions, settlement batches, payout variance and webhook callbacks in one ledger.",
  ),
  component: AdminPayWay,
});

const paymentColumns: Column<Payment>[] = [
  { key: "tran_id", header: "PayWay ref", render: (r) => <span className="font-mono text-xs font-medium text-foreground">{r.tran_id}</span> },
  { key: "order_number", header: "Order", render: (r) => <span className="text-muted-foreground">{r.order_number ?? "—"}</span> },
  { key: "customer_name", header: "Customer", render: (r) => r.customer_name ?? "—" },
  { key: "method", header: "Method", render: (r) => paymentMethodLabel[r.method] ?? r.method },
  { key: "amount", header: "Amount", render: (r) => <span className="tabular-nums">{currency(r.amount)}</span> },
  { key: "fee", header: "Fee", render: (r) => <span className="tabular-nums text-muted-foreground">{currencyPrecise(r.fee)}</span> },
  { key: "net", header: "Net", render: (r) => <span className="tabular-nums">{currencyPrecise(r.net)}</span> },
  {
    key: "captured_at",
    header: "Captured",
    render: (r) => <span className="text-muted-foreground">{r.captured_at ? new Date(r.captured_at).toLocaleDateString() : "—"}</span>,
  },
  { key: "status", header: "Status", render: (r) => <StatusBadge status={paymentStatusLabel[r.status] ?? r.status} /> },
];

const batchColumns: Column<PaywayBatch>[] = [
  { key: "batch_code", header: "Batch", render: (r) => <span className="font-mono text-xs font-medium text-foreground">{r.batch_code}</span> },
  {
    key: "window_start",
    header: "Capture window",
    render: (r) => (
      <span className="text-muted-foreground">
        {r.window_start && r.window_end
          ? `${new Date(r.window_start).toLocaleDateString()} – ${new Date(r.window_end).toLocaleDateString()}`
          : "—"}
      </span>
    ),
  },
  { key: "txn_count", header: "Txns", render: (r) => <span className="tabular-nums">{r.txn_count}</span> },
  { key: "gross", header: "Gross", render: (r) => <span className="tabular-nums">{currency(r.gross)}</span> },
  { key: "fees", header: "Fees", render: (r) => <span className="tabular-nums text-muted-foreground">{currencyPrecise(r.fees)}</span> },
  { key: "expected_payout", header: "Expected payout", render: (r) => <span className="tabular-nums">{currencyPrecise(r.expected_payout)}</span> },
  {
    key: "variance",
    header: "Variance",
    render: (r) => (
      <span className={r.variance === 0 ? "tabular-nums text-muted-foreground" : "tabular-nums font-medium text-destructive"}>
        {r.variance === 0 ? "Matched" : currencyPrecise(r.variance)}
      </span>
    ),
  },
  { key: "status", header: "Status", render: (r) => <StatusBadge status={r.status} /> },
];

const webhookColumns: Column<PaywayWebhook>[] = [
  { key: "event_id", header: "Event ID", render: (r) => <span className="font-mono text-xs font-medium text-foreground">{r.event_id}</span> },
  { key: "event_type", header: "Type", render: (r) => <span className="font-mono text-xs">{r.event_type}</span> },
  {
    key: "response_code",
    header: "Response",
    render: (r) => (
      <span className={r.response_code === 200 ? "tabular-nums text-muted-foreground" : "tabular-nums font-medium text-destructive"}>
        {r.response_code ?? "—"}
      </span>
    ),
  },
  { key: "attempts", header: "Attempts", render: (r) => <span className="tabular-nums">{r.attempts}</span> },
  {
    key: "received_at",
    header: "Received",
    render: (r) => <span className="text-muted-foreground">{r.received_at ? new Date(r.received_at).toLocaleDateString() : "—"}</span>,
  },
  { key: "status", header: "Status", render: (r) => <StatusBadge status={r.status} /> },
];

function AdminPayWay() {
  const { data: payments, isLoading: loadingPayments } = usePayments();
  const { data: batches, isLoading: loadingBatches } = usePaywayBatches();
  const { data: webhooks, isLoading: loadingWebhooks } = usePaywayWebhooks();

  const settled = (payments ?? []).filter((p) => p.status === "settled");
  const pending = (payments ?? []).filter((p) => p.status === "pending");
  const totalSettled = settled.reduce((s, p) => s + p.amount, 0);
  const totalPending = pending.reduce((s, p) => s + p.amount, 0);
  const failedHooks = (webhooks ?? []).filter((w) => w.status === "failed").length;

  return (
    <AdminPage
      title="ABA PayWay"
      crumb="ABA PayWay"
      description="Merchant settlement tracking."
      actions={
        <Button variant="outline">
          <Download /> Export ledger
        </Button>
      }
    >
      {loadingPayments ? (
        <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
          {Array.from({ length: 4 }).map((_, i) => (
            <Skeleton key={i} className="h-28 w-full rounded-2xl" />
          ))}
        </div>
      ) : (
        <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
          <StatCard label="Captured" value={currency(totalSettled)} hint={`${settled.length} transactions`} icon={ScanLine} tone="success" />
          <StatCard label="Awaiting settlement" value={currency(totalPending)} hint={`${pending.length} authorisations`} icon={Wallet} tone="warning" />
          <StatCard label="Settlement batches" value={String(batches?.length ?? 0)} icon={Landmark} />
          <StatCard label="Callback failures" value={String(failedHooks)} icon={TriangleAlert} tone={failedHooks > 0 ? "danger" : undefined} />
        </div>
      )}

      <Tabs defaultValue="ledger">
        <TabsList>
          <TabsTrigger value="ledger">Ledger</TabsTrigger>
          <TabsTrigger value="reconciliation">Reconciliation</TabsTrigger>
          <TabsTrigger value="webhooks">Callbacks</TabsTrigger>
        </TabsList>

        <TabsContent value="ledger" className="mt-5">
          {loadingPayments ? (
            <div className="space-y-3">
              {Array.from({ length: 4 }).map((_, i) => (
                <Skeleton key={i} className="h-14 w-full rounded-xl" />
              ))}
            </div>
          ) : (payments ?? []).length === 0 ? (
            <EmptyState
              icon={ScanLine}
              title="No transactions"
              description="PayWay transactions will appear here once payments are processed."
            />
          ) : (
            <DataTable
              rows={payments ?? []}
              columns={paymentColumns}
              searchKeys={["tran_id", "order_number", "customer_name", "method"]}
              filter={{ label: "Status", key: "status", options: ["pending", "settled", "refunded", "failed"] }}
              rowKey="id"
            />
          )}
        </TabsContent>

        <TabsContent value="reconciliation" className="mt-5">
          {loadingBatches ? (
            <div className="space-y-3">
              {Array.from({ length: 3 }).map((_, i) => (
                <Skeleton key={i} className="h-14 w-full rounded-xl" />
              ))}
            </div>
          ) : (batches ?? []).length === 0 ? (
            <EmptyState
              icon={Landmark}
              title="No settlement batches"
              description="Batches appear once PayWay closes a capture window."
            />
          ) : (
            <DataTable
              rows={batches ?? []}
              columns={batchColumns}
              searchKeys={["batch_code"]}
              filter={{ label: "Status", key: "status", options: ["pending", "settled", "failed"] }}
              rowKey="id"
              recordLabel="batches"
            />
          )}
        </TabsContent>

        <TabsContent value="webhooks" className="mt-5">
          {loadingWebhooks ? (
            <div className="space-y-3">
              {Array.from({ length: 3 }).map((_, i) => (
                <Skeleton key={i} className="h-14 w-full rounded-xl" />
              ))}
            </div>
          ) : (webhooks ?? []).length === 0 ? (
            <EmptyState
              icon={TriangleAlert}
              title="No callbacks received"
              description="PayWay posts a callback for every capture, refund and failure."
            />
          ) : (
            <DataTable
              rows={webhooks ?? []}
              columns={webhookColumns}
              searchKeys={["event_id", "event_type"]}
              filter={{ label: "Status", key: "status", options: ["completed", "processing", "failed"] }}
              rowKey="id"
              recordLabel="callbacks"
            />
          )}
        </TabsContent>
      </Tabs>
    </AdminPage>
  );
}
