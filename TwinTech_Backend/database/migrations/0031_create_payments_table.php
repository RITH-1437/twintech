<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(DB::raw('gen_random_uuid()'));
            $table->text('tran_id')->unique();
            $table->foreignUuid('order_id')->nullable()->constrained('orders')->restrictOnDelete();
            $table->foreignUuid('customer_id')->nullable()->constrained('customers')->restrictOnDelete();
            $table->foreignUuid('batch_id')->nullable()->constrained('payway_batches')->nullOnDelete();
            $table->decimal('amount', 12, 2);
            $table->decimal('fee', 12, 2)->default(0);
            $table->text('auth_code')->nullable();
            $table->jsonb('raw_payload')->nullable();
            $table->timestampTz('captured_at')->useCurrent();
            $table->timestampTz('created_at')->useCurrent();
        });

        DB::statement("ALTER TABLE payments ADD COLUMN method payment_method NOT NULL");
        DB::statement("ALTER TABLE payments ADD COLUMN status payment_status NOT NULL DEFAULT 'pending'");
        DB::statement("ALTER TABLE payments ADD COLUMN net numeric(12,2) GENERATED ALWAYS AS (amount - fee) STORED");
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};