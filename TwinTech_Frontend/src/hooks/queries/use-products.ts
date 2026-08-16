import { queryOptions, useMutation, useQuery, useQueryClient } from "@tanstack/react-query";
import { productService, type ProductPayload } from "@/services/product.service";
import { serviceService } from "@/services/service.service";
import type { ProductQuery } from "@/types";

export const productKeys = {
  all: ["products"] as const,
  list: (query: ProductQuery) => ["products", "list", query] as const,
  detail: (id: number) => ["products", "detail", id] as const,
  featured: (limit: number) => ["products", "featured", limit] as const,
  categories: ["categories"] as const,
};

export function productsQueryOptions(query: ProductQuery = {}) {
  return queryOptions({
    queryKey: productKeys.list(query),
    queryFn: () => productService.list(query),
  });
}

export function productQueryOptions(id: number) {
  return queryOptions({
    queryKey: productKeys.detail(id),
    queryFn: () => productService.byId(id),
  });
}

export function featuredProductsQueryOptions(limit = 20) {
  return queryOptions({
    queryKey: productKeys.featured(limit),
    queryFn: () => productService.featured(limit),
  });
}

export function categoriesQueryOptions() {
  return queryOptions({
    queryKey: productKeys.categories,
    queryFn: () => productService.categories(),
  });
}

export function useProducts(query: ProductQuery = {}) {
  return useQuery({
    ...productsQueryOptions(query),
    placeholderData: (prev) => prev,
  });
}

export function useProduct(id: number | undefined) {
  return useQuery({
    ...productQueryOptions(id ?? 0),
    enabled: id !== undefined && id !== null,
  });
}

export function useFeaturedProducts(limit = 20) {
  return useQuery(featuredProductsQueryOptions(limit));
}

export function useCategories() {
  return useQuery({
    queryKey: productKeys.categories,
    queryFn: () => productService.categories(),
  });
}

export function useServices() {
  return useQuery({
    queryKey: ["services"],
    queryFn: () => serviceService.list(),
  });
}

export function useCreateProduct() {
  const queryClient = useQueryClient();
  return useMutation({
    mutationFn: (payload: ProductPayload) => productService.create(payload),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: productKeys.all });
    },
  });
}

export function useUpdateProduct() {
  const queryClient = useQueryClient();
  return useMutation({
    mutationFn: ({ id, payload }: { id: number; payload: Partial<ProductPayload> }) =>
      productService.update(id, payload),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: productKeys.all });
    },
  });
}

export function useDeleteProduct() {
  const queryClient = useQueryClient();
  return useMutation({
    mutationFn: (id: number) => productService.remove(id),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: productKeys.all });
    },
  });
}

export function usePublishProduct() {
  const queryClient = useQueryClient();
  return useMutation({
    mutationFn: (id: number) => productService.publish(id),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: productKeys.all });
    },
  });
}

export function useUnpublishProduct() {
  const queryClient = useQueryClient();
  return useMutation({
    mutationFn: (id: number) => productService.unpublish(id),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: productKeys.all });
    },
  });
}

export function useUploadProductImage() {
  const queryClient = useQueryClient();
  return useMutation({
    mutationFn: ({
      productId,
      file,
      alt,
      isPrimary,
    }: {
      productId: number;
      file: File;
      alt?: string;
      isPrimary?: boolean;
    }) => productService.uploadImage(productId, file, alt, isPrimary),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: productKeys.all });
    },
  });
}

export function useSetPrimaryImage() {
  const queryClient = useQueryClient();
  return useMutation({
    mutationFn: (imageId: number) => productService.setPrimaryImage(imageId),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: productKeys.all });
    },
  });
}

export function useDeleteProductImage() {
  const queryClient = useQueryClient();
  return useMutation({
    mutationFn: (imageId: number) => productService.deleteImage(imageId),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: productKeys.all });
    },
  });
}
