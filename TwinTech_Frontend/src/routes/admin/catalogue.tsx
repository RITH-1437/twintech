import { createFileRoute } from "@tanstack/react-router";
import { useState } from "react";
import {
  CircleDollarSign,
  Layers,
  Loader2,
  Pencil,
  Plus,
  Power,
  Star,
  Trash2,
  Wrench,
} from "lucide-react";
import { toast } from "sonner";
import { AdminPage } from "@/components/dash/workspace-page";
import { EmptyState } from "@/components/shared/empty-state";
import { StatCard } from "@/components/shared/stat-card";
import {
  AlertDialog,
  AlertDialogAction,
  AlertDialogCancel,
  AlertDialogContent,
  AlertDialogDescription,
  AlertDialogFooter,
  AlertDialogHeader,
  AlertDialogTitle,
} from "@/components/ui/alert-dialog";
import { Badge } from "@/components/ui/badge";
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
import { Switch } from "@/components/ui/switch";
import {
  Table,
  TableBody,
  TableCell,
  TableHead,
  TableHeader,
  TableRow,
} from "@/components/ui/table";
import { Tabs, TabsContent, TabsList, TabsTrigger } from "@/components/ui/tabs";
import { Textarea } from "@/components/ui/textarea";
import { usePlans } from "@/hooks/queries/use-content";
import { useServices } from "@/hooks/queries/use-products";
import {
  useDeletePlan,
  useDeleteService,
  useSavePlan,
  useSaveService,
  useTogglePlanFeatured,
  useToggleServiceActive,
} from "@/hooks/queries/use-catalogue";
import { ApiError } from "@/lib/api/client";
import { currency } from "@/lib/format";
import { requireAuth } from "@/lib/auth-guards";
import { seo } from "@/lib/seo";
import type { Plan, Service } from "@/types";

export const Route = createFileRoute("/admin/catalogue")({
  head: seo(
    "Catalogue - TwinTech Admin",
    "Manage the repair services and subscription plans published on the TwinTech website.",
  ),
  beforeLoad: () => requireAuth(),
  component: AdminCatalogue,
});

type PendingDelete =
  | { kind: "service"; id: number; name: string }
  | { kind: "plan"; id: number; name: string };

function errorMessage(err: unknown, fallback: string) {
  return err instanceof ApiError ? err.message : fallback;
}

