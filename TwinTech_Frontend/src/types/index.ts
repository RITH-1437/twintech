import type { PaginationMeta } from "@/lib/api/client";

export type { PaginationMeta };

export type Role = "owner" | "manager" | "technician" | "cashier" | "customer";

export type User = {
  id: number;
  name: string;
  email: string;
  email_verified_at: string | null;
  created_at: string | null;
  updated_at: string | null;
};

export type Profile = {
  id: number;
  full_name: string | null;
  email: string | null;
  phone: string | null;
  avatar_url: string | null;
  locale: string | null;
};

export type TokenResponse = {
  access_token: string;
  token_type: string;
  expires_in: number;
};

export type AuthResponse = {
  user: User;
  profile: Profile | null;
  token: TokenResponse;
};

export type MeResponse = {
  user: User;
  profile: Profile | null;
  roles: Role[];
};

export type Category = {
  id: number;
  slug: string;
  name: string;
  parent_id: number | null;
  icon: string | null;
  sort_order: number | null;
  created_at: string | null;
  updated_at: string | null;
};

export type ProductImage = {
  id: number;
  product_id: number;
  url: string;
  alt: string | null;
  position: number;
  is_primary: boolean;
  created_at: string | null;
};

export type ProductSpec = {
  id: number;
  product_id: number;
  cpu: string | null;
  gpu: string | null;
  ram: string | null;
  storage: string | null;
  motherboard: string | null;
  warranty_terms: string | null;
  extra: string | null;
  created_at: string | null;
  updated_at: string | null;
};

export type Product = {
  id: number;
  slug: string;
  sku: string;
  name: string;
  brand: string;
  category_id: number;
  price: number;
  compare_at_price: number | null;
  badge: string | null;
  blurb: string | null;
  description: string | null;
  rating_avg: number | null;
  review_count: number;
  is_active: boolean;
  is_featured: boolean;
  created_at: string | null;
  updated_at: string | null;
  category?: { id: number; slug: string; name: string } | null;
  images?: ProductImage[];
  spec?: ProductSpec | null;
};

export type ProductQuery = {
  page?: number;
  per_page?: number;
  search?: string;
  category_id?: number;
  min_price?: number;
  max_price?: number;
  is_featured?: boolean;
  sort?: "price" | "name" | "created_at";
  order?: "asc" | "desc";
};

export type Paginated<T> = {
  data: T[];
  meta: PaginationMeta;
};

export type Store = {
  id: number;
  name: string;
  address: string | null;
  city: string | null;
  phone: string | null;
  hours: string | null;
  lat: number | null;
  lng: number | null;
  is_active: boolean;
  services: string[] | null;
  created_at: string | null;
  updated_at: string | null;
};

export type Service = {
  id: number;
  slug: string;
  title: string;
  price: number | null;
  turnaround: string | null;
  sla: string | null;
  description: string | null;
  is_active: boolean;
  created_at: string | null;
};

export type Cart = {
  id: number;
  customer_id: number;
  customer_name: string | null;
  status: string;
  created_at: string;
  updated_at: string;
};

export type CartItem = {
  id: number;
  cart_id: number;
  product_id: number;
  product_name: string | null;
  product_sku: string | null;
  qty: number;
  unit_price: number;
  line_total: number;
  created_at: string;
  updated_at: string;
};

export type OrderStatus = "pending" | "paid" | "fulfilled" | "refunded" | "cancelled";

export type Order = {
  id: number;
  order_number: string;
  customer_id: number;
  customer_name: string | null;
  store_id: number | null;
  store_name: string | null;
  status: OrderStatus;
  subtotal: number;
  shipping_total: number;
  tax_total: number;
  discount_total: number;
  grand_total: number;
  shipping_address: string | null;
  placed_at: string | null;
  created_at: string;
  updated_at: string;
};

export type OrderItem = {
  id: number;
  order_id: number;
  product_id: number;
  product_name: string | null;
  qty: number;
  unit_price: number;
  line_total: number;
};

export type PaymentMethod = "payway_card" | "khqr" | "aba_deeplink" | "bakong" | "card" | "cash";

export type PaymentStatus = "pending" | "settled" | "refunded" | "failed";

export type Payment = {
  id: number;
  tran_id: string;
  order_id: number | null;
  order_number: string | null;
  customer_id: number | null;
  customer_name: string | null;
  batch_id: number | null;
  amount: number;
  fee: number;
  net: number;
  method: PaymentMethod;
  status: PaymentStatus;
  auth_code: string | null;
  captured_at: string | null;
  created_at: string | null;
};

export type PaywayBatch = {
  id: number;
  batch_code: string;
  window_start: string | null;
  window_end: string | null;
  txn_count: number;
  gross: number;
  fees: number;
  expected_payout: number;
  posted_payout: number;
  variance: number;
  status: string;
  reconciled_by: number | null;
  reconciled_at: string | null;
  created_at: string | null;
  updated_at: string | null;
};

