import { api } from "@/lib/api/client";
import { ENDPOINTS } from "@/lib/api/endpoints";
import type { Invoice, Notification, SupportTicket, Warranty, WarrantyClaim } from "@/types";

export const customerService = {
  async warranties(): Promise<Warranty[]> {
    return api<Warranty[]>(ENDPOINTS.warranties.me, { auth: true });
  },

  async warrantyClaims(): Promise<WarrantyClaim[]> {
    return api<WarrantyClaim[]>(ENDPOINTS.warrantyClaims.me, { auth: true });
  },

  async supportTickets(): Promise<SupportTicket[]> {
    return api<SupportTicket[]>(ENDPOINTS.supportTickets.me, { auth: true });
  },

  async invoices(): Promise<Invoice[]> {
    return api<Invoice[]>(ENDPOINTS.invoices.list, { auth: true });
  },

  async notifications(): Promise<Notification[]> {
    return api<Notification[]>(ENDPOINTS.notifications.me, { auth: true });
  },

  async markNotificationRead(id: number): Promise<Notification> {
    return api<Notification>(ENDPOINTS.notifications.markRead(id), { method: "PUT", auth: true });
  },

  async markAllNotificationsRead(): Promise<{ updated: number }> {
    return api<{ updated: number }>(ENDPOINTS.notifications.readAll, { method: "PUT", auth: true });
  },
};
