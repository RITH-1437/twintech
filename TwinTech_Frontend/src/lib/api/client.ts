import { API_BASE_URL, MEDIA_ORIGIN, STORAGE_KEYS } from "./endpoints";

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

export async function api<T>(path: string, options: RequestOptions = {}): Promise<T> {
  const headers: Record<string, string> = { Accept: "application/json" };
  if (options.body !== undefined) headers["Content-Type"] = "application/json";
  if (options.auth) {
    const token = getToken();
    if (token) headers.Authorization = `Bearer ${token}`;
  }

  const res = await fetch(`${API_BASE_URL}${path}${buildQuery(options.params)}`, {
    method: options.method ?? "GET",
    headers,
    body:
      options.formData ?? (options.body !== undefined ? JSON.stringify(options.body) : undefined),
  });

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

  const envelope = json as ApiEnvelope<T>;
  return envelope.data;
}

export async function apiRaw<T>(
  path: string,
  options: RequestOptions = {},
): Promise<ApiEnvelope<T>> {
  const headers: Record<string, string> = { Accept: "application/json" };
  if (options.body !== undefined) headers["Content-Type"] = "application/json";
  if (options.auth) {
    const token = getToken();
    if (token) headers.Authorization = `Bearer ${token}`;
  }

  const res = await fetch(`${API_BASE_URL}${path}${buildQuery(options.params)}`, {
    method: options.method ?? "GET",
    headers,
    body:
      options.formData ?? (options.body !== undefined ? JSON.stringify(options.body) : undefined),
  });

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

  return json as ApiEnvelope<T>;
}

export { API_BASE_URL };

export function resolveMediaUrl(url: string | null | undefined): string | null {
  if (!url) return null;
  if (/^https?:\/\//.test(url)) return url;
  return `${MEDIA_ORIGIN}/storage/${url.replace(/^\/+/, "")}`;
}
