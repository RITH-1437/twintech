import { useQuery } from "@tanstack/react-query";
import { contentService } from "@/services/content.service";

export const contentKeys = {
  blog: ["blog"] as const,
  blogPost: (slug: string) => ["blog", slug] as const,
  stores: ["stores"] as const,
  plans: ["plans"] as const,
};

export function useBlogPosts() {
  return useQuery({
    queryKey: contentKeys.blog,
    queryFn: () => contentService.blogPosts(),
  });
}

export function useBlogPost(slug: string | undefined) {
  return useQuery({
    queryKey: contentKeys.blogPost(slug ?? ""),
    queryFn: () => contentService.blogPostBySlug(slug as string),
    enabled: !!slug,
  });
}

export function useStores() {
  return useQuery({
    queryKey: contentKeys.stores,
    queryFn: () => contentService.stores(),
  });
}

export function usePlans() {
  return useQuery({
    queryKey: contentKeys.plans,
    queryFn: () => contentService.plans(),
  });
}
