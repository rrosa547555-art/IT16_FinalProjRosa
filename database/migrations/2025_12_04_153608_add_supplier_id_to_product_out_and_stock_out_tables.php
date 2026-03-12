<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class AddSupplierIdToProductOutAndStockOutTables extends Migration
{
    public function up(): void
    {
        // --- PRODUCT OUT ---

        // drop FK if exists (silent fail)
        try { DB::statement("ALTER TABLE product_out DROP FOREIGN KEY product_out_supplier_id_foreign"); } catch (\Throwable $e) {}
        try { DB::statement("ALTER TABLE product_out DROP INDEX product_out_supplier_id_index"); } catch (\Throwable $e) {}

        // drop existing column
        try { DB::statement("ALTER TABLE product_out DROP COLUMN supplier_id"); } catch (\Throwable $e) {}

        // recreate as INT UNSIGNED NULL
        DB::statement("ALTER TABLE product_out ADD supplier_id INT UNSIGNED NULL AFTER id");

        // add index
        DB::statement("ALTER TABLE product_out ADD INDEX product_out_supplier_id_index (supplier_id)");

        // add FK
        DB::statement("
            ALTER TABLE product_out 
            ADD CONSTRAINT product_out_supplier_id_foreign
            FOREIGN KEY (supplier_id) REFERENCES suppliers(id) ON DELETE SET NULL
        ");



        // --- STOCK OUT ---

        // drop FK if exists
        try { DB::statement("ALTER TABLE stock_out DROP FOREIGN KEY stock_out_supplier_id_foreign"); } catch (\Throwable $e) {}
        try { DB::statement("ALTER TABLE stock_out DROP INDEX stock_out_supplier_id_index"); } catch (\Throwable $e) {}

        // drop existing column
        try { DB::statement("ALTER TABLE stock_out DROP COLUMN supplier_id"); } catch (\Throwable $e) {}

        // recreate as INT UNSIGNED NULL
        DB::statement("ALTER TABLE stock_out ADD supplier_id INT UNSIGNED NULL AFTER id");

        // add index
        DB::statement("ALTER TABLE stock_out ADD INDEX stock_out_supplier_id_index (supplier_id)");

        // add FK
        DB::statement("
            ALTER TABLE stock_out 
            ADD CONSTRAINT stock_out_supplier_id_foreign
            FOREIGN KEY (supplier_id) REFERENCES suppliers(id) ON DELETE SET NULL
        ");
    }

    public function down(): void
    {
        // revert by dropping the columns entirely

        try { DB::statement("ALTER TABLE product_out DROP FOREIGN KEY product_out_supplier_id_foreign"); } catch (\Throwable $e) {}
        try { DB::statement("ALTER TABLE product_out DROP INDEX product_out_supplier_id_index"); } catch (\Throwable $e) {}
        try { DB::statement("ALTER TABLE product_out DROP COLUMN supplier_id"); } catch (\Throwable $e) {}

        try { DB::statement("ALTER TABLE stock_out DROP FOREIGN KEY stock_out_supplier_id_foreign"); } catch (\Throwable $e) {}
        try { DB::statement("ALTER TABLE stock_out DROP INDEX stock_out_supplier_id_index"); } catch (\Throwable $e) {}
        try { DB::statement("ALTER TABLE stock_out DROP COLUMN supplier_id"); } catch (\Throwable $e) {}
    }
}
