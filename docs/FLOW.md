# TwinTech — System Flow Documentation

**Diagram file:** [`docs/Flow.puml`](./Flow.puml)
**Diagram type:** Use-Case / System-Flow (UML)
**Audit date:** 2026-08-22
**Source truth:** `TwinTech_Backend/routes/api.php`, `TwinTech_Frontend/src/routes/**`, `TwinTech_Frontend/src/lib/roles.ts`, `TwinTech_Backend/app/Enums/UserRole.php`

---

## 1. What Flow.puml Represents

`Flow.puml` is a PlantUML use-case diagram that captures the complete system boundary of TwinTech and every meaningful interaction that a real actor can perform.

It is **not** a class diagram, ERD, sequence diagram, or deployment diagram. Implementation details (controllers, models, database tables, Docker containers) are used only to verify that a use case is real — they do not appear inside the diagram.

The diagram is the authoritative visual summary of:

- Who can use the system (actors)
- What each actor can do (use cases)
- Which use cases are always composed of sub-steps (`<<include>>`)
- Which use cases optionally extend another (`<<extend>>`)
- The logical grouping of functionality into named packages

---

## 2. Actors

All seven actors are confirmed from `UserRole.php`, `RoleMiddleware.php`, the frontend `roles.ts` permission model, and `api.php` route guards.

| Actor | Type | Description |
|---|---|---|
| **Guest** | External human | Any unauthenticated browser session. Can browse the public storefront, register, and initiate password reset. |
| **Customer** | External human | A registered user who self-registered (assigned `customer` role on registration via `AuthService::register()`). Has access to the Customer Portal. |
| **Cashier** | Internal staff | Front-of-house employee. Manages orders, payments, invoices, and looks up customers. Routes guarded by `role:cashier` or `role:manager,technician,cashier,owner`. |
| **Technician** | Internal staff | Repair/service desk employee. Manages repair jobs, appointments, parts, warranty checks, and support tickets. Routes guarded by `role:technician`. |
| **Manager** | Internal staff | Store manager. Full commerce, inventory, repair, and analytics access. No role administration or audit log access. |
| **Owner** | Internal staff | Unrestricted access. Sole actor who can manage roles, view audit logs, settle PayWay batches, and approve purchase orders. |
| **ABA PayWay** | External system | Cambodia's ABA PayWay payment gateway. Sends inbound payment webhook notifications to the public `POST /api/v1/payway/webhooks` endpoint. No authentication required for this endpoint. |

### Role hierarchy (permissions, not inheritance)

Each role is independent — TwinTech does **not** use role inheritance in the database. Permissions are enforced by listing multiple roles on the `role:` middleware. The permission model from `roles.ts`:

```
owner      → insights, commerce, payments, inventory, service, people, settings, portal
manager    → insights, commerce, payments, inventory, service, portal
technician → service, portal
cashier    → commerce, payments, portal
customer   → portal
```

---

## 3. Use-Case Groups

### 3.1 Public Storefront

Routes that require **no authentication**. Confirmed by `api.php` — these routes are defined outside any `auth:api` middleware group and in the frontend they are accessible without a token.

| Use Case | API Route |
|---|---|
| Browse Product Catalog | `GET /products` |
| Search Products | `GET /products/search` |
| View Product Detail | `GET /products/{id}`, `GET /products/slug/{slug}` |
| View Product Reviews | `GET /products/{productId}/reviews` |
| Browse Service Catalog | `GET /services`, `GET /services/{slug}` |
| Browse Store Locations | `GET /stores`, `GET /stores/{id}` |
| Read Blog Posts | `GET /blog-posts`, `GET /blog-posts/{slug}` |
| View Pricing Plans | `GET /plans`, `GET /plans/{id}` |
| View Categories | `GET /categories`, `GET /categories/tree` |

### 3.2 Authentication

JWT-based authentication using `php-open-source-saver/jwt-auth`. The `api` guard is set to `jwt` driver in `config/auth.php`.

