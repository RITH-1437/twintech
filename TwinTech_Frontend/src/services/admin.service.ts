import { api, apiRaw } from "@/lib/api/client";
import { ENDPOINTS } from "@/lib/api/endpoints";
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
  Report,
  ReportType,
  WarrantyClaim,
} from "@/types";

type PendingReviews = {
  data: ProductReview[];
  pagination: { current_page: number; per_page: number; total: number; last_page: number };
};

export const adminService = {
  async coupons(): Promise<Coupon[]> {
    return api<Coupon[]>(ENDPOINTS.coupons.list, { auth: true });
  },

  async appointments(): Promise<Appointment[]> {
    return api<Appointment[]>(ENDPOINTS.appointments.list, { auth: true });
  },

  async updateAppointment(id: number, action: "confirm" | "cancel"): Promise<Appointment> {
    return api<Appointment>(
      action === "confirm" ? ENDPOINTS.appointments.confirm(id) : ENDPOINTS.appointments.cancel(id),
      { auth: true, method: "PUT" },
    );
  },

  async pendingReviews(params?: { per_page?: number; page?: number }): Promise<PendingReviews> {
    const envelope = await apiRaw<PendingReviews>(ENDPOINTS.reviews.pending, { auth: true, params });

    return envelope.data;
  },

  async moderateReview(id: number, action: "approve" | "reject"): Promise<ProductReview> {
    return api<ProductReview>(
      action === "approve" ? ENDPOINTS.reviews.approve(id) : ENDPOINTS.reviews.reject(id),
      { auth: true, method: "PUT" },
    );
  },

  async orders(params?: { status?: string; per_page?: number; page?: number }): Promise<Order[]> {
    return api<Order[]>(ENDPOINTS.orders.list, { auth: true, params });
  },

  async inventory(params?: { per_page?: number; page?: number }): Promise<InventoryItem[]> {
    return api<InventoryItem[]>(ENDPOINTS.inventory.list, { auth: true, params });
  },

  async lowStock(): Promise<InventoryItem[]> {
    return api<InventoryItem[]>(ENDPOINTS.inventory.lowStock, { auth: true });
  },

  async customers(params?: { per_page?: number; page?: number }): Promise<Customer[]> {
    return api<Customer[]>(ENDPOINTS.customers.list, { auth: true, params });
  },

  async employees(params?: { per_page?: number; page?: number }): Promise<Employee[]> {
    return api<Employee[]>(ENDPOINTS.employees.list, { auth: true, params });
  },

  async warrantyClaims(): Promise<WarrantyClaim[]> {
    return api<WarrantyClaim[]>(ENDPOINTS.warrantyClaims.list, { auth: true });
  },

  async reports(params?: {
    status?: string;
    format?: string;
    scope?: string;
    date_from?: string;
    date_to?: string;
  }): Promise<Report[]> {
    return api<Report[]>(ENDPOINTS.reports.list, { auth: true, params });
  },

  async reportTypes(): Promise<ReportType[]> {
    return api<ReportType[]>(ENDPOINTS.reports.types, { auth: true });
  },

  async createReport(payload: {
    name: string;
    format: "pdf" | "excel" | "csv";
    scope?: string;
    period?: string;
  }): Promise<Report> {
    return api<Report>(ENDPOINTS.reports.list, { auth: true, method: "POST", body: payload });
  },

  async reportDownload(
    id: number,
  ): Promise<{ file_url: string; report_code: string; name: string; format: string }> {
    return api(ENDPOINTS.reports.download(id), { auth: true });
  },

  async auditLogs(params?: {
    actor_id?: number;
    action?: string;
    entity_type?: string;
    severity?: string;
    date_from?: string;
    date_to?: string;
  }): Promise<AuditLog[]> {
    return api<AuditLog[]>(ENDPOINTS.auditLogs.list, { auth: true, params });
  },

  async analyticsSummary(): Promise<AnalyticsSummary> {
    return api<AnalyticsSummary>(ENDPOINTS.analytics.summary, { auth: true });
  },
};
