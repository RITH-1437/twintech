# TwinTech — Frontend ↔ Backend Integration Guide

> Official integration guide for connecting the React/TanStack frontend to the Laravel API.
> This document is the **source of truth** for how the two applications talk to each other.
> It was produced from a full inspection of the actual codebase on 2026-08-16.

---

## Table of Contents

1. [Project Architecture](#1-project-architecture)
2. [Frontend API Base URL](#2-frontend-api-base-url)
3. [Environment Configuration](#3-environment-configuration)
4. [Authentication Flow](#4-authentication-flow)
5. [Token / Session Handling](#5-token--session-handling)
6. [API Client Configuration](#6-api-client-configuration)
7. [API Response Format](#7-api-response-format)
8. [Error Handling](#8-error-handling)
9. [HTTP Status Code Handling](#9-http-status-code-handling)
10. [API Endpoint Catalog](#10-api-endpoint-catalog)
11. [TypeScript ↔ Laravel Data Mapping](#11-typescript--laravel-data-mapping)
12. [State Management / Store Integration](#12-state-management--store-integration)
13. [Frontend Service Layer](#13-frontend-service-layer)
14. [Form Validation](#14-form-validation)
15. [Loading / Success / Error / Empty States](#15-loading--success--error--empty-states)
16. [Pagination](#16-pagination)
17. [Search / Filter / Sort](#17-search--filter--sort)
18. [File Upload](#18-file-upload)
19. [Payment Integration](#19-payment-integration)
20. [CORS](#20-cors)
21. [Security Rules](#21-security-rules)
22. [Docker Development Workflow](#22-docker-development-workflow)
23. [Integration Checklist](#23-integration-checklist)
24. [Integration Matrix](#24-integration-matrix)
25. [Prioritized Implementation Plan](#25-prioritized-implementation-plan)

---

## 1. Project Architecture

```
TwinTech/
├── docker/                  # Docker Compose (postgres, backend, frontend, pgAdmin)
├── docs/                    # Documentation (this file, API roadmap, ABA gateway plan)
├── TwinTech_Backend/        # Laravel 13 REST API (PostgreSQL)
└── TwinTech_Frontend/       # React 19 + TanStack Start SPA/SSR (currently mock-data prototype)
```

### Backend request flow (implemented)

```
Request → Route (/api/v1/*) → Middleware (auth:api, role) → Controller
        → FormRequest validation → Request DTO → Service → Repository → Model → PostgreSQL
```

### Backend response flow (implemented)

```
PostgreSQL → Model → Repository → Service → Response DTO → Controller → ApiResponse → JSON
```

### Frontend target flow (to be built — does NOT exist yet)

```
Component
   ↓
Composable / Store (TanStack Query hooks + Auth context)
   ↓
Frontend Service (src/services/*)
   ↓
Central API Client (src/lib/api/client.ts)
   ↓
Laravel API (http://localhost:3791/api/v1)
```

> **Current state:** the frontend has **no API client, no services, no real auth, and no network calls**.
> Every page reads from `src/lib/mock-data.ts`. The entire data layer must be created.

---

## 2. Frontend API Base URL

| Environment | Base URL |
|---|---|
| Local (browser outside Docker) | `http://localhost:3791/api/v1` |
| Inside Docker network | `http://backend:3791/api/v1` (not used by browser) |

- The Laravel API prefix is **`api/v1`** (configured in `TwinTech_Backend/bootstrap/app.php` → `apiPrefix: 'api/v1'`).
- The browser must call `localhost:3791` because it runs **outside** the Docker network.
- The frontend must **not** hardcode the URL — it must read `VITE_API_URL` (see §3).

---

## 3. Environment Configuration

### Backend (`TwinTech_Backend/.env`)

```env
APP_URL=http://localhost:3791
FRONTEND_URL=http://localhost:3000
DB_CONNECTION=pgsql
DB_HOST=postgres
DB_PORT=5432
DB_DATABASE=twintech
DB_USERNAME=postgres
DB_PASSWORD=<docker-postgres-password>
JWT_SECRET=<generated>
JWT_TTL=60
JWT_REFRESH_TTL=20160
JWT_ALGO=HS256
```

### Frontend (`TwinTech_Frontend/.env` — file does NOT exist yet, must be created)

```env
VITE_API_URL=http://localhost:3791/api/v1
```

> The frontend currently has **no `.env` / `.env.example`** and no `import.meta.env` usage.
> Create `TwinTech_Frontend/.env.example` (committed) and `.env` (git-ignored).

### `.gitignore` rules (already in place at repo root)

```gitignore
.env
.env.*
!.env.example
```

Never commit real secrets. Only `.env.example` files are committed.

---

## 4. Authentication Flow

The backend uses **JWT** via `php-open-source-saver/jwt-auth` (guard `api`, driver `jwt`).
The frontend currently has **mock auth only** (a `localStorage` role switcher under `twintech.role`).

### Implemented backend endpoints

| Method | URL | Auth | Body | Response |
|---|---|---|---|---|
| POST | `/api/v1/auth/register` | public | `name, email, password, password_confirmation` | 201 `{user, profile, token}` |
| POST | `/api/v1/auth/login` | public | `email, password` | 200 `{user, profile, token}` |
| POST | `/api/v1/auth/logout` | Bearer | — | 200 |
| POST | `/api/v1/auth/refresh` | Bearer | — | 200 `{access_token, token_type, expires_in}` |
| GET | `/api/v1/auth/me` | Bearer | — | 200 `{user, profile, roles}` |
| POST | `/api/v1/auth/forgot-password` | public | `email` | 200 |
| POST | `/api/v1/auth/reset-password` | public | `email, token, password, password_confirmation` | 200 |

### Login response (exact shape)

```json
{
  "success": true,
  "message": "Login successful",
  "data": {
    "user": { "id": 1, "name": "John Doe", "email": "john@example.com",
              "email_verified_at": null, "created_at": "...", "updated_at": "..." },
    "profile": { "id": 1, "full_name": "John Doe", "email": "john@example.com",
                 "phone": null, "avatar_url": null, "locale": "en" },
    "token": { "access_token": "<jwt>", "token_type": "bearer", "expires_in": 3600 }
  }
}
```

### `/auth/me` response (exact shape)

```json
{
  "success": true,
  "message": "User retrieved successfully",
  "data": {
    "user": { "id": 1, "name": "...", "email": "...", "email_verified_at": null,
              "created_at": "...", "updated_at": "..." },
    "profile": { "id": 1, "full_name": "...", "email": "...", "phone": null,
                 "avatar_url": null, "locale": "en" },
    "roles": ["customer"]
  }
}
```

### Roles

- Roles are **not** a column on `users`. They live in the `user_roles` table.
- Available roles: `owner`, `manager`, `technician`, `cashier`, `customer`.
- Every new registered user is assigned `customer`.
- The frontend must derive permissions from `roles` returned by `/auth/me` (or from the login response — note: **login does NOT return roles**; call `/auth/me` after login to get them).

### Frontend work required

1. Replace the mock login/register/forgot-password pages with real API calls.
2. Store the JWT (see §5).
3. After login, call `/auth/me` to load `user`, `profile`, and `roles` into an auth context.
4. Replace the `twintech.role` localStorage demo switcher with real role data from the API.
5. Add router-level guards (`beforeLoad`) that redirect unauthenticated users to `/login`.

---

## 5. Token / Session Handling

### Backend token settings (from `config/jwt.php`)

| Setting | Value |
|---|---|
| Access token TTL | 60 minutes (`JWT_TTL`) |
| Refresh window | 14 days (`JWT_REFRESH_TTL` = 20160 min) |
| Algorithm | HS256 |
| Blacklist | enabled (logout invalidates the token) |

### Frontend token strategy (recommended)

1. **Storage:** store `access_token` in `localStorage` (key e.g. `twintech.token`). Do **not** use cookies (CORS `supports_credentials` is false).
2. **Attach:** the central API client adds `Authorization: Bearer <token>` to every request.
3. **Expiry:** `expires_in` is returned at login (3600 s). Track expiry time; when a request returns `401` with `code: "UNAUTHORIZED"`, attempt one silent refresh via `POST /auth/refresh`, then retry the original request once.
4. **Refresh:** `POST /auth/refresh` returns a new `{access_token, token_type, expires_in}`. Update storage.
5. **Logout:** call `POST /auth/logout` (blacklists the token), then clear local storage and redirect to `/login`.
6. **401 handling:** if refresh fails, clear the session and redirect to `/login`.

---

## 6. API Client Configuration

There is **no API client today**. Create `src/lib/api/client.ts` as the single HTTP entry point.

```ts
// src/lib/api/client.ts (target design)
const BASE_URL = import.meta.env.VITE_API_URL ?? "http://localhost:3791/api/v1";

export class ApiError extends Error {
  constructor(
    public status: number,
    public code: string | null,
    public message: string,
    public errors: Record<string, string[]> | null,
  ) {
    super(message);
  }
}

export async function api<T>(
  path: string,
  options: { method?: string; body?: unknown; formData?: FormData; auth?: boolean } = {},
): Promise<T> {
  const headers: Record<string, string> = { Accept: "application/json" };
  if (options.body !== undefined) headers["Content-Type"] = "application/json";
  if (options.auth) {
    const token = localStorage.getItem("twintech.token");
    if (token) headers.Authorization = `Bearer ${token}`;
  }

  const res = await fetch(`${BASE_URL}${path}`, {
    method: options.method ?? "GET",
    headers,
    body: options.formData ?? (options.body !== undefined ? JSON.stringify(options.body) : undefined),
  });

  const json = await res.json().catch(() => null);

  if (!res.ok) {
    throw new ApiError(
      res.status,
      json?.code ?? null,
      json?.message ?? "Request failed",
      json?.errors ?? null,
    );
  }
  return json as T;
}
```

Rules:
- All requests go through this client. **Never** call `fetch` directly in a component.
- `auth: true` attaches the bearer token.
- `FormData` is passed through untouched (for file uploads — do not set `Content-Type` manually).
- The client unwraps the `{success, message, data, meta}` envelope (see §7).

---

## 7. API Response Format

The backend uses a **consistent envelope** from `app/Utils/ApiResponse.php`.

### Success

```json
{
  "success": true,
  "message": "Products retrieved successfully",
  "data": { ... } | [ ... ],
  "meta": { "page": 1, "per_page": 20, "total": 137, "last_page": 7 }
}
```

- `meta` is present **only** on paginated responses (currently only Products index/search and UserRoles index).
- `data` is omitted when null (e.g. logout, forgot-password).

### Error

```json
{
  "success": false,
  "message": "Validation failed",
  "code": "VALIDATION_ERROR",
  "errors": { "email": ["The email field is required."] }
}
```

- `code` is present on errors.
- `errors` is present only for validation errors (422).

### Error codes

| Code | HTTP | Meaning |
|---|---|---|
| `VALIDATION_ERROR` | 422 | Field validation failed; `errors` maps field → messages |
| `UNAUTHORIZED` | 401 | Missing/invalid/expired token, or bad credentials |
| `FORBIDDEN` | 403 | Authenticated but role not allowed |
| `NOT_FOUND` | 404 | Resource not found |
| `BAD_REQUEST` | 400 | Generic business-rule failure (e.g. "Cart is empty") |

---

## 8. Error Handling

The backend maps exceptions to the envelope in `bootstrap/app.php`:

| Exception | HTTP | code |
|---|---|---|
| `ValidationException` | 422 | `VALIDATION_ERROR` |
| `AuthenticationException` / JWT errors | 401 | `UNAUTHORIZED` |
| `AuthorizationException` / `ForbiddenException` | 403 | `FORBIDDEN` |
| `ModelNotFoundException` / `NotFoundException` | 404 | `NOT_FOUND` |
| `ApiException` / generic `\Throwable` | 400 | `BAD_REQUEST` |

### Frontend handling rules

1. **422** → map `errors` to form fields (see §14).
2. **401** → attempt token refresh once; if it fails, log out and redirect to `/login`.
3. **403** → show the existing `AccessDenied` screen (`src/components/shared/error-state.tsx`).
4. **404** → show `EmptyState` / `notFound()`.
5. **400** → show `message` in a toast (e.g. `sonner`).
6. **Network failure** → show `ErrorState` with retry.

---

## 9. HTTP Status Code Handling

| Status | Frontend action |
|---|---|
| 200 | Success — use `data` |
| 201 | Created — use `data`, show success toast |
| 204 | No content (note: backend returns a JSON body with 204 — treat as success) |
| 400 | Business error — toast `message` |
| 401 | Unauthorized — refresh token or redirect to login |
| 403 | Forbidden — `AccessDenied` screen |
| 404 | Not found — `EmptyState` / notFound |
| 422 | Validation — map `errors` to form fields |
| 500 | Server error — `ErrorState` with retry |

---

## 10. API Endpoint Catalog

All endpoints are under **`/api/v1`**. Auth column: **Public** = no token, **Auth** = Bearer token, **Role** = token + role.

### Auth & Profiles

| Method | URL | Auth | Role |
|---|---|---|---|
| POST | `/auth/register` | Public | — |
| POST | `/auth/login` | Public | — |
| POST | `/auth/forgot-password` | Public | — |
| POST | `/auth/reset-password` | Public | — |
| POST | `/auth/logout` | Auth | — |
| POST | `/auth/refresh` | Auth | — |
| GET | `/auth/me` | Auth | — |
| GET | `/profiles/me` | Auth | — |
| PUT | `/profiles/me` | Auth | — |
| POST | `/profiles/me/avatar` | Auth | — (multipart `avatar`) |
| DELETE | `/profiles/me/avatar` | Auth | — |
| GET | `/profiles/{id}` | Auth | — |
| PUT | `/profiles/{id}` | Auth | owner, manager |
| GET | `/roles/available` | Auth | owner, manager |
| GET | `/user-roles` | Auth | owner, manager |
| POST | `/users/{userId}/roles` | Auth | owner, manager |
| DELETE | `/user-roles/{id}` | Auth | owner, manager |

### Master Data

| Method | URL | Auth | Role |
|---|---|---|---|
| GET | `/categories` | Public | — |
| GET | `/categories/tree` | Public | — |
| GET | `/categories/{id}` | Public | — |
| POST/PUT/DELETE | `/categories` | Auth | owner |
| GET | `/stores` | Auth | — |
| GET | `/stores/{id}` | Auth | — |
| GET | `/stores/{id}/employees` | Auth | manager, owner |
| POST/PUT/DELETE | `/stores` | Auth | owner |
| GET | `/employees` | Auth | manager, owner |
| GET | `/employees/technicians` | Auth | manager, owner |
| GET | `/employees/{id}` | Auth | manager, owner |
| GET | `/employees/{id}/performance` | Auth | manager, owner |
| PUT | `/employees/{id}` | Auth | manager, owner |
| PUT | `/employees/{id}/status` | Auth | manager, owner |
| POST | `/employees` | Auth | owner |
| DELETE | `/employees/{id}` | Auth | owner |
| GET | `/customers` | Auth | manager, technician, cashier, owner |
| GET | `/customers/{id}` | Auth | manager, technician, cashier, owner |
| GET | `/customers/{id}/loyalty-points` | Auth | manager, technician, cashier, owner |
| POST | `/customers` | Auth | manager, technician, cashier, owner |
| PUT | `/customers/{id}` | Auth | manager, technician, cashier, owner |
| PUT | `/customers/{id}/tier` | Auth | manager, owner |
| DELETE | `/customers/{id}` | Auth | owner |
| GET | `/warehouses` | Auth | manager, technician, cashier, owner |
| GET | `/warehouses/{id}` | Auth | manager, technician, cashier, owner |
| POST | `/warehouses` | Auth | owner |
| PUT | `/warehouses/{id}` | Auth | manager, owner |
| DELETE | `/warehouses/{id}` | Auth | owner |
| GET | `/suppliers` | Auth | manager, technician, cashier, owner |
| GET | `/suppliers/{id}` | Auth | manager, technician, cashier, owner |
| POST/PUT | `/suppliers` | Auth | manager, owner |
| PUT | `/suppliers/{id}/status` | Auth | manager, owner |
| DELETE | `/suppliers/{id}` | Auth | owner |

### Product Catalog

| Method | URL | Auth | Role |
|---|---|---|---|
| GET | `/products` | Public | — (paginated) |
| GET | `/products/featured` | Public | — |
| GET | `/products/search` | Public | — (paginated) |
| GET | `/products/{id}` | Public | — |
| GET | `/products/slug/{slug}` | Public | — |
| GET | `/products/{id}/availability` | Public | — |
| POST | `/products` | Auth | manager, owner |
| PUT | `/products/{id}` | Auth | manager, owner |
| PUT | `/products/{id}/publish` | Auth | manager, owner |
| PUT | `/products/{id}/unpublish` | Auth | manager, owner |
| DELETE | `/products/{id}` | Auth | owner |
| GET | `/products/{productId}/specs` | Public | — |
| POST/PUT/DELETE | `/products/{productId}/specs` | Auth | manager, owner |
| GET | `/products/{productId}/images` | Public | — |
| POST | `/products/{productId}/images` | Auth | manager, owner (multipart `image`) |
| PUT/DELETE | `/product-images/{id}` | Auth | manager, owner |
| PUT | `/product-images/{id}/primary` | Auth | manager, owner |
| GET | `/products/{productId}/reviews` | Public | — |
| POST | `/products/{productId}/reviews` | Auth | — |
| PUT/DELETE | `/product-reviews/{id}` | Auth | — |
| GET | `/reviews/pending` | Auth | manager, owner |
| PUT | `/product-reviews/{id}/approve` | Auth | manager, owner |
| PUT | `/product-reviews/{id}/reject` | Auth | manager, owner |

### Inventory

| Method | URL | Auth | Role |
|---|---|---|---|
| GET | `/inventory` | Auth | manager, technician, cashier, owner |
| GET | `/inventory/low-stock` | Auth | manager, technician, cashier, owner |
| GET | `/inventory/out-of-stock` | Auth | manager, technician, cashier, owner |
| GET | `/inventory/{id}` | Auth | manager, technician, cashier, owner |
| GET | `/inventory/{id}/movements` | Auth | manager, technician, cashier, owner |
| POST | `/inventory` | Auth | manager, owner |
| PUT | `/inventory/{id}` | Auth | manager, owner |
| POST | `/inventory/{id}/adjust` | Auth | manager, owner |
| GET | `/stock-units` | Auth | manager, technician, cashier, owner |
| GET | `/stock-units/{id}` | Auth | manager, technician, cashier, owner |
| GET | `/stock-units/serial/{serial}` | Auth | manager, technician, cashier, owner |
| POST/PUT | `/stock-units` | Auth | manager, technician, cashier, owner |
| PUT | `/stock-units/{id}/state` | Auth | manager, technician, cashier, owner |
| GET | `/stock-movements` | Auth | manager, technician, cashier, owner |
| GET | `/stock-movements/recent` | Auth | manager, technician, cashier, owner |
| GET | `/stock-movements/{id}` | Auth | manager, technician, cashier, owner |
| POST | `/stock-movements` | Auth | manager, technician, cashier, owner |
| GET | `/purchase-orders` | Auth | manager, technician, cashier, owner |
| GET | `/purchase-orders/{id}` | Auth | manager, technician, cashier, owner |
| GET | `/purchase-orders/{id}/lines` | Auth | manager, technician, cashier, owner |
| POST/PUT/DELETE | `/purchase-orders` | Auth | manager, owner |
| PUT | `/purchase-orders/{id}/submit` | Auth | manager, owner |
| PUT | `/purchase-orders/{id}/receive` | Auth | manager, owner |
| PUT | `/purchase-orders/{id}/approve` | Auth | owner |
| PUT | `/purchase-orders/{id}/complete` | Auth | owner |
| PUT | `/purchase-orders/{id}/cancel` | Auth | owner |

### E-commerce

| Method | URL | Auth | Role |
|---|---|---|---|
| GET | `/carts/me` | Auth | — |
| GET | `/carts/{id}/summary` | Auth | — |
| DELETE | `/carts/{id}/clear` | Auth | — |
| DELETE | `/carts/{id}` | Auth | — |
| GET | `/carts/{cartId}/items` | Auth | — |
| POST | `/carts/{cartId}/items` | Auth | — |
| PUT | `/cart-items/{id}/quantity` | Auth | — |
| DELETE | `/cart-items/{id}` | Auth | — |
| DELETE | `/carts/{cartId}/items/clear` | Auth | — |
| POST | `/coupons/validate` | Auth | — |
| GET | `/coupons` | Auth | manager, owner |
| GET | `/coupons/active` | Auth | manager, owner |
| GET | `/coupons/{id}` | Auth | manager, owner |
| POST/PUT | `/coupons` | Auth | manager, owner |
| DELETE | `/coupons/{id}` | Auth | owner |
| GET | `/wishlists/me` | Auth | — |
| POST | `/wishlists` | Auth | — |
| DELETE | `/wishlists/{id}` | Auth | — |
| DELETE | `/wishlists/products/{productId}` | Auth | — |
| GET | `/orders/me` | Auth | — |
| POST | `/orders/checkout` | Auth | — |
| GET | `/orders/{id}` | Auth | — |
| GET | `/orders/number/{orderNumber}` | Auth | — |
| PUT | `/orders/{id}/cancel` | Auth | — |
| GET | `/orders` | Auth | manager, technician, cashier, owner |
| PUT | `/orders/{id}/fulfill` | Auth | manager, technician, cashier, owner |
| PUT | `/orders/{id}/refund` | Auth | manager, owner |
| GET | `/orders/{orderId}/items` | Auth | — |
| GET | `/order-items/{id}` | Auth | — |

### Payments

| Method | URL | Auth | Role |
|---|---|---|---|
| POST | `/payway/webhooks` | **Public** | — (gateway callback) |
| GET | `/payway/webhooks` | Auth | owner |
| GET | `/payway/webhooks/{id}` | Auth | owner |
| POST | `/payway/webhooks/{id}/retry` | Auth | owner |
| GET | `/payments` | Auth | manager, technician, cashier, owner |
| GET | `/payments/{id}` | Auth | manager, technician, cashier, owner |
| GET | `/payments/order/{orderId}` | Auth | manager, technician, cashier, owner |
| POST | `/payments` | Auth | — |
| PUT | `/payments/{id}/confirm` | Auth | manager, technician, cashier, owner |
| PUT | `/payments/{id}/refund` | Auth | manager, owner |
| GET | `/payway/batches` | Auth | manager, owner |
| GET | `/payway/batches/{id}` | Auth | manager, owner |
| GET | `/payway/batches/{id}/transactions` | Auth | manager, owner |
| POST | `/payway/batches/settle` | Auth | owner |
| GET | `/coupon-redemptions` | Auth | manager, owner |
| GET | `/coupon-redemptions/{id}` | Auth | manager, owner |
| GET | `/coupons/{couponId}/redemptions` | Auth | manager, owner |
| GET | `/customers/{customerId}/redemptions` | Auth | manager, technician, cashier, owner |

### Invoicing

| Method | URL | Auth | Role |
|---|---|---|---|
| GET | `/invoices/{id}` | Auth | — |
| GET | `/invoices/{id}/pdf` | Auth | — |
| GET | `/invoices/{invoiceId}/lines` | Auth | — |
| GET | `/invoices` | Auth | manager, technician, cashier, owner |
| POST | `/invoices` | Auth | manager, technician, cashier, owner |
| PUT | `/invoices/{id}` | Auth | manager, technician, cashier, owner |
| PUT | `/invoices/{id}/mark-paid` | Auth | manager, technician, cashier, owner |
| POST | `/invoices/{id}/send-email` | Auth | manager, technician, cashier, owner |
| PUT | `/invoices/{id}/void` | Auth | manager, owner |
| POST | `/invoices/{invoiceId}/lines` | Auth | manager, technician, cashier, owner |
| PUT | `/invoice-lines/{id}` | Auth | manager, technician, cashier, owner |
| DELETE | `/invoice-lines/{id}` | Auth | manager, technician, cashier, owner |

### Repair Services

| Method | URL | Auth | Role |
|---|---|---|---|
| GET | `/services` | Public | — |
| GET | `/services/{slug}` | Public | — |
| POST | `/services` | Auth | manager, owner |
| PUT | `/services/{id}` | Auth | manager, owner |
| PUT | `/services/{id}/activate` | Auth | manager, owner |
| PUT | `/services/{id}/deactivate` | Auth | manager, owner |
| DELETE | `/services/{id}` | Auth | owner |
| GET | `/appointments/me` | Auth | — |
| GET | `/appointments/available-slots` | Auth | — |
| POST | `/appointments` | Auth | — |
| PUT | `/appointments/{id}/cancel` | Auth | — |
| GET | `/appointments/{id}` | Auth | — |
| PUT | `/appointments/{id}` | Auth | — |
| GET | `/appointments` | Auth | manager, technician, cashier, owner |
| PUT | `/appointments/{id}/confirm` | Auth | manager, technician, cashier, owner |
| GET | `/repair-jobs/me` | Auth | — |
| PUT | `/repair-jobs/{id}/approve-quote` | Auth | — |
| GET | `/repair-jobs/{jobNumber}` | Auth | — |
| GET | `/repair-jobs/{id}/timeline` | Auth | — |
| GET | `/repair-jobs` | Auth | manager, technician, cashier, owner |
| POST | `/repair-jobs` | Auth | manager, technician, cashier, owner |
| PUT | `/repair-jobs/{id}` | Auth | manager, technician, cashier, owner |
| PUT | `/repair-jobs/{id}/quote` | Auth | technician, manager, owner |
| PUT | `/repair-jobs/{id}/status` | Auth | technician, manager, owner |
| PUT | `/repair-jobs/{id}/complete` | Auth | technician, manager, owner |
| PUT | `/repair-jobs/{id}/assign` | Auth | manager, owner |
| GET | `/repair-jobs/{jobId}/events` | Auth | — |
| POST | `/repair-jobs/{jobId}/events` | Auth | manager, technician, cashier, owner |
| PUT | `/repair-events/{id}` | Auth | manager, technician, cashier, owner |
| DELETE | `/repair-events/{id}` | Auth | manager, owner |
| GET | `/repair-jobs/{jobId}/parts` | Auth | manager, technician, cashier, owner |
| POST | `/repair-jobs/{jobId}/parts` | Auth | technician, manager, owner |
| PUT | `/repair-parts/{id}` | Auth | technician, manager, owner |
| DELETE | `/repair-parts/{id}` | Auth | technician, manager, owner |

### Warranty

| Method | URL | Auth | Role |
|---|---|---|---|
| GET | `/warranties/me` | Auth | — |
| GET | `/warranties/check` | Auth | — |
| GET | `/warranties/{id}` | Auth | — |
| GET | `/warranties` | Auth | manager, technician, cashier, owner |
| POST | `/warranties` | Auth | manager, technician, cashier, owner |
| PUT | `/warranties/{id}` | Auth | manager, technician, cashier, owner |
| PUT | `/warranties/{id}/void` | Auth | manager, owner |
| GET | `/warranty-claims/me` | Auth | — |
| POST | `/warranty-claims` | Auth | — |
| GET | `/warranty-claims/{claimCode}` | Auth | — |
| GET | `/warranty-claims` | Auth | manager, technician, cashier, owner |
| PUT | `/warranty-claims/{id}` | Auth | manager, technician, cashier, owner |
| PUT | `/warranty-claims/{id}/close` | Auth | manager, technician, cashier, owner |
| PUT | `/warranty-claims/{id}/approve` | Auth | manager, owner |
| PUT | `/warranty-claims/{id}/reject` | Auth | manager, owner |

### Support

| Method | URL | Auth | Role |
|---|---|---|---|
| GET | `/support-tickets/me` | Auth | — |
| POST | `/support-tickets` | Auth | — |
| GET | `/support-tickets/{ticketCode}` | Auth | — |
| PUT | `/support-tickets/{id}/reopen` | Auth | — |
| GET | `/support-tickets` | Auth | manager, technician, cashier, owner |
| PUT | `/support-tickets/{id}` | Auth | manager, technician, cashier, owner |
| PUT | `/support-tickets/{id}/resolve` | Auth | manager, technician, cashier, owner |
| PUT | `/support-tickets/{id}/close` | Auth | manager, technician, cashier, owner |
| PUT | `/support-tickets/{id}/assign` | Auth | manager, owner |
| GET | `/support-tickets/{ticketId}/messages` | Auth | — |
| POST | `/support-tickets/{ticketId}/messages` | Auth | — |
| PUT | `/ticket-messages/{id}` | Auth | — |
| DELETE | `/ticket-messages/{id}` | Auth | — |

### Content & Communication

| Method | URL | Auth | Role |
|---|---|---|---|
| GET | `/notifications/me` | Auth | — |
| GET | `/notifications/unread` | Auth | — |
| PUT | `/notifications/read-all` | Auth | — |
| DELETE | `/notifications/clear` | Auth | — |
| PUT | `/notifications/{id}/read` | Auth | — |
| DELETE | `/notifications/{id}` | Auth | — |
| GET | `/blog-posts` | Public | — |
| GET | `/blog-posts/{slug}` | Public | — |
| GET | `/blog-posts/drafts` | Auth | manager, owner |
| POST/PUT/DELETE | `/blog-posts` | Auth | manager, owner |
| PUT | `/blog-posts/{id}/publish` | Auth | manager, owner |
| PUT | `/blog-posts/{id}/unpublish` | Auth | manager, owner |
| GET | `/plans` | Public | — |
| GET | `/plans/{id}` | Public | — |
| POST/PUT/DELETE | `/plans` | Auth | manager, owner |
| PUT | `/plans/{id}/feature` | Auth | manager, owner |

### Analytics & Reporting

| Method | URL | Auth | Role |
|---|---|---|---|
| GET | `/reports` | Auth | manager, owner |
| GET | `/reports/types` | Auth | manager, owner |
| GET | `/reports/{reportCode}` | Auth | manager, owner |
| POST | `/reports` | Auth | manager, owner |
| GET | `/reports/{id}/download` | Auth | manager, owner |
| DELETE | `/reports/{id}` | Auth | manager, owner |
| GET | `/audit-logs` | Auth | owner |
| GET | `/audit-logs/{id}` | Auth | owner |
| GET | `/audit-logs/user/{userId}` | Auth | owner |
| GET | `/audit-logs/entity/{type}/{id}` | Auth | owner |

---

## 11. TypeScript ↔ Laravel Data Mapping

The frontend mock types (`src/lib/mock-data.ts`) map to backend DTOs as follows.

### Product

| Frontend (mock) | Backend (ProductResponseDTO) | Notes |
|---|---|---|
| `id: string` | `id: number` | **Type change** — backend uses integer IDs |
| `name` | `name` | |
| `brand` | `brand` | |
| `category: string` | `category: {id, slug, name, ...}` | **Shape change** — nested object |
| `price: number` | `price: string` | **Type change** — decimal serialized as string |
| `compareAt?` | `compare_at_price` | **Rename** |
| `rating` | `rating_avg` | **Rename** |
| `reviews` | `review_count` | **Rename** |
| `stock` | — | Not on product; use `/products/{id}/availability` or inventory |
| `sku` | `sku` | |
| `badge?` | `badge` | |
| `specs` | `spec` (nested) | **Shape change** |
| `blurb` | `blurb` | |
| — | `slug`, `is_active`, `is_featured`, `created_at`, `updated_at` | New fields |

### Order

| Frontend (mock) | Backend (OrderResponseDTO) | Notes |
|---|---|---|
| `id: string` | `id: number` | Type change |
| `orderNumber` | `order_number` | Rename |
| `status` | `status` | Values: `pending, paid, fulfilled, refunded, cancelled` |
| `total` | `grand_total` | Rename |
| — | `subtotal`, `discount_total`, `tax_total`, `shipping_total` | New fields |
| — | `customer_id`, `store_id`, `payment_method`, `placed_at`, `eta` | New fields |

### Payment

| Frontend (mock) | Backend (PaymentResponseDTO) | Notes |
|---|---|---|
| `tran` | `tran_id` | Rename |
| `authCode` | `auth_code` | Rename |
| `fee` | `fee` | |
| `net` | `net` | |
| `batch` | `batch_id` | Rename |
| `method` | `method` | Values: `payway_card, khqr, aba_deeplink, bakong, card, cash` |
| `status` | `status` | Values: `pending, settled, refunded, failed` |

### Repair Job

| Frontend (mock) | Backend (RepairJobResponseDTO) | Notes |
|---|---|---|
| `jobNumber` | `job_number` | Rename |
| `status` | `status` | Values: `received, diagnosing, awaiting_parts, in_repair, quality_check, ready, completed, cancelled` |
| `priority` | `priority` | Values: `low, normal, high, urgent` |
| `cost` | `quote_amount` / `final_amount` | Split |
| `technician` | `technician_id` | Rename |

### Status value mapping (frontend label → backend enum)

| Frontend label | Backend value |
|---|---|
| `Received` | `received` |
| `Diagnosing` | `diagnosing` |
| `Awaiting parts` | `awaiting_parts` |
| `In repair` | `in_repair` |
| `Quality check` | `quality_check` |
| `Ready` | `ready` |
| `Completed` | `completed` |
| `ABA PayWay card` | `payway_card` |
| `KHQR` | `khqr` |
| `ABA Pay deeplink` | `aba_deeplink` |
| `Bakong wallet` | `bakong` |

> **Rule:** the frontend must send backend enum values (lowercase snake_case) and map backend values to display labels. Never send display labels to the API.

---

## 12. State Management / Store Integration

The frontend uses **TanStack Query** (installed, currently unused) + React Context. There is no Pinia (this is React).

### Recommended structure

```
src/
├── lib/
│   ├── api/
│   │   ├── client.ts        # central HTTP client (§6)
│   │   └── endpoints.ts     # URL constants
│   └── auth/
│       ├── auth-context.tsx # AuthProvider: user, profile, roles, token, login/logout
│       └── use-auth.ts      # useAuth() hook
├── services/
│   ├── auth.service.ts
│   ├── product.service.ts
│   ├── order.service.ts
│   ├── payment.service.ts
│   ├── repair.service.ts
│   └── ... (one per module)
└── hooks/
    └── queries/             # useProducts(), useOrders(), etc.
```

### Auth context (target design)

```tsx
// AuthProvider responsibilities
- state: { user, profile, roles, token, status: "loading" | "authenticated" | "unauthenticated" }
- login(email, password)  → POST /auth/login → store token → GET /auth/me → set user/roles
- register(payload)      → POST /auth/register → store token → GET /auth/me
- logout()               → POST /auth/logout → clear storage → reset state
- refresh()              → POST /auth/refresh → update token
- can(role)              → derived from roles
```

### Route guards (target design)

Move guarding from render-time `can()` checks (`dash-shell.tsx`) into router `beforeLoad`:

```tsx
// router.tsx
beforeLoad: async () => {
  const auth = getAuthState(); // from context
  if (auth.status === "unauthenticated") throw redirect({ to: "/login" });
}
```

- `/dashboard/*` → requires `customer` role (or any authenticated user).
- `/admin/*` → requires one of `owner, manager, technician, cashier`.
- Keep the existing `permissionForPath` / `can()` matrix in `src/lib/roles.ts` for UI-level permission filtering, but back it with real roles from the API.

---

## 13. Frontend Service Layer

One service per module, each returning typed data and using the central client.

```ts
// src/services/product.service.ts (target design)
import { api } from "@/lib/api/client";
import type { Product, Paginated } from "@/types";

export const productService = {
  list: (params: { page?: number; per_page?: number; search?: string; category_id?: number; sort?: string; order?: string }) =>
    api<Paginated<Product>>("/products", { params }),
  featured: () => api<Product[]>("/products/featured"),
  bySlug: (slug: string) => api<Product>(`/products/slug/${slug}`),
  byId: (id: number) => api<Product>(`/products/${id}`),
};
```

Rules:
- Components never call `api()` directly — they call services.
- Services return the unwrapped `data` (the client unwraps the envelope).
- Query hooks (`useProducts`, `useOrders`) wrap services with TanStack Query for caching/loading/error states.

---

## 14. Form Validation

The frontend has `react-hook-form` + `zod` + `@hookform/resolvers` installed but **unused**. Use them.

### Client-side (zod) vs server-side (Laravel)

| Field | Frontend rule (zod) | Backend rule (Laravel) |
|---|---|---|
| `name` | `min(1).max(255)` | `required\|string\|max:255` |
| `email` | `email()` | `required\|string\|email\|max:255\|unique:users,email` |
| `password` | `min(8)` | `required\|string\|min:8\|confirmed` |
| `password_confirmation` | match password | `confirmed` |

### Mapping 422 errors to form fields

```ts
// react-hook-form + zod resolver
try {
  await login(data);
} catch (e) {
  if (e instanceof ApiError && e.status === 422) {
    // e.errors = { email: ["..."], password: ["..."] }
    Object.entries(e.errors).forEach(([field, messages]) =>
      setError(field as FieldPath<T>, { message: messages[0] }),
    );
  }
}
```

> The backend remains the source of truth for validation. Frontend validation is UX only.

---

## 15. Loading / Success / Error / Empty States

The frontend already has the components. Wire them to query states.

| State | Component | Source |
|---|---|---|
| Loading | `Skeleton` rows in `DataTable`, `Skeleton` cards | `src/components/ui/skeleton.tsx` |
| Error | `ErrorState` (500-style, retry) | `src/components/shared/error-state.tsx` |
| Forbidden | `AccessDenied` | `src/components/shared/error-state.tsx` |
| Empty | `EmptyState` | `src/components/shared/empty-state.tsx` |
| Success | page content | — |

```tsx
// target pattern with TanStack Query
const { data, isLoading, isError, error, refetch } = useProducts();
if (isLoading) return <Skeleton className="h-40 w-full" />;
if (isError) return <ErrorState error={error} onRetry={refetch} />;
if (!data?.length) return <EmptyState title="No products" />;
return <ProductGrid products={data} />;
```

---

## 16. Pagination

### Backend reality (verified)

- **Paginated:** `GET /products`, `GET /products/search`, `GET /user-roles`.
  - Params: `page`, `per_page` (default 20, max 100), `sort`, `order`.
  - Response: `meta: { page, per_page, total, last_page }`.
- **NOT paginated (return full arrays):** orders, payments, invoices, webhooks, batches, customers, employees, etc.

### Frontend handling

- For paginated endpoints, use `meta` to drive the existing `DataTable` pagination (`src/components/shared/data-table.tsx` already has client-side pagination with `pageSize`).
- For unpaginated endpoints, either render all rows or add client-side pagination in `DataTable`.
- **Backend gap:** if the frontend needs server-side pagination on orders/payments/etc., the backend must add it (see §25, P2 tasks). Do not assume it exists.

---

## 17. Search / Filter / Sort

### Backend support (verified)

| Endpoint | Search | Filter | Sort |
|---|---|---|---|
| `GET /products` | `search` (name/sku/brand LIKE) | `category_id`, `min_price`, `max_price`, `is_featured` | `sort` (`price`, `name`, `created_at`) + `order` (`asc`/`desc`) |
| `GET /products/search` | `q` | — | — |
| `GET /orders` | — | `status` | — |
| `GET /payments` | — | `status`, `method` | — |
| Most other lists | — | — | — |

### Frontend handling

- Product list: pass `search`, `category_id`, `min_price`, `max_price`, `sort`, `order`, `page`, `per_page` as query params.
- Orders/payments: pass `status` / `method` filters.
- The `DataTable`'s built-in client-side search/filter can be used for small datasets, but for products use server-side params.

---

## 18. File Upload

### Backend (verified)

| Endpoint | Field | Rules | Storage | Stored value |
|---|---|---|---|---|
| `POST /profiles/me/avatar` | `avatar` | `image\|mimes:jpeg,png,jpg,webp\|max:2048` | disk `public`, path `avatars/...` | **relative path** in `avatar_url` |
| `POST /products/{productId}/images` | `image` | `image\|mimes:jpeg,png,jpg,gif,webp\|max:5120` | disk `public`, path `product-images/...` | **full URL** in `url` |

### Frontend handling

```ts
// target: avatar upload
const formData = new FormData();
formData.append("avatar", file);
await api("/profiles/me/avatar", { method: "POST", formData, auth: true });
```

- Send `multipart/form-data` via the central client (do not set `Content-Type` manually).
- **Avatar URL caveat:** `avatar_url` is a relative path (`avatars/abc12_john.jpg`). The frontend must prefix it with `VITE_API_URL`'s origin + `/storage/` → `http://localhost:3791/storage/avatars/abc12_john.jpg`.
- **Product image URL caveat:** `url` is already a full URL — display as-is.
- The repair wizard's decorative file input (`src/routes/repairs/index.tsx`) has no upload endpoint — leave as-is or wire to a future endpoint.

---

## 19. Payment Integration

### Backend reality (verified — IMPORTANT)

**The ABA PayWay integration is STUBBED / simulated. There is no real gateway call.**

- No outbound HTTP to ABA, no `config/services.php` PayWay entry, no `PAYWAY_*`/`ABA_*` env keys, no signature verification.
- `docs/ABAGateway.md` is a **planning document** describing a future integration — it is **not** implemented.
- `POST /payments` creates a local `pending` payment row and returns a `tran_id`. **No checkout URL / redirect is returned.**
- Payment status changes happen via:
  - `PUT /payments/{id}/confirm` (staff role) — manual confirmation, or
  - `POST /payway/webhooks` (public) — simulated gateway callback.

### Payment statuses

`pending → settled → refunded`, plus `failed`. Order statuses: `pending → paid → fulfilled/refunded/cancelled`.

### Frontend flow (current mock → target)

```
Current (mock):  checkout.tsx computes totals locally → toast "Payment authorised"
Target:          checkout.tsx → POST /orders/checkout → POST /payments → poll/confirm
                 → GET /orders/me → dashboard/payments.tsx shows real data
```

### Target flow (once real ABA integration is built)

```
Frontend → POST /orders/checkout → POST /payments → Laravel → ABA PayWay
        → redirect to ABA checkout URL → customer pays
        → ABA webhook → POST /api/v1/payway/webhooks → Laravel updates payment + order
        → Frontend polls GET /payments/order/{orderId} or GET /orders/{id} → shows status
```

### Rules

- **Never expose payment secrets to the frontend.** No merchant ID, API key, or webhook secret in `VITE_*` vars.
- The frontend must **not** trust its own price calculations — the backend computes totals and validates the amount.
- The frontend should display the payment status returned by the API and poll for updates; it must not mark payments as settled itself.
- Until the real ABA integration exists, the frontend can use `POST /payments` + `PUT /payments/{id}/confirm` (staff) or the public webhook for testing, but this must be clearly marked as **simulated**.

---

## 20. CORS

### Backend reality (verified)

- There is **no `config/cors.php`**. Laravel framework defaults apply:
  - `allowed_origins: ['*']`, `allowed_methods: ['*']`, `allowed_headers: ['*']`, `supports_credentials: false`.
- CORS is effectively **wide open**.

### Recommendation

- For development this works, but before production, add `config/cors.php` restricting `allowed_origins` to `http://localhost:3000` (and the production frontend domain).
- Keep `supports_credentials: false` (the frontend uses a bearer token, not cookies).

---

## 21. Security Rules

The integration must **never**:

- Expose Laravel secrets, database credentials, AWS credentials, or ABA PayWay keys to the frontend.
- Commit `.env` files (only `.env.example`).
- Trust frontend prices — the backend recalculates totals server-side.
- Trust frontend roles/permissions — the backend enforces `role:` middleware on every protected route.
- Bypass backend validation — the backend validates all input.
- Let the frontend mark payments as settled — only the backend (confirm/webhook) changes payment status.

Backend remains responsible for: validation, authorization, business rules, final price calculation, payment verification, and webhook verification.

---

## 22. Docker Development Workflow

```sh
# 1. Start PostgreSQL
cd docker
docker compose up -d postgres

# 2. Start backend (Laravel on :3791)
docker compose up -d backend
docker compose exec backend php artisan migrate
docker compose exec backend php artisan db:seed   # if seeders exist

# 3. Start frontend (Vite on :3000)
docker compose up -d frontend
```

- Backend: `http://localhost:3791` (API at `http://localhost:3791/api/v1`)
- Frontend: `http://localhost:3000`
- pgAdmin: `http://localhost:5050`
- PostgreSQL host port `5433` → container `5432`. Laravel uses `DB_HOST=postgres DB_PORT=5432`.

### Useful commands

```sh
docker compose exec backend php artisan route:list
docker compose exec backend php artisan migrate:status
docker compose exec backend php artisan config:clear
docker compose logs -f backend
```

---

## 23. Integration Checklist

### Foundation
- [ ] Create `TwinTech_Frontend/.env` + `.env.example` with `VITE_API_URL=http://localhost:3791/api/v1`
- [ ] Create `src/lib/api/client.ts` (central HTTP client, token attach, envelope unwrap)
- [ ] Create `src/types/` with backend-aligned TypeScript types
- [ ] Create `src/services/*.service.ts` (auth, product, order, payment, repair, ...)

### Auth
- [ ] Wire `login.tsx` → `POST /auth/login` + `GET /auth/me`
- [ ] Wire `register.tsx` → `POST /auth/register`
- [ ] Wire `forgot-password.tsx` → `POST /auth/forgot-password`
- [ ] Create `AuthProvider` context (user, profile, roles, token)
- [ ] Add token refresh on 401
- [ ] Add router `beforeLoad` guards for `/dashboard/*` and `/admin/*`
- [ ] Replace `twintech.role` demo switcher with real roles

### Pages (replace mock-data imports with query hooks)
- [ ] `/products` + `/products/$productId` → `GET /products`, `GET /products/slug/{slug}`
- [ ] `/cart` → `GET /carts/me`, cart item endpoints
- [ ] `/checkout` → `POST /orders/checkout`, `POST /payments`
- [ ] `/dashboard/orders` → `GET /orders/me`
- [ ] `/dashboard/payments` + `/dashboard/receipt/$id` → `GET /payments/order/{orderId}`, `GET /payments/{id}`
- [ ] `/dashboard/repairs` → `GET /repair-jobs/me`
- [ ] `/dashboard/warranty` → `GET /warranties/me`, `GET /warranty-claims/me`
- [ ] `/dashboard/support` → `GET /support-tickets/me`
- [ ] `/dashboard/invoices` → `GET /invoices/{id}`, `GET /invoices`
- [ ] `/dashboard/notifications` → `GET /notifications/me`
- [ ] `/dashboard/settings` → `GET/PUT /profiles/me`, `POST /profiles/me/avatar`
- [ ] `/admin/orders` → `GET /orders`
- [ ] `/admin/payments` + `/admin/payway` → `GET /payments`, `GET /payway/batches`, `GET /payway/webhooks`
- [ ] `/admin/products` → `GET /products` + product CRUD
- [ ] `/admin/inventory` → `GET /inventory`, `GET /inventory/low-stock`
- [ ] `/admin/repairs` → `GET /repair-jobs`
- [ ] `/admin/customers` → `GET /customers`
- [ ] `/admin/employees` → `GET /employees`
- [ ] `/admin/roles` → `GET /roles/available`, `GET /user-roles`
- [ ] `/admin/audit-logs` → `GET /audit-logs`
- [ ] `/admin/invoices` → `GET /invoices`
- [ ] `/blog` → `GET /blog-posts`
- [ ] `/stores` → `GET /stores`
- [ ] `/repairs` → `GET /services`, `POST /appointments`

### Cross-cutting
- [ ] Map all status enums (frontend label ↔ backend value)
- [ ] Handle 422 → form field errors
- [ ] Handle 401 → refresh/redirect
- [ ] Handle 403 → AccessDenied
- [ ] Handle 404 → EmptyState
- [ ] Wire loading/error/empty states to query states
- [ ] Avatar URL prefixing (`/storage/`)
- [ ] Verify CORS config before production

---

## 24. Integration Matrix

| Module | Frontend page | Frontend service | Backend API | Status | Problem |
|---|---|---|---|---|---|
| Auth | `/login` | — (mock) | `POST /auth/login` | **Missing** | No API client, no token storage, mock timeout |
| Auth | `/register` | — (mock) | `POST /auth/register` | **Missing** | Mock timeout, no API call |
| Auth | `/forgot-password` | — (mock) | `POST /auth/forgot-password` | **Missing** | Mock, no API call |
| Auth | `/dashboard`, `/admin` | — | `GET /auth/me` | **Missing** | No auth context, no route guards |
| Users | `/admin/roles` | — (mock) | `GET /roles/available`, `GET /user-roles` | **Missing** | Demo role switcher in localStorage |
| Products | `/products`, `/products/$productId` | — (mock) | `GET /products`, `GET /products/slug/{slug}` | **Missing** | Mock data; ID type mismatch (string vs number) |
| Products | `/admin/products` | — (mock) | `GET /products` + CRUD | **Missing** | Mock data |
| Categories | `/products` | — (mock) | `GET /categories` | **Missing** | Mock data |
| Cart | `/cart` | — (mock) | `GET /carts/me`, cart items | **Missing** | Mock products.slice; coupon hardcoded |
| Checkout | `/checkout` | — (mock) | `POST /orders/checkout`, `POST /payments` | **Missing** | Local totals, toast-only payment |
| Orders | `/dashboard/orders` | — (mock) | `GET /orders/me` | **Missing** | Mock `customerOrders` |
| Orders | `/admin/orders` | — (mock) | `GET /orders` | **Missing** | Mock; backend not paginated |
| Payments | `/dashboard/payments` | — (mock) | `GET /payments/order/{orderId}` | **Missing** | Mock `customerPayments` |
| Payments | `/admin/payments`, `/admin/payway` | — (mock) | `GET /payments`, `GET /payway/batches`, `GET /payway/webhooks` | **Missing** | Mock; PayWay is stubbed on backend |
| Receipt | `/dashboard/receipt/$id` | — (mock) | `GET /payments/{id}` | **Missing** | Mock `payWayPayments` lookup |
| Repairs | `/repairs` | — (mock) | `GET /services`, `POST /appointments` | **Missing** | Fake RPR-2xxx booking wizard |
| Repairs | `/dashboard/repairs` | — (mock) | `GET /repair-jobs/me` | **Missing** | Mock `repairJobs` |
| Repairs | `/admin/repairs` | — (mock) | `GET /repair-jobs` | **Missing** | Mock |
| Warranty | `/dashboard/warranty` | — (mock) | `GET /warranties/me`, `GET /warranty-claims/me` | **Missing** | Mock `customerWarranty` |
| Support | `/dashboard/support` | — (mock) | `GET /support-tickets/me` | **Missing** | Mock `supportTickets` |
| Invoices | `/dashboard/invoices`, `/admin/invoices` | — (mock) | `GET /invoices` | **Missing** | Mock `invoicesList` |
| Notifications | `/dashboard/notifications` | — (mock) | `GET /notifications/me` | **Missing** | Mock |
| Blog | `/blog`, `/blog/$slug` | — (mock) | `GET /blog-posts` | **Missing** | Mock `posts` |
| Stores | `/stores` | — (mock) | `GET /stores` | **Missing** | Mock `stores` |
| Inventory | `/admin/inventory` | — (mock) | `GET /inventory`, `GET /inventory/low-stock` | **Missing** | Mock |
| Suppliers | `/admin/suppliers` | — (mock) | `GET /suppliers` | **Missing** | Mock |
| Purchase orders | `/admin/purchase-orders` | — (mock) | `GET /purchase-orders` | **Missing** | Mock |
| Customers | `/admin/customers` | — (mock) | `GET /customers` | **Missing** | Mock |
| Employees | `/admin/employees`, `/admin/technicians` | — (mock) | `GET /employees` | **Missing** | Mock |
| Audit logs | `/admin/audit-logs` | — (mock) | `GET /audit-logs` | **Missing** | Mock |
| Reports | `/admin/reports` | — (mock) | `GET /reports` | **Missing** | Mock |
| Analytics | `/admin`, `/admin/analytics` | — (mock) | `GET /reports` (or none) | **Missing** | Mock `revenueSeries`; no analytics endpoint |
| Profile | `/dashboard/settings` | — (mock) | `GET/PUT /profiles/me`, `POST /profiles/me/avatar` | **Missing** | Local state form |
| File upload | repair wizard | — | (none) | **Blocked** | No upload endpoint for repair photos |

> **Every module is currently "Missing"** because the frontend has zero API integration. The backend endpoints exist and are ready; the frontend data layer does not.

---

## 25. Prioritized Implementation Plan

### P0 — Critical (foundation — everything depends on this)

#### P0-1 — Create central API client
- **Files:** `TwinTech_Frontend/src/lib/api/client.ts`, `TwinTech_Frontend/src/lib/api/endpoints.ts`, `TwinTech_Frontend/.env`, `.env.example`
- **Frontend:** HTTP client with `VITE_API_URL`, bearer-token attach, envelope unwrap, `ApiError` class, 401 refresh hook.
- **Backend:** none (endpoints exist).
- **API:** all.
- **Expected:** all future services use one client.
- **Dependencies:** none.

#### P0-2 — Real authentication
- **Files:** `src/lib/auth/auth-context.tsx`, `src/lib/auth/use-auth.ts`, `src/routes/login.tsx`, `src/routes/register.tsx`, `src/routes/forgot-password.tsx`, `src/router.tsx`
- **Frontend:** wire login/register/forgot to real endpoints; store JWT; load `/auth/me`; add `beforeLoad` guards; replace `twintech.role` demo switcher.
- **Backend:** none (auth endpoints exist and are verified).
- **API:** `POST /auth/login`, `POST /auth/register`, `POST /auth/forgot-password`, `GET /auth/me`, `POST /auth/logout`, `POST /auth/refresh`.
- **Expected:** users can log in/out; protected routes redirect to `/login`; roles come from the API.
- **Dependencies:** P0-1.

#### P0-3 — TypeScript types aligned to backend DTOs
- **Files:** `TwinTech_Frontend/src/types/*.ts`
- **Frontend:** define `User`, `Profile`, `Product`, `Order`, `Payment`, `RepairJob`, etc. matching backend DTO field names and enum values.
- **Backend:** none.
- **Expected:** type-safe services.
- **Dependencies:** P0-1.

### P1 — High (core customer + admin pages)

#### P1-1 — Product catalog
- **Files:** `src/services/product.service.ts`, `src/hooks/queries/use-products.ts`, `src/routes/products/index.tsx`, `src/routes/products/$productId.tsx`, `src/routes/wishlist.tsx`
- **Frontend:** query hooks; replace mock imports; add loading/error/empty states; server-side search/filter/sort/pagination.
- **Backend:** verify `GET /products` response (paginated, `meta`).
- **API:** `GET /products`, `GET /products/slug/{slug}`, `GET /products/featured`, `GET /categories`.
- **Expected:** product list/detail show real PostgreSQL data.
- **Dependencies:** P0-1, P0-3.

#### P1-2 — Customer orders + checkout
- **Files:** `src/services/order.service.ts`, `src/services/cart.service.ts`, `src/routes/cart.tsx`, `src/routes/checkout.tsx`, `src/routes/dashboard/orders.tsx`
- **Frontend:** cart via `/carts/me`; checkout via `POST /orders/checkout`; order list via `GET /orders/me`.
- **Backend:** verify `POST /orders/checkout` request body (checkout DTO) and response.
- **API:** `GET /carts/me`, cart items, `POST /orders/checkout`, `GET /orders/me`.
- **Expected:** cart and checkout flow against real backend; order totals computed server-side.
- **Dependencies:** P0-1, P0-2, P0-3.

#### P1-3 — Payments (customer + admin)
- **Files:** `src/services/payment.service.ts`, `src/routes/dashboard/payments.tsx`, `src/routes/dashboard/receipt.$id.tsx`, `src/routes/admin/payments.tsx`, `src/routes/admin/payway.tsx`
- **Frontend:** payment history via `GET /payments/order/{orderId}`; admin ledger via `GET /payments`, `GET /payway/batches`, `GET /payway/webhooks`.
- **Backend:** none (endpoints exist). Note PayWay is **stubbed** — document as simulated until real ABA integration.
- **API:** `GET /payments`, `GET /payments/{id}`, `GET /payments/order/{orderId}`, `GET /payway/batches`, `GET /payway/webhooks`.
- **Expected:** payment history and admin PayWay views show real data.
- **Dependencies:** P0-1, P0-2, P0-3.

#### P1-4 — Repair jobs (customer + admin)
- **Files:** `src/services/repair.service.ts`, `src/routes/dashboard/repairs.tsx`, `src/routes/admin/repairs.tsx`, `src/routes/repairs/index.tsx`
- **Frontend:** customer jobs via `GET /repair-jobs/me`; admin via `GET /repair-jobs`; booking wizard → `POST /appointments`.
- **Backend:** verify `POST /appointments` and `POST /repair-jobs` request bodies.
- **API:** `GET /repair-jobs/me`, `GET /repair-jobs`, `GET /services`, `POST /appointments`.
- **Expected:** repair lists and booking show real data.
- **Dependencies:** P0-1, P0-2, P0-3.

#### P1-5 — Profile & avatar
- **Files:** `src/services/profile.service.ts`, `src/routes/dashboard/settings.tsx`
- **Frontend:** `GET/PUT /profiles/me`; avatar upload via FormData; prefix avatar URL with `/storage/`.
- **Backend:** none (endpoints exist).
- **API:** `GET /profiles/me`, `PUT /profiles/me`, `POST /profiles/me/avatar`, `DELETE /profiles/me/avatar`.
- **Expected:** settings page reads/writes real profile; avatar uploads work.
- **Dependencies:** P0-1, P0-2.

### P2 — Medium (admin modules)

#### P2-1 — Admin orders, inventory, customers, employees
- **Files:** `src/routes/admin/orders.tsx`, `src/routes/admin/inventory/*`, `src/routes/admin/customers.tsx`, `src/routes/admin/employees.tsx`
- **Frontend:** query hooks + tables.
- **Backend:** **add pagination** to `GET /orders`, `GET /inventory`, `GET /customers`, `GET /employees` (currently unpaginated arrays).
- **API:** `GET /orders`, `GET /inventory`, `GET /inventory/low-stock`, `GET /customers`, `GET /employees`.
- **Expected:** admin tables show real data with pagination.
- **Dependencies:** P0-1, P0-2, P0-3.

#### P2-2 — Admin products CRUD + images
- **Files:** `src/routes/admin/products.tsx`, `src/services/product.service.ts`
- **Frontend:** create/update/publish/unpublish; image upload via FormData.
- **Backend:** none (endpoints exist).
- **API:** `POST/PUT/DELETE /products`, `POST /products/{id}/images`, `PUT /product-images/{id}/primary`.
- **Expected:** admin can manage products and images.
- **Dependencies:** P1-1.

#### P2-3 — Warranty, support, invoices, notifications
- **Files:** `src/routes/dashboard/warranty.tsx`, `src/routes/dashboard/support.tsx`, `src/routes/dashboard/invoices.tsx`, `src/routes/dashboard/notifications.tsx`, `src/routes/admin/warranty.tsx`, `src/routes/admin/invoices.tsx`
- **Frontend:** query hooks for each module.
- **Backend:** none (endpoints exist).
- **API:** `GET /warranties/me`, `GET /warranty-claims/me`, `GET /support-tickets/me`, `GET /invoices`, `GET /notifications/me`.
- **Expected:** customer portal modules show real data.
- **Dependencies:** P0-1, P0-2.

#### P2-4 — Roles & access (admin)
- **Files:** `src/routes/admin/roles.tsx`, `src/services/user-role.service.ts`
- **Frontend:** list roles via `GET /roles/available`; assign via `POST /users/{userId}/roles`.
- **Backend:** none (endpoints exist).
- **API:** `GET /roles/available`, `GET /user-roles`, `POST /users/{userId}/roles`, `DELETE /user-roles/{id}`.
- **Expected:** role management reflects real `user_roles` data.
- **Dependencies:** P0-2.

### P3 — Low (content, analytics, polish)

#### P3-1 — Blog, stores, plans, services (public pages)
- **Files:** `src/routes/blog/*`, `src/routes/stores.tsx`, `src/routes/pricing.tsx`, `src/routes/repairs/index.tsx`
- **Frontend:** query hooks for public content.
- **Backend:** none (endpoints exist).
- **API:** `GET /blog-posts`, `GET /stores`, `GET /plans`, `GET /services`.
- **Expected:** public pages show real content.
- **Dependencies:** P0-1.

#### P3-2 — Reports, audit logs, analytics
- **Files:** `src/routes/admin/reports.tsx`, `src/routes/admin/audit-logs.tsx`, `src/routes/admin/analytics.tsx`
- **Frontend:** query hooks.
- **Backend:** verify `GET /reports`; note there is **no dedicated analytics/dashboard endpoint** — analytics must be derived from orders/payments/reports or a new endpoint added.
- **API:** `GET /reports`, `GET /audit-logs`.
- **Expected:** admin reports/audit views show real data.
- **Dependencies:** P0-1, P0-2.

#### P3-3 — Real ABA PayWay integration (backend)
- **Files:** `TwinTech_Backend/app/Services/Payway*`, `config/services.php`, `.env.example`
- **Backend:** implement real ABA checkout request (return `checkout_url`), signature verification on webhooks, transaction verification. Follow `docs/ABAGateway.md` as the design reference.
- **Frontend:** redirect to `checkout_url`; poll payment status.
- **API:** `POST /payments` (extended to return `checkout_url`), `POST /payway/webhooks` (signature-verified).
- **Expected:** real card/ABA payments end-to-end.
- **Dependencies:** P1-3.

#### P3-4 — CORS hardening
- **Files:** `TwinTech_Backend/config/cors.php`
- **Backend:** restrict `allowed_origins` to `http://localhost:3000` + production domain.
- **Expected:** CORS locked down before production.
- **Dependencies:** none.

---

## Appendix A — Verified Backend Facts

- **Laravel:** 13.23.0, PHP `^8.3`, PostgreSQL.
- **Auth:** JWT (`php-open-source-saver/jwt-auth` 2.9.2), guard `api`, TTL 60 min, refresh 14 days, HS256.
- **API prefix:** `/api/v1` (all routes).
- **Response envelope:** `{success, message, data?, meta?}` / `{success, message, code?, errors?}`.
- **Pagination:** only products + user-roles; most lists unpaginated.
- **PayWay:** stubbed/simulated — no real gateway calls, no signature verification.
- **Uploads:** avatars store relative paths; product images store full URLs; disk `public`.
- **CORS:** framework defaults (wide open), no `config/cors.php`.
- **Tests:** skeletal (ExampleTest + standalone phase scripts); no API auth tests.

## Appendix B — Verified Frontend Facts

- **React 19.2**, TanStack Router 1.170 / Start 1.168, Vite 8, Tailwind 4, shadcn/ui.
- **TanStack Query 5** installed but unused.
- **react-hook-form + zod** installed but unused.
- **No API client, no env vars, no network calls** — 100% mock data from `src/lib/mock-data.ts`.
- **Auth:** mock only — `localStorage` role switcher (`twintech.role`), hardcoded demo users.
- **Route guards:** render-time `can()` checks in `dash-shell.tsx`, not router-level.
- **Loading/error/empty components exist** (`ErrorState`, `EmptyState`, `DataTable`, `Skeleton`) and are ready to wire.

---

**Created:** 2026-08-16  
**Version:** 1.0  
**Status:** Analysis complete — implementation not started