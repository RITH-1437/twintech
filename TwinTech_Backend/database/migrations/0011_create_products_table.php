<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(DB::raw('gen_random_uuid()'));
            $table->text('slug')->unique();
            $table->text('sku')->unique();
            $table->text('name');
            $table->text('brand');
            $table->foreignUuid('category_id')->nullable()->constrained('categories')->restrictOnDelete();
            $table->decimal('price', 12, 2)->default(0);
            $table->decimal('compare_at_price', 12, 2)->nullable();
            $table->text('badge')->nullable();
            $table->text('blurb')->nullable();
            $table->text('description')->nullable();
            $table->decimal('rating_avg', 2, 1)->default(0);
            $table->integer('review_count')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });

        DB::statement("ALTER TABLE products ADD CONSTRAINT products_rating_avg_check CHECK (rating_avg BETWEEN 0 AND 5)");
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
