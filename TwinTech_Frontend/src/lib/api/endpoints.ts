const CLIENT_API_URL = (() => {
  const viteUrl = import.meta.env.VITE_API_URL as string | undefined;
  if (viteUrl && !viteUrl.includes("localhost")) return viteUrl;
  if (typeof window !== "undefined") {
    return `${window.location.protocol}//${window.location.hostname}:3791/api/v1`;
  }
  return viteUrl ?? "http://localhost:3791/api/v1";
})();

export const API_BASE_URL = (() => {
  if (typeof window === "undefined") {
    return (import.meta.env.VITE_SSR_API_URL as string | undefined) ?? "http://backend:3791/api/v1";
  }
  return CLIENT_API_URL;
})();

export const MEDIA_ORIGIN = new URL(CLIENT_API_URL).origin;

export const STORAGE_KEYS = {
  token: "twintech.token",
  role: "twintech.role",
} as const;

export const ENDPOINTS = {
  auth: {
    register: "/auth/register",
    login: "/auth/login",
    logout: "/auth/logout",
    refresh: "/auth/refresh",
    me: "/auth/me",
    forgotPassword: "/auth/forgot-password",
    resetPassword: "/auth/reset-password",
  },
  profiles: {
    me: "/profiles/me",
    avatar: "/profiles/me/avatar",
  },
  roles: {
    available: "/roles/available",
    userRoles: "/user-roles",
    assign: (userId: number) => `/users/${userId}/roles`,
  },
  categories: {
    list: "/categories",
    tree: "/categories/tree",
  },
  products: {
    list: "/products",
    featured: "/products/featured",
    search: "/products/search",
    byId: (id: number) => `/products/${id}`,
    bySlug: (slug: string) => `/products/slug/${slug}`,
    availability: (id: number) => `/products/${id}/availability`,
    images: (productId: number) => `/products/${productId}/images`,
    reviews: (productId: number) => `/products/${productId}/reviews`,
  },
  stores: {
    list: "/stores",
    byId: (id: number) => `/stores/${id}`,
  },
  services: {
    list: "/services",
    bySlug: (slug: string) => `/services/${slug}`,
    byId: (id: number) => `/services/${id}`,
    activate: (id: number) => `/services/${id}/activate`,
    deactivate: (id: number) => `/services/${id}/deactivate`,
  },
  carts: {
    me: "/carts/me",
    items: (cartId: number) => `/carts/${cartId}/items`,
    clear: (cartId: number) => `/carts/${cartId}/clear`,
  },
  cartItems: {
    quantity: (id: number) => `/cart-items/${id}/quantity`,
  },
  orders: {
    me: "/orders/me",
    checkout: "/orders/checkout",
    list: "/orders",
    byId: (id: number) => `/orders/${id}`,
    byNumber: (orderNumber: string) => `/orders/number/${orderNumber}`,
    cancel: (id: number) => `/orders/${id}/cancel`,
    fulfill: (id: number) => `/orders/${id}/fulfill`,
    refund: (id: number) => `/orders/${id}/refund`,
    items: (orderId: number) => `/orders/${orderId}/items`,
  },
  payments: {
    list: "/payments",
    byId: (id: number) => `/payments/${id}`,
    byOrder: (orderId: number) => `/payments/order/${orderId}`,
    create: "/payments",
    confirm: (id: number) => `/payments/${id}/confirm`,
    refund: (id: number) => `/payments/${id}/refund`,
  },
  payway: {
    webhooks: "/payway/webhooks",
    batches: "/payway/batches",
    batchTransactions: (id: number) => `/payway/batches/${id}/transactions`,
    settle: "/payway/batches/settle",
  },
  coupons: {
    validate: "/coupons/validate",
    list: "/coupons",
  },
  reviews: {
    pending: "/reviews/pending",
    approve: (id: number) => `/product-reviews/${id}/approve`,
    reject: (id: number) => `/product-reviews/${id}/reject`,
  },
  wishlists: {
    me: "/wishlists/me",
    create: "/wishlists",
    removeProduct: (productId: number) => `/wishlists/products/${productId}`,
  },
  inventory: {
    list: "/inventory",
    lowStock: "/inventory/low-stock",
    outOfStock: "/inventory/out-of-stock",
    byId: (id: number) => `/inventory/${id}`,
    movements: (id: number) => `/inventory/${id}/movements`,
  },
  stockUnits: {
    list: "/stock-units",
    bySerial: (serial: string) => `/stock-units/serial/${serial}`,
  },
  suppliers: {
    list: "/suppliers",
  },
  purchaseOrders: {
    list: "/purchase-orders",
  },
  repairJobs: {
    me: "/repair-jobs/me",
    list: "/repair-jobs",
    byJobNumber: (jobNumber: string) => `/repair-jobs/${jobNumber}`,
    timeline: (id: number) => `/repair-jobs/${id}/timeline`,
    events: (jobId: number) => `/repair-jobs/${jobId}/events`,
    parts: (jobId: number) => `/repair-jobs/${jobId}/parts`,
  },
  appointments: {
    me: "/appointments/me",
    availableSlots: "/appointments/available-slots",
    create: "/appointments",
    list: "/appointments",
    confirm: (id: number) => `/appointments/${id}/confirm`,
    cancel: (id: number) => `/appointments/${id}/cancel`,
  },
  warranties: {
    me: "/warranties/me",
    check: "/warranties/check",
    list: "/warranties",
  },
  warrantyClaims: {
    me: "/warranty-claims/me",
    create: "/warranty-claims",
    list: "/warranty-claims",
  },
  supportTickets: {
    me: "/support-tickets/me",
    create: "/support-tickets",
    list: "/support-tickets",
    messages: (ticketId: number) => `/support-tickets/${ticketId}/messages`,
  },
  notifications: {
    me: "/notifications/me",
    unread: "/notifications/unread",
    readAll: "/notifications/read-all",
    clear: "/notifications/clear",
    markRead: (id: number) => `/notifications/${id}/read`,
  },
  invoices: {
    list: "/invoices",
    byId: (id: number) => `/invoices/${id}`,
    pdf: (id: number) => `/invoices/${id}/pdf`,
    lines: (invoiceId: number) => `/invoices/${invoiceId}/lines`,
  },
  blogPosts: {
    list: "/blog-posts",
    bySlug: (slug: string) => `/blog-posts/${slug}`,
  },
  plans: {
    list: "/plans",
    byId: (id: number) => `/plans/${id}`,
    feature: (id: number) => `/plans/${id}/feature`,
  },
  reports: {
    list: "/reports",
    types: "/reports/types",
    byCode: (code: string) => `/reports/${code}`,
    download: (id: number) => `/reports/${id}/download`,
  },
  auditLogs: {
    list: "/audit-logs",
    byId: (id: number) => `/audit-logs/${id}`,
    user: (userId: number) => `/audit-logs/user/${userId}`,
    entity: (type: string, id: number) => `/audit-logs/entity/${type}/${id}`,
  },
  analytics: {
    summary: "/analytics/summary",
  },
  customers: {
    list: "/customers",
    byId: (id: number) => `/customers/${id}`,
  },
  employees: {
    list: "/employees",
    technicians: "/employees/technicians",
  },
} as const;
