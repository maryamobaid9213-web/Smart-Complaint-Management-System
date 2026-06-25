<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class EnsureUserPreferenceColumnsOnUsersTable extends Migration
{
    /**
     * Ensure preference columns exist (safe if earlier migrations already ran).
     *
     * @return void
     */
    public function up()
    {
        if (! Schema::hasTable('users')) {
            return;
        }

        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'notification_settings')) {
                $table->json('notification_settings')->nullable();
            }
        });

        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'theme_mode')) {
                $table->string('theme_mode', 16)->default('light');
            }
            if (! Schema::hasColumn('users', 'email_notifications')) {
                $table->boolean('email_notifications')->default(true);
            }
            if (! Schema::hasColumn('users', 'system_notifications')) {
                $table->boolean('system_notifications')->default(true);
            }
        });
    }

    /**
     * @return void
     */
    public function down()
    {
        // Intentionally empty: do not drop columns that may be required by other migrations.
    }
}