function ServiceDialog({ service, onClose }: { service: Service | null; onClose: () => void }) {
  const save = useSaveService();
  const [title, setTitle] = useState(service?.title ?? "");
  const [price, setPrice] = useState(service?.price != null ? String(service.price) : "");
  const [turnaround, setTurnaround] = useState(service?.turnaround ?? "");
  const [sla, setSla] = useState(service?.sla ?? "");
  const [description, setDescription] = useState(service?.description ?? "");
  const [active, setActive] = useState(service?.is_active ?? true);

  function submit() {
    const trimmedTitle = title.trim();
    if (!trimmedTitle) {
      toast.error("Enter a service title");
      return;
    }
    let parsedPrice: number | null = null;
    if (price.trim() !== "") {
      parsedPrice = Number(price);
      if (!Number.isFinite(parsedPrice) || parsedPrice < 0) {
        toast.error("Enter a valid price, or leave it blank for custom quotes");
        return;
      }
    }

    save.mutate(
      {
        id: service?.id,
        input: {
          title: trimmedTitle,
          price: parsedPrice,
          turnaround: turnaround.trim() || null,
          sla: sla.trim() || null,
          description: description.trim() || null,
          is_active: active,
        },
      },
      {
        onSuccess: () => {
          toast.success(service ? "Service updated" : "Service created");
          onClose();
        },
        onError: (err) => toast.error(errorMessage(err, "Could not save service")),
      },
    );
  }

  return (
    <Dialog
      open
      onOpenChange={(next) => {
        if (!next) onClose();
      }}
    >
      <DialogContent className="max-h-[90vh] overflow-y-auto">
        <DialogHeader>
          <DialogTitle>{service ? "Edit service" : "New repair service"}</DialogTitle>
          <DialogDescription>
            Active services appear in the public catalogue and on the landing page.
          </DialogDescription>
        </DialogHeader>
        <div className="space-y-4">
          <div className="space-y-2">
            <Label htmlFor="service-title">Title</Label>
            <Input
              id="service-title"
              placeholder="Laptop screen replacement"
              value={title}
              onChange={(e) => setTitle(e.target.value)}
            />
          </div>
          <div className="grid gap-4 sm:grid-cols-3">
            <div className="space-y-2">
              <Label htmlFor="service-price">Starting price (USD)</Label>
              <Input
                id="service-price"
                type="number"
                min="0"
                step="0.01"
                placeholder="Custom"
                value={price}
                onChange={(e) => setPrice(e.target.value)}
              />
            </div>
            <div className="space-y-2">
              <Label htmlFor="service-turnaround">Turnaround</Label>
              <Input
                id="service-turnaround"
                placeholder="Same day"
                value={turnaround}
                onChange={(e) => setTurnaround(e.target.value)}
              />
            </div>
            <div className="space-y-2">
              <Label htmlFor="service-sla">SLA</Label>
              <Input
                id="service-sla"
                placeholder="48 hours"
                value={sla}
                onChange={(e) => setSla(e.target.value)}
              />
            </div>
          </div>
          <div className="space-y-2">
            <Label htmlFor="service-description">Description</Label>
            <Textarea
              id="service-description"
              rows={3}
              placeholder="What the customer gets and what is included."
              value={description}
              onChange={(e) => setDescription(e.target.value)}
            />
          </div>
          <div className="flex items-center justify-between rounded-lg border border-border p-3">
            <div>
              <Label htmlFor="service-active">Published</Label>
              <p className="text-xs text-muted-foreground">
                Turn off to hide the service without deleting its history.
              </p>
            </div>
            <Switch id="service-active" checked={active} onCheckedChange={setActive} />
          </div>
        </div>
        <DialogFooter>
          <Button variant="outline" onClick={onClose}>
            Cancel
          </Button>
          <Button onClick={submit} disabled={save.isPending}>
            {save.isPending ? <Loader2 className="animate-spin" /> : <Plus />}
            {save.isPending ? "Saving." : service ? "Save changes" : "Create service"}
          </Button>
        </DialogFooter>
      </DialogContent>
    </Dialog>
  );
}

