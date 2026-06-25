<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * complaints.student_id must match students.student_id (alphanumeric, e.g. 2022-ag-xxxx).
     * Original migration used unsignedBigInteger, which causes MySQL 1265 truncation for non-numeric IDs.
     */
    public function up(): void
    {
        if (! Schema::hasTable('complaints')) {
            return;
        }

        $driver = Schema::getConnection()->getDriverName();

        if ($driver === 'mysql') {
            DB::statement('ALTER TABLE complaints MODIFY student_id VARCHAR(64) NOT NULL');
        } elseif ($driver === 'pgsql') {
            DB::statement('ALTER TABLE complaints ALTER COLUMN student_id TYPE VARCHAR(64) USING (student_id::text)');
        }
        // SQLite: fresh installs should change the base migration; altering SQLite columns is skipped here.
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasTable('complaints')) {
            return;
        }

        $driver = Schema::getConnection()->getDriverName();

        if ($driver === 'mysql') {
            // Only safe if all values are numeric; alphanumeric rows will fail.
            DB::statement('ALTER TABLE complaints MODIFY student_id BIGINT UNSIGNED NOT NULL');
        }
    }
};
