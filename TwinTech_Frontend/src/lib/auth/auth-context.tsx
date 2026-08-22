import { createContext, useCallback, useContext, useEffect, useMemo, useState } from "react";
import type { ReactNode } from "react";
import { ApiError, getToken } from "@/lib/api/client";
import { setAuthState } from "@/lib/auth-store";
import { authService } from "@/services/auth.service";
import type {
  ForgotPasswordRequest,
  LoginRequest,
  Profile,
  RegisterRequest,
  ResetPasswordRequest,
  Role,
  User,
} from "@/types";

type AuthStatus = "loading" | "authenticated" | "unauthenticated";

type AuthContextValue = {
  user: User | null;
  profile: Profile | null;
  roles: Role[];
  token: string | null;
  status: AuthStatus;
  login: (payload: LoginRequest) => Promise<void>;
  register: (payload: RegisterRequest) => Promise<void>;
  logout: () => Promise<void>;
  forgotPassword: (payload: ForgotPasswordRequest) => Promise<void>;
  resetPassword: (payload: ResetPasswordRequest) => Promise<void>;
  refresh: () => Promise<void>;
};

const AuthContext = createContext<AuthContextValue | null>(null);

export function AuthProvider({ children }: { children: ReactNode }) {
  const [user, setUser] = useState<User | null>(null);
  const [profile, setProfile] = useState<Profile | null>(null);
  const [roles, setRoles] = useState<Role[]>([]);
  const [token, setTokenState] = useState<string | null>(() => getToken());
  const [status, setStatus] = useState<AuthStatus>("loading");

  useEffect(() => {
    let cancelled = false;
    async function bootstrap() {
      const stored = getToken();
      if (!stored) {
        if (!cancelled) setStatus("unauthenticated");
        return;
      }
      try {
        const me = await authService.me();
        if (cancelled) return;
        setUser(me.user);
        setProfile(me.profile);
        setRoles(me.roles);
        setStatus("authenticated");
      } catch (e) {
        if (cancelled) return;
        if (e instanceof ApiError && e.status === 401) {
          try {
            await authService.refresh();
            const me = await authService.me();
            setUser(me.user);
            setProfile(me.profile);
            setRoles(me.roles);
            setStatus("authenticated");
          } catch {
            setTokenState(null);
            setStatus("unauthenticated");
          }
        } else {
          setTokenState(null);
          setStatus("unauthenticated");
        }
      }
    }
    void bootstrap();
    return () => {
      cancelled = true;
    };
  }, []);

  const login = useCallback(async (payload: LoginRequest) => {
    const result = await authService.login(payload);
    setTokenState(result.token.access_token);
    const me = await authService.me();
    setUser(me.user);
    setProfile(me.profile);
    setRoles(me.roles);
    setStatus("authenticated");
  }, []);

  const register = useCallback(async (payload: RegisterRequest) => {
    const result = await authService.register(payload);
    setTokenState(result.token.access_token);
    const me = await authService.me();
    setUser(me.user);
    setProfile(me.profile);
    setRoles(me.roles);
    setStatus("authenticated");
  }, []);

  const logout = useCallback(async () => {
    await authService.logout();
    setTokenState(null);
    setUser(null);
    setProfile(null);
    setRoles([]);
    setStatus("unauthenticated");
  }, []);

  const forgotPassword = useCallback(async (payload: ForgotPasswordRequest) => {
    await authService.forgotPassword(payload);
  }, []);

  const resetPassword = useCallback(async (payload: ResetPasswordRequest) => {
    await authService.resetPassword(payload);
  }, []);

  const refresh = useCallback(async () => {
    const result = await authService.refresh();
    setTokenState(result.access_token);
  }, []);

  // Sync auth state to the external store (used by router beforeLoad guards)
  useEffect(() => {
    setAuthState({ status, roles });
  }, [status, roles]);

  const value = useMemo<AuthContextValue>(
    () => ({
      user,
      profile,
      roles,
      token,
      status,
      login,
      register,
      logout,
      forgotPassword,
      resetPassword,
      refresh,
    }),
    [
      user,
      profile,
      roles,
      token,
      status,
      login,
      register,
      logout,
      forgotPassword,
      resetPassword,
      refresh,
    ],
  );

  return <AuthContext.Provider value={value}>{children}</AuthContext.Provider>;
}

export function useAuth() {
  const ctx = useContext(AuthContext);
  if (!ctx) throw new Error("useAuth must be used inside <AuthProvider>");
  return ctx;
}
