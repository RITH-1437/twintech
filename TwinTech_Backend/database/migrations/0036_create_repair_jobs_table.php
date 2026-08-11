<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('repair_jobs', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(DB::raw('gen_random_uuid()'));
            $table->text('job_number')->unique();
            $table->foreignUuid('customer_id')->constrained('customers')->restrictOnDelete();
            $table->text('device_label');
            $table->text('serial')->nullable();
            $table->text('issue');
            $table->foreignUuid('technician_id')->nullable()->constrained('employees')->nullOnDelete();
            $table->foreignUuid('store_id')->nullable()->constrained('stores')->nullOnDelete();
            $table->decimal('quote_amount', 12, 2)->nullable();
            $table->decimal('final_amount', 12, 2)->nullable();
            $table->timestampTz('quote_approved_at')->nullable();
            $table->timestampTz('due_at')->nullable();
            $table->timestampTz('completed_at')->nullable();
            $table->uuid('warranty_claim_id')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });

        DB::statement("ALTER TABLE repair_jobs ADD COLUMN status repair_status NOT NULL DEFAULT 'received'");
        DB::statement("ALTER TABLE repair_jobs ADD COLUMN priority priority_level NOT NULL DEFAULT 'normal'");
    }

    public function down(): void
    {
        Schema::dropIfExists('repair_jobs');
    }
};
