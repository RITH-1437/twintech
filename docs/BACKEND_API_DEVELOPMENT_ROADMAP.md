# Backend API Development Roadmap

## 📋 Overview

This document outlines the recommended order for developing backend APIs for the TwinTech platform. The APIs are organized into phases based on dependencies, business priority, and logical workflow.

**Total Tables:** 44  
**Total API Endpoints:** ~250+  
**Estimated Timeline:** 10-12 weeks  
**Architecture:** Layered (Controller → Service → Repository → Model)

---

## 🎯 Development Principles

1. **Dependency First** - Build foundation tables before dependent ones
2. **Business Value** - Prioritize core revenue-generating features
3. **Incremental Testing** - Test each phase before moving forward
4. **API Versioning** - All endpoints under `/api/v1/`
5. **RESTful Standards** - Follow REST conventions consistently

---

## 📊 Quick Reference: Priority Levels

| Priority | Phase | Focus Area | Business Impact |
|----------|-------|------------|-----------------|
| 🔥 Critical | 1-3 | Auth, Master Data, Products | Foundation |
| ⚡ High | 4-7 | Inventory, Orders, Payments | Revenue |
| 📌 Medium | 8-10 | Repairs, Warranties, Support | Operations |
| 💡 Low | 11-12 | Content, Analytics | Enhancement |

---

## Phase 1: Foundation & Authentication
**Timeline:** Week 1  
**Priority:** 🔥 Critical  
**Dependencies:** None

### 1. Authentication & Authorization
**Table:** `users` (Laravel default)  
**Model:** `User`

| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| POST | `/api/v1/auth/register` | Register new user | Public |
| POST | `/api/v1/auth/login` | User login | Public |
| POST | `/api/v1/auth/logout` | User logout | Required |
| POST | `/api/v1/auth/refresh` | Refresh access token | Required |
| GET | `/api/v1/auth/me` | Get current user info | Required |
| POST | `/api/v1/auth/forgot-password` | Request password reset | Public |
| POST | `/api/v1/auth/reset-password` | Reset password | Public |

**Business Logic:**
- JWT token authentication
- Password hashing with bcrypt
- Email verification (optional)
- Rate limiting for login attempts

---

### 2. Profiles
**Table:** `profiles`  
**Model:** `Profile`

| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| GET | `/api/v1/profiles/me` | Get my profile | Required |
| GET | `/api/v1/profiles/{id}` | Get profile by ID | Required |
| PUT | `/api/v1/profiles/me` | Update my profile | Required |
| PUT | `/api/v1/profiles/{id}` | Update profile (admin) | Admin |
| POST | `/api/v1/profiles/me/avatar` | Upload avatar | Required |
| DELETE | `/api/v1/profiles/me/avatar` | Remove avatar | Required |

**Business Logic:**
- Profile auto-created on registration
- Avatar upload to cloud storage
- Locale preferences (i18n support)

---

### 3. User Roles
**Table:** `user_roles`  
**Model:** `UserRole`

| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| GET | `/api/v1/user-roles` | List all user roles | Admin |
| GET | `/api/v1/users/{userId}/roles` | Get user's roles | Admin |
| POST | `/api/v1/users/{userId}/roles` | Assign role to user | Admin |
| DELETE | `/api/v1/user-roles/{id}` | Remove role from user | Admin |
| GET | `/api/v1/roles/available` | List available roles | Admin |

**Business Logic:**
- Role-based access control (RBAC)
- Roles: owner, manager, technician, cashier, customer
- Multiple roles per user allowed
- Middleware for role checking

---

## Phase 2: Master Data
**Timeline:** Week 1-2  
**Priority:** 🔥 Critical  
**Dependencies:** Phase 1

### 4. Stores
**Table:** `stores`  
**Model:** `Store`

| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| GET | `/api/v1/stores` | List all stores | Required |
| GET | `/api/v1/stores/{id}` | Get store details | Required |
| POST | `/api/v1/stores` | Create store | Admin |
| PUT | `/api/v1/stores/{id}` | Update store | Admin |
| DELETE | `/api/v1/stores/{id}` | Delete store | Admin |
| GET | `/api/v1/stores/{id}/employees` | List store employees | Manager |
| GET | `/api/v1/stores/{id}/inventory` | Get store inventory | Manager |

**Business Logic:**
- Store location management
- Operating hours
- Contact information
- Multi-store support

---

### 5. Employees
**Table:** `employees`  
**Model:** `Employee`

| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| GET | `/api/v1/employees` | List all employees | Manager |
| GET | `/api/v1/employees/{id}` | Get employee details | Manager |
| POST | `/api/v1/employees` | Create employee | Admin |
| PUT | `/api/v1/employees/{id}` | Update employee | Manager |
| DELETE | `/api/v1/employees/{id}` | Delete employee | Admin |
| GET | `/api/v1/employees/{id}/performance` | Get performance stats | Manager |
| PUT | `/api/v1/employees/{id}/status` | Update employee status | Manager |
| GET | `/api/v1/employees/technicians` | List technicians | Manager |

**Business Logic:**
- Employee codes (auto-generated)
- Job titles and teams
- Performance ratings
- Store assignment
- Status management (active, on_leave, inactive)

---

### 6. Customers
**Table:** `customers`  
**Model:** `Customer`

| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| GET | `/api/v1/customers` | List all customers | Staff |
| GET | `/api/v1/customers/{id}` | Get customer details | Staff |
| POST | `/api/v1/customers` | Create customer | Staff |
| PUT | `/api/v1/customers/{id}` | Update customer | Staff |
| DELETE | `/api/v1/customers/{id}` | Delete customer | Admin |
| GET | `/api/v1/customers/{id}/orders` | Get customer orders | Staff |
| GET | `/api/v1/customers/{id}/repair-jobs` | Get repair jobs | Staff |
| GET | `/api/v1/customers/{id}/loyalty-points` | Get loyalty points | Staff |
| PUT | `/api/v1/customers/{id}/tier` | Update customer tier | Manager |

**Business Logic:**
- Customer tiers (retail, business, enterprise)
- Loyalty points system
- Contact preferences
- Linked to profile (if registered user)

---

### 7. Categories
**Table:** `categories`  
**Model:** `Category`

| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| GET | `/api/v1/categories` | List all categories | Public |
| GET | `/api/v1/categories/{id}` | Get category details | Public |
| POST | `/api/v1/categories` | Create category | Admin |
| PUT | `/api/v1/categories/{id}` | Update category | Admin |
| DELETE | `/api/v1/categories/{id}` | Delete category | Admin |
| GET | `/api/v1/categories/{id}/products` | Get category products | Public |
| GET | `/api/v1/categories/tree` | Get category hierarchy | Public |

**Business Logic:**
- Category hierarchy (parent/child)
- Product count per category
- Active/inactive status
- SEO-friendly slugs

---

### 8. Warehouses
**Table:** `warehouses`  
**Model:** `Warehouse`

| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| GET | `/api/v1/warehouses` | List all warehouses | Staff |
| GET | `/api/v1/warehouses/{id}` | Get warehouse details | Staff |
| POST | `/api/v1/warehouses` | Create warehouse | Admin |
| PUT | `/api/v1/warehouses/{id}` | Update warehouse | Manager |
| DELETE | `/api/v1/warehouses/{id}` | Delete warehouse | Admin |
| GET | `/api/v1/warehouses/{id}/inventory` | Get warehouse inventory | Staff |
| GET | `/api/v1/warehouses/{id}/capacity` | Get capacity info | Manager |

**Business Logic:**
- Warehouse location
- Capacity management
- Store association
- Multi-warehouse support

---

### 9. Suppliers
**Table:** `suppliers`  
**Model:** `Supplier`

| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| GET | `/api/v1/suppliers` | List all suppliers | Staff |
| GET | `/api/v1/suppliers/{id}` | Get supplier details | Staff |
| POST | `/api/v1/suppliers` | Create supplier | Manager |
| PUT | `/api/v1/suppliers/{id}` | Update supplier | Manager |
| DELETE | `/api/v1/suppliers/{id}` | Delete supplier | Admin |
| GET | `/api/v1/suppliers/{id}/products` | Get supplied products | Staff |
| GET | `/api/v1/suppliers/{id}/purchase-orders` | Get POs | Manager |
| PUT | `/api/v1/suppliers/{id}/status` | Update supplier status | Manager |

**Business Logic:**
- Supplier contact information
- Status management (active, on_leave, inactive)
- Payment terms
- Performance tracking

---


## Phase 3: Product Catalog
**Timeline:** Week 2-3  
**Priority:** 🔥 Critical  
**Dependencies:** Phase 2 (Categories, Warehouses)

### 10. Products
**Table:** `products`  
**Model:** `Product`

| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| GET | `/api/v1/products` | List products (filter, search, paginate) | Public |
| GET | `/api/v1/products/{id}` | Get product details | Public |
| GET | `/api/v1/products/slug/{slug}` | Get product by slug | Public |
| POST | `/api/v1/products` | Create product | Manager |
| PUT | `/api/v1/products/{id}` | Update product | Manager |
| DELETE | `/api/v1/products/{id}` | Delete product | Admin |
| GET | `/api/v1/products/featured` | Get featured products | Public |
| GET | `/api/v1/products/search` | Search products | Public |
| GET | `/api/v1/products/{id}/availability` | Check stock availability | Public |
| PUT | `/api/v1/products/{id}/publish` | Publish product | Manager |
| PUT | `/api/v1/products/{id}/unpublish` | Unpublish product | Manager |

**Query Parameters:**
- `category_id` - Filter by category
- `min_price`, `max_price` - Price range
- `search` - Full-text search
- `sort` - Sort by (price, name, created_at)
- `is_featured` - Featured only
- `page`, `limit` - Pagination

**Business Logic:**
- SKU generation
- Product variants support
- Price management (base price, sale price)
- Stock tracking
- SEO metadata

---

### 11. Product Specs
**Table:** `product_specs`  
**Model:** `ProductSpec`

| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| GET | `/api/v1/products/{productId}/specs` | List product specs | Public |
| POST | `/api/v1/products/{productId}/specs` | Add spec | Manager |
| PUT | `/api/v1/product-specs/{id}` | Update spec | Manager |
| DELETE | `/api/v1/product-specs/{id}` | Delete spec | Manager |
| POST | `/api/v1/products/{productId}/specs/batch` | Batch add specs | Manager |

