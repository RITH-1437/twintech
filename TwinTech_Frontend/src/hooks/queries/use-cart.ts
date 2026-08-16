import { useMutation, useQuery, useQueryClient } from "@tanstack/react-query";
import { cartService } from "@/services/cart.service";
import { orderService } from "@/services/order.service";
import type { CheckoutRequest } from "@/types";

export const cartKeys = {
  me: ["cart", "me"] as const,
};

export const orderKeys = {
  me: ["orders", "me"] as const,
  all: ["orders"] as const,
  detail: (id: number) => ["orders", "detail", id] as const,
};

export function useCart() {
  return useQuery({
    queryKey: cartKeys.me,
    queryFn: () => cartService.me(),
    staleTime: 30_000,
  });
}

export function useAddCartItem() {
  const qc = useQueryClient();
  return useMutation({
    mutationFn: ({
      cartId,
      productId,
      quantity,
    }: {
      cartId: number;
      productId: number;
      quantity: number;
    }) => cartService.addItem(cartId, productId, quantity),
    onSuccess: () => qc.invalidateQueries({ queryKey: cartKeys.me }),
  });
}

export function useUpdateCartItem() {
  const qc = useQueryClient();
  return useMutation({
    mutationFn: ({ itemId, quantity }: { itemId: number; quantity: number }) =>
      cartService.updateQuantity(itemId, quantity),
    onSuccess: () => qc.invalidateQueries({ queryKey: cartKeys.me }),
  });
}

export function useRemoveCartItem() {
  const qc = useQueryClient();
  return useMutation({
    mutationFn: (itemId: number) => cartService.removeItem(itemId),
    onSuccess: () => qc.invalidateQueries({ queryKey: cartKeys.me }),
  });
}

export function useClearCart() {
  const qc = useQueryClient();
  return useMutation({
    mutationFn: (cartId: number) => cartService.clear(cartId),
    onSuccess: () => qc.invalidateQueries({ queryKey: cartKeys.me }),
  });
}

export function useMyOrders() {
  return useQuery({
    queryKey: orderKeys.me,
    queryFn: () => orderService.myOrders(),
  });
}

export function useCheckout() {
  const qc = useQueryClient();
  return useMutation({
    mutationFn: (payload: CheckoutRequest) => orderService.checkout(payload),
    onSuccess: () => {
      qc.invalidateQueries({ queryKey: cartKeys.me });
      qc.invalidateQueries({ queryKey: orderKeys.me });
    },
  });
}
