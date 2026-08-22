import { useMutation, useQuery, useQueryClient } from "@tanstack/react-query";
import { repairService } from "@/services/repair.service";
import type { AppointmentRequest, CreateRepairJobRequest } from "@/types";

export const repairKeys = {
  myJobs: ["repair-jobs", "me"] as const,
  all: ["repair-jobs"] as const,
  detail: (jobNumber: string) => ["repair-jobs", "detail", jobNumber] as const,
  myAppointments: ["appointments", "me"] as const,
};

export function useMyRepairJobs() {
  return useQuery({
    queryKey: repairKeys.myJobs,
    queryFn: () => repairService.myJobs(),
  });
}

export function useAdminRepairJobs() {
  return useQuery({
    queryKey: repairKeys.all,
    queryFn: () => repairService.list(),
  });
}

export function useRepairJob(jobNumber: string | undefined) {
  return useQuery({
    queryKey: repairKeys.detail(jobNumber ?? ""),
    queryFn: () => repairService.byJobNumber(jobNumber as string),
    enabled: !!jobNumber,
  });
}

export function useCreateRepairJob() {
  const qc = useQueryClient();
  return useMutation({
    mutationFn: (payload: CreateRepairJobRequest) => repairService.create(payload),
    onSuccess: () => qc.invalidateQueries({ queryKey: repairKeys.myJobs }),
  });
}

export function useMyAppointments() {
  return useQuery({
    queryKey: repairKeys.myAppointments,
    queryFn: () => repairService.myAppointments(),
  });
}

export function useCreateAppointment() {
  const qc = useQueryClient();
  return useMutation({
    mutationFn: (payload: AppointmentRequest) => repairService.createAppointment(payload),
    onSuccess: () => qc.invalidateQueries({ queryKey: repairKeys.myAppointments }),
  });
}
