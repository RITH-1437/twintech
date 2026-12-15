import { createFileRoute } from "@tanstack/react-router";
import { requireAuth } from "@/lib/auth-guards";
import { CalendarCheck, CalendarDays, Check, Clock, X } from "lucide-react";
import { toast } from "sonner";
import { AdminPage } from "@/components/dash/workspace-page";
import { StatCard } from "@/components/shared/stat-card";
import { StatusBadge } from "@/components/shared/status-badge";
import { DataTable, type Column } from "@/components/shared/data-table";
import { Button } from "@/components/ui/button";
import { Skeleton } from "@/components/ui/skeleton";
import { ErrorState } from "@/components/shared/error-state";
import { EmptyState } from "@/components/shared/empty-state";
import { useAdminAppointments, useUpdateAppointment } from "@/hooks/queries/use-admin";
import { seo } from "@/lib/seo";
import type { Appointment } from "@/types";

export const Route = createFileRoute("/admin/appointments")({
  head: seo(
    "Appointments - TwinTech Admin",
    "Branch service calendar with technician assignment, slot capacity and booking confirmations.",
  ),
  beforeLoad: () => requireAuth(),
  component: AdminAppointments,
});

function formatSlot(value: string): string {
  const date = new Date(value);
  if (Number.isNaN(date.getTime())) return "-";
  return date.toLocaleString(undefined, {
    month: "short",
    day: "numeric",
    hour: "2-digit",
    minute: "2-digit",
  });
}

const columns: Column<Appointment>[] = [
  {
    key: "appointment_code",
    header: "Booking",
    render: (r) => <span className="font-medium text-foreground">{r.appointment_code}</span>,
  },
  {
    key: "customer_name",
    header: "Customer",
    render: (r) => r.customer_name ?? `Customer #${r.customer_id}`,
  },
  {
    key: "service_title",
    header: "Service",
    render: (r) => (
      <span className="text-muted-foreground">{r.service_title ?? "General service"}</span>
    ),
  },
  {
    key: "store_name",
    header: "Branch",
    render: (r) => r.store_name ?? "-",
  },
  {
    key: "technician_name",
    header: "Technician",
    render: (r) => r.technician_name ?? "Unassigned",
  },
  {
    key: "slot_at",
    header: "Slot",
    render: (r) => <span className="tabular-nums">{formatSlot(r.slot_at)}</span>,
  },
  { key: "status", header: "Status", render: (r) => <StatusBadge status={r.status} /> },
];

function AdminAppointments() {
  const { data, isLoading, isError, error, refetch } = useAdminAppointments();
  const update = useUpdateAppointment();

  const rows = data ?? [];
  const now = Date.now();
  const upcoming = rows.filter(
    (appointment) =>
      new Date(appointment.slot_at).getTime() >= now &&
      !["cancelled", "completed"].includes(appointment.status),
  );
  const awaiting = rows.filter((appointment) => appointment.status === "pending");
  const today = rows.filter((appointment) => {
    const slot = new Date(appointment.slot_at);
    const current = new Date();
    return (
      slot.getFullYear() === current.getFullYear() &&
      slot.getMonth() === current.getMonth() &&
      slot.getDate() === current.getDate() &&
      appointment.status !== "cancelled"
    );
  });

  const handleUpdate = (appointment: Appointment, action: "confirm" | "cancel") => {
    update.mutate(
      { id: appointment.id, action },
      {
        onSuccess: () => {
          toast.success(
            action === "confirm"
              ? `Booking ${appointment.appointment_code} confirmed.`
              : `Booking ${appointment.appointment_code} cancelled.`,
          );
        },
        onError: (err) => {
          toast.error(err instanceof Error ? err.message : "Could not update this booking.");
        },
      },
    );
  };

  const actionsColumn: Column<Appointment> = {
    key: "actions",
    header: "",
    className: "text-right",
    render: (appointment) => {
      const busy = update.isPending && update.variables?.id === appointment.id;
      const canConfirm = appointment.status === "pending";
      const canCancel = !["cancelled", "completed"].includes(appointment.status);

      return (
        <div className="flex justify-end gap-2">
          <Button
            size="sm"
            variant="outline"
            disabled={busy || !canConfirm}
            onClick={() => handleUpdate(appointment, "confirm")}
          >
            <Check /> Confirm
          </Button>
          <Button
            size="sm"
            variant="ghost"
            className="text-destructive hover:bg-destructive-soft hover:text-destructive"
            disabled={busy || !canCancel}
            onClick={() => handleUpdate(appointment, "cancel")}
          >
            <X /> Cancel
          </Button>
        </div>
      );
    },
  };

  return (
    <AdminPage
      title="Appointments"
      description="Live service bookings across every branch."
    >
      {isLoading ? (
        <div className="space-y-4">
          <div className="grid gap-4 sm:grid-cols-3">
            {Array.from({ length: 3 }).map((_, i) => (
              <Skeleton key={i} className="h-28 w-full rounded-2xl" />
            ))}
          </div>
          <Skeleton className="h-96 w-full rounded-2xl" />
        </div>
      ) : isError ? (
        <ErrorState
          code="500"
          title="Couldn't load appointments"
          detail={error instanceof Error ? error.message : undefined}
          onRetry={() => void refetch()}
        />
      ) : rows.length === 0 ? (
        <EmptyState
          icon={CalendarDays}
          title="No appointments yet"
          description="Customer bookings will appear here as soon as they are scheduled."
        />
      ) : (
        <>
          <div className="grid gap-4 sm:grid-cols-3">
            <StatCard
              label="Upcoming"
              value={String(upcoming.length)}
              hint="Not cancelled or completed"
              icon={CalendarDays}
            />
            <StatCard
              label="Awaiting confirmation"
              value={String(awaiting.length)}
              hint="Pending staff approval"
              icon={Clock}
              tone="warning"
            />
            <StatCard
              label="Today"
              value={String(today.length)}
              hint="Bookings scheduled today"
              icon={CalendarCheck}
              tone="success"
            />
          </div>
          <DataTable
            rows={rows}
            columns={[...columns, actionsColumn]}
            searchKeys={[
              "appointment_code",
              "customer_name",
              "service_title",
              "store_name",
              "technician_name",
            ]}
            filter={{
              label: "Status",
              key: "status",
              options: ["pending", "approved", "processing", "completed", "cancelled"],
            }}
            rowKey="id"
            pageSize={10}
            loading={isLoading}
            bulkActions={[]}
            recordLabel="appointments"
            emptyTitle="No appointments match these filters"
            emptyDescription="Try a different status or search term."
          />
        </>
      )}
    </AdminPage>
  );
}
