<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateRoleEnumInUsersTable extends Migration
{
    public function up()
    {
        // IMPORTANT: MySQL does not let you modify enum easily without full rewrite
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', [
                'manager',
                'sales_associate',
                'inventory_staff'
            ])->default('sales_associate')->change();
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            // revert to old enum
            $table->enum('role', ['admin', 'staff'])->default('staff')->change();
        });
    }
}
