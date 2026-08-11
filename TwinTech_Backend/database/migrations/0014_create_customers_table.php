<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(DB::raw('gen_random_uuid()'));
            $table->foreignUuid('profile_id')->nullable()->constrained('profiles')->nullOnDelete();
            $table->text('customer_code')->unique();
            $table->text('company')->nullable();
            $table->jsonb('default_address')->nullable();
            $table->decimal('lifetime_spend', 14, 2)->default(0);
            $table->integer('orders_count')->default(0);
            $table->timestampTz('joined_at')->useCurrent();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });

        DB::statement("ALTER TABLE customers ADD COLUMN tier customer_tier NOT NULL DEFAULT 'retail'");
    }

    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
