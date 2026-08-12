<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('create extension if not exists pgcrypto');
        DB::statement('create extension if not exists pg_trgm');

        $types = [
            'app_role' => "'owner','manager','technician','cashier','customer'",
            'order_status' => "'pending','paid','fulfilled','refunded','cancelled'",
            'payment_method' => "'payway_card','khqr','aba_deeplink','bakong','card','cash'",
            'payment_status' => "'pending','settled','refunded','failed'",
            'repair_status' => "'received','diagnosing','awaiting_parts','in_repair','quality_check','ready','completed','cancelled'",
            'priority_level' => "'low','normal','high','urgent'",
            'claim_status' => "'processing','approved','rejected','completed','expired'",
            'stock_state' => "'in_stock','sold','rma','scrapped'",
            'ticket_channel' => "'email','phone','chat','portal'",
            'customer_tier' => "'retail','business','enterprise'",
            'employee_status' => "'active','on_leave','inactive'",
            'severity_level' => "'info','warning','error'",
            'review_status' => "'pending','approved','rejected'",
            'movement_reason' => "'purchase','sale','return','repair_part','adjustment','transfer'",
            'supplier_status' => "'active','on_leave','inactive'",
            'po_status' => "'pending','approved','processing','completed','cancelled'",
            'cart_status' => "'open','checked_out','abandoned'",
            'coupon_discount' => "'percent','fixed'",
            'coupon_status' => "'active','expired'",
            'invoice_status' => "'paid','pending','refunded','void'",
            'batch_status' => "'pending','settled','failed'",
            'webhook_event' => "'transaction.settled','transaction.pending','transaction.refunded','transaction.failed'",
            'webhook_status' => "'processing','completed','failed'",
            'appointment_status' => "'pending','approved','processing','completed','cancelled'",
            'ticket_status' => "'open','processing','approved','completed','closed'",
            'notification_type' => "'info','success','warning','danger'",
            'report_status' => "'pending','processing','completed','failed'",
            'report_format' => "'pdf','xlsx','csv'",
        ];

        foreach ($types as $name => $values) {
            DB::statement("DO \$\$ BEGIN CREATE TYPE {$name} AS ENUM ({$values}); EXCEPTION WHEN duplicate_object THEN NULL; END \$\$;");
        }
    }

    public function down(): void
    {
        $types = [
            'app_role', 'order_status', 'payment_method', 'payment_status', 'repair_status',
            'priority_level', 'claim_status', 'stock_state', 'ticket_channel', 'customer_tier',
            'employee_status', 'severity_level', 'review_status', 'movement_reason', 'supplier_status',
            'po_status', 'cart_status', 'coupon_discount', 'coupon_status', 'invoice_status',
            'batch_status', 'webhook_event', 'webhook_status', 'appointment_status', 'ticket_status',
            'notification_type', 'report_status', 'report_format',
        ];

        foreach ($types as $type) {
            DB::statement("drop type if exists {$type} cascade");
        }

        DB::statement('drop extension if exists pg_trgm');
        DB::statement('drop extension if exists pgcrypto');
    }
};
