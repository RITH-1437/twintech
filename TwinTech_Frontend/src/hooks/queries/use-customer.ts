import { useMutation, useQuery, useQueryClient } from "@tanstack/react-query";
import { customerService } from "@/services/customer.service";

export const customerKeys = {
  warranties: ["customer", "warranties"] as const,
  warrantyClaims: ["customer", "warranty-claims"] as const,
  supportTickets: ["customer", "support-tickets"] as const,
  invoices: ["customer", "invoices"] as const,
  notifications: ["customer", "notifications"] as const,
};

export function useMyWarranties() {
  return useQuery({
    queryKey: customerKeys.warranties,
    queryFn: () => customerService.warranties(),
  });
}

export function useMyWarrantyClaims() {
  return useQuery({
    queryKey: customerKeys.warrantyClaims,
    queryFn: () => customerService.warrantyClaims(),
  });
}

export function useMySupportTickets() {
  return useQuery({
    queryKey: customerKeys.supportTickets,
    queryFn: () => customerService.supportTickets(),
  });
}

export function useMyInvoices() {
  return useQuery({
    queryKey: customerKeys.invoices,
    queryFn: () => customerService.invoices(),
  });
}

export function useMyNotifications() {
  return useQuery({
    queryKey: customerKeys.notifications,
    queryFn: () => customerService.notifications(),
  });
}

export function useMarkNotificationRead() {
  const queryClient = useQueryClient();
  return useMutation({
    mutationFn: (id: number) => customerService.markNotificationRead(id),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: customerKeys.notifications });
    },
  });
}

export function useMarkAllNotificationsRead() {
  const queryClient = useQueryClient();
  return useMutation({
    mutationFn: () => customerService.markAllNotificationsRead(),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: customerKeys.notifications });
    },
  });
}
