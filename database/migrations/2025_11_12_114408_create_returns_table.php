<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReturnsTable extends Migration
{
    public function up()
    {
        Schema::create('returns', function (Blueprint $table) {

            $table->increments('id'); // int, auto-increment primary key

            $table->unsignedInteger('product_id')->index();       // inventory.id
            $table->unsignedInteger('product_out_id')->nullable()->index(); // original sale
            $table->unsignedInteger('customer_id')->nullable()->index();

            $table->enum('return_type', ['customer'])->default('customer');
            $table->string('reason')->nullable();
            $table->integer('quantity')->default(1);
            $table->string('processed_by')->nullable();
            $table->text('notes')->nullable();
            $table->date('date')->nullable();

            $table->boolean('archived')->default(false);

            $table->timestamps();

            // Foreign keys (all INT) — SAFELY ENABLED NOW
            $table->foreign('product_id')
                ->references('id')->on('inventory')
                ->onDelete('cascade');

            $table->foreign('product_out_id')
                ->references('id')->on('product_out')
                ->onDelete('set null');

            $table->foreign('customer_id')
                ->references('id')->on('customers')
                ->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::dropIfExists('returns');
    }
}
