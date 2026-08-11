<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_units', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(DB::raw('gen_random_uuid()'));
            $table->foreignUuid('inventory_item_id')->constrained('inventory_items')->cascadeOnDelete();
            $table->text('serial')->unique();
            $table->uuid('purchase_order_line_id')->nullable();
            $table->uuid('sold_order_item_id')->nullable();
            $table->integer('warranty_months')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });

        DB::statement("ALTER TABLE stock_units ADD COLUMN state stock_state NOT NULL DEFAULT 'in_stock'");
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_units');
    }
};
