import { useMutation, useQuery, useQueryClient } from "@tanstack/react-query";
import { userRoleService } from "@/services/user-role.service";
import type { Role } from "@/types";

export const userRoleKeys = {
  all: ["user-roles"] as const,
  available: ["roles", "available"] as const,
};

export function useAvailableRoles() {
  return useQuery({
    queryKey: userRoleKeys.available,
    queryFn: () => userRoleService.available(),
  });
}

export function useUserRoles(params?: { per_page?: number; page?: number }) {
  return useQuery({
    queryKey: [...userRoleKeys.all, params],
    queryFn: () => userRoleService.list(params),
  });
}

export function useAssignRole() {
  const queryClient = useQueryClient();
  return useMutation({
    mutationFn: ({ userId, role }: { userId: number; role: Role }) =>
      userRoleService.assign(userId, role),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: userRoleKeys.all });
    },
  });
}

export function useRemoveRole() {
  const queryClient = useQueryClient();
  return useMutation({
    mutationFn: (id: number) => userRoleService.remove(id),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: userRoleKeys.all });
    },
  });
}