**Business Logic:**
- Key-value spec storage
- Display order
- Spec templates
- Common specs (CPU, RAM, Storage, etc.)

---

### 12. Product Images
**Table:** `product_images`  
**Model:** `ProductImage`

| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| GET | `/api/v1/products/{productId}/images` | List product images | Public |
| POST | `/api/v1/products/{productId}/images` | Upload image | Manager |
| PUT | `/api/v1/product-images/{id}` | Update image (order, alt) | Manager |
| DELETE | `/api/v1/product-images/{id}` | Delete image | Manager |
| PUT | `/api/v1/product-images/{id}/primary` | Set as primary | Manager |

**Business Logic:**
- Multiple images per product
- Primary image selection
- Display order
- Image optimization
- Alt text for SEO

---

### 13. Product Reviews
**Table:** `product_reviews`  
**Model:** `ProductReview`

| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| GET | `/api/v1/products/{productId}/reviews` | List reviews | Public |
| POST | `/api/v1/products/{productId}/reviews` | Submit review | Customer |
| PUT | `/api/v1/product-reviews/{id}` | Update review | Customer |
| DELETE | `/api/v1/product-reviews/{id}` | Delete review | Customer/Admin |
| PUT | `/api/v1/product-reviews/{id}/approve` | Approve review | Manager |
| PUT | `/api/v1/product-reviews/{id}/reject` | Reject review | Manager |
| GET | `/api/v1/reviews/pending` | List pending reviews | Manager |

**Business Logic:**
- Rating 1-5 stars
- One review per customer per product
- Moderation workflow (pending, approved, rejected)
- Average rating calculation
- Verified purchase badge

---

## Phase 4: Inventory Management
**Timeline:** Week 3-4  
**Priority:** ⚡ High  
**Dependencies:** Phase 3 (Products, Warehouses)

### 14. Inventory Items
**Table:** `inventory_items`  
**Model:** `InventoryItem`

| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| GET | `/api/v1/inventory` | List inventory items | Staff |
| GET | `/api/v1/inventory/{id}` | Get inventory item | Staff |
| POST | `/api/v1/inventory` | Create inventory item | Manager |
| PUT | `/api/v1/inventory/{id}` | Update inventory | Manager |
| POST | `/api/v1/inventory/{id}/adjust` | Manual adjustment | Manager |
| GET | `/api/v1/inventory/low-stock` | Get low stock alerts | Staff |
| GET | `/api/v1/inventory/out-of-stock` | Get out-of-stock items | Staff |
| GET | `/api/v1/inventory/{id}/movements` | Get movement history | Staff |

**Business Logic:**
- Quantity tracking (on_hand, reserved)
- Available = on_hand - reserved
- Reorder point alerts
- Unit cost tracking
- Multi-warehouse inventory

---

### 15. Stock Units
**Table:** `stock_units`  
**Model:** `StockUnit`

| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| GET | `/api/v1/stock-units` | List stock units | Staff |
| GET | `/api/v1/stock-units/{id}` | Get stock unit details | Staff |
| POST | `/api/v1/stock-units` | Create stock unit | Staff |
| PUT | `/api/v1/stock-units/{id}` | Update stock unit | Staff |
| PUT | `/api/v1/stock-units/{id}/state` | Update state | Staff |
| GET | `/api/v1/stock-units/serial/{serial}` | Find by serial | Staff |

**Business Logic:**
- Individual unit tracking
- Serial number management
- States: in_stock, sold, rma, scrapped
- Purchase order line association
- Cost tracking per unit

---

### 16. Stock Movements
**Table:** `stock_movements`  
**Model:** `StockMovement`

| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| GET | `/api/v1/stock-movements` | List movements | Staff |
| GET | `/api/v1/stock-movements/{id}` | Get movement details | Staff |
| POST | `/api/v1/stock-movements` | Record movement | Staff |
| GET | `/api/v1/stock-movements/recent` | Recent movements | Staff |

**Query Parameters:**
- `inventory_item_id` - Filter by item
- `reason` - Filter by reason (purchase, sale, return, repair_part, adjustment, transfer)
- `actor_id` - Filter by user
- `date_from`, `date_to` - Date range

**Business Logic:**
- Automatic movement logging
- Movement reasons
- Delta tracking (positive/negative)
- Actor tracking
- Reference tracking (polymorphic)

---

### 17. Purchase Orders
**Table:** `purchase_orders`  
**Model:** `PurchaseOrder`

| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| GET | `/api/v1/purchase-orders` | List POs | Staff |
| GET | `/api/v1/purchase-orders/{id}` | Get PO details | Staff |
| POST | `/api/v1/purchase-orders` | Create PO | Manager |
| PUT | `/api/v1/purchase-orders/{id}` | Update PO | Manager |
| DELETE | `/api/v1/purchase-orders/{id}` | Delete PO | Manager |
| PUT | `/api/v1/purchase-orders/{id}/submit` | Submit for approval | Manager |
| PUT | `/api/v1/purchase-orders/{id}/approve` | Approve PO | Admin |
| PUT | `/api/v1/purchase-orders/{id}/receive` | Receive stock | Staff |
| PUT | `/api/v1/purchase-orders/{id}/cancel` | Cancel PO | Manager |
| GET | `/api/v1/purchase-orders/{id}/pdf` | Download PDF | Manager |