function PlanDialog({ plan, onClose }: { plan: Plan | null; onClose: () => void }) {
  const save = useSavePlan();
  const [name, setName] = useState(plan?.name ?? "");
  const [priceMonthly, setPriceMonthly] = useState(
    plan ? String(Number(plan.price_monthly)) : "",
  );
  const [tagline, setTagline] = useState(plan?.tagline ?? "");
  const [features, setFeatures] = useState((plan?.features ?? []).join("\n"));
  const [featured, setFeatured] = useState(plan?.is_featured ?? false);
  const [sortOrder, setSortOrder] = useState(
    plan?.sort_order != null ? String(plan.sort_order) : "0",
  );

  function submit() {
    const trimmedName = name.trim();
    if (!trimmedName) {
      toast.error("Enter a plan name");
      return;
    }
    const monthly = Number(priceMonthly);
    if (priceMonthly.trim() === "" || !Number.isFinite(monthly) || monthly < 0) {
      toast.error("Enter a monthly price (use 0 for a free plan)");
      return;
    }
    const order = Number(sortOrder);
    if (sortOrder.trim() === "" || !Number.isInteger(order) || order < 0) {
      toast.error("Enter a sort order of 0 or higher");
      return;
    }

    save.mutate(
      {
        id: plan?.id,
        input: {
          name: trimmedName,
          price_monthly: monthly,
          tagline: tagline.trim() || null,
          features: features
            .split("\n")
            .map((line) => line.trim())
            .filter(Boolean),
          is_featured: featured,
          sort_order: order,
        },
      },
      {
        onSuccess: () => {
          toast.success(plan ? "Plan updated" : "Plan created");
          onClose();
        },
        onError: (err) => toast.error(errorMessage(err, "Could not save plan")),
      },
    );
  }

  return (
    <Dialog
      open
      onOpenChange={(next) => {
        if (!next) onClose();
      }}
    >
      <DialogContent className="max-h-[90vh] overflow-y-auto">
        <DialogHeader>
          <DialogTitle>{plan ? "Edit pricing plan" : "New pricing plan"}</DialogTitle>
          <DialogDescription>
            Plans are ordered by sort order; the featured plan is highlighted on the website.
          </DialogDescription>
        </DialogHeader>
        <div className="space-y-4">
          <div className="grid gap-4 sm:grid-cols-3">
            <div className="space-y-2 sm:col-span-2">
              <Label htmlFor="plan-name">Name</Label>
              <Input
                id="plan-name"
                placeholder="Growth"
                value={name}
                onChange={(e) => setName(e.target.value)}
              />
            </div>
            <div className="space-y-2">
              <Label htmlFor="plan-sort">Sort order</Label>
              <Input
                id="plan-sort"
                type="number"
                min="0"
                step="1"
                value={sortOrder}
                onChange={(e) => setSortOrder(e.target.value)}
              />
            </div>
          </div>
          <div className="grid gap-4 sm:grid-cols-[160px_1fr]">
            <div className="space-y-2">
              <Label htmlFor="plan-price">Monthly price (USD)</Label>
              <Input
                id="plan-price"
                type="number"
                min="0"
                step="0.01"
                placeholder="99"
                value={priceMonthly}
                onChange={(e) => setPriceMonthly(e.target.value)}
              />
            </div>
            <div className="space-y-2">
              <Label htmlFor="plan-tagline">Tagline</Label>
              <Input
                id="plan-tagline"
                placeholder="Multi-store operations with analytics."
                value={tagline}
                onChange={(e) => setTagline(e.target.value)}
              />
            </div>
          </div>
          <div className="space-y-2">
            <Label htmlFor="plan-features">Features (one per line)</Label>
            <Textarea
              id="plan-features"
              rows={6}
              placeholder={"5 store locations\n15 staff accounts\nWarranty automation"}
              value={features}
              onChange={(e) => setFeatures(e.target.value)}
            />
          </div>
          <div className="flex items-center justify-between rounded-lg border border-border p-3">
            <div>
              <Label htmlFor="plan-featured">Most popular</Label>
              <p className="text-xs text-muted-foreground">
                Highlights this plan with the featured badge on the landing page.
              </p>
            </div>
            <Switch id="plan-featured" checked={featured} onCheckedChange={setFeatured} />
          </div>
        </div>
        <DialogFooter>
          <Button variant="outline" onClick={onClose}>
            Cancel
          </Button>
          <Button onClick={submit} disabled={save.isPending}>
            {save.isPending ? <Loader2 className="animate-spin" /> : <Plus />}
            {save.isPending ? "Saving." : plan ? "Save changes" : "Create plan"}
          </Button>
        </DialogFooter>
      </DialogContent>
    </Dialog>
  );
}

function LoadError({ label, onRetry }: { label: string; onRetry: () => void }) {
  return (
    <div className="surface-panel flex flex-col items-center gap-3 p-10 text-center">
      <p className="text-sm font-medium text-foreground">Couldn't load {label}</p>
      <p className="text-xs text-muted-foreground">
        Check the API connection and try again. Your existing data is unchanged.
      </p>
      <Button variant="outline" size="sm" onClick={onRetry}>
        Try again
      </Button>
    </div>
  );
}

