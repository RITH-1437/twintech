<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('suppliers', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(DB::raw('gen_random_uuid()'));
            $table->text('code')->unique();
            $table->text('name');
            $table->text('contact_email')->nullable();
            $table->text('category')->nullable();
            $table->integer('lead_time_days')->nullable();
            $table->decimal('total_spend', 14, 2)->default(0);
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });

        DB::statement("ALTER TABLE suppliers ADD COLUMN status supplier_status NOT NULL DEFAULT 'active'");
    }

    public function down(): void
    {
        Schema::dropIfExists('suppliers');
    }
};
