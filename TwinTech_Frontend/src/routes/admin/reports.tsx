import { createFileRoute } from "@tanstack/react-router";
import { requireAuth } from "@/lib/auth-guards";
import { Download, FileText, Loader2, Plus } from "lucide-react";
import { useState } from "react";
import { AdminPage } from "@/components/dash/workspace-page";
import { StatCard } from "@/components/shared/stat-card";
import { StatusBadge } from "@/components/shared/status-badge";
import { DataTable, type Column } from "@/components/shared/data-table";
import { Button } from "@/components/ui/button";
import {
  Dialog,
  DialogContent,
  DialogDescription,
  DialogFooter,
  DialogHeader,
  DialogTitle,
} from "@/components/ui/dialog";
import { Input } from "@/components/ui/input";
import { Label } from "@/components/ui/label";
import {
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from "@/components/ui/select";
import { useAdminReports, useCreateReport, useReportTypes } from "@/hooks/queries/use-admin";
import { ApiError } from "@/lib/api/client";
import { seo } from "@/lib/seo";
import type { Report } from "@/types";
import { toast } from "sonner";

export const Route = createFileRoute("/admin/reports")({
  head: seo(
    "Reports — TwinTech Admin",
    "Schedule and export revenue, inventory valuation, SLA and settlement reports in PDF, CSV or XLSX.",
  ),
  beforeLoad: () => requireAuth(),
  component: AdminReports,
});

const columns: Column<Report>[] = [
  {
    key: "name",
    header: "Report",
    render: (r) => (
      <div>
        <span className="font-medium text-foreground">{r.name}</span>
        <span className="ml-2 font-mono text-[11px] text-muted-foreground">{r.report_code}</span>
      </div>
    ),
  },
  {
    key: "scope",
    header: "Scope",
    render: (r) => <span className="text-muted-foreground">{r.scope ?? "—"}</span>,
  },
  { key: "period", header: "Period", render: (r) => r.period ?? "—" },
  {
    key: "format",
    header: "Format",
    render: (r) => <span className="font-mono text-xs uppercase">{r.format}</span>,
  },
  { key: "status", header: "Status", render: (r) => <StatusBadge status={r.status} /> },
  {
    key: "action",
    header: "",
    render: (r) => (
      <Button
        variant="ghost"
        size="sm"
        disabled={r.status !== "completed" || !r.file_url}
        onClick={() => {
          if (r.file_url) window.open(r.file_url, "_blank", "noopener,noreferrer");
        }}
      >
        <Download className="size-3.5" /> Download
      </Button>
    ),
  },
];

function NewReportDialog({
  open,
  onOpenChange,
}: {
  open: boolean;
  onOpenChange: (v: boolean) => void;
}) {
  const { data: types } = useReportTypes();
  const create = useCreateReport();
  const [name, setName] = useState("");
  const [format, setFormat] = useState<"pdf" | "excel" | "csv">("pdf");
  const [scope, setScope] = useState("");
  const [period, setPeriod] = useState("");

  function submit() {
    if (!name.trim()) {
      toast.error("Enter a report name");
      return;
    }
    create.mutate(
      {
        name: name.trim(),
        format,
        scope: scope.trim() || undefined,
        period: period.trim() || undefined,
      },
      {
        onSuccess: () => {
          toast.success("Report generation initiated");
          setName("");
          setScope("");
          setPeriod("");
          onOpenChange(false);
        },
        onError: (err) => {
          if (err instanceof ApiError) toast.error(err.message);
          else toast.error("Failed to create report");
        },
      },
    );
  }

  return (
    <Dialog open={open} onOpenChange={onOpenChange}>
      <DialogContent>
        <DialogHeader>
          <DialogTitle>New report</DialogTitle>
          <DialogDescription>
            Pick a template and format; the report is generated asynchronously.
          </DialogDescription>
        </DialogHeader>
        <div className="space-y-4">
          <div className="space-y-2">
            <Label htmlFor="reportName">Report name</Label>
            <Input
              id="reportName"
              placeholder="Monthly revenue summary"
              value={name}
              onChange={(e) => setName(e.target.value)}
            />
          </div>
          <div className="grid gap-4 sm:grid-cols-2">
            <div className="space-y-2">
              <Label htmlFor="reportFormat">Format</Label>
              <Select value={format} onValueChange={(v) => setFormat(v as "pdf" | "excel" | "csv")}>
                <SelectTrigger id="reportFormat">
                  <SelectValue />
                </SelectTrigger>
                <SelectContent>
                  <SelectItem value="pdf">PDF</SelectItem>
                  <SelectItem value="excel">Excel</SelectItem>
                  <SelectItem value="csv">CSV</SelectItem>
                </SelectContent>
              </Select>
            </div>
            <div className="space-y-2">
              <Label htmlFor="reportScope">Scope</Label>
              <Input
                id="reportScope"
                placeholder="All branches"
                value={scope}
                onChange={(e) => setScope(e.target.value)}
              />
            </div>
          </div>
          <div className="space-y-2">
            <Label htmlFor="reportPeriod">Period</Label>
            <Input
              id="reportPeriod"
              placeholder="Jul 2026"
              value={period}
              onChange={(e) => setPeriod(e.target.value)}
            />
          </div>
          {types && types.length > 0 && (
            <p className="text-xs text-muted-foreground">
              Templates: {types.map((t) => t.label).join(" · ")}
            </p>
          )}
        </div>
        <DialogFooter>
          <Button variant="outline" onClick={() => onOpenChange(false)}>
            Cancel
          </Button>
          <Button onClick={submit} disabled={create.isPending}>
            {create.isPending ? <Loader2 className="animate-spin" /> : <Plus />}
            {create.isPending ? "Generating…" : "Generate report"}
          </Button>
        </DialogFooter>
      </DialogContent>
    </Dialog>
  );
}

function AdminReports() {
  const { data: reports, isLoading } = useAdminReports();
  const [open, setOpen] = useState(false);
  const rows = reports ?? [];
  const completed = rows.filter((r) => r.status === "completed").length;
  const pending = rows.filter((r) => r.status === "pending").length;
  const processing = rows.filter((r) => r.status === "processing").length;

  return (
    <AdminPage
      title="Reports"
      description="Generated overnight, retained for 24 months."
      actions={
        <Button onClick={() => setOpen(true)}>
          <Plus /> New report
        </Button>
      }
    >
      <div className="grid gap-4 sm:grid-cols-3">
        <StatCard
          label="Reports ready"
          value={String(completed)}
          hint="Completed"
          icon={FileText}
          tone="success"
        />
        <StatCard label="Scheduled" value={String(pending)} hint="Pending" icon={FileText} />
        <StatCard
          label="In queue"
          value={String(processing)}
          hint="Processing now"
          icon={FileText}
          tone="warning"
        />
      </div>
      <DataTable
        rows={rows}
        columns={columns}
        searchKeys={["name", "scope", "report_code"]}
        filter={{
          label: "Status",
          key: "status",
          options: ["completed", "processing", "pending", "failed"],
        }}
        rowKey="id"
        loading={isLoading}
        recordLabel="reports"
      />
      <NewReportDialog open={open} onOpenChange={setOpen} />
    </AdminPage>
  );
}
