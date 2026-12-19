import { api } from "@/lib/api/client";
import { ENDPOINTS } from "@/lib/api/endpoints";
import type { Plan, Service } from "@/types";

export type ServiceInput = {
  title: string;
  price: number | null;
  turnaround: string | null;
  sla: string | null;
  description: string | null;
  is_active: boolean;
};

export type PlanInput = {
  name: string;
  price_monthly: number;
  tagline: string | null;
  features: string[];
  is_featured: boolean;
  sort_order: number;
};

export const catalogueService = {
  async createService(input: ServiceInput): Promise<Service> {
    return api<Service>(ENDPOINTS.services.list, { auth: true, method: "POST", body: input });
  },

  async updateService(id: number, input: ServiceInput): Promise<Service> {
    return api<Service>(ENDPOINTS.services.byId(id), {
      auth: true,
      method: "PUT",
      body: input,
    });
  },

  async deleteService(id: number): Promise<void> {
    await api<null>(ENDPOINTS.services.byId(id), { auth: true, method: "DELETE" });
  },

  async setServiceActive(id: number, active: boolean): Promise<Service> {
    return api<Service>(
      active ? ENDPOINTS.services.activate(id) : ENDPOINTS.services.deactivate(id),
      { auth: true, method: "PUT" },
    );
  },

  async createPlan(input: PlanInput): Promise<Plan> {
    return api<Plan>(ENDPOINTS.plans.list, { auth: true, method: "POST", body: input });
  },

  async updatePlan(id: number, input: PlanInput): Promise<Plan> {
    return api<Plan>(ENDPOINTS.plans.byId(id), { auth: true, method: "PUT", body: input });
  },

  async deletePlan(id: number): Promise<void> {
    await api<null>(ENDPOINTS.plans.byId(id), { auth: true, method: "DELETE" });
  },

  async togglePlanFeatured(id: number): Promise<Plan> {
    return api<Plan>(ENDPOINTS.plans.feature(id), { auth: true, method: "PUT" });
  },
};
