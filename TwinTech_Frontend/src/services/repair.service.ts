import { api } from "@/lib/api/client";
import { ENDPOINTS } from "@/lib/api/endpoints";
import type { Appointment, AppointmentRequest, CreateRepairJobRequest, RepairJob } from "@/types";

export const repairService = {
  async myJobs(): Promise<RepairJob[]> {
    return api<RepairJob[]>(ENDPOINTS.repairJobs.me, { auth: true });
  },

  async list(): Promise<RepairJob[]> {
    return api<RepairJob[]>(ENDPOINTS.repairJobs.list, { auth: true });
  },

  async byJobNumber(jobNumber: string): Promise<RepairJob> {
    return api<RepairJob>(ENDPOINTS.repairJobs.byJobNumber(jobNumber), { auth: true });
  },

  async create(payload: CreateRepairJobRequest): Promise<RepairJob> {
    return api<RepairJob>(ENDPOINTS.repairJobs.list, {
      method: "POST",
      auth: true,
      body: payload,
    });
  },

  async myAppointments(): Promise<Appointment[]> {
    return api<Appointment[]>(ENDPOINTS.appointments.me, { auth: true });
  },

  async createAppointment(payload: AppointmentRequest): Promise<Appointment> {
    return api<Appointment>(ENDPOINTS.appointments.create, {
      method: "POST",
      auth: true,
      body: payload,
    });
  },
};
