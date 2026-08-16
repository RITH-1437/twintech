import { api } from "@/lib/api/client";
import { ENDPOINTS } from "@/lib/api/endpoints";
import type { CreatePaymentRequest, Payment } from "@/types";

export const paymentService = {
  async list(): Promise<Payment[]> {
    return api<Payment[]>(ENDPOINTS.payments.list, { auth: true });
  },

  async byId(id: number): Promise<Payment> {
    return api<Payment>(ENDPOINTS.payments.byId(id), { auth: true });
  },

  async byOrder(orderId: number): Promise<Payment[]> {
    return api<Payment[]>(ENDPOINTS.payments.byOrder(orderId), { auth: true });
  },

  async create(payload: CreatePaymentRequest): Promise<Payment> {
    return api<Payment>(ENDPOINTS.payments.create, {
      method: "POST",
      auth: true,
      body: payload,
    });
  },

  async confirm(id: number): Promise<Payment> {
    return api<Payment>(ENDPOINTS.payments.confirm(id), { method: "PUT", auth: true });
  },

  async refund(id: number): Promise<Payment> {
    return api<Payment>(ENDPOINTS.payments.refund(id), { method: "PUT", auth: true });
  },
};
