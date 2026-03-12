<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddMfaColumnsToUsersTable extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('mfa_code', 6)->nullable()->after('remember_token');
            $table->timestamp('mfa_expires_at')->nullable()->after('mfa_code');
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['mfa_code', 'mfa_expires_at']);
        });
    }
}
