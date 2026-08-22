export type Money = number;

export const currency = (v: Money) =>
  new Intl.NumberFormat("en-US", { style: "currency", currency: "USD", maximumFractionDigits: 0 }).format(v);

export const currencyPrecise = (v: Money) =>
  new Intl.NumberFormat("en-US", { style: "currency", currency: "USD" }).format(v);

/** Convert a backend relative avatar path to an absolute URL. */
export function resolveAvatarUrl(path: string | null | undefined): string | null {
  if (!path) return null;
  if (path.startsWith("http://") || path.startsWith("https://")) return path;
  const origin = typeof window !== "undefined" ? window.location.origin : "";
  return `${origin}/storage/${path.replace(/^\//, "")}`;
}

/** Map backend repair status to a display label. */
export const repairStatusLabel: Record<string, string> = {
  received: "Received",
  diagnosing: "Diagnosing",
  awaiting_parts: "Awaiting parts",
  in_repair: "In repair",
  quality_check: "Quality check",
  ready: "Ready",
  completed: "Completed",
  cancelled: "Cancelled",
};

/** Map backend order status to a display label. */
export const orderStatusLabel: Record<string, string> = {
  pending: "Pending",
  paid: "Paid",
  fulfilled: "Fulfilled",
  refunded: "Refunded",
  cancelled: "Cancelled",
};

/** Map backend payment status to a display label. */
export const paymentStatusLabel: Record<string, string> = {
  pending: "Pending",
  settled: "Settled",
  refunded: "Refunded",
  failed: "Failed",
};

/** Map backend payment method to a display label. */
export const paymentMethodLabel: Record<string, string> = {
  payway_card: "ABA PayWay card",
  khqr: "KHQR",
  aba_deeplink: "ABA Pay deeplink",
  bakong: "Bakong wallet",
  card: "Card",
  cash: "Cash",
};

/** Map backend warranty claim status to a display label. */
export const warrantyClaimStatusLabel: Record<string, string> = {
  processing: "Processing",
  approved: "Approved",
  rejected: "Rejected",
  completed: "Completed",
  expired: "Expired",
};

/** Map backend support ticket status to a display label. */
export const ticketStatusLabel: Record<string, string> = {
  open: "Open",
  in_progress: "In progress",
  resolved: "Resolved",
  closed: "Closed",
};