export type PaywayWebhook = {
  id: number;
  event_id: string;
  payment_id: number | null;
  event_type: string;
  status: string;
  signature: string | null;
  response_code: number | null;
  attempts: number;
  received_at: string | null;
  created_at: string | null;
};

export type RepairStatus =
  | "received"
  | "diagnosing"
  | "awaiting_parts"
  | "in_repair"
  | "quality_check"
  | "ready"
  | "completed"
  | "cancelled";

export type RepairPriority = "low" | "normal" | "high" | "urgent";

export type RepairTimelineEvent = {
  id: number;
  label: string;
  note: string | null;
  actor: string | null;
  at: string | null;
  is_customer_visible: boolean;
};

export type RepairJob = {
  id: number;
  job_number: string;
  customer_id: number;
  customer_name: string | null;
  device_label: string;
  serial: string | null;
  issue: string;
  technician_id: number | null;
  technician_name: string | null;
  store_id: number | null;
  store_name: string | null;
  status: RepairStatus;
  priority: RepairPriority;
  quote_amount: number | null;
  final_amount: number | null;
  quote_approved_at: string | null;
  due_at: string | null;
  completed_at: string | null;
  warranty_claim_id: number | null;
  created_at: string | null;
  timeline: RepairTimelineEvent[] | null;
};

export type Appointment = {
  id: number;
  appointment_code: string;
  customer_id: number;
  customer_name: string | null;
  service_id: number | null;
  service_title: string | null;
  store_id: number | null;
  store_name: string | null;
  technician_id: number | null;
  technician_name: string | null;
  repair_job_id: number | null;
  slot_at: string;
  notes: string | null;
  status: string;
  created_at: string | null;
};

export type Invoice = {
  id: number;
  invoice_number: string;
  order_id: number | null;
  order_number: string | null;
  repair_job_id: number | null;
  repair_job_number: string | null;
  customer_id: number;
  customer_name: string | null;
  amount: number;
  status: string;
  issued_at: string | null;
  due_at: string | null;
  pdf_url: string | null;
  created_at: string | null;
  lines: InvoiceLine[] | null;
};

export type InvoiceLine = {
  id: number;
  invoice_id: number;
  description: string;
  qty: number;
  unit_price: number;
  line_total: number;
  tax_rate: number | null;
};

export type Notification = {
  id: number;
  user_id: number;
  title: string;
  body: string | null;
  type: string;
  is_read: boolean;
  read_at: string | null;
  entity_type: string | null;
  entity_id: number | null;
  created_at: string;
};

export type WishlistItem = {
  id: number;
  customer_id: number;
  product_id: number;
  product_name: string | null;
  product_sku: string | null;
  product_price: number | null;
  created_at: string | null;
};

export type ProfileLite = {
  id: number;
  full_name: string | null;
  email: string | null;
  phone: string | null;
};

export type Customer = {
  id: number;
  profile_id: number;
  customer_code: string;
  company: string | null;
  default_address: string | null;
  lifetime_spend: number;
  orders_count: number;
  tier: string;
  joined_at: string | null;
  profile: ProfileLite | null;
  created_at: string | null;
  updated_at: string | null;
};

export type Employee = {
  id: number;
  profile_id: number;
  employee_code: string;
  job_title: string | null;
  team: string | null;
  store_id: number | null;
  rating: number | null;
  jobs_completed: number;
  status: string;
  profile: ProfileLite | null;
  created_at: string | null;
  updated_at: string | null;
};

export type InventoryItem = {
  id: number;
  product_id: number;
  product_name: string;
  product_sku: string | null;
  warehouse_id: number;
  warehouse_name: string;
  on_hand: number;
  reserved: number;
  available: number;
  reorder_point: number;
  unit_cost: number | null;
  is_low_stock: boolean;
  created_at: string;
  updated_at: string;
};

export type Supplier = {
  id: number;
  code: string;
  name: string;
  contact_email: string | null;
  category: string | null;
  lead_time_days: number | null;
  total_spend: number;
  status: string;
};

export type PurchaseOrder = {
  id: number;
  po_number: string;
  supplier_id: number;
  supplier_name: string | null;
  raised_by: number | null;
  raised_by_name: string | null;
  status: string;
  raised_at: string | null;
  eta: string | null;
  total: number;
  created_at?: string;
  updated_at?: string;
};

export type Coupon = {
  id: number;
  code: string;
  discount_type: string;
  value: number;
  usage_cap: number | null;
  used_count: number;
  status: string;
  expires_at: string | null;
};

export type ProductReview = {
  id: number;
  product_id: number;
  product_name?: string | null;
  customer_id: number;
  customer_name?: string | null;
  rating: number;
  comment: string | null;
  status: string;
  moderated_by: number | null;
  created_at?: string;
  updated_at?: string;
};

export type SupportTicket = {
  id: number;
  ticket_code: string;
  customer_id: number;
  customer_name: string | null;
  subject: string;
  channel: string;
  status: string;
  assigned_to: number | null;
  assigned_agent_name: string | null;
  first_response_at: string | null;
  opened_at: string | null;
  messages: TicketMessage[] | null;
  created_at: string;
};

