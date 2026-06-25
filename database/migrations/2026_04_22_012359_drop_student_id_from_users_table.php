<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DropStudentIdFromUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (! Schema::hasTable('users') || ! Schema::hasColumn('users', 'student_id')) {
            return;
        }

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('student_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (! Schema::hasTable('users') || Schema::hasColumn('users', 'student_id')) {
            return;
        }

        Schema::table('users', function (Blueprint $table) {
            $table->string('student_id')->nullable();
        });
    }
}
