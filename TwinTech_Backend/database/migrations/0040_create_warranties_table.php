<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('warranties', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(DB::raw('gen_random_uuid()'));
            $table->foreignUuid('customer_id')->constrained('customers')->restrictOnDelete();
            $table->foreignUuid('stock_unit_id')->nullable()->constrained('stock_units')->nullOnDelete();
            $table->foreignUuid('order_item_id')->nullable()->constrained('order_items')->restrictOnDelete();
            $table->text('device_label');
            $table->text('serial')->nullable();
            $table->timestampTz('purchased_at');
            $table->timestampTz('covered_until');
            $table->text('terms')->nullable();
            $table->text('status')->default('active');
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('warranties');
    }
};
