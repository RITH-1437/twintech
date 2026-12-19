import { useMutation, useQueryClient } from "@tanstack/react-query";
import {
  catalogueService,
  type PlanInput,
  type ServiceInput,
} from "@/services/catalogue.service";

export const catalogueKeys = {
  services: ["services"] as const,
  plans: ["plans"] as const,
};

export function useSaveService() {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ id, input }: { id?: number; input: ServiceInput }) =>
      id == null ? catalogueService.createService(input) : catalogueService.updateService(id, input),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: catalogueKeys.services });
    },
  });
}

export function useDeleteService() {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: (id: number) => catalogueService.deleteService(id),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: catalogueKeys.services });
    },
  });
}

export function useToggleServiceActive() {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ id, active }: { id: number; active: boolean }) =>
      catalogueService.setServiceActive(id, active),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: catalogueKeys.services });
    },
  });
}

export function useSavePlan() {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ id, input }: { id?: number; input: PlanInput }) =>
      id == null ? catalogueService.createPlan(input) : catalogueService.updatePlan(id, input),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: catalogueKeys.plans });
    },
  });
}

export function useDeletePlan() {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: (id: number) => catalogueService.deletePlan(id),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: catalogueKeys.plans });
    },
  });
}

export function useTogglePlanFeatured() {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: (id: number) => catalogueService.togglePlanFeatured(id),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: catalogueKeys.plans });
    },
  });
}
