import { API_BASE_URL, ENDPOINTS, MEDIA_ORIGIN, STORAGE_KEYS } from "./endpoints";

export type ApiEnvelope<T> = {
  success: boolean;
  message: string;
  data: T;
  meta?: PaginationMeta;
};

export type PaginationMeta = {
  page: number;
  per_page: number;
  total: number;
  last_page: number;
};

export type ApiErrorPayload = {
  success: boolean;
  message: string;
  code?: string | null;
  errors?: Record<string, string[]> | null;
};

export class ApiError extends Error {
  constructor(
    public status: number,
    public code: string | null,
    message: string,
    public errors: Record<string, string[]> | null,
  ) {
    super(message);
    this.name = "ApiError";
  }
}

type RequestOptions = {
  method?: string;
  body?: unknown;
  formData?: FormData;
  auth?: boolean;
  params?: Record<string, string | number | boolean | undefined | null>;
};

function buildQuery(params?: RequestOptions["params"]): string {
  if (!params) return "";
  const search = new URLSearchParams();
  for (const [key, value] of Object.entries(params)) {
    if (value === undefined || value === null || value === "") continue;
    search.set(key, String(value));
  }
  const qs = search.toString();
  return qs ? `?${qs}` : "";
}

export function getToken(): string | null {
  if (typeof window === "undefined") return null;
  return window.localStorage.getItem(STORAGE_KEYS.token);
}

export function setToken(token: string | null): void {
  if (token === null) {
    window.localStorage.removeItem(STORAGE_KEYS.token);
  } else {
    window.localStorage.setItem(STORAGE_KEYS.token, token);
  }
}

let refreshPromise: Promise<string | null> | null = null;

async function refreshAccessToken(): Promise<string | null> {
  if (refreshPromise) return refreshPromise;
  refreshPromise = (async () => {
    const current = getToken();
    if (!current) return null;
    try {
      const res = await fetch(`${API_BASE_URL}${ENDPOINTS.auth.refresh}`, {
        method: "POST",
        headers: { Accept: "application/json", Authorization: `Bearer ${current}` },
      });
      if (!res.ok) {
        setToken(null);
        return null;
      }
      const json = (await res.json()) as ApiEnvelope<{ access_token: string }>;
      const next = json.data?.access_token ?? null;
      if (next) setToken(next);
      else setToken(null);
      return next;
    } catch {
      setToken(null);
      return null;
    } finally {
      refreshPromise = null;
    }
  })();
  return refreshPromise;
}

const NO_AUTO_REFRESH: Set<string> = new Set([ENDPOINTS.auth.refresh, ENDPOINTS.auth.logout]);

async function request<T>(path: string, options: RequestOptions, raw: boolean): Promise<T> {
  const doFetch = (token: string | null): Promise<Response> => {
    const headers: Record<string, string> = { Accept: "application/json" };
    if (options.body !== undefined) headers["Content-Type"] = "application/json";
    if (options.auth && token) headers.Authorization = `Bearer ${token}`;
    return fetch(`${API_BASE_URL}${path}${buildQuery(options.params)}`, {
      method: options.method ?? "GET",
      headers,
      body:
        options.formData ?? (options.body !== undefined ? JSON.stringify(options.body) : undefined),
    });
  };

  let res = await doFetch(getToken());

  if (
    res.status === 401 &&
    options.auth &&
    !NO_AUTO_REFRESH.has(path) &&
    typeof window !== "undefined"
  ) {
    const next = await refreshAccessToken();
    if (next) res = await doFetch(next);
  }

  const json = (await res.json().catch(() => null)) as
    | ApiEnvelope<unknown>
    | ApiErrorPayload
    | null;

  if (!res.ok) {
    const payload = json as ApiErrorPayload | null;
    throw new ApiError(
      res.status,
      payload?.code ?? null,
      payload?.message ?? `Request failed (${res.status})`,
      payload?.errors ?? null,
    );
  }

  if (raw) return json as T;
  return (json as ApiEnvelope<T>).data;
}

export async function api<T>(path: string, options: RequestOptions = {}): Promise<T> {
  return request<T>(path, options, false);
}

export async function apiRaw<T>(
  path: string,
  options: RequestOptions = {},
): Promise<ApiEnvelope<T>> {
  return request<ApiEnvelope<T>>(path, options, true);
}

export { API_BASE_URL };

export function resolveMediaUrl(url: string | null | undefined): string | null {
  if (!url) return null;
  if (/^https?:\/\//.test(url)) return url;
  return `${MEDIA_ORIGIN}/storage/${url.replace(/^\/+/, "")}`;
}
