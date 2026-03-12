<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAmountPaidAndPaymentTypeToProductOutTable extends Migration
{
    public function up()
    {
        Schema::table('product_out', function (Blueprint $table) {
            // Add amount_paid if it doesn't exist
            if (! Schema::hasColumn('product_out', 'amount_paid')) {
                $table->decimal('amount_paid', 13, 2)->nullable();
            }
            // Add payment_type if it doesn't exist
            if (! Schema::hasColumn('product_out', 'payment_type')) {
                $table->string('payment_type', 50)->nullable();
            }
        });
    }

    public function down()
    {
        Schema::table('product_out', function (Blueprint $table) {
            if (Schema::hasColumn('product_out', 'payment_type')) {
                $table->dropColumn('payment_type');
            }
            if (Schema::hasColumn('product_out', 'amount_paid')) {
                $table->dropColumn('amount_paid');
            }
        });
    }
}
