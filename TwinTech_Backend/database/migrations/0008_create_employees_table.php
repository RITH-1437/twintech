<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(DB::raw('gen_random_uuid()'));
            $table->foreignUuid('profile_id')->nullable()->constrained('profiles')->nullOnDelete();
            $table->text('employee_code')->unique();
            $table->text('job_title')->nullable();
            $table->text('team')->nullable();
            $table->foreignUuid('store_id')->nullable()->constrained('stores')->nullOnDelete();
            $table->decimal('rating', 2, 1)->default(0);
            $table->integer('jobs_completed')->default(0);
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });

        DB::statement("ALTER TABLE employees ADD COLUMN status employee_status NOT NULL DEFAULT 'active'");
        DB::statement("ALTER TABLE employees ADD CONSTRAINT employees_rating_check CHECK (rating BETWEEN 0 AND 5)");
    }

    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
