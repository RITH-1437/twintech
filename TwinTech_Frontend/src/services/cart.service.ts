import { api } from "@/lib/api/client";
import { ENDPOINTS } from "@/lib/api/endpoints";
import type { CartItem, CartResponse, CartTotals, CouponValidationResult } from "@/types";

export const cartService = {
  async me(): Promise<CartResponse> {
    return api<CartResponse>(ENDPOINTS.carts.me, { auth: true });
  },

  async summary(cartId: number): Promise<{ cart: CartResponse["cart"]; totals: CartTotals }> {
    return api<{ cart: CartResponse["cart"]; totals: CartTotals }>(`/carts/${cartId}/summary`, {
      auth: true,
    });
  },

  async addItem(cartId: number, productId: number, quantity: number): Promise<CartItem> {
    return api<CartItem>(ENDPOINTS.carts.items(cartId), {
      method: "POST",
      auth: true,
      body: { product_id: productId, quantity },
    });
  },

  async updateQuantity(itemId: number, quantity: number): Promise<CartItem> {
    return api<CartItem>(ENDPOINTS.cartItems.quantity(itemId), {
      method: "PUT",
      auth: true,
      body: { quantity },
    });
  },

  async removeItem(itemId: number): Promise<void> {
    await api(`/cart-items/${itemId}`, { method: "DELETE", auth: true });
  },

  async clear(cartId: number): Promise<void> {
    await api(ENDPOINTS.carts.clear(cartId), { method: "DELETE", auth: true });
  },

  async validateCoupon(code: string, amount?: number): Promise<CouponValidationResult> {
    return api<CouponValidationResult>(ENDPOINTS.coupons.validate, {
      method: "POST",
      auth: true,
      body: { code, amount },
    });
  },
};
