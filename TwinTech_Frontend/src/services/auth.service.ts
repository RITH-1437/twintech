import { api, apiRaw, setToken } from "@/lib/api/client";
import { ENDPOINTS } from "@/lib/api/endpoints";
import type {
  AuthResponse,
  ForgotPasswordRequest,
  LoginRequest,
  MeResponse,
  RegisterRequest,
  ResetPasswordRequest,
  TokenResponse,
} from "@/types";

export const authService = {
  async login(payload: LoginRequest): Promise<AuthResponse> {
    const data = await apiRaw<AuthResponse>(ENDPOINTS.auth.login, {
      method: "POST",
      body: payload,
    });
    setToken(data.data.token.access_token);
    return data.data;
  },

  async register(payload: RegisterRequest): Promise<AuthResponse> {
    const data = await apiRaw<AuthResponse>(ENDPOINTS.auth.register, {
      method: "POST",
      body: payload,
    });
    setToken(data.data.token.access_token);
    return data.data;
  },

  async me(): Promise<MeResponse> {
    return api<MeResponse>(ENDPOINTS.auth.me, { auth: true });
  },

  async logout(): Promise<void> {
    try {
      await api(ENDPOINTS.auth.logout, { method: "POST", auth: true });
    } finally {
      setToken(null);
    }
  },

  async refresh(): Promise<TokenResponse> {
    const data = await apiRaw<TokenResponse>(ENDPOINTS.auth.refresh, {
      method: "POST",
      auth: true,
    });
    setToken(data.data.access_token);
    return data.data;
  },

  async forgotPassword(payload: ForgotPasswordRequest): Promise<void> {
    await api(ENDPOINTS.auth.forgotPassword, { method: "POST", body: payload });
  },

  async resetPassword(payload: ResetPasswordRequest): Promise<void> {
    await api(ENDPOINTS.auth.resetPassword, { method: "POST", body: payload });
  },
};
