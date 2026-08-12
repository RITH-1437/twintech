<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('repair_parts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('repair_job_id')->constrained('repair_jobs')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products')->restrictOnDelete();
            $table->foreignId('stock_unit_id')->nullable()->constrained('stock_units')->nullOnDelete();
            $table->integer('qty')->default(1);
            $table->decimal('unit_cost', 12, 2)->default(0);
            $table->boolean('billable')->default(true);
            $table->timestampTz('created_at')->useCurrent();
        });

        DB::statement('ALTER TABLE repair_parts ADD CONSTRAINT repair_parts_qty_check CHECK (qty > 0)');
    }

    public function down(): void
    {
        Schema::dropIfExists('repair_parts');
    }
};