function AdminCatalogue() {
  const servicesQuery = useServices();
  const plansQuery = usePlans();
  const toggleService = useToggleServiceActive();
  const removeService = useDeleteService();
  const toggleFeatured = useTogglePlanFeatured();
  const removePlan = useDeletePlan();

  const [serviceDialog, setServiceDialog] = useState<{ service: Service | null } | null>(null);
  const [planDialog, setPlanDialog] = useState<{ plan: Plan | null } | null>(null);
  const [pendingDelete, setPendingDelete] = useState<PendingDelete | null>(null);

  const services = servicesQuery.data ?? [];
  const plans = plansQuery.data ?? [];
  const activeServices = services.filter((s) => s.is_active).length;
  const prices = plans
    .map((p) => Number(p.price_monthly))
    .filter((price) => Number.isFinite(price));
  const entryPrice = prices.length > 0 ? Math.min(...prices) : null;

  function handleToggleService(service: Service) {
    toggleService.mutate(
      { id: service.id, active: !service.is_active },
      {
        onSuccess: () =>
          toast.success(service.is_active ? "Service hidden from website" : "Service published"),
        onError: (err) => toast.error(errorMessage(err, "Could not update service")),
      },
    );
  }

  function handleToggleFeatured(plan: Plan) {
    toggleFeatured.mutate(plan.id, {
      onSuccess: () =>
        toast.success(plan.is_featured ? "Removed featured badge" : "Marked as most popular"),
      onError: (err) => toast.error(errorMessage(err, "Could not update plan")),
    });
  }

  function confirmDelete() {
    if (!pendingDelete) return;
    const target = pendingDelete;
    if (target.kind === "service") {
      removeService.mutate(target.id, {
        onSuccess: () => {
          toast.success(`Service "${target.name}" deleted`);
          setPendingDelete(null);
        },
        onError: (err) => toast.error(errorMessage(err, "Could not delete service")),
      });
    } else {
      removePlan.mutate(target.id, {
        onSuccess: () => {
          toast.success(`Plan "${target.name}" deleted`);
          setPendingDelete(null);
        },
        onError: (err) => toast.error(errorMessage(err, "Could not delete plan")),
      });
    }
  }

  const deleting = removeService.isPending || removePlan.isPending;

  return (
    <AdminPage
      title="Catalogue"
      description="Repair services and subscription plans shown on the public website."
      actions={
        <>
          <Button variant="outline" onClick={() => setPlanDialog({ plan: null })}>
            <Plus /> New plan
          </Button>
          <Button onClick={() => setServiceDialog({ service: null })}>
            <Plus /> New service
          </Button>
        </>
      }
    >
      <div className="grid gap-4 sm:grid-cols-3">
        <StatCard
          label="Services live"
          value={`${activeServices}/${services.length}`}
          hint="Published on the website"
          icon={Wrench}
          tone="success"
        />
        <StatCard
          label="Pricing plans"
          value={String(plans.length)}
          hint={plans.some((p) => p.is_featured) ? "One featured plan" : "No featured plan"}
          icon={Layers}
        />
        <StatCard
          label="Entry price"
          value={entryPrice != null ? `${currency(entryPrice)}/mo` : "-"}
          hint="Lowest monthly plan"
          icon={CircleDollarSign}
        />
      </div>

      <Tabs defaultValue="services" className="w-full">
        <TabsList>
          <TabsTrigger value="services">Repair services</TabsTrigger>
          <TabsTrigger value="plans">Pricing plans</TabsTrigger>
        </TabsList>

        <TabsContent value="services" className="mt-5">
          {servicesQuery.isError ? (
            <LoadError label="services" onRetry={() => void servicesQuery.refetch()} />
          ) : services.length === 0 && !servicesQuery.isLoading ? (
            <EmptyState
              icon={Wrench}
              title="No services yet"
              description="Add your first repair service to publish it in the public catalogue and on the landing page."
              action={
                <Button onClick={() => setServiceDialog({ service: null })}>
                  <Plus /> New service
                </Button>
              }
            />
          ) : (
            <div className="surface-panel overflow-x-auto">
              <Table>
                <TableHeader>
                  <TableRow>
                    <TableHead>Service</TableHead>
                    <TableHead>Starting price</TableHead>
                    <TableHead>Turnaround</TableHead>
                    <TableHead>SLA</TableHead>
                    <TableHead>Status</TableHead>
                    <TableHead className="text-right">Actions</TableHead>
                  </TableRow>
                </TableHeader>
                <TableBody>
                  {servicesQuery.isLoading ? (
                    <TableRow>
                      <TableCell colSpan={6} className="py-10 text-center text-sm text-muted-foreground">
                        Loading services…
                      </TableCell>
                    </TableRow>
                  ) : (
                    services.map((service) => (
                      <TableRow key={service.id}>
                        <TableCell className="max-w-[320px] whitespace-normal">
                          <p className="font-medium text-foreground">{service.title}</p>
                          {service.description && (
                            <p className="mt-1 line-clamp-2 text-xs text-muted-foreground">
                              {service.description}
                            </p>
                          )}
                        </TableCell>
                        <TableCell className="tabular-nums">
                          {service.price != null ? currency(Number(service.price)) : "Custom"}
                        </TableCell>
                        <TableCell>{service.turnaround ?? "-"}</TableCell>
                        <TableCell>{service.sla ?? "-"}</TableCell>
                        <TableCell>
                          <Badge variant={service.is_active ? "success" : "outline"}>
                            {service.is_active ? "Published" : "Hidden"}
                          </Badge>
                        </TableCell>
                        <TableCell>
                          <div className="flex justify-end gap-1">
                            <Button
                              variant="ghost"
                              size="icon-sm"
                              title={service.is_active ? "Hide from website" : "Publish service"}
                              aria-label={service.is_active ? "Hide from website" : "Publish service"}
                              disabled={toggleService.isPending}
                              onClick={() => handleToggleService(service)}
                            >
                              <Power />
                            </Button>
                            <Button
                              variant="ghost"
                              size="icon-sm"
                              title="Edit service"
                              aria-label="Edit service"
                              onClick={() => setServiceDialog({ service })}
                            >
                              <Pencil />
                            </Button>
                            <Button
                              variant="ghost"
                              size="icon-sm"
                              className="text-destructive hover:text-destructive"
                              title="Delete service"
                              aria-label="Delete service"
                              onClick={() =>
                                setPendingDelete({
                                  kind: "service",
                                  id: service.id,
                                  name: service.title,
                                })
                              }
                            >
                              <Trash2 />
                            </Button>
                          </div>
                        </TableCell>
                      </TableRow>
                    ))
                  )}
                </TableBody>
              </Table>
            </div>
          )}
        </TabsContent>

        <TabsContent value="plans" className="mt-5">
          {plansQuery.isError ? (
            <LoadError label="pricing plans" onRetry={() => void plansQuery.refetch()} />
          ) : plans.length === 0 && !plansQuery.isLoading ? (
            <EmptyState
              icon={Layers}
              title="No pricing plans yet"
              description="Create a plan to show subscriptions and pricing on the landing page."
              action={
                <Button onClick={() => setPlanDialog({ plan: null })}>
                  <Plus /> New plan
                </Button>
              }
            />
          ) : (
            <div className="surface-panel overflow-x-auto">
              <Table>
                <TableHeader>
                  <TableRow>
                    <TableHead>Plan</TableHead>
                    <TableHead>Monthly price</TableHead>
                    <TableHead>Features</TableHead>
                    <TableHead>Order</TableHead>
                    <TableHead>Highlight</TableHead>
                    <TableHead className="text-right">Actions</TableHead>
                  </TableRow>
                </TableHeader>
                <TableBody>
                  {plansQuery.isLoading ? (
                    <TableRow>
                      <TableCell colSpan={6} className="py-10 text-center text-sm text-muted-foreground">
                        Loading plans…
                      </TableCell>
                    </TableRow>
                  ) : (
                    plans.map((plan) => (
                      <TableRow key={plan.id}>
                        <TableCell className="max-w-[260px] whitespace-normal">
                          <p className="font-medium text-foreground">{plan.name}</p>
                          {plan.tagline && (
                            <p className="mt-1 text-xs text-muted-foreground">{plan.tagline}</p>
                          )}
                        </TableCell>
                        <TableCell className="tabular-nums">
                          {Number(plan.price_monthly) === 0
                            ? "Free"
                            : `${currency(Number(plan.price_monthly))}/mo`}
                        </TableCell>
                        <TableCell>{plan.features?.length ?? 0} listed</TableCell>
                        <TableCell className="tabular-nums">{plan.sort_order ?? 0}</TableCell>
                        <TableCell>
                          {plan.is_featured ? (
                            <Badge variant="soft">
                              <Star /> Featured
                            </Badge>
                          ) : (
                            <span className="text-xs text-muted-foreground">-</span>
                          )}
                        </TableCell>
                        <TableCell>
                          <div className="flex justify-end gap-1">
                            <Button
                              variant="ghost"
                              size="icon-sm"
                              title={plan.is_featured ? "Remove featured badge" : "Mark as featured"}
                              aria-label={plan.is_featured ? "Remove featured badge" : "Mark as featured"}
                              disabled={toggleFeatured.isPending}
                              onClick={() => handleToggleFeatured(plan)}
                            >
                              <Star />
                            </Button>
                            <Button
                              variant="ghost"
                              size="icon-sm"
                              title="Edit plan"
                              aria-label="Edit plan"
                              onClick={() => setPlanDialog({ plan })}
                            >
                              <Pencil />
                            </Button>
                            <Button
                              variant="ghost"
                              size="icon-sm"
                              className="text-destructive hover:text-destructive"
                              title="Delete plan"
                              aria-label="Delete plan"
                              onClick={() =>
                                setPendingDelete({ kind: "plan", id: plan.id, name: plan.name })
                              }
                            >
                              <Trash2 />
                            </Button>
                          </div>
                        </TableCell>
                      </TableRow>
                    ))
                  )}
                </TableBody>
              </Table>
            </div>
          )}
        </TabsContent>
      </Tabs>

      {serviceDialog && (
        <ServiceDialog
          key={serviceDialog.service?.id ?? "new-service"}
          service={serviceDialog.service}
          onClose={() => setServiceDialog(null)}
        />
      )}
      {planDialog && (
        <PlanDialog
          key={planDialog.plan?.id ?? "new-plan"}
          plan={planDialog.plan}
          onClose={() => setPlanDialog(null)}
        />
      )}

      <AlertDialog
        open={pendingDelete != null}
        onOpenChange={(next) => {
          if (!next && !deleting) setPendingDelete(null);
        }}
      >
        <AlertDialogContent>
          <AlertDialogHeader>
            <AlertDialogTitle>
              Delete {pendingDelete?.kind === "plan" ? "pricing plan" : "service"}?
            </AlertDialogTitle>
            <AlertDialogDescription>
              "{pendingDelete?.name}" will be removed permanently. You can hide a service instead
              to keep it out of the public catalogue without deleting it.
            </AlertDialogDescription>
          </AlertDialogHeader>
          <AlertDialogFooter>
            <AlertDialogCancel disabled={deleting}>Cancel</AlertDialogCancel>
            <AlertDialogAction
              disabled={deleting}
              onClick={(event) => {
                event.preventDefault();
                confirmDelete();
              }}
            >
              {deleting ? <Loader2 className="animate-spin" /> : <Trash2 />}
              {deleting ? "Deleting." : "Delete"}
            </AlertDialogAction>
          </AlertDialogFooter>
        </AlertDialogContent>
      </AlertDialog>
    </AdminPage>
  );
}
