<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStockOutsTable extends Migration
{
    public function up()
    {
        Schema::create('stock_out', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('product_id')->unsigned();
            $table->string('reason');
            $table->string('to_branch')->nullable();
            $table->integer('qty')->unsigned();
            $table->integer('processed_by')->unsigned()->nullable();
            $table->text('notes')->nullable();
            $table->date('date');
            $table->timestamp('archived_at')->nullable();
            $table->timestamps();

            // Foreign keys
            // product_id should reference inventory(id) so stock_out points to inventory row
            $table->foreign('product_id')
                  ->references('id')->on('inventory')
                  ->onDelete('cascade');

            $table->foreign('processed_by')
                  ->references('id')->on('users')
                  ->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::dropIfExists('stock_out');
    }
}
