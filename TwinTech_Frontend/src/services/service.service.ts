import { api } from "@/lib/api/client";
import { ENDPOINTS } from "@/lib/api/endpoints";
import type { Service } from "@/types";

export const serviceService = {
  async list(): Promise<Service[]> {
    return api<Service[]>(ENDPOINTS.services.list);
  },

  async bySlug(slug: string): Promise<Service> {
    return api<Service>(ENDPOINTS.services.bySlug(slug));
  },
};
