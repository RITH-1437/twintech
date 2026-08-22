import { createFileRoute } from "@tanstack/react-router";
import { requireAuth } from "@/lib/auth-guards";
import { Check, Minus, ShieldCheck, Trash2, UserCog, Users } from "lucide-react";
import { AdminPage } from "@/components/dash/workspace-page";
import { StatCard } from "@/components/shared/stat-card";
import { Badge } from "@/components/ui/badge";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { Label } from "@/components/ui/label";
import {
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from "@/components/ui/select";
import { useRole } from "@/components/providers/role-provider";
import { permissionLabels, permissionOrder, roleMeta, roleOrder } from "@/lib/roles";
import {
  useAssignRole,
  useAvailableRoles,
  useRemoveRole,
  useUserRoles,
} from "@/hooks/queries/use-user-roles";
import { ApiError } from "@/lib/api/client";
import { seo } from "@/lib/seo";
import { toast } from "sonner";
import { useState } from "react";
import type { Role } from "@/types";

export const Route = createFileRoute("/admin/roles")({
  head: seo(
    "Roles & access — TwinTech Admin",
    "Role-based access control matrix for owners, managers, technicians, cashiers and customers.",
  ),
  beforeLoad: () => requireAuth(),
  component: AdminRoles,
});

function AdminRoles() {
  const { role, setRole } = useRole();
  const { data: available } = useAvailableRoles();
  const { data: assignments, isLoading } = useUserRoles({ per_page: 50 });
  const assign = useAssignRole();
  const remove = useRemoveRole();
  const [userId, setUserId] = useState("");
  const [selectedRole, setSelectedRole] = useState<Role>("customer");

  const rows = assignments ?? [];

  async function handleAssign(e: React.FormEvent<HTMLFormElement>) {
    e.preventDefault();
    const id = Number(userId);
    if (!id) {
      toast.error("Enter a valid user id");
      return;
    }
    try {
      await assign.mutateAsync({ userId: id, role: selectedRole });
      toast.success(`Role ${selectedRole} assigned to user ${id}`);
      setUserId("");
    } catch (err) {
      if (err instanceof ApiError) toast.error(err.message);
      else toast.error("Failed to assign role");
    }
  }

  async function handleRemove(id: number) {
    try {
      await remove.mutateAsync(id);
      toast.success("Role assignment removed");
    } catch (err) {
      if (err instanceof ApiError) toast.error(err.message);
      else toast.error("Failed to remove role");
    }
  }

  return (
    <AdminPage
      title="Roles & access"
      crumb="Roles"
      description="Least-privilege defaults. Switching role instantly changes navigation and page access in this demo."
    >
      <div className="grid gap-4 sm:grid-cols-3">
        <StatCard
          label="Roles defined"
          value={String(roleOrder.length)}
          hint="Least-privilege defaults"
          icon={UserCog}
        />
        <StatCard
          label="Permission scopes"
          value={String(permissionOrder.length)}
          hint="Module-level"
          icon={ShieldCheck}
          tone="success"
        />
        <StatCard
          label="Active role"
          value={roleMeta[role].label}
          hint="Applies to this session"
          icon={Users}
        />
      </div>

      <div className="grid gap-4 lg:grid-cols-5">
        {roleOrder.map((r) => (
          <button
            key={r}
            type="button"
            onClick={() => {
              setRole(r);
              toast.success(`Now browsing as ${roleMeta[r].label}`);
            }}
            className={`surface-panel p-4 text-left transition-colors hover:border-primary/50 ${
              r === role ? "border-primary ring-1 ring-primary/30" : ""
            }`}
          >
            <div className="flex items-center justify-between gap-2">
              <span className="text-sm font-semibold text-foreground">{roleMeta[r].label}</span>
              {r === role && <Badge variant="soft">Active</Badge>}
            </div>
            <p className="mt-1.5 text-xs leading-relaxed text-muted-foreground">
              {roleMeta[r].description}
            </p>
            <p className="mt-3 text-[11px] font-medium tracking-wide text-primary uppercase">
              {roleMeta[r].permissions.length} scopes
            </p>
          </button>
        ))}
      </div>

      <div className="surface-panel overflow-x-auto">
        <table className="w-full min-w-[720px] text-sm">
          <thead>
            <tr className="border-b border-border bg-muted/50 text-left">
              <th className="px-4 py-3 text-xs font-semibold tracking-wide text-muted-foreground uppercase">
                Permission scope
              </th>
              {roleOrder.map((r) => (
                <th
                  key={r}
                  className="px-4 py-3 text-center text-xs font-semibold tracking-wide text-muted-foreground uppercase"
                >
                  {roleMeta[r].label}
                </th>
              ))}
            </tr>
          </thead>
          <tbody>
            {permissionOrder.map((permission) => (
              <tr
                key={permission}
                className="border-b border-border last:border-0 hover:bg-muted/40"
              >
                <td className="px-4 py-3.5 font-medium text-foreground">
                  {permissionLabels[permission]}
                </td>
                {roleOrder.map((r) => {
                  const granted = roleMeta[r].permissions.includes(permission);
                  return (
                    <td key={r} className="px-4 py-3.5 text-center">
                      {granted ? (
                        <Check className="mx-auto size-4 text-success" aria-label="Granted" />
                      ) : (
                        <Minus
                          className="mx-auto size-4 text-muted-foreground"
                          aria-label="Not granted"
                        />
                      )}
                    </td>
                  );
                })}
              </tr>
            ))}
          </tbody>
        </table>
      </div>

      <div className="surface-panel p-6">
        <h2 className="text-sm font-semibold text-foreground">Assign a role</h2>
        <p className="mt-1 text-xs text-muted-foreground">
          Attach a role to a user id. Available roles: {(available ?? []).join(", ")}.
        </p>
        <form className="mt-4 flex flex-wrap items-end gap-3" onSubmit={handleAssign}>
          <div className="grid gap-2">
            <Label htmlFor="userId">User id</Label>
            <Input
              id="userId"
              type="number"
              min="1"
              placeholder="e.g. 3"
              value={userId}
              onChange={(e) => setUserId(e.target.value)}
              className="w-40"
            />
          </div>
          <div className="grid gap-2">
            <Label htmlFor="role">Role</Label>
            <Select value={selectedRole} onValueChange={(v) => setSelectedRole(v as Role)}>
              <SelectTrigger id="role" className="w-44">
                <SelectValue />
              </SelectTrigger>
              <SelectContent>
                {(available ?? roleOrder).map((r) => (
                  <SelectItem key={r} value={r}>
                    {roleMeta[r as Role]?.label ?? r}
                  </SelectItem>
                ))}
              </SelectContent>
            </Select>
          </div>
          <Button type="submit" disabled={assign.isPending}>
            {assign.isPending ? "Assigning…" : "Assign role"}
          </Button>
        </form>
      </div>

      <div className="surface-panel overflow-hidden">
        <div className="border-b border-border px-4 py-3">
          <h2 className="text-sm font-semibold text-foreground">User role assignments</h2>
        </div>
        <div className="overflow-x-auto">
          <table className="w-full min-w-[560px] text-sm">
            <thead>
              <tr className="border-b border-border bg-muted/50 text-left">
                <th className="px-4 py-3 text-xs font-semibold tracking-wide text-muted-foreground uppercase">
                  ID
                </th>
                <th className="px-4 py-3 text-xs font-semibold tracking-wide text-muted-foreground uppercase">
                  User
                </th>
                <th className="px-4 py-3 text-xs font-semibold tracking-wide text-muted-foreground uppercase">
                  Role
                </th>
                <th className="px-4 py-3 text-xs font-semibold tracking-wide text-muted-foreground uppercase">
                  Assigned
                </th>
                <th className="px-4 py-3 text-xs font-semibold tracking-wide text-muted-foreground uppercase" />
              </tr>
            </thead>
            <tbody>
              {isLoading &&
                Array.from({ length: 5 }).map((_, i) => (
                  <tr key={i} className="border-b border-border last:border-0">
                    <td className="px-4 py-3.5">
                      <div className="h-4 w-8 animate-pulse rounded bg-muted" />
                    </td>
                    <td className="px-4 py-3.5">
                      <div className="h-4 w-16 animate-pulse rounded bg-muted" />
                    </td>
                    <td className="px-4 py-3.5">
                      <div className="h-4 w-20 animate-pulse rounded bg-muted" />
                    </td>
                    <td className="px-4 py-3.5">
                      <div className="h-4 w-24 animate-pulse rounded bg-muted" />
                    </td>
                    <td className="px-4 py-3.5" />
                  </tr>
                ))}
              {!isLoading &&
                rows.map((a) => (
                  <tr key={a.id} className="border-b border-border last:border-0 hover:bg-muted/40">
                    <td className="px-4 py-3.5 font-mono text-xs text-muted-foreground">{a.id}</td>
                    <td className="px-4 py-3.5 font-medium text-foreground">{a.user_id}</td>
                    <td className="px-4 py-3.5">
                      <Badge variant="soft">{a.role}</Badge>
                    </td>
                    <td className="px-4 py-3.5 text-muted-foreground">
                      {a.created_at ? new Date(a.created_at).toLocaleDateString() : "—"}
                    </td>
                    <td className="px-4 py-3.5 text-right">
                      <Button
                        variant="ghost"
                        size="sm"
                        className="text-destructive"
                        onClick={() => handleRemove(a.id)}
                        disabled={remove.isPending}
                      >
                        <Trash2 /> Remove
                      </Button>
                    </td>
                  </tr>
                ))}
              {!isLoading && rows.length === 0 && (
                <tr>
                  <td colSpan={5} className="px-4 py-6 text-center text-sm text-muted-foreground">
                    No role assignments yet.
                  </td>
                </tr>
              )}
            </tbody>
          </table>
        </div>
      </div>
    </AdminPage>
  );
}
