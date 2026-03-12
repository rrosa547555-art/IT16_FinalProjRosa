<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAuditLogsTable extends Migration
{
    public function up()
    {
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id')->nullable();
            $table->string('user_name')->nullable();
            $table->string('action');           // created, updated, archived, unarchived, deleted, login, logout, etc.
            $table->string('module');            // e.g. Category, Product, Inventory, User, Auth
            $table->unsignedInteger('record_id')->nullable();
            $table->text('description')->nullable();
            $table->text('old_values')->nullable();   // JSON of old values
            $table->text('new_values')->nullable();   // JSON of new values
            $table->string('ip_address', 45)->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index('user_id');
            $table->index('module');
            $table->index('action');
            $table->index('created_at');
        });
    }

    public function down()
    {
        Schema::dropIfExists('audit_logs');
    }
}
