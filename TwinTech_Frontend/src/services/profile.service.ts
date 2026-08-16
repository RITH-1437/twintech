import { api } from "@/lib/api/client";
import { ENDPOINTS } from "@/lib/api/endpoints";
import type { Profile, ProfileUpdateRequest } from "@/types";

export const profileService = {
  async me(): Promise<Profile> {
    return api<Profile>(ENDPOINTS.profiles.me, { auth: true });
  },

  async update(payload: ProfileUpdateRequest): Promise<Profile> {
    return api<Profile>(ENDPOINTS.profiles.me, {
      method: "PUT",
      auth: true,
      body: payload,
    });
  },

  async uploadAvatar(file: File): Promise<Profile> {
    const formData = new FormData();
    formData.append("avatar", file);
    return api<Profile>(ENDPOINTS.profiles.avatar, {
      method: "POST",
      auth: true,
      formData,
    });
  },

  async removeAvatar(): Promise<Profile> {
    return api<Profile>(ENDPOINTS.profiles.avatar, { method: "DELETE", auth: true });
  },
};
