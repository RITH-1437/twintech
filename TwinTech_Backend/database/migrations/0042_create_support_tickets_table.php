<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('support_tickets', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(DB::raw('gen_random_uuid()'));
            $table->text('ticket_code')->unique();
            $table->foreignUuid('customer_id')->constrained('customers')->cascadeOnDelete();
            $table->text('subject');
            $table->foreignUuid('assigned_to')->nullable()->constrained('employees')->nullOnDelete();
            $table->timestampTz('first_response_at')->nullable();
            $table->timestampTz('opened_at')->useCurrent();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });

        DB::statement("ALTER TABLE support_tickets ADD COLUMN channel ticket_channel NOT NULL");
        DB::statement("ALTER TABLE support_tickets ADD COLUMN status ticket_status NOT NULL DEFAULT 'open'");
    }

    public function down(): void
    {
        Schema::dropIfExists('support_tickets');
    }
};
