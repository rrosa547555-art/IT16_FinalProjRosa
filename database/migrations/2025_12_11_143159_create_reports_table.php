<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReportsTable extends Migration
{
    public function up()
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->string('report_type', 64)->index();

            // Match your users.id type → unsignedInteger
            $table->unsignedInteger('generated_by')->nullable()->index();

            $table->timestamp('generated_at')->useCurrent();

            $table->timestamps();

            // Add the FK constraint (safe now)
            $table->foreign('generated_by')
                  ->references('id')
                  ->on('users')
                  ->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::dropIfExists('reports');
    }
}
