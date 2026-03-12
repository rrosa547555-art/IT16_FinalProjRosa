<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeStockOutProductFkToInventory extends Migration
{
    public function up()
    {
        Schema::table('stock_out', function (Blueprint $table) {
            // drop old FK - use the actual constraint name if needed
            // If you don't know the constraint name, DB::statement can be used to drop by name found earlier.
            $sm = Schema::getConnection()->getDoctrineSchemaManager();
            $foreignKeys = $sm->listTableForeignKeys('stock_out');

            foreach ($foreignKeys as $fk) {
                $localColumns = $fk->getLocalColumns();
                if (in_array('product_id', $localColumns)) {
                    $table->dropForeign($fk->getName());
                }
            }

            // add new FK to inventory.id
            $table->foreign('product_id')
                  ->references('id')
                  ->on('inventory')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');
        });
    }

    public function down()
    {
        Schema::table('stock_out', function (Blueprint $table) {
            // drop the inventory FK
            $sm = Schema::getConnection()->getDoctrineSchemaManager();
            $foreignKeys = $sm->listTableForeignKeys('stock_out');

            foreach ($foreignKeys as $fk) {
                $localColumns = $fk->getLocalColumns();
                if (in_array('product_id', $localColumns)) {
                    $table->dropForeign($fk->getName());
                }
            }

            // restore FK back to products (if you want)
            $table->foreign('product_id')
                  ->references('id')
                  ->on('products')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');
        });
    }
}
