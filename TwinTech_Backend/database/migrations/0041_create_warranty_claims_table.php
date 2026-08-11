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
            $table->uuid('id')->primary()->default(DB::raw('gen_random_uuid()'));
            $table->text('claim_code')->unique();
            $table->foreignUuid('warranty_id')->constrained('warranties')->restrictOnDelete();
            $table->foreignUuid('customer_id')->constrained('customers')->restrictOnDelete();
            $table->timestampTz('opened_at')->useCurrent();
            $table->text('resolution')->nullable();
            $table->uuid('repair_job_id')->nullable();
            $table->foreignUuid('handled_by')->nullable()->constrained('employees')->nullOnDelete();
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
