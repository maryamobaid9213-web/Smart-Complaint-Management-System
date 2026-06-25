<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ChangeAssignedToToStringInComplaintsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (! Schema::hasTable('complaints') || ! Schema::hasColumn('complaints', 'assigned_to')) {
            return;
        }

        if (Schema::getConnection()->getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE complaints MODIFY COLUMN assigned_to VARCHAR(255) NULL");
            return;
        }

        Schema::table('complaints', function (Blueprint $table) {
            $table->string('assigned_to', 255)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (! Schema::hasTable('complaints') || ! Schema::hasColumn('complaints', 'assigned_to')) {
            return;
        }

        if (Schema::getConnection()->getDriverName() === 'mysql') {
            DB::statement("UPDATE complaints SET assigned_to = NULL WHERE assigned_to REGEXP '[^0-9]'");
            DB::statement("ALTER TABLE complaints MODIFY COLUMN assigned_to BIGINT UNSIGNED NULL");
            return;
        }

        Schema::table('complaints', function (Blueprint $table) {
            $table->unsignedBigInteger('assigned_to')->nullable()->change();
        });
    }
}
