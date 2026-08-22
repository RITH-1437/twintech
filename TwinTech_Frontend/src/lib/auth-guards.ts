import { redirect } from "@tanstack/react-router";
import { getAuthState } from "@/lib/auth-store";
import { can, type Permission, type Role } from "@/lib/roles";

/**
 * Router-level auth guard for use in `beforeLoad`.
 * Reads auth state from the external store (synced by AuthProvider).
 */
export async function requireAuth() {
  const state = getAuthState();
  if (state.status === "unauthenticated") {
    throw redirect({ to: "/login" });
  }
  return state;
}

/**
 * Require one of the specified roles. Must be called after `requireAuth`.
 */
export async function requireRole(...allowedRoles: Role[]) {
  const state = await requireAuth();
  const hasRole = state.roles.some((r) => allowedRoles.includes(r as Role));
  if (!hasRole) {
    throw redirect({ to: "/login" });
  }
  return state;
}

/**
 * Require a specific permission based on the user's highest role.
 */
export async function requirePermission(permission: Permission) {
  const state = await requireAuth();
  const hasPermission = state.roles.some((r) => can(r as Role, permission));
  if (!hasPermission) {
    throw redirect({ to: "/login" });
  }
  return state;
}
