import { createFileRoute } from "@tanstack/react-router";
import { requireAuth } from "@/lib/auth-guards";
import { Check, Clock, MessageSquare, Star, X } from "lucide-react";
import { toast } from "sonner";
import { AdminPage } from "@/components/dash/workspace-page";
import { StatCard } from "@/components/shared/stat-card";
import { StatusBadge } from "@/components/shared/status-badge";
import { DataTable, type Column } from "@/components/shared/data-table";
import { Button } from "@/components/ui/button";
import { Skeleton } from "@/components/ui/skeleton";
import { ErrorState } from "@/components/shared/error-state";
import { EmptyState } from "@/components/shared/empty-state";
import { useAdminPendingReviews, useModerateReview } from "@/hooks/queries/use-admin";
import { seo } from "@/lib/seo";
import type { ProductReview } from "@/types";

export const Route = createFileRoute("/admin/reviews")({
  head: seo(
    "Reviews - TwinTech Admin",
    "Moderate pending product reviews, approve genuine feedback and reject spam before it reaches the storefront.",
  ),
  beforeLoad: () => requireAuth(),
  component: AdminReviews,
});

const columns: Column<ProductReview>[] = [
  {
    key: "product_name",
    header: "Product",
    render: (r) => (
      <span className="font-medium text-foreground">
        {r.product_name ?? `Product #${r.product_id}`}
      </span>
    ),
  },
  {
    key: "customer_name",
    header: "Customer",
    render: (r) => r.customer_name ?? `Customer #${r.customer_id}`,
  },
  {
    key: "rating",
    header: "Rating",
    render: (r) => (
      <span className="inline-flex items-center gap-1 tabular-nums">
        <Star className="size-3.5 fill-warning text-warning" />
        {r.rating}.0
      </span>
    ),
  },
  {
    key: "comment",
    header: "Comment",
    render: (r) => (
      <span className="line-clamp-2 max-w-80 text-muted-foreground">{r.comment ?? "No comment"}</span>
    ),
  },
  {
    key: "created_at",
    header: "Waiting",
    render: (r) => {
      if (!r.created_at) return "-";
      const days = Math.max(
        0,
        Math.floor((Date.now() - new Date(r.created_at).getTime()) / 86_400_000),
      );
      return (
        <span className="text-muted-foreground">
          {days === 0 ? "Today" : `${days} day${days === 1 ? "" : "s"}`}
        </span>
      );
    },
  },
  {
    key: "status",
    header: "Status",
    render: (r) => <StatusBadge status={r.status} />,
  },
];

function AdminReviews() {
  const { data, isLoading, isError, error, refetch } = useAdminPendingReviews({ per_page: 50 });
  const moderate = useModerateReview();

  const rows = data?.data ?? [];
  const total = data?.pagination.total ?? rows.length;
  const averageRating =
    rows.length > 0 ? rows.reduce((sum, review) => sum + review.rating, 0) / rows.length : 0;
  const oldestDays = rows.reduce((oldest, review) => {
    if (!review.created_at) return oldest;
    const days = Math.max(
      0,
      Math.floor((Date.now() - new Date(review.created_at).getTime()) / 86_400_000),
    );
    return Math.max(oldest, days);
  }, 0);

  const handleModerate = (review: ProductReview, action: "approve" | "reject") => {
    moderate.mutate(
      { id: review.id, action },
      {
        onSuccess: () => {
          toast.success(
            action === "approve" ? "Review approved and published." : "Review rejected.",
          );
        },
        onError: (err) => {
          toast.error(err instanceof Error ? err.message : "Could not moderate this review.");
        },
      },
    );
  };

  const actionsColumn: Column<ProductReview> = {
    key: "actions",
    header: "",
    className: "text-right",
    render: (review) => {
      const busy = moderate.isPending && moderate.variables?.id === review.id;
      return (
        <div className="flex justify-end gap-2">
          <Button
            size="sm"
            variant="outline"
            disabled={busy}
            onClick={() => handleModerate(review, "approve")}
          >
            <Check /> Approve
          </Button>
          <Button
            size="sm"
            variant="ghost"
            className="text-destructive hover:bg-destructive-soft hover:text-destructive"
            disabled={busy}
            onClick={() => handleModerate(review, "reject")}
          >
            <X /> Reject
          </Button>
        </div>
      );
    },
  };

  return (
    <AdminPage
      title="Reviews"
      description="Moderation queue for customer product feedback."
      actions={<Button variant="outline">Moderation rules</Button>}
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
          title="Couldn't load pending reviews"
          detail={error instanceof Error ? error.message : undefined}
          onRetry={() => void refetch()}
        />
      ) : rows.length === 0 ? (
        <EmptyState
          icon={MessageSquare}
          title="No reviews waiting"
          description="New customer reviews will appear here for approval before they reach the storefront."
        />
      ) : (
        <>
          <div className="grid gap-4 sm:grid-cols-3">
            <StatCard
              label="Pending reviews"
              value={String(total)}
              hint="Awaiting moderation"
              icon={MessageSquare}
              tone="warning"
            />
            <StatCard
              label="Average pending rating"
              value={averageRating > 0 ? averageRating.toFixed(1) : "-"}
              hint="Out of 5"
              icon={Star}
              tone="success"
            />
            <StatCard
              label="Oldest waiting"
              value={`${oldestDays}d`}
              hint="Since submission"
              icon={Clock}
              tone={oldestDays >= 3 ? "warning" : "primary"}
            />
          </div>
          <DataTable
            rows={rows}
            columns={[...columns, actionsColumn]}
            searchKeys={["product_name", "customer_name", "comment"]}
            rowKey="id"
            pageSize={10}
            loading={isLoading}
            bulkActions={[]}
            recordLabel="reviews"
            emptyTitle="No reviews waiting"
            emptyDescription="New customer reviews will appear here for approval."
          />
        </>
      )}
    </AdminPage>
  );
}
