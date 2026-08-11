<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payway_batches', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(DB::raw('gen_random_uuid()'));
            $table->text('batch_code')->unique();
            $table->timestampTz('window_start');
            $table->timestampTz('window_end');
            $table->integer('txn_count')->default(0);
            $table->decimal('gross', 14, 2)->default(0);
            $table->decimal('fees', 12, 2)->default(0);
            $table->decimal('expected_payout', 14, 2)->default(0);
            $table->decimal('posted_payout', 14, 2)->default(0);
            $table->foreignUuid('reconciled_by')->nullable()->constrained('employees')->nullOnDelete();
            $table->timestampTz('reconciled_at')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });

        DB::statement("ALTER TABLE payway_batches ADD COLUMN status batch_status NOT NULL DEFAULT 'pending'");
        DB::statement("ALTER TABLE payway_batches ADD COLUMN variance numeric(14,2) GENERATED ALWAYS AS (posted_payout - expected_payout) STORED");
    }

    public function down(): void
    {
        Schema::dropIfExists('payway_batches');
    }
};