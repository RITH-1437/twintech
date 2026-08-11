<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('create extension if not exists pgcrypto');
        DB::statement('create extension if not exists pg_trgm');

        DB::statement("create type app_role as enum ('owner','manager','technician','cashier','customer')");
        DB::statement("create type order_status as enum ('pending','paid','fulfilled','refunded','cancelled')");
        DB::statement("create type payment_method as enum ('payway_card','khqr','aba_deeplink','bakong','card','cash')");
        DB::statement("create type payment_status as enum ('pending','settled','refunded','failed')");
        DB::statement("create type repair_status as enum ('received','diagnosing','awaiting_parts','in_repair','quality_check','ready','completed','cancelled')");
        DB::statement("create type priority_level as enum ('low','normal','high','urgent')");
        DB::statement("create type claim_status as enum ('processing','approved','rejected','completed','expired')");
        DB::statement("create type stock_state as enum ('in_stock','sold','rma','scrapped')");
        DB::statement("create type ticket_channel as enum ('email','phone','chat','portal')");
        DB::statement("create type customer_tier as enum ('retail','business','enterprise')");
        DB::statement("create type employee_status as enum ('active','on_leave','inactive')");
        DB::statement("create type severity_level as enum ('info','warning','error')");
        DB::statement("create type review_status as enum ('pending','approved','rejected')");
        DB::statement("create type movement_reason as enum ('purchase','sale','return','repair_part','adjustment','transfer')");
        DB::statement("create type supplier_status as enum ('active','on_leave','inactive')");
        DB::statement("create type po_status as enum ('pending','approved','processing','completed','cancelled')");
        DB::statement("create type cart_status as enum ('open','checked_out','abandoned')");
        DB::statement("create type coupon_discount as enum ('percent','fixed')");
        DB::statement("create type coupon_status as enum ('active','expired')");
        DB::statement("create type invoice_status as enum ('paid','pending','refunded','void')");
        DB::statement("create type batch_status as enum ('pending','settled','failed')");
        DB::statement("create type webhook_event as enum ('transaction.settled','transaction.pending','transaction.refunded','transaction.failed')");
        DB::statement("create type webhook_status as enum ('processing','completed','failed')");
        DB::statement("create type appointment_status as enum ('pending','approved','processing','completed','cancelled')");
        DB::statement("create type ticket_status as enum ('open','processing','approved','completed','closed')");
        DB::statement("create type notification_type as enum ('info','success','warning','danger')");
        DB::statement("create type report_status as enum ('pending','processing','completed','failed')");
        DB::statement("create type report_format as enum ('pdf','xlsx','csv')");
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
