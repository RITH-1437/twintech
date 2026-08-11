<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profiles', function (Blueprint $table) {
            $table->foreignUuid('id')->primary()->constrained('users')->cascadeOnDelete();
            $table->text('full_name')->nullable();
            $table->text('email')->nullable()->unique();
            $table->text('phone')->nullable();
            $table->text('avatar_url')->nullable();
            $table->text('locale')->default('en');
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};
