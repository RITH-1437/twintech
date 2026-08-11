<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(DB::raw('gen_random_uuid()'));
            $table->text('report_code')->unique();
            $table->text('name');
            $table->text('scope')->nullable();
            $table->text('period')->nullable();
            $table->text('file_url')->nullable();
            $table->foreignUuid('requested_by')->nullable()->constrained('profiles')->nullOnDelete();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });

        DB::statement("ALTER TABLE reports ADD COLUMN format report_format NOT NULL DEFAULT 'pdf'");
        DB::statement("ALTER TABLE reports ADD COLUMN status report_status NOT NULL DEFAULT 'pending'");
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
