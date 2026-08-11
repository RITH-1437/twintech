<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(DB::raw('gen_random_uuid()'));
            $table->foreignUuid('user_id')->constrained('profiles')->cascadeOnDelete();
            $table->text('title');
            $table->text('body')->nullable();
            $table->text('entity_type')->nullable();
            $table->uuid('entity_id')->nullable();
            $table->timestampTz('read_at')->nullable();
            $table->timestampTz('created_at')->useCurrent();
        });

        DB::statement("ALTER TABLE notifications ADD COLUMN type notification_type NOT NULL DEFAULT 'info'");
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
