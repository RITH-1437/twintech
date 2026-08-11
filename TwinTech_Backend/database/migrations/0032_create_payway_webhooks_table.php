<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payway_webhooks', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(DB::raw('gen_random_uuid()'));
            $table->text('event_id')->unique();
            $table->foreignUuid('payment_id')->nullable()->constrained('payments')->cascadeOnDelete();
            $table->text('signature')->nullable();
            $table->integer('response_code')->nullable();
            $table->integer('attempts')->default(1);
            $table->timestampTz('received_at')->useCurrent();
            $table->jsonb('payload')->nullable();
            $table->timestampTz('created_at')->useCurrent();
        });

        DB::statement("ALTER TABLE payway_webhooks ADD COLUMN event_type webhook_event NOT NULL");
        DB::statement("ALTER TABLE payway_webhooks ADD COLUMN status webhook_status NOT NULL DEFAULT 'processing'");
    }

    public function down(): void
    {
        Schema::dropIfExists('payway_webhooks');
    }
};