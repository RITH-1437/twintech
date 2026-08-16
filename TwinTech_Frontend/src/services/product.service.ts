import { api, apiRaw } from "@/lib/api/client";
import { ENDPOINTS } from "@/lib/api/endpoints";
import type { Category, Paginated, Product, ProductImage, ProductQuery } from "@/types";

export type ProductPayload = {
  name: string;
  slug: string;
  sku?: string;
  brand: string;
  category_id?: number;
  price: number;
  compare_at_price?: number;
  badge?: string;
  blurb?: string;
  description?: string;
  is_active?: boolean;
  is_featured?: boolean;
};

export const productService = {
  async list(query: ProductQuery = {}): Promise<Paginated<Product>> {
    const envelope = await apiRaw<Product[]>(ENDPOINTS.products.list, {
      params: {
        page: query.page,
        per_page: query.per_page,
        search: query.search,
        category_id: query.category_id,
        min_price: query.min_price,
        max_price: query.max_price,
        is_featured: query.is_featured,
        sort: query.sort,
        order: query.order,
      },
    });
    return { data: envelope.data, meta: envelope.meta! };
  },

  async byId(id: number): Promise<Product> {
    return api<Product>(ENDPOINTS.products.byId(id));
  },

  async bySlug(slug: string): Promise<Product> {
    return api<Product>(ENDPOINTS.products.bySlug(slug));
  },

  async featured(limit = 20): Promise<Product[]> {
    return api<Product[]>(ENDPOINTS.products.featured, { params: { limit } });
  },

  async search(term: string, perPage = 20): Promise<Paginated<Product>> {
    const envelope = await apiRaw<Product[]>(ENDPOINTS.products.search, {
      params: { q: term, per_page: perPage },
    });
    return { data: envelope.data, meta: envelope.meta! };
  },

  async availability(id: number): Promise<{ available: boolean; stock: number }> {
    return api<{ available: boolean; stock: number }>(ENDPOINTS.products.availability(id));
  },

  async categories(): Promise<Category[]> {
    return api<Category[]>(ENDPOINTS.categories.list, { params: { per_page: 100 } });
  },

  async create(payload: ProductPayload): Promise<Product> {
    return api<Product>(ENDPOINTS.products.list, { method: "POST", auth: true, body: payload });
  },

  async update(id: number, payload: Partial<ProductPayload>): Promise<Product> {
    return api<Product>(ENDPOINTS.products.byId(id), { method: "PUT", auth: true, body: payload });
  },

  async remove(id: number): Promise<void> {
    await api<null>(ENDPOINTS.products.byId(id), { method: "DELETE", auth: true });
  },

  async publish(id: number): Promise<Product> {
    return api<Product>(`${ENDPOINTS.products.byId(id)}/publish`, { method: "PUT", auth: true });
  },

  async unpublish(id: number): Promise<Product> {
    return api<Product>(`${ENDPOINTS.products.byId(id)}/unpublish`, { method: "PUT", auth: true });
  },

  async uploadImage(
    productId: number,
    file: File,
    alt?: string,
    isPrimary = false,
  ): Promise<ProductImage> {
    const formData = new FormData();
    formData.append("image", file);
    if (alt) formData.append("alt", alt);
    formData.append("is_primary", isPrimary ? "1" : "0");
    return api<ProductImage>(ENDPOINTS.products.images(productId), {
      method: "POST",
      auth: true,
      formData,
    });
  },

  async setPrimaryImage(imageId: number): Promise<ProductImage> {
    return api<ProductImage>(`/product-images/${imageId}/primary`, { method: "PUT", auth: true });
  },

  async deleteImage(imageId: number): Promise<void> {
    await api<null>(`/product-images/${imageId}`, { method: "DELETE", auth: true });
  },
};
