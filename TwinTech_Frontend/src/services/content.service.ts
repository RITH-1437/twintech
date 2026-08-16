import { api } from "@/lib/api/client";
import { ENDPOINTS } from "@/lib/api/endpoints";
import type { BlogPost, Plan, Store } from "@/types";

export const contentService = {
  async blogPosts(): Promise<BlogPost[]> {
    return api<BlogPost[]>(ENDPOINTS.blogPosts.list, { params: { per_page: 100 } });
  },

  async blogPostBySlug(slug: string): Promise<BlogPost> {
    return api<BlogPost>(ENDPOINTS.blogPosts.bySlug(slug));
  },

  async stores(): Promise<Store[]> {
    return api<Store[]>(ENDPOINTS.stores.list);
  },

  async plans(): Promise<Plan[]> {
    return api<Plan[]>(ENDPOINTS.plans.list);
  },
};
