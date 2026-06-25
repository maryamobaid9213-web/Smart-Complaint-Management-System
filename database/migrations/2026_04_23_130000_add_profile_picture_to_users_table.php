<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddProfilePictureToUsersTable extends Migration
{
    /**
     * @return void
     */
    public function up()
    {
        if (! Schema::hasTable('users') || Schema::hasColumn('users', 'profile_picture')) {
            return;
        }

        Schema::table('users', function (Blueprint $table) {
            $table->string('profile_picture')->nullable()->after('avatar');
        });
    }

    /**
     * @return void
     */
    public function down()
    {
        if (! Schema::hasTable('users') || ! Schema::hasColumn('users', 'profile_picture')) {
            return;
        }

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('profile_picture');
        });
    }
}
