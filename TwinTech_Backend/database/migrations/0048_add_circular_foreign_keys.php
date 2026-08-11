<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE stock_units
            ADD CONSTRAINT stock_units_sold_order_item_id_fkey
            FOREIGN KEY (sold_order_item_id) REFERENCES order_items(id) ON DELETE SET NULL');

        DB::statement('ALTER TABLE order_items
            ADD CONSTRAINT order_items_stock_unit_id_fkey
            FOREIGN KEY (stock_unit_id) REFERENCES stock_units(id) ON DELETE SET NULL');

        DB::statement('ALTER TABLE repair_jobs
            ADD CONSTRAINT repair_jobs_warranty_claim_id_fkey
            FOREIGN KEY (warranty_claim_id) REFERENCES warranty_claims(id) ON DELETE SET NULL');

        DB::statement('ALTER TABLE warranty_claims
            ADD CONSTRAINT warranty_claims_repair_job_id_fkey
            FOREIGN KEY (repair_job_id) REFERENCES repair_jobs(id) ON DELETE SET NULL');

        DB::statement('ALTER TABLE invoices
            ADD CONSTRAINT invoices_repair_job_id_fkey
            FOREIGN KEY (repair_job_id) REFERENCES repair_jobs(id) ON DELETE RESTRICT');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE invoices DROP CONSTRAINT IF EXISTS invoices_repair_job_id_fkey');
        DB::statement('ALTER TABLE warranty_claims DROP CONSTRAINT IF EXISTS warranty_claims_repair_job_id_fkey');
        DB::statement('ALTER TABLE repair_jobs DROP CONSTRAINT IF EXISTS repair_jobs_warranty_claim_id_fkey');
        DB::statement('ALTER TABLE order_items DROP CONSTRAINT IF EXISTS order_items_stock_unit_id_fkey');
        DB::statement('ALTER TABLE stock_units DROP CONSTRAINT IF EXISTS stock_units_sold_order_item_id_fkey');
    }
};
