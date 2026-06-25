<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddUserPreferencesColumnsToUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('theme_mode', 16)->default('light')->after('notification_settings');
            $table->boolean('email_notifications')->default(true)->after('theme_mode');
            $table->boolean('system_notifications')->default(true)->after('email_notifications');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['theme_mode', 'email_notifications', 'system_notifications']);
        });
    }
}