**Business Logic:**
- PO number generation
- Multi-line POs
- Status workflow (pending → approved → processing → completed)
- Partial receiving
- Total amount calculation

---

### 18. Purchase Order Lines
**Table:** `purchase_order_lines`  
**Model:** `PurchaseOrderLine`

| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| GET | `/api/v1/purchase-orders/{poId}/lines` | List PO lines | Staff |
| POST | `/api/v1/purchase-orders/{poId}/lines` | Add PO line | Manager |
| PUT | `/api/v1/purchase-order-lines/{id}` | Update line | Manager |
| DELETE | `/api/v1/purchase-order-lines/{id}` | Delete line | Manager |

**Business Logic:**
- Product reference
- Quantity ordered
- Quantity received
- Unit cost
- Line total calculation
- Receiving status

---


## Phase 5: E-commerce Flow
**Timeline:** Week 4-5  
**Priority:** ⚡ High  
**Dependencies:** Phase 3 (Products), Phase 4 (Inventory)

### 19. Carts
**Table:** `carts`  
**Model:** `Cart`

| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| GET | `/api/v1/carts/me` | Get my active cart | Customer |
| POST | `/api/v1/carts` | Create new cart | Customer |
| DELETE | `/api/v1/carts/{id}` | Clear/delete cart | Customer |
| GET | `/api/v1/carts/{id}/summary` | Get cart summary | Customer |

**Business Logic:**
- Auto-create cart on first add
- One active cart per customer
- Cart expiration (abandoned carts)
- Guest cart support (session-based)

---

### 20. Cart Items
**Table:** `cart_items`  
**Model:** `CartItem`

| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| GET | `/api/v1/carts/{cartId}/items` | List cart items | Customer |
| POST | `/api/v1/carts/{cartId}/items` | Add item to cart | Customer |
| PUT | `/api/v1/cart-items/{id}` | Update quantity | Customer |
| DELETE | `/api/v1/cart-items/{id}` | Remove item from cart | Customer |
| DELETE | `/api/v1/carts/{cartId}/items` | Clear all items | Customer |

**Business Logic:**
- Stock availability check
- Price snapshot at time of add
- Quantity validation
- Subtotal calculation

---

### 21. Coupons
**Table:** `coupons`  
**Model:** `Coupon`

| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| GET | `/api/v1/coupons` | List coupons | Manager |
| GET | `/api/v1/coupons/{id}` | Get coupon details | Manager |
| POST | `/api/v1/coupons` | Create coupon | Manager |
| PUT | `/api/v1/coupons/{id}` | Update coupon | Manager |
| DELETE | `/api/v1/coupons/{id}` | Delete coupon | Admin |
| POST | `/api/v1/coupons/validate` | Validate coupon code | Customer |
| GET | `/api/v1/coupons/active` | List active coupons | Manager |

**Business Logic:**
- Discount types: percent, fixed amount
- Usage cap tracking
- Expiration dates
- Coupon code generation
- Active/expired status

---

### 22. Wishlists
**Table:** `wishlists`  
**Model:** `Wishlist`

| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| GET | `/api/v1/wishlists/me` | Get my wishlist | Customer |
| POST | `/api/v1/wishlists` | Add to wishlist | Customer |
| DELETE | `/api/v1/wishlists/{id}` | Remove from wishlist | Customer |
| POST | `/api/v1/wishlists/move-to-cart` | Move items to cart | Customer |

**Business Logic:**
- One wishlist per customer
- Product availability check
- Price change notifications
- Easy move to cart

---

### 23. Orders
**Table:** `orders`  
**Model:** `Order`

| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| GET | `/api/v1/orders` | List all orders | Staff |
| GET | `/api/v1/orders/me` | Get my orders | Customer |
| GET | `/api/v1/orders/{id}` | Get order details | Customer/Staff |
| POST | `/api/v1/orders` | Create order (checkout) | Customer |
| PUT | `/api/v1/orders/{id}/cancel` | Cancel order | Customer/Staff |
| PUT | `/api/v1/orders/{id}/fulfill` | Mark as fulfilled | Staff |
| PUT | `/api/v1/orders/{id}/refund` | Process refund | Manager |
| GET | `/api/v1/orders/{id}/tracking` | Get tracking info | Customer |

**Query Parameters:**
- `status` - Filter by status
- `customer_id` - Filter by customer
- `date_from`, `date_to` - Date range
- `store_id` - Filter by store

**Business Logic:**
- Order number generation
- Status workflow (pending → paid → fulfilled → refunded/cancelled)
- Total calculation (subtotal + shipping + tax - discount)
- Inventory reservation
- Email notifications

---

### 24. Order Items
**Table:** `order_items`  
**Model:** `OrderItem`

| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| GET | `/api/v1/orders/{orderId}/items` | List order items | Customer/Staff |
| GET | `/api/v1/order-items/{id}` | Get order item details | Staff |

**Business Logic:**
- Product snapshot (price, name at purchase time)
- Quantity tracking
- Line total calculation
- Warranty association

---

## Phase 6: Payment Processing
**Timeline:** Week 5-6  
**Priority:** ⚡ High  
**Dependencies:** Phase 5 (Orders)

### 25. Payments
**Table:** `payments`  
**Model:** `Payment`

| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| GET | `/api/v1/payments` | List all payments | Staff |
| GET | `/api/v1/payments/{id}` | Get payment details | Customer/Staff |
| POST | `/api/v1/payments` | Create/initiate payment | Customer |
| PUT | `/api/v1/payments/{id}/confirm` | Confirm payment | System |
| PUT | `/api/v1/payments/{id}/refund` | Process refund | Manager |
| GET | `/api/v1/payments/order/{orderId}` | Get order payments | Customer/Staff |

**Business Logic:**
- Payment methods: PayWay, KHQR, ABA Deeplink, Bakong, Card, Cash
- Payment status (pending, settled, refunded, failed)
- Gateway integration
- Webhook handling
- Automatic order status update

---

### 26. PayWay Batches
**Table:** `payway_batches`  
**Model:** `PaywayBatch`

| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| GET | `/api/v1/payway/batches` | List batches | Manager |
| GET | `/api/v1/payway/batches/{id}` | Get batch details | Manager |
| POST | `/api/v1/payway/batches/settle` | Settle batch | Admin |
| GET | `/api/v1/payway/batches/{id}/transactions` | List batch transactions | Manager |

**Business Logic:**
- Batch settlement tracking
- Transaction count
- Total amount tracking
- Settlement date
- Status management

---

### 27. PayWay Webhooks
**Table:** `payway_webhooks`  
**Model:** `PaywayWebhook`

| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| POST | `/api/v1/payway/webhooks` | Handle webhook (public) | Public |
| GET | `/api/v1/payway/webhooks` | List webhooks | Admin |
| GET | `/api/v1/payway/webhooks/{id}` | Get webhook details | Admin |
| POST | `/api/v1/payway/webhooks/{id}/retry` | Retry processing | Admin |

**Business Logic:**
- Webhook signature verification
- Event types handling
- Idempotency
- Retry mechanism
- Logging for debugging

---

### 28. Coupon Redemptions
**Table:** `coupon_redemptions`  
**Model:** `CouponRedemption`

| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| GET | `/api/v1/coupon-redemptions` | List redemptions | Manager |
| GET | `/api/v1/coupon-redemptions/{id}` | Get redemption details | Manager |
| GET | `/api/v1/coupons/{couponId}/redemptions` | List coupon usage | Manager |
| GET | `/api/v1/customers/{customerId}/redemptions` | Customer redemptions | Staff |

**Business Logic:**
- Automatic redemption logging
- Discount amount tracking
- Unique constraint (one coupon per order)
- Usage statistics

---


## Phase 7: Invoicing
**Timeline:** Week 6  
**Priority:** ⚡ High  
**Dependencies:** Phase 5 (Orders), Phase 8 (Repair Jobs)

### 29. Invoices
**Table:** `invoices`  
**Model:** `Invoice`

| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| GET | `/api/v1/invoices` | List invoices | Staff |
| GET | `/api/v1/invoices/{id}` | Get invoice details | Customer/Staff |
| POST | `/api/v1/invoices` | Generate invoice | Staff |
| PUT | `/api/v1/invoices/{id}` | Update invoice | Staff |
| PUT | `/api/v1/invoices/{id}/mark-paid` | Mark as paid | Staff |
| PUT | `/api/v1/invoices/{id}/void` | Void invoice | Manager |
| GET | `/api/v1/invoices/{id}/pdf` | Download PDF | Customer/Staff |
| POST | `/api/v1/invoices/{id}/send-email` | Email invoice | Staff |

**Business Logic:**
- Invoice number generation
- Auto-generate from order or repair job
- Status (pending, paid, refunded, void)
- Due date tracking
- PDF generation
- Email delivery

---

### 30. Invoice Lines
**Table:** `invoice_lines`  
**Model:** `InvoiceLine`

| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| GET | `/api/v1/invoices/{invoiceId}/lines` | List invoice lines | Customer/Staff |
| POST | `/api/v1/invoices/{invoiceId}/lines` | Add line item | Staff |
| PUT | `/api/v1/invoice-lines/{id}` | Update line | Staff |
| DELETE | `/api/v1/invoice-lines/{id}` | Delete line | Staff |

**Business Logic:**
- Line item description
- Quantity and unit price
- Tax rate per line
- Line total calculation
- Support for services and products

---

## Phase 8: Repair Services
**Timeline:** Week 7-8  
**Priority:** 📌 Medium  
**Dependencies:** Phase 2 (Customers, Employees, Stores)

### 31. Services
**Table:** `services`  
**Model:** `Service`

| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| GET | `/api/v1/services` | List all services | Public |
| GET | `/api/v1/services/{slug}` | Get service by slug | Public |
| POST | `/api/v1/services` | Create service | Manager |
| PUT | `/api/v1/services/{id}` | Update service | Manager |
| DELETE | `/api/v1/services/{id}` | Delete service | Admin |
| PUT | `/api/v1/services/{id}/activate` | Activate service | Manager |
| PUT | `/api/v1/services/{id}/deactivate` | Deactivate service | Manager |

**Business Logic:**
- Service catalog
- Pricing
- Turnaround time (SLA)
- Active/inactive status
- SEO-friendly slugs

---

### 32. Appointments
**Table:** `appointments`  
**Model:** `Appointment`

| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| GET | `/api/v1/appointments` | List appointments | Staff |
| GET | `/api/v1/appointments/me` | Get my appointments | Customer |
| GET | `/api/v1/appointments/{id}` | Get appointment details | Customer/Staff |
| POST | `/api/v1/appointments` | Book appointment | Customer |
| PUT | `/api/v1/appointments/{id}` | Update appointment | Customer/Staff |
| PUT | `/api/v1/appointments/{id}/confirm` | Confirm appointment | Staff |
| PUT | `/api/v1/appointments/{id}/cancel` | Cancel appointment | Customer/Staff |
| GET | `/api/v1/appointments/available-slots` | Get available time slots | Customer |

**Business Logic:**
- Appointment scheduling
- Time slot management
- Status (pending, confirmed, completed, cancelled)
- Service and technician assignment
- Store selection
- Calendar integration

---

### 33. Repair Jobs
**Table:** `repair_jobs`  
**Model:** `RepairJob`

| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| GET | `/api/v1/repair-jobs` | List repair jobs | Staff |
| GET | `/api/v1/repair-jobs/me` | Get my repair jobs | Customer |
| GET | `/api/v1/repair-jobs/{jobNumber}` | Get job by number | Customer/Staff |
| POST | `/api/v1/repair-jobs` | Create repair job | Staff |
| PUT | `/api/v1/repair-jobs/{id}` | Update repair job | Staff |
| PUT | `/api/v1/repair-jobs/{id}/quote` | Submit quote | Technician |
| PUT | `/api/v1/repair-jobs/{id}/approve-quote` | Approve quote | Customer |
| PUT | `/api/v1/repair-jobs/{id}/assign` | Assign technician | Manager |
| PUT | `/api/v1/repair-jobs/{id}/status` | Update status | Technician |
| PUT | `/api/v1/repair-jobs/{id}/complete` | Mark complete | Technician |
| GET | `/api/v1/repair-jobs/{id}/timeline` | Get job timeline | Customer/Staff |

**Query Parameters:**
- `status` - Filter by status
- `priority` - Filter by priority
- `technician_id` - Filter by technician
- `customer_id` - Filter by customer
- `store_id` - Filter by store

**Business Logic:**
- Job number generation
- Device information tracking
- Status workflow (received → diagnosing → awaiting_parts → in_repair → quality_check → ready → completed)
- Priority levels
- Quote approval workflow
- Technician assignment
- Due date tracking
- Warranty claim association

---

### 34. Repair Events
**Table:** `repair_events`  
**Model:** `RepairEvent`

| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| GET | `/api/v1/repair-jobs/{jobId}/events` | List events | Customer/Staff |
| POST | `/api/v1/repair-jobs/{jobId}/events` | Add event/note | Staff |
| PUT | `/api/v1/repair-events/{id}` | Update event | Staff |
| DELETE | `/api/v1/repair-events/{id}` | Delete event | Manager |

**Business Logic:**
- Event logging
- Customer visibility flag
- Actor tracking
- Attachments support
- Timeline display

---

### 35. Repair Parts
**Table:** `repair_parts`  
**Model:** `RepairPart`

| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| GET | `/api/v1/repair-jobs/{jobId}/parts` | List parts used | Staff |
| POST | `/api/v1/repair-jobs/{jobId}/parts` | Add part | Technician |
| PUT | `/api/v1/repair-parts/{id}` | Update part | Technician |
| DELETE | `/api/v1/repair-parts/{id}` | Remove part | Technician |

**Business Logic:**
- Part tracking
- Stock unit association
- Quantity and cost
- Billable flag
- Automatic inventory deduction

---

## Phase 9: Warranty Management
**Timeline:** Week 8  
**Priority:** 📌 Medium  
**Dependencies:** Phase 3 (Products), Phase 5 (Orders)

### 36. Warranties
**Table:** `warranties`  
**Model:** `Warranty`

| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| GET | `/api/v1/warranties` | List warranties | Staff |
| GET | `/api/v1/warranties/me` | Get my warranties | Customer |
| GET | `/api/v1/warranties/{id}` | Get warranty details | Customer/Staff |
| POST | `/api/v1/warranties` | Register warranty | Staff |
| PUT | `/api/v1/warranties/{id}` | Update warranty | Staff |
| PUT | `/api/v1/warranties/{id}/void` | Void warranty | Manager |
| GET | `/api/v1/warranties/check` | Check warranty validity | Customer |

**Business Logic:**
- Warranty registration
- Coverage period tracking
- Device information
- Serial number tracking
- Order/product association
- Status (active, expired, voided)

---

### 37. Warranty Claims
**Table:** `warranty_claims`  
**Model:** `WarrantyClaim`

| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| GET | `/api/v1/warranty-claims` | List claims | Staff |
| GET | `/api/v1/warranty-claims/me` | Get my claims | Customer |
| GET | `/api/v1/warranty-claims/{claimCode}` | Get claim by code | Customer/Staff |
| POST | `/api/v1/warranty-claims` | Submit claim | Customer |
| PUT | `/api/v1/warranty-claims/{id}` | Update claim | Staff |
| PUT | `/api/v1/warranty-claims/{id}/approve` | Approve claim | Manager |
| PUT | `/api/v1/warranty-claims/{id}/reject` | Reject claim | Manager |
| PUT | `/api/v1/warranty-claims/{id}/close` | Close claim | Staff |

