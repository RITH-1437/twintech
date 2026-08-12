<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventory_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->foreignId('warehouse_id')->constrained('warehouses')->cascadeOnDelete();
            $table->integer('on_hand')->default(0);
            $table->integer('reserved')->default(0);
            $table->integer('reorder_point')->default(0);
            $table->decimal('unit_cost', 12, 2)->default(0);
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
            $table->unique(['product_id', 'warehouse_id']);
        });

        DB::statement('ALTER TABLE inventory_items ADD CONSTRAINT inventory_items_reserved_check CHECK (reserved >= 0)');
        DB::statement("ALTER TABLE inventory_items ADD COLUMN status text GENERATED ALWAYS AS (
            case when on_hand = 0 then 'out'
                 when on_hand < reorder_point then 'low'
                 else 'healthy' end
        ) STORED");
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_items');
    }
};
