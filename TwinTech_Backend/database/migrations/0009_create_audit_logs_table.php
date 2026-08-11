<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(DB::raw('gen_random_uuid()'));
            $table->foreignUuid('actor_id')->nullable()->constrained('profiles')->nullOnDelete();
            $table->text('action');
            $table->text('entity_type');
            $table->uuid('entity_id')->nullable();
            $table->ipAddress('ip')->nullable();
            $table->jsonb('metadata')->nullable();
            $table->timestampTz('at')->useCurrent();
            $table->timestampTz('created_at')->useCurrent();
        });

        DB::statement("ALTER TABLE audit_logs ADD COLUMN severity severity_level NOT NULL DEFAULT 'info'");
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};
