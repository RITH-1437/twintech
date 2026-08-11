<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $indexes = [
            'create index categories_parent_idx         on public.categories(parent_id)',
            'create index products_category_idx         on public.products(category_id)',
            'create index products_search_idx           on public.products using gin (name gin_trgm_ops, sku gin_trgm_ops)',
            'create index product_images_product_idx    on public.product_images(product_id, position)',
            'create index product_reviews_product_idx   on public.product_reviews(product_id)',
            'create index product_reviews_customer_idx  on public.product_reviews(customer_id)',

            'create index warehouses_store_idx          on public.warehouses(store_id)',
            'create index inventory_items_warehouse_idx on public.inventory_items(warehouse_id)',
            'create index stock_units_inventory_idx     on public.stock_units(inventory_item_id)',
            'create index stock_units_state_idx         on public.stock_units(state)',
            'create index stock_movements_item_idx      on public.stock_movements(inventory_item_id, created_at desc)',
            'create index stock_movements_actor_idx     on public.stock_movements(actor_id)',

            'create index suppliers_status_idx          on public.suppliers(status)',
            'create index purchase_orders_supplier_idx  on public.purchase_orders(supplier_id)',
            'create index purchase_orders_status_idx    on public.purchase_orders(status, raised_at desc)',
            'create index po_lines_order_idx            on public.purchase_order_lines(purchase_order_id)',
            'create index po_lines_product_idx          on public.purchase_order_lines(product_id)',

            'create index customers_profile_idx         on public.customers(profile_id)',
            'create index customers_tier_idx            on public.customers(tier)',
            'create index carts_customer_idx            on public.carts(customer_id, status)',
            'create index cart_items_cart_idx           on public.cart_items(cart_id)',
            'create index orders_customer_idx           on public.orders(customer_id, placed_at desc)',
            'create index orders_store_idx              on public.orders(store_id)',
            'create index orders_status_idx             on public.orders(status, placed_at desc)',
            'create index order_items_order_idx         on public.order_items(order_id)',
            'create index order_items_product_idx       on public.order_items(product_id)',
            'create index coupons_status_idx            on public.coupons(status, expires_at)',
            'create index coupon_redemptions_order_idx  on public.coupon_redemptions(order_id)',
            'create index wishlists_customer_idx        on public.wishlists(customer_id)',

            'create index payments_order_idx            on public.payments(order_id)',
            'create index payments_customer_idx         on public.payments(customer_id)',
            'create index payments_batch_idx            on public.payments(batch_id)',
            'create index payments_status_idx           on public.payments(status, captured_at desc)',
            'create index payway_webhooks_payment_idx   on public.payway_webhooks(payment_id, received_at desc)',
            'create index invoices_customer_idx         on public.invoices(customer_id, issued_at desc)',
            'create index invoices_order_idx            on public.invoices(order_id)',
            'create index invoices_repair_job_idx       on public.invoices(repair_job_id)',
            'create index invoice_lines_invoice_idx     on public.invoice_lines(invoice_id)',

            'create index appointments_customer_idx     on public.appointments(customer_id)',
            'create index appointments_tech_idx         on public.appointments(technician_id, slot_at)',
            'create index appointments_store_idx        on public.appointments(store_id)',
            'create index repair_jobs_customer_idx      on public.repair_jobs(customer_id)',
            'create index repair_jobs_tech_idx          on public.repair_jobs(technician_id)',
            'create index repair_jobs_status_idx        on public.repair_jobs(status, due_at)',
            'create index repair_events_job_idx         on public.repair_events(repair_job_id, at)',
            'create index repair_parts_job_idx          on public.repair_parts(repair_job_id)',
            'create index repair_parts_product_idx      on public.repair_parts(product_id)',
            'create index warranties_customer_idx       on public.warranties(customer_id)',
            'create index warranties_stock_unit_idx     on public.warranties(stock_unit_id)',
            'create index warranties_serial_idx         on public.warranties(serial)',
            'create index warranty_claims_warranty_idx  on public.warranty_claims(warranty_id)',
            'create index warranty_claims_status_idx    on public.warranty_claims(status, opened_at desc)',

            'create index support_tickets_customer_idx  on public.support_tickets(customer_id)',
            'create index support_tickets_status_idx    on public.support_tickets(status, opened_at desc)',
            'create index ticket_messages_ticket_idx    on public.ticket_messages(ticket_id, sent_at)',
            'create index notifications_user_idx        on public.notifications(user_id, read_at)',
            'create index blog_posts_published_idx      on public.blog_posts(published_at desc)',
            'create index reports_requested_by_idx      on public.reports(requested_by)',
            'create index audit_logs_actor_idx          on public.audit_logs(actor_id, at desc)',
            'create index audit_logs_entity_idx         on public.audit_logs(entity_type, entity_id)',
        ];

        foreach ($indexes as $sql) {
            DB::statement($sql);
        }
    }

    public function down(): void
    {
        $names = [
            'categories_parent_idx', 'products_category_idx', 'products_search_idx',
            'product_images_product_idx', 'product_reviews_product_idx', 'product_reviews_customer_idx',
            'warehouses_store_idx', 'inventory_items_warehouse_idx', 'stock_units_inventory_idx',
            'stock_units_state_idx', 'stock_movements_item_idx', 'stock_movements_actor_idx',
            'suppliers_status_idx', 'purchase_orders_supplier_idx', 'purchase_orders_status_idx',
            'po_lines_order_idx', 'po_lines_product_idx',
            'customers_profile_idx', 'customers_tier_idx', 'carts_customer_idx', 'cart_items_cart_idx',
            'orders_customer_idx', 'orders_store_idx', 'orders_status_idx',
            'order_items_order_idx', 'order_items_product_idx',
            'coupons_status_idx', 'coupon_redemptions_order_idx', 'wishlists_customer_idx',
            'payments_order_idx', 'payments_customer_idx', 'payments_batch_idx', 'payments_status_idx',
            'payway_webhooks_payment_idx', 'invoices_customer_idx', 'invoices_order_idx',
            'invoices_repair_job_idx', 'invoice_lines_invoice_idx',
            'appointments_customer_idx', 'appointments_tech_idx', 'appointments_store_idx',
            'repair_jobs_customer_idx', 'repair_jobs_tech_idx', 'repair_jobs_status_idx',
            'repair_events_job_idx', 'repair_parts_job_idx', 'repair_parts_product_idx',
            'warranties_customer_idx', 'warranties_stock_unit_idx', 'warranties_serial_idx',
            'warranty_claims_warranty_idx', 'warranty_claims_status_idx',
            'support_tickets_customer_idx', 'support_tickets_status_idx', 'ticket_messages_ticket_idx',
            'notifications_user_idx', 'blog_posts_published_idx', 'reports_requested_by_idx',
            'audit_logs_actor_idx', 'audit_logs_entity_idx',
        ];

        foreach ($names as $name) {
            DB::statement("drop index if exists public.{$name}");
        }
    }
};
