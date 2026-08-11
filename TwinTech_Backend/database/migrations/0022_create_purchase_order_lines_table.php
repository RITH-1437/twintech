<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('purchase_order_lines', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(DB::raw('gen_random_uuid()'));
            $table->foreignUuid('purchase_order_id')->constrained('purchase_orders')->cascadeOnDelete();
            $table->foreignUuid('product_id')->constrained('products')->restrictOnDelete();
            $table->integer('qty');
            $table->decimal('unit_cost', 12, 2)->default(0);
            $table->integer('qty_received')->default(0);
            $table->timestampTz('created_at')->useCurrent();
            $table->unique(['purchase_order_id', 'product_id']);
        });

        DB::statement('ALTER TABLE purchase_order_lines ADD CONSTRAINT purchase_order_lines_qty_check CHECK (qty > 0)');

        DB::statement('ALTER TABLE stock_units
            ADD CONSTRAINT stock_units_purchase_order_line_id_fkey
            FOREIGN KEY (purchase_order_line_id) REFERENCES purchase_order_lines(id) ON DELETE SET NULL');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE stock_units DROP CONSTRAINT IF EXISTS stock_units_purchase_order_line_id_fkey');
        Schema::dropIfExists('purchase_order_lines');
    }
};
