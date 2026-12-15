import { useMutation, useQuery, useQueryClient } from "@tanstack/react-query";
import { apiRaw, type PaginationMeta } from "@/lib/api/client";
import { ENDPOINTS } from "@/lib/api/endpoints";
import { adminService } from "@/services/admin.service";
import type {
  AnalyticsSummary,
  AuditLog,
  Appointment,
  Coupon,
  Customer,
  Employee,
  InventoryItem,
  Order,
  ProductReview,
  PurchaseOrder,
  Report,
  ReportType,
  Supplier,
  WarrantyClaim,
} from "@/types";

export const adminKeys = {
  orders: ["admin", "orders"] as const,
  inventory: ["admin", "inventory"] as const,
  lowStock: ["admin", "inventory", "low-stock"] as const,
  customers: ["admin", "customers"] as const,
  employees: ["admin", "employees"] as const,
  warrantyClaims: ["admin", "warranty-claims"] as const,
  reports: ["admin", "reports"] as const,
  reportTypes: ["admin", "reports", "types"] as const,
  auditLogs: ["admin", "audit-logs"] as const,
  analytics: ["admin", "analytics"] as const,
  coupons: ["admin", "coupons"] as const,
  suppliers: ["admin", "suppliers"] as const,
  technicians: ["admin", "technicians"] as const,
  purchaseOrders: ["admin", "purchase-orders"] as const,
  reviews: ["admin", "reviews"] as const,
  appointments: ["admin", "appointments"] as const,
};

type PaginatedResult<T> = { data: T[]; meta: PaginationMeta };

async function paginated<T>(
  path: string,
  params?: Record<string, string | number | boolean | undefined | null>,
): Promise<PaginatedResult<T>> {
  const envelope = await apiRaw<T[]>(path, { auth: true, params });
  return {
    data: envelope.data,
    meta: envelope.meta ?? { page: 1, per_page: 20, total: 0, last_page: 1 },
  };
}

export function useAdminOrders(params?: { status?: string; per_page?: number; page?: number }) {
  return useQuery({
    queryKey: [...adminKeys.orders, params],
    queryFn: () => paginated<Order>(ENDPOINTS.orders.list, params),
  });
}

export function useAdminInventory(params?: { per_page?: number; page?: number }) {
  return useQuery({
    queryKey: [...adminKeys.inventory, params],
    queryFn: () => paginated<InventoryItem>(ENDPOINTS.inventory.list, params),
  });
}

export function useAdminLowStock() {
  return useQuery({
    queryKey: adminKeys.lowStock,
    queryFn: () => apiRaw<InventoryItem[]>(ENDPOINTS.inventory.lowStock, { auth: true }),
  });
}

export function useAdminCustomers(params?: { per_page?: number; page?: number }) {
  return useQuery({
    queryKey: [...adminKeys.customers, params],
    queryFn: () => paginated<Customer>(ENDPOINTS.customers.list, params),
  });
}

export function useAdminEmployees(params?: { per_page?: number; page?: number }) {
  return useQuery({
    queryKey: [...adminKeys.employees, params],
    queryFn: () => paginated<Employee>(ENDPOINTS.employees.list, params),
  });
}

export function useAdminWarrantyClaims() {
  return useQuery({
    queryKey: adminKeys.warrantyClaims,
    queryFn: () => adminService.warrantyClaims(),
  });
}

export function useAdminReports(params?: {
  status?: string;
  format?: string;
  scope?: string;
  date_from?: string;
  date_to?: string;
}) {
  return useQuery({
    queryKey: [...adminKeys.reports, params],
    queryFn: () => adminService.reports(params),
  });
}

export function useReportTypes() {
  return useQuery({
    queryKey: adminKeys.reportTypes,
    queryFn: () => adminService.reportTypes(),
  });
}

export function useCreateReport() {
  const queryClient = useQueryClient();
  return useMutation({
    mutationFn: (payload: {
      name: string;
      format: "pdf" | "excel" | "csv";
      scope?: string;
      period?: string;
    }) => adminService.createReport(payload),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: adminKeys.reports });
    },
  });
}

export function useAdminAuditLogs(params?: {
  actor_id?: number;
  action?: string;
  entity_type?: string;
  severity?: string;
  date_from?: string;
  date_to?: string;
}) {
  return useQuery({
    queryKey: [...adminKeys.auditLogs, params],
    queryFn: () => adminService.auditLogs(params),
  });
}

export function useAnalyticsSummary() {
  return useQuery({
    queryKey: adminKeys.analytics,
    queryFn: () => adminService.analyticsSummary(),
  });
}

export function useAdminCoupons() {
  return useQuery({
    queryKey: adminKeys.coupons,
    queryFn: () => adminService.coupons(),
  });
}

export function useAdminSuppliers(params?: { per_page?: number; page?: number }) {
  return useQuery({
    queryKey: [...adminKeys.suppliers, params],
    queryFn: () => paginated<Supplier>(ENDPOINTS.suppliers.list, params),
  });
}

export function useAdminTechnicians() {
  return useQuery({
    queryKey: adminKeys.technicians,
    queryFn: () => apiRaw<Employee[]>(ENDPOINTS.employees.technicians, { auth: true }),
  });
}

export function useAdminPurchaseOrders() {
  return useQuery({
    queryKey: adminKeys.purchaseOrders,
    queryFn: () => apiRaw<PurchaseOrder[]>(ENDPOINTS.purchaseOrders.list, { auth: true }),
  });
}

export function useAdminPendingReviews(params?: { per_page?: number; page?: number }) {
  return useQuery({
    queryKey: [...adminKeys.reviews, params],
    queryFn: () => adminService.pendingReviews(params),
  });
}

export function useModerateReview() {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ id, action }: { id: number; action: "approve" | "reject" }) =>
      adminService.moderateReview(id, action),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: adminKeys.reviews });
    },
  });
}

export function useAdminAppointments() {
  return useQuery({
    queryKey: adminKeys.appointments,
    queryFn: () => adminService.appointments(),
  });
}

export function useUpdateAppointment() {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ id, action }: { id: number; action: "confirm" | "cancel" }) =>
      adminService.updateAppointment(id, action),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: adminKeys.appointments });
    },
  });
}
