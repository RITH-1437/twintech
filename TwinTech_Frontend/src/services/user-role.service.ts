import { api } from "@/lib/api/client";
import { ENDPOINTS } from "@/lib/api/endpoints";
import type { Role, UserRole } from "@/types";

export const userRoleService = {
  async available(): Promise<string[]> {
    return api<string[]>(ENDPOINTS.roles.available, { auth: true });
  },

  async list(params?: { per_page?: number; page?: number }): Promise<UserRole[]> {
    return api<UserRole[]>(ENDPOINTS.roles.userRoles, { auth: true, params });
  },

  async assign(userId: number, role: Role): Promise<UserRole> {
    return api<UserRole>(ENDPOINTS.roles.assign(userId), {
      method: "POST",
      auth: true,
      body: { role },
    });
  },

  async remove(id: number): Promise<void> {
    await api<null>(`/user-roles/${id}`, { method: "DELETE", auth: true });
  },
};
