<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('warranty_claims', function (Blueprint $table) {
            $table->id();
            $table->text('claim_code')->unique();
            $table->foreignId('warranty_id')->constrained('warranties')->restrictOnDelete();
            $table->foreignId('customer_id')->constrained('customers')->restrictOnDelete();
            $table->timestampTz('opened_at')->useCurrent();
            $table->text('resolution')->nullable();
            $table->unsignedBigInteger('repair_job_id')->nullable();
            $table->foreignId('handled_by')->nullable()->constrained('employees')->nullOnDelete();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });

        DB::statement("ALTER TABLE warranty_claims ADD COLUMN status claim_status NOT NULL DEFAULT 'processing'");
    }

    public function down(): void
    {
        Schema::dropIfExists('warranty_claims');
    }
};
