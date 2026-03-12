<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddProcessedByToProductOut extends Migration
{
    public function up()
    {
        Schema::table('product_out', function (Blueprint $table) {
            if (!Schema::hasColumn('product_out', 'processed_by')) {
                $table->string('processed_by', 255)
                      ->nullable()
                      ->after('payment_type'); 
            }
        });
    }

    public function down()
    {
        Schema::table('product_out', function (Blueprint $table) {
            if (Schema::hasColumn('product_out', 'processed_by')) {
                $table->dropColumn('processed_by');
            }
        });
    }
}
