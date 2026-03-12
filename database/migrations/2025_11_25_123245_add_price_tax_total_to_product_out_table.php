<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddPriceTaxTotalToProductOutTable extends Migration
{
    public function up()
    {
        Schema::table('product_out', function (Blueprint $table) {

            // Add price column if missing
            if (!Schema::hasColumn('product_out', 'price')) {
                $table->decimal('price', 10, 2)->nullable()->default(0);
            }

            // Add total column if missing
            if (!Schema::hasColumn('product_out', 'total')) {
                $table->decimal('total', 10, 2)->nullable()->default(0);
            }

            // Add tax column if missing
            if (!Schema::hasColumn('product_out', 'tax')) {
                $table->decimal('tax', 10, 2)->nullable()->default(0);
            }
        });
    }

    public function down()
    {
        Schema::table('product_out', function (Blueprint $table) {

            if (Schema::hasColumn('product_out', 'tax')) {
                $table->dropColumn('tax');
            }

            if (Schema::hasColumn('product_out', 'total')) {
                $table->dropColumn('total');
            }

            if (Schema::hasColumn('product_out', 'price')) {
                $table->dropColumn('price');
            }

        });
    }
}
