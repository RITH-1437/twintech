<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blog_posts', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(DB::raw('gen_random_uuid()'));
            $table->text('slug')->unique();
            $table->text('title');
            $table->text('excerpt')->nullable();
            $table->text('body_md')->nullable();
            $table->text('category')->nullable();
            $table->text('cover_url')->nullable();
            $table->integer('read_minutes')->default(0);
            $table->foreignUuid('author_id')->nullable()->constrained('profiles')->nullOnDelete();
            $table->timestampTz('published_at')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blog_posts');
    }
};
