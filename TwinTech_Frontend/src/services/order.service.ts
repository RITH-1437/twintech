import { api } from "@/lib/api/client";
import { ENDPOINTS } from "@/lib/api/endpoints";
import type { CheckoutRequest, Order, OrderDetail, OrderItem } from "@/types";

export const orderService = {
  async myOrders(): Promise<Order[]> {
    return api<Order[]>(ENDPOINTS.orders.me, { auth: true });
  },

  async list(): Promise<Order[]> {
    return api<Order[]>(ENDPOINTS.orders.list, { auth: true });
  },

  async byId(id: number): Promise<OrderDetail> {
    return api<OrderDetail>(ENDPOINTS.orders.byId(id), { auth: true });
  },

  async byNumber(orderNumber: string): Promise<OrderDetail> {
    return api<OrderDetail>(ENDPOINTS.orders.byNumber(orderNumber), { auth: true });
  },

  async checkout(payload: CheckoutRequest): Promise<OrderDetail> {
    return api<OrderDetail>(ENDPOINTS.orders.checkout, {
      method: "POST",
      auth: true,
      body: payload,
    });
  },

  async cancel(id: number): Promise<Order> {
    return api<Order>(ENDPOINTS.orders.cancel(id), { method: "PUT", auth: true });
  },

  async items(orderId: number): Promise<OrderItem[]> {
    return api<OrderItem[]>(ENDPOINTS.orders.items(orderId), { auth: true });
  },
};
