<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_specs', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(DB::raw('gen_random_uuid()'));
            $table->foreignUuid('product_id')->unique()->constrained('products')->cascadeOnDelete();
            $table->text('cpu')->nullable();
            $table->text('gpu')->nullable();
            $table->text('ram')->nullable();
            $table->text('storage')->nullable();
            $table->text('motherboard')->nullable();
            $table->text('warranty_terms')->nullable();
            $table->jsonb('extra')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_specs');
    }
};