**Business Logic:**
- Claim code generation
- Status workflow (processing → approved/rejected → completed)
- Warranty validation
- Repair job association
- Handler assignment
- Resolution tracking

---


## Phase 10: Customer Support
**Timeline:** Week 9  
**Priority:** 📌 Medium  
**Dependencies:** Phase 2 (Customers, Employees)

### 38. Support Tickets
**Table:** `support_tickets`  
**Model:** `SupportTicket`

| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| GET | `/api/v1/support-tickets` | List all tickets | Staff |
| GET | `/api/v1/support-tickets/me` | Get my tickets | Customer |
| GET | `/api/v1/support-tickets/{ticketCode}` | Get ticket by code | Customer/Staff |
| POST | `/api/v1/support-tickets` | Create ticket | Customer |
| PUT | `/api/v1/support-tickets/{id}` | Update ticket | Staff |
| PUT | `/api/v1/support-tickets/{id}/assign` | Assign agent | Manager |
| PUT | `/api/v1/support-tickets/{id}/resolve` | Resolve ticket | Staff |
| PUT | `/api/v1/support-tickets/{id}/close` | Close ticket | Staff |
| PUT | `/api/v1/support-tickets/{id}/reopen` | Reopen ticket | Customer/Staff |

**Query Parameters:**
- `status` - Filter by status (open, processing, resolved, closed)
- `channel` - Filter by channel (email, phone, chat, portal)
- `assigned_to` - Filter by agent
- `customer_id` - Filter by customer

**Business Logic:**
- Ticket code generation
- Multi-channel support
- Status workflow
- Agent assignment
- First response time tracking
- SLA monitoring

---

### 39. Ticket Messages
**Table:** `ticket_messages`  
**Model:** `TicketMessage`

| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| GET | `/api/v1/support-tickets/{ticketId}/messages` | List messages | Customer/Staff |
| POST | `/api/v1/support-tickets/{ticketId}/messages` | Add message | Customer/Staff |
| PUT | `/api/v1/ticket-messages/{id}` | Update message | Author |
| DELETE | `/api/v1/ticket-messages/{id}` | Delete message | Author/Admin |

**Business Logic:**
- Message threading
- Author tracking
- Internal notes flag
- Timestamp tracking
- Email notifications
- Real-time updates (WebSocket)

---

## Phase 11: Content & Communication
**Timeline:** Week 9-10  
**Priority:** 💡 Low  
**Dependencies:** Phase 1 (Profiles)

### 40. Notifications
**Table:** `notifications`  
**Model:** `Notification`

| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| GET | `/api/v1/notifications/me` | Get my notifications | Required |
| GET | `/api/v1/notifications/unread` | Get unread notifications | Required |
| PUT | `/api/v1/notifications/{id}/read` | Mark as read | Required |
| PUT | `/api/v1/notifications/read-all` | Mark all as read | Required |
| DELETE | `/api/v1/notifications/{id}` | Delete notification | Required |
| DELETE | `/api/v1/notifications/clear` | Clear all notifications | Required |

**Business Logic:**
- System notifications
- Types: info, success, warning, danger
- Entity references (polymorphic)
- Read/unread status
- Push notifications support
- Email digests

---

### 41. Blog Posts
**Table:** `blog_posts`  
**Model:** `BlogPost`

| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| GET | `/api/v1/blog-posts` | List published posts | Public |
| GET | `/api/v1/blog-posts/{slug}` | Get post by slug | Public |
| GET | `/api/v1/blog-posts/drafts` | List drafts | Manager |
| POST | `/api/v1/blog-posts` | Create post | Manager |
| PUT | `/api/v1/blog-posts/{id}` | Update post | Manager |
| DELETE | `/api/v1/blog-posts/{id}` | Delete post | Admin |
| PUT | `/api/v1/blog-posts/{id}/publish` | Publish post | Manager |
| PUT | `/api/v1/blog-posts/{id}/unpublish` | Unpublish post | Manager |

**Query Parameters:**
- `category` - Filter by category
- `author_id` - Filter by author
- `search` - Search in title/body

**Business Logic:**
- Markdown content support
- SEO-friendly slugs
- Draft/publish workflow
- Category tagging
- Cover images
- Reading time estimation
- Author attribution

---

### 42. Plans
**Table:** `plans`  
**Model:** `Plan`

| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| GET | `/api/v1/plans` | List all plans | Public |
| GET | `/api/v1/plans/{id}` | Get plan details | Public |
| POST | `/api/v1/plans` | Create plan | Admin |
| PUT | `/api/v1/plans/{id}` | Update plan | Admin |
| DELETE | `/api/v1/plans/{id}` | Delete plan | Admin |
| PUT | `/api/v1/plans/{id}/feature` | Toggle featured | Admin |

**Business Logic:**
- Pricing tiers
- Feature lists
- Featured plans
- Sort order
- Monthly/yearly pricing
- Display on pricing page

---

## Phase 12: Analytics & Reporting
**Timeline:** Week 10-11  
**Priority:** 💡 Low  
**Dependencies:** All previous phases

### 43. Reports
**Table:** `reports`  
**Model:** `Report`

| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| GET | `/api/v1/reports` | List reports | Manager |
| GET | `/api/v1/reports/{reportCode}` | Get report by code | Manager |
| POST | `/api/v1/reports` | Generate report | Manager |
| GET | `/api/v1/reports/{id}/download` | Download report | Manager |
| DELETE | `/api/v1/reports/{id}` | Delete report | Manager |
| GET | `/api/v1/reports/types` | List report types | Manager |

**Report Types:**
- Sales summary
- Inventory report
- Repair jobs summary
- Customer analytics
- Employee performance
- Financial summary

**Business Logic:**
- Async report generation
- Multiple formats (PDF, Excel, CSV)
- Status tracking (pending, processing, completed, failed)
- File storage
- Report scheduling
- Email delivery

---

### 44. Audit Logs
**Table:** `audit_logs`  
**Model:** `AuditLog`

| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| GET | `/api/v1/audit-logs` | List audit logs | Admin |
| GET | `/api/v1/audit-logs/{id}` | Get log details | Admin |
| GET | `/api/v1/audit-logs/user/{userId}` | Get user activity | Admin |
| GET | `/api/v1/audit-logs/entity/{type}/{id}` | Get entity history | Admin |

**Query Parameters:**
- `action` - Filter by action
- `entity_type` - Filter by entity type
- `actor_id` - Filter by user
- `date_from`, `date_to` - Date range
- `severity` - Filter by severity

**Business Logic:**
- Automatic logging of important actions
- Actor tracking
- Entity references (polymorphic)
- Action types (created, updated, deleted, etc.)
- Severity levels (info, warning, error)
- IP address tracking
- Immutable logs

---

## 📈 Development Summary

### **Total API Endpoints by Phase**

| Phase | Tables | Endpoints | Priority | Timeline |
|-------|--------|-----------|----------|----------|
| Phase 1 | 3 | ~15 | 🔥 Critical | Week 1 |
| Phase 2 | 6 | ~50 | 🔥 Critical | Week 1-2 |
| Phase 3 | 4 | ~30 | 🔥 Critical | Week 2-3 |
| Phase 4 | 5 | ~35 | ⚡ High | Week 3-4 |
| Phase 5 | 6 | ~30 | ⚡ High | Week 4-5 |
| Phase 6 | 4 | ~20 | ⚡ High | Week 5-6 |
| Phase 7 | 2 | ~12 | ⚡ High | Week 6 |
| Phase 8 | 5 | ~35 | 📌 Medium | Week 7-8 |
| Phase 9 | 2 | ~15 | 📌 Medium | Week 8 |
| Phase 10 | 2 | ~12 | 📌 Medium | Week 9 |
| Phase 11 | 3 | ~18 | 💡 Low | Week 9-10 |
| Phase 12 | 2 | ~15 | 💡 Low | Week 10-11 |
| **Total** | **44** | **~287** | - | **10-11 weeks** |

---

## 🎯 Implementation Guidelines

### **API Design Standards**

1. **RESTful Conventions**
   - Use proper HTTP verbs (GET, POST, PUT, DELETE)
   - Resource-based URLs
   - Nested resources where appropriate
   - Query parameters for filtering/sorting

2. **Response Format**
   ```json
   {
     "success": true,
     "data": {...},
     "message": "Success message",
     "meta": {
       "page": 1,
       "per_page": 20,
       "total": 100
     }
   }
   ```

3. **Error Handling**
   - Consistent error response format
   - Appropriate HTTP status codes
   - Validation error details
   - Error codes for client handling

4. **Authentication**
   - JWT token-based auth
   - Token in Authorization header
   - Role-based permissions
   - Rate limiting

5. **Pagination**
   - Default page size: 20
   - Max page size: 100
   - Include pagination metadata
   - Support cursor-based pagination for large datasets

6. **Filtering & Sorting**
   - Query parameters for filters
   - Support multiple sort fields
   - Date range filters
   - Full-text search where applicable

---

## 🔐 Security Considerations

- **Authentication:** JWT with refresh tokens
- **Authorization:** Role-based access control (RBAC)
- **Input Validation:** Validate all inputs at controller level
- **SQL Injection:** Use parameterized queries (Eloquent ORM)
- **XSS Prevention:** Sanitize output
- **CSRF Protection:** Token-based protection
- **Rate Limiting:** API throttling
- **Audit Logging:** Log all sensitive operations
- **Data Encryption:** Encrypt sensitive data at rest
- **HTTPS Only:** Enforce SSL/TLS

---

## 📝 Next Steps

1. **Phase 1 Implementation**
   - Set up Laravel project structure
   - Configure database connections
   - Implement authentication system
   - Create base controllers, services, repositories
   - Set up middleware and route protection

2. **Testing Strategy**
   - Unit tests for services
   - Integration tests for repositories
   - Feature tests for API endpoints
   - Load testing for critical endpoints

3. **Documentation**
   - OpenAPI/Swagger documentation
   - Postman collections
   - API response examples
   - Authentication guide

4. **Frontend Integration**
   - API client setup
   - Authentication flow
   - Error handling
   - Loading states

---

## 📚 Additional Resources

- **Laravel Documentation:** https://laravel.com/docs
- **RESTful API Design:** https://restfulapi.net/
- **JWT Authentication:** https://jwt.io/
- **API Testing:** https://www.postman.com/

---

**Document Version:** 1.0  
**Last Updated:** 2026-08-11  
**Maintained by:** TwinTech Development Team
