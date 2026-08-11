<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('coupons', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(DB::raw('gen_random_uuid()'));
            $table->text('code')->unique();
            $table->decimal('value', 12, 2);
            $table->integer('usage_cap')->nullable();
            $table->integer('used_count')->default(0);
            $table->timestampTz('expires_at')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });

        DB::statement("ALTER TABLE coupons ADD COLUMN discount_type coupon_discount NOT NULL");
        DB::statement("ALTER TABLE coupons ADD COLUMN status coupon_status NOT NULL DEFAULT 'active'");
    }

    public function down(): void
    {
        Schema::dropIfExists('coupons');
    }
};
