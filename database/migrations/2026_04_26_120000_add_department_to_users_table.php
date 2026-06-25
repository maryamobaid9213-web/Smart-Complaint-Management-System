<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddDepartmentToUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (! Schema::hasTable('users') || Schema::hasColumn('users', 'department')) {
            return;
        }

        $driver = Schema::getConnection()->getDriverName();

        Schema::table('users', function (Blueprint $table) use ($driver) {
            $col = $table->string('department', 255)->nullable();

            if ($driver === 'mysql') {
                if (Schema::hasColumn('users', 'user_type')) {
                    $col->after('user_type');
                } elseif (Schema::hasColumn('users', 'email')) {
                    $col->after('email');
                }
            }
        });

        // Default for existing staff (matches User::staffDepartmentOptions() key "General")
        DB::table('users')
            ->where('user_type', 'staff')
            ->where(function ($q) {
                $q->whereNull('department')->orWhere('department', '');
            })
            ->update(['department' => 'General']);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (! Schema::hasTable('users') || ! Schema::hasColumn('users', 'department')) {
            return;
        }

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('department');
        });
    }
}
