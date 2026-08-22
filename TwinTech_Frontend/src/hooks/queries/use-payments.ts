import { useMutation, useQuery, useQueryClient } from "@tanstack/react-query";
import { paymentService } from "@/services/payment.service";
import { api } from "@/lib/api/client";
import { ENDPOINTS } from "@/lib/api/endpoints";
import type { CreatePaymentRequest, Payment, PaywayBatch, PaywayWebhook } from "@/types";

export const paymentKeys = {
  all: ["payments"] as const,
  detail: (id: number) => ["payments", "detail", id] as const,
  byOrder: (orderId: number) => ["payments", "order", orderId] as const,
  paywayBatches: ["payway", "batches"] as const,
  paywayWebhooks: ["payway", "webhooks"] as const,
};

export function usePayments() {
  return useQuery({
    queryKey: paymentKeys.all,
    queryFn: () => paymentService.list(),
  });
}

export function usePayment(id: number | undefined) {
  return useQuery({
    queryKey: paymentKeys.detail(id ?? 0),
    queryFn: () => paymentService.byId(id as number),
    enabled: id !== undefined && id !== null,
  });
}

export function usePaymentsByOrder(orderId: number | undefined) {
  return useQuery({
    queryKey: paymentKeys.byOrder(orderId ?? 0),
    queryFn: () => paymentService.byOrder(orderId as number),
    enabled: orderId !== undefined && orderId !== null,
  });
}

export function useCreatePayment() {
  const qc = useQueryClient();
  return useMutation({
    mutationFn: (payload: CreatePaymentRequest) => paymentService.create(payload),
    onSuccess: () => qc.invalidateQueries({ queryKey: paymentKeys.all }),
  });
}

export function useConfirmPayment() {
  const qc = useQueryClient();
  return useMutation({
    mutationFn: (id: number) => paymentService.confirm(id),
    onSuccess: () => qc.invalidateQueries({ queryKey: paymentKeys.all }),
  });
}

export function usePaywayBatches() {
  return useQuery({
    queryKey: paymentKeys.paywayBatches,
    queryFn: () => api<PaywayBatch[]>(ENDPOINTS.payway.batches, { auth: true }),
  });
}

export function usePaywayWebhooks() {
  return useQuery({
    queryKey: paymentKeys.paywayWebhooks,
    queryFn: () => api<PaywayWebhook[]>(ENDPOINTS.payway.webhooks, { auth: true }),
  });
}