| Use Case | API Route | Auth Required |
|---|---|---|
| Register Account | `POST /auth/register` | No |
| Login | `POST /auth/login` | No |
| Logout | `POST /auth/logout` | Yes |
| Refresh Token | `POST /auth/refresh` | Yes |
| Request Password Reset | `POST /auth/forgot-password` | No |
| Reset Password | `POST /auth/reset-password` | No |
| View Own User Info | `GET /auth/me` | Yes |

On successful register/login the backend returns `{ user, profile, token: { access_token, token_type, expires_in } }`. The frontend stores `access_token` in `localStorage` under key `twintech.token` and attaches it as `Authorization: Bearer <token>` on every protected request.

On 401 responses the frontend automatically calls `POST /auth/refresh` once before logging the user out (implemented in `auth-context.tsx`).

### 3.3 Customer Portal

All use cases require `auth:api`. No additional role restriction — any authenticated user with role `customer` (or higher) reaches these endpoints.

Key sub-groups:

**Profile**
- `GET/PUT /profiles/me`, `POST /profiles/me/avatar`, `DELETE /profiles/me/avatar`

**Shopping**
- Cart: `GET /carts/me`, add/update/remove cart items
- Wishlist: `GET /wishlists/me`, add, remove product
- Coupon validation: `POST /coupons/validate`
- Checkout: `POST /orders/checkout` — creates an order from the active cart
- My orders, cancel own order
- View invoice, download invoice PDF (`GET /invoices/{id}/pdf`)
- Submit / edit / delete own product review

**Repair**
- View available appointment slots: `GET /appointments/available-slots`
- Book repair appointment: `POST /appointments`
- Cancel appointment: `PUT /appointments/{id}/cancel`
- View own repair jobs: `GET /repair-jobs/me`
- View repair timeline: `GET /repair-jobs/{id}/timeline`
- Approve repair quote: `PUT /repair-jobs/{id}/approve-quote`

**Warranty**
- Check warranty: `GET /warranties/check`
- View own warranties: `GET /warranties/me`
- File warranty claim: `POST /warranty-claims`
- View own claims: `GET /warranty-claims/me`

**Support**
- Create ticket: `POST /support-tickets`
- View own tickets: `GET /support-tickets/me`
- Message on a ticket: `POST/PUT /support-tickets/{id}/messages`
- Reopen a ticket: `PUT /support-tickets/{id}/reopen`

**Notifications**
- `GET /notifications/me`, `GET /notifications/unread`
- Mark as read, mark all read, clear, delete

### 3.4 Sales & Front-of-House

Roles: `cashier`, `manager`, `technician`, `owner` (unless noted).

Focused on: orders, payments, invoices, customers.

| Use Case | Notes |
|---|---|
| View All Orders | List + status filter |
| Fulfill Order | `PUT /orders/{id}/fulfill` |
| View / Create / Update Payment | Full payment CRUD |
| Confirm Payment | `PUT /payments/{id}/confirm` |
| View / Create / Update Invoice | Staff invoicing |
| Mark Invoice Paid | `PUT /invoices/{id}/mark-paid` |
| Send Invoice Email | `POST /invoices/{id}/send-email` |
| Look Up / Create / Update Customer | Customer management |
| View PayWay Batch Transactions | `GET /payway/batches/{id}/transactions` |

### 3.5 Repair & Service Desk

Roles: `technician`, `manager`, `owner` (plus `cashier` for read-only views).

| Use Case | Notes |
|---|---|
| View / Confirm Appointments | Staff appointment management |
| Create / Update Repair Job | `POST /repair-jobs`, `PUT /repair-jobs/{id}` |
| Submit Repair Quote | `PUT /repair-jobs/{id}/quote` |
| Update Repair Status | `PUT /repair-jobs/{id}/status` |
| Complete Repair Job | `PUT /repair-jobs/{id}/complete` |
| Log Repair Event | `POST /repair-jobs/{jobId}/events` |
| Manage Repair Parts | Add / update / delete parts for a job |
| Issue / Update Warranty | `POST /warranties`, `PUT /warranties/{id}` |
| Process Warranty Claim | Update, close claim |
| View Inventory / Stock Units / Movements | Read-only for technicians |
| Resolve / Close Support Ticket | Staff ticket actions |

