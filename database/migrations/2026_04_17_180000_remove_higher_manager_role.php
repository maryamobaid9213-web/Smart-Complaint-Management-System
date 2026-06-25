<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Drop higher_managers, remove higher_manager users, and restrict user_type to student|admin (MySQL enum).
     */
    public function up(): void
    {
        Schema::dropIfExists('higher_managers');

        if (Schema::hasTable('users')) {
            DB::table('users')->where('user_type', 'higher_manager')->delete();
        }

        $driver = Schema::getConnection()->getDriverName();

        if ($driver === 'mysql' && Schema::hasTable('users')) {
            DB::statement("ALTER TABLE users MODIFY COLUMN user_type ENUM('student', 'admin') NOT NULL");
        }
    }

    /**
     * Restore higher_managers table shape (no data) and widen enum for rollback only.
     */
    public function down(): void
    {
        $driver = Schema::getConnection()->getDriverName();

        if ($driver === 'mysql' && Schema::hasTable('users')) {
            DB::statement("ALTER TABLE users MODIFY COLUMN user_type ENUM('student', 'admin', 'higher_manager') NOT NULL");
        }

        if (! Schema::hasTable('higher_managers')) {
            Schema::create('higher_managers', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('manager_id')->unique();
                $table->string('email')->unique();
                $table->string('phone')->nullable();
                $table->string('department');
                $table->text('bio')->nullable();
                $table->timestamps();
            });
        }
    }
};
