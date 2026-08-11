<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(DB::raw('gen_random_uuid()'));
            $table->text('invoice_number')->unique();
            $table->foreignUuid('order_id')->nullable()->constrained('orders')->restrictOnDelete();
            $table->uuid('repair_job_id')->nullable();
            $table->foreignUuid('customer_id')->constrained('customers')->restrictOnDelete();
            $table->decimal('amount', 12, 2);
            $table->timestampTz('issued_at')->useCurrent();
            $table->timestampTz('due_at')->nullable();
            $table->text('pdf_url')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });

        DB::statement("ALTER TABLE invoices ADD COLUMN status invoice_status NOT NULL DEFAULT 'pending'");
        DB::statement("ALTER TABLE invoices ADD CONSTRAINT invoices_source_check CHECK (order_id IS NOT NULL OR repair_job_id IS NOT NULL)");
    }

    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};