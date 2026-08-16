import { createContext, useCallback, useContext, useEffect, useMemo, useState } from "react";
import type { ReactNode } from "react";
import { can, roleMeta, roleOrder, type Permission, type Role } from "@/lib/roles";
import { useAuth } from "@/lib/auth/auth-context";

const STORAGE_KEY = "twintech.role";

type RoleContextValue = {
  role: Role;
  setRole: (role: Role) => void;
  can: (permission?: Permission | null) => boolean;
  label: string;
  availableRoles: Role[];
};

const RoleContext = createContext<RoleContextValue | null>(null);

function isRole(value: string | null): value is Role {
  return !!value && value in roleMeta;
}

function highestRole(roles: Role[]): Role | null {
  for (const r of roleOrder) {
    if (roles.includes(r)) return r;
  }
  return null;
}

export function RoleProvider({ children }: { children: ReactNode }) {
  const { roles: authRoles, status } = useAuth();
  const [role, setRoleState] = useState<Role>("owner");

  const availableRoles = useMemo<Role[]>(() => {
    if (status !== "authenticated") return [];
    const derived = authRoles.filter((r): r is Role => isRole(r));
    return derived.length > 0 ? derived : ["customer"];
  }, [authRoles, status]);

  useEffect(() => {
    if (status !== "authenticated") return;
    const stored = window.localStorage.getItem(STORAGE_KEY);
    if (isRole(stored) && availableRoles.includes(stored)) {
      setRoleState(stored);
      return;
    }
    const derived = highestRole(availableRoles);
    if (derived) setRoleState(derived);
  }, [availableRoles, status]);

  const setRole = useCallback(
    (next: Role) => {
      if (!availableRoles.includes(next)) return;
      setRoleState(next);
      window.localStorage.setItem(STORAGE_KEY, next);
    },
    [availableRoles],
  );

  const value = useMemo<RoleContextValue>(
    () => ({
      role,
      setRole,
      can: (permission) => can(role, permission),
      label: roleMeta[role].label,
      availableRoles,
    }),
    [role, setRole, availableRoles],
  );

  return <RoleContext.Provider value={value}>{children}</RoleContext.Provider>;
}

export function useRole() {
  const ctx = useContext(RoleContext);
  if (!ctx) throw new Error("useRole must be used inside <RoleProvider>");
  return ctx;
}
