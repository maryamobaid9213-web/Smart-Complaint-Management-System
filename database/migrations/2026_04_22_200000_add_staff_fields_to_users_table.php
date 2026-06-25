<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddStaffFieldsToUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $driver = Schema::getConnection()->getDriverName();

        if ($driver === 'mysql' && Schema::hasTable('users')) {
            DB::statement("ALTER TABLE users MODIFY COLUMN user_type ENUM('student', 'admin', 'staff') NOT NULL");
        }

        if (! Schema::hasTable('users')) {
            return;
        }

        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'name')) {
                $table->string('name')->nullable()->after('email');
            }
            if (! Schema::hasColumn('users', 'phone')) {
                $table->string('phone', 32)->nullable()->after('name');
            }
            if (! Schema::hasColumn('users', 'position')) {
                $table->string('position')->nullable()->after('phone');
            }
            if (! Schema::hasColumn('users', 'gender')) {
                $table->string('gender', 16)->nullable()->after('position');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        $driver = Schema::getConnection()->getDriverName();

        if ($driver === 'mysql' && Schema::hasTable('users')) {
            DB::table('users')->where('user_type', 'staff')->delete();
            DB::statement("ALTER TABLE users MODIFY COLUMN user_type ENUM('student', 'admin') NOT NULL");
        }

        if (! Schema::hasTable('users')) {
            return;
        }

        $toDrop = array_values(array_filter(
            ['gender', 'position', 'phone', 'name'],
            static fn ($col) => Schema::hasColumn('users', $col)
        ));

        if ($toDrop !== []) {
            Schema::table('users', function (Blueprint $table) use ($toDrop) {
                $table->dropColumn($toDrop);
            });
        }
    }
}