### 3.6 Store Management

Roles: `manager`, `owner`.

| Use Case | Notes |
|---|---|
| Manage Products | Create, publish, unpublish. Owner can delete. |
| Manage Product Images & Specs | CRUD |
| Moderate Product Reviews | Approve / reject pending reviews |
| Manage Coupons | Create, update, list active |
| Process Order / Payment Refund | |
| Void Invoice | `PUT /invoices/{id}/void` |
| Manage Services | Create, activate, deactivate repair services |
| Assign Repair Job to Technician | `PUT /repair-jobs/{id}/assign` |
| Approve / Reject Warranty Claim | |
| Void Warranty | |
| Assign Support Ticket | `PUT /support-tickets/{id}/assign` |
| Manage Inventory Items | Create, adjust quantity |
| Manage Suppliers | CRUD + status update |
| Manage Purchase Orders | Create, submit, receive |
| Manage Warehouses | CRUD |
| View Analytics Summary | `GET /analytics/summary` |
| Generate & Download Reports | `POST /reports`, `GET /reports/{id}/download` |
| Manage Blog Posts | Create, draft, publish, unpublish |
| Manage Pricing Plans | CRUD + toggle featured |
| View PayWay Batches | `GET /payway/batches` |
| View Coupon Redemptions | `GET /coupon-redemptions` |
| Update Customer Tier | `PUT /customers/{id}/tier` |
| Manage Employees | View, update, update status |
| View Employee Performance | `GET /employees/{id}/performance` |

### 3.7 Owner / Administration

Exclusive to role `owner`.

| Use Case | API Route |
|---|---|
| Manage Categories | `POST/PUT/DELETE /categories` |
| Manage Stores | `POST/PUT/DELETE /stores` |
| Create Employees | `POST /employees` |
| Assign & Revoke User Roles | `POST/DELETE /users/{userId}/roles` |
| Approve / Cancel Purchase Order | `PUT /purchase-orders/{id}/approve`, `.../cancel` |
| Delete Products, Coupons, etc. | Various `DELETE` endpoints |
| Settle PayWay Batch | `POST /payway/batches/settle` |
| View PayWay Webhooks | `GET /payway/webhooks` |
| Retry PayWay Webhook | `POST /payway/webhooks/{id}/retry` |
| View Audit Logs | `GET /audit-logs` |
| View User Activity History | `GET /audit-logs/user/{userId}` |
| View Entity Change History | `GET /audit-logs/entity/{type}/{id}` |

### 3.8 Payment Processing (External)

ABA PayWay calls `POST /api/v1/payway/webhooks` — the **only** public endpoint in this group. The handler records the webhook event and updates the corresponding payment status. All other PayWay management endpoints are staff-only.

---

## 4. Authentication Flow

```
Guest
  │
  ├─ POST /auth/register
  │    └─ Creates user + profile + customer role (DB transaction)
  │    └─ Returns JWT access_token
  │    └─ Frontend stores token → localStorage (key: twintech.token)
  │
  ├─ POST /auth/login
  │    └─ JWT guard attempts credential check
  │    └─ Returns JWT access_token
  │    └─ Frontend calls GET /auth/me → loads user, profile, roles
  │
  └─ POST /auth/forgot-password
       └─ Laravel Password::sendResetLink()
       └─ POST /auth/reset-password (with token from email)

Authenticated session:
  ├─ Bearer token sent in Authorization header on every request
  ├─ 401 response → auto-retry with POST /auth/refresh
  │    └─ Success → continue; Failure → logout
  └─ POST /auth/logout → invalidates JWT server-side

Authorization:
  └─ RoleMiddleware checks user_roles table for matching role(s)
       └─ No role match → 403 Forbidden
       └─ No token → 401 Unauthorized
```

---

## 5. Important Business Flows

### E-commerce (Guest → Customer → Order → Payment)

```
Browse Catalog (public)
  → Login / Register
  → Add products to Cart
  → Validate Coupon (optional)
  → POST /orders/checkout
      → Order created with OrderItems
      → Cart cleared
  → POST /payments (or PayWay redirect)
      → ABA PayWay webhook → payment confirmed
  → GET /invoices/{id}/pdf  (download receipt)
```

