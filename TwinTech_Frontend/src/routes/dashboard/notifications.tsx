import { createFileRoute } from "@tanstack/react-router";
import { requireAuth } from "@/lib/auth-guards";
import { AlertTriangle, Bell, CheckCircle2, Info, XCircle } from "lucide-react";
import { CustomerPage } from "@/components/dash/workspace-page";
import { Button } from "@/components/ui/button";
import { Switch } from "@/components/ui/switch";
import { Label } from "@/components/ui/label";
import {
  useMarkAllNotificationsRead,
  useMarkNotificationRead,
  useMyNotifications,
} from "@/hooks/queries/use-customer";
import { ApiError } from "@/lib/api/client";
import { seo } from "@/lib/seo";
import { toast } from "sonner";
import type { Notification } from "@/types";

export const Route = createFileRoute("/dashboard/notifications")({
  head: seo(
    "Notifications — TwinTech dashboard",
    "Repair updates, payment confirmations and stock alerts, with per-channel delivery preferences.",
  ),
  beforeLoad: () => requireAuth(),
  component: CustomerNotifications,
});

const iconFor = {
  info: Info,
  success: CheckCircle2,
  warning: AlertTriangle,
  danger: XCircle,
} as const;

const toneFor = {
  info: "bg-primary-soft text-primary",
  success: "bg-success-soft text-success",
  warning: "bg-warning-soft text-warning",
  danger: "bg-destructive-soft text-destructive",
} as const;

const prefs = [
  {
    id: "repair",
    label: "Repair status changes",
    desc: "Every stage from diagnostics to handover.",
    on: true,
  },
  {
    id: "payment",
    label: "Payment & settlement",
    desc: "Receipts, refunds and failed charges.",
    on: true,
  },
  {
    id: "stock",
    label: "Back-in-stock alerts",
    desc: "Saved items returning to inventory.",
    on: false,
  },
  { id: "news", label: "Product news", desc: "Monthly digest, no more than one email.", on: false },
];

function typeOf(n: Notification): keyof typeof iconFor {
  if (n.type === "success" || n.type === "payment") return "success";
  if (n.type === "warning" || n.type === "repair") return "warning";
  if (n.type === "danger" || n.type === "error") return "danger";
  return "info";
}

function CustomerNotifications() {
  const { data: notifications, isLoading } = useMyNotifications();
  const markRead = useMarkNotificationRead();
  const markAll = useMarkAllNotificationsRead();
  const rows = notifications ?? [];

  async function handleMarkAll() {
    try {
      await markAll.mutateAsync();
      toast.success("All notifications marked as read");
    } catch (err) {
      if (err instanceof ApiError) toast.error(err.message);
      else toast.error("Failed to update notifications");
    }
  }

  async function handleMarkRead(n: Notification) {
    if (n.is_read) return;
    try {
      await markRead.mutateAsync(n.id);
    } catch {
      // non-fatal
    }
  }

  return (
    <CustomerPage
      title="Notifications"
      description="Live activity across your orders, repairs and payments."
      actions={
        <Button variant="outline" onClick={handleMarkAll} disabled={markAll.isPending}>
          Mark all as read
        </Button>
      }
    >
      <div className="grid gap-5 lg:grid-cols-[1fr_360px] lg:items-start">
        <div className="surface-panel divide-y divide-border p-0">
          {isLoading &&
            Array.from({ length: 4 }).map((_, i) => (
              <div key={i} className="flex items-start gap-3 p-4">
                <span className="size-9 shrink-0 animate-pulse rounded-xl bg-muted" />
                <div className="min-w-0 flex-1 space-y-2">
                  <div className="h-4 w-2/3 animate-pulse rounded bg-muted" />
                  <div className="h-3 w-1/3 animate-pulse rounded bg-muted" />
                </div>
              </div>
            ))}
          {!isLoading &&
            rows.map((n) => {
              const Icon = iconFor[typeOf(n)];
              return (
                <button
                  key={n.id}
                  type="button"
                  onClick={() => handleMarkRead(n)}
                  className={`flex w-full items-start gap-3 p-4 text-left transition-colors hover:bg-muted/50 ${
                    n.is_read ? "opacity-60" : ""
                  }`}
                >
                  <span
                    className={`grid size-9 shrink-0 place-items-center rounded-xl ${toneFor[typeOf(n)]}`}
                  >
                    <Icon className="size-4" />
                  </span>
                  <div className="min-w-0">
                    <p className="text-sm font-medium text-foreground">{n.title}</p>
                    {n.body ? (
                      <p className="mt-0.5 text-xs text-muted-foreground">{n.body}</p>
                    ) : null}
                    <p className="mt-0.5 text-xs text-muted-foreground">
                      {new Date(n.created_at).toLocaleString()}
                    </p>
                  </div>
                  {!n.is_read ? (
                    <span className="ml-auto mt-1 size-2 shrink-0 rounded-full bg-accent-foreground" />
                  ) : (
                    <Bell className="ml-auto size-3.5 shrink-0 text-muted-foreground" />
                  )}
                </button>
              );
            })}
          {!isLoading && rows.length === 0 && (
            <p className="p-6 text-sm text-muted-foreground">No notifications yet.</p>
          )}
        </div>
        <div className="surface-panel p-5">
          <h2 className="text-sm font-semibold text-foreground">Delivery preferences</h2>
          <p className="mt-1 text-xs text-muted-foreground">Applies to email, SMS and in-app.</p>
          <div className="mt-5 space-y-5">
            {prefs.map((p) => (
              <div key={p.id} className="flex items-start justify-between gap-3">
                <div className="min-w-0">
                  <Label htmlFor={p.id} className="text-sm font-medium">
                    {p.label}
                  </Label>
                  <p className="mt-0.5 text-xs text-muted-foreground">{p.desc}</p>
                </div>
                <Switch id={p.id} defaultChecked={p.on} />
              </div>
            ))}
          </div>
        </div>
      </div>
    </CustomerPage>
  );
}
