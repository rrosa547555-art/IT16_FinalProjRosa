<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProducts2Table extends Migration
{
    public function up()
    {
        Schema::create('products2', function (Blueprint $table) {
            // use increments for INT primary key
            $table->increments('id');

            $table->string('name');

            // match to INT type
            $table->unsignedInteger('category_id');

            $table->string('image')->nullable();
            $table->boolean('is_archived')->default(false);

            $table->timestamps();

            $table->foreign('category_id')
                  ->references('id')
                  ->on('categories')
                  ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('products2');
    }
}
