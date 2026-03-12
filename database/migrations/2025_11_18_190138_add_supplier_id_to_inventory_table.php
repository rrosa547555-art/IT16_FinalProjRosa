<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddSupplierIdToInventoryTable extends Migration
{
    public function up()
    {
        Schema::table('inventory', function (Blueprint $table) {
            // nullable for existing rows; add index & foreign key if you want
            $table->unsignedBigInteger('supplier_id')->nullable()->after('name');

            // If you have a suppliers table and want FK constraint, uncomment:
            // $table->foreign('supplier_id')->references('id')->on('suppliers')->onDelete('set null');

            // add an index to speed up lookups
            $table->index('supplier_id');
        });
    }

    public function down()
    {
        Schema::table('inventory', function (Blueprint $table) {
            // If you added the FK uncomment:
            // $table->dropForeign(['supplier_id']);
            $table->dropIndex(['supplier_id']);
            $table->dropColumn('supplier_id');
        });
    }
}


