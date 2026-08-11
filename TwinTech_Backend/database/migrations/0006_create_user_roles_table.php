<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_roles', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(DB::raw('gen_random_uuid()'));
            $table->foreignUuid('user_id')->constrained('profiles')->cascadeOnDelete();
            $table->timestampTz('created_at')->useCurrent();
        });

        DB::statement("alter table public.user_roles add column role app_role not null");
        DB::statement('alter table public.user_roles add constraint user_roles_user_id_role_unique unique (user_id, role)');
    }

    public function down(): void
    {
        Schema::dropIfExists('user_roles');
    }
};
