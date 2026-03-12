<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmployeesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->increments('id'); // auto-increment PK
$table->string('first_name');
$table->string('last_name');
$table->string('email')->nullable()->unique();
$table->string('position')->nullable();
$table->string('phone')->nullable();
$table->text('address')->nullable();
$table->date('hired_at')->nullable();
$table->timestamps();
$table->softDeletes();

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('employees');
    }
}