### Repair (Customer self-service)

```
GET /appointments/available-slots
  → POST /appointments  (book slot)
  → Staff confirms: PUT /appointments/{id}/confirm
  → Staff creates: POST /repair-jobs
  → Technician submits quote: PUT /repair-jobs/{id}/quote
  → Customer approves: PUT /repair-jobs/{id}/approve-quote
  → Technician works: PUT /repair-jobs/{id}/status
  → Technician completes: PUT /repair-jobs/{id}/complete
  → Staff issues warranty: POST /warranties
```

### Inventory & Purchase Order

```
Manager creates purchase order → adds lines
  → PUT /purchase-orders/{id}/submit
  → Owner approves: PUT /purchase-orders/{id}/approve
  → Manager receives: PUT /purchase-orders/{id}/receive
      → Stock units / inventory updated
```

### Warranty Claim

```
Customer: GET /warranties/check
  → POST /warranty-claims
  → Staff views in /warranty-claims list
  → Manager approves / rejects: PUT /warranty-claims/{id}/approve|reject
  → Staff closes: PUT /warranty-claims/{id}/close
```

---

## 6. Limitations and Unconfirmed Items

The following items were observed in the codebase but their implementation status could not be fully confirmed:

| Item | Status | Notes |
|---|---|---|
| Email delivery on password reset | Partial | `Password::sendResetLink()` is called; actual mail driver config depends on `.env` which is not committed. |
| Email delivery on invoice send | Partial | `POST /invoices/{id}/send-email` route exists and `InvoiceService` is defined; email transport config not auditable. |
| PDF invoice generation | Implemented | `barryvdh/laravel-dompdf` is installed; `GET /invoices/{id}/pdf` route exists; PDF Blade template exists in `resources/views/pdf/`. |
| ABA PayWay payment initiation (redirect flow) | Partially implemented | `PaywayBatchController`, `PaywayWebhookController`, and `PaywayBatchService` are implemented. The client-side redirect/payment-initiation flow to ABA PayWay is documented in `docs/ABAGateway.md` but the exact frontend payment page was not fully audited. |
| Notifications delivery (push/email) | Schema only | `notifications` table and `NotificationService` exist; actual delivery mechanism (email, push) depends on queue/mail config not committed. |
| Blog post drafts visible to staff | Implemented | `GET /blog-posts/drafts` is guarded by `role:manager,owner`. |
| Stock unit serial-number lookup | Implemented | `GET /stock-units/serial/{serial}` endpoint confirmed. |
| Product availability check | Implemented | `GET /products/{id}/availability` is a public endpoint. |
| Customer loyalty points | Implemented | `GET /customers/{id}/loyalty-points` endpoint exists; the loyalty point accumulation logic is in `CustomerService`. |
| Employee performance tracking | Implemented | `GET /employees/{id}/performance` endpoint exists. |
| Report file download | Implemented | Reports are stored and downloadable via `GET /reports/{id}/download`. |
| Swagger/OpenAPI docs | Generated | `storage/api-docs/api-docs.json` is present (427 KB). `darkaonline/l5-swagger` is installed. |

---

## 7. Technology Reference

| Layer | Technology |
|---|---|
| Frontend | React 18, TypeScript, TanStack Router, TanStack Query, Tailwind CSS, Vite, Bun |
| Backend | Laravel 11, PHP 8.3+, JWT (`php-open-source-saver/jwt-auth`) |
| Database | PostgreSQL 17 |
| Auth mechanism | JWT (Bearer token in `Authorization` header) |
| Payment gateway | ABA PayWay (webhook-based) |
| PDF generation | `barryvdh/laravel-dompdf` |
| API documentation | `darkaonline/l5-swagger` (OpenAPI 3) |
| Infrastructure | Docker Compose — 4 services: `backend`, `frontend`, `postgres`, `pgadmin` |
| API base path | `/api/v1/` |

---

*This document was generated from a full source-code audit. Do not document assumptions as facts — all items above are traceable to actual source files.*
