<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('repair_events', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(DB::raw('gen_random_uuid()'));
            $table->foreignUuid('repair_job_id')->constrained('repair_jobs')->cascadeOnDelete();
            $table->text('label');
            $table->text('note')->nullable();
            $table->foreignUuid('actor_id')->nullable()->constrained('employees')->nullOnDelete();
            $table->timestampTz('at')->useCurrent();
            $table->boolean('is_customer_visible')->default(true);
            $table->jsonb('attachments')->nullable();
            $table->timestampTz('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('repair_events');
    }
};
