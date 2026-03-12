<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddProcessedByToProductInTable extends Migration
{
    public function up()
    {
        if (! Schema::hasTable('product_in')) {
            return;
        }

        Schema::table('product_in', function (Blueprint $table) {
            if (! Schema::hasColumn('product_in', 'processed_by')) {
                // Use unsignedBigInteger if your users.id is unsigned big integer
                $table->unsignedBigInteger('processed_by')->nullable()->after('date');

                // Add foreign constraint only if users table exists
                if (Schema::hasTable('users')) {
                    $table->foreign('processed_by')->references('id')->on('users')->nullOnDelete();
                }
            }
        });
    }

    public function down()
    {
        if (! Schema::hasTable('product_in')) {
            return;
        }

        Schema::table('product_in', function (Blueprint $table) {
            if (Schema::hasColumn('product_in', 'processed_by')) {
                // drop foreign if exists - some DB drivers will ignore if not present
                try {
                    $table->dropForeign(['processed_by']);
                } catch (\Exception $e) {
                    // ignore if foreign key not present
                }

                $table->dropColumn('processed_by');
            }
        });
    }
}