export type TicketMessage = {
  id: number;
  ticket_id: number;
  author_id: number | null;
  body: string;
  is_internal: boolean;
  sent_at: string | null;
};

export type Warranty = {
  id: number;
  customer_id: number;
  customer_name: string | null;
  stock_unit_id: number | null;
  stock_unit_serial: string | null;
  order_item_id: number | null;
  product_id: number | null;
  product_name: string | null;
  device_label: string;
  serial: string | null;
  purchased_at: string | null;
  covered_until: string | null;
  terms: string | null;
  status: string;
  is_active: boolean;
  is_expired: boolean;
  claims: WarrantyClaimLite[] | null;
  created_at: string;
};

export type WarrantyClaimLite = {
  id: number;
  claim_code: string;
  status: string;
  opened_at: string | null;
};

export type WarrantyClaim = {
  id: number;
  claim_code: string;
  warranty_id: number;
  warranty_device_label: string;
  customer_id: number;
  customer_name: string | null;
  opened_at: string | null;
  status: string;
  resolution: string | null;
  repair_job_id: number | null;
  repair_job_number: string | null;
  handled_by: number | null;
  handler_name: string | null;
  created_at: string;
};

export type BlogPost = {
  id: number;
  slug: string;
  title: string;
  excerpt: string | null;
  body_md: string | null;
  category: string | null;
  cover_url: string | null;
  read_minutes: number | null;
  author_id: number | null;
  author_name: string | null;
  published_at: string | null;
  is_published: boolean;
  created_at: string;
  updated_at: string;
};

export type Plan = {
  id: number;
  name: string;
  price_monthly: number;
  price_yearly: number;
  tagline: string | null;
  features: string[];
  is_featured: boolean;
  sort_order: number | null;
  is_free: boolean;
  created_at: string;
  updated_at: string;
};

export type Report = {
  id: number;
  report_code: string;
  name: string;
  format: string;
  status: string;
  scope: string | null;
  period: string | null;
  file_url: string | null;
  requested_by: number | null;
  requester_name: string | null;
  created_at: string;
  updated_at: string;
};

export type ReportType = {
  code: string;
  label: string;
};

export type AuditLog = {
  id: number;
  actor_id: number | null;
  actor_name: string | null;
  action: string;
  entity_type: string;
  entity_id: number | null;
  severity: string;
  ip: string | null;
  metadata: Record<string, unknown> | null;
  at: string;
  created_at: string;
};

export type AnalyticsSummary = {
  revenue: number;
  orders: number;
  new_customers: number;
  repair_attach_rate: number;
  avg_basket: number;
  monthly_series: { month: string; revenue: number; repairs: number; orders: number }[];
  channel_split: { name: string; value: number }[];
  top_products: { name: string; units: number }[];
};

export type UserRole = {
  id: number;
  user_id: number;
  role: Role;
  created_at: string | null;
};

export type CartTotals = {
  subtotal: number;
  item_count: number;
};

export type CartResponse = {
  cart: Cart;
  items: CartItem[];
  totals: CartTotals;
};

export type OrderDetail = {
  order: Order;
  items: OrderItem[];
};

export type CheckoutRequest = {
  customer_id: number;
  store_id?: number;
  coupon_code?: string;
  shipping_address?: string;
  billing_address?: string;
  notes?: string;
};

export type CreatePaymentRequest = {
  order_id: number;
  customer_id?: number;
  amount: number;
  method: PaymentMethod;
  batch_id?: number;
};

export type CouponValidationRequest = {
  code: string;
  amount?: number;
};

export type CouponValidationResult = {
  valid: boolean;
  coupon_id?: number;
  code: string;
  discount_type: string;
  value: number;
  discount_amount: number;
  message?: string;
};

export type AppointmentRequest = {
  customer_id: number;
  service_id?: number;
  store_id?: number;
  technician_id?: number;
  slot_at: string;
  notes?: string;
};

export type CreateRepairJobRequest = {
  customer_id: number;
  device_label: string;
  serial?: string;
  issue: string;
  technician_id?: number;
  store_id?: number;
  priority?: "low" | "normal" | "high" | "urgent";
  quote_amount?: number;
  due_at?: string;
};

export type SupportTicketRequest = {
  subject: string;
  channel: string;
  message?: string;
};

export type WarrantyClaimRequest = {
  warranty_id: number;
  description?: string;
};

export type ProfileUpdateRequest = {
  full_name?: string;
  phone?: string;
  locale?: string;
};

export type RegisterRequest = {
  name: string;
  email: string;
  password: string;
  password_confirmation: string;
};

export type LoginRequest = {
  email: string;
  password: string;
};

export type ForgotPasswordRequest = {
  email: string;
};

export type ResetPasswordRequest = {
  email: string;
  token: string;
  password: string;
  password_confirmation: string;
};
