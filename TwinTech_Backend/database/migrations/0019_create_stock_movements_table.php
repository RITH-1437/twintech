<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(DB::raw('gen_random_uuid()'));
            $table->foreignUuid('inventory_item_id')->constrained('inventory_items')->cascadeOnDelete();
            $table->integer('delta');
            $table->text('ref_type')->nullable();
            $table->uuid('ref_id')->nullable();
            $table->foreignUuid('actor_id')->nullable()->constrained('profiles')->nullOnDelete();
            $table->timestampTz('created_at')->useCurrent();
        });

        DB::statement("ALTER TABLE stock_movements ADD COLUMN reason movement_reason NOT NULL");
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};
